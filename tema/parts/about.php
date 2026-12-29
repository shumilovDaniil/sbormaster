<?php
$p=$args['lines'];
$links=[];
foreach(['offers','warranty','faq','jobs','contacts'] as $slug){
    $page=get_page_by_path($slug);
    if($page && is_post_publicly_viewable($page))$links[get_the_title($page)]=get_permalink($page);
}
get_template_part('parts/banner',null,['title'=>$p[0],'intro'=>$p[1],'photo'=>'company','links'=>$links]);
?>
<?php get_template_part('benefits');?>
<div class="pale">
<?php get_template_part('parts/pair',null,[
    'title'=>$p[2],'body'=>$p[3],'picture'=>'about','caption'=>'Гарантия на все виды работ','button'=>'Дать задание'
]);?>
</div>
<section class="wrap company-flow">
    <h2><?=esc_html($p[4])?></h2>
    <p class="intro"><?=esc_html($p[5])?></p>
    <h3><?=esc_html($p[6])?></h3>
    <div class="clients">
        <?php foreach([0,1,2,3,4,3] as $i=>$image):?>
            <div class="client"><img loading="lazy" src="<?=sb_photo('industry-'.$image)?>" alt=""><span><?=esc_html($p[7+$i])?></span></div>
        <?php endforeach;?>
    </div>
    <h2><?=esc_html($p[13])?></h2>
    <p class="intro"><?=esc_html($p[14])?></p>
    <div class="panels">
        <div><h3><?=esc_html($p[15])?></h3>
            <dl><?php foreach([16,18] as $i):?>
                <dt><?=esc_html($p[$i])?></dt><dd><?=esc_html($p[$i+1])?></dd>
            <?php endforeach;?></dl>
        </div>
        <div><h3><?=esc_html($p[20])?></h3>
            <ul class="ticks"><?php foreach(preg_split('/\s+(?=[А-ЯЁ])/u',$p[21]) as $line):?>
                <li><?=esc_html($line)?></li>
            <?php endforeach;?></ul>
        </div>
        <div class="callout"><?=esc_html($p[22])?></div>
    </div>
</section>
<?php get_template_part('parts/pair',null,[
    'title'=>$p[23],'body'=>$p[24],'picture'=>'values','reverse'=>true,
    'caption'=>'СборМастер — надёжный партнёр','button'=>'Вызвать сборщика'
]);?>
