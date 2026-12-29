<?php $p=$args['lines'];?>
<section class="inside price-top">
    <div class="wrap">
        <h1><?=esc_html($p[0])?></h1>
        <p class="intro"><?=esc_html($p[1])?></p>
        <div class="quick-links">
            <a href="#home-prices">Мебель для дома</a>
            <a href="#office-prices">Офисная мебель</a>
            <a href="#extra">Дополнительные работы</a>
            <a href="<?=sb_url('calculator')?>">Калькулятор</a>
        </div>
    </div>
</section>
<section class="wrap price-layout">
    <div>
        <h2 id="home-prices"><?=esc_html($p[2])?></h2>
        <?php get_template_part('parts/rates',null,['group'=>'home','title'=>'Сборка мебели для дома']);?>
        <h2 id="office-prices"><?=esc_html($p[3])?></h2>
        <p><?=esc_html($p[4])?></p>
        <?php get_template_part('parts/rates',null,['group'=>'office','title'=>'Сборка офисной мебели']);?>
        <div class="price-promo">
            <h2>У вас крупный проект?</h2>
            <p>Оставьте заявку, чтобы обсудить объём работ и получить расчёт.</p>
            <button data-open data-question="Оценка крупного проекта">Заказать оценку</button>
        </div>
        <h2 id="extra">Дополнительные работы</h2>
        <p>Для расчёта укажите состав работ и модель техники.</p>
        <?php foreach([5,8,9] as $i):?>
            <button class="extra-rate" data-open data-question="<?=esc_attr($p[$i])?>"><?=esc_html($p[$i])?> <span>Уточнить цену →</span></button>
        <?php endforeach;?>
        <a class="warranty-link" href="<?=sb_url('warranty')?>"><?=esc_html($p[6])?> →</a>
    </div>
    <aside><?php get_template_part('form');?><p><?=esc_html($p[10])?></p></aside>
</section>
<?php get_template_part('calculator');?>
<section class="wrap pricing-notes"><h2><?=esc_html($p[11])?></h2>
    <div><p><?=esc_html($p[12])?></p><p><?=esc_html($p[13])?></p></div>
</section>
