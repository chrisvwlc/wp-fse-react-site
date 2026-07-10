<?php
// add_action('acf/init', 'acf_rcc_services_block_register');
// function acf_rcc_services_block_register() {
//     acf_register_block_type(array(
//         'name'              => 'acf-rcc-services-block',
//         'title'             => __('ACF RCC Services Block'),
//         'description'       => __('A custom block for Home Page to display services.'),
//         'render_template'   => 'template-parts/blocks/acf-rccservices-block.php',
//         'category'          => 'formatting',
//         'icon'              => 'admin-comments',
//         'keywords'          => array('custom', 'acf'),
//         'supports'          => array('align' => false),
//     ));
// }
function rcc2025_enqueue_tailwind() {
    wp_enqueue_style('tailwind', get_template_directory_uri() . '/assets/css/tailwind-built.css', array(), null);
}
add_action('wp_enqueue_scripts', 'rcc2025_enqueue_tailwind');

add_action( 'after_setup_theme', 'rcc2025_add_image_sizes' );

function rcc2025_add_image_sizes() {
    add_image_size('custom-logo', 250, 0, false ); 
}

// add_action('acf/init', 'rccservices_loop_block_register');
// function rccservices_loop_block_register() {
//     acf_register_block_type(array(
//         'name'              => 'rccservices-loop-block',
//         'title'             => __('RCC Services Loop Block'),
//         'description'       => __('A custom block for Home Page to loop through rccservices CPT.'),
//         'render_template'   => 'template-parts/blocks/rccservices-loop.php',
//         'category'          => 'formatting',
//         'icon'              => 'admin-comments',
//         'keywords'          => array('custom', 'acf'),
//         'supports'          => array('align' => false),
//     ));
// }

function enqueue_custom_scripts() {
    // Enqueue your theme JavaScript file
    wp_enqueue_script(
        'custom-fade-effect', // Handle name for your script
        get_template_directory_uri() . '/assets/js/script.js', // Path to your JS file
        [], // Dependencies, e.g., array('jquery') if you rely on jQuery
        filemtime(get_template_directory() . '/assets/js/script.js'), // Cache-busting for development
        true // Load in the footer
    );
}

add_action('wp_enqueue_scripts', 'enqueue_custom_scripts');

function enqueue_fontawesome_webfont() {
    wp_enqueue_style(
        'font-awesome-webfont',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css',
        array(),
        '6.0.0'
    );
}
add_action('wp_enqueue_scripts', 'enqueue_fontawesome_webfont');

add_action( 'wp_enqueue_scripts', function () {
  wp_enqueue_style(
    'theme-animated-gradient',
    get_theme_file_uri( 'assets/css/animated-gradient.css' ),
    array(),
    wp_get_theme()->get( 'Version' )
  );
} );