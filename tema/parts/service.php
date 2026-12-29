<?php
$item=get_post();
$office=$item->post_name==='service-22';
$title=$office && get_the_title()==='Офисная мебель'?'Сборка офисной мебели':get_the_title();
$rates=['service-7'=>'kitchen','service-9'=>'closet','service-3'=>'sofa','service-5'=>'room','service-11'=>'wall','service-19'=>'rack'];
$rate=$rates[$item->post_name]??null;
?>
<section class="wrap detail service-page">
    <nav aria-label="Хлебные крошки"><a href="<?=sb_url('services')?>">Услуги</a> / <span><?=esc_html($title)?></span></nav>
    <h1><?=esc_html($title)?></h1>
    <div class="feature__row">
        <div class="service-photo">
            <?php if($office && !has_post_thumbnail()):?>
                <img src="<?=sb_photo('questions')?>" alt="Офисная мебель">
            <?php else:sb_cover($item,true);endif;?>
        </div>
        <?php get_template_part('form',null,['subject'=>$title]);?>
    </div>
    <article>
        <?php the_content();?>
        <?php if($office):?>
            <h2>Наши услуги</h2>
            <ul class="pills">
                <li>Сборка мебели для руководителя</li>
                <li>Сборка оперативной мебели (шкафы, столы, тумбы)</li>
                <li>Разгрузка, разнос и расстановка мебели</li>
                <li>Сборка стеллажей для документов</li>
                <li>Сборка мягкой офисной мебели и кресел</li>
                <li>Установка ресепшн</li>
                <li>Установка декоративных панелей</li>
            </ul>
            <button data-open data-question="<?=esc_attr($title)?>">Заказать сборку</button>
            <h2>Цены на сборку</h2>
            <p>Цена зависит от объёма и типа мебели, разгрузки, разноса и расстановки по помещениям, дополнительных выпилов и присадок.</p>
            <?php get_template_part('parts/rates',null,['group'=>'office','title'=>$title]);?>
            <p>Для уточнения стоимости свяжитесь с нами</p>
            <div class="service-contacts"><?php sb_contact_links();?></div>
        <?php elseif($rate):?>
            <a href="<?=esc_url(add_query_arg('item',$rate,sb_url('calculator')))?>">Рассчитать стоимость →</a>
        <?php endif;?>
    </article>
    <a class="service-prices" href="<?=sb_url('prices')?>">Все цены на сборку →</a>
    <h2>Другие услуги</h2>
    <?php sb_cards('service',3);?>
</section>
