<?php
function sb_home_fields(){
    static $schema;
    return $schema ??= json_decode(file_get_contents(__DIR__.'/home-fields.json'),true);
}
function sb_home_values(){
    $values=get_option('sb_home',[]);
    foreach(sb_home_fields() as $fields){
        foreach($fields as $key=>$field){
            $values[$key] ??= ($field[2]??'')==='image' ? 0 : $field[1];
        }
    }
    return $values;
}
function sb_home_image($key,$alt='',$class='',$home=null){
    $id=($home??sb_home_values())[$key];
    $attrs=['class'=>$class,'alt'=>$alt,'loading'=>$key==='master'?'eager':'lazy'];
    if($key==='master')$attrs['fetchpriority']='high';
    if(!$alt && !$class)unset($attrs['alt']);
    $image=$id ? wp_get_attachment_image($id,'large',false,$attrs) : '';
    if(!$image && $key==='master'){
        printf('<img src="%s" width="1305" height="1600" fetchpriority="high" alt="%s" class="%s">',sb_photo($key),esc_attr($alt),esc_attr($class));
        return;
    }
    echo $image ?: sprintf('<img src="%s" loading="%s" alt="%s" class="%s">',sb_photo($key),$attrs['loading'],esc_attr($alt),esc_attr($class));
}
add_action('admin_init',function(){
    register_setting('sb_home_group','sb_home',['sanitize_callback'=>function($data){
        $values=sb_home_values();
        foreach(sb_home_fields() as $fields){
            foreach($fields as $key=>$field){
                if(!isset($data[$key]))continue;
                $type=$field[2]??'';
                if($type==='url'){
                    $values[$key]=esc_url_raw($data[$key],['https']);
                }elseif($type==='image'){
                    $id=absint($data[$key]);
                    $values[$key]=wp_attachment_is_image($id)?$id:0;
                }else{
                    $values[$key]=$type==='text'?sanitize_textarea_field($data[$key]):sanitize_text_field($data[$key]);
                }
            }
        }
        return $values;
    }]);
});
add_action('admin_menu',function(){
    $hook=add_theme_page('Главная страница','Главная страница','manage_options','sb-home','sb_home_admin');
    add_action("load-$hook",function(){
        wp_enqueue_media();
        wp_enqueue_script('sb-media',get_theme_file_uri('home-admin.js'),['media-editor'],null,true);
    });
});
function sb_home_admin(){
    $data=sb_home_values(); ?>
    <div class="wrap"><h1>Главная страница</h1>
    <?php settings_errors(); if(sb_home_controls()){echo "</div>";return;} ?>
    <p>Заголовок и вводный текст меняются в <a href="<?=esc_url(get_edit_post_link(get_option('page_on_front')))?>">редакторе страницы</a>. Для фотографий можно выбрать замену из медиатеки.</p>
    <form action="options.php" method="post">
    <?php settings_fields('sb_home_group');
    foreach(sb_home_fields() as $section=>$fields):?>
        <h2><?=esc_html($section)?></h2>
        <table class="form-table"><tbody>
        <?php foreach($fields as $key=>$field): $name='sb_home['.$key.']'; ?>
        <tr><th><label for="<?=$key?>"><?=esc_html($field[0])?></label></th><td>
        <?php if(($field[2]??'')==='image'):?>
            <img style="max-width:160px;max-height:90px;display:block;margin-bottom:8px" alt="" data-original="<?=sb_photo($key)?>" src="<?=esc_url(wp_get_attachment_image_url($data[$key],'medium')?:sb_photo($key))?>">
            <input type="hidden" name="<?=$name?>" value="<?=absint($data[$key])?>">
            <button type="button" class="button" id="<?=$key?>" data-pick>Выбрать фото</button>
            <button type="button" class="button" data-restore>Вернуть исходное</button>
        <?php elseif(($field[2]??'')==='text'):?>
            <textarea class="large-text" rows="6" name="<?=$name?>" id="<?=$key?>"><?=esc_textarea($data[$key])?></textarea>
        <?php else:?>
            <input class="large-text" id="<?=$key?>" name="<?=$name?>" value="<?=esc_attr($data[$key])?>">
        <?php endif;?></td></tr>
        <?php endforeach;?></tbody></table>
    <?php endforeach;submit_button();?></form></div>
<?php }
