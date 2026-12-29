<?php $home=$args['home']??sb_home_values();?>
<div class="hero">
<?php if(!empty($args['src'])):?>
    <div class="sb-banner__back" aria-hidden="true"><img src="<?=esc_url($args['src'])?>" alt=""></div>
<?php endif;?><div class="wrap stage">
<?php sb_home_image('master','','man',$home);?>
<div class="pitch"><h1><?=esc_html($args['title'])?></h1><p><?=preg_replace('/(гарантией на все виды работ)$/u','<b>$1</b>',esc_html($args['intro']))?></p>
<div class="tiles"><?php foreach([1=>7,2=>9,3=>22] as $i=>$id):
$target=get_page_by_path("service-$id",OBJECT,'service');
$url=$target && is_post_publicly_viewable($target)?get_permalink($target):sb_url('services');?>
<a href="<?=esc_url($url)?>"><span class="tile-art" aria-hidden="true">
<?php foreach([1=>['kitchen'],2=>['sofa','wardrobe'],3=>['desk','chair']][$i] as $piece):?>
<img class="piece-<?=$piece?>" src="<?=sb_photo('tile-'.$piece)?>" alt="">
<?php endforeach;?></span><strong><?=esc_html($home['tile'.$i])?></strong><?=esc_html($home['intro'.$i])?></a>
<?php endforeach;?></div></div>
<button class="mobile-request" data-open>Вызвать сборщика</button>
<?php get_template_part('form',null,['subject'=>'Сборка мебели']);?></div></div>
