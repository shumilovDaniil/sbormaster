<?php
defined('ABSPATH') || exit;

add_filter('document_title_parts',function($parts){
    if(is_front_page())$parts=['title'=>'Сборка мебели в Москве и Санкт-Петербурге — СборМастер'];
    elseif(isset($parts['site']))$parts['site']='СборМастер';
    return $parts;
});
add_action('wp_head',function(){
    if(!is_singular() || is_preview() || post_password_required() || !is_post_publicly_viewable(get_queried_object()))return;
    $contacts=sb_contacts();
    $url=get_permalink();
    $description=get_post_field('post_excerpt',get_queried_object_id());
    if(!$description){
        $description=is_front_page()?'Сборка кухонь, домашней и офисной мебели. Рассчитайте стоимость сборки и оформите заявку онлайн.':
            get_the_title().' — СборМастер. '.$contacts['hours'].'. Телефон '.$contacts['phone'].'.';
    }
    $description=wp_html_excerpt(wp_strip_all_tags($description),160,'…');
    echo '<meta name="description" content="'.esc_attr($description).'">'."\n";
    foreach(['title'=>wp_get_document_title(),'description'=>$description,'type'=>'website','url'=>$url,'image'=>get_the_post_thumbnail_url(null,'large')?:sb_photo('master')] as $name=>$value){
        echo '<meta property="og:'.esc_attr($name).'" content="'.esc_attr($value).'">'."\n";
    }
    $company=['@type'=>'LocalBusiness','@id'=>home_url('/#company'),'name'=>'СборМастер','url'=>home_url('/'),
        'address'=>$contacts['address'],'telephone'=>$contacts['phone'],'email'=>$contacts['email']];
    $page=['@type'=>is_singular('service')?'Service':'WebPage','url'=>$url,'name'=>wp_get_document_title(),
        'description'=>$description,is_singular('service')?'provider':'publisher'=>$company];
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org']+$page,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE).'</script>';
},5);
add_action('init',function(){add_post_type_support('page','excerpt');});
