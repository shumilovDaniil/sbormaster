const modal=document.querySelector('dialog');
const closeModal=modal?.querySelector('.close');
if(modal){
 const field=modal.querySelector('[name=subject]');
 const output=modal.querySelector('output');
 document.querySelectorAll('[data-open]').forEach(button=>button.onclick=()=>{
   if(field)field.value=button.dataset.question||field.defaultValue;
   if(output)output.textContent='';
   modal.showModal();
 });
 closeModal?.addEventListener('click',()=>modal.close());
}
const menu=document.querySelector('#toggle');
const links=document.querySelector('#links');
if(menu && links)menu.onclick=()=>menu.setAttribute('aria-expanded',links.classList.toggle('show'));
document.querySelectorAll('form[action*="admin-ajax"]').forEach(f=>f.onsubmit=async e=>{
 e.preventDefault();
 const b=f.querySelector('button[type=submit]'),o=f.querySelector('output');
 if(b.disabled)return;
 b.disabled=true; o.textContent="Отправляем…"; o.removeAttribute("data-error");
 try{
 const data=new FormData(f);
 const attachment=f.closest('[data-calculator]')?.querySelector('[type=file]')?.files[0];
 if(attachment)data.append('project_pdf',attachment);
 const r=await(await fetch(f.getAttribute('action'),{method:'POST',body:data})).json();
 if(!r.data)throw Error();
 o.toggleAttribute("data-error",!r.success);
 o.textContent=r.data;
 if(r.success){
    (f.closest('[data-calculator]')||f).querySelector('.upload__clear')?.click();
    if(f.matches('.estimate__contact')){
       f.querySelector('[name=name]').value='';
       f.querySelector('[name=phone]').value='';
       f.querySelector('[name=agree]').checked=false;
    }else f.reset();
 }
 }catch{o.setAttribute("data-error","");o.textContent='Ошибка отправки. Обновите страницу и повторите.'}
 finally{b.disabled=false}
});

const filters = document.querySelectorAll('.filters button');
const cards = document.querySelectorAll('.catalog .cards [data-groups]');
function filterServices(group) {
    let count = 0;
    for (const card of cards) {
        card.hidden = group !== 'all' && !card.dataset.groups.split(' ').includes(group);
        if (!card.hidden && card.matches('a')) count++;
    }
    document.querySelectorAll('.catalog .cards h2').forEach(title=>title.hidden=group!=='all'&&title.dataset.categoryId!==group);
    filters.forEach(button => button.setAttribute('aria-pressed', button.dataset.group === group));
    const matches=document.querySelector('#matches');
    if(matches)matches.textContent = 'Найдено услуг — ' + count;
}
if (filters.length) {
    const narrow=matchMedia('(max-width:580px)');
    let selected=new URLSearchParams(location.search).get('group');
    function refresh(){
        filterServices([...filters].some(b=>b.dataset.group===selected)?selected:narrow.matches?filters[0].dataset.group:'all');
    }
    narrow.addEventListener('change',refresh);
    filters.forEach(button => button.onclick = () => {
        const url=new URL(location.href);
        const group=button.dataset.group;
        selected=group;
        url.searchParams.set('group',group);
        history.replaceState(history.state,'',url);
        filterServices(group);
    });
    refresh();
}

const photos = [...document.querySelectorAll('.gallery a')];
if (photos.length) {
 const viewer = document.createElement('dialog');
 viewer.className = 'viewer';
 viewer.setAttribute('aria-label','Фотографии проекта');
 const image = new Image();
 viewer.innerHTML = '<div><button>Назад</button><button>Закрыть</button><button>Далее</button></div>';
 document.body.append(viewer);
 let current = 0;
 function show(index) {
   current = (index + photos.length) % photos.length;
   image.src = photos[current].href;
   image.alt = photos[current].firstElementChild.alt;
   if (!image.parentNode) viewer.prepend(image);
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
   const panel=document.getElementById(button.getAttribute('aria-controls'));
   if(panel)panel.hidden=true;
 }
}
for(const button of toggles){
 const panel=document.getElementById(button.getAttribute('aria-controls'));
 const item=button.closest('.nav-item');
 if(!panel || !item)continue;
 function expand(open){
   if(open)hideGroups();
   panel.hidden=!open;
   button.setAttribute('aria-expanded',String(open));
 }
 item.addEventListener('pointermove',event=>{
   if(event.pointerType==='mouse' && panel.hidden)expand(true);
 });
 item.addEventListener('pointerleave',event=>{
   if(event.pointerType==='mouse' && !panel.contains(document.activeElement) && !button.matches(':focus-visible'))expand(false);
 });
 item.addEventListener('focusout',event=>{
   if(!item.contains(event.relatedTarget))expand(false);
 });
 button.addEventListener('click',event=>{
   if(event.pointerType!=='mouse' || event.detail===0)expand(panel.hidden);
 });
}
function hideMenu(){
 hideGroups();
 menu?.setAttribute('aria-expanded','false');
 links?.classList.remove('show');
}
document.addEventListener('keydown',e=>{
 if(e.key!=='Escape')return;
 const active=document.querySelector('.expand[aria-expanded=true]');
 if(active){hideGroups();active.focus()}
 else if(menu?.getAttribute('aria-expanded')==='true'){hideMenu();menu.focus()}
});
document.addEventListener('click',e=>{
 if(!e.target.closest('#links,#toggle'))hideMenu();
 else if(!e.target.closest('.nav-item'))hideGroups();
});
matchMedia('(max-width:1200px)').addEventListener('change',hideMenu);

document.querySelectorAll('a[data-demo]').forEach(link=>link.addEventListener('click',e=>{
    e.preventDefault();
    const box=document.createElement('dialog');
    box.className='demo-message';
    const message=document.createElement('p');
    message.textContent=link.dataset.demo+' — демонстрационная ссылка. Переписка недоступна.';
    const close=document.createElement('button');
    close.textContent='Закрыть';
    close.onclick=()=>box.close();
    box.onclose=()=>box.remove();
    box.append(message,close);
    document.body.append(box);
    box.showModal();
}));

document.querySelectorAll('.upload').forEach(box=>{
    const field=box.querySelector('input'), clear=box.querySelector('button'), note=box.querySelector('small');
    function reset(){
        box.classList.remove('has-error');
        field.value='';
        clear.hidden=true;
        clear.textContent='';
        note.textContent='PDF до 2 МБ';
    }
    clear.onclick=reset;
    field.onchange=()=>{
        const file=field.files[0];
        if(!file)return reset();
        if(!/\.pdf$/i.test(file.name)||file.size>2*1024*1024){
            reset();
            box.classList.add('has-error');
            note.textContent='Выберите PDF размером до 2 МБ';
            return;
        }
        box.classList.remove('has-error');
        clear.textContent=file.name+' ×';
        clear.hidden=false;
        note.textContent='';
    };
});

document.querySelectorAll('.work-slider').forEach(slider=>{
    const strip=slider.querySelector('.examples');
    slider.querySelectorAll('[data-shift]').forEach(button=>button.onclick=()=>{
        if(button.dataset.shift==='1')strip.append(strip.firstElementChild);
        else strip.prepend(strip.lastElementChild);
    });
});
const morePhotos=document.querySelector('.more-photos');
if(morePhotos&&photos.length>5){
    morePhotos.hidden=false;
    morePhotos.onclick=()=>{morePhotos.hidden=true; photos[5].focus()};
}
