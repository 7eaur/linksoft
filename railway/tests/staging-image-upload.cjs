/* Browser writes only to a temporary, internal CI app. */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const { chromium } = require('playwright-core');
const fixture = JSON.parse(fs.readFileSync(process.env.BIL30_FIXTURE, 'utf8'));
const origin = 'http://192.168.238.10:8080';
(async () => {
    const browser = await chromium.launch({executablePath:process.env.BIL30_CHROME,
        args:['--no-sandbox','--disable-dev-shm-usage']});
    try {
        const context = await browser.newContext({viewport:{width:1440,height:950}});
        await context.route('**/*', route => {
            const request = new URL(route.request().url());
            if (request.origin === origin) return route.continue();
            if (request.hostname === 'cdnjs.cloudflare.com' && request.pathname.endsWith('/tinymce.min.js'))
                return route.fulfill({contentType:'application/javascript',body:'window.tinymce = { init() {} };'});
            return route.abort();
        });
        const page = await context.newPage();
        await page.goto(origin + fixture.login, {waitUntil:'domcontentloaded'});
        const login = page.locator('form').filter({has:page.locator('input[name=password]')}).first();
        await login.locator('[name=username]').fill('fixture_image_admin');
        await login.locator('[name=password]').fill(process.env.LINKSOFT_IMAGE_TEST_PASSWORD);
        await login.locator('[type=submit]').click();
        await page.waitForURL(u=>u.pathname.endsWith('/dashboard'));
        assert.equal((await page.goto(origin + fixture.create,{waitUntil:'domcontentloaded'})).status(),200);
        const form=page.locator('form').filter({has:page.locator('.showField')});
        await form.locator('[name=category_id]').selectOption(fixture.category);
        await form.locator('[name=name]').fill('BIL30 Synthetic Upload');
        await form.locator('[name=name_ar]').fill('شحن اختبار الصورة');
        await form.locator('[name=name_en]').fill('Image upload fixture');
        await form.locator('[name=region]').fill('Fixture region');
        await form.locator('[name=status][type=checkbox]').evaluate(el=>el.click());
        const field = form.locator('.copyField').first();
        await field.locator('.nameClass').fill('Player ID');
        await field.locator('.typeClass').selectOption('text');
        await form.locator('input[name=image]').setInputFiles(process.env.BIL30_PNG);
        const target=await form.getAttribute('action');
        const submitted=page.waitForResponse(r => r.request().method()==='POST' && r.url()===target);
        await form.locator('button[type=submit]').last().click();
        assert.equal((await submitted).status(),302);
        await page.waitForLoadState('domcontentloaded');
    } finally { await browser.close(); }
})().catch(()=>{ console.error('Synthetic admin upload browser journey failed.'); process.exitCode=1; });
