<?php
$c=sb_contacts();
$p=$args['lines'];
get_template_part('parts/feature',null,['kind'=>'contacts','crumb'=>get_the_title(),'title'=>$p[0]]);
?>
<section class="wrap company-copy location">
    <p><?=esc_html($p[1])?></p>
    <h2>Адрес</h2>
    <a class="address-link" target="_blank" rel="noopener noreferrer" href="<?=esc_url('https://yandex.ru/maps/?text='.rawurlencode($c['address']))?>">
        <?=esc_html($c['address'])?> ↗
        <?php if($c['address']==='Москва, Профсоюзная ул, 56'):?>
            <img src="<?=sb_photo('map')?>" alt="Показать адрес на карте" loading="lazy">
        <?php endif;?>
    </a>
    <div class="panels">
        <div><h3><?=esc_html($p[4])?></h3>
            <a href="tel:<?=esc_attr(preg_replace('/[^+0-9]/','',$c['phone']))?>"><?=esc_html($c['phone'])?></a>
            <p><?=esc_html($c['hours'])?></p>
        </div>
        <div><h3><?=esc_html($p[8])?></h3>
            <a href="mailto:<?=esc_attr($c['email'])?>"><?=esc_html($c['email'])?></a>
        </div>
        <div><h3>Связаться с нами</h3>
            <?php foreach(['telegram'=>'Telegram','whatsapp'=>'WhatsApp'] as $name=>$title)if($c[$name]):?>
                <a class="messenger" href="<?=esc_url($c[$name])?>"><img width="28" height="28" src="<?=sb_img($name)?>" alt=""> <?=esc_html($title)?></a>
            <?php endif;?>
            <button type="button" data-open>Заказать звонок</button>
        </div>
    </div>
</section>
<?php get_template_part('inquiry');?>
