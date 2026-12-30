<?php
$rates=sb_pricing();
$standalone=is_page('calculator') && (!isset($args['heading']) || !empty($args['standalone']));
$title=$args['heading']??($standalone?'Калькулятор сборки':'Рассчитайте сборку за 1 минуту');

?>
<div class="calc <?=$standalone?'calc--page':''?>" data-calculator data-min="<?=intval($rates['minimum'])?>" data-travel="<?=intval($rates['travel'])?>">
<section class="wrap">
    <div class="calc__heading">
        <?php if($standalone):?><h1><?=esc_html($title)?></h1>
        <?php elseif($title!==''):?><h2><?=esc_html($title)?></h2><?php endif;?>
        <?php if(!$standalone && !is_page('prices')):?><a href="<?=sb_url('prices')?>">Цены на сборку</a><?php endif;?>
    </div>
    <div class="estimate">
        <div class="estimate__settings">
            <div class="estimate__inputs">
                <label>Удаленность от МКАД <small><?=intval($rates['travel'])?> руб/км</small>
                    <output data-distance>0 км</output>
                    <input type="range" min="0" max="150" value="0" data-km>
                </label>
            </div>
            <div data-items></div>
            <template>
                <div class="estimate__item">
                    <label>Тип услуги<select data-category>
                        <?php foreach($rates['groups'] as $id=>$name):?>
                            <option value="<?=esc_attr($id)?>"><?=esc_html($name)?></option>
                        <?php endforeach;?>
                    </select></label>
                    <label>Виды услуг<select data-kind>
                        <?php foreach($rates['items'] as $id=>[$group,$title,$rate]):?>
                            <option value="<?=esc_attr($id)?>" data-group="<?=esc_attr($group)?>" data-rate="<?=esc_attr((string)$rate)?>"><?=esc_html($title)?></option>
                        <?php endforeach;?>
                    </select></label>
                    <label class="quantity"><span>Кол-во</span><input aria-label="Количество" data-qty type="number" value="1" min="1" max="999" required></label>
                    <button type="button" class="remove" aria-label="Удалить позицию">×</button>
                </div>
            </template>
            <label>Детальное описание задачи
                <textarea data-description maxlength="1500" rows="3" placeholder="Описание объема работ, сроки и пожелания"></textarea>
            </label>
            <div class="estimate__actions">
                <?php get_template_part('parts/upload');?>
                <button type="button" data-add>+ Добавить позицию</button>
            </div>
        </div>
        <form class="estimate__contact lead-form" action="<?=esc_url(admin_url('admin-ajax.php'))?>" method="post" hidden>
            <input type="hidden" name="action" value="sb_lead">
            <input type="hidden" name="request_type" value="estimate">
            <input type="hidden" name="source_id" value="<?=absint(get_queried_object_id())?>">
            <input type="hidden" name="token" value="<?=esc_attr(wp_create_nonce('sb_form'))?>">
    <input hidden type="text" name="sb_website" autocomplete="off" tabindex="-1" aria-hidden="true">
            <input type="hidden" name="order">
            <input type="hidden" name="message">
            <strong class="visually-hidden">Оформление заявки</strong>
            <input name="name" autocomplete="name" placeholder="Имя" aria-label="Имя" maxlength="80" required>
            <input type="tel" name="phone" autocomplete="tel" placeholder="Телефон" aria-label="Телефон" required maxlength="30">
            <label><input type="checkbox" name="agree" value="1" required> Принимаю <a href="<?=sb_url('policy')?>">условия обработки данных</a></label>
            <button type="submit">Отправить заявку</button>
            <button type="button" data-back>Вернуться к расчёту</button>
            <output role="status"></output>
        </form>
        <aside>
            <strong><?=esc_html(wp_strip_all_tags($args['totalLabel']??'Предварительная стоимость'))?></strong>
            <div data-breakdown></div>
            <p class="minimum">Минимум за сборку — <?=intval($rates['minimum'])?> ₽</p>
            <output data-total aria-live="polite"></output>
            <button type="button" data-next><?=esc_html(wp_strip_all_tags($args['nextLabel']??'Перейти к оформлению'))?></button>
        </aside>
    </div>
</section></div>
