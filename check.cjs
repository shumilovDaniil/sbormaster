const {chromium}=require('playwright');
(async()=>{
const browser=await chromium.launch({executablePath:'/usr/bin/chromium'});
try{
const p=await browser.newPage();
p.on('pageerror',console.error);
p.on('response',async r=>{if(r.url().includes('admin-ajax'))console.log((await r.text()).slice(0,120))});await p.goto('http://127.0.0.1:9411/');
console.log(await p.locator('h1').innerText());
for(const width of [1920,1366,1024,768,390,320]){
await p.setViewportSize({width,height:900});
console.log(width,await p.evaluate(()=>document.documentElement.scrollWidth));
if(width===1920||width===320)await p.screenshot({path:'/workspace/'+width+'.png'});
}
await p.locator('.tiles a').first().click({timeout:4000});
console.log(p.url(),await p.locator('h1').innerText());
await p.locator('.article button').click({timeout:3000});
await p.fill('dialog [name=phone]','+7 000 000 0000');
await p.check('dialog [name=agree]');
await p.click('dialog form button');
await p.waitForSelector('dialog output:not(:empty)',{timeout:8000});
console.log(await p.innerText('dialog output'))
}finally{await browser.close()}})()
