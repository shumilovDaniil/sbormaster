<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head><body <?php body_class(); ?>><?php wp_body_open();
$sb_navigation=['home'=>'Главная','services'=>'Услуги','prices'=>'Цены','calculator'=>'Калькулятор','partners'=>'Партнёрам','portfolio'=>'Портфолио','about'=>'О компании','contacts'=>'Контакты','jobs'=>'Вакансии','faq'=>'Частые вопросы','offers'=>'Акции','warranty'=>'Гарантия','policy'=>'Политика'];
?>
<div class="top"><div class="wrap row"><span>Работаем ежедневно с 9:00 до 20:00</span><a href="tel:+74959287898">+7 495 928-78-98</a><a href="mailto:info@sbormaster.ru">info@sbormaster.ru</a></div></div>
<header class="wrap row"><a class="brand" href="<?=esc_url(home_url('/'))?>">SBOR<b>MASTER</b></a>
<button id="toggle" aria-expanded="false" aria-controls="links">Меню</button>
<nav id="links"><?php if(has_nav_menu('main'))wp_nav_menu(['theme_location'=>'main']);else foreach(array_slice($sb_navigation,0,8) as $slug=>$name):?><a href="<?=sb_url($slug)?>"><?=$name?></a><?php endforeach;?></nav>
<button data-open>Заказать сборщика</button></header>
<main>
<?php if(is_404()):?><section class="wrap"><h1>404</h1><a href="<?=sb_url('services')?>">Перейти к услугам →</a></section>
<?php elseif(have_posts()): the_post(); if(is_front_page()):
$copy=explode("\n\n",str_replace("\r",'',get_the_content()),2);?>
<div class="hero"><div class="wrap stage">
<img class="man" src="<?=sb_photo('master')?>" alt="">
<div class="pitch"><h1><?=esc_html($copy[0])?></h1><p><?=esc_html($copy[1]??'')?></p>
<div class="tiles"><?php foreach([['Кухня','сборка, демонтаж, установка под ключ',7],['Мебель и шкафы','в гостиную, спальню, детскую комнату',9],['Компаниям','офисная мебель, стеллажи',22]] as $i=>[$name,$desc,$id]):?>
<a href="<?=esc_url(get_permalink(get_page_by_path("service-$id",OBJECT,'service')))?>"><img src="<?=sb_img('pic'.($i+1))?>" alt=""><strong><?=$name?></strong><?=$desc?></a><?php endforeach;?></div></div>
<?php get_template_part('form');?></div></div>
<?php get_template_part("benefits");?>
<div class="pale"><section class="wrap split"><img src="<?=sb_photo('about')?>" alt="Мастер за работой"><div><h2>Чем мы отличаемся от конкурентов</h2><p>С 2008 года собираем кухонную, офисную и корпусную мебель в Москве, Московской области и Санкт-Петербурге.</p><a href="<?=sb_url('about')?>">О компании →</a></div></section></div>
<?php get_template_part('calculator');?>
<section class="wrap"><h2>Наши работы</h2><?php sb_cards('project',3);?><div class="split story"><div><h2>Почему клиенты выбирают SBORMASTER</h2>
<p>Собираем мебель для квартир, офисов и учреждений. Берём на себя доставку, сборку и установку техники.</p><a href="<?=sb_url('about')?>">Подробнее о компании →</a></div>
<img loading="lazy" src="<?=sb_photo('team')?>" alt="Мастера устанавливают мебель"></div>
<h2>Услуги по сборке мебели</h2><?php sb_cards('service',3);?></section>
<?php elseif(is_page(['prices','contacts','jobs'])):get_template_part('info');elseif(is_page('services')):get_template_part('services'); elseif(is_singular(['service','project'])):get_template_part('detail'); elseif(is_page('calculator')):get_template_part('calculator');else:?>
<section class="wrap article"><a href="<?=esc_url(home_url('/'))?>">Главная /</a><h1><?php the_title();?></h1><?php the_post_thumbnail('large');the_content();
if(is_page('portfolio'))sb_cards('project');
if(!is_page('policy')):?><button data-open>Оставить заявку</button><?php endif;?></section>
<?php endif;endif;?></main>
<footer><div class="wrap"><?php foreach($sb_navigation as $slug=>$name):?><a href="<?=sb_url($slug)?>"><?=$name?></a><?php endforeach;?></div></footer>
<dialog><button class="close" aria-label="Закрыть">×</button><?php get_template_part('form');?></dialog>
<?php wp_footer();?></body></html>
