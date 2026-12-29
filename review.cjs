const {chromium}=require('playwright'), assert=require('node:assert/strict');
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
 try{
 const p=await browser.newPage();
 p.setDefaultTimeout(15000);
 p.on('pageerror',console.error);
 for(const slug of ['calculator','project/project-2','prices','contacts','jobs','portfolio','services','']){
 const r=await p.goto((process.env.SB_URL||'http://127.0.0.1:9411')+'/'+slug);
 assert.equal(r.status(),200);
 await p.evaluate(()=>document.fonts.ready);
 console.log(slug,await p.title());
 for(const width of [320,390,768,851,1024,1201,1440,1920]){
 await p.setViewportSize({width,height:920});
 const n=await p.evaluate(()=>document.documentElement.scrollWidth);
 assert.equal(n,width,slug+' overflow');
 }
 if(slug==='calculator'){
 await p.fill('[data-qty]','5');await p.locator('[data-km]').press('ArrowRight');
 assert.match((await p.innerText('[data-total]')).replace(/\s/g,''),/3290/);
 await p.click('[data-next]');
 assert.equal(await p.isVisible('.estimate__contact'),true);
 await p.click('[data-back]');
 }
 if(slug.startsWith('project/')){
 await p.click('.gallery a');await p.keyboard.press('ArrowRight');
 assert.equal(await p.getAttribute('.viewer img','src'),await p.locator('.gallery a').nth(1).getAttribute('href'));
 await p.keyboard.press('Escape');
 }
 if(!slug)console.log(await p.evaluate(()=>[...document.fonts].map(f=>[f.weight,f.status])));
 await p.evaluate(async()=>{document.querySelectorAll('img').forEach(i=>i.loading='eager');await Promise.all([...document.images].map(i=>i.decode()))});await p.screenshot({path:'.local/'+(slug.replace('/','-')||'home')+'.png',fullPage:true});
 }
 }finally{await browser.close()}
})()
