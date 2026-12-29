<?php get_header(); ?>
<main>
<?php if(is_404()):?><section class="wrap"><h1>404</h1><a href="<?=sb_url('services')?>">Перейти к услугам →</a></section>
<?php elseif(have_posts()): the_post(); if(is_front_page()):
get_template_part('landing');
elseif(is_page(['prices','contacts','jobs'])):get_template_part('info');elseif(is_page('services')):get_template_part('services'); elseif(is_singular(['service','project'])):get_template_part('detail'); elseif(is_page('calculator')):get_template_part('calculator');else:?>
<section class="wrap article"><a href="<?=esc_url(home_url('/'))?>">Главная /</a><h1><?php the_title();?></h1><?php the_post_thumbnail('large');the_content();
if(is_page('portfolio'))sb_cards('project');
if(!is_page('policy')):?><button data-open>Оставить заявку</button><?php endif;?></section>
<?php endif;endif;?></main>
<?php get_footer(); ?>
<dialog><button class="close" aria-label="Закрыть">×</button><?php get_template_part('form');?></dialog>
<?php wp_footer();?></body></html>
