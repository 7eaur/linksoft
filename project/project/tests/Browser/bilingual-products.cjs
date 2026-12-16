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
    const topupRows=[];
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
                            const select=page.locator('select[name=server]');
                            const player=page.locator('input[name=player_id]');
                            const form=select.locator('xpath=ancestor::form[1]');
                            const visited=await context.newPage();
                            try {
                                const empty=new URL(fixture.topupUnavailable,origin);
                                empty.search=target.search;
                                await visited.goto(empty.href,{waitUntil:'domcontentloaded'});
                                const snapshot={
                                    selection:await select.inputValue(),
                                    described:await player.evaluate(el=>document.getElementById(el.getAttribute('aria-describedby'))?.textContent.trim() ?? null),
                                    noBuyButton:await visited.locator('form').filter({has:visited.locator('[name=topUpId]')}).getByRole('button',{name:locale==='ar'?/الآن/:/Buy Now/}).count()===0,
                                };
                                const note=locale==='ar'?'انسخ المعرّف التجريبي من الملف الشخصي.':'Copy the fixture ID from your profile.';
                                assert.deepEqual(snapshot,{selection:'',described:note,noBuyButton:true});
                                assert.ok(await visited.getByText(locale==='ar'?'لا توجد باقات شحن متاحة لهذه الخدمة الآن.':'No top-up packages are currently available for this service.',{exact:true}).isVisible());
                                assert.equal(await select.evaluate(el=>el.checkValidity()),false);
                                assert.ok(await page.getByLabel(locale==='ar'?'معرّف اللاعب':'Player ID',{exact:true}).isVisible());
                                assert.equal(await page.locator('[name=account_suffix]').getAttribute('aria-describedby'),null);
                                await select.focus();
                                await select.press('End');
                                if(await select.inputValue()!=='qa_region_2') await select.press('Enter');
                                assert.equal(await select.inputValue(),'qa_region_2');
                                await player.fill('FIXTURE-1203');
                                await form.locator('[name=account_suffix]').fill('07');
                                assert.equal(await form.locator('[name=serviceId]').inputValue(),fixture.topupPackage);
                                const next=page.locator(`.product-box2[data-id="${fixture.topupNextPackage}"]`);
                                const previousPrice=await form.locator('#showPrice').textContent();
                                if(width < 768) await next.click();
                                else await next.press('Enter');
                                assert.notEqual(await form.locator('#showPrice').textContent(),previousPrice);
                                assert.equal(await form.locator('#showPrice').textContent(),await next.getAttribute('data-price'));
                                assert.equal(await form.locator('#showDiscount').textContent(),await next.getAttribute('data-discount'));
                                const values=await form.evaluate(el=>({
                                    valid:el.checkValidity(),
                                    ...Object.fromEntries([...new FormData(el)].filter(([key])=>['_token','topUpId'].indexOf(key)<0)),
                                }));
                                assert.deepEqual(values,{valid:true,serviceId:fixture.topupNextPackage,server:'qa_region_2',player_id:'FIXTURE-1203',account_suffix:'07'});
                                const label=select.locator('option[value=qa_region_2]');
                                assert.equal((await label.textContent()).trim(),locale==='ar'?'المنطقة التجريبية الثانية':'Second fixture region');
                                if(width===390 || width===1440){
                                    await form.screenshot({path:path.join(out,`topup-form-${theme}-${width}-${locale}.png`)});
                                    await visited.screenshot({path:path.join(out,`topup-unavailable-${theme}-${width}-${locale}.png`)});
                                }
                                topupRows.push({theme,width,locale,values,emptySelection:snapshot.selection,noBuyButton:snapshot.noBuyButton});
                                fixedValue=values.server;
                            } finally {
                                await visited.close();
                            }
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
        assert.equal(topupRows.length,16);
        assert.deepEqual(rows.filter(row=>row.viewport!==row.scrollWidth || row.errors.length),[]);
    } finally {
        fs.writeFileSync(path.join(out,'products.json'),JSON.stringify(rows,null,2)+'\n');
        fs.writeFileSync(path.join(out,'topup-form.json'),JSON.stringify(topupRows,null,2)+'\n');
        await browser.close();
    }
})().catch(error=>{console.error(error);process.exitCode=1;});
