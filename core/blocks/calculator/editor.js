(function({blocks,element,blockEditor}){
    const el=element.createElement;
    const {useBlockProps,RichText}=blockEditor;
    blocks.registerBlockType('sbm/calculator',{
        apiVersion:3,
        edit({attributes,setAttributes}){
            return el('div',useBlockProps(),
                el(RichText,{
                    tagName:'h2',value:attributes.heading,allowedFormats:[],
                    placeholder:'Заголовок калькулятора',
                    onChange:heading=>setAttributes({heading})
                }),
                el('div',{className:'sbm-preview'},
                    el('div',null,
                        el('strong',null,'Удалённость от МКАД'),
                        el('span',null,'Тип услуги'),
                        el('span',null,'Вид мебели и количество')
                    ),
                    el('div',null,
                        el(RichText,{tagName:'strong',value:attributes.totalLabel,allowedFormats:[],
                            placeholder:'Название итога',onChange:totalLabel=>setAttributes({totalLabel})}),
                        el(RichText,{tagName:'p',value:attributes.nextLabel,allowedFormats:[],
                            placeholder:'Текст кнопки',onChange:nextLabel=>setAttributes({nextLabel})}),
                        el('p',null,'Расчёт по действующим тарифам и отправка заявки доступны на сайте.')
                    )
                )
            );
        },
        save(){return null}
    });
})(window.wp);
