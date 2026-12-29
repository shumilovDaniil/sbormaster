<?php
$home=sb_home_values();
$copy=explode("\n\n",str_replace("\r",'',wp_strip_all_tags(get_the_content())),2);
if(has_block('sbm/banner')){
    the_content();
}else{
    get_template_part('parts/hero',null,['title'=>$copy[0],'intro'=>$copy[1]??'']);
}
?>
<?php get_template_part("benefits");?>
<div class="pale">
<section class="wrap split difference">
<div class="portrait"><?php sb_home_image('about','Мастер за работой');?>
<?php if($home['badge']):?><span><?=esc_html($home['badge'])?></span><?php endif;?></div>
<div><h2><?=esc_html($home['about_title'])?></h2><?=wpautop(esc_html($home['about_text']))?></div>
</section></div>
<?php if(!has_block('sbm/banner') || !has_block('sbm/calculator'))get_template_part('calculator');?>
<section class="wrap showcase">
<h2><?=esc_html($home['works'])?></h2>
<div class="examples">
<?php foreach([1533,1536,1539] as $i):?>
<a href="<?=sb_url('portfolio')?>"><?php sb_home_image('work'.$i);?><span><?=esc_html($home['caption'.$i])?></span></a>
<?php endforeach;?>
</div>
<div class="split story">
<div><h2><?=esc_html($home['story_title'])?></h2><?=wpautop(esc_html($home['story_text']))?>
<a class="more" href="<?=sb_url('about')?>">Подробнее</a></div>
<div class="film"><?php sb_home_image('team','Мастера устанавливают мебель');?>
<?php if(!empty($home['video'])):?><a href="<?=esc_url($home['video'])?>" aria-label="Смотреть видео о работе мастеров">▶</a><?php endif;?></div>
</div>
<h2><?=esc_html($home['kinds'])?></h2>
<p class="subtitle"><?=esc_html($home['subtitle'])?></p>
<div class="directions">
<?php foreach([5=>'Квартира',7=>'Организации',6=>'Офис',4=>'Учреждения'] as $i=>$group):
$term=get_term_by('name',$group,'sb_group');
$link=$term?add_query_arg('group',$term->term_id,sb_url('services')):sb_url('services');?>
<a href="<?=esc_url($link)?>"><?php sb_home_image('kind'.$i);?>
<span><strong><?=esc_html($home['label'.$i])?></strong><?=esc_html($home['desc'.$i])?></span></a>
<?php endforeach;?></div></section>
