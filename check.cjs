const {chromium}=require('playwright');
(async()=>{
const browser=await chromium.launch({executablePath:'/usr/bin/chromium'});
try{
const p=await browser.newPage();
p.on('pageerror',console.error);
p.on('response',async r=>{if(r.url().includes('admin-ajax'))console.log((await r.text()).slice(0,120))});const base=process.env.SB_URL||'http://127.0.0.1:9411'; await p.goto(base+'/');
console.log(await p.locator('h1').innerText());
for(const width of [1920,1366,1024,768,390,320]){
await p.setViewportSize({width,height:900});
console.log(width,await p.evaluate(()=>document.documentElement.scrollWidth));
if(width===1920||width===320)await p.screenshot({path:'.local/'+width+'.png'});
}
const assert=require('node:assert/strict');
await p.goto(base+'/services/');
for(const width of [1440,1024,851,768,390,320]){
 await p.setViewportSize({width,height:900});
 assert.equal(await p.evaluate(()=>document.documentElement.scrollWidth),width);
 if(width===1440)await p.screenshot({path:'.local/catalog.png'});
}
for(const [group,n] of Object.entries({'Квартиры':5,'Организации':3,'Офисы':2,'Учреждения':5,'Все услуги':15})){
 await p.getByRole('button',{name:group,exact:true}).click();
 assert.equal(await p.locator('.cards a:visible').count(),n);
}
await p.locator('.cards a').first().click();
assert.equal(await p.locator('.detail input[name=subject]').inputValue(),await p.innerText('h1'));
assert.equal(await p.evaluate(()=>document.documentElement.scrollWidth),320);
await p.click('.service-request');
await p.fill('dialog [name=phone]','+7 000 000 0000');
await p.check('dialog [name=agree]');
await p.click('dialog form button[type=submit]');
await p.waitForSelector('dialog form:has(button[type=submit]:enabled) output:not(:empty)',{timeout:30000});
assert.equal(await p.innerText('dialog output'),'Заявка принята');
console.log('Catalog, filters, service and lead passed');
}finally{await browser.close()}})()
