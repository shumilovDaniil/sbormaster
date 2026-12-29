<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head><body <?php body_class(); ?>><?php wp_body_open(); $c=sb_contacts(); ?>
<div class="top"><div class="wrap row">
<span><?=esc_html($c['hours'])?></span><span class="region"><?=esc_html($c['region'])?></span>
<?php sb_contact_links();?></div></div>
<header class="wrap row mast">
<a href="<?=esc_url(home_url('/'))?>"><picture><source media="(max-width:580px)" srcset="<?=esc_url(get_theme_file_uri('img/logo-1331.svg'))?>"><img width="197" height="89" src="<?=esc_url(get_theme_file_uri('img/logo-1208.svg'))?>" alt="SBORMASTER — главная"></picture></a>
<button id="toggle" aria-expanded="false" aria-controls="links" aria-label="Меню"><span></span></button>
<nav id="links" aria-label="Основное меню">
<?php if(has_nav_menu('main')):wp_nav_menu(['theme_location'=>'main','depth'=>2]);else:
foreach(['home'=>'Главная','services'=>'Услуги','prices'=>'Цены','calculator'=>'Калькулятор','partners'=>'Партнерам','portfolio'=>'Портфолио','about'=>'О компании'] as $slug=>$name):?>
<div class="nav-item">
<a href="<?=sb_url($slug)?>"><?=$name?></a>
<?php if(in_array($slug,['services','about'])):?>
<button class="expand" aria-label="Подменю — <?=$name?>" aria-controls="list-<?=$slug?>" aria-expanded="false">⌄</button>
<div hidden class="subnav" id="list-<?=$slug?>">
<?php if($slug==='services'):
foreach(get_posts(['post_type'=>'service','numberposts'=>-1,'orderby'=>'menu_order','order'=>'ASC']) as $service):?>
<a href="<?=esc_url(get_permalink($service))?>"><?=esc_html($service->post_title)?></a>
<?php endforeach;else:
foreach(['contacts'=>'Контакты','jobs'=>'Вакансии','faq'=>'Частые вопросы','offers'=>'Акции','warranty'=>'Гарантия'] as $dest=>$label):?>
<a href="<?=sb_url($dest)?>"><?=$label?></a>
<?php endforeach;endif;?>
</div><?php endif;?></div>
<?php endforeach;endif;?>
</nav>
<button data-open>Вызвать сборщика</button></header>
