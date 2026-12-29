<section class="wrap detail project-detail">
<nav aria-label="Хлебные крошки"><a href="<?=esc_url(home_url('/'))?>">Главная</a> / <a href="<?=sb_url('portfolio')?>">Портфолио</a></nav>
<div class="detail-body">
<article><h1><?php the_title();?></h1><?php sb_cover(get_post(),true); the_content();?></article>
<?php get_template_part('form'); ?>
</div>
<h2>Другие проекты</h2>
<?php sb_cards('project',3);?>
</section>
