document.querySelectorAll('[data-pick]').forEach(button=>{
 const cell=button.closest('td');
 const preview=cell.querySelector('img');
 const field=cell.querySelector('input');
 button.onclick=()=>{
   const picker=wp.media({title:'Выберите фото',library:{type:'image'},multiple:false});
   picker.on('select',()=>{
     const image=picker.state().get('selection').first().toJSON();
     field.value=image.id;
     preview.src=image.sizes?.medium?.url||image.url;
   });
   picker.open();
 };
 cell.querySelector('[data-restore]').onclick=()=>{
   field.value=0;
   preview.src=preview.dataset.original;
 };
});
