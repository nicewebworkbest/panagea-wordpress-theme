<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/*
 * check hotel availability and calculate price
 */
if ( ! function_exists( 'panagea_hotel_check_price' ) ) {
	function panagea_hotel_check_price() {
		check_ajax_referer( 'hotel_add_cart', 'hotel_add_cart_wpnonce' );

		if ( ! isset( $_POST['hotel_add_cart_wpnonce'] ) || ! wp_verify_nonce( $_POST['hotel_add_cart_wpnonce'], 'hotel_add_cart' ) ) {
			print esc_html__( 'Sorry, your nonce did not verify.', 'panagea' );
			exit;
		}

		// validation
		if ( ! isset( $_POST['hotel_id'] ) || ! isset( $_POST['date_from'] ) || ! isset( $_POST['date_to'] ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> esc_html__( 'Please select date.', 'panagea' ) 
			) );
		}
		if ( ! isset( $_POST['room_type_id'] ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> esc_html__( 'Please select room.', 'panagea' ) 
			) );	
		}

		// init variables
		$hotel_id = $_POST['hotel_id'];
		$date_from = $_POST['date_from'];
		$date_to = $_POST['date_to'];
		$room_type_id = $_POST['room_type_id'];
		$adults = ( isset( $_POST['adults'] ) ) ? $_POST['adults'] : 1;
		$kids = ( isset( $_POST['kids'] ) ) ? $_POST['kids'] : 0;

		$price_data = panagea_hotel_calc_room_price( $hotel_id, $room_type_id, $date_from, $date_to, $adults, $kids );
		if ( ! is_array( $price_data ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> $price_data,
			) );
		}

		wp_send_json( array( 
			'success'	=> 1, 
			'message'	=> '<span>' .esc_html__( 'Rooms:', 'panagea' ) . ' ' . $price_data['rooms'] . '</span><span>'. esc_html__( 'Price:', 'panagea' ) . ' ' . panagea_price( $price_data['total_price'] ) . '</span>',
		) );
	}
}

/*
 * add hotel to woocommerce cart
 */
if ( ! function_exists( 'panagea_add_hotel_to_woo_cart' ) ) {
	function panagea_add_hotel_to_woo_cart() {
		check_ajax_referer( 'hotel_add_cart', 'hotel_add_cart_wpnonce' );

		if ( ! isset( $_POST['hotel_add_cart_wpnonce'] ) || ! wp_verify_nonce( $_POST['hotel_add_cart_wpnonce'], 'hotel_add_cart' ) ) {
			print esc_html__( 'Sorry, your nonce did not verify.', 'panagea' );
			exit;
		}

		// validation
		if ( ! isset( $_POST['hotel_id'] ) || ! isset( $_POST['date_from'] ) || ! isset( $_POST['date_to'] ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> esc_html__( 'Please select date.', 'panagea' ) 
			) );
		}
		if ( ! isset( $_POST['room_type_id'] ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> esc_html__( 'Please select room.', 'panagea' ) 
			) );	
		}

		$hotel_id = $_POST['hotel_id'];
		$date_from = $_POST['date_from'];
		$date_to = $_POST['date_to'];
		$room_type_id = $_POST['room_type_id'];
		$adults = ( isset( $_POST['adults'] ) ) ? $_POST['adults'] : 1;
		$kids = ( isset( $_POST['kids'] ) ) ? $_POST['kids'] : 0;

		$price_data = panagea_hotel_calc_room_price( $hotel_id, $room_type_id, $date_from, $date_to, $adults, $kids );
		if ( ! is_array( $price_data ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> $price_data,
			) );
		}

		$hotel_product_id = panagea_create_hotel_product( $hotel_id, $date_from, $date_to, $room_type_id, $adults, $kids, $price_data['rooms'], $price_data['total_price'] );
		if ( ! $hotel_product_id || is_wp_error( $hotel_product_id ) ) { 
			wp_send_json( array( 
				'success' => 0, 
				'message' => esc_html__( 'Can not add hotel to Cart. Please try again later.', 'panagea' ) 
			) );
		}

		$cart = WC()->cart->get_cart();
		$in_cart = false;

		// check if product already in cart
		if ( count( $cart ) > 0 ) {
			foreach ( $cart as $cart_item_key => $values ) {
				$_product = $values['data'];

				if ( $_product->id == $hotel_product_id ) {
					$in_cart = true;
					break;
				}
			}
		}

		if ( ! $in_cart ) { 
			WC()->cart->add_to_cart( $hotel_product_id );
		}

		wp_send_json( array( 
			'success' => 1, 
			'message' => 'success' 
		) );
	}
}