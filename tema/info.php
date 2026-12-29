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
        <section class="rate-group" id="home-prices">
        <h2><?=esc_html($p[2])?></h2>
        <?php get_template_part('parts/rates',null,['group'=>'home','title'=>'Сборка мебели для дома']);?>
        </section>
        <section class="rate-group" id="office-prices">
        <h2><?=esc_html($p[3])?></h2>
        <p><?=esc_html($p[4])?></p>
        <?php get_template_part('parts/rates',null,['group'=>'office','title'=>'Сборка офисной мебели']);?>
        </section>
        <div class="price-promo">
            <h2>У вас крупный проект?</h2>
            <p>Вызовите нашего бесплатного оценщика, который поможет рассчитать стоимость для вашего проекта.</p>
            <button data-open data-question="Оценка крупного проекта">Заказать оценку</button>
        </div>
        <?php foreach([5,8,9] as $i):?>
            <section class="rate-group" id="extra-<?=$i?>">
                <h2><?=esc_html($p[$i])?></h2>
                <?php get_template_part('parts/quote-rates',null,['kitchen'=>$i===5,'title'=>$p[$i]]);?>
            </section>
            <?php if($i===5):?>
                <a class="warranty-link" href="<?=sb_url('warranty')?>"><strong><?=esc_html($p[6])?></strong>
                    <small>Вызовите нашего бесплатного оценщика, который поможет рассчитать стоимость для вашего проекта.</small>
                    <span><?=esc_html($p[7])?></span></a>
            <?php endif;?>
        <?php endforeach;?>
    </div>
    <aside><?php get_template_part('form',null,['compact'=>true]);?><p><?=esc_html($p[10])?></p></aside>
</section>
<?php get_template_part('inquiry');?>
<section class="wrap pricing-notes"><h2><?=esc_html($p[11])?></h2>
    <div>
        <?php foreach([$p[12],$p[13]] as $text):?>
            <p><?=esc_html(preg_replace('/ +(?=Самым важным фактором|Например, для сборки|Сложность каждой детали|Наконец, еще одним|В целом, при расчете)/u',"\n\n",$text))?></p>
        <?php endforeach;?>
    </div>
</section>
