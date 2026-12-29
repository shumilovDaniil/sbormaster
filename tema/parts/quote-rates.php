<?php
// The design repeats office prices in these sections. Request a quote until tariffs are supplied.
$appliances=['Варочная панель','Духовой шкаф','Вытяжка','Посудомоечная машина','Стиральная машина','Холодильник','Морозильная камера','Микроволновая печь','Кофемашина','Сушильная машина'];
$kitchen=['Вырез под мойку','Вырез под варочную панель','Подрезка столешницы','Стыковка столешницы','Установка стеновой панели','Монтаж плинтуса','Установка цоколя','Подрезка фасада','Монтаж полки','Установка ручек'];
?>
<div class="rate-sheet">
    <table>
        <caption><?=esc_html($args['title'])?></caption>
        <thead><tr><th scope="col"><?=$args['kitchen']?'Вид работы':'Техника'?></th><th scope="col">Стоимость</th></tr></thead>
        <tbody>
        <?php foreach($args['kitchen']?$kitchen:$appliances as $name):?>
            <tr><th scope="row"><?=esc_html($name)?></th>
                <td><button type="button" data-open data-question="<?=esc_attr($args['title'].' — '.$name)?>">Уточнить цену</button></td>
            </tr>
        <?php endforeach;?>
        </tbody>
    </table>
</div>
