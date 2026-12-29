<div class="calc"><section class="wrap">
<h2>Рассчитайте сборку за 1 минуту</h2>
<div class="estimate">
<div><label>Удалённость от МКАД · <output id="km">0 км</output>
<input type="range" min="0" max="150" value="0"></label>
<label>Офисная мебель<select id="kind">
<?php foreach(sb_rates() as $label=>$rate): ?>
<option value="<?=$rate?>"><?=esc_html($label)?></option>
<?php endforeach;?></select></label>
<label>Количество<input id="qty" type="number" value="1" min="1" max="999" required></label></div>
<div><strong>Предварительная стоимость</strong>
<p id="work"></p><p id="travel"></p>
<p>Минимальный заказ на сборку — 2 500 ₽. Выезд за МКАД — 40 ₽/км.</p>
<output id="cost" aria-live="polite"></output>
<button data-open>Уточнить стоимость</button></div>
</div></section></div>
