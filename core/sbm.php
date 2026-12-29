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
  $id=wp_insert_post(['post_type'=>$type,'post_name'=>$slug,'post_title'=>html_entity_decode($title),'post_content'=>html_entity_decode($body),'post_status'=>'publish','menu_order'=>$i]);
  if($slug=='home' && $id){update_option('page_on_front',$id);update_option('show_on_front','page');}
 }
}
function sb_lead(){
 check_ajax_referer('sb_form','token');
 $phone=preg_replace('/\D/','',sanitize_text_field(wp_unslash($_POST['phone']??'')));
 if(!preg_match('/^[78][0-9]{10}$/',$phone)||empty($_POST['agree']))wp_send_json_error('Проверьте телефон и согласие');
 $key='sb_'.wp_hash($_SERVER['REMOTE_ADDR']);
 if(get_transient($key))wp_send_json_error('Повторите через минуту');
 $id=wp_insert_post(['post_type'=>'sb_lead','post_status'=>'private','post_title'=>'Заявка '.current_time('mysql'),'post_content'=>$phone."\n".substr(sanitize_text_field(wp_unslash($_POST['subject']??'')),0,500)]);
 if(!$id)wp_send_json_error('Не удалось сохранить заявку');
 set_transient($key,1,60);
 wp_send_json_success('Заявка принята');
}
add_action('wp_ajax_nopriv_sb_lead','sb_lead');
add_action('wp_ajax_sb_lead','sb_lead');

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

function sb_rates() {
    return [
        'Офисный шкаф для документов'=>650, 'Офисный шкаф для одежды'=>600,
        'Рабочий стол'=>250, 'Стол руководителя'=>700, 'Стол для переговоров'=>1200,
        'Металлические стеллажи'=>500, 'Офисная тумба под стол'=>450,
        'Офисная тумба под оргтехнику'=>550, 'Офисное кресло'=>250, 'Стулья для посетителей'=>150
    ];
}
