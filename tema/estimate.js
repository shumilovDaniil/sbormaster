function startCalculator(root) {
    const find=selector=>root.querySelector(selector);
    const list=find('[data-items]');
    const form=find('.estimate__contact'), settings=find('.estimate__settings');
    const next=find('[data-next]'), add=find('[data-add]'), km=find('[data-km]');
    const distanceBox=find('.estimate__inputs');
    const rates=[...find('template').content.querySelectorAll('[data-rate]')];
    const byId=new Map(rates.map(opt=>[opt.value,opt]));
    const money=value=>value.toLocaleString('ru-RU')+' ₽';

    function appendItem(initial) {
        const row=find('template').content.firstElementChild.cloneNode(true);
        const selector=row.querySelector('[data-kind]');
        const category=row.querySelector('[data-category]');
        category.value=byId.get(initial)?.dataset.group || list.lastElementChild?.querySelector('[data-category]').value || category.value;
        function populate(selected){
            const used=[...list.querySelectorAll('[data-kind]')].map(el=>el.value);
            selector.replaceChildren(...rates.filter(opt=>opt.dataset.group===category.value).map(opt=>opt.cloneNode(true)));
            selector.value=selected||[...selector.options].find(opt=>!used.includes(opt.value))?.value||selector.options[0].value;
        }
        populate(initial);
        category.onchange=()=>{populate();update()};
        row.querySelector('button').onclick=()=>{
            row.remove();
            update();
            list.lastElementChild.querySelector('select').focus();
        };
        list.append(row);
        update();
        return selector;
    }
    function update(){
        const items={};
        const first=list.firstElementChild;
        if(first&&!first.contains(distanceBox))first.prepend(distanceBox);
        km.style.setProperty('--progress',Number(km.value)/Number(km.max)*100+'%');
        const distance=Number(km.value);
        let valid=true;
        for(const row of list.children){
            const key=row.querySelector('[data-kind]').value;
            const input=row.querySelector('[data-qty]');
            row.querySelector('button').disabled=list.children.length===1;
            items[key]=(items[key]||0)+Number(input.value);
            if(!input.checkValidity()||items[key]>999)valid=false;
        }
        add.disabled=list.children.length>=rates.length;
        next.disabled=!valid;
        find('[data-distance]').textContent=distance+' км';
        const breakdown=find('[data-breakdown]');
        breakdown.replaceChildren();
        const line=(label,price)=>{
            const p=document.createElement('p'), b=document.createElement('b');
            b.textContent=price;
            p.append(label,b);
            breakdown.append(p);
        };
        const total=find('[data-total]');
        if(!valid){
            total.textContent='Укажите от 1 до 999 шт. каждого вида';
            return;
        }
        const travel=distance*Number(root.dataset.travel);
        line('Выезд за пределы МКАД',money(travel));
        const detail=document.createElement('small');
        detail.textContent=distance+' км × '+root.dataset.travel+' руб';
        breakdown.append(detail);
        let work=0, negotiated=false;
        for(const [key,qty] of Object.entries(items)){
            const option=byId.get(key);
            const price=option.dataset.rate;
            if(!price)negotiated=true;
            work+=Number(price)*qty;
            line(option.textContent+(qty===1?'':' × '+qty),price?money(Number(price)*qty):'Договорная');
        }

        total.textContent=negotiated?'Итого по согласованию':'Итого от '+money(Math.max(work,Number(root.dataset.min))+travel);
        form.elements.order.value=JSON.stringify({km:distance,items});
        form.elements.message.value=find('[data-description]').value;
    }
    function step(checkout){
        root.classList.toggle('is-checkout',checkout);
        settings.hidden=checkout;
        form.hidden=!checkout;
        next.hidden=checkout;
        if(checkout){
            update();
            form.querySelector('output').textContent='';
            form.elements.namedItem('name').focus();
        }else next.focus();
    }
    const requested=new URLSearchParams(location.search).get('item');
    appendItem(byId.has(requested)?requested:null);
    add.onclick=()=>appendItem().focus();
    settings.addEventListener('input',update);
    next.onclick=()=>step(true);
    find('[data-back]').onclick=()=>step(false);
}
document.querySelectorAll('[data-calculator]').forEach(startCalculator);
