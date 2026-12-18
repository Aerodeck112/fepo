/*
 * Configuratorul RFQ (5 pași) – îmbunătățire progresivă peste formularul din pages/partials/quote.blade.php.
 * Fără acest script formularul rămâne complet funcțional, ca o singură pagină lungă.
 *
 * - validarea de aici doar oglindește regulile de pe server (QuoteController@store), care rămâne cea care decide;
 * - ciorna (text, bife, pasul curent) stă în sessionStorage; fișierele și acordurile NU sunt păstrate niciodată;
 * - evenimentele de analiză pleacă prin `fepo:track` și nu conțin date personale, nume de fișiere sau text liber.
 */
const DRAFT_KEY = 'fepo_rfq_draft';
const STARTED_KEY = 'fepo_rfq_started';
const PREFILL_KEY = 'fepo_ai_prefill';
const NO_DRAFT = ['privacy', 'marketing', 'website', 'files[]', 'stash_remove[]'];
const PREFILL_FIELDS = ['part_name', 'description', 'material', 'thickness', 'dimensions', 'tolerances', 'quantity', 'annual_volume', 'deadline', 'deadline_note'];

const RE = {
  email: /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/,
  phone: /^[0-9+()/.\s-]{6,40}$/,
  vat: /^[A-Za-z0-9][A-Za-z0-9 .\-/]{1,39}$/,
  website: /^(https?:\/\/)?([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,24}(:\d{2,5})?(\/[^\s<>"']*)?$/i,
};

export function track(event, detail = {}) {
  try { window.dispatchEvent(new CustomEvent('fepo:track', { detail: { event, ...detail } })); } catch (_) { /* ignore */ }
}

const store = {
  get(key) { try { return JSON.parse(sessionStorage.getItem(key) || 'null'); } catch (_) { return null; } },
  set(key, v) { try { sessionStorage.setItem(key, JSON.stringify(v)); } catch (_) { /* storage unavailable */ } },
  del(key) { try { sessionStorage.removeItem(key); } catch (_) { /* ignore */ } },
};

/* Pagina de confirmare: evenimentul vine dintr-un flash de sesiune, deci o reîncărcare nu îl mai emite. */
function initConfirmation() {
  const el = document.querySelector('[data-rfq-track]');
  if (!el) return;
  let d = null;
  try { d = JSON.parse(el.getAttribute('data-rfq-track')); } catch (_) { return; }
  if (!d || !d.event) return;
  el.removeAttribute('data-rfq-track');
  const detail = {};
  if (d.project_type) detail.project_type = String(d.project_type);
  track(String(d.event), detail);
  if (d.event === 'rfq_submitted') { store.del(DRAFT_KEY); store.del(STARTED_KEY); }
}

const fmtSize = (b) => (b >= 1048576 ? `${(b / 1048576).toFixed(1).replace('.', ',')} MB` : `${Math.max(1, Math.round(b / 1024))} KB`);
const el = (tag, cls, text) => { const e = document.createElement(tag); if (cls) e.className = cls; if (text !== undefined) e.textContent = text; return e; };

export function initWizard() {
  initConfirmation();
  const form = document.querySelector('form[data-wizard]');
  if (!form) return;

  let T = {};
  try { T = JSON.parse(form.querySelector('[data-rfq-i18n]').textContent); } catch (_) { T = {}; }
  const t = (k, p = {}) => Object.entries(p).reduce((s, [a, b]) => s.split(`:${a}`).join(String(b)), String(T[k] ?? k));

  const steps = [...form.querySelectorAll('[data-step]')];
  const total = steps.length;
  const tabs = [...form.querySelectorAll('[data-step-tab]')];
  const nav = form.querySelector('[data-wizard-nav]');
  const prev = form.querySelector('[data-prev]');
  const next = form.querySelector('[data-next]');
  const navMsg = form.querySelector('[data-nav-msg]');
  const progress = form.querySelector('[data-rfq-progress]');
  const summary = form.querySelector('[data-rfq-summary]');
  const fileInput = form.querySelector('[data-files]');
  const fileList = form.querySelector('[data-file-list]');
  const fileStatus = form.querySelector('[data-file-status]');
  const drop = form.querySelector('[data-drop]');
  const consulting = form.querySelector('[data-consulting]');
  const maxFiles = Number(form.dataset.maxFiles);
  const maxBytes = Number(form.dataset.maxBytes);
  const totalBytes = Number(form.dataset.totalBytes);
  const exts = (form.dataset.exts || '').split(',');
  const serverState = form.dataset.serverErrors === '1';
  const reduced = () => window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  let current = Math.min(Math.max(Number(form.dataset.startStep) || 1, 1), total);

  const byName = (name) => [...form.querySelectorAll(`[name="${name}"]`)];
  const value = (name) => (byName(name)[0]?.value || '').trim();
  const box = (name) => form.querySelector(`[data-field="${name}"]`);

  /* ───── erori ───── */
  const setError = (name, message) => {
    const wrap = box(name);
    if (!wrap) return;
    const err = wrap.matches('[data-field="project_type"]') ? form.querySelector('#rfq-project-type-err') : wrap.querySelector('[data-err]');
    wrap.classList.toggle('has-error', Boolean(message));
    const controls = wrap.matches('.rfq-field') || name === 'privacy' ? wrap.querySelectorAll('input:not([type=file]),select,textarea') : [];
    controls.forEach((c) => { if (message) c.setAttribute('aria-invalid', 'true'); else c.removeAttribute('aria-invalid'); });
    if (name === 'files') { if (message) fileInput.setAttribute('aria-invalid', 'true'); else fileInput.removeAttribute('aria-invalid'); }
    if (err) { err.textContent = message || ''; err.hidden = !message; }
  };
  const focusField = (name) => {
    const wrap = box(name);
    const target = wrap?.querySelector('input:not([type=hidden]),select,textarea');
    if (target) target.focus();
  };

  /* ───── fișiere (păstrate doar în memorie, niciodată în sessionStorage) ───── */
  let files = [];
  const syncFiles = () => {
    try {
      const dt = new DataTransfer();
      files.forEach((f) => dt.items.add(f));
      fileInput.files = dt.files;
    } catch (_) { /* browser fără DataTransfer: rămâne selecția nativă */ }
  };
  const fileProblems = () => {
    const out = [];
    let sum = 0;
    if (files.length > maxFiles) out.push(t('file_count'));
    files.forEach((f) => {
      const ext = f.name.includes('.') ? f.name.split('.').pop().toLowerCase() : '';
      sum += f.size;
      if (!exts.includes(ext)) out.push(t('file_type', { name: f.name }));
      else if (f.size === 0) out.push(t('file_empty', { name: f.name }));
      else if (f.size > maxBytes) out.push(t('file_size', { name: f.name }));
    });
    if (sum > totalBytes) out.push(t('file_total'));
    return out;
  };
  const renderFiles = () => {
    fileList.replaceChildren();
    files.forEach((f, i) => {
      const li = el('li', 'rfq-file');
      li.append(el('span', 'rfq-file__n', f.name), el('span', 'rfq-file__s', fmtSize(f.size)));
      const rm = el('button', 'rfq-file__rm', t('remove'));
      rm.type = 'button';
      rm.setAttribute('aria-label', t('remove_name', { name: f.name }));
      rm.addEventListener('click', () => {
        files.splice(i, 1);
        syncFiles();
        renderFiles();
        fileStatus.textContent = t('file_removed', { name: f.name });
        (fileList.querySelector('button') || fileInput).focus();
      });
      li.append(rm);
      fileList.appendChild(li);
    });
    const problems = fileProblems();
    setError('files', problems.join(' '));
  };
  const addFiles = (list) => {
    const added = [...list].filter((f) => !files.some((x) => x.name === f.name && x.size === f.size && x.lastModified === f.lastModified));
    if (!added.length) return;
    files = files.concat(added);
    syncFiles();
    renderFiles();
    fileStatus.textContent = added.map((f) => t('file_added', { name: f.name })).join('. ');
  };
  if (fileInput) {
    form.querySelector('[data-drop-text]')?.removeAttribute('hidden');
    fileInput.addEventListener('change', () => { addFiles(fileInput.files); syncFiles(); });
    ['dragenter', 'dragover'].forEach((ev) => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.add('is-over'); }));
    ['dragleave', 'dragend'].forEach((ev) => drop.addEventListener(ev, () => drop.classList.remove('is-over')));
    drop.addEventListener('drop', (e) => {
      e.preventDefault();
      drop.classList.remove('is-over');
      if (e.dataTransfer?.files?.length) addFiles(e.dataTransfer.files);
    });
  }

  /* ───── ciornă ───── */
  const draftable = () => [...form.elements].filter((c) => c.name && !c.name.startsWith('_') && c.type !== 'hidden' && c.type !== 'file' && c.type !== 'submit' && c.type !== 'button' && !NO_DRAFT.includes(c.name));
  const saveDraft = () => {
    const d = { step: current, f: {} };
    draftable().forEach((c) => {
      if (c.type === 'checkbox') { (d.f[c.name] = d.f[c.name] || []); if (c.checked) d.f[c.name].push(c.value); } else if (c.type === 'radio') { if (c.checked) d.f[c.name] = c.value; } else d.f[c.name] = c.value;
    });
    store.set(DRAFT_KEY, d);
  };
  const restoreDraft = () => {
    const d = store.get(DRAFT_KEY);
    if (!d || typeof d.f !== 'object' || !d.f) return;
    const urlType = new URLSearchParams(location.search).has('tip') && form.querySelector('[name="project_type"]:checked');
    draftable().forEach((c) => {
      const v = d.f[c.name];
      if (v === undefined || v === null) return;
      if (c.type === 'checkbox') c.checked = Array.isArray(v) && v.includes(c.value);
      else if (c.type === 'radio') { if (!(c.name === 'project_type' && urlType)) c.checked = c.value === v; } else if (typeof v === 'string') {
        if (c.tagName === 'SELECT') { if ([...c.options].some((o) => o.value === v)) c.value = v; } else c.value = v.slice(0, c.maxLength > 0 ? c.maxLength : 6000);
      }
    });
    const s = Number(d.step);
    if (!urlType && s >= 1 && s <= total) current = s;
  };
  const prefillFromAssistant = () => {
    const pre = store.get(PREFILL_KEY);
    if (!pre || typeof pre !== 'object') return;
    store.del(PREFILL_KEY);
    let used = false;
    PREFILL_FIELDS.forEach((k) => {
      const c = byName(k)[0];
      if (c && !c.value && typeof pre[k] === 'string' && pre[k]) { c.value = pre[k].slice(0, c.maxLength > 0 ? c.maxLength : 6000); used = true; }
    });
    // Tipul proiectului: doar dacă vizitatorul nu a ales deja unul (din adresă, din ciornă sau de pe server).
    if (typeof pre.project_type === 'string' && pre.project_type && !form.querySelector('[name="project_type"]:checked')) {
      const r = [...form.querySelectorAll('[name="project_type"]')].find((c) => c.value === pre.project_type);
      if (r) { r.checked = true; used = true; }
    }
    if (!used) return;
    form.querySelector('[data-source]').value = 'asistent_ai';
    const note = el('div', 'rfq-alert rfq-alert--info');
    note.setAttribute('role', 'status');
    note.append(el('p', '', t('prefilled')));
    form.querySelector('.rfq__head').after(note);
  };

  /* ───── validare pe pași (oglinda regulilor de pe server) ───── */
  const rules = {
    1: () => (form.querySelector('[name="project_type"]:checked') ? [] : [['project_type', t('project_type')]]),
    2: () => {
      const out = [];
      if (!consulting.checked) {
        if (!value('part_name') && !value('description')) out.push(['part_name', t('part')]);
        if (!value('material')) out.push(['material', t('material')]);
      }
      const d = value('deadline');
      if (d && d < new Date().toISOString().slice(0, 10)) out.push(['deadline', t('deadline')]);
      return out;
    },
    3: () => { const p = fileProblems(); return p.length ? [['files', p.join(' ')]] : []; },
    4: () => {
      const out = [];
      if (value('company').length < 2) out.push(['company', t('company')]);
      if (value('vat') && !RE.vat.test(value('vat'))) out.push(['vat', t('vat')]);
      if (value('company_website') && !RE.website.test(value('company_website'))) out.push(['company_website', t('website')]);
      if (value('name').length < 2) out.push(['name', t('name')]);
      if (!value('email')) out.push(['email', t('email_required')]);
      else if (!RE.email.test(value('email'))) out.push(['email', t('email')]);
      if (value('phone') && !RE.phone.test(value('phone'))) out.push(['phone', t('phone')]);
      if (!form.querySelector('[name="privacy"]').checked) out.push(['privacy', t('privacy')]);
      return out;
    },
    5: () => [],
  };
  const stepFields = { 1: ['project_type'], 2: ['part_name', 'material', 'deadline'], 3: ['files'], 4: ['company', 'vat', 'company_website', 'name', 'email', 'phone', 'privacy'] };
  const validateStep = (n, focus = true) => {
    const errors = rules[n]();
    (stepFields[n] || []).forEach((name) => setError(name, (errors.find((e) => e[0] === name) || [])[1] || ''));
    if (errors.length && focus) {
      navMsg.textContent = t('step_errors');
      if (errors[0][0] === 'project_type') form.querySelector('[name="project_type"]').focus(); else if (errors[0][0] === 'files') fileInput.focus(); else focusField(errors[0][0]);
    } else if (!errors.length) navMsg.textContent = '';
    return errors.length === 0;
  };
  // O eroare dispare imediat ce câmpul este corectat.
  form.addEventListener('input', (e) => {
    const wrap = e.target.closest?.('[data-field]');
    if (wrap && wrap.classList.contains('has-error') && wrap.dataset.field !== 'files') {
      setError(wrap.dataset.field, '');
      if (wrap.dataset.field === 'part_name' || e.target.name === 'description') setError('part_name', '');
    }
    if (e.target.name === 'description') setError('part_name', '');
  });
  form.addEventListener('change', (e) => { if (e.target.name === 'project_type') setError('project_type', ''); if (e.target.name === 'privacy') setError('privacy', ''); });

  const syncConsulting = () => {
    const on = consulting.checked;
    steps[1].classList.toggle('is-consulting', on);
    box('material')?.classList.toggle('is-required', !on);
    const m = byName('material')[0];
    if (m) { if (on) m.removeAttribute('aria-required'); else m.setAttribute('aria-required', 'true'); }
    if (on) { setError('material', ''); setError('part_name', ''); }
  };
  consulting.addEventListener('change', syncConsulting);

  /* ───── rezumat (pasul 5) ───── */
  const labelOf = (wrap) => {
    const l = wrap.querySelector('.rfq-label');
    return l ? [...l.childNodes].filter((n) => n.nodeType === 3).map((n) => n.textContent).join(' ').trim() : '';
  };
  const row = (dl, label, val) => {
    if (!val) return;
    const d = el('div', 'rfq-summary__row');
    d.append(el('dt', '', label), el('dd', '', val));
    dl.appendChild(d);
  };
  const buildSummary = () => {
    summary.replaceChildren();
    for (let n = 1; n < total; n++) {
      const sec = el('section', 'rfq-summary__sec');
      const head = el('div', 'rfq-summary__head');
      const h = el('h4', '', `${String(n).padStart(2, '0')} · ${T.steps?.[n] || ''}`);
      const edit = el('button', 'rfq-summary__edit', t('edit'));
      edit.type = 'button';
      edit.setAttribute('aria-label', t('edit_step', { step: T.steps?.[n] || n }));
      edit.addEventListener('click', () => show(n));
      head.append(h, edit);
      const dl = el('dl', 'rfq-summary__dl');
      if (n === 1) {
        const r = form.querySelector('[name="project_type"]:checked');
        row(dl, T.steps?.[1] || '', r ? r.closest('label').querySelector('.rfq-card__t').textContent.trim() : '');
      } else if (n === 3) {
        const kept = [...form.querySelectorAll('[data-rfq-stash] li')].filter((li) => !li.querySelector('input').checked).map((li) => li.querySelector('[data-stash-name]').textContent.trim());
        row(dl, t('files'), files.map((f) => `${f.name} (${fmtSize(f.size)})`).join('\n'));
        row(dl, t('files_kept'), kept.join('\n'));
        if (!files.length && !kept.length) row(dl, t('files'), t('no_files'));
        const nda = form.querySelector('[name="drawing_after_nda"]');
        if (nda.checked) row(dl, 'NDA', nda.closest('label').querySelector('span').textContent.trim());
      } else {
        if (n === 2 && consulting.checked) row(dl, consulting.closest('label').querySelector('.rfq-consult__t').textContent.trim(), t('yes'));
        steps[n - 1].querySelectorAll('[data-field]').forEach((wrap) => {
          const name = wrap.dataset.field;
          if (name === 'privacy') { row(dl, t('privacy_label'), form.querySelector('[name="privacy"]').checked ? t('accepted') : ''); return; }
          const checks = [...wrap.querySelectorAll('input[type=checkbox]:checked, input[type=radio]:checked')];
          if (wrap.matches('.rfq-group')) { row(dl, labelOf(wrap), checks.map((c) => c.closest('label').querySelector('span').textContent.trim()).join(', ')); return; }
          const c = wrap.querySelector('input,select,textarea');
          if (!c) return;
          let v = c.value.trim();
          if (c.tagName === 'SELECT') v = c.value ? c.options[c.selectedIndex].text : '';
          if (c.type === 'date' && v) { const [y, m, d] = v.split('-'); v = `${d}.${m}.${y}`; }
          row(dl, labelOf(wrap), v);
        });
        if (n === 4 && form.querySelector('[name="marketing"]').checked) row(dl, t('marketing_label'), t('yes'));
      }
      if (!dl.children.length) row(dl, '—', t('none'));
      sec.append(head, dl);
      summary.appendChild(sec);
    }
  };

  /* ───── navigare ───── */
  const show = (n, focus = true) => {
    current = n;
    steps.forEach((s, i) => s.classList.toggle('is-active', i === n - 1));
    tabs.forEach((tab, i) => {
      tab.classList.toggle('is-done', i < n - 1);
      tab.classList.toggle('is-current', i === n - 1);
      if (i === n - 1) tab.setAttribute('aria-current', 'step'); else tab.removeAttribute('aria-current');
    });
    prev.hidden = n === 1;
    next.hidden = n === total;
    nav.classList.toggle('is-last', n === total);
    navMsg.textContent = '';
    progress.textContent = `${t('progress', { n })}: ${T.steps?.[n] || ''}`;
    if (n === total) buildSummary();
    saveDraft();
    if (focus) {
      const h = steps[n - 1].querySelector('[data-step-heading]');
      h.focus({ preventScroll: true });
      const top = form.getBoundingClientRect().top + window.scrollY - 96;
      window.scrollTo({ top: Math.max(0, top), behavior: reduced() ? 'auto' : 'smooth' });
    }
  };
  const goNext = () => {
    if (!validateStep(current)) return;
    track('rfq_step_completed', { step: current });
    show(current + 1);
  };
  next.addEventListener('click', goNext);
  prev.addEventListener('click', () => show(current - 1));
  // Enter într-un câmp de text trece la pasul următor, nu trimite formularul incomplet.
  form.addEventListener('keydown', (e) => {
    if (e.key !== 'Enter' || current === total) return;
    const tgt = e.target;
    if (tgt.tagName === 'INPUT' && !['checkbox', 'radio', 'file', 'submit', 'button'].includes(tgt.type)) { e.preventDefault(); goNext(); }
  });
  // Linkurile din lista de erori a serverului deschid pasul câmpului respectiv.
  form.querySelectorAll('[data-rfq-goto]').forEach((a) => a.addEventListener('click', (e) => {
    e.preventDefault();
    show(Number(a.dataset.rfqGoto) || 1, false);
    const target = form.querySelector(a.getAttribute('href'));
    const ctl = target?.matches('input,select,textarea') ? target : target?.querySelector('input,select,textarea');
    if (ctl) { ctl.focus(); ctl.scrollIntoView({ block: 'center', behavior: reduced() ? 'auto' : 'smooth' }); }
  }));

  /* ───── analiză: prima interacțiune ───── */
  const started = () => {
    if (store.get(STARTED_KEY)) return;
    store.set(STARTED_KEY, 1);
    track('rfq_started');
  };
  ['input', 'change'].forEach((ev) => form.addEventListener(ev, (e) => { if (e.isTrusted !== false) started(); saveDraft(); }));

  /* ───── trimitere ───── */
  form.addEventListener('submit', (e) => {
    for (let n = 1; n < total; n++) {
      if (!validateStep(n, false)) {
        e.preventDefault();
        show(n, false);
        validateStep(n, true);
        return;
      }
    }
    saveDraft();
    const btn = form.querySelector('[data-submit]');
    btn.disabled = true;
    btn.textContent = t('sending');
  });
  // „Înapoi” din browser după o trimitere: butonul redevine activ.
  window.addEventListener('pageshow', (e) => { if (e.persisted) { const b = form.querySelector('[data-submit]'); b.disabled = false; } });

  /* ───── pornire ───── */
  if (!serverState) restoreDraft();
  prefillFromAssistant();
  form.classList.add('is-enhanced');
  nav.hidden = false;
  progress.hidden = false;
  summary.hidden = false;
  form.querySelector('[data-rfq-summary-intro]')?.removeAttribute('hidden');
  syncConsulting();
  show(current, false);
  const alert = form.querySelector('[data-focus]');
  if (alert) alert.focus();
}
