(function({blocks,element,blockEditor,components,data}){
    const el=element.createElement;
    const {useBlockProps,RichText,InspectorControls,MediaUpload,MediaUploadCheck}=blockEditor;
    const {Button,PanelBody}=components;
    blocks.registerBlockType('sbm/banner',{
        apiVersion:3,
        edit({attributes,setAttributes}){
            const {imageId,heading,intro}=attributes;
            const image=data.useSelect(select=>imageId?select('core').getMedia(imageId):null,[imageId]);
            const settings=el(InspectorControls,null,
                el(PanelBody,{title:'Фон баннера'},
                    el(MediaUploadCheck,null,
                        el(MediaUpload,{
                            allowedTypes:['image'],value:imageId,
                            onSelect:file=>setAttributes({imageId:file.id}),
                            render:({open})=>el(Button,{variant:'secondary',onClick:open},imageId?'Заменить фото':'Выбрать фото')
                        })
                    ),
                    imageId?el(Button,{variant:'tertiary',onClick:()=>setAttributes({imageId:0})},'Убрать фото'):null,
                    el('p',null,'Без фотографии фон будет однотонным. На главной мастер, карточки и форма добавляются темой.')
                )
            );
            return el('div',useBlockProps(),settings,
                image?.source_url?el('img',{src:image.source_url,alt:''}):null,
                el(RichText,{tagName:'h1',value:heading,allowedFormats:[],placeholder:'Заголовок страницы',onChange:heading=>setAttributes({heading})}),
                el(RichText,{tagName:'p',value:intro,allowedFormats:[],placeholder:'Краткое описание',onChange:intro=>setAttributes({intro})})
            );
        },
        save(){return null}
    });
})(window.wp);
