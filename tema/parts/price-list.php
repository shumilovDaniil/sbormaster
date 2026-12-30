<section class="wrap price-layout">
    <div>
        <section class="rate-group" id="home-prices">
        <h2><?=esc_html($args['home'])?></h2>
        <?php get_template_part('parts/rates',null,['group'=>'home','title'=>'Сборка мебели для дома']);?>
        </section>
        <section class="rate-group" id="office-prices">
        <h2><?=esc_html($args['office'])?></h2>
        <p><?=esc_html($args['preparation'])?></p>
        <?php get_template_part('parts/rates',null,['group'=>'office','title'=>'Сборка офисной мебели']);?>
        </section>
        <div class="price-promo">
            <h2><?=esc_html($args['promo']??'У вас крупный проект?')?></h2>
            <p><?=esc_html($args['description']??'Вызовите нашего бесплатного оценщика, который поможет рассчитать стоимость для вашего проекта.')?></p>
            <button data-open data-question="Оценка крупного проекта"><?=esc_html($args['button']??'Заказать оценку')?></button>
        </div>
        <?php foreach([5=>'kitchen',8=>'install',9=>'connect'] as $i=>$key):?>
            <section class="rate-group" id="extra-<?=$i?>">
                <h2><?=esc_html($args[$key])?></h2>
                <?php get_template_part('parts/quote-rates',null,['kitchen'=>$i===5,'title'=>$args[$key]]);?>
            </section>
            <?php if($i===5):?>
                <a class="warranty-link" href="<?=sb_url('warranty')?>"><strong><?=esc_html($args['warranty'])?></strong>
                    <small><?=esc_html($args['description']??'Вызовите нашего бесплатного оценщика, который поможет рассчитать стоимость для вашего проекта.')?></small>
                    <span><?=esc_html($args['more'])?></span></a>
            <?php endif;?>
        <?php endforeach;?>
    </div>
    <aside><?php get_template_part('form',null,['compact'=>true]);?><p><?=esc_html(($args['minimum']??sprintf('Минимальная стоимость сборки — %d руб',sb_pricing()['minimum'])))?></p></aside>
</section>
