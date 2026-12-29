<?php $lines=explode("\n\n",str_replace("\r",'',get_the_content()),3);?>
<section class="inside questions"><div class="wrap">
<a href="<?=sb_url('about')?>">О компании</a> / Частые вопросы
<?php if(has_blocks()):?><h1><?php the_title();?></h1><?php the_content();else:?>
<h1><?=esc_html($lines[0])?></h1>
<div class="questions-list">
<?php if(isset($lines[2])):?>
<details open><summary><?=esc_html($lines[1])?></summary><?=wpautop(esc_html($lines[2]))?></details>
<?php endif;
foreach(json_decode(file_get_contents(__DIR__.'/questions.json'),true) as $question):?>
<details><summary><?=esc_html($question)?></summary>
<button data-open data-question="<?=esc_attr($question)?>">Уточнить у менеджера</button>
</details>
<?php endforeach;?></div>
<?php endif;?></div></section>
<?php get_template_part('inquiry');?>
