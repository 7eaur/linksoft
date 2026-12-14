/* Isolated browser evidence for long titles and translated product choices. No order is submitted. */
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const origin = new URL(process.env.LINKSOFT_LAB_URL || 'http://127.0.0.1:38082');
assert.equal(origin.hostname, '127.0.0.1');
const fixture = JSON.parse(fs.readFileSync(process.env.LINKSOFT_PRODUCT_FIXTURE,'utf8'));
const out = process.env.LINKSOFT_BILINGUAL_EVIDENCE;
assert.ok(out);
fs.mkdirSync(out,{recursive:true});

(async()=>{
    const browser=await chromium.launch({executablePath:process.env.CHROMIUM_PATH || '/usr/bin/chromium',
        args:['--no-sandbox','--disable-dev-shm-usage']});
    const rows=[];
    try {
        for (const theme of ['light','dark']) {
            for (const width of [360,390,768,1440]) {
                const context=await browser.newContext({viewport:{width,height:width<768?844:950}});
                await context.route('**/*',route=>new URL(route.request().url()).origin===origin.origin?route.continue():route.abort());
                await context.addInitScript(()=>localStorage.setItem('cookie_policy_accepted','true'));
                const page=await context.newPage();
                for (const product of ['card','topup']) {
                    const target=new URL(fixture[product],origin);
                    target.searchParams.set('theme',theme);
                    target.searchParams.set('fixture','1');
                    const errors=[];
                    const listener=error=>errors.push(error.message);
                    page.on('pageerror',listener);
                    await page.goto(new URL('/language/ar',origin).href,{referer:target.href,waitUntil:'domcontentloaded'});
                    for (const locale of ['ar','en']) {
                        if (locale==='en') {
                            await page.locator('.storefront-locale-quick button[value=en]').click();
                            await page.locator('html[lang=en]').waitFor({state:'attached'});
                        }
                        assert.equal(page.url(),target.href);
                        assert.equal(await page.locator('html').getAttribute('lang'),locale);
                        assert.equal(await page.locator('html').getAttribute('dir'),locale==='ar'?'rtl':'ltr');
                        assert.ok(await page.getByText(locale==='ar'?'بيانات اختبار فقط.':'Test fixture only.',{exact:true}).isVisible());
                        let fixedValue = null;
                        if(product==='topup'){
                            const option=page.locator('select[name=server] option[value=qa_region_1]');
                            assert.equal((await option.textContent()).trim(),locale==='ar'?'المنطقة التجريبية الأولى':'First fixture region');
                            fixedValue='qa_region_1';
                        }
                        const metrics=await page.evaluate(()=>({viewport:document.documentElement.clientWidth,
                            scrollWidth:document.documentElement.scrollWidth}));
                        const filename=`${product}-${theme}-${width}-${locale}.png`;
                        await page.screenshot({path:path.join(out,filename)});
                        rows.push({filename,product,theme,width,locale,...metrics,fixedValue,errors:[...errors]});
                    }
                    page.off('pageerror',listener);
                }
                await context.close();
            }
        }
        assert.equal(rows.length,32);
        assert.deepEqual(rows.filter(row=>row.viewport!==row.scrollWidth || row.errors.length),[]);
    } finally {
        fs.writeFileSync(path.join(out,'products.json'),JSON.stringify(rows,null,2)+'\n');
        await browser.close();
    }
})().catch(error=>{console.error(error);process.exitCode=1;});
