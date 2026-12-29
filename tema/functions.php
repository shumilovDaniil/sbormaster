<?php
add_action('after_setup_theme',function(){add_theme_support('title-tag');add_theme_support('post-thumbnails');register_nav_menu('main','Главное меню');});
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('sb',get_stylesheet_uri());wp_enqueue_script('sb',get_theme_file_uri('app.js'),[],null,true);});
function sb_url($slug){return esc_url(get_permalink(get_page_by_path($slug)));}
function sb_img($name){return esc_url(get_theme_file_uri("img/$name.png"));}
function sb_cards($type,$count=-1){
 echo '<div class="cards">';
 foreach(get_posts(['post_type'=>$type,'numberposts'=>$count,'orderby'=>'menu_order','order'=>'ASC']) as $item){
 echo '<a href="'.esc_url(get_permalink($item)).'">'.get_the_post_thumbnail($item,'medium').'<strong>'.esc_html($item->post_title).'</strong><p>'.esc_html(wp_trim_words($item->post_content,20)).'</p>Подробнее →</a>';
 }
 echo '</div>';
}
