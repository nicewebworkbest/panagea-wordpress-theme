<?php
if ( ! session_id() ) {
	session_start();
}
global $wpdb;

//constants
define( 'PANAGEA_VERSION',			'1.1.7' );
define( 'PANAGEA_DB_VERSION',		'1.0' );
define( 'PANAGEA_URI',				get_template_directory_uri() );
define( 'PANAGEA_DIR',				get_template_directory() );
define( 'PANAGEA_IMAGE_URL',		PANAGEA_URI . '/img' );
define( 'PANAGEA_INC_DIR',			PANAGEA_DIR . '/inc' );
define( 'PANAGEA_TEMPLATES_DIR',	PANAGEA_DIR . '/templates' );

// Panagea custom table names
define( 'PANAGEA_HOTEL_VACANCIES_TABLE', $wpdb->prefix . 'panagea_hotel_vacancies' );
define( 'PANAGEA_HOTEL_VACANCY_PRICE_TABLE', $wpdb->prefix . 'panagea_hotel_vacancy_price' );
define( 'PANAGEA_HOTEL_BOOKINGS_TABLE', $wpdb->prefix . 'panagea_hotel_bookings' );
define( 'PANAGEA_REVIEWS_TABLE', $wpdb->prefix . 'panagea_reviews' );
define( 'PANAGEA_TOUR_BOOKINGS_TABLE', $wpdb->prefix . 'panagea_tour_bookings' );
define( 'PANAGEA_RESTAURANT_BOOKINGS_TABLE', $wpdb->prefix . 'panagea_restaurant_bookings' );
define( 'PANAGEA_CURRENCIES_TABLE', $wpdb->prefix . 'panagea_currencies' );
define( 'PANAGEA_ORDER_TABLE', $wpdb->prefix . 'panagea_order' );

/**
 * Panagea Theme Options
 */
if ( class_exists( 'ReduxFramework' ) && ! isset( $redux_demo )	&& file_exists( PANAGEA_INC_DIR . '/lib/theme_options/panagea.config.php' ) ) {
	require_once( PANAGEA_INC_DIR . '/lib/theme_options/panagea.config.php' );
}

// WooCommerce Integration
require_once( PANAGEA_INC_DIR . '/woocommerce/woocommerce.php');
require_once( PANAGEA_INC_DIR . '/lib/multiple_sidebars.php' );
require_once( PANAGEA_INC_DIR . '/lib/widgets/widgets.php' );
require_once( PANAGEA_INC_DIR . '/functions/main.php' );
require_once( PANAGEA_INC_DIR . '/js_composer/init.php' );
require_once( PANAGEA_INC_DIR . '/frontend/main.php');

// Translation
load_theme_textdomain( 'panagea', get_template_directory() . '/languages' );

//theme supports
add_theme_support( 'automatic-feed-links' );
add_theme_support( 'post-thumbnails' );
add_theme_support( 'woocommerce' );
add_theme_support( 'custom-background' );
add_theme_support( 'custom-header' );
add_theme_support( 'title-tag' );

add_editor_style( 'css/custom-editor-style.css' );

add_filter( 'wp_title', 'panagea_wp_title', 10, 2 );

if ( ! isset( $content_width ) ) $content_width = 900;

/* Add custom Image sizes */ 
add_image_size( 'panagea-timeline-thumb', 100, 100, true );
add_image_size( 'panagea-list-thumb', 800, 533, true );
add_image_size( 'panagea-map-thumb', 240, 140, true );
add_image_size( 'panagea-gallery-thumb', 285, 190, true );
add_image_size( 'panagea-slider-thumb', 280, 140, true );

//actions
add_action( 'init', 'panagea_init' );
add_action( 'wp_enqueue_scripts', 'panagea_enqueue_scripts' );
add_action( 'admin_enqueue_scripts', 'panagea_admin_scripts' );
add_action( 'wp_footer', 'panagea_inline_script' );
add_action( 'tgmpa_register', 'panagea_register_required_plugins' );
add_action( 'admin_menu', 'panagea_remove_redux_menu',12 );
add_action( 'widgets_init', 'panagea_register_sidebar' );
add_action( 'wp_login_failed', 'panagea_login_failed' );
add_action( 'lost_password', 'panagea_lost_password' );
add_action( 'comment_form_before', 'panagea_enqueue_comment_reply' );

add_filter( '404_template', 'panagea_show404' );
add_filter( 'authenticate', 'panagea_authenticate', 1, 3);
add_filter( 'get_default_comment_status', 'panagea_open_comments_for_panagea_post_type', 10, 3 );

remove_action( 'admin_enqueue_scripts', 'wp_auth_check_load' );

add_filter( 'the_password_form', 'panagea_password_form' );

