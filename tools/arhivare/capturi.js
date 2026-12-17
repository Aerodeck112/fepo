// Capturi de ecran desktop + mobil pentru șabloanele publice (pagină întreagă).
// Utilizare: node capturi.js <director_iesire> <url1> <url2> ...
const { chromium, devices } = require('playwright');
const fs = require('fs');
const path = require('path');

(async () => {
  const [out, ...urls] = process.argv.slice(2);
  fs.mkdirSync(out, { recursive: true });
  const browser = await chromium.launch();
  const profiles = {
    desktop: { viewport: { width: 1440, height: 900 }, deviceScaleFactor: 1 },
    mobil: { ...devices['iPhone 13'] },
  };
  for (const [name, opts] of Object.entries(profiles)) {
    const ctx = await browser.newContext({ ...opts, locale: 'ro-RO' });
    for (const url of urls) {
      const page = await ctx.newPage();
      const slug = (new URL(url).pathname.replace(/^\/|\/$/g, '') || 'acasa').replace(/\//g, '__');
      try {
        await page.goto(url, { waitUntil: 'networkidle', timeout: 60000 });
        // derulează ca să declanșeze lazy loading, apoi revine sus
        await page.evaluate(async () => {
          for (let y = 0; y < document.body.scrollHeight; y += 600) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); }
          window.scrollTo(0, 0);
        });
        await page.waitForTimeout(800);
        const file = path.join(out, `${slug}--${name}.png`);
        await page.screenshot({ path: file, fullPage: true });
        console.log('ok', name, url);
      } catch (e) {
        console.log('EȘUAT', name, url, e.message.split('\n')[0]);
      }
      await page.close();
    }
    await ctx.close();
  }
  await browser.close();
})();
