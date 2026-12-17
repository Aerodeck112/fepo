// Verifică copia offline cu originea veche indisponibilă: toate cererile http(s) sunt blocate.
// Raportează, pentru fiecare pagină, cererile care ar fi mers la argento-group.com (dependențe
// rămase de site-ul vechi), cererile externe și fișierele locale lipsă.
// Utilizare: node verifica-offline.js <director_captura>
const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');
const http = require('http');

(async () => {
  const root = path.resolve(process.argv[2]);
  const offline = path.join(root, 'offline');
  const pages = [];
  (function walk(d) {
    for (const f of fs.readdirSync(d)) {
      const p = path.join(d, f);
      if (fs.statSync(p).isDirectory()) walk(p);
      else if (p.endsWith('.html') && !p.endsWith(path.join('offline', 'index.html'))) pages.push(p);
    }
  })(offline);
  // servim arhiva printr-un server local (file:// blochează fonturile și nu reflectă un hosting real)
  const mime = { '.html': 'text/html; charset=utf-8', '.css': 'text/css', '.js': 'application/javascript', '.svg': 'image/svg+xml',
    '.webp': 'image/webp', '.png': 'image/png', '.jpg': 'image/jpeg', '.jpeg': 'image/jpeg', '.woff2': 'font/woff2', '.woff': 'font/woff', '.pdf': 'application/pdf' };
  const server = http.createServer((req, res) => {
    const p = path.join(root, decodeURIComponent(new URL(req.url, 'http://x').pathname));
    if (!p.startsWith(root) || !fs.existsSync(p) || fs.statSync(p).isDirectory()) { res.writeHead(404); return res.end(); }
    res.writeHead(200, { 'content-type': mime[path.extname(p).toLowerCase()] || 'application/octet-stream' });
    fs.createReadStream(p).pipe(res);
  }).listen(0, '127.0.0.1');
  await new Promise(r => server.on('listening', r));
  const local = `http://127.0.0.1:${server.address().port}`;
  const browser = await chromium.launch();
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  const report = [];
  for (const file of pages.sort()) {
    const page = await ctx.newPage();
    const r = { page: path.relative(offline, file), vechi: new Set(), externe: new Set(), lipsa: new Set() };
    await page.route(/^https?:/, route => {
      const u = route.request().url();
      if (u.startsWith(local)) return route.continue();
      if (/argento-group\.com/.test(u)) r.vechi.add(u); else r.externe.add(new URL(u).host);
      route.abort();
    });
    page.on('response', resp => { if (resp.url().startsWith(local) && resp.status() === 404) r.lipsa.add(decodeURIComponent(resp.url().slice(local.length))); });
    try {
      await page.goto(local + '/' + path.relative(root, file).split(path.sep).map(encodeURIComponent).join('/'), { waitUntil: 'load', timeout: 30000 });
      await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 800) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 40)); } });
      await page.waitForTimeout(300);
    } catch (e) { r.eroare = e.message.split('\n')[0]; }
    report.push({ page: r.page, vechi: [...r.vechi], externe: [...r.externe], lipsa: [...r.lipsa], eroare: r.eroare });
    await page.close();
  }
  await browser.close();
  server.close();
  fs.writeFileSync(path.join(root, 'verificare-offline.json'), JSON.stringify(report, null, 1));
  const tot = k => new Set(report.flatMap(x => x[k])).size;
  console.log(`pagini: ${report.length}; cereri spre site-ul vechi (unice): ${tot('vechi')}; fișiere locale lipsă: ${tot('lipsa')}; gazde externe: ${[...new Set(report.flatMap(x => x.externe))].join(', ')}`);
})();
