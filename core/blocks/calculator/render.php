<?php
defined('ABSPATH') || exit;
if(!locate_template('calculator.php'))return;
?>
<div <?=get_block_wrapper_attributes()?>>
    <?php get_template_part('calculator',null,['heading'=>wp_strip_all_tags($attributes['heading'])]);?>
</div>
