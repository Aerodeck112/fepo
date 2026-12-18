/**
 * Vizualizatorul 3D al laboratorului (încărcat leneș de lab.js): orbită, selecție, repere HTML proiectate,
 * vedere explodată / contur CAD / secțiune și redarea ciclului de ștanțare.
 * Nu știe nimic despre DOM-ul interfeței: primește callback-uri și elementele reperelor.
 */
import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import { createStage, HOME_VIEW } from './stage.js';
import { createDieModel, PHASES, SECTION_Z, SCALE } from './die-model.js';

const CYCLE_SECONDS = 10;
const ease = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
const D2R = Math.PI / 180;

export function createViewer(stageEl, {
    components = {}, hotspots = new Map(), mobile = false, reduced = false,
    onSelect = () => {}, onState = () => {}, onCycle = () => {}, onLost = () => {},
} = {}) {
    const stage = createStage(stageEl, { mobile, shadows: true });
    const { camera, canvas } = stage;
    const model = createDieModel({ shadows: true });
    stage.scene.add(model.root);
    if (mobile) for (const m of model.meshes) if (['springs', 'strip', 'punches', 'guide_bushings'].includes(m.userData.key)) m.castShadow = false;

    const controls = new OrbitControls(camera, canvas);
    Object.assign(controls, {
        enableDamping: !reduced, dampingFactor: 0.09, rotateSpeed: 0.75, zoomSpeed: 0.8, panSpeed: 0.7,
        minDistance: 4.5, maxDistance: 30, maxPolarAngle: 93 * D2R, minPolarAngle: 4 * D2R, zoomToCursor: false,
    });
    controls.touches = { ONE: THREE.TOUCH.ROTATE, TWO: THREE.TOUCH.DOLLY_PAN };
    const panBox = new THREE.Box3(new THREE.Vector3(-3.5, 0, -3.5), new THREE.Vector3(3.5, 8.5, 3.5));

    const st = { explode: 0, wire: 0, section: false, phase: 0, playing: false, speed: 1, selected: null, phaseIndex: 0 };
    let playTo = null, travelled = 0, poseDirty = true, occlCursor = 0, occlPending = 0, disposed = false;
    const tweens = new Map();

    // ── cameră ────────────────────────────────────────────────────────────────
    const sph = new THREE.Spherical(), off = new THREE.Vector3();
    function getView() {
        off.copy(camera.position).sub(controls.target); sph.setFromVector3(off);
        return { az: sph.theta / D2R, pol: sph.phi / D2R, dist: sph.radius, tx: controls.target.x, ty: controls.target.y, tz: controls.target.z };
    }
    function setView(v) {
        controls.target.set(v.tx ?? 0, v.ty ?? HOME_VIEW.ty, v.tz ?? 0);
        sph.set(v.dist, v.pol * D2R, v.az * D2R); sph.makeSafe();
        camera.position.setFromSpherical(sph).add(controls.target);
        camera.lookAt(controls.target);
        poseDirty = true; stage.invalidate();
    }
    function tween(name, dur, step, done) {
        if (reduced || dur <= 0) { tweens.delete(name); step(1); if (done) done(); poseDirty = true; stage.invalidate(); return; }
        tweens.set(name, { t: 0, dur, step, done }); stage.invalidate();
    }
    function flyTo(v, dur = 1.1) {
        const a = getView(), b = { tx: 0, tz: 0, ...HOME_VIEW, ...v };
        let daz = ((b.az - a.az + 540) % 360) - 180;
        tween('view', dur, (t) => {
            const e = ease(t);
            setView({ az: a.az + daz * e, pol: a.pol + (b.pol - a.pol) * e, dist: a.dist + (b.dist - a.dist) * e, tx: a.tx + (b.tx - a.tx) * e, ty: a.ty + (b.ty - a.ty) * e, tz: a.tz + (b.tz - a.tz) * e });
        });
    }
    setView(HOME_VIEW);
    controls.update();
    controls.addEventListener('change', () => {
        if (!panBox.containsPoint(controls.target)) {
            panBox.clampPoint(controls.target, off);
            camera.position.add(off.clone().sub(controls.target)); controls.target.copy(off);
        }
        poseDirty = true; stage.invalidate();
    });
    controls.addEventListener('start', () => { tweens.delete('view'); stage.invalidate(); });

    // ── stare ─────────────────────────────────────────────────────────────────
    function notify() {
        const idx = model.phaseIndex(Math.max(0, (st.playing ? st.phase : st.phase - 0.001)));
        st.phaseIndex = idx;
        onState({ ...st });
    }
    function setPhase(p) { st.phase = Math.min(1, Math.max(0, p)); model.setStroke(st.phase, Infinity); poseDirty = true; }
    function stop() { st.playing = false; playTo = null; }

    function setExplode(v, animate = true) {
        v = Math.min(1, Math.max(0, v));
        const from = st.explode;
        const apply = (x) => { st.explode = x; model.setExplode(x); poseDirty = true; };
        if (!animate) { tweens.delete('explode'); apply(v); stage.invalidate(); notify(); return; }
        tween('explode', 0.9 * Math.max(0.35, Math.abs(v - from)), (t) => apply(from + (v - from) * ease(t)), notify);
        // camera se depărtează când modelul se desface și revine la asamblare
        const cur = getView();
        if (v > 0.5 && from <= 0.5) flyTo({ ...cur, dist: Math.max(cur.dist, 21.5), ty: 3.55 }, 1.0);
        else if (v <= 0.5 && from > 0.5) flyTo({ ...cur, dist: Math.min(cur.dist, HOME_VIEW.dist + 1), ty: HOME_VIEW.ty }, 1.0);
    }
    function setWire(on, animate = true) {
        const to = on ? 1 : 0, from = st.wire;
        const apply = (x) => { st.wire = x; model.setWireframeMix(x); };
        if (!animate) { apply(to); stage.invalidate(); notify(); return; }
        tween('wire', 0.7, (t) => apply(from + (to - from) * ease(t)), notify);
    }
    function setSection(on) { st.section = !!on; model.setSection(st.section); poseDirty = true; stage.invalidate(); notify(); }
    function select(key, { fromUser = false } = {}) {
        key = model.keys.includes(key) ? key : null;
        st.selected = key; model.highlight(key); stage.invalidate();
        if (fromUser) onSelect(key);
        notify();
    }

    function play(to = null) {
        if (reduced) { // fără animație continuă: sare la sfârșitul intervalului cerut
            const target = to ?? 1;
            setPhase(target); stage.invalidate(); notify();
            if (target >= 1) onCycle();
            return;
        }
        if (st.phase >= 1) { setPhase(0); travelled = 0; }
        if (to === null && st.phase < 0.02) travelled = 0;
        playTo = to; st.playing = true; stage.invalidate(); notify();
    }
    function pause() { stop(); notify(); }
    function playRange(from, to) { stop(); setPhase(from); travelled = from <= 0.02 ? 0 : -1; play(to >= 1 ? 1 : to); }
    function gotoPhase(i) {
        i = Math.min(PHASES.length - 1, Math.max(0, i));
        playRange(PHASES[i].from, PHASES[i].to);
    }
    function stepPhase(dir) {
        const cur = model.phaseIndex(Math.min(st.phase, 0.999));
        if (dir > 0) {
            const atEnd = st.phase >= PHASES[cur].to - 0.002;
            const i = atEnd ? (cur + 1) % PHASES.length : cur;
            stop();
            if (atEnd && i === 0) setPhase(0);
            play(PHASES[i].to);
        } else {
            stop();
            const atStart = st.phase <= PHASES[cur].from + 0.002;
            setPhase(PHASES[atStart ? Math.max(0, cur - 1) : cur].from);
            stage.invalidate(); notify();
        }
    }

    function applyTour(step) {
        stop();
        if (step.view) flyTo(step.view, 1.3);
        setSection(!!step.section);
        setWire(!!step.wire);
        // explodare fără mișcarea automată a camerei (camera vine din pasul de ghid)
        const from = st.explode, to = step.explode ?? 0;
        tween('explode', 1.0, (t) => { st.explode = from + (to - from) * ease(t); model.setExplode(st.explode); poseDirty = true; }, notify);
        select(step.highlight ?? null);
        if (step.play && !reduced) { setPhase(step.play[0]); travelled = step.play[0] <= 0.02 ? 0 : -1; playTo = step.play[1]; st.playing = true; }
        else setPhase(step.phase ?? 0);
        stage.invalidate(); notify();
    }

    // ── repere HTML ───────────────────────────────────────────────────────────
    const v3 = new THREE.Vector3(), dir = new THREE.Vector3(), ray = new THREE.Raycaster();
    const hs = [...hotspots.entries()].map(([key, el]) => ({ key, el, anchor: (components[key] || {}).anchor || [0, 0, 0], occluded: false, shown: null }));
    function updateHotspots(testCount) {
        const w = stage.width, h = stage.height;
        hs.forEach((s, i) => {
            model.anchorWorld(s.key, s.anchor, v3);
            let visible = true;
            if (s.key === 'part' && !model.meshes.find((m) => m.userData.key === 'part').visible) visible = false;
            if (s.key === 'strip' && !model.groups.strip.visible) visible = false;
            if (st.section && v3.z > SECTION_Z * SCALE + 0.01) visible = false;
            const world = v3.clone();
            v3.project(camera);
            if (v3.z > 1 || Math.abs(v3.x) > 1.02 || Math.abs(v3.y) > 1.02) visible = false;
            const x = (v3.x * 0.5 + 0.5) * w, y = (-v3.y * 0.5 + 0.5) * h;
            s.el.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0)`;
            const inTurn = testCount > 0 && ((i - occlCursor + hs.length) % hs.length) < testCount;
            if (visible && inTurn) {
                dir.copy(world).sub(camera.position);
                const dist = dir.length();
                ray.set(camera.position, dir.normalize()); ray.far = dist - 0.14; ray.near = 0.1;
                const hit = model.pick(ray);
                s.occluded = !!hit && !(hit.key === s.key && dist - hit.distance < 0.5);
            }
            const show = visible && !s.occluded;
            if (show !== s.shown) { s.shown = show; s.el.classList.toggle('is-hidden', !show); s.el.tabIndex = show ? 0 : -1; s.el.setAttribute('aria-hidden', show ? 'false' : 'true'); }
        });
        if (testCount > 0) occlCursor = (occlCursor + testCount) % Math.max(1, hs.length);
    }

    // ── buclă ─────────────────────────────────────────────────────────────────
    stage.onResize(() => { poseDirty = true; });
    stage.onFrame((dt) => {
        let more = false;
        for (const [name, tw] of tweens) {
            tw.t = Math.min(1, tw.t + dt / tw.dur);
            tw.step(tw.t);
            if (tw.t >= 1) { tweens.delete(name); if (tw.done) tw.done(); } else more = true;
            poseDirty = true;
        }
        if (st.playing) {
            const before = st.phaseIndex;
            const d = (dt * st.speed) / CYCLE_SECONDS;
            let p = st.phase + d;
            if (travelled >= 0) travelled += d;
            if (playTo !== null && p >= playTo) {
                p = playTo; setPhase(p); stop();
                if (p >= 1 && travelled >= 0.97) { onCycle(); travelled = 0; }
            } else if (p >= 1) {
                if (travelled >= 0.97) onCycle();
                travelled = 0; setPhase(p - 1);
            } else setPhase(p);
            more = more || st.playing;
            const idx = model.phaseIndex(Math.min(st.phase, 0.999));
            if (idx !== before || !st.playing) notify();
        }
        if (controls.update()) more = true;
        if (poseDirty) { occlPending = hs.length + 4; poseDirty = false; updateHotspots(3); more = true; }
        else if (occlPending > 0) { occlPending -= 3; updateHotspots(3); more = occlPending > 0 || more; }
        return more;
    });

    // ── selecție cu mouse / atingere ─────────────────────────────────────────
    const ptr = new THREE.Vector2(), pick = new THREE.Raycaster();
    let down = null;
    canvas.addEventListener('pointerdown', (e) => { down = { x: e.clientX, y: e.clientY, t: performance.now() }; });
    canvas.addEventListener('pointerup', (e) => {
        if (!down) return;
        const moved = Math.hypot(e.clientX - down.x, e.clientY - down.y), dtm = performance.now() - down.t;
        down = null;
        if (moved > 6 || dtm > 600) return;
        const r = canvas.getBoundingClientRect();
        ptr.set(((e.clientX - r.left) / r.width) * 2 - 1, -((e.clientY - r.top) / r.height) * 2 + 1);
        pick.setFromCamera(ptr, camera);
        const hit = model.pick(pick);
        if (hit) select(hit.key === st.selected ? null : hit.key, { fromUser: true });
    });
    canvas.style.touchAction = 'none';

    // ── tastatură (pe elementul-scenă) ───────────────────────────────────────
    function onKey(e) {
        if (e.target !== stageEl) return;
        const v = getView();
        let used = true;
        switch (e.key) {
            case 'ArrowLeft': v.az -= 10; break;
            case 'ArrowRight': v.az += 10; break;
            case 'ArrowUp': v.pol = Math.max(6, v.pol - 7); break;
            case 'ArrowDown': v.pol = Math.min(92, v.pol + 7); break;
            case '+': case '=': v.dist = Math.max(controls.minDistance, v.dist * 0.88); break;
            case '-': case '_': v.dist = Math.min(controls.maxDistance, v.dist / 0.88); break;
            case '0': case 'Home': flyTo(HOME_VIEW, 0.8); e.preventDefault(); return;
            default: used = false;
        }
        if (used) { e.preventDefault(); tweens.delete('view'); setView(v); controls.update(); }
    }
    stageEl.addEventListener('keydown', onKey);

    // ── pauză când nu e vizibil ───────────────────────────────────────────────
    let inView = true;
    const sync = () => stage.setActive(inView && !document.hidden);
    const io = new IntersectionObserver((en) => { inView = en[en.length - 1].isIntersecting; sync(); }, { rootMargin: '60px' });
    io.observe(stageEl);
    document.addEventListener('visibilitychange', sync);
    const lost = (e) => { e.preventDefault(); api.dispose(); onLost(); };
    canvas.addEventListener('webglcontextlost', lost);

    model.setStroke(0, Infinity);
    stage.renderNow();
    notify();

    const api = {
        stage, model, controls, state: st, phases: PHASES,
        select, setExplode, setWire, setSection, play: () => play(null), pause, playRange, gotoPhase, stepPhase, applyTour, flyTo, getView,
        /** Mod educativ: mută modelul spre dreapta pe scene late, ca panoul de text să nu îl acopere. */
        setTourLayout(on) {
            const from = stage.shift, to = on && stage.width > 820 ? 0.2 : 0;
            if (from !== to) tween('shift', 0.8, (t) => { stage.setShift(from + (to - from) * ease(t)); poseDirty = true; });
        },
        setSpeed(v) { st.speed = Math.min(2, Math.max(0.25, Number(v) || 1)); notify(); },
        resetView() { flyTo(st.explode > 0.5 ? { ...HOME_VIEW, dist: 21.5, ty: 3.55 } : HOME_VIEW, 0.9); },
        dispose() {
            if (disposed) return; disposed = true;
            io.disconnect(); document.removeEventListener('visibilitychange', sync);
            stageEl.removeEventListener('keydown', onKey);
            controls.dispose(); model.dispose(); stage.dispose();
        },
    };
    return api;
}
