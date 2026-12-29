<?php $service=is_singular('service'); $parent=$service?'services':'portfolio'; ?>
<section class="wrap detail <?=$service?"":"project-detail"?>">
<nav aria-label="Хлебные крошки"><a href="<?=esc_url(home_url('/'))?>">Главная</a> / <a href="<?=sb_url($parent)?>"><?=$service?'Услуги':'Портфолио'?></a></nav>
<div class="detail-body">
<article><h1><?php the_title();?></h1><?php sb_cover(get_post(),true); the_content();?>
<?php if($service):?><a href="<?=sb_url('prices')?>">Цены на сборку →</a><?php endif;?></article>
<?php get_template_part('form'); ?>
</div>
<h2><?=$service?'Другие услуги':'Другие проекты'?></h2>
<?php sb_cards(get_post_type(),3);?>
</section>
