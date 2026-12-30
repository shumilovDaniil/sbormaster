<?php
$p=$args['lines'];
get_template_part('parts/contacts',null,['heading'=>$p[0],'intro'=>$p[1],'phone'=>$p[4],'email'=>$p[8]]);
get_template_part('inquiry');
