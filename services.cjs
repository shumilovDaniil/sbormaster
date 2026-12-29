const assert=require('node:assert/strict');
const {chromium}=require('playwright');
(async()=>{
    const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
    try{
        const page=await browser.newPage();
        page.setDefaultTimeout(45000);
        const errors=[];
        page.on('pageerror',e=>errors.push(e.message));
        const base=process.env.SB_URL||'http://127.0.0.1:9411';
        async function verify(name){
            await page.evaluate(async()=>{
                await document.fonts.ready;
                await Promise.all([...document.images].map(img=>{img.loading='eager';return img.decode()}));
            });
            for(const width of [1920,1440,1201,1100,1025,1024,851,850,768,601,600,390,320]){
                await page.setViewportSize({width,height:900});
                assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth),width,name+' '+width);
                if([320,1920].includes(width))await page.screenshot({path:'.local/'+name+'-'+width+'.png',fullPage:true});
            }
            console.log(name,'OK');
        }
        await page.goto(base+'/services/');
        await verify('catalog');
        assert.equal(await page.locator('.catalog h2:visible').count(),1);
        await page.locator('[data-group="all"]').click();
        assert.equal(await page.locator('.catalog h2:visible').count(),4);
        await page.getByRole('button',{name:'Офисы',exact:true}).click();
        assert(new URL(page.url()).searchParams.has('group'));
        await page.reload();
        assert.equal(await page.locator('.catalog a:visible').count(),2);
        await page.click('.cards a[href*="service-22"]');
        await page.waitForSelector('.service-page');
        await verify('office');
        assert.equal(await page.locator('.rate-sheet tbody tr').count(),10);
        assert.equal(await page.inputValue('.detail [name=subject]'),await page.innerText('h1'));
        await page.click('article [data-open]');
        assert.equal(await page.inputValue('dialog [name=subject]'),await page.innerText('h1'));
        await page.keyboard.press('Escape');
        await page.goto(base+'/service/service-7/');
        await verify('kitchen');
        assert.match(await page.getAttribute('.detail article a','href'),/item=kitchen/);
        assert.deepEqual(errors,[]);
    }finally{await browser.close()}
})();
