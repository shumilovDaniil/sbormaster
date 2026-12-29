<form action="<?=esc_url(admin_url('admin-ajax.php'))?>" method="post">
<strong><?=is_page('jobs')?'Откликнуться на вакансию':'Рассчитаем стоимость сборки за 5 минут'?></strong>
<input type="hidden" name="action" value="sb_lead"><input type="hidden" name="token" value="<?=esc_attr(wp_create_nonce('sb_form'))?>">
<input name="subject" placeholder="Что собрать?" aria-label="Что собрать" maxlength="160" value="<?=is_page('jobs')?'Отклик на вакансию':(is_singular(['service','project'])?esc_attr(get_the_title()):'')?>">
<input type="tel" name="phone" placeholder="Телефон" aria-label="Телефон" required>
<button>Оставить заявку</button>
<label><input required name="agree" type="checkbox"> Принимаю <a href="<?=sb_url('policy')?>">условия обработки данных</a></label>
<output aria-live="polite"></output></form>
