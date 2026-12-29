<section class="wrap article">
    <a href="<?=esc_url(home_url('/'))?>">Главная</a> /
    <h1><?php the_title();?></h1>
    <?php the_post_thumbnail('large');the_content();?>
    <?php if(!is_page('policy')):?><button data-open>Оставить заявку</button><?php endif;?>
</section>
