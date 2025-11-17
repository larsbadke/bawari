<?php

function theme_enqueue_styles() {
//    wp_enqueue_style( 'fancybox', get_stylesheet_directory_uri() . '/css/fancybox.css' );
    wp_enqueue_style( 'bootstrap', get_stylesheet_directory_uri() . '/css/bootstrap.css' );
    wp_enqueue_style('swiper', get_stylesheet_directory_uri() . '/css/swiper.min.css');

    wp_enqueue_style('font-awesome', get_stylesheet_directory_uri() . '/css/font-awesome.css');
	wp_enqueue_style('style', get_stylesheet_uri(),'','1.02');
	wp_enqueue_script( 'jquery', get_stylesheet_directory_uri() . '/js/jquery.js', array (), "3.4.1", true);
	wp_enqueue_script( 'bootstrap', get_stylesheet_directory_uri() . '/js/bootstrap.js', array ( 'jquery' ), "4.4.1", true);
    wp_enqueue_script( 'font-awesome', get_stylesheet_directory_uri() . '/js/font-awesome-6.4.0.js', array ( 'jquery' ), "", true);
    wp_enqueue_script( 'propper', get_stylesheet_directory_uri() . '/js/propper.js', array ( 'jquery' ), "", true);
//    wp_enqueue_script( 'fancybox', get_stylesheet_directory_uri() . '/js/fancybox.js', array ( 'jquery' ), "", true);
    wp_enqueue_script( 'swiper', get_stylesheet_directory_uri() . '/js/swiper.min.js', array ( 'jquery' ), "", false);

    wp_enqueue_script( 'main', get_stylesheet_directory_uri() . '/js/main.js', array ( 'jquery' ), "1.0.0", true);
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );

function pvp_custom_logo_setup() {
	$defaults = array(
		'height'      => 180,
		'width'       => 50,
		'flex-height' => true,
		'flex-width'  => true,
		'header-text' => array( 'site-title', 'site-description' ),
	);
	add_theme_support( 'custom-logo', $defaults );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'pvp_custom_logo_setup' );

function register_header_menu() {
    register_nav_menu('header-menu',__( 'Header Menu' ));
}
add_action( 'init', 'register_header_menu' );

function register_top_menu() {
    register_nav_menu('top-menu',__( 'Top Menu' ));
}
add_action( 'init', 'register_top_menu' );

//function register_footer_menu() {
//    register_nav_menu('footer-menu',__( 'Footer Menu' ));
//}
//add_action( 'init', 'register_footer_menu' );

flush_rewrite_rules( true );

add_filter('use_block_editor_for_post', '__return_false');

if( function_exists('acf_add_options_page') ) {

    acf_add_options_page(array(
        'page_title' 	=> 'Information',
        'menu_title'	=> 'Information',
        'menu_slug' 	=> 'Information',
        'capability'	=> 'edit_posts',
        'redirect'		=> false
    ));

    acf_add_options_page(array(
        'page_title' 	=> 'Stimmen',
        'menu_title'	=> 'Stimmen',
        'menu_slug' 	=> 'Stimmen',
        'capability'	=> 'edit_posts',
        'redirect'		=> false
    ));
}
