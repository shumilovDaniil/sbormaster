<?php
$kind=$args['kind'];
$c=sb_contacts();
get_template_part('parts/banner',null,$args+['overlap'=>true,'parent'=>$kind==='partners'?'':'about']);
?>
<section class="feature feature--<?=esc_attr($kind)?>">
    <div class="wrap">
        <div class="feature__row">
            <div class="feature__image">
                <?php if($kind==='partners'):?>
                    <picture>
                        <source media="(max-width:580px)" srcset="<?=sb_photo('partners-mobile')?>">
                        <img src="<?=sb_photo('partners')?>" alt="">
                    </picture>
                <?php else:?>
                    <img src="<?=sb_photo($kind)?>" alt="">
                <?php endif;?>
                <?php if($kind==='warranty'):?><img class="seal" src="<?=sb_photo('seal')?>" alt=""><?php endif;?>
            </div>
            <?php if($kind==='offers'):?>
                <aside>
                    <h2><?=esc_html($args['side'])?></h2>
                    <a href="<?=esc_url('https://yandex.ru/maps/?text='.rawurlencode('СборМастер '.$c['address']))?>" target="_blank" rel="noopener noreferrer"><img width="40" height="40" src="<?=sb_photo('yandex')?>" alt=""> Найти на Яндекс Картах ↗</a>
                </aside>
            <?php else:get_template_part('form',null,['compact'=>true]);endif;?>
        </div>
    </div>
</section>
