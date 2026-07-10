<?php

$args = array(
    'post_type' => 'rccservice',
    'post_status' => 'publish',
    'posts_per_page' => -1
);

$query = new WP_Query($args);
if ($query->have_posts()) :
    // echo '<div class="rccservice-block px-2 py-8 grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 gap-6>';
    while ($query->have_posts()) : $query->the_post();
        // $custom_url = get_field('field_68a949314a395');
        $custom_url = get_post_meta( get_the_ID(), 'custom_url', true );
        $icon = get_post_meta( get_the_ID(), 'icon', true );

        //echo $custom_url;
        ?>
        <div class="service-item">
            <h2 class="text-2xl text-bold text-center"><?php the_title(); ?></h2>
            <div class="icon-container text-center">
            <?php if ($icon): ?>
                <i class="fa fa-<?php echo esc_attr($icon); ?>"></i>
            <?php endif; ?>
            </div>
            <div class="text-center"><?php the_excerpt(); ?></div>
            <?php if ($custom_url): ?>
                <a style="text-align: center;" href="<?php echo esc_url($custom_url); ?>">Read More</a>
            <?php endif; ?>
        </div>
        <?php
    endwhile;
    wp_reset_postdata();
    
endif;
