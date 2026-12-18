import { track } from './consent.js';
import { t, urls, locale, projectTypes } from './i18n.js';

const PREFILL_KEY = 'fepo_ai_prefill';
const LABELS = {
  project_type: t('Tipul proiectului'), part_name: t('Denumirea piesei'), description: t('Descriere'), material: t('Material'),
  thickness: t('Grosimea materialului'), dimensions: t('Dimensiuni'), tolerances: t('Toleranțe solicitate'), quantity: t('Cantitate'),
  annual_volume: t('Volum anual de producție'), deadline: t('Termen estimat'), deadline_note: t('Detalii despre termen'),
};
// Doar câmpurile tehnice ale formularului; datele de contact nu trec niciodată prin propunere.
const PREFILL_FIELDS = Object.keys(LABELS);
let ready = false;
let panel; let log; let form; let input; let busy = false;

const csrf = () => document.querySelector('meta[name=csrf-token]')?.content || '';

function add(role, text) {
  const p = document.createElement('p');
  p.className = 'ai-msg ai-msg--' + role;
  p.textContent = text;
  log.appendChild(p);
  log.scrollTop = log.scrollHeight;
  return p;
}

function addLinks(links) {
  const p = document.createElement('p');
  p.className = 'ai-msg ai-msg--system';
  links.forEach((l, i) => {
    const a = document.createElement('a');
    a.href = l.url; a.textContent = l.label;
    if (i) p.append(', ');
    p.appendChild(a);
  });
  log.appendChild(p);
}

function addPrefill(raw) {
  const data = {};
  PREFILL_FIELDS.forEach((k) => { if (typeof raw[k] === 'string' && raw[k]) data[k] = raw[k]; });
  if (!Object.keys(data).length) return;
  const box = document.createElement('div');
  box.className = 'ai-prefill';
  const h = document.createElement('strong');
  h.textContent = t('Propunere pentru formularul de ofertă');
  const dl = document.createElement('dl');
  Object.entries(data).forEach(([k, v]) => {
    const d = document.createElement('div');
    const dt = document.createElement('dt'); dt.textContent = LABELS[k] || k;
    const dd = document.createElement('dd'); dd.textContent = k === 'project_type' ? ((projectTypes && projectTypes[v]) || v) : v;
    d.append(dt, dd); dl.appendChild(d);
  });
  const btn = document.createElement('button');
  btn.type = 'button'; btn.className = 'btn btn--sm';
  btn.textContent = t('Completează formularul cu aceste date');
  btn.addEventListener('click', () => {
    try { sessionStorage.setItem(PREFILL_KEY, JSON.stringify(data)); } catch (_) { /* ignore */ }
    track('ai_prefill_accepted', {});
    location.href = (urls.quote || '/solicita-oferta') + '#formular';
  });
  const note = document.createElement('p');
  note.className = 'small';
  note.textContent = t('Nimic nu se trimite până nu verificați și trimiteți formularul. Datele de contact le completați dumneavoastră.');
  box.append(h, dl, btn, note);
  log.appendChild(box);
  log.scrollTop = log.scrollHeight;
}

async function send(text) {
  if (busy) return;
  busy = true;
  add('user', text);
  const typing = add('system', t('Asistentul scrie…'));
  typing.className = 'ai-typing';
  try {
    const res = await fetch('/asistent/mesaj', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
      body: JSON.stringify({ message: text, locale }),
      credentials: 'same-origin',
    });
    const data = await res.json().catch(() => ({}));
    typing.remove();
    if (!res.ok) {
      add('system', (data.error || data.message || t('Asistentul nu poate răspunde acum.')) + ' ' + (data.fallback || ''));
      if (data.links) addLinks(data.links);
      return;
    }
    add('assistant', data.reply);
    if (data.prefill && Object.keys(data.prefill).length) addPrefill(data.prefill);
    if (data.remaining <= 3) add('system', t('Mai puteți trimite :n mesaje în această conversație.', { n: data.remaining }));
  } catch (_) {
    typing.remove();
    add('system', t('Conexiunea a eșuat. Puteți folosi formularul de ofertă.'));
    addLinks([{ label: t('Formular de ofertă'), url: urls.quote || '/solicita-oferta' }]);
  } finally {
    busy = false;
  }
}

async function init() {
  panel = document.querySelector('[data-ai-panel]');
  log = panel.querySelector('[data-ai-log]');
  form = panel.querySelector('[data-ai-form]');
  input = form.querySelector('textarea');
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const t = input.value.trim();
    if (!t) return;
    input.value = '';
    send(t);
  });
  input.addEventListener('keydown', (e) => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); } });
  panel.querySelector('[data-ai-close]').addEventListener('click', close);
  panel.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  panel.querySelector('[data-ai-delete]').addEventListener('click', async () => {
    await fetch('/asistent/conversatie', { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrf(), Accept: 'application/json' }, credentials: 'same-origin' });
    [...log.children].slice(1).forEach((c) => c.remove());
    add('system', t('Conversația a fost ștearsă.'));
  });
  try {
    const res = await fetch('/asistent/istoric', { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
    const data = await res.json();
    (data.messages || []).forEach((m) => add(m.role, m.text));
  } catch (_) { /* ignore */ }
  ready = true;
}

function close() {
  panel.hidden = true;
  document.querySelector('[data-ai-open]').hidden = false;
  document.querySelector('[data-ai-open]').focus();
}

export async function openAssistant() {
  if (!ready) await init();
  panel.hidden = false;
  document.querySelector('[data-ai-open]').hidden = true;
  input.focus();
  track('ai_chat_open', {});
}
