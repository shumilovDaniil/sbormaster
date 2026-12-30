<?php
defined('ABSPATH') || exit;

function sb_page_sections($slug,$lines){
    $sections=match($slug){
        'prices'=>count($lines)===14?[
            'banner'=>['heading'=>$lines[0],'intro'=>$lines[1],'themePhoto'=>true],
            'price-list'=>array_combine(['home','office','preparation','kitchen','warranty','more','install','connect'],array_slice($lines,2,8)),
            'inquiry'=>[],
            'price-notes'=>['heading'=>$lines[11],'left'=>$lines[12],'right'=>$lines[13]]
        ]:[],
        'contacts'=>count($lines)===11?[
            'contacts'=>['heading'=>$lines[0],'intro'=>$lines[1],'address'=>$lines[2],'phone'=>$lines[4],'email'=>$lines[8]],
            'inquiry'=>[]
        ]:[],
        'calculator'=>['calculator'=>['heading'=>$lines[0],'standalone'=>true]],
        default=>[]
    };
    $markup=[];
    foreach($sections as $name=>$attrs){
        $block=get_comment_delimited_block_content('sbm/'.$name,$attrs,'');
        if((parse_blocks($block)[0]['attrs']??null)!==$attrs)return '';
        $markup[]=$block;
    }
    return implode("\n\n",$markup);
}

// Only convert the unchanged starter text. Leave saved blocks and customer edits alone.
function sb_demo_blocks(){
    if(!function_exists('sb_home_plan'))return [];
    $converted=[];
    foreach(json_decode(file_get_contents(__DIR__.'/data.json'),true) as [$type,$slug,$title,$body]){
        if($type!=='page'||!in_array($slug,['home','services','portfolio','faq','prices','calculator','contacts'],true))continue;
        $post=get_page_by_path($slug);
        if(!$post || $post->post_content!==html_entity_decode($body) || has_blocks($post)
            || $post->post_title!==html_entity_decode($title))continue;
        if(is_admin() && (!current_user_can('edit_post',$post->ID) || wp_check_post_lock($post->ID)))continue;
        $source=$post->post_content;
        $parts=preg_split('/\R\s*\R/u',trim($source),3);
        if($slug==='home'){
            if((int)get_option('page_on_front')!==$post->ID)continue;
            $result=sb_home_plan($source);
        }elseif(in_array($slug,['prices','calculator','contacts'],true)){
            $result=sb_page_sections($slug,preg_split('/\R\s*\R/u',trim($source)));
        }else{
            if($slug==='faq'){
                $items=[['question'=>$parts[1],'answer'=>$parts[2],'open'=>true]];
                foreach(json_decode(file_get_contents(get_theme_file_path('questions.json')),true) as $question){
                    $items[]=['question'=>$question,'answer'=>'','open'=>false];
                }
                $name='sbm/faq';
                $attrs=['heading'=>$parts[0],'items'=>$items];
            }else{
                $name='sbm/banner';
                $attrs=['heading'=>$parts[0],'intro'=>implode("\n\n",array_slice($parts,1)),'themePhoto'=>true];
            }
            $result=get_comment_delimited_block_content($name,$attrs,'');
            if((parse_blocks($result)[0]['attrs']??null)!==$attrs)continue;
        }
        if(!$result || !add_post_meta($post->ID,'_sb_before_blocks',wp_slash($source),true))continue;
        $saved=wp_update_post(wp_slash(['ID'=>$post->ID,'post_content'=>$result]),true);
        if(is_wp_error($saved)||!$saved){
            delete_post_meta($post->ID,'_sb_before_blocks',$source);
            continue;
        }
        $converted[]=$post->post_title;
    }
    return $converted;
}

add_action('admin_menu',function(){
    add_management_page('СборМастер','СборМастер','manage_options','sb-demo-blocks',function(){
        echo '<div class="wrap"><h1>Перенос демостраниц в Gutenberg</h1>';
        if(isset($_GET['converted']))echo '<p>Перенесено страниц — '.absint($_GET['converted']).'</p>';
        echo '<p>Главная, каталог услуг, портфолио, частые вопросы, цены, калькулятор и контакты. Изменённые страницы будут пропущены. Исходный текст сохранится в метаданных страницы.</p>';
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="sb_demo_blocks">';
        wp_nonce_field('sb_demo_blocks');
        submit_button('Перенести демостраницы');
        echo '</form></div>';
    });
});
add_action('admin_post_sb_demo_blocks',function(){
    if(!current_user_can('manage_options'))wp_die('Нет доступа.');
    check_admin_referer('sb_demo_blocks');
    $count=count(sb_demo_blocks());
    wp_safe_redirect(admin_url('tools.php?page=sb-demo-blocks&converted='.$count));
    exit;
});
