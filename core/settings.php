<?php
defined('ABSPATH') || exit;

function sb_rate_fields(){
    $fields=['minimum'=>'Минимальный заказ, ₽','travel'=>'Выезд, ₽/км'];
    foreach(sb_default_pricing()['items'] as $key=>[$group,$title]){
        $fields[$key]=$title;
    }
    return $fields;
}

function sb_pricing(){
    $rates=sb_default_pricing();
    $settings=get_option('sb_rates',[]);
    foreach(['minimum','travel'] as $key)$rates[$key]=$settings[$key]??$rates[$key];
    foreach($rates['items'] as $key=>$item){
        if(array_key_exists($key,$settings))$rates['items'][$key][2]=$settings[$key];
    }
    return $rates;
}

function sb_clean_rates($data){
    $old=get_option('sb_rates',[]);
    $values=[];
    foreach(sb_rate_fields() as $key=>$label){
        $value=$data[$key]??'';
        if($value==='' && !in_array($key,['minimum','travel'],true)){
            $values[$key]=null;
        }elseif(is_scalar($value) && preg_match('/^[0-9]{1,7}$/D',(string)$value) && ((int)$value>0 || $key==='travel')){
            $values[$key]=(int)$value;
        }else{
            add_settings_error('sb_rates','invalid','Проверьте сумму — '.$label.'. Изменения не сохранены.');
            return $old;
        }
    }
    $values['email']=sanitize_email($data['email']??'');
    if(!empty($data['email']) && !is_email($data['email'])){
        add_settings_error('sb_rates','invalid_email','Проверьте почту. Изменения не сохранены.');
        return $old;
    }
    return $values;
}
add_action('admin_init',function(){
    register_setting('sb_rates_group','sb_rates',['sanitize_callback'=>'sb_clean_rates']);
});
add_action('admin_menu',function(){
    add_options_page('СборМастер','СборМастер','manage_options','sb-rates',function(){
        $rates=sb_pricing();
        echo '<div class="wrap"><h1>Тарифы и уведомления</h1><form action="options.php" method="post">';
        settings_fields('sb_rates_group');
        echo '<p>Оставьте стоимость позиции пустой для расчёта по договорённости.</p><table class="form-table">';
        foreach(sb_rate_fields() as $key=>$label){
            $value=$rates[$key]??$rates['items'][$key][2]??'';
            printf('<tr><th><label for="rate-%1$s">%2$s</label></th><td><input id="rate-%1$s" type="number" min="%3$d" max="9999999" name="sb_rates[%1$s]" value="%4$s" %5$s></td></tr>',
                esc_attr($key),esc_html($label),$key==='travel'?0:1,esc_attr($value),isset($rates[$key])?'required':'');
        }
        echo '</table><h2>Уведомления</h2><label>Почта для заявок <input type="email" name="sb_rates[email]" placeholder="Почта администратора" value="'.esc_attr(get_option('sb_rates',[])['email']??'').'"></label>';
        echo '<p>Telegram — '.(sb_telegram_ready()?'заданы реквизиты':'задайте SB_BOT_TOKEN и SB_CHAT_ID в wp-config.php').'</p>';
        submit_button();
        echo '</form></div>';
    });
});

function sb_telegram_ready(){
    return defined('SB_BOT_TOKEN') && defined('SB_CHAT_ID') && SB_BOT_TOKEN && SB_CHAT_ID;
}
function sb_notify_chat($id){
    if(!sb_telegram_ready())return;
    $ok=false;
    try{
        $response=wp_remote_post('https://api.telegram.org/bot'.SB_BOT_TOKEN.'/sendMessage',[
            'timeout'=>4,'redirection'=>0,
            'body'=>['chat_id'=>SB_CHAT_ID,'disable_web_page_preview'=>'true',
                'text'=>"СборМастер · новая заявка #$id\n".admin_url('post.php?post='.$id.'&action=edit')]
        ]);
        $ok=wp_remote_retrieve_response_code($response)===200 && !empty(json_decode(wp_remote_retrieve_body($response),true)['ok']);
    }catch(Throwable $error){}
    update_post_meta($id,'_sb_telegram',$ok?'sent':'failed');
}
