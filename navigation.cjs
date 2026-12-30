const { chromium } = require('playwright');
const assert = require('node:assert/strict');
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
 try{
 const page=await browser.newPage();
 page.setDefaultTimeout(45000);
 await page.goto(process.env.SB_URL||'http://127.0.0.1:9411',{waitUntil:'domcontentloaded'});
 await page.evaluate(()=>document.fonts.ready);
 for(const width of [1920,1280,1201,1024,390,320]){
   await page.setViewportSize({width,height:900});
   await page.screenshot({path:'.local/nav'+width+'.png'});
   if(width<=1200)await page.click('#toggle');
   await page.hover('.nav-item:has(#list-services) > a');
   assert(await page.locator('#list-services').evaluate(el=>el.scrollHeight<=el.clientHeight));
   await page.hover('#list-services a:last-child');
   assert.equal(await page.locator('#list-services a:visible').count(),15);
   await page.keyboard.press('Escape');
   assert.equal(await page.locator('#list-services').isVisible(),false);
   await page.focus('[aria-controls=list-about]');
   await page.keyboard.press('Enter');
   assert.equal(await page.locator('#list-about a:visible').count(),5);
   assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth),width);
   await page.keyboard.press('Escape');
   await page.keyboard.press('Escape');
   console.log(width,'ok');
 }
 const touch=await browser.newPage({hasTouch:true,viewport:{width:375,height:812}});
 await touch.goto(process.env.SB_URL||'http://127.0.0.1:9411');
 await touch.tap('#toggle');
 await touch.tap('[aria-controls=list-services]');
 assert.equal(await touch.locator('#list-services a:visible').count(),15);
 await touch.tap('[aria-controls=list-services]');
 assert(await touch.locator('#list-services').isHidden());
 }finally{await browser.close()}
})();
