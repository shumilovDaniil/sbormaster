<?php
if(has_block('sbm/home')){
    the_content();
    return;
}
$home=sb_home_values();
$copy=explode("\n\n",str_replace("\r",'',wp_strip_all_tags(get_the_content())),2);
if(has_block('sbm/banner')){
    the_content();
}else{
    get_template_part('parts/hero',null,['title'=>$copy[0],'intro'=>$copy[1]??'']);
}

foreach(['benefits','difference','calculator','works','team','directions'] as $variant){
    if($variant==='calculator'){
        if(!has_block('sbm/banner') || !has_block('sbm/calculator'))get_template_part('calculator');
    }else{
        get_template_part('parts/home-section',null,compact('variant','home'));
    }
}
