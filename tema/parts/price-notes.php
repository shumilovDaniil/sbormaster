<section class="wrap pricing-notes"><h2><?=esc_html($args['heading'])?></h2>
    <div>
        <?php foreach([$args['left'],$args['right']] as $text):?>
            <p><?=esc_html(preg_replace('/ +(?=Самым важным фактором|Например, для сборки|Сложность каждой детали|Наконец, еще одним|В целом, при расчете)/u',"\n\n",$text))?></p>
        <?php endforeach;?>
    </div>
</section>
