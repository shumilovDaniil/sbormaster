<?php
defined('ABSPATH') || exit;
if(!function_exists('sb_section_schema'))return;
$variant=$attributes['variant'];
$schema=sb_section_schema()[$variant]??null;
if(!$schema)return;
$values=[];
foreach($schema['fields'] as $key=>$field){
    $value=$attributes['fields'][$key]??$field['default'];
    if(!is_scalar($value))$value=$field['default'];
    $values[$key]=match($field['type']){
        'image'=>absint($value),
        'url'=>esc_url_raw($value,['https']),
        default=>(string)$value,
    };
}
?>
<div <?=get_block_wrapper_attributes(['class'=>'sb-section-'.$variant])?>>
    <?php get_template_part('parts/home-section',null,['variant'=>$variant,'home'=>$values]);?>
</div>
