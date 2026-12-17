/**
 * Interacțiunile paginilor publice FEPO: legendele scenei din primul ecran, banda „de la idee la piesă”,
 * etapele procesului, lanțul industrial și butoanele magnetice. Totul este îmbunătățire progresivă:
 * fără JS sau cu mișcare redusă, conținutul rămâne complet vizibil.
 */
const reduced = () => matchMedia('(prefers-reduced-motion: reduce)').matches || document.documentElement.classList.contains('motion-reduce');
const clamp = (v) => Math.max(0, Math.min(1, v));

function onScroll(fn) {
  let queued = false;
  const run = () => { queued = false; fn(); };
  const req = () => { if (!queued) { queued = true; requestAnimationFrame(run); } };
  addEventListener('scroll', req, { passive: true });
  addEventListener('resize', req, { passive: true });
  fn();
}

function initHeroPhases() {
  const hero = document.querySelector('[data-hero-scroll]');
  const box = hero && hero.querySelector('[data-hero-phases]');
  if (!box) return;
  const items = [...box.querySelectorAll('[data-phase]')];
  const bar = box.querySelector('[data-hero-progress]');
  const count = box.querySelector('[data-hero-count]');
  let current = -1;
  const show = (i) => {
    if (i === current || !items[i]) return;
    current = i;
    items.forEach((el, n) => el.classList.toggle('is-on', n === i));
    if (count) count.textContent = `${i + 1} / ${items.length}`;
  };
  // Sursa de adevăr este scena 3D; dacă rulează doar posterul, legendele urmează derularea.
  let driven = false;
  hero.addEventListener('hero:phase', (e) => { driven = true; show(e.detail.index); });
  onScroll(() => {
    const r = hero.getBoundingClientRect();
    const p = clamp(-r.top / Math.max(1, r.height - innerHeight));
    if (bar) bar.style.setProperty('--p', p.toFixed(3));
    if (!driven) show(Math.min(items.length - 1, Math.floor(p * items.length)));
  });
}

function initProgress(selector, stepSel) {
  document.querySelectorAll(selector).forEach((el) => {
    const steps = stepSel ? [...el.querySelectorAll(stepSel)] : [];
    if (reduced()) { steps.forEach((s) => s.classList.add('is-on')); return; }
    onScroll(() => {
      const r = el.getBoundingClientRect();
      const p = clamp((innerHeight * 0.85 - r.top) / (r.height + innerHeight * 0.35));
      el.style.setProperty('--p', p.toFixed(3));
      steps.forEach((s, i) => s.classList.toggle('is-on', p >= (i + 0.5) / steps.length));
    });
  });
}

function initProcess() {
  document.querySelectorAll('[data-process]').forEach((root) => {
    const steps = [...root.querySelectorAll('[data-step]')];
    const photos = [...root.querySelectorAll('[data-step-photo]')];
    const count = root.querySelector('[data-process-count]');
    if (!steps.length) return;
    const show = (i) => {
      steps.forEach((s, n) => s.classList.toggle('is-on', n === i));
      const key = steps[i].dataset.step;
      photos.forEach((p) => p.classList.toggle('is-on', p.dataset.stepPhoto === key));
      if (count) count.textContent = String(i + 1);
    };
    steps.forEach((s, i) => {
      const h = s.querySelector('h3');
      if (!h) return;
      h.tabIndex = 0; h.setAttribute('role', 'button'); h.style.cursor = 'pointer';
      const go = () => show(i);
      h.addEventListener('click', go);
      h.addEventListener('mouseenter', go);
      h.addEventListener('focus', go);
      h.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); } });
    });
    show(0);
  });
}

function initMagnetic() {
  if (reduced() || !matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  document.querySelectorAll('[data-magnetic]').forEach((el) => {
    el.addEventListener('pointermove', (e) => {
      const r = el.getBoundingClientRect();
      el.style.setProperty('--mx', `${((e.clientX - r.left) / r.width - 0.5) * 10}px`);
      el.style.setProperty('--my', `${((e.clientY - r.top) / r.height - 0.5) * 8}px`);
    });
    el.addEventListener('pointerleave', () => { el.style.setProperty('--mx', '0px'); el.style.setProperty('--my', '0px'); });
  });
}

export function initHome() {
  initHeroPhases();
  initProgress('[data-story]', '.story__steps li');
  initProgress('[data-chain]');
  initProcess();
  initMagnetic();
}
