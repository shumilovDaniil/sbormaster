<?php
$intro=preg_split('/\R\s*\R/u',trim(get_the_content()),2);
$terms=get_terms(['taxonomy'=>'sb_group','orderby'=>'term_id']);
if(is_wp_error($terms))$terms=[];
$labels=['Квартира'=>'Сборка мебели в квартире','Организации'=>'Сборка мебели в организациях',
    'Офис'=>'Сборка мебели в офисах','Учреждения'=>'Сборка мебели в учреждениях'];
$headings=[];
foreach($terms as $term)$headings[$term->term_id]=$labels[$term->name]??$term->name;
?>
<section class="inside catalog-top">
    <div class="wrap">
        <?php if(has_blocks()):?>
            <h1><?php the_title();?></h1><?php the_content();?>
        <?php else:?>
            <h1><?=esc_html($intro[0]?:get_the_title())?></h1>
            <div class="intro"><?=wp_kses_post(wpautop($intro[1]??''))?></div>
        <?php endif;?>
        <div class="filters" role="group" aria-label="Разделы услуг">
            <button aria-pressed="true" data-group="all">Все услуги</button>
            <?php foreach($terms as $term):?>
                <button aria-pressed="false" data-group="<?=intval($term->term_id)?>"><?=esc_html($term->name)?></button>
            <?php endforeach;?>
        </div>
        <p role="status" id="matches"></p>
    </div>
</section>
<div class="wrap catalog">
    <?php sb_cards('service',-1,$headings);?>
</div>
