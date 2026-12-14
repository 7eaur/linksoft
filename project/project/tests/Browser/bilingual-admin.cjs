/* Isolated Linksoft admin lab only. The fixture admin is created in a disposable installation. */
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const origin = new URL(process.env.LINKSOFT_LAB_URL || 'http://127.0.0.1:38082');
assert.equal(origin.hostname,'127.0.0.1');
const fixture = JSON.parse(fs.readFileSync(process.env.LINKSOFT_ADMIN_FIXTURE,'utf8'));
const output = process.env.LINKSOFT_BILINGUAL_EVIDENCE || 'bilingual-admin-evidence';
fs.mkdirSync(output,{recursive:true});
const url = p=>new URL(p,origin).href;

(async()=>{
    const browser = await chromium.launch({executablePath:process.env.CHROMIUM_PATH || '/usr/bin/chromium',
        args:['--no-sandbox','--disable-dev-shm-usage']});
    const rows=[];
    try {
        for (const width of [360,390,768,1440]) {
            const context=await browser.newContext({viewport:{width,height:width<768?844:950}});
            await context.route('**/*',route=>new URL(route.request().url()).origin===origin.origin?route.continue():route.abort());
            const page=await context.newPage();
            const errors=[];
            page.on('pageerror',err=>errors.push(err.message));
            await page.goto(url(fixture.loginUrl),{waitUntil:'domcontentloaded'});
            assert.equal(await page.locator('html').getAttribute('lang'),'ar');
            const form=page.locator('form').filter({has:page.locator('input[name=password]')}).first();
            await form.locator('input[name=username]').fill('fixture_bilingual_admin');
            await form.locator('input[name=password]').fill('Bilingual-Admin-Lab-2026');
            const submitted=page.waitForResponse(res=>res.request().method()==='POST' && new URL(res.url()).pathname.endsWith('/login'));
            await form.locator('[type=submit]').click();
            assert.equal((await submitted).status(),302);
            await page.waitForURL(u=>u.pathname.endsWith('/dashboard'));
            const pathWithProbe=fixture.seoUrl+'?bilingual_admin_probe=1';
            assert.equal((await page.goto(url(pathWithProbe),{waitUntil:'domcontentloaded'})).status(),200);
            for (const locale of ['ar','en']) {
                if (locale==='en') {
                    await page.locator('a[href$="/language/en"]:visible').first().click();
                    await page.locator('html[lang=en]').waitFor({state:'attached'});
                }
                assert.equal(page.url(),url(pathWithProbe));
                assert.equal(await page.locator('html').getAttribute('lang'),locale);
                assert.equal(await page.locator('html').getAttribute('dir'),locale==='ar'?'rtl':'ltr');
                assert.ok(await page.locator('input[name="localized_seo[ar][page_title]"]').isVisible());
                assert.ok(await page.locator('input[name="localized_seo[en][page_title]"]').isVisible());
                const metrics=await page.evaluate(()=>({viewport:document.documentElement.clientWidth,
                    scrollWidth:document.documentElement.scrollWidth}));
                await page.screenshot({path:path.join(output,`admin-seo-${width}-${locale}.png`)});
                rows.push({width,locale,...metrics,errors:[...errors]});
            }
            await context.close();
        }
    } finally {
        fs.writeFileSync(path.join(output,'admin.json'),JSON.stringify(rows,null,2)+'\n');
        await browser.close();
    }
})().catch(e=>{console.error(e);process.exitCode=1;});
