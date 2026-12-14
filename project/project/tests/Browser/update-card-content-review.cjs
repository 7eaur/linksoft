/* Run after localization:update-card-review --apply on the disposable lab only. */
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const origin = new URL('http://127.0.0.1:38082');
const output = process.env.LINKSOFT_BILINGUAL_EVIDENCE;
assert.ok(output);
fs.mkdirSync(output,{recursive:true});

(async () => {
    const browser = await chromium.launch({executablePath:process.env.CHROMIUM_PATH || '/usr/bin/chromium',
        args:['--no-sandbox','--disable-dev-shm-usage']});
    const rows=[];
    const cases=[
        ['home','/', 'شحن ألعاب وبطاقات رقمية مع أبديت كارد','Game top-ups and digital cards with Update Card'],
        ['faq','/update-card-review-faq','أين أجد معرّف اللاعب؟','Where can I find my player ID?'],
        ['privacy','/privacy-and-policy','ليست سياسة معتمدة','not an approved policy'],
    ];
    try {
        for (const [theme,width] of [['light',390],['dark',1440]]) {
            for (const locale of ['ar','en']) {
                const context=await browser.newContext({viewport:{width,height:width===390?844:950}});
                await context.route('**/*',r=>new URL(r.request().url()).origin===origin.origin ? r.continue() : r.abort());
                await context.addInitScript(() => localStorage.setItem('cookie_policy_accepted','true'));
                const page=await context.newPage();
                if (locale==='en') await page.goto(new URL('/language/en',origin).href);
                for (const [tag,url,arabic,english] of cases) {
                    const link=new URL(url,origin);link.searchParams.set('theme',theme);
                    const response=await page.goto(link.href,{waitUntil:'domcontentloaded'});
                    assert.equal(response.status(),200);
                    assert.equal(await page.locator('html').getAttribute('lang'),locale);
                    assert.equal(await page.locator('html').getAttribute('dir'),locale==='ar'?'rtl':'ltr');
                    assert.ok(await page.getByText(locale==='ar'?arabic:english,{exact:tag!=='privacy'}).count(),tag);
                    if (tag==='privacy') assert.equal(await page.locator('article.localized-document').getAttribute('lang'),locale);
                    await page.screenshot({path:path.join(output,[theme,width,locale,tag].join('-')+'.png'),animations:'disabled'});
                    rows.push({theme,width,locale,tag,status:200});
                }
                await context.close();
            }
        }
        fs.writeFileSync(path.join(output,'review.json'),JSON.stringify(rows,null,2)+'\n');
    } finally {
        await browser.close();
    }
})().catch(e=>{console.error(e);process.exitCode=1;});
