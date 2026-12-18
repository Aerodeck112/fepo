/**
 * FEPO Engineering Lab — interfața (fără three.js). Vizualizatorul 3D este încărcat leneș prin import() dinamic;
 * fără WebGL / pe dispozitive slabe / cu economisire de date pagina rămâne complet utilizabilă: listă de componente,
 * panou de informații, mod educativ (text + ilustrație) și glosar.
 *
 * Datele vin din <script type="application/json" id="lab-data"> — interfața nu știe dacă sursa e un fișier sau baza de date.
 * Analitice (fără date personale): window 'fepo:track' {event: 'engineering_lab_opened' | 'engineering_simulation_completed'}.
 */
import { heroCapability } from './capability.js';

const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
const fmt = (s, vars) => String(s || '').replace(/:(\w+)/g, (m, k) => (k in vars ? vars[k] : m));
const track = (event) => window.dispatchEvent(new CustomEvent('fepo:track', { detail: { event } }));

export function initLab(root = $('[data-lab]')) {
    if (!root || root.__lab) return root && root.__lab;
    let data;
    try { data = JSON.parse($('#lab-data').textContent); } catch (e) { return null; }
    const ui = data.ui || {}, keys = Object.keys(data.components || {});
    const stageEl = $('[data-lab-stage]', root);
    const el = {
        hotspots: $('[data-lab-hotspots]', root), status: $('[data-lab-status]', root), fallback: $('[data-lab-fallback]', root),
        play: $('[data-lab-play]', root), steps: $$('[data-lab-step]', root), speed: $('[data-lab-speed]', root),
        toggles: Object.fromEntries($$('[data-lab-toggle]', root).map((b) => [b.dataset.labToggle, b])),
        explode: $('[data-lab-explode]', root), reset: $('[data-lab-reset]', root),
        phases: $$('[data-lab-phase]', root), phaseText: $('[data-lab-phase-text]', root), chip: $('[data-lab-phase-chip]', root), phaseName: $('[data-lab-phase-name]', root),
        parts: $$('[data-lab-part]', root), infoEmpty: $('[data-lab-info-empty]', root), infoCard: $('[data-lab-info-card]', root),
        infoN: $('[data-lab-info-n]', root), infoTitle: $('[data-lab-info-title]', root), infoSummary: $('[data-lab-info-summary]', root), infoBody: $('[data-lab-info-body]', root),
        deselect: $('[data-lab-deselect]', root),
        tour: $('[data-lab-tour]', root), tourToggle: $('[data-lab-tour-toggle]', root), tourCount: $('[data-lab-tour-count]', root), tourTitle: $('[data-lab-tour-title]', root),
        tourBody: $('[data-lab-tour-body]', root), tourPrev: $('[data-lab-tour-prev]', root), tourNext: $('[data-lab-tour-next]', root), tourClose: $('[data-lab-tour-close]', root),
    };
    const cap = heroCapability();
    const force = new URLSearchParams(location.search).get('lab'); // doar pentru verificări: ?lab=static
    const use3d = cap.webgl && !cap.lowEnd && !cap.saveData && force !== 'static';
    const S = { viewer: null, selected: null, tour: -1, phaseIndex: 0, opened: false };
    const num = (key) => String(keys.indexOf(key) + 1).padStart(2, '0');

    // ── analitice: prima interacțiune ────────────────────────────────────────
    const opened = () => { if (!S.opened) { S.opened = true; track('engineering_lab_opened'); } };
    root.addEventListener('pointerdown', opened, { passive: true });
    root.addEventListener('keydown', (e) => { if (e.key !== 'Tab' && e.key !== 'Shift') opened(); });

    // ── selecție componentă ──────────────────────────────────────────────────
    function renderSelection(key, { announce = true } = {}) {
        S.selected = key;
        el.parts.forEach((b) => { const on = b.dataset.labPart === key; b.setAttribute('aria-pressed', on ? 'true' : 'false'); b.classList.toggle('is-active', on); });
        hotspotEls.forEach((h, k) => h.classList.toggle('is-active', k === key));
        const c = key && data.components[key];
        el.infoEmpty.hidden = !!c; el.infoCard.hidden = !c;
        if (c) {
            el.infoN.textContent = num(key);
            el.infoTitle.textContent = c.title; el.infoSummary.textContent = c.summary; el.infoBody.textContent = c.body;
            if (announce && window.matchMedia('(max-width: 1023px)').matches) el.infoCard.scrollIntoView({ block: 'nearest', behavior: cap.reduced ? 'auto' : 'smooth' });
        }
    }
    function select(key, opts) {
        if (key === S.selected) key = null;
        renderSelection(key, opts);
        if (S.viewer) S.viewer.select(key);
    }
    el.parts.forEach((b) => b.addEventListener('click', () => select(b.dataset.labPart)));
    el.deselect.addEventListener('click', () => select(null));

    // repere numerotate peste scenă (proiectate din ancore 3D de către vizualizator)
    const hotspotEls = new Map();
    keys.forEach((key) => {
        const b = document.createElement('button');
        b.type = 'button'; b.className = 'lab-hotspot is-hidden'; b.dataset.labHotspot = key; b.tabIndex = -1;
        b.setAttribute('aria-label', fmt(ui.hotspot, { n: keys.indexOf(key) + 1, title: data.components[key].title }));
        b.innerHTML = `<span aria-hidden="true">${keys.indexOf(key) + 1}</span>`;
        b.addEventListener('click', () => select(key, { announce: true }));
        el.hotspots.appendChild(b); hotspotEls.set(key, b);
    });

    // ── faze ─────────────────────────────────────────────────────────────────
    function renderPhase(i) {
        S.phaseIndex = i;
        el.phases.forEach((b, j) => { if (j === i) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current'); b.classList.toggle('is-done', j < i); });
        const ph = data.phases[i];
        if (ph) { el.phaseText.textContent = ph.text; el.phaseName.textContent = ph.title; }
    }
    function renderState(st) {
        if (st.phaseIndex !== S.phaseIndex) renderPhase(st.phaseIndex);
        el.play.setAttribute('aria-pressed', st.playing ? 'true' : 'false');
        const label = st.playing ? el.play.dataset.labelPause : el.play.dataset.labelPlay;
        el.play.setAttribute('aria-label', label); el.play.title = label;
        el.toggles.explode.setAttribute('aria-pressed', st.explode > 0.5 ? 'true' : 'false');
        el.toggles.wire.setAttribute('aria-pressed', st.wire > 0.5 ? 'true' : 'false');
        el.toggles.section.setAttribute('aria-pressed', st.section ? 'true' : 'false');
        if (document.activeElement !== el.explode) el.explode.value = Math.round(st.explode * 100);
        if (st.selected !== S.selected) renderSelection(st.selected, { announce: false });
    }

    // ── mod educativ (funcționează și fără 3D: text + ilustrație) ────────────
    const tourSteps = data.tour || [];
    function renderTour(i, focus = true) {
        S.tour = i;
        const on = i >= 0;
        el.tour.hidden = !on; root.classList.toggle('is-tour', on);
        el.tourToggle.setAttribute('aria-expanded', on ? 'true' : 'false');
        if (S.viewer) S.viewer.setTourLayout(on);
        if (!on) { if (S.viewer) S.viewer.select(S.selected); return; }
        const step = tourSteps[i];
        el.tourCount.textContent = fmt(ui.tour_step, { n: i + 1, total: tourSteps.length });
        el.tourTitle.textContent = step.title; el.tourBody.textContent = step.body;
        el.tourPrev.disabled = i === 0;
        el.tourNext.textContent = i === tourSteps.length - 1 ? ui.tour_done : ui.tour_next;
        if (S.viewer) S.viewer.applyTour(step);
        if (step.highlight) renderSelection(step.highlight, { announce: false });
        if (focus) el.tourTitle.focus({ preventScroll: true });
    }
    el.tourToggle.addEventListener('click', () => renderTour(S.tour >= 0 ? -1 : 0));
    el.tourClose.addEventListener('click', () => { renderTour(-1); el.tourToggle.focus(); });
    el.tourPrev.addEventListener('click', () => renderTour(Math.max(0, S.tour - 1)));
    el.tourNext.addEventListener('click', () => { if (S.tour >= tourSteps.length - 1) { renderTour(-1); el.tourToggle.focus(); } else renderTour(S.tour + 1); });
    el.tour.addEventListener('keydown', (e) => { if (e.key === 'Escape') { renderTour(-1); el.tourToggle.focus(); } });

    // ── comenzi ──────────────────────────────────────────────────────────────
    const v = () => S.viewer;
    el.play.addEventListener('click', () => { if (!v()) return; v().state.playing ? v().pause() : v().play(); });
    el.steps.forEach((b) => b.addEventListener('click', () => v() && v().stepPhase(Number(b.dataset.labStep))));
    el.speed.addEventListener('change', () => v() && v().setSpeed(el.speed.value));
    el.phases.forEach((b) => b.addEventListener('click', () => v() && v().gotoPhase(Number(b.dataset.labPhase))));
    el.toggles.explode.addEventListener('click', () => v() && v().setExplode(v().state.explode > 0.5 ? 0 : 1));
    el.explode.addEventListener('input', () => v() && v().setExplode(Number(el.explode.value) / 100, false));
    el.toggles.wire.addEventListener('click', () => v() && v().setWire(!(v().state.wire > 0.5)));
    el.toggles.section.addEventListener('click', () => v() && v().setSection(!v().state.section));
    el.reset.addEventListener('click', () => v() && v().resetView());
    const enable = (on) => [el.play, ...el.steps, el.speed, ...Object.values(el.toggles), el.explode, el.reset, ...el.phases].forEach((b) => { b.disabled = !on; });

    function toStatic(message) {
        root.dataset.labMode = 'static';
        enable(false);
        el.fallback.hidden = false;
        if (message) el.status.textContent = '';
        S.viewer = null;
    }

    // ── încărcare leneșă a vizualizatorului ─────────────────────────────────
    const api = { data, select, tour: renderTour, get viewer() { return S.viewer; }, ready: Promise.resolve(null) };
    root.__lab = api;
    root.classList.add('is-ready');
    if (!use3d) { toStatic(); return api; }

    api.ready = new Promise((resolve) => {
        const start = () => {
            root.dataset.labMode = 'loading';
            el.status.textContent = ui.loading || '';
            import('./lab-viewer.js').then(({ createViewer }) => {
                const viewer = createViewer(stageEl, {
                    components: data.components, hotspots: hotspotEls, mobile: cap.mobile, reduced: cap.reduced,
                    onSelect: (key) => renderSelection(key),
                    onState: renderState,
                    onCycle: () => track('engineering_simulation_completed'),
                    onLost: () => toStatic(),
                });
                S.viewer = viewer;
                root.dataset.labMode = 'live';
                if (cap.reduced) root.dataset.labReduced = 'true';
                el.status.textContent = cap.reduced ? ui.reduced || '' : '';
                el.chip.hidden = false;
                enable(true);
                if (cap.reduced) { el.play.disabled = true; el.speed.disabled = true; }
                if (S.selected) viewer.select(S.selected);
                if (S.tour >= 0) { viewer.setTourLayout(true); viewer.applyTour(tourSteps[S.tour]); }
                resolve(viewer);
            }).catch((err) => { console.warn('[lab] 3D indisponibil.', err); toStatic(); resolve(null); });
        };
        if (!('IntersectionObserver' in window)) return start();
        const io = new IntersectionObserver((en) => { if (en.some((e) => e.isIntersecting)) { io.disconnect(); start(); } }, { rootMargin: '300px 0px' });
        io.observe(stageEl);
    });
    return api;
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => initLab(), { once: true }); else initLab();
