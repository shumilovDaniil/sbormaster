<?php $home=$args['home']??sb_home_values();?>
<div class="wrap benefits">
    <?php foreach(sb_benefit_icons() as $i=>$url):?>
        <div><img width="80" height="80" src="<?=esc_url($url)?>" alt=""><span><?=esc_html($home['benefit'.$i])?></span></div>
    <?php endforeach;?>
</div>
