<?php
if(is_page('services') && !isset($args['terms']))$args['terms']=sb_service_terms();
if(is_page('prices') && (!has_blocks() || has_block('sbm/price-list'))){
    $args['links']=['Мебель'=>'#home-prices','Офисная мебель'=>'#office-prices','Кухня'=>'#extra-5',
        'Установка техники'=>'#extra-8','Подключение техники'=>'#extra-9'];
}
$photo=$args['photo']??'';
$src=$args['src']??($photo?sb_photo($photo):'');
$parent=$args['parent']??'';
$classes='sb-banner'.(!empty($args['compact'])?' sb-banner--compact':'').(!empty($args['overlap'])?' sb-banner--overlap':'').($parent?' sb-banner--nested':'');
?>
<div class="<?=esc_attr($classes)?>">
    <div class="sb-banner__back" aria-hidden="true">
        <?php if($src):?><img class="<?=esc_attr('sb-banner__'.$photo)?>" src="<?=esc_url($src)?>" alt="" fetchpriority="high"><?php endif;?>
    </div>
    <div class="wrap">
        <?php if($parent):?>
            <nav aria-label="Хлебные крошки">
                <a href="<?=sb_url($parent)?>"><?=esc_html($args['parentLabel']??'О компании')?></a>
                / <span><?=esc_html($args['crumb']??$args['title'])?></span>
            </nav>
        <?php endif;?>
        <h1><?=esc_html($args['title'])?></h1>
        <?php if(!empty($args['intro'])):?><p><?=esc_html($args['intro'])?></p><?php endif;?>
        <?php if(!empty($args['links'])):?>
            <div class="sb-banner__tabs">
                <?php foreach($args['links'] as $label=>$href):?>
                    <a href="<?=esc_url($href)?>"><?=esc_html($label)?></a>
                <?php endforeach;?>
            </div>
        <?php elseif(isset($args['terms'])):?>
            <div class="sb-banner__tabs filters" role="group" aria-label="Разделы услуг">
                <?php foreach($args['terms'] as $term):?>
                    <button aria-pressed="false" data-group="<?=intval($term->term_id)?>"><?=esc_html(['Квартира'=>'Квартиры','Офис'=>'Офисы'][$term->name]??$term->name)?></button>
                <?php endforeach;?>
                <button aria-pressed="true" data-group="all">Все услуги</button>
            </div>
            <span role="status" id="matches"></span>
        <?php endif;?>
    </div>
</div>
