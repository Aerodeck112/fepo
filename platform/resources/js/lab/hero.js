/**
 * Hero 3D — încărcător ușor. Three.js + GSAP sunt aduse prin import() dinamic doar când scena se apropie de ecran,
 * așa că nu blochează prima afișare; până atunci (și ori de câte ori WebGL nu e potrivit) rămâne posterul static.
 *
 *   mountHero(container, { trigger })  →  { mode, ready: Promise, destroy() }
 *
 * Evenimente pe container (bubbles): `hero:phase` {index, key} · `hero:mode` {mode: 'poster'|'static'|'live'}
 */
export const HERO_PHASES = ['cad', 'metal', 'explode', 'assemble', 'strip', 'stroke', 'part'];

export function heroCapability() {
    const nav = navigator, conn = nav.connection || {};
    const reduced = (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) || document.documentElement.classList.contains('motion-reduce');
    const saveData = conn.saveData === true;
    const lowEnd = (typeof nav.deviceMemory === 'number' && nav.deviceMemory <= 2) || (typeof nav.hardwareConcurrency === 'number' && nav.hardwareConcurrency <= 2);
    let webgl = false;
    try { webgl = !!(window.WebGL2RenderingContext && document.createElement('canvas').getContext('webgl2')); } catch (e) { webgl = false; }
    const mobile = matchMedia('(max-width: 820px), (pointer: coarse) and (max-width: 1024px)').matches;
    return { reduced, saveData, lowEnd, webgl, mobile, mode: !webgl || lowEnd || saveData ? 'poster' : reduced ? 'static' : 'live' };
}

export function mountHero(container, opts = {}) {
    if (!container) return null;
    if (container.__heroDie) return container.__heroDie;
    const cap = heroCapability();
    const force = new URLSearchParams(location.search).get('hero'); // doar pentru verificări: ?hero=poster|static|live
    if (force && ['poster', 'static', 'live'].includes(force) && cap.webgl) cap.mode = force;
    let scene = null, destroyed = false, io = null;
    const setMode = (mode) => {
        container.dataset.heroState = mode;
        container.dispatchEvent(new CustomEvent('hero:mode', { detail: { mode }, bubbles: true }));
    };
    const ctl = {
        mode: cap.mode,
        scene: null,
        ready: null,
        destroy() { destroyed = true; if (io) io.disconnect(); if (scene) scene.destroy(); setMode('poster'); delete container.__heroDie; },
    };
    container.__heroDie = ctl;
    setMode('poster');
    if (cap.mode === 'poster') { ctl.ready = Promise.resolve(null); return ctl; }

    ctl.ready = new Promise((resolve) => {
        const start = () => {
            if (destroyed) return resolve(null);
            container.dataset.heroState = 'loading';
            import('./hero-scene.js').then(({ startHero }) => {
                if (destroyed) return resolve(null);
                scene = startHero(container, { ...opts, mode: cap.mode, mobile: cap.mobile, onLost: () => setMode('poster') });
                ctl.scene = scene;
                setMode(cap.mode);
                resolve(scene);
            }).catch((err) => { console.warn('[hero-die] 3D indisponibil, rămâne posterul.', err); setMode('poster'); resolve(null); });
        };
        if (!('IntersectionObserver' in window)) return start();
        io = new IntersectionObserver((entries) => {
            if (entries.some((e) => e.isIntersecting)) { io.disconnect(); io = null; (window.requestIdleCallback || ((f) => setTimeout(f, 60)))(start, { timeout: 800 }); }
        }, { rootMargin: '400px 0px' });
        io.observe(container);
    });
    return ctl;
}

function auto() {
    document.querySelectorAll('[data-hero-die]:not([data-hero-manual])').forEach((el) => mountHero(el));
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', auto, { once: true }); else auto();
