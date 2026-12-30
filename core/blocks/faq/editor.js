(function({blocks,element,blockEditor,components}){
    const el=element.createElement;
    const {Button,TextControl,TextareaControl,CheckboxControl}=components;
    blocks.registerBlockType('sbm/faq',{
        apiVersion:3,
        edit({attributes:{heading,items},setAttributes}){
            const save=items=>setAttributes({items});
            function row(item,i){
                const update=patch=>save(items.map((entry,j)=>i===j?{...entry,...patch}:entry));
                function move(to){
                    const copy=items.slice();
                    copy.splice(to,0,...copy.splice(i,1));
                    save(copy);
                }
                return el('fieldset',{key:i},
                    el('legend',null,'Вопрос '+(i+1)),
                    el(TextControl,{label:'Вопрос',value:item.question,onChange:question=>update({question})}),
                    el(TextareaControl,{label:'Ответ',value:item.answer,onChange:answer=>update({answer}),
                        help:'Если ответ пустой, появится кнопка «Уточнить у менеджера».'}),
                    el(CheckboxControl,{label:'Раскрыть при загрузке',checked:!!item.open,onChange:open=>update({open})}),
                    el(Button,{disabled:i===0,onClick:()=>move(i-1)},'Выше'),
                    el(Button,{disabled:i===items.length-1,onClick:()=>move(i+1)},'Ниже'),
                    el(Button,{isDestructive:true,onClick:()=>save(items.filter((_,j)=>j!==i))},'Удалить')
                );
            }
            return el('div',blockEditor.useBlockProps(),
                el(TextControl,{label:'Заголовок',value:heading,onChange:heading=>setAttributes({heading})}),
                items.map(row),
                el(Button,{variant:'primary',onClick:()=>save([...items,{question:'',answer:'',open:false}])},'Добавить вопрос')
            );
        },
        save(){return null}
    });
})(window.wp);
