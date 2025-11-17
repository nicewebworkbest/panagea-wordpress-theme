<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/*
 * add restaurant to woocommerce cart
 */
if ( ! function_exists( 'panagea_add_restaurant_to_woo_cart' ) ) {
	function panagea_add_restaurant_to_woo_cart() {
		check_ajax_referer( 'restaurant_add_cart', 'restaurant_add_cart_wpnonce' );

		if ( ! isset( $_POST['restaurant_add_cart_wpnonce'] ) || ! wp_verify_nonce( $_POST['restaurant_add_cart_wpnonce'], 'restaurant_add_cart' ) ) {
			print esc_html__( 'Sorry, your nonce did not verify.', 'panagea' );
			exit;
		}

		// validation
		if ( ! isset( $_POST['restaurant_id'] ) || ! isset( $_POST['date'] ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> esc_html__( 'Some validation error is occurred.', 'panagea' ) 
			) );
		}

		// init variables
		$restaurant_id = $_POST['restaurant_id'];
		$date = $_POST['date'];
		$time = ( ! empty( $_POST['time'] ) ) ? $_POST['time'] : '';
		$adults = ( isset( $_POST['adults'] ) ) ? $_POST['adults'] : 1;

		$is_available = panagea_restaurant_check_availability( $restaurant_id, $date, $time, $adults );

		if ( true !== $is_available ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> $is_available,
			) );
		}

		$restaurant_product_id = panagea_create_restaurant_product( $restaurant_id, $date, $time, $adults ); 
		if ( ! $restaurant_product_id || is_wp_error( $restaurant_product_id ) ) { 
			wp_send_json( array( 
				'success' => 0, 
				'message' => esc_html__( 'Can not add Restaurant to Cart. Please try again later.', 'panagea' ) 
			) );
		}

		$cart = WC()->cart->get_cart();
		$in_cart = false;

		// check if product already in cart
		if ( count( $cart ) > 0 ) {
			foreach ( $cart as $cart_item_key => $values ) {
				$_product = $values['data'];

				if ( $_product->id == $restaurant_product_id ) {
					$in_cart = true;
					break;
				}
			}
		}

		if ( ! $in_cart ) { 
			WC()->cart->add_to_cart( $restaurant_product_id );
		}

		wp_send_json( array( 
			'success' => 1, 
			'message' => 'success' 
		) );
	}
}

/*
 * check restaurant availability and calculate price
 */
if ( ! function_exists( 'panagea_restaurant_check_price' ) ) {
	function panagea_restaurant_check_price() {
		check_ajax_referer( 'restaurant_add_cart', 'restaurant_add_cart_wpnonce' );
		if ( ! isset( $_POST['restaurant_add_cart_wpnonce'] ) || ! wp_verify_nonce( $_POST['restaurant_add_cart_wpnonce'], 'restaurant_add_cart' ) ) {
			print esc_html__( 'Sorry, your nonce did not verify.', 'panagea' );
			exit;
		}

		// validation
		if ( ! isset( $_POST['restaurant_id'] ) || ! isset( $_POST['date'] ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> esc_html__( 'Some validation error is occurred.', 'panagea' ) 
			) );
		}

		// init variables
		$restaurant_id = $_POST['restaurant_id'];
		$date = $_POST['date'];
		$time = ( ! empty( $_POST['time'] ) ) ? $_POST['time'] : '';
		$adults = ( isset( $_POST['adults'] ) ) ? $_POST['adults'] : 1;
		
		$is_available = panagea_restaurant_check_availability( $restaurant_id, $date, $time, $adults );

		if ( true !== $is_available ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> $is_available,
			) );
		}

		$total_price = panagea_restaurant_calc_price( $restaurant_id, $date, $adults );
		$price_html = panagea_price( $total_price );
		wp_send_json( array( 
			'success' => 1, 
			'message' => esc_html__( 'Total price: ', 'panagea') .  $price_html,
		) );
	}
}