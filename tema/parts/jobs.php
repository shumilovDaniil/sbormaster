<?php $p=$args['lines'];?>
<section class="inside jobs">
    <div class="wrap">
        <a href="<?=sb_url('about')?>">О компании</a> / Вакансии
        <h1><?=esc_html($p[0])?></h1>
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
    </div>
</section>
<?php get_template_part('parts/pair',null,[
    'title'=>$p[12],'body'=>$p[13],'picture'=>'jobs','caption'=>'Работа в СборМастер'
]);?>
<section class="inquiry">
    <div class="wrap">
        <h2>Заполните анкету</h2>
        <?php get_template_part('form',null,['type'=>'job']);?>
    </div>
</section>
