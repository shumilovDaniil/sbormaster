const {chromium}=require('playwright'),assert=require('node:assert/strict');
(async()=>{
const host=process.env.SB_URL||'http://127.0.0.1:9411';
if(!/^http:\/\/(127\.0\.0\.1|localhost):[0-9]+$/.test(host))throw Error('Local Playground only');
const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
try{
const p=await browser.newPage();
p.setDefaultTimeout(90000);
const errors=[];
p.on('pageerror',e=>errors.push(e.message));
p.on('requestfailed',r=>console.log('Failed request',new URL(r.url()).hostname));
p.on('console',m=>{if(m.type()==='error')console.log(m.text().slice(0,150))});
await p.request.get(host+'/wp-login.php');
await p.request.post(host+'/wp-login.php',{form:{log:'admin',pwd:'password'},maxRedirects:0});
const nonce=await (await p.request.get(host+'/wp-admin/admin-ajax.php?action=rest-nonce')).text();
const headers={'X-WP-Nonce':nonce},url=host+'/wp-json/wp/v2/pages';
const res=await p.request.post(url,{headers,data:{title:'SB test calculator blocks',status:'draft'}});
assert.equal(res.status(),201);
const {id}=await res.json();
console.log('draft',id);
try{
await p.goto(host+'/wp-admin/post.php?post='+id+'&action=edit',{waitUntil:'domcontentloaded',timeout:120000});
await p.waitForFunction(()=>window.wp?.data?.select('core/editor')?.getCurrentPostId()&&wp.blocks.getBlockType('sbm/calculator')!==undefined);
console.log('registered');
await p.evaluate(async()=>{
const be=wp.data.dispatch('core/block-editor');
const blocks=['Первая смета','Вторая смета'].map(heading=>wp.blocks.createBlock('sbm/calculator',{heading}));
blocks.unshift(wp.blocks.createBlock('sbm/banner',{heading:'Зелёный баннер',intro:'Описание услуги'}));
blocks.push(wp.blocks.createBlock('sbm/faq',{heading:'Вопросы',items:[
    {question:'Когда?',answer:'Сегодня',open:true},{question:'Стоимость?',answer:'',open:false}
]}));
blocks.push(wp.blocks.createBlock('sbm/price-list'),wp.blocks.createBlock('sbm/inquiry'),
    wp.blocks.createBlock('sbm/price-notes',{heading:'Пояснения',left:'Левая',right:'Правая'}));
be.resetBlocks(blocks);
await wp.data.dispatch('core/editor').savePost();
});
const saved=await (await p.request.get(url+'/'+id+'?context=edit',{headers})).json();
assert.equal((saved.content.raw.match(/wp:sbm\/calculator/g)||[]).length,2);
console.log('saved');
await p.reload({waitUntil:'domcontentloaded',timeout:120000});
await p.waitForFunction(()=>window.wp?.data?.select('core/block-editor')?.getBlocks()?.length===7);
assert.deepEqual(await p.evaluate(()=>wp.data.select('core/block-editor').getBlocks().map(b=>[b.name,b.attributes.heading??null,b.isValid])),[['sbm/banner','Зелёный баннер',true],['sbm/calculator','Первая смета',true],['sbm/calculator','Вторая смета',true],['sbm/faq','Вопросы',true],
    ['sbm/price-list',null,true],['sbm/inquiry','Оставить заявку на сборку мебели',true],['sbm/price-notes','Пояснения',true]]);
console.log('reopened');
await p.waitForFunction(()=>[document,...[...document.querySelectorAll('iframe')].map(f=>f.contentDocument)].some(doc=>doc?.querySelectorAll('.wp-block-sbm-calculator h2').length===2));
const welcome=p.locator('.components-modal__frame');
if(await welcome.count())await p.keyboard.press('Escape');
const canvas=p.frames().find(frame=>frame.name()==='editor-canvas')||p.mainFrame();
const first=canvas.locator('.wp-block-sbm-banner h1').first();
const faq=canvas.locator('.wp-block-sbm-faq');
await faq.locator('textarea').first().fill('Завтра');
await faq.getByRole('button',{name:'Добавить вопрос'}).click();
assert.equal(await faq.locator('fieldset').count(),3);
await faq.locator('fieldset').last().getByRole('button',{name:'Удалить'}).click();
await canvas.locator('.wp-block-sbm-price-list input').first().fill('Тестовый прайс');
await canvas.locator('.wp-block-sbm-inquiry input').last().fill('Отправить запрос');
await first.click();
await p.keyboard.press('End');
await p.keyboard.insertText(' тест');
await p.waitForFunction(()=>wp.data.select('core/block-editor').getBlocks()[0].attributes.heading==='Зелёный баннер тест');
await p.evaluate(()=>wp.data.dispatch('core/editor').savePost());
await p.setViewportSize({width:1440,height:1150});
await canvas.locator('.wp-block-sbm-price-list').evaluate(el=>el.scrollIntoView({block:'start'}));
await p.screenshot({path:'.local/editor-prices.png'});
await p.goto(host+'/?page_id='+id+'&preview=true');
assert.equal(await p.locator('#home-prices h2').innerText(),'Тестовый прайс');
assert.equal(await p.locator('.brief button[type=submit]').innerText(),'Отправить запрос');
assert.equal(await p.locator('.pricing-notes p').last().innerText(),'Правая');
assert.equal(await p.locator('.questions-list details').count(),2);
assert.equal(await p.locator('.questions-list details[open] p').innerText(),'Завтра');
assert.equal(await p.locator('.questions-list button').getAttribute('data-question'),'Стоимость?');
assert.equal(await p.locator('[data-calculator]').count(),2);
assert.equal(await p.locator('[data-calculator] h2').first().innerText(),'Первая смета');
assert.equal(await p.locator('h1').innerText(),'Зелёный баннер тест');
assert.equal(await p.locator('.sb-banner p').innerText(),'Описание услуги');
await p.locator('[data-qty]').first().fill('5');
assert.match((await p.locator('[data-total]').first().innerText()).replace(/\s/g,''),/3250/);
assert.match((await p.locator('[data-total]').last().innerText()).replace(/\s/g,''),/2500/);
assert.deepEqual(errors,[]);
console.log('independent calculators OK');
}finally{console.log('cleanup',(await p.request.delete(url+'/'+id+'?force=true',{headers})).status())}
}finally{await browser.close()}
})();
