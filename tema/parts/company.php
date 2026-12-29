<?php
$p=$args['lines'];
$kind=$args['kind'];
$partners=$kind==='partners';
$offers=$kind==='offers';
get_template_part('parts/feature',null,[
    'kind'=>$kind,'title'=>$offers?$p[1]:$p[0],'intro'=>$partners?$p[1]:'',
    'crumb'=>get_the_title(),'side'=>$offers?$p[4]:''
]);
?>
<section class="wrap company-copy">
    <?php if($partners):
        $catalog=json_decode(file_get_contents(__DIR__.'/partners.json'),true);?>
        <h2>Наши услуги</h2>
        <ul class="pills"><?php foreach($catalog['services'] as $item):?><li><?=esc_html($item)?></li><?php endforeach;?></ul>
        <button data-open>Дать задание</button>
        <h2>Виды работ</h2>
        <?=wpautop(esc_html($catalog['body']))?>
        <ul class="pills pills--stack"><?php foreach($catalog['work'] as $item):?><li><?=esc_html($item)?></li><?php endforeach;?></ul>
    <?php elseif($offers):$email=sb_contacts()['email'];?>
        <p class="lead"><?=esc_html($p[2])?></p>
        <p><?=str_replace('info@sbormaster.ru','<a href="mailto:'.esc_attr($email).'">'.esc_html($email).'</a>',esc_html($p[3]))?></p>
    <?php else:?>
        <p class="lead"><?=esc_html($p[1])?></p>
        <p><?=esc_html($p[2])?></p>
        <h2><?=esc_html($p[3])?></h2>
        <p><?=esc_html($p[4])?></p>
    <?php endif;?>
</section>
<?php if($kind==='warranty'):?>
<div class="pale">
<?php get_template_part('parts/pair',null,['title'=>$p[5],'body'=>$p[6],'picture'=>'warranty2','caption'=>'Гарантия на все виды работ']);?>
</div>
<?php endif;
if($partners):?>
<section class="inquiry partner-request"><div class="wrap">
    <h2>Есть деловое предложение?<br>Напишите нам</h2>
    <?php get_template_part('form',null,['type'=>'partner']);?>
</div></section>
<?php else:get_template_part('inquiry');endif;?>
