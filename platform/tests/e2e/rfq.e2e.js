/*
 * E2E pentru configuratorul RFQ (5 pași). Node simplu + Playwright, fără alt runner.
 *
 *   BASE_URL=http://127.0.0.1:8012 node tests/e2e/rfq.e2e.js
 *
 * Opțional: SHOTS_DIR=/cale → salvează capturi JPEG ale fiecărui pas (desktop și telefon).
 * Iese cu cod diferit de zero la primul eșec. Fiecare rulare creează două cereri reale în baza
 * de date a aplicației servite (limita anti-abuz este de 6 cereri pe oră pe IP).
 */
import { createRequire } from 'node:module';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium } = require('playwright');

const BASE = (process.env.BASE_URL || 'http://127.0.0.1:8000').replace(/\/$/, '');
const SHOTS = process.env.SHOTS_DIR || '';
const URL_FORM = `${BASE}/solicita-oferta?utm_source=e2e&utm_medium=test`;

let failures = 0;
const ok = (cond, msg) => { if (cond) console.log(`  ok   ${msg}`); else { failures++; console.error(`  FAIL ${msg}`); } };
const shot = async (page, name) => {
  if (!SHOTS) return;
  fs.mkdirSync(SHOTS, { recursive: true });
  // captura de pagină întreagă se face de sus, ca antetul fix să nu acopere formularul; apoi se revine la poziție
  const y = await page.evaluate(() => { const v = window.scrollY; window.scrollTo(0, 0); return v; });
  await page.screenshot({ path: path.join(SHOTS, `${name}.jpg`), type: 'jpeg', quality: 82, fullPage: true });
  await page.evaluate((v) => window.scrollTo(0, v), y);
};
const activeStep = (page) => page.evaluate(() => Number(document.querySelector('.rfq-step.is-active')?.dataset.step || 0));
const next = (page) => page.click('[data-next]');

function fixturePdf() {
  const p = path.join(fs.mkdtempSync(path.join(os.tmpdir(), 'rfq-e2e-')), 'desen-suport.pdf');
  fs.writeFileSync(p, '%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n');
  return p;
}

async function walk(browser, label, viewport) {
  console.log(`\n[${label}] ${viewport.width}×${viewport.height}`);
  const ctx = await browser.newContext({ viewport, locale: 'ro-RO', reducedMotion: 'reduce' });
  const page = await ctx.newPage();
  const events = [];
  const consoleErrors = [];
  page.on('console', (m) => { if (m.type() === 'error') consoleErrors.push(m.text()); });
  page.on('pageerror', (e) => consoleErrors.push(String(e)));
  await page.exposeFunction('__rfqEvent', (d) => events.push(d));
  await page.addInitScript(() => window.addEventListener('fepo:track', (e) => window.__rfqEvent(e.detail)));

  const res = await page.goto(URL_FORM, { waitUntil: 'load' });
  ok(res.status() === 200, 'pagina formularului răspunde 200');
  await page.waitForSelector('form[data-wizard].is-enhanced');
  ok(await page.locator('fieldset.rfq-step').count() === 5, 'cinci pași (fieldset)');
  ok(await activeStep(page) === 1, 'pornește la pasul 1');
  ok((await page.locator('[data-rfq-progress]').innerText()).toLowerCase().includes('pasul 1 din 5'), 'indicatorul arată „Pasul 1 din 5”');
  await shot(page, `${label}-1-tip-proiect`);

  // pasul 1: fără alegere nu se trece mai departe
  await next(page);
  ok(await activeStep(page) === 1, 'pasul 1 nu se validează fără tipul proiectului');
  ok(await page.locator('#rfq-project-type-err').isVisible(), 'eroarea pasului 1 este afișată');
  if (label === 'desktop') await shot(page, `${label}-1-eroare`);
  await page.locator('input[name="project_type"][value="proiectare_fabricare_stanta"]').check({ force: true });
  await next(page);
  ok(await activeStep(page) === 2, 'pasul 2 după alegerea tipului');
  ok(await page.evaluate(() => document.activeElement?.hasAttribute('data-step-heading')), 'focusul este pe titlul pasului');

  // pasul 2: reguli tehnice + bifa de consultanță
  await next(page);
  ok(await activeStep(page) === 2 && await page.locator('#rfq-material-err').isVisible(), 'materialul este cerut fără bifa de consultanță');
  await shot(page, `${label}-2-eroare-validare`);
  await page.locator('[data-consulting]').check({ force: true });
  ok(!(await page.locator('#rfq-material-err').isVisible()), 'bifa de consultanță relaxează câmpurile tehnice');
  await page.locator('[data-consulting]').uncheck({ force: true });
  await page.fill('#rfq-part-name', 'Suport lateral E2E');
  await page.fill('#rfq-material', 'DC04');
  await page.fill('#rfq-thickness', '1,5 mm');
  await page.fill('#rfq-dimensions', '120 × 60 × 25 mm');
  await page.fill('#rfq-quantity', '5.000 buc.');
  await page.locator('input[name="operations[]"][value="decupare"]').check({ force: true });
  await page.locator('input[name="operations[]"][value="indoire"]').check({ force: true });
  await page.locator('input[name="die_type"][value="progresiva"]').check({ force: true });
  await page.fill('#rfq-press-specs', 'Forță, masă și cursă: de stabilit împreună.');
  await shot(page, `${label}-2-specificatii`);
  await next(page);
  ok(await activeStep(page) === 3, 'pasul 3 după specificații');

  // pasul 3: fișier acceptat + fișier respins pe client
  const bad = path.join(path.dirname(fixturePdf()), 'script.exe');
  fs.writeFileSync(bad, 'MZ');
  await page.setInputFiles('#rfq-files', bad);
  ok(await page.locator('#rfq-files-err').isVisible(), 'un tip de fișier nepermis este semnalat imediat');
  await page.locator('[data-file-list] button').first().click();
  await page.setInputFiles('#rfq-files', fixturePdf());
  ok(await page.locator('[data-file-list] .rfq-file').count() === 1, 'fișierul apare în listă cu buton de eliminare');
  ok(!(await page.locator('#rfq-files-err').isVisible()), 'fișierul PDF este acceptat');
  await shot(page, `${label}-3-documentatie`);
  await next(page);
  ok(await activeStep(page) === 4, 'pasul 4 după documentație');

  // pasul 4: câmpuri obligatorii
  await next(page);
  ok(await activeStep(page) === 4 && await page.locator('#rfq-company-err').isVisible(), 'compania este obligatorie');
  ok(await page.locator('#rfq-company').getAttribute('aria-invalid') === 'true', 'câmpul invalid are aria-invalid');
  ok((await page.locator('#rfq-company').getAttribute('aria-describedby')).includes('rfq-company-err'), 'eroarea este legată prin aria-describedby');
  if (label === 'desktop') await shot(page, `${label}-4-eroare-validare`);
  await page.fill('#rfq-company', 'Exemplu Industrial SRL');
  await page.fill('#rfq-vat', 'RO12345678');
  await page.fill('#rfq-city', 'Târgu Mureș');
  await page.fill('#rfq-company-website', 'www.exemplu-industrial.test');
  await page.fill('#rfq-name', 'Ana Popescu');
  await page.fill('#rfq-position', 'Inginer achiziții');
  await page.fill('#rfq-email', 'ana.e2e@exemplu.test');
  await page.fill('#rfq-phone', '+40 721 000 000');
  await page.fill('#rfq-message', 'Cerere de test trimisă de scriptul E2E.');
  await page.locator('#rfq-privacy').check();
  await shot(page, `${label}-4-companie`);

  // reîncărcare: textul rămâne (sessionStorage), fișierele nu
  await page.reload({ waitUntil: 'load' });
  await page.waitForSelector('form[data-wizard].is-enhanced');
  ok(await activeStep(page) === 4, 'după reîncărcare rămâne la pasul 4');
  ok(await page.inputValue('#rfq-company') === 'Exemplu Industrial SRL', 'după reîncărcare textul este păstrat');
  ok(!(await page.locator('#rfq-privacy').isChecked()), 'acordul nu este păstrat în ciornă');
  ok(!(await page.evaluate(() => JSON.stringify(sessionStorage)).then((s) => s.includes('desen-suport'))), 'ciorna nu conține fișiere');
  await page.locator('#rfq-privacy').check();
  await page.click('[data-prev]');
  ok(await activeStep(page) === 3, '„Înapoi” duce la pasul 3');
  await page.setInputFiles('#rfq-files', fixturePdf());
  await next(page);
  await next(page);
  ok(await activeStep(page) === 5, 'pasul 5 (confirmare)');

  // pasul 5: rezumat + legături de modificare
  const summary = await page.locator('[data-rfq-summary]').innerText();
  ok(['Suport lateral E2E', 'DC04', 'Exemplu Industrial SRL', 'ana.e2e@exemplu.test', 'desen-suport.pdf'].every((s) => summary.includes(s)), 'rezumatul conține datele introduse și fișierul');
  ok(await page.locator('.rfq-summary__edit').count() === 4, 'patru legături „Modifică”');
  ok(!/\b(EUR|RON|lei)\b|€/.test(summary), 'rezumatul nu conține prețuri');
  await shot(page, `${label}-5-confirmare`);
  await page.locator('.rfq-summary__edit').nth(1).click();
  ok(await activeStep(page) === 2, '„Modifică” deschide pasul ales');
  await next(page); await next(page); await next(page);
  ok(await activeStep(page) === 5, 'revenire la confirmare');

  await page.waitForTimeout(3200); // filtrul anti-spam respinge formularele trimise în mai puțin de 3 s
  await Promise.all([page.waitForURL(/trimisa|sent|gesendet|elkuldve|izprateno|inviata|envoyee/), page.click('[data-submit]')]);
  const ref = (await page.locator('[data-lead-ref]').innerText().catch(() => '')).trim();
  ok(/^RFQ-\d{4}-\d{5}$/.test(ref), `pagina de confirmare arată numărul RFQ (${ref || 'lipsă'})`);
  await page.waitForTimeout(300);
  await shot(page, `${label}-6-cerere-inregistrata`);

  const names = events.map((e) => e.event);
  ok(names.filter((n) => n === 'rfq_started').length === 1, 'rfq_started emis o singură dată');
  ok([1, 2, 3, 4].every((n) => events.some((e) => e.event === 'rfq_step_completed' && e.step === n)), 'rfq_step_completed pentru pașii 1–4');
  const submitted = events.filter((e) => e.event === 'rfq_submitted');
  ok(submitted.length === 1 && submitted[0].project_type === 'proiectare_fabricare_stanta', 'rfq_submitted emis o dată, cu project_type');
  ok(!JSON.stringify(events).match(/exemplu|Ana|desen-suport|DC04/), 'evenimentele nu conțin date personale, nume de fișiere sau text liber');
  await page.reload({ waitUntil: 'load' });
  await page.waitForTimeout(300);
  ok(events.filter((e) => e.event === 'rfq_submitted').length === 1, 'reîncărcarea confirmării nu re-emite rfq_submitted');
  ok(consoleErrors.length === 0, `fără erori în consolă${consoleErrors.length ? ': ' + consoleErrors.slice(0, 3).join(' | ') : ''}`);
  await ctx.close();
  return ref;
}

async function keyboardOnly(browser) {
  console.log('\n[tastatură] pasul 1 → 2 doar din tastatură');
  const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 }, locale: 'ro-RO', reducedMotion: 'reduce' });
  const page = await ctx.newPage();
  await page.goto(`${BASE}/solicita-oferta`, { waitUntil: 'load' });
  await page.waitForSelector('form[data-wizard].is-enhanced');
  await page.evaluate(() => { sessionStorage.clear(); document.querySelector('#rfq-title').scrollIntoView(); document.querySelector('[data-step="1"] [data-step-heading]').focus(); });
  const name = () => page.evaluate(() => document.activeElement?.getAttribute('name') || document.activeElement?.dataset.next !== undefined && 'next' || '');
  let reached = false;
  for (let i = 0; i < 6 && !reached; i++) { await page.keyboard.press('Tab'); reached = (await name()) === 'project_type'; }
  ok(reached, 'Tab ajunge la grupul de opțiuni „tipul proiectului”');
  const outline = await page.evaluate(() => getComputedStyle(document.activeElement.nextElementSibling).outlineStyle);
  ok(outline !== 'none', 'cardul focalizat are contur de focus vizibil');
  await page.keyboard.press('Space');
  await page.keyboard.press('ArrowDown');
  await page.keyboard.press('ArrowDown');
  const chosen = await page.evaluate(() => document.querySelector('[name="project_type"]:checked')?.value);
  ok(chosen === 'proiectare_fabricare_stanta', `săgețile schimbă opțiunea (${chosen})`);
  reached = false;
  for (let i = 0; i < 6 && !reached; i++) { await page.keyboard.press('Tab'); reached = await page.evaluate(() => document.activeElement?.hasAttribute('data-next')); }
  ok(reached, 'Tab ajunge la butonul „Continuă”');
  await page.keyboard.press('Enter');
  ok(await activeStep(page) === 2, 'Enter pe „Continuă” deschide pasul 2');
  ok(await page.evaluate(() => document.activeElement?.hasAttribute('data-step-heading')), 'focusul se mută pe titlul pasului 2');
  await page.keyboard.press('Tab');
  ok(await page.evaluate(() => document.activeElement?.hasAttribute('data-consulting')), 'următorul Tab ajunge la bifa de consultanță');
  // Enter într-un câmp de text nu trimite formularul incomplet
  await page.focus('#rfq-part-name');
  await page.keyboard.type('Piesă');
  await page.keyboard.press('Enter');
  ok(page.url().includes('/solicita-oferta') && await activeStep(page) === 2, 'Enter într-un câmp nu trimite formularul; pasul 2 cere materialul');
  await ctx.close();
}

async function noJs(browser) {
  console.log('\n[fără JS] formular lung, accesibil');
  const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 }, javaScriptEnabled: false });
  const page = await ctx.newPage();
  await page.goto(`${BASE}/solicita-oferta`, { waitUntil: 'load' });
  const visible = await page.locator('fieldset.rfq-step').evaluateAll((els) => els.filter((e) => e.offsetParent !== null).length);
  ok(visible === 5, 'fără JavaScript toate cele cinci secțiuni sunt vizibile');
  ok(await page.locator('[data-submit]').isVisible(), 'butonul de trimitere este vizibil la final');
  ok(!(await page.locator('[data-wizard-nav]').isVisible()), 'navigarea pe pași este ascunsă fără JavaScript');
  await shot(page, 'desktop-fara-js');
  await ctx.close();
}

const browser = await chromium.launch();
try {
  await walk(browser, 'desktop', { width: 1440, height: 900 });
  await walk(browser, 'telefon', { width: 390, height: 844 });
  await keyboardOnly(browser);
  await noJs(browser);
} catch (e) {
  failures++;
  console.error('\nEroare neașteptată:', e);
} finally {
  await browser.close();
}
console.log(failures ? `\n${failures} verificări eșuate` : '\nToate verificările au trecut');
process.exit(failures ? 1 : 0);
