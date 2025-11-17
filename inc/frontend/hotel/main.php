<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

require_once( PANAGEA_INC_DIR . '/frontend/hotel/functions.php');
require_once( PANAGEA_INC_DIR . '/frontend/hotel/ajax.php');

add_action( 'wp_ajax_panagea_add_hotel_to_woo_cart', 'panagea_add_hotel_to_woo_cart' );
add_action( 'wp_ajax_nopriv_panagea_add_hotel_to_woo_cart', 'panagea_add_hotel_to_woo_cart' );

add_action( 'wp_ajax_panagea_hotel_check_price', 'panagea_hotel_check_price' );
add_action( 'wp_ajax_nopriv_panagea_hotel_check_price', 'panagea_hotel_check_price' );