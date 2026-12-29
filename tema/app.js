const modal=document.querySelector('dialog'), range=document.querySelector('.calc input');
document.querySelectorAll('[data-open]').forEach(b=>b.onclick=()=>{
 if(b.closest('.calc')) modal.querySelector('[name=subject]').value='Выезд за МКАД на '+range.value+' км';
 modal.showModal();
});
modal.querySelector('.close').onclick=()=>modal.close();
const menu=document.querySelector('#toggle');
menu.onclick=()=>menu.setAttribute('aria-expanded',document.querySelector('#links').classList.toggle('show'));
if(range)range.oninput=()=>document.querySelector('#cost').textContent=range.value+' км · '+range.value*40+' ₽';
document.querySelectorAll('form[action*="admin-ajax"]').forEach(f=>f.onsubmit=async e=>{
 e.preventDefault();
 const b=f.querySelector('button'),o=f.querySelector('output');
 b.disabled=true;
 try{
 const r=await(await fetch(f.getAttribute('action'),{method:'POST',body:new FormData(f)})).json();
 if(!r.data)throw Error();
 o.textContent=r.data;
 if(r.success)f.reset();
 }catch{o.textContent='Ошибка отправки. Обновите страницу и повторите.'}
 finally{b.disabled=false}
});

const filters = document.querySelectorAll('.filters button');
const cards = document.querySelectorAll('.catalog .cards a');
function filterServices(group) {
    let count = 0;
    for (const card of cards) {
        card.hidden = group !== 'all' && !card.dataset.groups.split(' ').includes(group);
        if (!card.hidden) count++;
    }
    filters.forEach(button => button.setAttribute('aria-pressed', button.dataset.group === group));
    document.querySelector('#matches').textContent = 'Найдено услуг — ' + count;
}
if (filters.length) {
    filters.forEach(button => button.onclick = () => filterServices(button.dataset.group));
    filterServices('all');
}
