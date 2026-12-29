const assert = require('node:assert/strict');
const {chromium} = require('playwright');
(async()=>{
    const base=process.env.SB_URL||'http://127.0.0.1:9411';
    const browser=await chromium.launch({executablePath:process.env.CHROMIUM||'/usr/bin/chromium'});
    try{
        const page=await browser.newPage({viewport:{width:320,height:820}});
        page.setDefaultTimeout(45000);
        const total=async()=> (await page.innerText('[data-total]')).replace(/\s/g,'');
        await page.goto(base+'/prices/');
        await page.click('.rate-sheet a[href*="item=kitchen"]');
        assert.equal(await total(),'Итогоот5000₽');
        await page.fill('[data-qty]','2');
        await page.click('[data-add]');
        await page.locator('[data-kind]').last().selectOption('disassembly');
        assert.equal(await total(),'Итогопосогласованию');
        await page.locator('.remove').last().click();
        assert.equal(await total(),'Итогоот10000₽');
        await page.click('[data-add]');
        await page.locator('[data-category]').last().selectOption('office');
        await page.locator('[data-qty]').last().fill('0');
        assert(await page.isDisabled('[data-next]'));
        await page.locator('[data-qty]').last().fill('3');
        await page.locator('[data-km]').press('ArrowRight');
        await page.fill('[data-description]','SB test mixed order');
        assert.equal(await total(),'Итогоот11990₽');
        assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth),320);
        const pdfPage=await browser.newPage();
        await pdfPage.setContent('<p>Local test brief</p>');
        const pdf=await pdfPage.pdf();
        await pdfPage.close();
        const upload=page.locator('.estimate input[type=file]');
        await upload.setInputFiles({name:'brief.pdf',mimeType:'application/pdf',buffer:pdf});
        await page.locator('.estimate .upload__clear').click();
        assert.equal(await upload.inputValue(),'');
        await upload.setInputFiles({name:'brief.pdf',mimeType:'application/pdf',buffer:pdf});
        await page.click('[data-next]');
        const form=page.locator('.estimate__contact');
        await form.locator('[name=name]').fill('Тест');
        await form.locator('[name=phone]').fill('+70000000000');
        await form.locator('[name=agree]').check();
        const data=await form.evaluate(f=>Object.fromEntries(new FormData(f)));
        const order=JSON.parse(data.order);
        assert.deepEqual(order,{km:1,items:{kitchen:2,document:3}});
        const url=await form.getAttribute('action');
        for(const invalid of [{km:-1},{items:{desk:0}},{items:{bogus:1}}]){
            const res=await page.request.post(url,{form:{...data,order:JSON.stringify({...order,...invalid})}});
            assert.equal(res.status(),400);
        }
        const invalidPdf=await page.request.post(url,{multipart:{...data,project_pdf:{
            name:'brief.pdf',mimeType:'application/pdf',buffer:Buffer.from('invalid')
        }}});
        assert.equal(invalidPdf.status(),400);
        await form.evaluate(f=>f.elements.order.value=JSON.stringify({...JSON.parse(f.elements.order.value),total:1}));
        await form.locator('button[type=submit]').click();
        await form.getByText('Заявка принята').waitFor();
        assert.equal(await upload.inputValue(),'');
        console.log('Mixed estimate and server validation passed');
    }finally{await browser.close()}
})();
