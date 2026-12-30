<?php get_header(); ?>
<main>
<?php
if(have_posts()){
    the_post();
    $kind=get_post_field('post_name',get_the_ID());
    $section_sizes=['about'=>25,'partners'=>2,'warranty'=>7,'offers'=>5,'policy'=>37,'jobs'=>14,'contacts'=>11,'prices'=>14];
    if(is_front_page()){
        get_template_part('landing');
    }elseif((is_page('contacts') && has_block('sbm/contacts')) ||
        (is_page('prices') && has_block('sbm/price-list')) ||
        (is_page('calculator') && has_block('sbm/calculator') && !has_block('sbm/banner'))){
        if(is_page('calculator') && !array_filter(parse_blocks(get_the_content()),static fn($b)=>
            $b['blockName']==='sbm/calculator' && !empty($b['attrs']['standalone']))){
            get_template_part('parts/banner',null,['title'=>get_the_title(),'compact'=>true]);
        }
        the_content();
    }elseif(is_page() && has_block('sbm/banner') && !is_page(['services','portfolio'])){
        the_content();
        if(is_page('calculator') && !has_block('sbm/calculator')){
            get_template_part('calculator',null,['heading'=>'']);
        }
    }elseif(is_page() && isset($section_sizes[$kind])){
        $lines=preg_split('/\R\s*\R/u',trim(get_the_content()));
        // Preserve the full editor output if the page no longer follows the imported layout.
        if(has_blocks() || count($lines)!==$section_sizes[$kind]){
            get_template_part('parts/article');
        }elseif($kind==='prices'){
            get_template_part('info',null,compact('lines','kind'));
        }else{
            $template=match($kind){'about','policy','jobs'=>$kind, 'contacts'=>'contact-page', default=>'company'};
            get_template_part('parts/'.$template,null,compact('lines','kind'));
        }
    }elseif(is_page('portfolio')){
        get_template_part('portfolio');
    }elseif(is_page('faq')){
        get_template_part('questions');
    }elseif(is_page('services')){
        get_template_part('services');
    }elseif(is_singular('service')){
        get_template_part('parts/service');
    }elseif(is_singular('project')){
        get_template_part('detail');
    }elseif(is_page('calculator')){
        get_template_part('calculator');
    }else{
        get_template_part('parts/article');
    }
}
?>
</main>
<?php get_footer();?>
