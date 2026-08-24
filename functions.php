<?php
// Theme support
function shopco_theme_setup() {
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo' ); 
}
add_action( 'after_setup_theme', 'shopco_theme_setup' );

// Enqueue CSS and JS
function shopco_enqueue_assets() {
    wp_enqueue_style( 'shopco-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', array(), null );
    wp_enqueue_style( 'shopco-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0' );
    wp_enqueue_script( 'shopco-main-script', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'shopco_enqueue_assets' );

function shopco_register_menus() {
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'shopco' ),
    ) );
}
add_action( 'after_setup_theme', 'shopco_register_menus' );

// Register Product CPT
function shopco_register_product_cpt() {
    register_post_type( 'product', array(
        'labels'       => array(
            'name'          => __( 'Products', 'shopco' ),
            'singular_name' => __( 'Product', 'shopco' ),
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => array( 'title', 'thumbnail' ),
        'menu_icon'    => 'dashicons-cart',
    ) );

    // Register Product Category taxonomy
    register_taxonomy( 'product_category', 'product', array(
        'labels'       => array(
            'name'          => __( 'Product Categories', 'shopco' ),
            'singular_name' => __( 'Product Category', 'shopco' ),
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
    ) );
}
add_action( 'init', 'shopco_register_product_cpt' );