<?php
defined('ABSPATH') || exit;

function sb_benefit_paths(){
    return [
 'M6 38v-4a24 24 0 0 1 17-23v18m18-18a24 24 0 0 1 17 23v4M23 16V8h18v21M3 38h58v6H3zM6 44q26 17 52 0M12 32q0-8 6-12',
 'M4 36h10v20H4zM14 39l11-6 15 1q8 4 0 8H29m12 0 14-7q8-1 4 6L39 55l-25-3M32 4l4 9 10 1-7 7 2 10-9-5-9 5 2-10-7-7 10-1z',
 'M10 6h44v52H10zM15 11h34v42H15zM20 33h6M28 43l9-10a8 8 0 0 0 8-11l-5 5-4-4 5-5a8 8 0 0 0-11 9l-9 10z',
 'M6 7h32v39H6zM6 20h32M6 33h32M19 13h6m-6 13h6m-6 13h6M10 46v6m22-6v6M41 25h14l4 14H42m3 0v15m12-15v15M39 54h23'
];
}

function sb_section_schema(){
    $types=[
        'Первый экран'=>'hero','Преимущества'=>'benefits','О компании'=>'difference',
        'Портфолио'=>'works','Команда'=>'team','Направления'=>'directions'
    ];
    $result=[];
    foreach(sb_home_fields() as $title=>$fields){
        $kind=$types[$title];
        if($kind==='hero')$fields=['heading'=>['Заголовок',''],'intro'=>['Вводный текст','','text']]+$fields;
        $section=['title'=>$title,'fields'=>[]];
        foreach($fields as $key=>$field){
            $type=$field[2]??'line';
            $section['fields'][$key]=[
                'label'=>$field[0],'type'=>$type,'default'=>$type==='image'?0:$field[1],
                'src'=>$type==='image'?sb_photo($key):''
            ];
        }
        $result[$kind]=$section;
    }
    return $result;
}
add_action('enqueue_block_editor_assets',function(){
    $handle='sbm-section-editor-script';
    if(!wp_script_is($handle,'registered'))return;
    $data=['schema'=>sb_section_schema(),'icons'=>sb_benefit_paths(),'tiles'=>array_map(fn($i)=>sb_img('pic'.$i),[1,2,3])];
    wp_add_inline_script($handle,'window.sbHomeEditor='.wp_json_encode($data,JSON_HEX_TAG).';','before');
});

function sb_home_plan($source){
    if(has_blocks($source) || wp_strip_all_tags($source)!==trim($source))return false;
    $copy=preg_split('/\R\s*\R/u',trim($source));
    if(count($copy)!==2 || str_contains($source,'['))return false;
    $values=['heading'=>$copy[0],'intro'=>$copy[1]]+sb_home_values();
    $children=[];
    $block=static fn($name,$attrs)=>[
        'blockName'=>'sbm/'.$name,'attrs'=>$attrs,'innerBlocks'=>[],'innerHTML'=>'','innerContent'=>[]
    ];
    foreach(sb_section_schema() as $variant=>$section){
        $fields=array_intersect_key($values,$section['fields']);
        $children[]=$block('section',compact('variant','fields'));
        if($variant==='difference')$children[]=$block('calculator',['heading'=>'Рассчитайте сборку за 1 минуту']);
    }
    $layout=$block('home',[]);
    $layout['innerBlocks']=$children;
    $layout['innerContent']=array_fill(0,count($children),null);
    $content=serialize_blocks([$layout]);
    $saved=parse_blocks($content)[0]['innerBlocks']??[];
    return $saved===$children?$content:false;
}

function sb_home_token($page){
    return 'sb_home_'.$page->ID.'_'.md5($page->post_content.wp_json_encode(sb_home_values()));
}
function sb_home_controls(){
    $id=(int)get_option('page_on_front');
    $page=$id?get_post($id):null;
    if(get_option('show_on_front')!=='page' || !$page || $page->post_type!=='page' || !current_user_can('edit_post',$page->ID))return false;
    $active=has_block('sbm/home',$page);
    $edit=get_edit_post_link($page->ID);
    if($active){
        echo '<p><a class="button button-primary" href="'.esc_url($edit).'">Редактировать секции в Gutenberg</a></p>';
        if(!metadata_exists('post',$page->ID,'_sb_before_blocks'))return true;
        echo '<p>При возврате сохранится копия текущих блоков. Восстановится текст до переноса.</p>';
    }else{
        if(!sb_home_plan($page->post_content)){
            echo '<p>Содержимое главной отличается от двух исходных абзацев. Автоматический перенос отключён для сохранения правок.</p>';
            return false;
        }
        echo '<h2>Перенос в Gutenberg</h2><p>Семь секций из текущей страницы и сохранённых настроек. Сначала сохраните изменения формы ниже. Перед переносом будет создана резервная копия.</p>';
    }
    ?>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
        <input type="hidden" name="action" value="sb_home_layout">
        <input type="hidden" name="mode" value="<?=$active?'restore':'convert'?>">
        <?php wp_nonce_field(sb_home_token($page));?>
        <?php submit_button($active?'Вернуть прежнюю главную':'Перенести главную в Gutenberg',$active?'secondary':'primary'); ?>
    </form>
    <?php
    return $active;
}
add_action('admin_post_sb_home_layout',function(){
    $id=(int)get_option('page_on_front');
    $page=$id?get_post($id):null;
    if(get_option('show_on_front')!=='page' || !$page || $page->post_type!=='page' || !current_user_can('manage_options') || !current_user_can('edit_post',$id))wp_die('Нет доступа.');
    check_admin_referer(sb_home_token($page));
    if(wp_check_post_lock($id))wp_die('Страницу редактирует другой пользователь.');
    $mode=$_POST['mode']??'';
    $source=$page->post_content;
    if($mode==='convert'){
        $next=sb_home_plan($source);
        $key='_sb_before_blocks';
    }elseif($mode==='restore' && has_block('sbm/home',$source)){
        $next=get_post_meta($id,'_sb_before_blocks',true);
        $key='_sb_before_restore';
    }else wp_die('Переход недоступен.');
    if(!$next)wp_die('Перенос невозможен. Проверьте содержимое главной.');
    if(!add_post_meta($id,'_sb_layout_history',wp_slash($source)))wp_die('Ошибка резервного копирования.');
    update_post_meta($id,$key,wp_slash($source));
    if(get_post_meta($id,$key,true)!==$source)wp_die('Не удалось проверить резервную копию.');
    clean_post_cache($id);
    if(get_post($id)->post_content!==$source)wp_die('Страница изменилась. Обновите её перед повтором.');
    $saved=wp_update_post(wp_slash(['ID'=>$id,'post_content'=>$next]),true);
    if(is_wp_error($saved))wp_die(esc_html($saved->get_error_message()));
    wp_safe_redirect($mode==='convert'?get_edit_post_link($id,'raw'):admin_url('themes.php?page=sb-home'));
    exit;
});

add_filter('page_row_actions',function($actions,$page){
    if(get_option('show_on_front')==='page' && (int)get_option('page_on_front')===$page->ID
        && current_user_can('manage_options') && sb_home_plan($page->post_content)){
        $actions['sb_home']='<a href="'.esc_url(admin_url('themes.php?page=sb-home')).'">Перенос в Gutenberg</a>';
    }
    return $actions;
},10,2);
