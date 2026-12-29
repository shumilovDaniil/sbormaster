const assert = require('node:assert/strict');
const {chromium}=require('playwright');
const url=process.env.SB_URL||'http://127.0.0.1:9411';
const cases={
 jobs:['.job-columns>div',2],contacts:['.location',1],
 about:['.client',6],partners:['.pills li',10],warranty:['.seal',1],
 offers:['.feature__row aside',1],policy:['.policy h2',12],
};
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
 try{
  const page=await browser.newPage();
  const errors=[];
  page.on('pageerror',e=>errors.push(e.message));
  page.setDefaultTimeout(45000);
  for(const [slug,[selector,count]] of Object.entries(cases)){
   const response=await page.goto(url+'/'+slug+'/');
   assert.equal(response.status(),200,slug);
   assert.equal(await page.locator('h1').count(),1);
   assert.equal(await page.locator(selector).count(),count,slug);
   await page.evaluate(async()=>{
    await document.fonts.ready;
    await Promise.all([...document.querySelectorAll('img[src]')].map(img=>{img.loading='eager';return img.decode()}));
   });
   for(const width of [1920,1440,1201,1101,1024,851,768,581,580,390,320]){
    await page.setViewportSize({width,height:900});
    assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth),width,slug+' '+width);
    if([1920,320].includes(width))await page.screenshot({path:'.local/'+slug+'-'+width+'.png',fullPage:true});
   }
   console.log(slug,'OK');
  }
  assert.deepEqual(errors,[]);
 }finally{await browser.close()}
})();
