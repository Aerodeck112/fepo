// Demonstrația „ștanțare progresivă”: file (tabs), evidențierea caracteristicilor, asamblarea ștanței,
// presa pas cu pas și comparația înainte/după finisare.
// Nicio animație nu pornește singură; derularea paginii nu este interceptată.
import { t } from './i18n.js';

const reduce = () => document.documentElement.classList.contains('motion-reduce');

function initDemo(root) {
  root.classList.add('is-interactive');
  const tablist = root.querySelector('[data-demo-tabs]');
  const tabs = [...tablist.querySelectorAll('[role=tab]')];
  const panels = [...root.querySelectorAll('[data-stage]')];
  tablist.hidden = false;
  // fără JS etapele sunt secțiuni în ordine; cu JS devin panourile filelor
  panels.forEach((panel, j) => {
    panel.setAttribute('role', 'tabpanel');
    panel.setAttribute('aria-labelledby', tabs[j].id);
  });
  let current = 0;
  let stopPress = () => {};

  const select = (i, focus = false) => {
    current = (i + tabs.length) % tabs.length;
    stopPress();
    tabs.forEach((tab, j) => {
      const on = j === current;
      tab.setAttribute('aria-selected', on ? 'true' : 'false');
      tab.tabIndex = on ? 0 : -1;
      panels[j].hidden = !on;
    });
    if (focus) tabs[current].focus();
  };
  tabs.forEach((tab, i) => {
    tab.addEventListener('click', () => select(i));
    tab.addEventListener('keydown', (e) => {
      const k = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
      if (k) { e.preventDefault(); select(current + k, true); }
      if (e.key === 'Home') { e.preventDefault(); select(0, true); }
      if (e.key === 'End') { e.preventDefault(); select(tabs.length - 1, true); }
    });
  });
  root.querySelector('[data-demo-prev]')?.addEventListener('click', () => select(current - 1, true));
  root.querySelector('[data-demo-next]')?.addEventListener('click', () => select(current + 1, true));

  /* 1. caracteristici: același element evidențiat pe desenul 2D și pe piesa 3D */
  const chips = [...root.querySelectorAll('[data-feature]')];
  chips.forEach((chip) => chip.addEventListener('click', () => {
    const on = chip.getAttribute('aria-pressed') !== 'true';
    chips.forEach((c) => c.setAttribute('aria-pressed', 'false'));
    chip.setAttribute('aria-pressed', on ? 'true' : 'false');
    root.querySelectorAll('[data-f]').forEach((el) => el.classList.toggle('is-hl', on && el.dataset.f === chip.dataset.feature));
  }));

  /* 2. ștanța: din vedere explodată în ansamblu */
  const assemble = root.querySelector('[data-assemble]');
  if (assemble) {
    const moving = [...root.querySelectorAll('[data-tool] [data-gap]')];
    const apply = () => {
      const v = Number(assemble.value) / 100;
      moving.forEach((g) => g.setAttribute('transform', `translate(0 ${(Number(g.dataset.gap) * v).toFixed(1)})`));
      assemble.setAttribute('aria-valuetext', `${assemble.value}%`);
    };
    assemble.addEventListener('input', apply);
    apply();
  }

  /* 3. presa: o cursă = coborâre, ridicare, avans cu un pas */
  const press = root.querySelector('[data-press]');
  if (press) {
    const ram = press.querySelector('[data-ram]');
    const strip = press.querySelector('[data-strip]');
    const focusBox = press.querySelector('[data-focus-part]');
    const out = press.querySelector('[data-out]');
    const status = root.querySelector('[data-press-status]');
    const stepBtn = root.querySelector('[data-stroke]');
    const playBtn = root.querySelector('[data-play]');
    const ops = [...press.querySelectorAll('.ops text')].map((n) => n.textContent);
    let station = 0;
    let stroke = 0;
    let busy = false;
    let timer = null;

    const anim = (el, frames, ms) => (reduce() || !el.animate)
      ? Promise.resolve()
      : el.animate(frames, { duration: ms, easing: 'cubic-bezier(.4,0,.2,1)' }).finished.catch(() => {});

    const render = () => {
      focusBox.setAttribute('x', String(136 + station * 100));
      out.classList.toggle('is-on', station === 4);
      status.textContent = t('Cursa :n – reperul urmărit: :op', { n: stroke, op: ops[station] || '' });
    };
    const once = async () => {
      if (busy) return;
      busy = true;
      await anim(ram, [{ transform: 'translateY(0)' }, { transform: 'translateY(52px)' }, { transform: 'translateY(0)' }], 520);
      await anim(strip, [{ transform: 'translateX(0)' }, { transform: 'translateX(-100px)' }], 360);
      stroke += 1;
      station = (station + 1) % 5;
      render();
      busy = false;
    };
    const stop = () => {
      clearInterval(timer);
      timer = null;
      playBtn.setAttribute('aria-pressed', 'false');
      playBtn.textContent = t('Pornește');
    };
    stopPress = stop;
    stepBtn.addEventListener('click', () => { stop(); once(); });
    playBtn.addEventListener('click', () => {
      if (timer) { stop(); return; }
      playBtn.setAttribute('aria-pressed', 'true');
      playBtn.textContent = t('Oprește');
      once();
      timer = setInterval(once, reduce() ? 1600 : 1100);
    });
    // Oprește presa când demonstrația iese din ecran sau pagina este ascunsă.
    if ('IntersectionObserver' in window) {
      new IntersectionObserver((es) => es.forEach((e) => { if (!e.isIntersecting) stop(); })).observe(press);
    }
    document.addEventListener('visibilitychange', () => { if (document.hidden) stop(); });
    render();
  }

  /* 4. înainte / după zincare */
  const cmp = root.querySelector('[data-compare-range]');
  if (cmp) {
    const clip = root.querySelector('[data-after-clip]');
    const split = root.querySelector('[data-split]');
    const apply = () => {
      const x = 300 + (320 * Number(cmp.value)) / 100;
      clip.setAttribute('x', x.toFixed(1));
      split.setAttribute('d', `M${x.toFixed(1)} 110V280`);
      cmp.setAttribute('aria-valuetext', `${cmp.value}%`);
    };
    cmp.addEventListener('input', apply);
    apply();
  }

  select(0);
}

document.querySelectorAll('[data-demo]').forEach(initDemo);
