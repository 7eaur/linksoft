/* Runs only against the dedicated seeded local Linksoft lab. No order or payment is submitted. */
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const origin = new URL(process.env.LINKSOFT_LAB_URL || 'http://127.0.0.1:38082');
assert.equal(origin.hostname, '127.0.0.1');
const fixture = JSON.parse(fs.readFileSync(process.env.LINKSOFT_LAB_FIXTURE, 'utf8'));
const serviceId = fixture.serviceId;
assert.ok(Number.isInteger(serviceId) && serviceId > 0);
const output = process.env.LINKSOFT_BILINGUAL_EVIDENCE || 'bilingual-commerce-evidence';
fs.mkdirSync(output, {recursive:true});
const target = p => new URL(p, origin).href;

async function login(page, dashboard) {
    const response = await page.goto(target('/login'), {waitUntil:'domcontentloaded'});
    assert.equal(response.status(), 200);
    const form = page.locator('form').filter({has:page.locator('input[name=password]')}).first();
    await form.locator('input[name=username]').fill(`fixture_${dashboard}`);
    await form.locator('input[name=password]').fill('Linksoft-Bilingual-Lab-2026');
    const submit = form.locator('[type=submit]').first();
    const result = page.waitForResponse(res => res.request().method()==='POST' && new URL(res.url()).pathname==='/login');
    await submit.click();
    assert.equal((await result).status(), 302);
    await page.waitForURL(url => url.pathname.startsWith('/user/'));
}

async function switchTo(page, locale) {
    const selector = page.locator(`.locale-switch-item button[value=${locale}]:visible`).first();
    assert.ok(await selector.isVisible(), 'Authenticated locale button is not visible');
    const response = page.waitForResponse(res => res.request().method()==='POST' && new URL(res.url()).pathname==='/setting-change');
    await selector.click();
    assert.equal((await response).status(), 302);
    await page.locator(`html[lang=${locale}]`).waitFor({state:'attached'});
    assert.equal(await page.locator('html').getAttribute('dir'), locale==='ar' ? 'rtl' : 'ltr');
}

async function cart(page) {
    const response = await page.request.get(target('/cart/user/get-items'));
    assert.equal(response.status(), 200);
    const data = await response.json();
    assert.equal(data.status, true);
    return data;
}

(async () => {
    const browser = await chromium.launch({executablePath:process.env.CHROMIUM_PATH || '/usr/bin/chromium',
        args:['--no-sandbox','--disable-dev-shm-usage']});
    const rows=[];
    const newContext = async width => {
        const context = await browser.newContext({viewport:{width,height:width<768?844:950}});
        await context.route('**/*', route => new URL(route.request().url()).origin===origin.origin ? route.continue() : route.abort());
        // Remove only the fixture cookie overlay; consent itself is outside this journey.
        await context.addInitScript(() => localStorage.setItem('cookie_policy_accepted','true'));
        return context;
    };
    try {
        for (const dashboard of ['daybreak','nightfall']) {
            for (const width of [390,1440]) {
                const context = await newContext(width);
                const page = await context.newPage();
                const errors=[];
                page.on('pageerror', error => errors.push(error.message));
                await login(page,dashboard);
                const profile=target('/user/profile?bilingual_cart_probe=1');
                assert.equal((await page.goto(profile, {waitUntil:'domcontentloaded'})).status(), 200);
                if (await page.locator('html').getAttribute('lang')==='en') await switchTo(page,'ar');
                assert.equal(await page.locator('html').getAttribute('lang'),'ar');
                const csrf = await page.locator('meta[name=csrf-token]').getAttribute('content');
                const added = await page.request.post(target('/cart/user/added'), {
                    form:{serviceId,quantity:2},headers:{'x-csrf-token':csrf,'referer':profile,'accept':'application/json'},
                });
                assert.equal((await added.json()).status,true);
                const ar = await cart(page);
                assert.equal(ar.items[0].name,'باقة اختبار السلة');
                assert.equal(Number(ar.items[0].quantity),2);
                await page.screenshot({path:path.join(output,`${dashboard}-${width}-ar.png`)});
                await switchTo(page,'en');
                assert.equal(page.url(),profile);
                const en=await cart(page);
                assert.equal(en.items[0].name,'Cart fixture denomination');
                assert.equal(Number(en.items[0].quantity),2);
                assert.deepEqual([en.totalPrice,en.totalSubtotal,en.totalDiscount],[ar.totalPrice,ar.totalSubtotal,ar.totalDiscount]);
                await page.screenshot({path:path.join(output,`${dashboard}-${width}-en.png`)});
                const logout=page.locator('form#logout-form, form[action$="/logout"]').first();
                await logout.evaluate(form => form.requestSubmit());
                await page.waitForURL(url=>!url.pathname.startsWith('/user/'));
                await page.goto(target('/login'),{waitUntil:'domcontentloaded'});
                assert.equal(await page.locator('html').getAttribute('lang'),'en');
                await context.close();

                const second=await newContext(width);
                const another=await second.newPage();
                await login(another,dashboard);
                await another.goto(profile,{waitUntil:'domcontentloaded'});
                assert.equal(await another.locator('html').getAttribute('lang'),'en');
                await switchTo(another,'ar');
                await second.close();
                rows.push({dashboard,width,login:true,logoutKeepsBrowserChoice:true,
                    nextBrowserRestoresAccountChoice:true,cartQuantity:2,currencyAndTotalsUnchanged:true,
                    profileUrlPreserved:true,errors});
            }
        }
    } finally {
        fs.writeFileSync(path.join(output,'commerce.json'),JSON.stringify(rows,null,2)+'\n');
        await browser.close();
    }
})().catch(err=>{console.error(err);process.exitCode=1;});
