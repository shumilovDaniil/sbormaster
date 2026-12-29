(function({blocks,element,blockEditor,components,data},config){
    const el=element.createElement;
    const {useBlockProps,InnerBlocks,PlainText,MediaUpload,MediaUploadCheck,InspectorControls}=blockEditor;
    const {Button,PanelBody,TextControl}=components;
    blocks.registerBlockType('sbm/home',{
        apiVersion:3,
        edit(){
            return el('div',useBlockProps(),el(InnerBlocks));
        },
        save(){return el(InnerBlocks.Content)}
    });
    if(!config)return;
    const {schema,tiles}=config;
    function Photo({id,set,field}){
        const media=data.useSelect(select=>id?select('core').getMedia(id):null,[id]);
        return el('div',{className:'sb-edit-photo'},
            el('img',{src:media?.source_url||field.src,alt:field.label}),
            el(MediaUploadCheck,null,el('div',{className:'sb-edit-tools'},
                el(MediaUpload,{allowedTypes:['image'],value:id,onSelect:file=>set(file.id),
                    render:({open})=>el(Button,{variant:'secondary',onClick:open},'Заменить фото')}),
                id?el(Button,{onClick:()=>set(0)},'Вернуть исходное'):null
            ))
        );
    }
    function edit({attributes,setAttributes}){
        const {variant,fields}=attributes;
        const props=useBlockProps({className:'sb-edit sb-edit-'+variant});
        if(!schema[variant])return el('div',props,'Неизвестная секция');
        const def=schema[variant].fields;
        const value=key=>fields[key]??def[key].default;
        const set=key=>next=>setAttributes({fields:{...fields,[key]:next}});
        const text=(key,style='')=>el(PlainText,{className:'sb-edit-text '+style,
            value:value(key),onChange:set(key),placeholder:def[key].label,'aria-label':def[key].label});
        const photo=key=>el(Photo,{id:value(key),set:set(key),field:def[key]});
        const grid=(items,render)=>el('div',{className:'sb-edit-grid'},items.map(i=>el('div',{key:i},render(i))));
        const heading=key=>text(key,'sb-edit-heading');
        switch(variant){
            case 'hero':
                return el('div',props,el('div',null,heading('heading'),text('intro'),
                    grid([1,2,3],i=>el('div',null,el('img',{src:tiles[i-1],alt:''}),text('tile'+i,'sb-edit-bold'),text('intro'+i)))
                ),photo('master'));
            case 'benefits':
                return el('div',props,grid([0,1,2,3],i=>el('div',null,
                    el('svg',{'aria-hidden':true,viewBox:'0 0 64 64'},el('path',{d:config.icons[i]})),text('benefit'+i))));
            case 'difference':
                return el('div',props,el('div',null,photo('about'),text('badge','sb-edit-badge')),
                    el('div',null,heading('about_title'),text('about_text')));
            case 'works':
                return el('div',props,heading('works'),grid([1533,1536,1539],i=>
                    el('div',null,photo('work'+i),text('caption'+i))));
            case 'team':
                return el('div',props,
                    el(InspectorControls,null,el(PanelBody,{title:'Видео'},el(TextControl,{
                        label:def.video.label,type:'url',value:value('video'),onChange:set('video')
                    }))),
                    el('div',null,heading('story_title'),text('story_text')),photo('team'));
            case 'directions':
                return el('div',props,heading('kinds'),text('subtitle'),grid([5,7,6,4],i=>
                    el('div',null,photo('kind'+i),text('label'+i,'sb-edit-badge'),text('desc'+i))));
        }
    }
    blocks.registerBlockType('sbm/section',{
        apiVersion:3,edit,save(){return null},
        variations:Object.entries(schema).map(([name,item])=>({
            name,title:item.title,attributes:{variant:name},isActive:['variant'],
            scope:['inserter','block'],isDefault:name==='benefits'
        }))
    });
})(window.wp,window.sbHomeEditor);
