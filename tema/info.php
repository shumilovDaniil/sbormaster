<?php
$p=$args['lines'];
get_template_part('parts/banner',null,['title'=>$p[0],'intro'=>$p[1],'photo'=>'rates']);
get_template_part('parts/price-list',null,[
    'home'=>$p[2],
    'office'=>$p[3],
    'preparation'=>$p[4],
    'kitchen'=>$p[5],
    'warranty'=>$p[6],
    'more'=>$p[7],
    'install'=>$p[8],
    'connect'=>$p[9],
    'minimum'=>sprintf('Минимальная стоимость сборки — %d руб',sb_pricing()['minimum'])
]);
get_template_part('inquiry');
get_template_part('parts/price-notes',null,['heading'=>$p[11],'left'=>$p[12],'right'=>$p[13]]);
