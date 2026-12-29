<?php
defined('ABSPATH') || exit;

// Keep briefs out of the public uploads directory. Only an authorized editor can download them.
function sb_uploaded_brief(){
    $file=$_FILES['project_pdf']??null;
    if(!$file || $file['error']===UPLOAD_ERR_NO_FILE)return null;
    if($file['error']!==UPLOAD_ERR_OK || $file['size']>2*MB_IN_BYTES || !is_uploaded_file($file['tmp_name'])
        || strtolower(pathinfo($file['name'],PATHINFO_EXTENSION))!=='pdf'){
        wp_send_json_error('Прикрепите PDF до 2 МБ',400);
    }
    $bytes=file_get_contents($file['tmp_name']);
    if(!$bytes || !str_starts_with($bytes,'%PDF-') || !str_contains(substr($bytes,-1024),'%%EOF')){
        wp_send_json_error('Не удалось прочитать PDF',400);
    }
    return base64_encode($bytes);
}
add_action('add_meta_boxes_sb_lead',function($post){
    if(!metadata_exists('post',$post->ID,'_sb_brief'))return;
    add_meta_box('sb-brief','Вложение',function($post){
        $url=admin_url('admin-post.php?action=sb_download_brief&id='.$post->ID);
        echo '<a href="'.esc_url(wp_nonce_url($url,'sb_brief_'.$post->ID)).'">Скачать PDF</a>';
    },'sb_lead','side');
});
add_action('admin_post_sb_download_brief',function(){
    $id=absint($_GET['id']??0);
    check_admin_referer('sb_brief_'.$id);
    if(!$id || get_post_type($id)!=='sb_lead' || !current_user_can('edit_post',$id))wp_die('Нет доступа.');
    $data=get_post_meta($id,'_sb_brief',true);
    if(!$data)wp_die('Файл недоступен.');
    nocache_headers();
    header('X-Content-Type-Options: nosniff');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="project-'.$id.'.pdf"');
    echo base64_decode($data,true);
    exit;
});
