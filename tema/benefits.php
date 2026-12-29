<?php
$items=[
 'M6 38v-4a24 24 0 0 1 17-23v18m18-18a24 24 0 0 1 17 23v4M23 16V8h18v21M3 38h58v6H3zM6 44q26 17 52 0M12 32q0-8 6-12',
 'M4 36h10v20H4zM14 39l11-6 15 1q8 4 0 8H29m12 0 14-7q8-1 4 6L39 55l-25-3M32 4l4 9 10 1-7 7 2 10-9-5-9 5 2-10-7-7 10-1z',
 'M10 6h44v52H10zM15 11h34v42H15zM20 33h6M28 43l9-10a8 8 0 0 0 8-11l-5 5-4-4 5-5a8 8 0 0 0-11 9l-9 10z',
 'M6 7h32v39H6zM6 20h32M6 33h32M19 13h6m-6 13h6m-6 13h6M10 46v6m22-6v6M41 25h14l4 14H42m3 0v15m12-15v15M39 54h23'
];
?>
<div class="wrap benefits"><?php $home=sb_home_values(); foreach($items as $i=>$path):?>
<div><svg viewBox="0 0 64 64" aria-hidden="true"><path d="<?=$path?>"/></svg><?=esc_html($home['benefit'.$i])?></div>
<?php endforeach;?></div>
