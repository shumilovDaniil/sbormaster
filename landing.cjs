const assert = require('node:assert/strict');
const {chromium} = require('playwright');
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
 try{
  const page=await browser.newPage();
  page.setDefaultTimeout(45000);
  await page.goto(process.env.SB_URL||'http://127.0.0.1:9411');
  await page.evaluate(async()=>{
    await document.fonts.ready;
    await Promise.all([...document.images].map(img=>{img.loading='eager';return img.decode()}));
  });
  assert.equal(await page.locator('.examples a').count(),3);
  assert.equal(await page.locator('.directions a').count(),4);
  console.log(await page.locator('.showcase h2').first().innerText());
  for(const width of [1920,1440,1201,1024,851,768,580,390,320]){
   await page.setViewportSize({width,height:900});
   assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth),width);
   if([1920,390].includes(width))await page.screenshot({path:'.local/landing-'+width+'.png',fullPage:true});
  }
  await page.locator('.directions a').nth(2).click();
  assert.equal(await page.innerText('.filters [aria-pressed=true]'),'Офисы');
  console.log('Home and category link passed');
 }finally{await browser.close()}
})();
