const assert = require('node:assert/strict');
const { chromium } = require('playwright');
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
 try{
  const page=await browser.newPage();
  const base=process.env.SB_URL||'http://127.0.0.1:9411';
  page.setDefaultTimeout(45000);
  for(const path of ['','faq','sb-missing-page','portfolio','project/project-2']){
   const response=await page.goto(base+'/'+path);
   assert.equal(response.status(),path==='sb-missing-page'?404:200);
   await page.evaluate(async()=>{
    await document.fonts.ready;
    await Promise.all([...document.images].filter(img=>img.hasAttribute("src")).map(img=>{img.loading='eager';return img.decode().catch(()=>{throw Error(img.src)})}));
   });
   for(const width of [1920,1280,1001,850,581,580,390,320]){
    await page.setViewportSize({width,height:900});
    assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth),width,path+' '+width);
    if(width===320||width===1920)await page.screenshot({path:'.local/'+(path.replace('/','-')||'landing')+'-'+width+'.png',fullPage:true});
   }
   if(!path){
    await page.click('.mobile-request');
    assert(await page.isVisible('dialog form'));
    await page.keyboard.press('Escape');
   }
   if(path==='faq'){
    const item=page.locator('details').nth(1);
    await item.locator('summary').click();
    await item.locator('button').click();
    assert.equal(await page.inputValue('dialog [name=subject]'),await item.locator('summary').innerText());
   }
   if(path==='portfolio')assert.equal(await page.locator('.project-row').count(),6);
   if(path.startsWith('project'))assert.equal(await page.locator('.gallery a').count(),10);
   console.log(path||'home','OK');
  }
 }finally{await browser.close()}
})();
