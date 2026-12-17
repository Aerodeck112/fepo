// Capturi ale site-ului vechi: node tools/legacy/screenshots.js <dir> <url...>
const { chromium } = require('playwright');
(async () => {
  const [dir, ...urls] = process.argv.slice(2);
  const proxy = process.env.HTTPS_PROXY ? { server: process.env.HTTPS_PROXY } : undefined;
  const b = await chromium.launch({ proxy });
  for (const [tag, vp] of [['desktop', { width: 1440, height: 900 }], ['mobil', { width: 390, height: 844 }]]) {
    const ctx = await b.newContext({ viewport: vp, ignoreHTTPSErrors: false });
    const p = await ctx.newPage();
    for (const u of urls) {
      const name = (new URL(u).pathname.replace(/\//g, '') || 'acasa') + '-' + tag + '.jpg';
      try {
        await p.goto(u, { waitUntil: 'networkidle', timeout: 60000 });
        await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } window.scrollTo(0, 0); });
        await p.waitForTimeout(800);
        await p.screenshot({ path: dir + '/' + name, fullPage: true, type: 'jpeg', quality: 70 });
        console.log('ok', name);
      } catch (e) { console.log('ESEC', u, String(e).slice(0, 120)); }
    }
    await ctx.close();
  }
  await b.close();
})();
