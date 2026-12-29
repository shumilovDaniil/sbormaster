<?php
function sb_contacts(){
    $defaults=[
        'phone'=>'+7 495 928-78-98','email'=>'info@sbormaster.ru',
        'hours'=>'Работаем ежедневно с 9:00 до 20:00',
        'region'=>'по Москве, МО и Санкт-Петербургу',
        'address'=>'Москва, Профсоюзная ул, 56',
        'telegram'=>'','whatsapp'=>''
    ];
    return array_replace($defaults,(array)get_option('sb_contacts',[]));
}
add_action('admin_init',function(){
    register_setting('general','sb_contacts',[
        'sanitize_callback'=>function($values){
            $out=[];
            foreach(sb_contacts() as $key=>$old){
                $value=trim((string)($values[$key]??$old));
                if(in_array($key,['telegram','whatsapp'],true)) $out[$key]=esc_url_raw($value,['https']);
                elseif($key==='email') $out[$key]=is_email($value)?$value:$old;
                elseif($key==='phone') $out[$key]=preg_match('/^[+0-9 ()-]{6,30}$/',$value)?$value:$old;
                else $out[$key]=sanitize_text_field($value);
            }
            return $out;
        }
    ]);
    add_settings_section('sb_details','СборМастер — контакты','__return_false','general');
    foreach(['phone'=>'Телефон','email'=>'Почта','hours'=>'График','region'=>'Регион','address'=>'Адрес','telegram'=>'Telegram (https)','whatsapp'=>'WhatsApp (https)'] as $key=>$label){
        add_settings_field('sb_'.$key,$label,function()use($key){
            printf('<input class="regular-text" id="sb_%1$s" name="sb_contacts[%1$s]" value="%2$s">',$key,esc_attr(sb_contacts()[$key]));
        },'general','sb_details',['label_for'=>'sb_'.$key]);
    }
});
function sb_contact_links(){
    $c=sb_contacts(); ?>
    <a class="phone" href="tel:<?=esc_attr(preg_replace('/[^+0-9]/','',$c['phone']))?>"><?=esc_html($c['phone'])?></a>
    <a class="email" href="mailto:<?=esc_attr($c['email'])?>"><?=esc_html($c['email'])?></a>
    <?php sb_social();
}
function sb_social($large=false){
    $c=sb_contacts();
    $size=$large?40:24;
    foreach($large?['whatsapp'=>'WhatsApp','telegram'=>'Telegram']:['telegram'=>'Telegram','whatsapp'=>'WhatsApp'] as $key=>$label):?>
    <a class="social-link" href="<?=esc_url($c[$key]?:'#demo-'.$key)?>" <?php if(!$c[$key]):?>data-demo="<?=$label?>" title="<?=$label?> · демоверсия"<?php endif;?>><img width="<?=$size?>" height="<?=$size?>" src="<?=sb_img($key)?>" alt="<?=$label?>"></a>
    <?php endforeach;
}
