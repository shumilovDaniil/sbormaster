<?php get_template_part('parts/banner',null,['title'=>get_the_title(),'compact'=>true,'parent'=>'home','parentLabel'=>'Главная']);?>
<section class="wrap article">
    <?php the_post_thumbnail('large');the_content();?>
    <?php if(!is_page('policy')):?><button data-open>Оставить заявку</button><?php endif;?>
</section>
