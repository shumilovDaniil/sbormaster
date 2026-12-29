<?php
add_action('after_setup_theme',function(){add_theme_support('title-tag');add_theme_support('post-thumbnails');register_nav_menu('main','Главное меню');});
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('sb',get_stylesheet_uri());wp_enqueue_script('sb',get_theme_file_uri('app.js'),[],null,true);});
function sb_url($slug){return esc_url(get_permalink(get_page_by_path($slug)));}
function sb_img($name){return esc_url(get_theme_file_uri("img/$name.png"));}
function sb_cards($type, $count=-1) {
    $items = get_posts([
        'post_type'=>$type, 'numberposts'=>$count,
        'post__not_in'=>is_singular($type)?[get_queried_object_id()]:[],
        'orderby'=>['menu_order'=>'ASC','title'=>'ASC']
    ]);
    if (!$items) { echo '<p>Раздел пока пуст.</p>'; return; }
    echo '<div class="cards">';
    foreach ($items as $item) {
        $terms = $type==='service' ? get_the_terms($item,'sb_group') : [];
        $groups = is_array($terms) ? wp_list_pluck($terms,'term_id') : [];
        ?>
        <a data-groups="<?=esc_attr(implode(' ',$groups))?>" href="<?=esc_url(get_permalink($item))?>">
            <?=get_the_post_thumbnail($item,'medium')?>
            <strong><?=esc_html(get_the_title($item))?></strong>
            <p><?=esc_html(wp_trim_words(strip_shortcodes($item->post_content),18))?></p>
            <span>Подробнее →</span>
        </a>
        <?php
    }
    echo '</div>';
}
