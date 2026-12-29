<?php
$item=$args['item'];
$logo=str_replace('project-','client-',$item->post_name);
?>
<a class="project-row" href="<?=esc_url(get_permalink($item))?>">
<div>
<?php if(has_post_thumbnail($item)):echo get_the_post_thumbnail($item,'medium');
elseif(is_file(get_theme_file_path("img/site/$logo.webp"))):?>
<img loading="lazy" src="<?=sb_photo($logo)?>" alt="">
<?php endif;?>
<h2><?=esc_html(get_the_title($item))?></h2>
<small>Открыть проект →</small>
</div>
<div class="project-photos">
<?php foreach(array_slice($args['images'],0,3) as $image):?>
<img loading="lazy" src="<?=$image?>" alt="">
<?php endforeach;?>
</div>
</a>
