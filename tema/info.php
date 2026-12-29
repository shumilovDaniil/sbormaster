<?php
$p=$args['lines'];
get_template_part('parts/banner',null,[
    'title'=>$p[0],'intro'=>$p[1],'photo'=>'rates',
    'links'=>['Мебель'=>'#home-prices','Офисная мебель'=>'#office-prices','Кухня'=>'#extra-5',
        'Установка техники'=>'#extra-8','Подключение техники'=>'#extra-9']
]);
?>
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
            <button class="extra-rate" id="extra-<?=$i?>" data-open data-question="<?=esc_attr($p[$i])?>"><?=esc_html($p[$i])?> <span>Уточнить цену →</span></button>
        <?php endforeach;?>
        <a class="warranty-link" href="<?=sb_url('warranty')?>"><?=esc_html($p[6])?> →</a>
    </div>
    <aside><?php get_template_part('form');?><p><?=esc_html($p[10])?></p></aside>
</section>
<?php get_template_part('calculator');?>
<section class="wrap pricing-notes"><h2><?=esc_html($p[11])?></h2>
    <div><p><?=esc_html($p[12])?></p><p><?=esc_html($p[13])?></p></div>
</section>
