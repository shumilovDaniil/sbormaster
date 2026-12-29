<?php
$items=sb_benefit_paths();
?>
<div class="wrap benefits"><?php $home=$args['home']??sb_home_values(); foreach($items as $i=>$path):?>
<div><svg viewBox="0 0 64 64" aria-hidden="true"><path d="<?=$path?>"/></svg><?=esc_html($home['benefit'.$i])?></div>
<?php endforeach;?></div>
