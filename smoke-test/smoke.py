#!/usr/bin/env python3
"""H5 smoke test — walks login + 4 main tabs, captures console/network errors + screenshots."""
import json
import os
import pathlib
from playwright.sync_api import sync_playwright

BASE = os.environ.get('SMOKE_BASE', 'http://localhost:8082')
MOBILE = '13715021042'
CODE = '191919'
OUT = pathlib.Path(__file__).parent
SHOTS = OUT / 'screenshots'
SHOTS.mkdir(exist_ok=True)

report = {'pages': {}}


def make_issues():
    return {'console_errors': [], 'console_warnings': [], 'page_errors': [],
            'network_failures': [], 'http_4xx_5xx': []}


def attach_logger(page, issues):
    def on_console(msg):
        if msg.type == 'error':
            issues['console_errors'].append(msg.text)
        elif msg.type == 'warning':
            issues['console_warnings'].append(msg.text)

    def on_pageerror(err):
        issues['page_errors'].append(str(err).split('\n')[0][:300])

    def on_requestfailed(req):
        issues['network_failures'].append(f"{req.method} {req.url} — {req.failure}")

    def on_response(resp):
        try:
            s = resp.status
            if s >= 400:
                body = ''
                try:
                    body = resp.text()[:200]
                except Exception:
                    pass
                issues['http_4xx_5xx'].append(f"{s} {resp.request.method} {resp.url} {('→ '+body) if body else ''}")
        except Exception:
            pass

    page.on('console', on_console)
    page.on('pageerror', on_pageerror)
    page.on('requestfailed', on_requestfailed)
    page.on('response', on_response)


def capture(browser, name, path, storage_state=None):
    print(f'\n=== {name} ({path}) ===', flush=True)
    ctx = browser.new_context(viewport={'width': 375, 'height': 812},
                              user_agent='Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1',
                              storage_state=storage_state)
    issues = make_issues()
    page = ctx.new_page()
    attach_logger(page, issues)
    nav_error = None
    try:
        page.goto(BASE + path, wait_until='domcontentloaded', timeout=15000)
    except Exception as e:
        nav_error = str(e)[:300]
    page.wait_for_timeout(3500)
    screenshot = str(SHOTS / f'{name}.png')
    try:
        page.screenshot(path=screenshot, full_page=True)
    except Exception as e:
        issues['page_errors'].append('screenshot failed: ' + str(e)[:200])
    try:
        body_text = page.evaluate('() => document.body?.innerText?.slice(0,400) || ""')
    except Exception:
        body_text = ''
    try:
        title = page.title()
    except Exception:
        title = ''
    url = page.url
    report['pages'][name] = {
        'path': path, 'url': url, 'title': title,
        'body_preview': ' | '.join(body_text.split('\n'))[:400],
        'nav_error': nav_error, 'screenshot': screenshot, **issues
    }
    ctx.close()


def main():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)

        # LOGIN
        print('=== LOGIN ===', flush=True)
        ctx = browser.new_context(viewport={'width': 375, 'height': 812})
        issues = make_issues()
        page = ctx.new_page()
        attach_logger(page, issues)
        nav_error = None
        try:
            page.goto(BASE + '/#/pages/login/index', wait_until='domcontentloaded', timeout=15000)
        except Exception as e:
            nav_error = str(e)[:300]
        page.wait_for_timeout(3500)
        page.screenshot(path=str(SHOTS / '00-login-initial.png'), full_page=True)

        try:
            inputs = page.query_selector_all('input')
            print(f'Found {len(inputs)} inputs', flush=True)
            if len(inputs) >= 2:
                inputs[0].fill(MOBILE)
                inputs[1].fill(CODE)
                page.wait_for_timeout(500)
                # Find 登录 button
                btns = page.query_selector_all('button')
                clicked = False
                for b in btns:
                    try:
                        t = (b.inner_text() or '').strip()
                    except Exception:
                        t = ''
                    if '登录' in t or t.lower() == 'login':
                        b.click()
                        clicked = True
                        print(f'Clicked login button with text: {t!r}', flush=True)
                        break
                if not clicked:
                    # fallback: click first u-button style
                    ubtns = page.query_selector_all('.u-btn, .login-btn button, .login-btn *')
                    if ubtns:
                        ubtns[0].click()
                        print('Clicked fallback button', flush=True)
                    else:
                        issues['page_errors'].append('no login button found')
                page.wait_for_timeout(4000)
            else:
                issues['page_errors'].append(f'expected ≥2 inputs, found {len(inputs)}')
        except Exception as e:
            issues['page_errors'].append('login flow error: ' + str(e)[:200])

        page.screenshot(path=str(SHOTS / '01-login-after-submit.png'), full_page=True)
        # Inspect localStorage
        try:
            ls = page.evaluate('() => JSON.stringify(Object.assign({}, localStorage))')
            ls_obj = json.loads(ls) if ls else {}
        except Exception:
            ls_obj = {}
        report['pages']['login'] = {
            'path': '/#/pages/login/index', 'url': page.url,
            'nav_error': nav_error,
            'localStorage_keys': list(ls_obj.keys()),
            'localStorage_sample': {k: (v[:40] + '...' if isinstance(v, str) and len(v) > 40 else v) for k, v in ls_obj.items()},
            **issues
        }
        storage_state = ctx.storage_state()
        ctx.close()

        # 4 MAIN TABS — reuse storage so token persists
        tabs = [
            ('book',     '/#/pages/book/index'),
            ('seat',     '/#/pages/seat/index'),
            ('customer', '/#/pages/customer/index'),
            ('user',     '/#/pages/user/index'),
        ]
        for name, path in tabs:
            capture(browser, name, path, storage_state=storage_state)

        browser.close()

    (OUT / 'report.json').write_text(json.dumps(report, indent=2, ensure_ascii=False))
    print(f'\n=== REPORT WRITTEN TO {OUT / "report.json"} ===', flush=True)


if __name__ == '__main__':
    main()
