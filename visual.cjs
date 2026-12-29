// Run against the local demo. Checks the front end without submitting forms.
const {chromium}=require('playwright');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const base=process.env.SB_URL||'http://127.0.0.1:9411';
const routes=['','calculator','prices','services','service/service-22','about','contacts','jobs','faq','portfolio','project/project-2','partners','warranty','offers','policy','missing-test'];
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
 try{
  const page=await browser.newPage();
  const errors=[];
  page.on('pageerror',err=>errors.push(err.message));
  page.setDefaultTimeout(60000);
  fs.mkdirSync('.local/visual',{recursive:true});
  for(const slug of routes){
   const file=slug.replace('/','-')||'home';
   if(process.argv.length>2&&!process.argv.slice(2).includes(file))continue;
   await page.setViewportSize({width:1920,height:940});
   const response=await page.goto(base+'/'+(slug?slug+'/':''));
   assert.equal(response.status(),slug==='missing-test'?404:200,file);
   assert.equal(await page.locator('h1').count(),1,file);
   await page.evaluate(async()=>{
    await document.fonts.ready;
    await Promise.all([...document.images].filter(img=>img.hasAttribute('src')).map(img=>{img.loading='eager';return img.decode()}));
   });
   if(!slug){
    assert.equal(await page.locator('.benefits img[src*="benefit-"]').count(),4);
    assert.equal(await page.locator('.stage .form-social a').count(),2);
    for(const link of await page.locator('.stage [data-demo]').all()){
     await link.click();
     assert(await page.isVisible('.demo-message[open]'));
     await page.keyboard.press('Escape');
    }
    const before=await page.locator('.examples a').allTextContents();
    await page.click('[data-shift="1"]');
    assert.equal(await page.locator('.examples a').first().textContent(),before[1]);
    await page.click('[data-shift="-1"]');
    assert.deepEqual(await page.locator('.examples a').allTextContents(),before);
   }
   for(const width of [1920,1440,1201,1024,851,768,581,580,390,320]){
    await page.setViewportSize({width,height:940});
    const scroll=await page.evaluate(()=>document.documentElement.scrollWidth);
    if(scroll!==width)errors.push([file,width,scroll]);
    if(!slug && width===320){
     const rows=await page.locator('.benefits div').evaluateAll(nodes=>nodes.map(el=>{
      const icon=el.querySelector('img').getBoundingClientRect();
      const label=el.querySelector('span').getBoundingClientRect();
      return [icon.x,icon.y+scrollY,icon.width,icon.height,label.x,label.y+scrollY,label.width,label.height].map(Math.round);
     }));
     assert.deepEqual(rows,[889,999,1109,1219].map((y,i)=>{
      const height=i===0||i===3?40:60;
      return [15,y,80,80,105,y+(80-height)/2,200,height];
     }),'320px home benefits vs Figma');
    }
    if([1920,320].includes(width)){
     if(!slug||slug==='calculator'){
      const box=await page.locator('.estimate').boundingBox();
      assert.equal(Math.round(box.width),width===1920?1020:290);
      if(width===1920)assert(Math.abs(box.y+await page.evaluate(()=>window.scrollY)-(slug?323:1830))<2,file+' calculator position');
     }
     if(process.env.SCREEN)await page.screenshot({path:'.local/visual/'+file+width+'.png',fullPage:true});
     if(slug==='calculator'){
      await page.click('[data-next]');
      const submit=await page.locator('.estimate button[type=submit]').boundingBox();
      const total=await page.locator('[data-total]').boundingBox();
      assert(submit.y>=total.y+total.height-1,'submit overlaps total');
      assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth),width);
      if(process.env.SCREEN)await page.screenshot({path:'.local/visual/checkout'+width+'.png',fullPage:true});
      await page.click('[data-back]');
     }
    }
   }
   if(slug==='prices'){
    for(const link of await page.locator('.sb-banner__tabs a').all()){
     await link.click();
     assert(await page.isVisible(await link.getAttribute('href')));
     assert.equal(await page.locator('.rate-group:visible').count(),1);
    }
    await page.locator('.rate-group:visible button').first().click();
    assert.match(await page.inputValue('dialog [name=subject]'),/Подключение/);
    await page.keyboard.press('Escape');
   }
   if(slug==='project/project-2'){
    assert.equal(await page.locator('.gallery a:visible').count(),5);
    const links=page.locator('.gallery a');
    const photo=page.locator('dialog.viewer img');
    await links.first().click();
    await photo.evaluate(img=>img.decode());
    assert.equal(await photo.evaluate(img=>img.src),await links.first().evaluate(a=>a.href));
    await page.keyboard.press('ArrowRight');
    await photo.evaluate(img=>img.decode());
    assert.equal(await photo.evaluate(img=>img.src),await links.nth(1).evaluate(a=>a.href));
    await page.keyboard.press('Escape');
    await page.click('.more-photos');
    assert.equal(await page.locator('.gallery a:visible').count(),10);
   }
   console.log(file,errors);
  }
  assert.deepEqual(errors,[]);
 }finally{await browser.close()}
})();
