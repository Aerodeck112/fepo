/** Ce poate dispozitivul: decide între poster, model static și scena animată. */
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
