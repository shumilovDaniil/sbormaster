<?php
$title=$args['title'];
$picture=$args['picture'];
?>
<section class="pair wrap <?=!empty($args['reverse'])?'pair--reverse':''?>">
    <div class="pair__media">
        <img src="<?=sb_photo($picture)?>" alt="" loading="lazy">
        <?php if(!empty($args['caption'])):?>
            <span><?=esc_html($args['caption'])?></span>
        <?php endif;?>
    </div>
    <div>
        <h2><?=esc_html($title)?></h2>
        <?=wpautop(esc_html($args['body']))?>
        <?php if(!empty($args['button'])):?>
            <button type="button" data-open><?=esc_html($args['button'])?></button>
        <?php endif;?>
    </div>
</section>
