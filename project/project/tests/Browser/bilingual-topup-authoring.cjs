/* Use only with the isolated MariaDB fixture and loopback server. */
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { execFileSync } = require('node:child_process');
const origin = new URL(process.env.LINKSOFT_LAB_URL || 'http://127.0.0.1:38082');
assert.equal(origin.hostname, '127.0.0.1');
const fixture = JSON.parse(fs.readFileSync(process.env.LINKSOFT_ADMIN_FIXTURE, 'utf8'));
const output = process.env.LINKSOFT_BILINGUAL_EVIDENCE;
const name = 'BIL25 Synthetic Topup';
const url = p => new URL(p, origin).href;
const snapshot = () => JSON.parse(execFileSync(process.env.LINKSOFT_LAB_PHP,
    [path.join(__dirname,'../Integration/bilingual-topup-authoring-fixture.php'), name], {encoding:'utf8'}));
fs.mkdirSync(output,{recursive:true});

async function verifyGrouping(form) {
    const rows = await form.locator('.copyField').evaluateAll(cards => cards.map(card => {
        const names = [...card.querySelectorAll('[name^="field_"]')].map(el => el.name);
        return {name:card.querySelector('.nameClass').value, rowKeys:names.map(name => name.match(/\[(\d+)\]/)?.[1])};
    }));
    for (const row of rows) {
        assert.equal(new Set(row.rowKeys).size, 1, `Inputs submitted under the wrong field: ${row.name} ${row.rowKeys}`);
        assert.ok(row.rowKeys[0]);
    }
    assert.equal(new Set(rows.map(row => row.rowKeys[0])).size, rows.length, 'Duplicate field indexes');
}

async function enterOption(row, key, label, append = false) {
    if (append) await row.locator('.addOptionData').click();
    await row.locator('.optionNameClass:visible').last().fill(key);
    await row.locator('.optionValueClass:visible').last().fill(label);
}

async function submit(page, form, button) {
    const target = await form.getAttribute('action');
    const response = page.waitForResponse(res => res.request().method() === 'POST' && res.url() === target);
    await button.click();
    assert.equal((await response).status(), 302);
    await page.waitForLoadState('domcontentloaded');
}

(async () => {
    const browser = await chromium.launch({executablePath:process.env.CHROMIUM_PATH || '/usr/bin/chromium',
        args:['--no-sandbox','--disable-dev-shm-usage']});
    const report = [];
    try {
        const admin = await browser.newContext({viewport:{width:1440,height:950}});
        await admin.route('**/*',route=>{
            const request = new URL(route.request().url());
            if (request.origin === origin.origin) return route.continue();
            if (request.hostname === 'cdnjs.cloudflare.com' && request.pathname.endsWith('/tinymce.min.js')) {
                return route.fulfill({contentType:'application/javascript',body:'window.tinymce = { init() {} };'});
            }
            return route.abort();
        });
        const page = await admin.newPage();
        const errors=[];
        page.on('pageerror',err=>errors.push(err.message));
        await page.goto(url(fixture.loginUrl), {waitUntil:'domcontentloaded'});
        const login=page.locator('form').filter({has:page.locator('input[name=password]')}).first();
        await login.locator('[name=username]').fill('fixture_bilingual_admin');
        await login.locator('[name=password]').fill('Bilingual-Admin-Lab-2026');
        await login.locator('[type=submit]').click();
        await page.waitForURL(u=>u.pathname.endsWith('/dashboard'));
        const mainForm = () => page.locator('form').filter({has:page.locator('.showField')});
        assert.equal((await page.goto(url(fixture.createUrl),{waitUntil:'domcontentloaded'})).status(),200);
        let form = mainForm();
        const fields = () => form.locator('.copyField');
        await form.locator('[name=name]').fill(name);
        await form.locator('[name=name_ar]').fill('شحن تجريبي للوحة التحكم');
        await form.locator('[name=name_en]').fill('Admin authoring fixture');
        await form.locator('[name=region]').fill('Fixture region');
        await form.locator('[name=status][type=checkbox]').evaluate(el=>el.click());
        const original=fields().first();
        await original.locator('.nameClass').fill('Game Region');
        await original.locator('.typeClass').selectOption('select');
        await enterOption(original,'region_1','First region');
        await original.locator('.copyFormData').click();
        const second = fields().nth(1);
        await second.locator('.nameClass').fill('Game Server');
        await enterOption(second,'server_1','First server');
        await enterOption(original,'region_2','Second region',true);
        await verifyGrouping(form);
        await enterOption(second,'server_2','Second server',true);
        await original.locator('.copyFormData').click();
        await fields().last().locator('.nameClass').fill('Player ID');
        await fields().last().locator('.typeClass').selectOption('text');
        await verifyGrouping(form);
        await submit(page,form,form.locator('button[type=submit]').last());
        let saved=snapshot();
        const expectFields = definitions => assert.deepEqual(saved.fields.map(f=>[f.field_name,Object.keys(f.option ?? {})]),definitions);
        expectFields([['Game_Region',['region_1','region_2']],['Game_Server',['server_1','server_2']],['Player_Id',[]]]);

        await page.goto(url(saved.editUrl),{waitUntil:'domcontentloaded'});
        form=mainForm();
        await fields().nth(1).locator('.removeContentDiv').click();
        await fields().first().locator('.copyFormData').click();
        await fields().last().locator('.nameClass').fill('Platform');
        await fields().last().locator('.typeClass').selectOption('select');
        // A copy intentionally starts with the original options; replace their keys and labels.
        await fields().last().locator('.optionNameClass').first().fill('platform_1');
        await fields().last().locator('.optionValueClass').first().fill('Console');
        await enterOption(fields().last(),'platform_2','Computer');
        await enterOption(fields().first(),'region_3','Third region',true);
        await verifyGrouping(form);
        await fields().first().screenshot({path:path.join(output,'admin-region-fields.png')});
        await submit(page,form,form.locator('button[type=submit]').last());
        saved=snapshot();
        expectFields([['Game_Region',['region_1','region_2','region_3']],['Player_Id',[]],['Platform',['platform_1','platform_2']]]);

        await page.goto(url(saved.editUrl),{waitUntil:'domcontentloaded'});
        form=mainForm();
        for (const [locale, copy] of Object.entries({
            ar:['منطقة اللعب','المنطقة الثانية','خذ معرّفك من صفحة الملف التجريبي.'],
            en:['Game region','Region two','Use the ID from the test profile.'],
        })) {
            const fieldsForLocale=form.locator(`fieldset[lang=${locale}]`);
            const region=fieldsForLocale.locator('fieldset').filter({has:page.locator('legend',{hasText:'Game Region'})});
            await region.locator('input[name$="[label]"]').fill(copy[0]);
            await region.locator('input[name*="[options]"]').nth(1).fill(copy[1]);
            const player=fieldsForLocale.locator('fieldset').filter({has:page.locator('legend',{hasText:'Player ID'})});
            await player.locator('input[name$="[note]"]').fill(copy[2]);
        }
        await submit(page,form,form.locator('button[name=save_scope]'));
        assert.deepEqual(snapshot().fields,saved.fields);
        // A base caption edit is independent of the request key and existing translations.
        await form.locator('.copyField').first().locator('.nameClass').fill('Updated region caption');
        await submit(page,form,form.locator('button[type=submit]').last());
        const renamed=snapshot();
        assert.equal(renamed.fields[0].field_value,'Updated region caption');
        assert.deepEqual(renamed.fields.map(f=>f.field_name),saved.fields.map(f=>f.field_name));
        assert.deepEqual(renamed.fields[0].option,saved.fields[0].option);
        await form.locator('.copyField').first().screenshot({path:path.join(output,'admin-renamed-field.png')});


        const token=await form.locator('input[name=_token]').inputValue();
        for (const n of [1,2]) {
            const response=await admin.request.post(url(saved.serviceStore),{maxRedirects:0,headers:{referer:url(saved.editUrl)},
                form:{_token:token,top_up_id:String(saved.id),name:`Fixture package ${n}`,name_ar:`باقة تجريبية ${n}`,
                    name_en:`Fixture package ${n}`,status:'1',price:String(n*10),discount:'0',discount_type:'flat'}});
            assert.equal(response.status(),302);
        }
        saved=snapshot();
        assert.equal(saved.services.length,2);
        const first=saved.services.find(s=>s.name==='Fixture package 1');
        const secondPackage=saved.services.find(s=>s.name==='Fixture package 2');
        const sorted=await admin.request.post(url(saved.serviceSort),{form:{_token:token,'sort[0]':String(secondPackage.id),'sort[1]':String(first.id)}});
        assert.equal(sorted.status(),200);
        assert.deepEqual(snapshot().services.map(s=>s.id),[secondPackage.id,first.id]);

        async function storefront(expectedPackageIds) {
            for (const theme of ['light','dark']) for (const width of [390,1440]) {
                const context=await browser.newContext({viewport:{width,height:900}});
                await context.route('**/*',route=>new URL(route.request().url()).origin===origin.origin?route.continue():route.abort());
                await context.addInitScript(()=>localStorage.setItem('cookie_policy_accepted','true'));
                const store=await context.newPage();
                const target=new URL(saved.detailUrl,origin);
                target.searchParams.set('theme',theme);
                for (const locale of ['ar','en']) {
                    if (locale==='ar') await store.goto(url('/language/ar'),{referer:target.href,waitUntil:'domcontentloaded'});
                    else {
                        await store.locator('.storefront-locale-quick button[value=en]').click();
                        await store.locator('html[lang=en]').waitFor({state:'attached'});
                    }
                    assert.equal(store.url(),target.href);
                    assert.equal(await store.locator('html').getAttribute('dir'),locale==='ar'?'rtl':'ltr');
                    assert.equal(await store.locator('html').getAttribute('lang'),locale);
                    const themeStyle=store.locator(`link[href$="/assets/themes/${theme}/css/style.css"]`);
                    assert.ok(await themeStyle.count(), `Expected ${theme} theme`);
                    const actual=await store.locator('.product-box2[data-id]').evaluateAll(rows=>rows.map(el=>Number(el.dataset.id)));
                    assert.deepEqual(actual,expectedPackageIds);
                    if (actual.length) {
                        const select=store.locator('[name=Game_Region]');
                        const customerForm=store.locator('[data-topup-order]');
                        assert.ok(await store.getByLabel(locale==='ar'?'منطقة اللعب':'Game region',{exact:true}).isVisible());
                        await select.selectOption('region_2');
                        assert.equal(await select.locator('option:checked').textContent(),locale==='ar'?'المنطقة الثانية':'Region two');
                        assert.ok(await store.getByText(locale==='ar'?'خذ معرّفك من صفحة الملف التجريبي.':'Use the ID from the test profile.',{exact:true}).isVisible());
                        const values=await customerForm.evaluate(el=>{
                            const data=new FormData(el);
                            return [data.get('Game_Region'),Number(data.get('serviceId'))];
                        });
                        assert.deepEqual(values,['region_2',expectedPackageIds[0]]);
                        await customerForm.screenshot({path:path.join(output,`store-${theme}-${width}-${locale}.png`)});
                    } else {
                        assert.equal(await store.locator('[data-topup-order]').count(),0);
                        const notice=store.getByText(locale==='ar'?'لا توجد باقات شحن متاحة لهذه الخدمة الآن.':'No top-up packages are currently available for this service.',{exact:true});
                        assert.ok(await notice.isVisible());
                        if (width===390) await notice.locator('..').screenshot({path:path.join(output,`unavailable-${theme}-${locale}.png`)});
                    }
                    report.push({theme,width,locale,packageIds:actual});
                }
                await context.close();
            }
        }
        await storefront([secondPackage.id,first.id]);
        for (const [index,service] of [first,secondPackage].entries()) {
            const endpoint=new URL(saved.serviceStatus,origin);
            endpoint.search=new URLSearchParams({id:service.id,status:'inactive'});
            assert.equal((await admin.request.get(endpoint.href,{maxRedirects:0,headers:{referer:url(saved.editUrl)}})).status(),302);
            assert.equal(snapshot().services.filter(pkg=>Number(pkg.status)===1).length,1-index);
        }
        assert.deepEqual(snapshot().services.map(s=>Number(s.status)),[0,0]);
        await storefront([]);
        // The lab stubs only the remote editor; unexpected errors on authoring pages should be surfaced.
        assert.deepEqual(errors,[]);
    } finally {
        fs.writeFileSync(path.join(output,'topup-authoring.json'),JSON.stringify(report,null,2)+'\n');
        await browser.close();
    }
})().catch(error=>{console.error(error);process.exitCode=1;});
