const { chromium } = require('playwright');
const fs = require('fs');

const BASE = process.env.SMOKE_BASE || 'http://host.docker.internal:8082';
const MOBILE = '13715021042';
const CODE = '191919';

const report = { pages: {}, cross_page_errors: [] };

function makeLogger(pageName) {
  const issues = { console_errors: [], console_warnings: [], page_errors: [], network_failures: [], http_4xx_5xx: [] };
  return { issues, attach(page) {
    page.on('console', msg => {
      const text = msg.text();
      const type = msg.type();
      if (type === 'error') issues.console_errors.push(text);
      else if (type === 'warning') issues.console_warnings.push(text);
    });
    page.on('pageerror', err => issues.page_errors.push(err.message + '\n' + (err.stack||'').split('\n').slice(0,3).join('\n')));
    page.on('requestfailed', req => issues.network_failures.push(`${req.method()} ${req.url()} — ${req.failure()?.errorText}`));
    page.on('response', async resp => {
      const status = resp.status();
      if (status >= 400) {
        let body = '';
        try { body = (await resp.text()).slice(0, 200); } catch {}
        issues.http_4xx_5xx.push(`${status} ${resp.request().method()} ${resp.url()} ${body ? '→ '+body : ''}`);
      }
    });
  }};
}

async function waitStable(page, ms=1500) { await page.waitForTimeout(ms); }

async function capturePage(browser, name, path) {
  console.log(`\n=== ${name} (${path}) ===`);
  const ctx = await browser.newContext({ viewport: { width: 375, height: 812 }, userAgent: 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1' });
  const logger = makeLogger(name);
  const page = await ctx.newPage();
  logger.attach(page);

  // seed token from login (done once up-front by caller)
  if (global.AUTH_TOKEN) {
    await ctx.addInitScript(token => {
      try { window.localStorage.setItem('uni_id_token', token); } catch {}
    }, global.AUTH_TOKEN);
  }

  let navError = null;
  try { await page.goto(BASE + path, { waitUntil: 'domcontentloaded', timeout: 15000 }); } catch (e) { navError = e.message; }
  await waitStable(page, 3000);

  const screenshot = `/work/screenshots/${name}.png`;
  try { await page.screenshot({ path: screenshot, fullPage: true }); } catch (e) { logger.issues.page_errors.push('screenshot failed: '+e.message); }

  // DOM snapshot — does the page have visible content?
  const bodyText = await page.evaluate(() => document.body?.innerText?.slice(0, 300) || '').catch(() => '');
  const title = await page.title().catch(() => '');
  const url = page.url();

  report.pages[name] = { path, url, title, body_preview: bodyText.replace(/\n+/g,' | '), nav_error: navError, screenshot, ...logger.issues };
  await ctx.close();
}

(async () => {
  fs.mkdirSync('/work/screenshots', { recursive: true });
  const browser = await chromium.launch({ headless: true });

  // Step 1: login through the UI to get a real token in storage
  console.log('=== LOGIN ===');
  const loginCtx = await browser.newContext({ viewport: { width: 375, height: 812 } });
  const loginLogger = makeLogger('login');
  const loginPage = await loginCtx.newPage();
  loginLogger.attach(loginPage);
  let navError = null;
  try { await loginPage.goto(BASE + '/#/pages/login/index', { waitUntil: 'domcontentloaded', timeout: 15000 }); } catch (e) { navError = e.message; }
  await waitStable(loginPage, 3000);
  await loginPage.screenshot({ path: '/work/screenshots/00-login-initial.png', fullPage: true });

  // Fill login form — find inputs
  try {
    const inputs = await loginPage.$$('input');
    if (inputs.length >= 2) {
      await inputs[0].fill(MOBILE);
      await inputs[1].fill(CODE);
      await waitStable(loginPage, 500);
      // find the 登录 button and click it
      const btns = await loginPage.$$('button, .u-btn, [data-v] button');
      for (const b of btns) {
        const t = (await b.innerText().catch(() => '')).trim();
        if (t && (t.includes('登录') || t.toLowerCase().includes('login'))) { await b.click(); break; }
      }
      await waitStable(loginPage, 3000);
    } else {
      loginLogger.issues.page_errors.push(`expected ≥2 inputs, found ${inputs.length}`);
    }
  } catch (e) {
    loginLogger.issues.page_errors.push('login fill/click error: '+e.message);
  }
  await loginPage.screenshot({ path: '/work/screenshots/01-login-after-submit.png', fullPage: true });

  // Extract token from localStorage
  const storage = await loginPage.evaluate(() => JSON.stringify(Object.assign({}, localStorage))).catch(() => '{}');
  let tokenFound = null;
  try {
    const parsed = JSON.parse(storage);
    for (const [k, v] of Object.entries(parsed)) {
      if (/token/i.test(k) && typeof v === 'string' && v.length > 10) { tokenFound = { key: k, value: v }; break; }
    }
  } catch {}
  const finalUrl = loginPage.url();
  report.pages['login'] = { path: '/#/pages/login/index', url: finalUrl, nav_error: navError, token_found: tokenFound, localStorage_keys: Object.keys(JSON.parse(storage||'{}')), ...loginLogger.issues };
  await loginCtx.close();

  if (tokenFound) { global.AUTH_TOKEN = tokenFound.value; console.log('Got token:', tokenFound.key, '=', tokenFound.value.slice(0,20)+'...'); }
  else { console.log('WARNING: no token found in localStorage, post-login pages will probably 401'); }

  // Step 2: walk each tab
  const tabs = [
    ['book',     '/#/pages/book/index'],
    ['seat',     '/#/pages/seat/index'],
    ['customer', '/#/pages/customer/index'],
    ['user',     '/#/pages/user/index'],
  ];
  for (const [name, path] of tabs) await capturePage(browser, name, path);

  await browser.close();
  fs.writeFileSync('/work/report.json', JSON.stringify(report, null, 2));
  console.log('\n=== REPORT WRITTEN TO /work/report.json ===');
})().catch(e => { console.error('FATAL:', e); process.exit(1); });
