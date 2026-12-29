<?php
$description=trim(get_the_content());
$as_title=get_post_field('post_name')==='project-2' && $description==='Сборка лабораторной мебели для Литех';
get_template_part('parts/banner',null,['title'=>$as_title?$description:get_the_title(),'crumb'=>get_the_title(),'parent'=>'portfolio','parentLabel'=>'Портфолио','overlap'=>true]);?>
<section class="wrap detail project-detail">
<div class="detail-body">
<article><?php sb_cover(get_post(),true); if(!$as_title)the_content();?></article>
<button type="button" class="more-photos" hidden>Показать ещё</button>
<?php get_template_part('form',null,['compact'=>true]); ?>
</div>
<h2>Другие проекты</h2>
<?php sb_cards('project',3);?>
</section>
<?php get_template_part('inquiry');?>
