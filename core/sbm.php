<?php
/* Plugin Name: Sbormaster — контент и заявки */
add_action('init',function(){
 foreach(['service'=>'Услуги','project'=>'Проекты','sb_lead'=>'Заявки'] as $type=>$label){
  $public=$type!='sb_lead';
  register_post_type($type,['label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>$public,'supports'=>['title','editor','thumbnail','page-attributes'],'capability_type'=>$public?'post':'page']);
 }
});
function sb_seed(){
 foreach(json_decode(file_get_contents(__DIR__.'/data.json'),true) as $i=>[$type,$slug,$title,$body]){
  if(get_page_by_path($slug,OBJECT,$type))continue;
  $content=html_entity_decode($body);
  if($slug==='home' && function_exists('sb_home_plan')){
      $content=sb_home_plan($content)?:$content;
  }
  $id=wp_insert_post(wp_slash(['post_type'=>$type,'post_name'=>$slug,'post_title'=>html_entity_decode($title),'post_content'=>$content,'post_status'=>'publish','menu_order'=>$i]));
  if($slug=='home' && $id){update_option('page_on_front',$id);update_option('show_on_front','page');}
 }
}
require_once __DIR__.'/pricing.php';
require_once __DIR__.'/settings.php';
require_once __DIR__.'/leads.php';

add_action('init', function () {
    register_taxonomy('sb_group', 'service', [
        'label' => 'Разделы услуг',
        'public' => false,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
    ]);
    if (get_option('sb_groups_v1') || !get_page_by_path('service-7', OBJECT, 'service')) return;
    $groups = [
        'Квартира' => [3,5,7,9,11],
        'Организации' => [15,17,19],
        'Офис' => [22,24],
        'Учреждения' => [28,30,32,34,36],
    ];
    foreach ($groups as $name => $numbers) {
        foreach ($numbers as $number) {
            $item = get_page_by_path('service-'.$number, OBJECT, 'service');
            if ($item && !has_term('', 'sb_group', $item)) {
                if (is_wp_error(wp_set_object_terms($item->ID, $name, 'sb_group'))) return;
            }
        }
    }
    update_option('sb_groups_v1', 1);
}, 20);

add_filter('block_categories_all',function($categories){
    $categories[]=['slug'=>'sbm','title'=>'СборМастер'];
    return $categories;
});
add_action('init',function(){
    register_block_type(__DIR__.'/blocks/calculator');
    register_block_type(__DIR__.'/blocks/banner');
    register_block_type(__DIR__.'/blocks/home');
    register_block_type(__DIR__.'/blocks/section');
    register_block_type(__DIR__.'/blocks/faq');
    wp_register_script('sbm-page-editor',plugins_url('blocks/page-editor.js',__FILE__),
        ['wp-blocks','wp-element','wp-block-editor','wp-components'],filemtime(__DIR__.'/blocks/page-editor.js'),true);
    foreach(['price-list','price-notes','inquiry','contacts'] as $name){
        register_block_type(__DIR__.'/blocks/'.$name);
    }
});
require_once __DIR__.'/demo-blocks.php';
require_once __DIR__.'/content-admin.php';
