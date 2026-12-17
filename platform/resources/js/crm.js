/*
 * CRM – kanban cu drag-and-drop (evenimente HTML5 + fetch cu token CSRF).
 * Fără JavaScript, pe ecrane tactile sau doar cu tastatura, fiecare card are lista „Mută în” + buton,
 * care trimite același formular către același endpoint.
 */
const board = document.querySelector('[data-kanban][data-kanban-editable]');

if (board) {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const status = document.querySelector('[data-kanban-status]');
  const say = (text) => { if (status) status.textContent = text; };
  let dragged = null;
  let origin = null;

  const columnOf = (el) => el.closest('[data-stage]');
  const listOf = (col) => col.querySelector('[data-list]');
  const recount = () => {
    board.querySelectorAll('[data-stage]').forEach((col) => {
      const badge = col.querySelector('[data-count]');
      if (badge && badge.dataset.server) badge.textContent = badge.dataset.server;
    });
  };

  /* cardul după care trebuie inserat, în funcție de poziția verticală a cursorului */
  const cardAfter = (list, y) => {
    let best = null;
    let bestOffset = Number.NEGATIVE_INFINITY;
    list.querySelectorAll('[data-card]:not(.is-dragging)').forEach((card) => {
      const box = card.getBoundingClientRect();
      const offset = y - box.top - box.height / 2;
      if (offset < 0 && offset > bestOffset) { bestOffset = offset; best = card; }
    });
    return best;
  };

  async function save(card, col) {
    const stage = col.dataset.stage;
    const body = { stage, order: [...listOf(col).querySelectorAll('[data-card]')].map((c) => Number(c.dataset.id)) };
    if (stage === 'pierdut' && origin.col !== col) {
      const reason = window.prompt('Motivul pierderii (opțional):', '');
      if (reason === null) { restore(card); return; }
      body.lost_reason = reason.slice(0, 255);
    }
    card.classList.add('is-saving');
    try {
      const res = await fetch(card.dataset.url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(body),
      });
      if (!res.ok) throw new Error(String(res.status));
      const data = await res.json();
      const select = card.querySelector('select[name="stage"]');
      if (select) select.value = data.stage;
      board.querySelectorAll('[data-stage]').forEach((c) => {
        const badge = c.querySelector('[data-count]');
        if (badge) { badge.dataset.server = String(data.counts?.[c.dataset.stage] ?? 0); }
      });
      recount();
      say(data.moved ? `Mutat în etapa ${data.label}.` : 'Ordinea a fost salvată.');
    } catch (e) {
      restore(card);
      say('Mutarea nu a putut fi salvată.');
      window.alert('Mutarea nu a putut fi salvată. Reîncărcați pagina și încercați din nou.');
    } finally {
      card.classList.remove('is-saving');
    }
  }

  function restore(card) {
    if (!origin) return;
    origin.list.insertBefore(card, origin.next && origin.next.parentElement === origin.list ? origin.next : null);
  }

  board.addEventListener('dragstart', (e) => {
    const card = e.target.closest?.('[data-card]');
    if (!card) return;
    dragged = card;
    origin = { col: columnOf(card), list: card.parentElement, next: card.nextElementSibling };
    card.classList.add('is-dragging');
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', card.dataset.id);
  });

  board.addEventListener('dragover', (e) => {
    const col = dragged && columnOf(e.target);
    if (!col) return;
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
    board.querySelectorAll('.is-over').forEach((c) => c !== col && c.classList.remove('is-over'));
    col.classList.add('is-over');
    const list = listOf(col);
    const after = cardAfter(list, e.clientY);
    if (after !== dragged.nextElementSibling || dragged.parentElement !== list) list.insertBefore(dragged, after);
  });

  board.addEventListener('drop', (e) => {
    const col = dragged && columnOf(e.target);
    if (!col) return;
    e.preventDefault();
    const card = dragged;
    const moved = origin.col !== col || origin.next !== card.nextElementSibling;
    if (moved) save(card, col);
  });

  board.addEventListener('dragend', () => {
    board.querySelectorAll('.is-over').forEach((c) => c.classList.remove('is-over'));
    dragged?.classList.remove('is-dragging');
    dragged = null;
  });

  /* eliberat în afara tablei: anulează mutarea vizuală */
  document.addEventListener('dragend', (e) => {
    const card = e.target.closest?.('[data-card]');
    if (card && e.dataTransfer?.dropEffect === 'none') restore(card);
  }, true);
}
