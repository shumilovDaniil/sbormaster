const assert=require('node:assert/strict');
const {chromium}=require('playwright');
(async()=>{
    const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
    try{
        const page=await browser.newPage();
        page.setDefaultTimeout(60000);
        const base=process.env.SB_URL||'http://127.0.0.1:9411';
        const photos=['prices','services','portfolio','about','missing-test'];
        const cases=[...photos,'service/service-22','project/project-2','faq','calculator','policy','contacts','warranty','jobs','offers','partners'];
        for(const slug of cases){
            const r=await page.goto(base+'/'+slug+'/');
            assert.equal(r.status(),slug==='missing-test'?404:200);
            assert.equal(await page.locator('h1').count(),1);
            const bg=page.locator('.sb-banner__back');
            assert.equal(await bg.count(),1,slug);
            assert.equal(await bg.locator('img').count(),Number(photos.includes(slug)),slug);
            await page.evaluate(async()=>{await document.fonts.ready;await document.querySelector('.sb-banner__back img')?.decode()});
            for(const width of [1920,1366,1024,851,768,390,320]){
                await page.setViewportSize({width,height:900});
                const dimensions=await page.evaluate(()=>{
                    const box=document.querySelector('.sb-banner__back').getBoundingClientRect();
                    const tabs=[...document.querySelectorAll('.sb-banner__tabs > *')].filter(el=>el.offsetWidth);
                    return [document.documentElement.scrollWidth,box.width,box.bottom>=document.querySelector('h1').getBoundingClientRect().bottom,new Set(tabs.map(t=>t.offsetTop)).size<=1];
                });
                assert.deepEqual(dimensions,[width,width,true,true],slug+' '+width);
                if([1920,320].includes(width))await page.screenshot({path:'.local/banner-'+slug.replace('/','-')+'-'+width+'.png'});
            }
            if(slug==='prices'){
                for(const link of await page.locator('.sb-banner__tabs a').all()){
                    assert.equal(await page.locator(await link.getAttribute('href')).count(),1);
                }
            }
            console.log(slug,'OK');
        }
    }finally{await browser.close()}
})();
