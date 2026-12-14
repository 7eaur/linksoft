/* Disposable MariaDB lab only; fixture pages contain no merchant content. */
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const base = 'http://127.0.0.1:38082';
const out = process.env.LINKSOFT_BILINGUAL_EVIDENCE;
assert.ok(out);
fs.mkdirSync(out, {recursive: true});

(async () => {
    const browser = await chromium.launch({executablePath: process.env.CHROMIUM_PATH,
        args: ['--no-sandbox', '--disable-dev-shm-usage']});
    const matrix = [];
    try {
        for (const theme of ['light','dark']) {
            for (const width of [390,1440]) {
                const context = await browser.newContext({viewport: {width, height: 844}});
                await context.route('**/*', r => r.request().url().startsWith(base + '/') ? r.continue() : r.abort());
                await context.addInitScript(() => localStorage.setItem('cookie_policy_accepted','true'));
                const page = await context.newPage();
                await page.goto(base + '/language/en');
                const url = base + '/cms-pending-browser?theme=' + theme;
                const response = await page.goto(url);
                assert.equal(response.status(), 200);
                assert.equal((await response.allHeaders())['x-robots-tag'], 'noindex, follow');
                assert.equal(await page.locator('html').getAttribute('dir'), 'ltr');
                const pending = page.locator('[data-cms-translation-pending]');
                assert.match(await pending.innerText(), /This page is not available in English yet/);
                const palette = await pending.evaluate(el => ({
                    text: getComputedStyle(el.querySelector('h1')).color,
                    background: getComputedStyle(el).backgroundColor,
                }));
                assert.deepEqual(palette, theme === 'dark'
                    ? {text:'rgb(248, 250, 252)', background:'rgb(24, 28, 45)'}
                    : {text:'rgb(24, 28, 45)', background:'rgb(245, 246, 252)'});
                assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
                await page.screenshot({path:path.join(out, theme+'-'+width+'-en-pending.png'),animations:'disabled'});
                await pending.getByRole('button', {name: /العربية/}).click();
                await page.waitForURL(url);
                await page.getByText('نص عربي مخصص للاختبار').waitFor({state:'visible'});
                assert.equal(await page.locator('html').getAttribute('dir'), 'rtl');
                assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
                await page.screenshot({path:path.join(out, theme+'-'+width+'-ar-content.png'),animations:'disabled'});
                matrix.push({theme,width,englishPending:true,arabicContent:true,sameUrl:true});
                await context.close();
            }
        }
        fs.writeFileSync(path.join(out,'matrix.json'),JSON.stringify(matrix,null,2)+'\n');
    } finally { await browser.close(); }
})().catch(error => { console.error(error); process.exitCode = 1; });
