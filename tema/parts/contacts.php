<?php
$c=sb_contacts();
get_template_part('parts/feature',null,['kind'=>'contacts','crumb'=>get_the_title(),'title'=>$args['heading']]);
?>
<section class="wrap company-copy location">
    <p><?=esc_html($args['intro'])?></p>
    <h2><?=esc_html($args['address']??'Адрес')?></h2>
    <a class="address-link" target="_blank" rel="noopener noreferrer" href="<?=esc_url('https://yandex.ru/maps/?text='.rawurlencode($c['address']))?>">
        <?=esc_html($c['address'])?> ↗
        <?php if($c['address']==='Москва, Профсоюзная ул, 56'):?>
            <img src="<?=sb_photo('map')?>" alt="Показать адрес на карте" loading="lazy">
        <?php endif;?>
    </a>
    <div class="panels">
        <div><h3><?=esc_html($args['phone'])?></h3>
            <a href="tel:<?=esc_attr(preg_replace('/[^+0-9]/','',$c['phone']))?>"><?=esc_html($c['phone'])?></a>
            <p><?=esc_html($c['hours'])?></p>
        </div>
        <div><h3><?=esc_html($args['email'])?></h3>
            <a href="mailto:<?=esc_attr($c['email'])?>"><?=esc_html($c['email'])?></a>
        </div>
        <div><h3><?=esc_html($args['social']??'Связаться с нами')?></h3>
            <?php sb_social(true);?>
            <button type="button" data-open><?=esc_html($args['button']??'Заказать звонок')?></button>
        </div>
    </div>
</section>
