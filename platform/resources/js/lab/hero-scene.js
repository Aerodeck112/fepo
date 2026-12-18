/**
 * Scena hero: secvență cinematică legată de derulare (GSAP ScrollTrigger, scrub).
 * CAD (contur) → metal → explodare controlată → reasamblare → intră banda → cursa de lucru → piesa finită.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { createStage, orbitPose, HOME_VIEW } from './stage.js';
import { createDieModel } from './die-model.js';
const HERO_PHASES = ['cad', 'metal', 'explode', 'assemble', 'strip', 'stroke', 'part'];

gsap.registerPlugin(ScrollTrigger);

// începuturile fazelor pe axa de derulare (0..100)
const MARKS = { cad: 0, metal: 14, explode: 28, assemble: 46, strip: 58, stroke: 68, part: 90, end: 100 };

export function startHero(container, { trigger = null, mode = 'live', mobile = false, onLost = () => {} } = {}) {
    const stage = createStage(container, { mobile, shadows: true });
    const model = createDieModel({ shadows: true });
    stage.scene.add(model.root);
    if (mobile) {
        // mobil: mai puține obiecte care aruncă umbră
        for (const m of model.meshes) if (['springs', 'strip', 'punches', 'guide_bushings'].includes(m.userData.key)) m.castShadow = false;
    }

    const s = { wire: mode === 'live' ? 1 : 0, explode: 0, feed: mode === 'live' ? 0 : 1, stroke: mode === 'live' ? 0 : 6, present: 0, ...HOME_VIEW, intro: 1, par: 0 };
    let phaseIndex = -1, st = null, tl = null, parTarget = 0;

    function apply() {
        const cycle = Math.floor(s.stroke + 1e-6);
        model.setWireframeMix(s.wire * s.intro)
            .setExplode(s.explode)
            .setStripFeed(s.feed)
            .setStroke(Math.min(1, s.stroke - cycle), s.stroke >= 5 ? Infinity : cycle)
            .setPartPresent(s.present);
        orbitPose(stage.camera, { az: s.az + s.par, pol: s.pol, dist: s.dist, tx: s.tx, ty: s.ty, tz: s.tz });
        stage.invalidate();
    }
    function emitPhase(progress) {
        const p = progress * 100;
        let idx = 0;
        HERO_PHASES.forEach((k, i) => { if (p >= MARKS[k] - 0.01) idx = i; });
        if (idx !== phaseIndex) {
            phaseIndex = idx;
            container.dataset.heroPhase = HERO_PHASES[idx];
            container.dispatchEvent(new CustomEvent('hero:phase', { detail: { index: idx, key: HERO_PHASES[idx] }, bubbles: true }));
        }
    }

    if (mode === 'live') {
        const el = typeof trigger === 'string' ? document.querySelector(trigger) : trigger || container.closest('[data-hero-scroll]');
        const io2 = 'power2.inOut';
        tl = gsap.timeline({ paused: true, defaults: { ease: io2 }, onUpdate: apply });
        const span = (a, b) => [MARKS[b] - MARKS[a], MARKS[a]];
        const to = (vars, a, b, pad = 0) => { const [d, at] = span(a, b); tl.to(s, { ...vars, duration: d - pad }, at + pad / 2); };
        tl.to(s, { az: -14, duration: MARKS.explode, ease: 'none' }, 0);
        to({ wire: 0 }, 'metal', 'explode', 2);
        to({ explode: 1, dist: 21, ty: 3.5, pol: 73 }, 'explode', 'assemble', 2);
        to({ explode: 0, dist: 13.2, ty: 1.8, pol: 68, az: -40 }, 'assemble', 'strip', 1);
        to({ feed: 1, az: -50, pol: 63, dist: 13 }, 'strip', 'stroke', 1);
        tl.to(s, { stroke: 1.9, duration: MARKS.part - MARKS.stroke, ease: 'none' }, MARKS.stroke);
        to({ az: -30, pol: 72, dist: 11.5, ty: 1.7 }, 'stroke', 'part', 2);
        to({ present: 1, az: -16, pol: 76, dist: 10.5, ty: 1.5, tz: 0.6 }, 'part', 'end', 1);
        tl.duration(); // forțează construirea

        st = ScrollTrigger.create({
            trigger: el || container,
            start: el ? 'top top' : 'top bottom',
            end: el ? 'bottom bottom' : 'bottom top',
            scrub: 0.6,
            animation: tl,
            onUpdate: (self) => emitPhase(self.progress),
            onRefresh: (self) => emitPhase(self.progress),
        });
        emitPhase(st.progress);

        // trecere fără salt de la poster (metal) la conturul CAD, doar dacă pagina e la început
        if (st.progress < 0.02) {
            s.intro = 0;
            gsap.to(s, { intro: 1, duration: 1.6, delay: 0.35, ease: 'power2.inOut', onUpdate: apply });
        }
        // paralaxă discretă la mișcarea cursorului (se randează doar când e nevoie)
        if (!mobile) {
            const onMove = (e) => { const r = container.getBoundingClientRect(); parTarget = ((e.clientX - r.left) / r.width - 0.5) * -5; stage.invalidate(); };
            container.addEventListener('pointermove', onMove, { passive: true });
            container.addEventListener('pointerleave', () => { parTarget = 0; stage.invalidate(); }, { passive: true });
            stage.onFrame((dt) => {
                const d = parTarget - s.par;
                if (Math.abs(d) < 0.01) return false;
                s.par += d * Math.min(1, dt * 5); apply();
                return true;
            });
        }
    }
    apply();

    // pauză când scena nu e pe ecran sau fila e ascunsă
    let inView = true;
    const sync = () => stage.setActive(inView && !document.hidden);
    const io = new IntersectionObserver((e) => { inView = e[e.length - 1].isIntersecting; sync(); }, { rootMargin: '80px' });
    io.observe(container);
    document.addEventListener('visibilitychange', sync);

    const lost = (e) => { e.preventDefault(); api.destroy(); onLost(); };
    stage.canvas.addEventListener('webglcontextlost', lost);

    stage.renderNow();
    container.classList.add('is-live');

    const api = {
        stage, model, state: s, timeline: tl, apply,
        /** Poster: metal, asamblat, fără bandă — exact cadrul de la începutul secvenței. */
        poster(w = 1200, h = 900) {
            const keep = { ...s };
            Object.assign(s, { wire: 0, explode: 0, feed: 0, stroke: 0, present: 0, ...HOME_VIEW, intro: 1, par: 0 });
            apply();
            const url = stage.still(w, h);
            Object.assign(s, keep); apply();
            return url;
        },
        destroy() {
            io.disconnect(); document.removeEventListener('visibilitychange', sync);
            if (st) st.kill(); if (tl) tl.kill();
            gsap.killTweensOf(s);
            container.classList.remove('is-live');
            model.dispose(); stage.dispose();
        },
    };
    return api;
}
