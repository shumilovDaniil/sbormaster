(function({blocks,element,blockEditor,components}){
    const el=element.createElement;
    const sections={
        'price-list':{
            note:'Таблицы и минимум заказа берутся из тарифов калькулятора.',
            fields:{home:'Мебель для дома',office:'Офисная мебель',preparation:'Подготовка места',
                promo:'Предложение оценки',description:'Текст под предложением и гарантией',button:'Кнопка оценки',
                kitchen:'Кухня',warranty:'Гарантия',more:'Ссылка на гарантию',install:'Установка',connect:'Подключение'}
        },
        'price-notes':{fields:{heading:'Заголовок',left:'Левая колонка',right:'Правая колонка'}},
        inquiry:{
            note:'На сайте здесь появится форма с отправкой заявки в WordPress.',
            fields:{heading:'Заголовок',intro:'Описание',button:'Кнопка отправки'}
        },
        contacts:{
            note:'Адрес, телефон, почта и график меняются в разделе «Настройки → Общие → СборМастер».',
            fields:{heading:'Заголовок',intro:'Описание',address:'Заголовок карты',phone:'Заголовок телефона',
                email:'Заголовок почты',social:'Заголовок мессенджеров',button:'Кнопка обратного звонка'}
        }
    };
    for(const [name,{fields,note}] of Object.entries(sections)){
        blocks.registerBlockType('sbm/'+name,{
            apiVersion:3,
            edit({attributes,setAttributes}){
                const props=blockEditor.useBlockProps();
                return el('section',props,
                    el(components.Card,null,el(components.CardBody,null,
                        note && el('p',null,note),
                        ...Object.entries(fields).map(([key,label])=>{
                            const long=['intro','description','left','right'].includes(key);
                            return el(long?components.TextareaControl:components.TextControl,{
                                key,label,value:attributes[key],rows:long?(name==='price-notes'?8:3):undefined,
                                onChange:value=>setAttributes({[key]:value}),
                                __next40pxDefaultSize:true
                            });
                        })
                    ))
                );
            },
            save(){return null}
        });
    }
})(window.wp);
