const { chromium } = require('playwright');
const assert = require('node:assert/strict');
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
 try{
 const page=await browser.newPage();
 page.setDefaultTimeout(10000);
 await page.goto(process.env.SB_URL||'http://127.0.0.1:9411',{waitUntil:'domcontentloaded'});
 await page.evaluate(()=>document.fonts.ready);
 for(const width of [1920,1280,1201,1024,390,320]){
   await page.setViewportSize({width,height:900});
   await page.screenshot({path:'.local/nav'+width+'.png'});
   if(width<=1200)await page.click('#toggle');
   await page.click('[aria-controls=list-services]');
   assert.equal(await page.locator('#list-services a:visible').count(),15);
   await page.keyboard.press('Escape');
   assert.equal(await page.locator('#list-services').isVisible(),false);
   await page.click('[aria-controls=list-about]');
   assert.equal(await page.locator('#list-about a:visible').count(),5);
   assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth),width);
   await page.keyboard.press('Escape');
   await page.keyboard.press('Escape');
   console.log(width,'ok');
 }
 }finally{await browser.close()}
})();
