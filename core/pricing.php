<?php
defined('ABSPATH') || exit;

function sb_default_pricing(){
    return [
        'minimum'=>2500, 'travel'=>40,
        'groups'=>['office'=>'Офисная мебель','home'=>'Мебель для дома'],
        'items'=>[
            'document'=>['office','Офисный шкаф для документов',650],
            'wardrobe'=>['office','Офисный шкаф для одежды',600],
            'desk'=>['office','Рабочий стол',250],
            'manager'=>['office','Стол руководителя',700],
            'conference'=>['office','Стол для переговоров',1200],
            'rack'=>['office','Металлические стеллажи',500],
            'cabinet'=>['office','Офисная тумба под стол',450],
            'printer'=>['office','Офисная тумба под оргтехнику',550],
            'chair'=>['office','Офисное кресло',250],
            'visitor'=>['office','Стулья для посетителей',150],
            'kitchen'=>['home','Кухонный гарнитур',5000],
            'room'=>['home','Корпусная мебель (спальни, детские, гостиные, прихожие)',2500],
            'closet'=>['home','Шкаф, шкаф-купе',2500],
            'wall'=>['home','Стенка для гостиной',3000],
            'built-in'=>['home','Встроенный шкаф',3500],
            'dressing'=>['home','Гардеробная',5000],
            'sofa'=>['home','Мягкая мебель',1000],
            'disassembly'=>['home','Демонтаж',null],
        ],
    ];
}

function sb_estimate_lines($payload){
    $order=json_decode($payload,true);
    $km=$order['km']??null;
    $rows=$order['items']??null;
    $prices=sb_pricing();
    if(!is_int($km)||$km<0||$km>150||!is_array($rows)||!count($rows)||count($rows)>18)return false;
    $lines=[];
    $sum=0;
    $negotiated=false;
    foreach($rows as $id=>$qty){
        if(!isset($prices['items'][$id])||!is_int($qty)||$qty<1||$qty>999)return false;
        [, $label,$price]=$prices['items'][$id];
        $negotiated=$negotiated||$price===null;
        $sum+=($price??0)*$qty;
        $lines[]=$label.' × '.$qty.' — '.($price===null?'по договорённости':($qty*$price).' ₽');
    }
    $travel=$km*$prices['travel'];
    $lines[]='За МКАД: '.$km.' км — '.$travel.' ₽';
    $lines[]=$negotiated?'Итого: по согласованию':'Итого от '.(max($sum,$prices['minimum'])+$travel).' ₽';
    return $lines;
}
