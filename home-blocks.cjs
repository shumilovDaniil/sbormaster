// Run on a freshly seeded or converted local demo. Does not publish changes.
const {chromium}=require('playwright');
const assert=require('node:assert/strict');
const host=process.env.SB_URL||'http://127.0.0.1:9411';
assert.match(host,/^http:\/\/(127\.0\.0\.1|localhost):[0-9]+$/);
(async()=>{
    const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
    try{
        const page=await browser.newPage({viewport:{width:1540,height:1090}});
        page.setDefaultTimeout(90000);
        const errors=[];
        page.on('pageerror',error=>errors.push(error.message));
        await page.goto(host+'/');
        assert.equal(await page.locator('.wp-block-sbm-section').count(),6);
        for(const selector of ['.hero','.benefits','.difference','[data-calculator]','.examples','.story','.directions']){
            assert.equal(await page.locator(selector).count(),1,selector);
        }
        const heading=await page.innerText('.hero h1');
        await page.evaluate(async()=>{
            await document.fonts.ready;
            await Promise.all([...document.images].map(img=>{img.loading='eager';return img.decode()}));
        });
        for(const width of [1920,1440,1201,1024,851,768,580,390,320]){
            await page.setViewportSize({width,height:900});
            assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth),width);
            if(width<=580){
                const row=page.locator('.directions');
                assert(await row.evaluate(el=>el.scrollWidth>el.clientWidth));
                await row.locator('a').last().focus();
                assert(await row.evaluate(el=>el.scrollLeft>0));
            }
            if([1920,320].includes(width))await page.screenshot({path:'.local/block-home-'+width+'.png',fullPage:true});
        }
        console.log('Home layout and mobile navigation OK');
        await page.setViewportSize({width:1540,height:1090});
        await page.request.get(host+'/wp-login.php');
        await page.request.post(host+'/wp-login.php',{form:{log:'admin',pwd:'password'},maxRedirects:0});
        await page.goto(host+'/wp-admin/themes.php?page=sb-home',{waitUntil:'domcontentloaded'});
        await page.getByText('Редактировать секции в Gutenberg',{exact:true}).click();
        await page.waitForURL(/post.php/,{waitUntil:'domcontentloaded'});
        await page.waitForFunction(()=>window.wp?.data?.select('core/block-editor')?.getBlocks()?.[0]?.innerBlocks.length===7);
        const layout=await page.evaluate(()=>wp.data.select('core/block-editor').getBlocks()[0]);
        assert.equal(layout.name,'sbm/home');
        assert(layout.isValid && layout.innerBlocks.every(block=>block.isValid));
        assert.deepEqual(layout.innerBlocks.map(b=>b.attributes.variant||b.name),
            ['hero','benefits','difference','sbm/calculator','works','team','directions']);
        assert.equal(layout.innerBlocks[0].attributes.fields.heading,heading);
        await page.waitForFunction(()=>[document,...[...document.querySelectorAll('iframe')].map(f=>f.contentDocument)]
            .some(doc=>doc?.querySelectorAll('.sb-edit').length===6));
        await page.keyboard.press('Escape');
        await page.screenshot({path:'.local/home-editor.png'});
        assert.deepEqual(errors,[]);
        console.log('All seven editor sections validated');
    }finally{await browser.close()}
})();
