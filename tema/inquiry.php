<?php $faq=is_page('faq');?>
<section class="inquiry inquiry--brief">
    <div class="wrap">
        <div>
            <h2><?=esc_html($args['heading']??($faq?'Остались вопросы?':'Оставить заявку на сборку мебели'))?></h2>
            <p><?=esc_html($args['intro']??($faq?'Ответим на вопросы, посчитаем сборку, уточним детали и оформим заявку':'Мы предлагаем собрать вашу мебель качественно и в срок. Компания SborMaster — ваш надежный партнер!'))?></p>
        </div>
        <form class="brief" method="post" enctype="multipart/form-data" action="<?=esc_url(admin_url('admin-ajax.php'))?>">
            <input type="hidden" name="action" value="sb_lead">
            <input type="hidden" name="token" value="<?=esc_attr(wp_create_nonce('sb_form'))?>">
    <input hidden type="text" name="sb_website" autocomplete="off" tabindex="-1" aria-hidden="true">
            <input type="hidden" name="subject" value="<?=$faq?'Вопрос':'Заявка на сборку'?>">
            <input type="hidden" name="source_id" value="<?=absint(get_queried_object_id())?>">
            <input name="name" autocomplete="name" maxlength="80" placeholder="Имя" aria-label="Имя" required>
            <input name="phone" type="tel" autocomplete="tel" maxlength="30" placeholder="Телефон" aria-label="Телефон" required>
            <textarea name="message" maxlength="1500" placeholder="<?=$faq?'Интересующий вопрос':'Описание объема работ, сроки и пожелания'?>" aria-label="Сообщение" <?=$faq?'required':''?>></textarea>
            <?php if(!$faq)get_template_part('parts/upload');?>
            <div class="brief__send">
                <button type="submit"><?=esc_html($args['button']??($faq?'Задать вопрос':'Отправить заявку'))?></button>
                <label class="agreement"><input type="checkbox" name="agree" required> Соглашаюсь с условиями <a href="<?=sb_url('policy')?>">Пользовательского соглашения</a></label>
            </div>
            <output role="status"></output>
        </form>
    </div>
</section>
