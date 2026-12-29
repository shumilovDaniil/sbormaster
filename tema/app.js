const modal=document.querySelector('dialog'), range=document.querySelector('.calc input');
document.querySelectorAll('[data-open]').forEach(b=>b.onclick=()=>{
 const field=modal.querySelector('[name=subject]');
 field.value=b.dataset.question||field.defaultValue;
 modal.querySelector('output').textContent='';
 if(b.closest('.calc')) field.value=estimate();
 modal.showModal();
});
modal.querySelector('.close').onclick=()=>modal.close();
const menu=document.querySelector('#toggle');
menu.onclick=()=>menu.setAttribute('aria-expanded',document.querySelector('#links').classList.toggle('show'));
function estimate(){
 const el=id=>document.getElementById(id);
 const kind=el('kind'), qty=el('qty'), valid=qty.checkValidity();
 const work=Number(kind.value)*Number(qty.value), travel=range.value*40;
 el('km').textContent=range.value+' км';
 el('work').textContent=valid?'Сборка по прайсу от '+work+' ₽':'Введите от 1 до 999 шт.';
 el('travel').textContent='Выезд — '+travel+' ₽';
 el('cost').textContent=valid?'Итого от '+(Math.max(work,2500)+travel).toLocaleString('ru-RU')+' ₽':'';
 document.querySelector('.calc button').disabled=!valid;
 return kind.selectedOptions[0].textContent+' × '+qty.value+', за МКАД '+range.value+' км';
}
if(range){
 document.querySelector('.estimate').addEventListener('input',estimate);
 estimate();
}
document.querySelectorAll('form[action*="admin-ajax"]').forEach(f=>f.onsubmit=async e=>{
 e.preventDefault();
 const b=f.querySelector('button[type=submit]'),o=f.querySelector('output');
 if(b.disabled)return;
 b.disabled=true; o.textContent="Отправляем…"; o.removeAttribute("data-error");
 try{
 const r=await(await fetch(f.getAttribute('action'),{method:'POST',body:new FormData(f)})).json();
 if(!r.data)throw Error();
 o.toggleAttribute("data-error",!r.success);
 o.textContent=r.data;
 if(r.success)f.reset();
 }catch{o.setAttribute("data-error","");o.textContent='Ошибка отправки. Обновите страницу и повторите.'}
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
    const initial=new URLSearchParams(location.search).get('group');
    filterServices([...filters].some(b=>b.dataset.group===initial)?initial:'all');
}

const photos = [...document.querySelectorAll('.gallery a')];
if (photos.length) {
 const viewer = document.createElement('dialog');
 viewer.className = 'viewer';
 viewer.setAttribute('aria-label','Фотографии проекта');
 viewer.innerHTML = '<img alt=""><div><button>Назад</button><button>Закрыть</button><button>Далее</button></div>';
 document.body.append(viewer);
 let current = 0;
 function show(index) {
   current = (index + photos.length) % photos.length;
   viewer.querySelector('img').src = photos[current].href;
   viewer.querySelector('img').alt = photos[current].firstElementChild.alt;
 }
 photos.forEach((link,i)=>link.onclick=e=>{e.preventDefault();show(i);viewer.showModal()});
 const [prev,close,next] = viewer.querySelectorAll('button');
 prev.onclick=()=>show(current-1);
 next.onclick=()=>show(current+1);
 close.onclick=()=>viewer.close();
 viewer.onkeydown=e=>{
   if(e.key==='ArrowRight')next.click();
   if(e.key==='ArrowLeft')prev.click();
 };
}

const toggles = document.querySelectorAll('.expand');
function hideGroups() {
 for (const button of toggles) {
   button.setAttribute('aria-expanded','false');
   document.getElementById(button.getAttribute('aria-controls')).hidden=true;
 }
}
for(const button of toggles) button.onclick=()=>{
 const panel=document.getElementById(button.getAttribute('aria-controls'));
 const open=panel.hidden;
 hideGroups();
 panel.hidden=!open;
 button.setAttribute('aria-expanded',String(open));
};
function hideMenu(){
 hideGroups();
 menu.setAttribute('aria-expanded','false');
 document.getElementById('links').classList.remove('show');
}
document.addEventListener('keydown',e=>{
 if(e.key!=='Escape')return;
 const active=document.querySelector('.expand[aria-expanded=true]');
 if(active){hideGroups();active.focus()}
 else if(menu.getAttribute('aria-expanded')==='true'){hideMenu();menu.focus()}
});
document.addEventListener('click',e=>{
 if(!e.target.closest('#links,#toggle'))hideMenu();
 else if(!e.target.closest('.nav-item'))hideGroups();
});
matchMedia('(max-width:1200px)').addEventListener('change',hideMenu);
