<?php $p=$args['lines']; $sections=[];
for($i=1;$i<=23;$i+=2)$sections[]=['title'=>$p[$i],'body'=>$p[$i+1]];?>
<?php get_template_part('parts/banner',null,['title'=>$p[0],'compact'=>true]);?>
<section class="wrap policy">
    <div class="policy__layout">
        <aside aria-label="Содержание">
            <?php foreach($sections as $i=>$part):?>
                <a href="#section-<?=$i+1?>"><?=esc_html($part['title'])?></a>
            <?php endforeach;?>
        </aside>
        <article>
            <?php foreach($sections as $i=>$part):?>
                <h2 id="section-<?=$i+1?>"><?=esc_html($part['title'])?></h2>
                <?=wpautop(esc_html(preg_replace('/\s+(?=\d+\.\d+\.\s)/u',"\n\n",$part['body'])))?>
            <?php endforeach;?>
        </article>
    </div>
</section>
