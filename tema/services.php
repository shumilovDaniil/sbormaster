<?php
$intro=preg_split('/\R\s*\R/u',trim(get_the_content()),2);
$terms=get_terms(['taxonomy'=>'sb_group','orderby'=>'term_id']);
if(is_wp_error($terms))$terms=[];
$labels=['Квартира'=>'Сборка мебели в квартире','Организации'=>'Сборка мебели в организациях',
    'Офис'=>'Сборка мебели в офисах','Учреждения'=>'Сборка мебели в учреждениях'];
$headings=[];
foreach($terms as $term)$headings[$term->term_id]=$labels[$term->name]??$term->name;
get_template_part('parts/banner',null,[
    'title'=>has_blocks()?get_the_title():($intro[0]?:get_the_title()),
    'intro'=>has_blocks()?'':($intro[1]??''),'photo'=>'catalog','terms'=>$terms
]);
if(has_blocks())the_content();
?>
<div class="wrap catalog">
    <?php sb_cards('service',-1,$headings);?>
</div>
