<?php $p=$args['lines'];
get_template_part('parts/banner',null,['title'=>$p[0],'parent'=>'about','crumb'=>'Вакансии','overlap'=>true]);?>
<section class="jobs">
    <div class="wrap">
        <div class="job-columns">
            <?php foreach([[1,6],[8,3]] as [$index,$length]):?>
                <div>
                    <h2><?=esc_html($p[$index])?></h2>
                    <ul class="ticks"><?php foreach(array_slice($p,$index+1,$length) as $line):?>
                        <li><?=esc_html($line)?></li>
                    <?php endforeach;?></ul>
                </div>
            <?php endforeach;?>
        </div>
        <a class="job-apply" href="#job-form">Заполнить анкету</a>
    </div>
</section>
<?php get_template_part('parts/pair',null,[
    'title'=>$p[12],'body'=>$p[13],'picture'=>'jobs','caption'=>'Работа в СборМастер'
]);?>
<section class="inquiry" id="job-form">
    <div class="wrap">
        <h2>Заполните анкету</h2>
        <?php get_template_part('form',null,['type'=>'job']);?>
    </div>
</section>
