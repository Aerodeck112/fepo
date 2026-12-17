/*
 * Animațiile site-ului.
 * - Ilustrațiile [data-anim] rulează doar cât sunt vizibile (economie de procesor și baterie).
 * - Apariția la derulare se aplică numai elementelor aflate sub ecran la încărcare: ce vede vizitatorul
 *   imediat nu este ascuns niciodată (fără efect asupra LCP/CLS). Fără JS, totul este vizibil.
 * - Modul cu mișcare redusă (html.motion-reduce) oprește tot: ilustrațiile rămân imagini statice complete.
 * - Nu se capturează derularea și nu se schimbă poziția paginii.
 */
const root = document.documentElement;
const reduce = () => root.classList.contains('motion-reduce');

const REVEAL = [
  '.sec__head', '.sec .wrap > h2', '.split__text', '.split__media', '.frame', '.illus.frame', '.card', '.company', '.fact', '.tech',
  '.flow li', '.checklist', '.cap-table', '.entry-card', '.tags li', '.prose > *', '.cards > li', '.demo__head', '.footer__grid > div',
  '.cert', '.flowline > li', '.co-profile__side', '.spec-wrap', '.glossary > div', '.matrix-wrap',
].join(',');
const SKIP = '.hero, .page-head, form, .wizard, .header, .demo__stage, .cookie-banner, [data-no-reveal]';

function playWhenVisible() {
  const items = document.querySelectorAll('[data-anim]');
  if (!items.length) return;
  if (!('IntersectionObserver' in window)) { if (!reduce()) items.forEach((el) => el.classList.add('is-playing')); return; }
  const io = new IntersectionObserver((entries) => entries.forEach((e) => {
    e.target.classList.toggle('is-playing', e.isIntersecting && !reduce());
  }), { rootMargin: '80px 0px' });
  items.forEach((el) => io.observe(el));
}

function countUp(el) {
  const final = el.textContent;
  const nums = final.match(/\d+/g);
  if (!nums || el.dataset.counted || /ISO/.test(final)) return; // numerele standardelor nu se „numără”
  el.dataset.counted = '1';
  el.setAttribute('aria-label', final.trim());
  const start = performance.now();
  const dur = 1300;
  const tick = (now) => {
    const p = Math.min(1, (now - start) / dur);
    const ease = 1 - Math.pow(1 - p, 3);
    let i = 0;
    el.textContent = final.replace(/\d+/g, (n) => String(Math.round(Number(nums[i++]) * ease)));
    if (p < 1) requestAnimationFrame(tick); else el.textContent = final;
  };
  requestAnimationFrame(tick);
}

function reveal() {
  if (!('IntersectionObserver' in window)) return;
  const els = [...new Set(document.querySelectorAll(REVEAL))].filter((el) => !el.closest(SKIP) && !el.parentElement.closest('[data-reveal]'));
  const vh = window.innerHeight;
  root.classList.add('reveal-on');
  const counters = [];
  els.forEach((el) => {
    const r = el.getBoundingClientRect();
    if (el.matches('.fact')) counters.push(el);
    if (r.top < vh * 0.92 && r.bottom > 0) return; // deja pe ecran: rămâne vizibil
    const sibs = [...el.parentElement.children].filter((c) => els.includes(c) && c.getBoundingClientRect().top >= vh * 0.92);
    el.style.setProperty('--rd', `${Math.min(Math.max(sibs.indexOf(el), 0), 6) * 80}ms`);
    el.setAttribute('data-reveal', '');
  });
  const io = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (!e.isIntersecting) return;
    e.target.classList.add('is-in');
    io.unobserve(e.target);
  }), { rootMargin: '0px 0px -8% 0px' });
  els.forEach((el) => { if (el.hasAttribute('data-reveal')) io.observe(el); });

  const cio = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (!e.isIntersecting) return;
    const dt = e.target.querySelector('dt');
    if (dt) setTimeout(() => countUp(dt), 250);
    cio.unobserve(e.target);
  }), { threshold: 0.6 });
  counters.forEach((el) => cio.observe(el));
}

export function initMotion() {
  playWhenVisible();
  if (reduce()) return;
  reveal();
}
