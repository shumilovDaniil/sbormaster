const {chromium,firefox,webkit}=require('playwright');
const assert=require('node:assert/strict');
const base=process.env.SB_URL||'http://127.0.0.1:9411';
async function run(engine){
    const browser=await engine.launch({executablePath:engine===chromium?process.env.CHROMIUM:undefined});
    try{
        const page=await browser.newPage();
        const errors=[];
        page.on('pageerror',e=>errors.push(e.message));
        await page.addInitScript(()=>{
            window.metrics={};
            for(const type of ['largest-contentful-paint','layout-shift','event']){
                if(!PerformanceObserver.supportedEntryTypes.includes(type))continue;
                new PerformanceObserver(list=>{
                    for(const e of list.getEntries()){
                        if(type==='largest-contentful-paint')metrics.lcp=Math.round(e.startTime);
                        if(type==='layout-shift'&&!e.hadRecentInput)metrics.shift=(metrics.shift||0)+e.value;
                        if(type==='event'&&e.interactionId)metrics.maxEvent=Math.max(metrics.maxEvent||0,e.duration);
                    }
                }).observe({type,buffered:true,durationThreshold:16});
            }
        });
        page.setDefaultTimeout(90000);
        await page.goto(base);
        assert.equal(await page.locator('meta[name=description]').count(),1);
        assert.equal(JSON.parse(await page.locator('script[type="application/ld+json"]').first().textContent()).publisher.name,'СборМастер');
        await page.evaluate(()=>document.fonts.ready);
        await page.locator('.mast [data-open]').first().click();
        await page.waitForTimeout(600);
        console.log(engine.name(),await page.evaluate(()=>window.metrics));
        await page.goto(base+'/calculator/?item=kitchen');
        await page.locator('[data-qty]').first().fill('2');
        assert.match((await page.locator('[data-total]').first().innerText()).replace(/\s/g,''),/10000/);
        assert.deepEqual(errors,[]);
        console.log(engine.name(),'OK');
    }finally{await browser.close()}
}
(async()=>{for(const e of [chromium,firefox,webkit]){
    if(process.argv.length>2 && !process.argv.includes(e.name()))continue;
    try{await run(e)}catch(err){console.error(e.name(),err.message.slice(0,1200));process.exitCode=1}
}})();
