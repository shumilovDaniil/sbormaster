<?php
add_action('after_setup_theme',function(){add_theme_support('title-tag');add_theme_support('post-thumbnails');register_nav_menu('main','Главное меню');});
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('sb',get_stylesheet_uri(),[],filemtime(get_theme_file_path('style.css')));wp_enqueue_script('sb',get_theme_file_uri('app.js'),[],filemtime(get_theme_file_path('app.js')),true);});
function sb_url($slug){return esc_url(get_permalink(get_page_by_path($slug)));}
function sb_img($name){
    $ext=in_array($name,['master','pic0','pic4'],true)?'webp':'png';
    return esc_url(get_theme_file_uri("img/$name.$ext"));
}
function sb_cards($type, $count=-1, $headings=[]) {
    $items = get_posts([
        'post_type'=>$type, 'numberposts'=>$count,
        'post__not_in'=>is_singular($type)?[get_queried_object_id()]:[],
        'orderby'=>['menu_order'=>'ASC','title'=>'ASC']
    ]);
    if (!$items) { echo '<p>Раздел пока пуст.</p>'; return; }
    // Assign each card one position in the full list and keep all filter memberships.
    $sections=array_fill_keys(array_keys($headings),[]);
    foreach($items as $item){
        $terms=$type==='service'?get_the_terms($item,'sb_group'):[];
        $groups=is_array($terms)?wp_list_pluck($terms,'term_id'):[];
        $matches=array_intersect(array_keys($headings),$groups);
        $sections[reset($matches)?:0][]=[$item,$groups];
    }
    echo '<div class="cards">';
    foreach($sections as $id=>$rows){
        if(!$rows)continue;
        if($headings)echo '<h2 data-category-id="'.intval($id).'">'.esc_html($headings[$id]??'Другие услуги').'</h2>';
        $group_name=$headings?get_term($id,'sb_group'):null;
        $name=$group_name instanceof WP_Term?$group_name->name:'';
        // Respect manual ordering, rearrange only the original demo sequence.
        if($name==='Квартира' && array_map(fn($row)=>$row[0]->post_name,$rows)===
            ['service-7','service-9','service-3','service-5','service-11']){
            $rows=[$rows[2],$rows[0],$rows[1],$rows[4],$rows[3]];
        }
        foreach($rows as $offset=>[$item,$groups]){
            if($name==='Квартира' && $offset===3) get_template_part('parts/catalog-promo',null,['group'=>$id,'moving'=>true]);
            $rate=sb_service_rate($item->post_name);
            ?>
            <a class="<?=($headings && $item->post_name==='service-22')?'catalog-card--compact':''?>" data-groups="<?=esc_attr(implode(' ',$groups))?>" href="<?=esc_url(get_permalink($item))?>">
                <?php if($headings):?>
                    <div class="catalog-photo"><?php sb_cover($item,false,true); ?></div>
                <?php else:sb_cover($item);endif;?>
                <?php if($rate && $headings):?>
                    <small>от <?=number_format(sb_pricing()['items'][$rate][2],0,',',' ')?> ₽</small>
                <?php endif;?>
                <strong><?=esc_html(get_the_title($item))?></strong>
                <p><?=esc_html(wp_trim_words(strip_shortcodes($item->post_content),18))?></p>
                <span>Подробнее →</span>
            </a>
            <?php
        }
        if($name==='Офис') get_template_part('parts/catalog-promo',null,['group'=>$id,'moving'=>false]);
    }
    echo '</div>';
}

function sb_photo($name) {
    return esc_url(get_theme_file_uri("img/site/$name.webp"));
}
function sb_cover($item,$detail=false,$catalog=false) {
    $project=$item->post_type==='project';
    if(has_post_thumbnail($item)){
        echo get_the_post_thumbnail($item,'large');
        if(!$detail || !$project) return;
    }
    $gallery=$project && $detail;
    if($gallery) echo '<div class="gallery">';
    $images=$gallery ? sb_project_photos($item) : [];
    if(!$gallery){
        $key=$item->post_name.($project?'-0':'');
        if($catalog && is_file(get_theme_file_path("img/site/card-$key.webp"))) $key="card-$key";
        if(is_file(get_theme_file_path("img/site/$key.webp"))) $images[]=sb_photo($key);
    }
    foreach($images as $i=>$url){
        if($gallery) echo '<a href="'.$url.'">';
        echo '<img loading="lazy" src="'.$url.'" alt="'.esc_attr($item->post_title.' — '.($i+1)).'">';
        if($gallery) echo '</a>';
    }
    if($gallery) echo '</div>';
}
require_once __DIR__.'/contacts.php';
require_once __DIR__.'/home-settings.php';

function sb_project_photos($item){
    $keys=$item->post_name==='project-2'
        ? array_merge(['project-2-0'],array_map(fn($i)=>"lab-$i",range(3,11)))
        : array_map(fn($i)=>$item->post_name."-$i",range(0,2));
    return array_map('sb_photo',array_filter($keys,fn($key)=>is_file(get_theme_file_path("img/site/$key.webp"))));
}

add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('sb-company',get_theme_file_uri('company.css'),['sb'],filemtime(get_theme_file_path('company.css')));
});

// Use distinct family aliases so an absent Regular never resolves to Medium.
add_action('wp_enqueue_scripts',function(){
    foreach(['regular'=>400,'medium'=>500] as $style=>$weight){
        $path='fonts/geometria_'.$style.'.otf';
        $src='local("Geometria-'.ucfirst($style).'")';
        if(is_file(get_theme_file_path($path))){
            $src.=',url("'.esc_url_raw(get_theme_file_uri($path)).'") format("opentype")';
        }
        wp_add_inline_style('sb-company','@font-face{font-family:SBGeo'.$weight.';font-weight:'.$weight.';font-display:swap;src:'.$src.'}');
    }
},20);
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_script('sb-estimate',get_theme_file_uri('estimate.js'),['sb'],filemtime(get_theme_file_path('estimate.js')),true);
    wp_enqueue_style('sb-prices',get_theme_file_uri('pricing.css'),['sb-company'],filemtime(get_theme_file_path('pricing.css')));
});

add_action('wp_enqueue_scripts',function(){
    if(is_page('services')||is_singular('service')){
        wp_enqueue_style('sb-services',get_theme_file_uri('services.css'),['sb-prices'],filemtime(get_theme_file_path('services.css')));
    }
});

add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('sb-banner',get_theme_file_uri('banner.css'),['sb-prices'],filemtime(get_theme_file_path('banner.css')));
});

function sb_service_terms(){
    $terms=get_terms(['taxonomy'=>'sb_group','orderby'=>'term_id']);
    return is_wp_error($terms)?[]:$terms;
}
require_once __DIR__.'/home-blocks.php';
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('sb-layout',get_theme_file_uri('layout.css'),['sb-banner'],filemtime(get_theme_file_path('layout.css')));
},30);

function sb_service_rate($slug){
    $rates=['service-7'=>'kitchen','service-9'=>'closet','service-3'=>'sofa','service-5'=>'room','service-11'=>'wall','service-19'=>'rack'];
    return $rates[$slug]??null;
}
require_once __DIR__.'/seo.php';

add_action('wp_enqueue_scripts',function(){
    foreach([400=>'regular',500=>'medium',600=>'demi',700=>'bold'] as $weight=>$style){
        $path='fonts/avenirnextcyr-'.$style.'.woff2';
        if(!is_file(get_theme_file_path($path)))continue;
        $url=esc_url_raw(get_theme_file_uri($path));
        wp_add_inline_style('sb','@font-face{font-family:"Avenir Next Cyr";font-display:swap;font-weight:'.$weight.';src:url("'.$url.'") format("woff2")}');
    }
},20);
