<?php $c=sb_contacts();?>
<footer><div class="wrap site-end">
<div><a href="<?=esc_url(home_url('/'))?>"><img width="276" height="53" src="<?=esc_url(get_theme_file_uri('img/logo-1331.svg'))?>" alt="SBORMASTER"></a>
<p><?=esc_html($c['hours'])?><br><?=esc_html($c['region'])?></p>
<div class="legal"><small>© Sbormaster 2008–<?=esc_html(wp_date('Y'))?></small><br><a href="<?=sb_url('policy')?>">Политика конфиденциальности</a></div></div>
<?php foreach(['Частным клиентам'=>[7,9,24,5,3],'Организациям'=>[22,34,17,19,32]] as $group=>$ids):?>
<div class="footer-services"><strong><?=$group?></strong>
<?php foreach($ids as $id):
$item=get_page_by_path('service-'.$id,OBJECT,'service');
if($item && is_post_publicly_viewable($item)):?>
<a href="<?=esc_url(get_permalink($item))?>"><?=esc_html($item->post_title)?></a>
<?php endif;endforeach;?></div>
<?php endforeach;?>
<div class="reach"><?php sb_contact_links();?>
<p>Наша профессиональная команда будет рада ответить на любые вопросы</p>
<a href="<?=sb_url('contacts')?>">Все контакты →</a></div>
</div></footer>
<dialog><button class="close" aria-label="Закрыть">×</button><?php get_template_part('form');?></dialog>
<?php wp_footer();?></body></html>
