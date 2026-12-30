<?php
defined('ABSPATH') || exit;
$title=trim(wp_strip_all_tags($attributes['heading']))?:get_the_title();
$intro=wp_strip_all_tags(str_replace(['<br>','<br/>','<br />'],"\n",$attributes['intro']));
$id=absint($attributes['imageId']);
$src=$id && wp_attachment_is_image($id)?wp_get_attachment_image_url($id,'full'):'';
if(is_page(['services','portfolio','prices']) && locate_template('parts/banner.php')){
    $photo=is_page('prices')?'rates':(is_page('services')?'catalog':'inside');
    $args=compact('title','intro')+['overlap'=>is_page('portfolio')];
    if($src)$args['src']=$src;
    elseif(!empty($attributes['themePhoto']))$args['photo']=$photo;
    get_template_part('parts/banner',null,$args);
    return;
}
?>
<div <?=get_block_wrapper_attributes()?>>
    <?php if(locate_template('parts/banner.php')):
        get_template_part(is_front_page()?'parts/hero':'parts/banner',null,compact('title','intro','src'));
    else:?>
        <h1><?=esc_html($title)?></h1><p><?=esc_html($intro)?></p>
    <?php endif;?>
</div>
