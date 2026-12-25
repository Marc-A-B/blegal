// bLEGAL UI checks (Playwright). Run from any folder where `require('playwright')` resolves:
//   node tools/ui_check.js            (serves site/ itself on port 8765)
// Exit 0 with "UI OK" when every check passes.
const { chromium } = require('playwright');
const http = require('http');
const fs = require('fs');
const path = require('path');

const SITE = path.resolve(__dirname, '..', 'site');
const TYPES = { '.html': 'text/html', '.css': 'text/css', '.js': 'text/javascript', '.png': 'image/png', '.jpg': 'image/jpeg', '.webp': 'image/webp', '.woff2': 'font/woff2', '.ico': 'image/x-icon' };
const server = http.createServer((req, res) => {
  const p = path.join(SITE, decodeURIComponent(req.url.split('?')[0]).replace(/\/$/, '/index.html'));
  fs.readFile(p, (err, data) => {
    if (err) { res.writeHead(404); return res.end(); }
    res.writeHead(200, { 'Content-Type': TYPES[path.extname(p)] || 'application/octet-stream' });
    res.end(data);
  });
}).listen(8765);

const failures = [];
const check = (ok, msg) => { if (!ok) failures.push(msg); };

(async () => {
  const browser = await chromium.launch();
  const base = 'http://localhost:8765/';

  // Phone: call bar visible and never hides the last footer line or the contact form button
  const phone = await browser.newPage({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2 });
  for (const page of ['index.html', 'contact.html', 'real-estate-law.html']) {
    await phone.goto(base + page);
    const bar = await phone.$('.callbar');
    check(bar && await bar.isVisible(), `${page}: call bar not visible on phone`);
    if (!bar) continue;
    check(await phone.$('.callbar a[href^="tel:"]'), `${page}: call bar has no tel: link`);
    await phone.evaluate(() => window.scrollTo({ top: document.body.scrollHeight, behavior: 'instant' }));
    const covered = await phone.evaluate(() => {
      const last = document.querySelector('.site-footer__bottom p');
      return last.getBoundingClientRect().bottom > document.querySelector('.callbar').getBoundingClientRect().top + 1;
    });
    check(!covered, `${page}: call bar covers the last footer line`);
  }
  await phone.goto(base + 'contact.html');
  const hidden = await phone.evaluate(() => {
    const btn = document.querySelector('form button[type="submit"]');
    btn.scrollIntoView({ block: 'end', behavior: 'instant' });
    const r = btn.getBoundingClientRect();
    const el = document.elementFromPoint(r.left + r.width / 2, r.top + r.height / 2);
    return !(el === btn || btn.contains(el));
  });
  check(!hidden, 'contact.html: call bar covers the Send message button');

  // Retina logo: header logo offers a 2x image that is really 2x
  await phone.goto(base + 'index.html');
  const logo = await phone.$eval('.brand img', (img) => ({ srcset: img.getAttribute('srcset') || '', current: img.currentSrc }));
  check(/logo-2x\.png 2x/.test(logo.srcset), 'header logo has no 2x srcset');
  check(/logo-2x\.png$/.test(logo.current), 'phone at 2x does not load logo-2x.png');

  // Desktop: bar hidden
  const desk = await browser.newPage({ viewport: { width: 1280, height: 900 } });
  await desk.goto(base + 'index.html');
  const deskBar = await desk.$('.callbar');
  check(!deskBar || !(await deskBar.isVisible()), 'call bar visible on desktop');

  await browser.close();
  server.close();
  if (failures.length) { console.log(failures.join('\n') + `\nUI FAILED: ${failures.length}`); process.exit(1); }
  console.log('UI OK');
})();
