<?php
$projects=get_posts(['post_type'=>'project','numberposts'=>-1,'orderby'=>['menu_order'=>'ASC','title'=>'ASC']]);
$intro=explode("\n\n",str_replace("\r",'',get_the_content()),2);
?>
<section class="inside portfolio"><div class="wrap">
<h1><?php the_title();?></h1>
<div class="intro"><?php if(has_blocks())the_content();else echo wpautop(esc_html($intro[1]??$intro[0]));?></div>
<?php foreach($projects as $project):
get_template_part('project-row',null,['item'=>$project,'images'=>sb_project_photos($project)]);
endforeach;
if(!$projects) echo '<p>Проекты скоро появятся.</p>';?>
</div></section>
<?php get_template_part('inquiry');?>
