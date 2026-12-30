<?php
defined('ABSPATH') || exit;

require_once __DIR__.'/attachments.php';

function sb_request_field($key,$max,$multiline=false){
    $raw=$_POST[$key]??'';
    if(!is_string($raw)) wp_send_json_error('Проверьте поля формы',400);
    $raw=wp_unslash($raw);
    $value=$multiline?sanitize_textarea_field($raw):sanitize_text_field($raw);
    if(mb_strlen($value)>$max) wp_send_json_error('Слишком длинное значение поля',400);
    return $value;
}

function sb_lead(){
    if(!empty($_POST['sb_website']))wp_send_json_error('Проверьте поля формы',400);
    if(!check_ajax_referer('sb_form','token',false))wp_send_json_error('Обновите страницу и повторите отправку',403);
    $types=['callback'=>'Заявка','job'=>'Анкета','partner'=>'Предложение','estimate'=>'Расчёт'];
    $type=sb_request_field('request_type',16)?:'callback';
    if(!isset($types[$type]))wp_send_json_error('Неизвестный тип заявки',400);
    $number=sb_request_field('phone',30);
    $phone=preg_replace('/\D/','',$number);
    if(!preg_match('/^[+0-9 ()-]+$/D',$number)||!preg_match('/^[78][0-9]{10}$/D',$phone)){
        wp_send_json_error('Введите телефон из 11 цифр, начиная с +7 или 8',400);
    }
    if(!in_array(sb_request_field('agree',4),['1','on'],true))wp_send_json_error('Подтвердите согласие на обработку данных',400);
    $lines=['Телефон: '.$phone];
    $source=absint(sb_request_field('source_id',12));
    if($source && is_post_publicly_viewable($source))$lines[]='Страница: '.get_the_title($source);
    if($type==='callback'){
        $name=sb_request_field('name',80);
        if($name!=='')$lines[]='Имя: '.$name;
        $message=sb_request_field('message',1500,true);
        if($message!=='')$lines[]=$message;
        $lines[]='Тема: '.sb_request_field('subject',200);
    }elseif($type==='estimate'){
        $name=sb_request_field('name',80);
        $estimate=sb_estimate_lines(sb_request_field('order',3000));
        if($name===''||!$estimate)wp_send_json_error('Проверьте имя и позиции расчёта',400);
        $lines[]='Имя: '.$name;
        $lines=array_merge($lines,$estimate);
        $lines[]=sb_request_field('message',1500,true);
    }else{
        $name=sb_request_field('name',80);
        $message=sb_request_field('message',2000,true);
        if($name===''||$message==='')wp_send_json_error('Заполните имя и описание',400);
        $lines[]='Имя: '.$name;
        $lines[]=$message;
        if($type==='job'){
            foreach(['age'=>['Возраст',1,120],'years'=>['Опыт в годах',0,100]] as $key=>[$label,$min,$max]){
                $value=sb_request_field($key,3);
                if($value==='')continue;
                if(!ctype_digit($value)||(int)$value<$min||(int)$value>$max)wp_send_json_error('Проверьте поле «'.$label.'»',400);
                $lines[]=$label.': '.$value;
            }
            $car=sb_request_field('car',3);
            if(!in_array($car,['','yes','no'],true))wp_send_json_error('Проверьте поле «Наличие авто»',400);
            if($car!=='')$lines[]='Авто: '.($car==='yes'?'да':'нет');
        }
    }
    $key='sb_'.wp_hash($_SERVER['REMOTE_ADDR']??'local');
    if(get_transient($key))wp_send_json_error('Повторите через минуту',429);
    $brief=sb_uploaded_brief();
    $id=wp_insert_post(wp_slash([
        'post_type'=>'sb_lead','post_status'=>'private',
        'post_title'=>$types[$type].' '.current_time('mysql'),
        'meta_input'=>$brief?['_sb_brief'=>$brief]:[],
        'post_content'=>implode("\n",$lines),
    ]),true);
    if(is_wp_error($id)||!$id)wp_send_json_error('Не удалось сохранить заявку',500);
    if($brief && !metadata_exists('post',$id,'_sb_brief')){
        wp_send_json_error('Заявка принята, но файл не сохранён. Свяжитесь с менеджером.',500);
    }
    set_transient($key,1,60);
    // The private post is the source of truth even when the mail transport fails.
    try {
        $accepted=false;
        $recipient=(get_option('sb_rates',[])['email']??'')?:get_option('admin_email');
        if(is_email($recipient)){
            $accepted=wp_mail(
                $recipient,
                '[SBORMASTER] '.$types[$type],
                wp_strip_all_tags(implode("\n",$lines)),
                ['Content-Type: text/plain; charset=UTF-8']
            );
        }
    } catch (Throwable $error) {
        // Do not expose personal data or transport details in the AJAX response.
        error_log('SBORMASTER: mail transport failed for lead '.(int)$id);
    }
    update_post_meta($id,'_sb_mail',$accepted?'accepted':'failed');
    sb_notify_chat($id);
    wp_send_json_success($type==='partner'?'Предложение принято':($type==='job'?'Анкета принята':'Заявка принята'));
}
add_action('wp_ajax_nopriv_sb_lead','sb_lead');
add_action('wp_ajax_sb_lead','sb_lead');
