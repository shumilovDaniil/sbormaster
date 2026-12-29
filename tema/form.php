<?php
$type=$args['type']??'callback';
$job=$type==='job';
$partner=$type==='partner';
$extended=$job || $partner;
$label=$job?'Отправить анкету':($partner?'Отправить предложение':'Оставить заявку');
?>
<form class="lead-form <?= $extended?'lead-form--wide':'' ?>" action="<?=esc_url(admin_url('admin-ajax.php'))?>" method="post">
    <input type="hidden" name="action" value="sb_lead">
    <input type="hidden" name="token" value="<?=esc_attr(wp_create_nonce('sb_form'))?>">
    <input type="hidden" name="request_type" value="<?=esc_attr($type)?>">
    <input type="hidden" name="source_id" value="<?=absint(get_queried_object_id())?>">
    <?php if($extended):?>
        <input name="name" autocomplete="name" placeholder="Имя" aria-label="Имя" maxlength="80" required>
    <?php else:?>
        <strong>Рассчитаем стоимость сборки <span>за 5 минут</span></strong>
        <?php if(isset($args['subject'])):?>
            <input name="name" autocomplete="name" placeholder="Имя" aria-label="Имя" maxlength="80">
        <?php endif;?>
        <input type="<?=isset($args['subject'])?'hidden':'text'?>" name="subject" placeholder="Что собрать?" aria-label="Что собрать" maxlength="200" value="<?=is_singular(['service','project'])?esc_attr($args['subject']??get_the_title()):''?>">
    <?php endif;?>
    <input type="tel" name="phone" autocomplete="tel" placeholder="Телефон" aria-label="Телефон" maxlength="30" required>
    <?php if($job):?>
        <input type="number" min="1" max="120" name="age" placeholder="Возраст" aria-label="Возраст">
        <input type="number" min="0" max="100" name="years" placeholder="Опыт работы (лет)" aria-label="Опыт работы в годах">
    <?php endif;?>
    <?php if($extended):$prompt=$job?'Расскажите об опыте работы':'Описание предложения';?>
        <textarea name="message" rows="5" maxlength="2000" aria-label="<?=$prompt?>" placeholder="<?=$prompt?>" required></textarea>
    <?php endif;?>
    <?php if($job):?>
        <fieldset><legend>Наличие авто</legend>
            <label><input type="radio" name="car" value="yes"> Да</label>
            <label><input type="radio" name="car" value="no"> Нет</label>
        </fieldset>
    <?php endif;?>
    <button type="submit"><?=$label?></button>
    <label class="agreement"><input required name="agree" type="checkbox" value="1"> Принимаю <a href="<?=sb_url('policy')?>">условия обработки данных</a></label>
    <output role="status" aria-live="polite"></output>
</form>
