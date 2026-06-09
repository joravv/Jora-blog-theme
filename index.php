<?php get_header(); ?>
<article class="content px-3 py-5  p-md-5">
    <?php 
    if(have_posts()){
        while(have_posts()){
            the_post();
            get_template_part('template-parts/content', 'archive');
        }
    }
    ?>


<?php
global $wp_query;
if($wp_query-> have_posts()){
    while($wp_query->have_posts()){
        $wp_query->the_post();
        echo apply_filters('the_content', $wp_query->post->post_content);
    }
}

$args=[
    'post_type'=>'games',
    'post_per_page'=>5
    "category_not_in"=>'another-slug'

];
$query= new WP_Query($args);
    <?php
    the_posts_pagination();
    ?>
    </article>

    <?php get_footer(); ?>