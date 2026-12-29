<?php $pricing=sb_pricing();?>
<div class="rate-sheet">
    <table>
        <caption><?=esc_html($args['title'])?></caption>
        <thead><tr><th scope="col">Тип мебели</th><th scope="col">Сборка</th></tr></thead>
        <tbody>
        <?php foreach($pricing['items'] as $id=>[$category,$name,$amount]):
            if($category!==$args['group'])continue;?>
            <tr><th scope="row"><?=esc_html($name)?></th>
            <td><a href="<?=esc_url(add_query_arg('item',$id,sb_url('calculator')))?>" aria-label="<?=esc_attr('Рассчитать: '.$name)?>">
                <?=$amount===null?'Договорная':'от '.number_format($amount,0,',',' ').' ₽'?>
            </a></td></tr>
        <?php endforeach;?>
        </tbody>
    </table>
</div>
