/* Isolated Linksoft lab only. No production host, real accounts, or external assets. */
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const origin = new URL(process.env.LINKSOFT_LAB_URL || 'http://127.0.0.1:38082');
assert.equal(origin.hostname, '127.0.0.1');
const theme = process.argv[2];
assert.ok(['light', 'dark'].includes(theme));
const out = process.env.LINKSOFT_BILINGUAL_EVIDENCE || path.resolve('bilingual-evidence');
fs.mkdirSync(out, { recursive: true });

(async () => {
    const browser = await chromium.launch({
        executablePath: process.env.CHROMIUM_PATH || '/usr/bin/chromium',
        args: ['--no-sandbox', '--disable-dev-shm-usage'],
    });
    const rows = [];
    try {
        for (const width of [360, 390, 768, 1440]) {
            const context = await browser.newContext({viewport: {width, height: width < 768 ? 844 : 950}});
            await context.route('**/*', route => new URL(route.request().url()).origin === origin.origin
                ? route.continue() : route.abort());
            const page = await context.newPage();
            const probe = new URL('/login?l10n_probe=1', origin);
            const errors = [];
            page.on('pageerror', error => errors.push(error.message));
            let response = await page.goto(probe.href, {waitUntil: 'domcontentloaded'});
            assert.equal(response.status(), 200);
            for (const [locale, direction] of [['ar', 'rtl'], ['en', 'ltr']]) {
                if (locale === 'en') {
                    const toggle = page.locator('.storefront-locale-quick button[value=en]');
                    assert.ok(await toggle.isVisible());
                    await Promise.all([
                        page.waitForURL(probe.href, {waitUntil:'domcontentloaded'}),
                        toggle.press('Enter'),
                    ]);
                    await page.locator('html[lang=en]').waitFor({state:'attached'});
                    assert.equal(page.url(), probe.href);
                    await page.reload({waitUntil: 'domcontentloaded'});
                }
                assert.equal(await page.locator('html').getAttribute('lang'), locale);
                assert.equal(await page.locator('html').getAttribute('dir'), direction);
                const metrics = await page.evaluate(() => ({
                    viewport: document.documentElement.clientWidth,
                    scrollWidth: document.documentElement.scrollWidth,
                    themeStyles: Array.from(document.querySelectorAll('link[rel=stylesheet]'))
                        .map(link => link.getAttribute('href'))
                        .filter(url => url && url.includes('/assets/themes/')),
                }));
                assert.ok(metrics.themeStyles.some(url => url.includes(`/assets/themes/${theme}/`)));
                assert.equal(metrics.scrollWidth, metrics.viewport, `Unexpected horizontal overflow: ${theme}/${locale}/${width}`);
                const name = `${theme}-login-${width}-${locale}.png`;
                await page.screenshot({path:path.join(out,name), timeout:15000});
                rows.push({theme, width, page:'login', locale, direction,
                    contextPreserved:true, filename:name, ...metrics});
            }
            response = await page.goto(new URL('/not-found-l10n-fixture', origin).href, {waitUntil:'domcontentloaded'});
            assert.equal(response.status(), 404);
            assert.equal(await page.locator('html').getAttribute('lang'), 'en');
            assert.equal(await page.locator('html').getAttribute('dir'), 'ltr');
            await page.goto(probe.href, {waitUntil:'domcontentloaded'});
            const back = page.locator('.storefront-locale-quick button[value=ar]');
            assert.ok(await back.isVisible());
            await back.click();
            await page.locator('html[lang=ar]').waitFor({state:'attached'});
            assert.equal(page.url(), probe.href);
            assert.equal(await page.locator('html').getAttribute('lang'), 'ar');
            assert.equal(await page.locator('html').getAttribute('dir'), 'rtl');
            rows.at(-1).roundTripAndErrorPagePassed = true;
            rows.at(-1).browserErrors = errors;
            await context.close();
        }
    } finally {
        fs.writeFileSync(path.join(out,`${theme}.json`), JSON.stringify(rows,null,2) + '\n');
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
