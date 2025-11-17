<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

require_once PANAGEA_INC_DIR . '/lib/class-tgm-plugin-activation.php';
require_once PANAGEA_INC_DIR . '/lib/class.order.php';
require_once PANAGEA_INC_DIR . '/functions/db.php';
require_once PANAGEA_INC_DIR . '/functions/functions.php';
require_once PANAGEA_INC_DIR . '/functions/template-functions.php';
require_once PANAGEA_INC_DIR . '/functions/wpml.php';
require_once PANAGEA_INC_DIR . '/functions/currency.php';

add_filter( 'template_include', 'panagea_template_chooser', 99 );
add_action( 'wp_ajax_submit_review', 'panagea_ajax_submit_review' );
add_action( 'wp_ajax_nopriv_submit_review', 'panagea_ajax_submit_review' );
add_action( 'after_setup_theme', 'panagea_after_setup_theme' );
add_action( 'user_register', 'panagea_user_register' );
add_action( 'get_header', 'panagea_init_currency' );
add_filter( 'rwmb_google_maps_url', 'panagea_google_map_url' );
add_filter( 'post_type_link', 'panagea_update_rooms_url', 10, 2 );
add_filter( 'body_class', 'panagea_body_classes' );
add_action( 'login_form_register','panagea_register_form');
add_action( 'wp_login_failed', 'panagea_login_failed' );
add_filter( 'authenticate', 'panagea_authenticate', 1, 3);