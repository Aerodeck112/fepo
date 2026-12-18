/**
 * Scena comună (hero + laborator): renderer, mediu procedural (fără HDR extern), lumini, umbră de contact,
 * încadrare de tip „contain” pe un cadru de referință 4:3 și buclă de randare la cerere.
 */
import * as THREE from 'three';

export const REF_ASPECT = 4 / 3;
export const REF_FOV = 26;

export function webglAvailable() {
    try {
        const c = document.createElement('canvas');
        return !!(window.WebGL2RenderingContext && c.getContext('webgl2'));
    } catch (e) {
        return false;
    }
}

/** Studio procedural: cameră întunecată cu panouri luminoase (softbox-uri) — dă reflexii curate pe oțel. */
function buildEnvironment(renderer) {
    const env = new THREE.Scene();
    const room = new THREE.Mesh(new THREE.BoxGeometry(40, 24, 40), new THREE.MeshBasicMaterial({ color: 0x0b0e15, side: THREE.BackSide }));
    room.position.y = 8;
    env.add(room);
    const floor = new THREE.Mesh(new THREE.PlaneGeometry(40, 40), new THREE.MeshBasicMaterial({ color: 0x0b0e16 }));
    floor.rotation.x = -Math.PI / 2; floor.position.y = -3.9;
    env.add(floor);
    const panel = (w, h, color, intensity, pos, look = [0, 1.5, 0]) => {
        const m = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ color: new THREE.Color(color).multiplyScalar(intensity), side: THREE.DoubleSide }));
        m.position.set(...pos); m.lookAt(...look); env.add(m);
    };
    panel(16, 9, 0xffffff, 5.0, [-7, 15, 6]); // cheie, sus-stânga
    panel(7, 12, 0xeaf2ff, 3.0, [15, 6, 5]); // lateral dreapta
    panel(18, 3, 0xffffff, 3.4, [0, 7, 17]); // bandă frontală lungă
    panel(4, 12, 0xcfe0ff, 2.4, [-17, 5, -3]); // contur stânga
    panel(34, 9, 0xb4bccb, 1.5, [0, 11, -19]); // fundal neutru, larg: fețele superioare capătă un gri satinat
    panel(34, 5, 0x6c7280, 0.9, [0, 3.5, -19.5]); // degrade spre orizont
    panel(6, 1.2, 0x5f86e0, 1.1, [11, 1.0, -18]); // accent albastru, jos (discret)
    panel(2.5, 6, 0x0fe2e8, 0.9, [-16, 3, -12]); // accent cyan discret
    panel(14, 14, 0x9aa3b2, 0.5, [0, -3.5, 2], [0, 5, 0]); // lumină de jos, foarte slabă
    const pmrem = new THREE.PMREMGenerator(renderer);
    const rt = pmrem.fromScene(env, 0.035, 0.1, 100);
    pmrem.dispose();
    env.traverse((o) => { if (o.geometry) o.geometry.dispose(); if (o.material) o.material.dispose(); });
    return rt;
}

export function createStage(container, { mobile = false, shadows = true, maxDpr = null, alpha = true } = {}) {
    const small = mobile || window.matchMedia('(max-width: 820px)').matches;
    const dprCap = maxDpr ?? (small ? 1.5 : 2);
    const canvas = document.createElement('canvas');
    canvas.className = 'die-canvas';
    canvas.setAttribute('aria-hidden', 'true');
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha, stencil: true, powerPreference: 'high-performance' });
    renderer.setClearColor(0x070a14, alpha ? 0 : 1);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.12;
    renderer.localClippingEnabled = true;
    renderer.shadowMap.enabled = shadows;
    renderer.shadowMap.type = THREE.PCFShadowMap;

    const scene = new THREE.Scene();
    const envRT = buildEnvironment(renderer);
    scene.environment = envRT.texture;
    scene.environmentIntensity = 1.0;

    const camera = new THREE.PerspectiveCamera(REF_FOV, REF_ASPECT, 0.5, 80);

    const key = new THREE.DirectionalLight(0xffffff, 1.9);
    key.position.set(-5.5, 11, 6.5);
    key.castShadow = shadows;
    key.shadow.mapSize.setScalar(small ? 1024 : 2048);
    Object.assign(key.shadow.camera, { left: -5.5, right: 5.5, top: 9, bottom: -3, near: 1, far: 30 });
    key.shadow.bias = -0.0004; key.shadow.normalBias = 0.02; key.shadow.radius = 5;
    scene.add(key, key.target);
    const rim = new THREE.DirectionalLight(0xb4c8ff, 0.35);
    rim.position.set(7, 5, -8);
    scene.add(rim);

    const ground = new THREE.Mesh(new THREE.PlaneGeometry(40, 40), new THREE.ShadowMaterial({ opacity: 0.5 }));
    ground.rotation.x = -Math.PI / 2; ground.receiveShadow = true; ground.position.y = -0.001;
    ground.raycast = () => {};
    if (shadows) scene.add(ground);

    container.appendChild(canvas);

    let shift = 0, width = 0, height = 0, active = true, dirty = true, raf = 0, last = 0, disposed = false;
    const frameCbs = new Set();
    const resizeCbs = new Set();

    function fit() {
        const aspect = width / Math.max(1, height);
        camera.aspect = aspect;
        // cadrul de referință 4:3 rămâne mereu complet vizibil (ca object-fit: contain)
        const t = Math.tan(THREE.MathUtils.degToRad(REF_FOV / 2));
        camera.fov = THREE.MathUtils.radToDeg(2 * Math.atan(aspect >= REF_ASPECT ? t : t * REF_ASPECT / aspect));
        if (shift) camera.setViewOffset(width, height, -shift * width, 0, width, height); else camera.clearViewOffset();
        camera.updateProjectionMatrix();
    }
    function resize() {
        const w = container.clientWidth, h = container.clientHeight;
        if (!w || !h || (w === width && h === height)) return;
        width = w; height = h;
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, dprCap));
        renderer.setSize(w, h, false);
        fit();
        for (const cb of resizeCbs) cb(w, h);
        invalidate();
    }
    const ro = new ResizeObserver(resize);
    ro.observe(container);

    function frame(now) {
        raf = 0;
        if (disposed || !active) return;
        const dt = Math.min(0.1, last ? (now - last) / 1000 : 0.016);
        last = now;
        let more = false;
        for (const cb of frameCbs) if (cb(dt, now) === true) more = true;
        if (dirty || more) { dirty = false; renderer.render(scene, camera); }
        if (more || dirty) schedule(); else last = 0;
    }
    function schedule() { if (!raf && active && !disposed) raf = requestAnimationFrame(frame); }
    function invalidate() { dirty = true; schedule(); }

    resize();

    return {
        THREE, renderer, scene, camera, canvas, key, ground, small,
        get width() { return width; }, get height() { return height; },
        invalidate,
        /** cb(dt, now) → true cât timp mai are de animat (ține bucla pornită). */
        onFrame(cb) { frameCbs.add(cb); schedule(); return () => frameCbs.delete(cb); },
        onResize(cb) { resizeCbs.add(cb); return () => resizeCbs.delete(cb); },
        setActive(v) { v = !!v; if (v === active) return; active = v; if (v) { last = 0; invalidate(); } else if (raf) { cancelAnimationFrame(raf); raf = 0; } },
        /** Deplasează imaginea pe orizontală (fracțiune din lățime) — lasă loc unui panou suprapus. */
        setShift(f) { if (f !== shift) { shift = f; fit(); invalidate(); } },
        get shift() { return shift; },
        renderNow() { dirty = false; renderer.render(scene, camera); },
        /** Randare unică la o rezoluție dată (pentru poster); întoarce un data URL PNG cu transparență. */
        still(w, h) {
            const pr = renderer.getPixelRatio(), ow = width, oh = height;
            renderer.setPixelRatio(1); renderer.setSize(w, h, false);
            width = w; height = h; fit();
            renderer.render(scene, camera);
            const url = canvas.toDataURL('image/png');
            renderer.setPixelRatio(pr); renderer.setSize(ow, oh, false);
            width = ow; height = oh; fit(); invalidate();
            return url;
        },
        dispose() {
            disposed = true; if (raf) cancelAnimationFrame(raf);
            ro.disconnect(); envRT.dispose(); renderer.dispose(); canvas.remove();
        },
    };
}

/** Poziționează camera pe o orbită în jurul țintei (unghiuri în grade). */
export function orbitPose(camera, { az, pol, dist, tx = 0, ty = 1.9, tz = 0 }) {
    const a = THREE.MathUtils.degToRad(az), p = THREE.MathUtils.degToRad(pol);
    camera.position.set(tx + dist * Math.sin(p) * Math.sin(a), ty + dist * Math.cos(p), tz + dist * Math.sin(p) * Math.cos(a));
    camera.lookAt(tx, ty, tz);
}

export const HOME_VIEW = { az: -34, pol: 68, dist: 13.2, tx: 0, ty: 1.8, tz: 0 };
