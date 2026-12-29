<?php
$home=$args['home'];
$variant=$args['variant'];
if($variant==='hero'){
    get_template_part('parts/hero',null,['home'=>$home,'title'=>$home['heading'],'intro'=>$home['intro']]);
}elseif($variant==='benefits'){
    get_template_part('benefits',null,['home'=>$home]);
}elseif($variant==='difference'){?>
<div class="pale">
<section class="wrap split difference">
<div class="portrait"><?php sb_home_image('about','Мастер за работой','',$home);?>
<span class="experience">14+ лет опыта</span>
<?php if($home['badge']):?><span><?=esc_html($home['badge'])?></span><?php endif;?></div>
<div><h2><?=esc_html($home['about_title'])?></h2><?=wpautop(esc_html($home['about_text']))?></div>
</section></div>
<?php
}elseif($variant==='works'){?>
<div class="wrap showcase showcase--works">
<h2><?=esc_html($home['works'])?></h2>
<div class="work-slider"><div class="examples">
<?php foreach([1533,1536,1539] as $i):?>
<a href="<?=sb_url('portfolio')?>"><span class="work-photo"><?php sb_home_image('work'.$i,'','',$home);?></span><span><?=esc_html($home['caption'.$i])?></span></a>
<?php endforeach;?>
</div>
<button type="button" aria-label="Предыдущая работа" data-shift="-1">‹</button>
<button type="button" aria-label="Следующая работа" data-shift="1">›</button>
</div>
</div>
<?php
}elseif($variant==='team'){?>
<div class="wrap showcase showcase--team">
<div class="split story">
<div><h2><?=esc_html($home['story_title'])?></h2><?=wpautop(esc_html($home['story_text']))?>
<a class="more" href="<?=sb_url('portfolio')?>">Портфолио</a></div>
<div class="film"><?php sb_home_image('team','Мастера устанавливают мебель','',$home);?>
<span class="film-title">Реализация проектов <b>под ключ</b></span>
<?php if(!empty($home['video'])):?><a href="<?=esc_url($home['video'])?>" aria-label="Смотреть видео о работе мастеров">▶</a><?php else:?><span class="film-empty">Видео</span><?php endif;?></div>
</div>
</div>
<?php
}elseif($variant==='directions'){?>
<div class="wrap showcase showcase--directions">
<h2><?=esc_html($home['kinds'])?></h2>
<p class="subtitle"><?=esc_html($home['subtitle'])?></p>
<div class="directions">
<?php foreach([5=>'Квартира',7=>'Организации',6=>'Офис',4=>'Учреждения'] as $i=>$group):
$term=get_term_by('name',$group,'sb_group');
$link=$term?add_query_arg('group',$term->term_id,sb_url('services')):sb_url('services');?>
<a href="<?=esc_url($link)?>"><?php sb_home_image('kind'.$i,'','',$home);?>
<span><strong><?=esc_html($home['label'.$i])?></strong><?=esc_html($home['desc'.$i])?></span></a>
<?php endforeach;?></div>
</div>
<?php
}
