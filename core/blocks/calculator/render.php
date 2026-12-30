<?php
defined('ABSPATH') || exit;
if(!locate_template('calculator.php'))return;
$attributes['heading']=wp_strip_all_tags($attributes['heading']);
if(is_page('calculator') && !empty($attributes['standalone']) && !has_block('sbm/banner')){
    get_template_part('calculator',null,$attributes);
    return;
}
$attributes['standalone']=false;
?>
<div <?=get_block_wrapper_attributes()?>>
    <?php get_template_part('calculator',null,$attributes);?>
</div>
