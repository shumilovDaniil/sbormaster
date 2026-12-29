<?php get_template_part('parts/banner',null,['title'=>get_the_title(),'parent'=>'portfolio','parentLabel'=>'Портфолио','overlap'=>true]);?>
<section class="wrap detail project-detail">
<div class="detail-body">
<article><?php sb_cover(get_post(),true); the_content();?></article>
<?php get_template_part('form'); ?>
</div>
<h2>Другие проекты</h2>
<?php sb_cards('project',3);?>
</section>
