<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/*
 * add tour to woocommerce cart
 */
if ( ! function_exists( 'panagea_add_tour_to_woo_cart' ) ) {
	function panagea_add_tour_to_woo_cart() {
		check_ajax_referer( 'tour_add_cart', 'tour_add_cart_wpnonce' );
		if ( ! isset( $_POST['tour_add_cart_wpnonce'] ) || ! wp_verify_nonce( $_POST['tour_add_cart_wpnonce'], 'tour_add_cart' ) ) {
			print esc_html__( 'Sorry, your nonce did not verify.', 'panagea' );
			exit;
		}

		// validation
		if ( ! isset( $_POST['tour_id'] ) || ! isset( $_POST['date'] ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> esc_html__( 'Some validation error is occurred.', 'panagea' ) 
			) );
		}

		// init variables
		$tour_id = $_POST['tour_id'];
		$date = $_POST['date'];
		$time = ( ! empty( $_POST['time'] ) ) ? $_POST['time'] : '';
		$adults = ( isset( $_POST['adults'] ) ) ? $_POST['adults'] : 1;
		$kids = ( isset( $_POST['kids'] ) ) ? $_POST['kids'] : 0;

		$is_available = panagea_tour_check_availability( $tour_id, $date, $time, $adults, $kids );

		if ( true !== $is_available ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> $is_available,
			) );
		}

		$tour_product_id = panagea_create_tour_product( $tour_id, $date, $time, $adults, $kids ); 
		if ( ! $tour_product_id || is_wp_error( $tour_product_id ) ) { 
			wp_send_json( array( 
				'success' => 0, 
				'message' => esc_html__( 'Can not add Tour to Cart. Please try again later.', 'panagea' ) 
			) );
		}

		$cart = WC()->cart->get_cart();
		$in_cart = false;

		// check if product already in cart
		if ( count( $cart ) > 0 ) {
			foreach ( $cart as $cart_item_key => $values ) {
				$_product = $values['data'];

				if ( $_product->id == $tour_product_id ) {
					$in_cart = true;
					break;
				}
			}
		}

		if ( ! $in_cart ) { 
			WC()->cart->add_to_cart( $tour_product_id );
		}

		wp_send_json( array( 
			'success' => 1, 
			'message' => 'success' 
		) );
	}
}

/*
 * check tour availability and calculate price
 */
if ( ! function_exists( 'panagea_tour_check_price' ) ) {
	function panagea_tour_check_price() {
		check_ajax_referer( 'tour_add_cart', 'tour_add_cart_wpnonce' );
		if ( ! isset( $_POST['tour_add_cart_wpnonce'] ) || ! wp_verify_nonce( $_POST['tour_add_cart_wpnonce'], 'tour_add_cart' ) ) {
			print esc_html__( 'Sorry, your nonce did not verify.', 'panagea' );
			exit;
		}

		// validation
		if ( ! isset( $_POST['tour_id'] ) || ! isset( $_POST['date'] ) ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> esc_html__( 'Some validation error is occurred.', 'panagea' ) 
			) );
		}

		// init variables
		$tour_id = $_POST['tour_id'];
		$date = $_POST['date'];
		$time = ( ! empty( $_POST['time'] ) ) ? $_POST['time'] : '';
		$adults = ( isset( $_POST['adults'] ) ) ? $_POST['adults'] : 1;
		$kids = ( isset( $_POST['kids'] ) ) ? $_POST['kids'] : 0;

		$is_available = panagea_tour_check_availability( $tour_id, $date, $time, $adults, $kids );

		if ( true !== $is_available ) {
			wp_send_json( array( 
				'success'	=> 0, 
				'message'	=> $is_available,
			) );
		}

		$total_price = panagea_tour_calc_price( $tour_id, $date, $adults, $kids );
		$price_html = panagea_price( $total_price );
		wp_send_json( array( 
			'success' => 1, 
			'message' => esc_html__( 'Total price: ', 'panagea' ) .  $price_html,
		) );
	}
}