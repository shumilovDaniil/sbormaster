const assert = require('node:assert/strict');
const {chromium}=require('playwright');
const url=process.env.SB_URL||'http://127.0.0.1:9411';
if(!['127.0.0.1','localhost'].includes(new URL(url).hostname))throw new Error('Local tests only');
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
 try{
  const p=await browser.newPage();
  p.setDefaultTimeout(45000);
  const marker='Тест '+Date.now();
  for(const slug of ['jobs','partners']){
   await p.goto(url+'/'+slug+'/');
   const f=p.locator('.lead-form--wide');
   await f.locator('[name=name]').fill(marker);
   await f.locator('[name=phone]').fill('12345');
   await f.locator('[name=message]').fill('Проверка формы '+slug);
   await f.locator('[name=agree]').check();
   if(slug==='jobs'){
    await f.locator('[name=years]').fill('0');
    await f.locator('[name=car][value=no]').check();
   }
   const send=async()=>{
    const [response]=await Promise.all([
     p.waitForResponse(r=>r.url().endsWith('admin-ajax.php')),
     f.locator('button[type=submit]').click()
    ]);
    const result=await response.json();
    await f.locator('output').getByText(result.data,{exact:true}).or(f.locator('output').filter({hasText:result.data})).first().waitFor();
    return [response.status(),result.data];
   };
   const bad=await send();
   assert.equal(bad[0],400);
   assert.equal(await f.locator('[name=name]').inputValue(),marker);
   await f.locator('[name=phone]').fill('+7 000 000 0000');
   let ok=await send();
   if(ok[0]===429){
    console.log('Rate limit observed, waiting');
    await p.waitForTimeout(61000);
    ok=await send();
   }
   assert.deepEqual(ok,[200,slug==='jobs'?'Анкета принята':'Предложение принято']);
   assert.equal(await f.locator('[name=name]').inputValue(),'');
   console.log(slug,marker,ok);
  }
 }finally{await browser.close()}
})();
