<?php
defined('ABSPATH') || exit;
$title=trim($attributes['heading'])?:get_the_title();
if(is_page('faq') && locate_template('parts/banner.php')){
    get_template_part('parts/banner',null,['title'=>$title,'parent'=>'about','crumb'=>get_the_title(),'overlap'=>true]);
}else{
    echo '<h2>'.esc_html($title).'</h2>';
}
?>
<section <?=get_block_wrapper_attributes(['class'=>'wrap questions'])?>>
    <div class="questions-list">
    <?php foreach($attributes['items'] as $item):
        if(!is_string($item['question']??null) || trim($item['question'])==='')continue;
        $question=trim($item['question']);
        $answer=is_string($item['answer']??null)?trim($item['answer']):'';?>
        <details <?=!empty($item['open'])?'open':''?>>
            <summary><?=esc_html($question)?></summary>
            <?php if($answer!==''):echo wpautop(esc_html($answer));
            elseif(locate_template('form.php')):?>
                <button type="button" data-open data-question="<?=esc_attr($question)?>">Уточнить у менеджера</button>
            <?php endif;?>
        </details>
    <?php endforeach;?>
    </div>
</section>
