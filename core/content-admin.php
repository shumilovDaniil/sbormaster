<?php
defined('ABSPATH') || exit;

function sb_edit_sections(){
    return [
        'offers'=>['Акции',['Название страницы','Предложение','Условия','Подробности','Подпись карты']],
        'jobs'=>['Вакансии',['Вакансия','Требования',...array_fill(0,6,'Пункт требований'),'Условия работы',...array_fill(0,3,'Пункт условий'),'О работе','Подробности']]
    ];
}
add_action('admin_menu',function(){
    foreach(sb_edit_sections() as $slug=>[$label,$fields]){
        add_pages_page($label,$label,'edit_pages','sb-'.$slug,function()use($slug,$fields,$label){
            $post=get_page_by_path($slug);
            if(!$post || !current_user_can('edit_post',$post->ID))wp_die('Страница недоступна.');
            $lines=preg_split('/\R\s*\R/u',trim($post->post_content));
            if(has_blocks($post)||count($lines)!==count($fields)){
                echo '<p>Структура изменена. Используйте обычный редактор страницы.</p>';
                return;
            }
            echo '<div class="wrap"><h1>'.esc_html($label).'</h1>';
            if(isset($_GET['saved']))echo '<p>Изменения сохранены.</p>';
            echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">
                <input type="hidden" name="action" value="sb_edit_sections">
                <input type="hidden" name="slug" value="'.esc_attr($slug).'">';
            wp_nonce_field('sb_sections_'.$post->ID.wp_hash($post->post_content));
            foreach($fields as $i=>$field){
                printf('<p><label>%s<textarea class="large-text" rows="%d" name="lines[]" required>%s</textarea></label></p>',
                    esc_html($field),mb_strlen($lines[$i])>120?5:2,esc_textarea($lines[$i]));
            }
            submit_button();
            echo '</form></div>';
        });
    }
});
add_action('admin_post_sb_edit_sections',function(){
    $slug=sanitize_key($_POST['slug']??'');
    $fields=sb_edit_sections()[$slug][1]??[];
    $post=$fields?get_page_by_path($slug):null;
    if(!$post || !current_user_can('edit_post',$post->ID)||has_blocks($post))wp_die('Нет доступа.');
    check_admin_referer('sb_sections_'.$post->ID.wp_hash($post->post_content));
    require_once ABSPATH.'wp-admin/includes/post.php';
    if(wp_check_post_lock($post->ID))wp_die('Страница уже открыта другим редактором.');
    $lines=wp_unslash($_POST['lines']??[]);
    if(!is_array($lines)||count($lines)!==count($fields))wp_die('Проверьте поля.');
    $lines=array_map('sanitize_text_field',$lines);
    if(in_array('',$lines,true))wp_die('Заполните все поля.');
    $saved=wp_update_post(wp_slash(['ID'=>$post->ID,'post_content'=>implode("\n\n",$lines)]),true);
    if(is_wp_error($saved))wp_die('Ошибка сохранения.');
    wp_safe_redirect(admin_url('edit.php?post_type=page&page=sb-'.$slug.'&saved=1'));
    exit;
});

add_filter('manage_sb_lead_posts_columns',function($cols){
    $cols['delivery']='Уведомления';
    return $cols;
});
add_action('manage_sb_lead_posts_custom_column',function($column,$id){
    if($column!=='delivery')return;
    $labels=['sent'=>'отправлено','accepted'=>'принято почтовым сервисом','failed'=>'ошибка'];
    foreach(['mail'=>'Почта','telegram'=>'Telegram'] as $key=>$name){
        echo esc_html($name.' — '.($labels[get_post_meta($id,'_sb_'.$key,true)]??'нет данных')).'<br>';
    }
},10,2);
