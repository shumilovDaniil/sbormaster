<?php
$kind=$args['kind'];
$c=sb_contacts();
?>
<section class="inside feature feature--<?=esc_attr($kind)?>">
    <div class="wrap">
        <?php if($kind!=='partners'):?>
            <a href="<?=sb_url('about')?>">О компании</a> / <?=esc_html($args['crumb'])?>
        <?php endif;?>
        <h1><?=esc_html($args['title'])?></h1>
        <?php if(!empty($args['intro'])):?><p class="intro"><?=esc_html($args['intro'])?></p><?php endif;?>
        <div class="feature__row">
            <div class="feature__image">
                <img src="<?=sb_photo($kind)?>" alt="">
                <?php if($kind==='warranty'):?><img class="seal" src="<?=sb_photo('seal')?>" alt=""><?php endif;?>
            </div>
            <?php if($kind==='offers'):?>
                <aside>
                    <h2><?=esc_html($args['side'])?></h2>
                    <a href="<?=esc_url('https://yandex.ru/maps/?text='.rawurlencode('СборМастер '.$c['address']))?>" target="_blank" rel="noopener noreferrer">Найти компанию на Яндекс Картах ↗</a>
                </aside>
            <?php else:get_template_part('form');endif;?>
        </div>
    </div>
</section>
