<?php
$projects=get_posts(['post_type'=>'project','numberposts'=>-1,'orderby'=>['menu_order'=>'ASC','title'=>'ASC']]);
$intro=explode("\n\n",str_replace("\r",'',get_the_content()),2);

if(has_block('sbm/banner'))the_content();
else get_template_part('parts/banner',null,['title'=>get_the_title(),'photo'=>'inside','overlap'=>true,
    'intro'=>has_blocks()?'':($intro[1]??$intro[0])]);?>
<section class="wrap portfolio">
<?php if(has_blocks() && !has_block('sbm/banner'))the_content();?>
<?php foreach($projects as $project):
get_template_part('project-row',null,['item'=>$project,'images'=>sb_project_photos($project)]);
endforeach;
if(!$projects) echo '<p>Проекты скоро появятся.</p>';?>
</section>
<?php get_template_part('inquiry');?>
