/**
 * E2E pentru FEPO Engineering Lab (node + playwright, fără framework).
 *   BASE_URL=http://127.0.0.1:8011 node tests/e2e/lab.e2e.js
 * Iese cu cod ≠ 0 la primul eșec. Chromium headless folosește SwiftShader pentru WebGL.
 */
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
let playwright;
try { playwright = require('playwright'); } catch (e) { playwright = require('/opt/node-tools/node_modules/playwright'); }
const { chromium } = playwright;

const BASE = (process.env.BASE_URL || 'http://127.0.0.1:8011').replace(/\/$/, '');
const URL = BASE + '/engineering-lab';
const GL_ARGS = ['--use-gl=swiftshader', '--enable-unsafe-swiftshader', '--ignore-gpu-blocklist'];
const NOISE = /GL Driver Message|GPU stall|WebGL-0x/;

let failures = 0;
const ok = (cond, msg) => { if (cond) console.log('  ok   ' + msg); else { failures++; console.log('  FAIL ' + msg); } };

async function open(browser, ctxOpts = {}, init = null, url = URL) {
    const ctx = await browser.newContext({ viewport: { width: 1366, height: 768 }, ...ctxOpts });
    const page = await ctx.newPage();
    const errors = [];
    page.on('console', (m) => { if (m.type() === 'error' && !NOISE.test(m.text()) && !/Failed to load resource/.test(m.text())) errors.push(m.text()); });
    page.on('response', (r) => { if (r.status() >= 400) errors.push(`HTTP ${r.status()} ${r.url()}`); });
    page.on('pageerror', (e) => errors.push('pageerror: ' + e.message));
    await page.addInitScript(() => { window.__track = []; window.addEventListener('fepo:track', (e) => window.__track.push(e.detail.event)); });
    if (init) await page.addInitScript(init);
    const res = await page.goto(url, { waitUntil: 'networkidle' });
    return { ctx, page, errors, status: res.status() };
}
const mode = (page) => page.evaluate(() => document.querySelector('[data-lab]').dataset.labMode);

(async () => {
    const browser = await chromium.launch({ args: GL_ARGS });

    console.log('1. încărcare, WebGL, fără erori în consolă');
    {
        const { ctx, page, errors, status } = await open(browser);
        ok(status === 200, 'pagina răspunde 200');
        await page.locator('[data-lab-stage]').scrollIntoViewIfNeeded();
        await page.waitForFunction(() => document.querySelector('[data-lab]').dataset.labMode === 'live', null, { timeout: 90000 }).catch(() => {});
        ok((await mode(page)) === 'live', 'vizualizatorul 3D a pornit (mod live)');
        ok(await page.evaluate(() => { const c = document.querySelector('[data-lab-stage] canvas'); return !!c && !!c.getContext('webgl2') && c.width > 0; }), 'canvas prezent, cu context WebGL2');
        ok(await page.locator('.lab-notice').first().isVisible(), 'avizul „model demonstrativ” este vizibil');
        ok((await page.evaluate(() => window.__track.length)) === 0, 'niciun eveniment de analitice înainte de interacțiune');

        console.log('2. comenzi de vizualizare');
        for (const t of ['wire', 'section']) {
            const b = page.locator(`[data-lab-toggle="${t}"]`);
            await b.click(); await page.waitForTimeout(1200);
            ok((await b.getAttribute('aria-pressed')) === 'true', `comutatorul „${t}” se activează`);
            await b.click(); await page.waitForTimeout(1200);
            ok((await b.getAttribute('aria-pressed')) === 'false', `comutatorul „${t}” se dezactivează`);
        }
        const ex = page.locator('[data-lab-toggle="explode"]');
        await ex.click();
        await page.waitForFunction(() => document.querySelector('[data-lab-explode]').value === '100', null, { timeout: 20000 }).catch(() => {});
        ok((await ex.getAttribute('aria-pressed')) === 'true' && (await page.inputValue('[data-lab-explode]')) === '100', 'vederea explodată ajunge la 100%');
        ok(await page.evaluate(() => document.querySelector('[data-lab]').__lab.viewer.model.state.explode === 1), 'modelul este explodat');
        await page.focus('[data-lab-explode]');
        for (let i = 0; i < 100; i++) await page.keyboard.press('ArrowLeft');
        await page.waitForTimeout(400);
        ok(await page.evaluate(() => document.querySelector('[data-lab]').__lab.viewer.model.state.explode === 0), 'cursorul de explodare funcționează de la tastatură');
        ok((await page.evaluate(() => window.__track)).includes('engineering_lab_opened'), 'engineering_lab_opened la prima interacțiune');

        console.log('3. selecție de la tastatură');
        await page.focus('[data-lab-part="punches"]');
        await page.keyboard.press('Enter');
        await page.waitForTimeout(300);
        ok((await page.getAttribute('[data-lab-part="punches"]', 'aria-pressed')) === 'true', 'componenta este marcată ca selectată');
        ok((await page.textContent('[data-lab-info-title]')).trim().length > 3 && await page.locator('[data-lab-info-card]').isVisible(), 'panoul de informații arată componenta');
        ok(await page.evaluate(() => document.querySelector('[data-lab]').__lab.viewer.model.state.highlight === 'punches'), 'componenta este evidențiată în model');
        await page.focus('[data-lab-stage]');
        const az0 = await page.evaluate(() => document.querySelector('[data-lab]').__lab.viewer.getView().az);
        await page.keyboard.press('ArrowRight'); await page.waitForTimeout(200);
        const az1 = await page.evaluate(() => document.querySelector('[data-lab]').__lab.viewer.getView().az);
        ok(Math.abs(az1 - az0) > 5, 'săgețile rotesc vederea');
        ok((await page.locator('.lab-hotspot:not(.is-hidden)').count()) > 3, 'reperele vizibile sunt afișate peste model');

        console.log('4. ciclul de ștanțare');
        await page.selectOption('[data-lab-speed]', '2');
        await page.click('[data-lab-step="1"]');
        await page.waitForFunction(() => !document.querySelector('[data-lab]').__lab.viewer.state.playing, null, { timeout: 60000 }).catch(() => {});
        ok(await page.evaluate(() => { const p = document.querySelector('[data-lab]').__lab.viewer.state.phase; return p > 0.07 && p < 0.09; }), '„faza următoare” oprește la sfârșitul fazei');
        await page.click('[data-lab-phase="0"]');
        await page.waitForTimeout(300);
        await page.evaluate(() => { const v = document.querySelector('[data-lab]').__lab.viewer; v.pause(); v.playRange(0, 0.0001); });
        await page.waitForTimeout(500);
        await page.click('[data-lab-play]');
        ok((await page.getAttribute('[data-lab-play]', 'aria-pressed')) === 'true', 'butonul de redare trece în starea „pauză”');
        await page.waitForFunction(() => window.__track.includes('engineering_simulation_completed'), null, { timeout: 180000 }).catch(() => {});
        ok((await page.evaluate(() => window.__track)).includes('engineering_simulation_completed'), 'engineering_simulation_completed după un ciclu complet');
        await page.click('[data-lab-play]');

        console.log('5. mod educativ');
        await page.click('[data-lab-tour-toggle]');
        ok(await page.locator('[data-lab-tour]').isVisible(), 'panoul de ghid se deschide');
        const t1 = await page.textContent('[data-lab-tour-title]');
        await page.click('[data-lab-tour-next]');
        ok((await page.textContent('[data-lab-tour-title]')) !== t1, '„Înainte” trece la pasul următor');
        await page.keyboard.press('Escape');
        ok(!(await page.locator('[data-lab-tour]').isVisible()), 'Escape închide ghidul');
        ok(errors.length === 0, 'fără erori în consolă și fără încălcări CSP' + (errors.length ? ': ' + errors.join(' | ').slice(0, 400) : ''));
        await ctx.close();
    }

    console.log('6. fără WebGL: variantă statică');
    {
        const { ctx, page, errors } = await open(browser, {}, () => {
            const orig = HTMLCanvasElement.prototype.getContext;
            HTMLCanvasElement.prototype.getContext = function (type, ...a) { return /webgl/i.test(type) ? null : orig.call(this, type, ...a); };
        });
        await page.waitForTimeout(800);
        ok((await mode(page)) === 'static', 'pagina rămâne în modul static');
        ok((await page.locator('[data-lab-stage] canvas').count()) === 0, 'nu se creează canvas');
        ok(await page.locator('.lab-stage__poster img').isVisible() && await page.evaluate(() => document.querySelector('.lab-stage__poster img').naturalWidth > 0), 'posterul este afișat');
        ok(await page.locator('[data-lab-fallback]').isVisible(), 'mesajul de alternativă este vizibil');
        await page.focus('[data-lab-part="die_plate"]'); await page.keyboard.press('Enter');
        ok(await page.locator('[data-lab-info-card]').isVisible(), 'lista de componente funcționează fără 3D');
        await page.click('[data-lab-tour-toggle]'); await page.click('[data-lab-tour-next]');
        ok((await page.textContent('[data-lab-tour-body]')).length > 40, 'modul educativ funcționează ca text');
        ok(await page.locator('.lab-glossary').isVisible(), 'glosarul este vizibil');
        ok(errors.length === 0, 'fără erori în consolă' + (errors.length ? ': ' + errors.join(' | ').slice(0, 300) : ''));
        await ctx.close();
    }

    console.log('7. mișcare redusă');
    {
        const { ctx, page, errors } = await open(browser, { reducedMotion: 'reduce' });
        await page.locator('[data-lab-stage]').scrollIntoViewIfNeeded();
        await page.waitForFunction(() => document.querySelector('[data-lab]').dataset.labMode === 'live', null, { timeout: 90000 }).catch(() => {});
        ok((await page.getAttribute('[data-lab]', 'data-lab-reduced')) === 'true', 'laboratorul recunoaște preferința');
        ok(await page.locator('[data-lab-play]').isDisabled(), 'redarea continuă este dezactivată');
        await page.click('[data-lab-toggle="explode"]');
        ok(await page.evaluate(() => document.querySelector('[data-lab]').__lab.viewer.model.state.explode === 1), 'explodarea se aplică instant, fără animație');
        await page.click('[data-lab-step="1"]');
        ok(await page.evaluate(() => { const s = document.querySelector('[data-lab]').__lab.viewer.state; return !s.playing && s.phase > 0; }), 'fazele se parcurg pas cu pas, fără redare');
        ok(errors.length === 0, 'fără erori în consolă' + (errors.length ? ': ' + errors.join(' | ').slice(0, 300) : ''));
        await ctx.close();
    }
    {
        const { ctx, page, status } = await open(browser, { reducedMotion: 'reduce' }, null, BASE + '/_dev/hero');
        if (status === 200) {
            await page.waitForFunction(() => ['static', 'poster'].includes(document.querySelector('[data-hero-die]').dataset.heroState) && !document.querySelector('[data-hero-die]').dataset.heroState.includes('loading'), null, { timeout: 60000 }).catch(() => {});
            await page.waitForTimeout(1500);
            await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight / 2));
            await page.waitForTimeout(600);
            const d = await page.evaluate(() => ({ ...document.querySelector('[data-hero-die]').dataset }));
            ok(d.heroState === 'static' && !d.heroPhase, 'hero: model static, fără secvență legată de derulare');
        } else console.log('  skip hero (/_dev/hero indisponibil fără APP_DEBUG)');
        await ctx.close();
    }

    console.log('8. fără JavaScript');
    {
        const { ctx, page } = await open(browser, { javaScriptEnabled: false });
        ok(await page.locator('.lab-glossary').isVisible() && await page.locator('.lab-cards').isVisible(), 'glosarul și componentele sunt lizibile fără JS');
        ok(!(await page.locator('[data-lab-controls]').isVisible()), 'comenzile interactive sunt ascunse fără JS');
        await ctx.close();
    }

    await browser.close();
    console.log(failures ? `\n${failures} verificări eșuate` : '\nToate verificările au trecut');
    process.exit(failures ? 1 : 0);
})().catch((e) => { console.error(e); process.exit(1); });
