/* Synthetic stock and localhost only. Does not create orders or mutate carts. */
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const origin = new URL(process.env.LINKSOFT_LAB_URL || 'http://127.0.0.1:38082');
assert.equal(origin.hostname, '127.0.0.1');
const fixture = JSON.parse(fs.readFileSync(process.env.LINKSOFT_PRODUCT_FIXTURE, 'utf8'));
const out = process.env.LINKSOFT_BILINGUAL_EVIDENCE;
assert.ok(out);
fs.mkdirSync(out, {recursive: true});

async function assertNoOverflow(page, theme, width, locale) {
    const widths = await page.evaluate(() => ({
        measured: document.documentElement.scrollWidth, viewport: innerWidth,
    }));
    assert.ok(widths.measured <= widths.viewport,
        [theme,width,locale,'horizontal overflow:',widths.measured,widths.viewport].join(' '));
}

(async () => {
    const browser = await chromium.launch({executablePath: process.env.CHROMIUM_PATH,
        args: ['--no-sandbox','--disable-dev-shm-usage']});
    const rows = [];
    try {
        for (const theme of ['light','dark']) for (const width of [390,1440]) {
            const context = await browser.newContext({viewport:{width,height:900}});
            await context.route('**/*', r => new URL(r.request().url()).origin === origin.origin ? r.continue() : r.abort());
            await context.addInitScript(() => localStorage.setItem('cookie_policy_accepted','true'));
            const page = await context.newPage();
            const errors = [];
            page.on('pageerror', error => errors.push(error.message));
            for (const locale of ['ar','en']) {
                await page.goto(new URL('/language/' + locale, origin).href);
                const url = new URL(fixture.card, origin);
                url.searchParams.set('theme', theme);
                const response = await page.goto(url.href, {waitUntil:'load'});
                assert.equal(response.status(), 200);
                assert.equal(await page.locator('html').getAttribute('lang'), locale);
                assert.equal(await page.locator('html').getAttribute('dir'), locale === 'ar' ? 'rtl' : 'ltr');
                const options = page.getByRole('radio');
                assert.equal(await options.count(), 3);
                const [soldOut, second, third] = await options.all();
                const id = page.locator('#cardServiceId');
                const amount = () => page.locator('#showPrice').getAttribute('data-amount');
                const originalAmount = await amount();
                assert.equal(Number(await id.inputValue()), fixture.packageIds[1]);
                assert.equal(await second.isChecked(), true);
                assert.equal(await soldOut.isDisabled(), true);
                assert.ok(await page.getByText(locale === 'ar' ? 'نفد المخزون' : 'Out of stock', {exact:true}).isVisible());
                assert.equal(await page.locator('#showPrice').getAttribute('dir'), 'ltr');
                const unavailableLabel = soldOut.locator('..').locator('.card-package-name');
                await unavailableLabel.scrollIntoViewIfNeeded();
                const unavailableBox = await unavailableLabel.boundingBox();
                await page.mouse.click(unavailableBox.x + unavailableBox.width / 2, unavailableBox.y + unavailableBox.height / 2);
                assert.equal(Number(await id.inputValue()), fixture.packageIds[1]);
                await page.locator('[data-card-quantity="1"]').click();
                assert.equal(await page.locator('#quantityNumber').inputValue(), '2');
                assert.equal(Number(await amount()), Number(originalAmount) * 2);
                assert.equal(await page.locator('[data-card-quantity="1"]').isDisabled(), true);
                await second.focus();
                await page.keyboard.press('ArrowDown');
                assert.equal(await third.isChecked(), true);
                assert.equal(Number(await id.inputValue()), fixture.packageIds[2]);
                assert.equal(await page.locator('#quantityNumber').inputValue(), '1');
                assert.ok(Number(await amount()) > Number(originalAmount));
                await second.check();
                assert.equal(Number(await id.inputValue()), fixture.packageIds[1]);
                assert.equal(await amount(), originalAmount);
                await assertNoOverflow(page, theme, width, locale);
                if (theme === 'light' && width < 992) {
                    assert.ok(await page.evaluate(() => document.querySelector('.card-detail-checkout')
                        .getBoundingClientRect().top < document.querySelector('.card-detail-review').getBoundingClientRect().top));
                }
                await page.locator('[data-card-packages]').evaluate(el => {
                    el.scrollIntoView({block:'start', behavior:'instant'});
                    window.scrollBy(0, -85);
                });
                await page.screenshot({path:path.join(out, [theme,width,locale,'available'].join('-')+'.png')});

                const emptyUrl = new URL(fixture.allUnavailable, origin);
                emptyUrl.searchParams.set('theme', theme);
                assert.equal((await page.goto(emptyUrl.href)).status(), 200);
                assert.equal(await page.getByRole('radio').isDisabled(), true);
                assert.equal(await page.getByRole('radio').isChecked(), false);
                assert.equal(await page.locator('#cardServiceId').inputValue(), '');
                assert.equal(await page.locator('#showPrice').innerText(), '—');
                assert.equal(await page.locator('#quantityNumber').isDisabled(), true);
                assert.equal(await page.locator('[data-card-action=buy]').isDisabled(), true);
                assert.equal(await page.locator('[data-card-action=cart]').isDisabled(), true);
                assert.ok(await page.getByText(locale === 'ar'
                    ? 'لا تتوفر أي باقة لهذه البطاقة حاليًا.' : 'No denominations are available for this card right now.', {exact:true}).isVisible());
                await assertNoOverflow(page, theme, width, locale);
                if (theme === 'light' && width < 992) {
                    assert.ok(await page.evaluate(() => document.querySelector('.card-detail-checkout')
                        .getBoundingClientRect().top < document.querySelector('.card-detail-review').getBoundingClientRect().top));
                }
                await page.locator('[data-card-packages]').evaluate(el => {
                    el.scrollIntoView({block:'start', behavior:'instant'});
                    window.scrollBy(0, -85);
                });
                await page.screenshot({path:path.join(out, [theme,width,locale,'unavailable'].join('-')+'.png')});
                rows.push({theme,width,locale,firstSkipped:true,quantityBounded:true,
                    keyboard:true,stableServiceIds:true,allUnavailable:true});
            }
            assert.deepEqual(errors, []);
            await context.close();
        }
        assert.equal(rows.length,8);
        fs.writeFileSync(path.join(out,'card-packages.json'), JSON.stringify(rows,null,2)+'\n');
    } finally { await browser.close(); }
})().catch(error => {console.error(error);process.exitCode=1;});
