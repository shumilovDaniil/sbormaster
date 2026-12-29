<section class="wrap info">
<a href="<?=esc_url(home_url('/'))?>">Главная</a> / <?php the_title();?>
<?php $parts=explode("\n\n",str_replace("\r",'',get_the_content()));
if(has_blocks()): the_content(); else: ?>
<h1><?=esc_html(array_shift($parts))?></h1>
<?php if(is_page('prices')):?>
<p><?=esc_html($parts[0])?></p>
<div class="price-list"><h2>Сборка офисной мебели</h2>
<?php foreach(sb_rates() as $name=>$rate):?>
<div><span><?=esc_html($name)?></span><strong>от <?=$rate?> ₽</strong></div>
<?php endforeach;?></div>
<a class="cta" href="<?=sb_url('calculator')?>">Рассчитать стоимость →</a>
<?php else:?>
<div class="detail-body"><article>
<?php if(is_page('contacts')){
    $c=sb_contacts();
    $parts=[$parts[0], 'Адрес', $c['address'], $c['hours'], $c['phone'], $c['email']];
}
foreach($parts as $line):
if(is_email($line)) echo '<p><a href="mailto:'.esc_attr($line).'">'.esc_html($line).'</a></p>';
elseif(str_starts_with($line,'+7')) echo '<p><a href="tel:+'.preg_replace('/\D/','',$line).'">'.esc_html($line).'</a></p>';
elseif(in_array($line,['Адрес','Мы предлагаем','Почему нужно работать в СборМастер','Хотим видеть в сотруднике'])) echo '<h2>'.esc_html($line).'</h2>';
else echo '<p>'.esc_html($line).'</p>';
endforeach;?></article>
<?php get_template_part('form'); ?></div>
<?php endif;endif;?></section>
