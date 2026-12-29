<section class="wrap catalog">
<a href="<?=esc_url(home_url('/'))?>">Главная</a> / Услуги
<?php $intro=explode("\n\n",str_replace("\r","",get_the_content()),2); ?><h1><?=esc_html($intro[0])?></h1><?=wp_kses_post(wpautop($intro[1]??""))?>
<div class="filters" role="group" aria-label="Разделы услуг">
<button aria-pressed="true" data-group="all">Все услуги</button>
<?php foreach(get_terms(['taxonomy'=>'sb_group','orderby'=>'term_id']) as $term): ?>
<button aria-pressed="false" data-group="<?=intval($term->term_id)?>"><?=esc_html($term->name)?></button>
<?php endforeach;?>
</div>
<p role="status" id="matches"></p>
<?php sb_cards('service'); ?>
</section>
