<?php if(has_block("sbm/faq")){the_content();get_template_part("inquiry");return;}?>
<?php $lines=explode("\n\n",str_replace("\r",'',get_the_content()),3);
get_template_part('parts/banner',null,['title'=>has_blocks()?get_the_title():$lines[0],'parent'=>'about','crumb'=>get_the_title(),'overlap'=>true]);?>
<section class="wrap questions">
<?php if(has_blocks()):the_content();else:?>
<div class="questions-list">
<?php if(isset($lines[2])):?>
<details open><summary><?=esc_html($lines[1])?></summary><?=wpautop(esc_html($lines[2]))?></details>
<?php endif;
foreach(json_decode(file_get_contents(__DIR__.'/questions.json'),true) as $question):?>
<details><summary><?=esc_html($question)?></summary>
<button data-open data-question="<?=esc_attr($question)?>">Уточнить у менеджера</button>
</details>
<?php endforeach;?></div>
<?php endif;?></section>
<?php get_template_part('inquiry');?>
