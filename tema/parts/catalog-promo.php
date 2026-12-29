<?php $moving=$args['moving'];?>
<div class="catalog-promo" data-groups="<?=intval($args['group'])?>">
    <img src="<?=sb_photo($moving?'moving':'office-assembly')?>" loading="lazy" alt="">
    <strong><?=$moving?'Демонтаж и сборка мебели при переезде':'Преимущества заказа сборщиков в компании «СборМастер»'?></strong>
    <button type="button" data-open data-question="<?=$moving?'Переезд':'Сборка офисной мебели'?>">Обсудить</button>
</div>
