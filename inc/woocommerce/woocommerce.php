<?php 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/*
 * Functions for WooCommerce Integration
 */

if ( is_admin() ) { 
	add_action( 'admin_init', 'panagea_compatible_with_woocommerce' );
} else { 
	add_action( 'init', 'panagea_compatible_with_woocommerce' );
}

/*
 * Check if Woocommerce Integration is enabled
 */

if ( ! function_exists( 'panagea_is_woocommerce_integration_enabled' ) ) {
	function panagea_is_woocommerce_integration_enabled() {

		if ( ! empty( panagea_get_opt( 'enable_woocommerce_integration' ) ) && class_exists( 'WooCommerce' ) ) {
			return true;
		} else { 
			return false;
		}
	}
}

if ( class_exists( 'WooCommerce' ) ) {
	add_action( 'init', 'panagea_woocommerce_init' );
	add_action( 'pre_get_posts','panagea_shop_filter_certain_cat' );
}

// Add actions/filters to make panagea compatible with WooCommerce
if ( ! function_exists( 'panagea_compatible_with_woocommerce' ) ) {
	function panagea_compatible_with_woocommerce() { 

		if ( panagea_is_woocommerce_integration_enabled() ) { 

			add_action( 'plugins_loaded', 'panagea_register_simple_hotel_tour_product_type' );
			
			/* ADD Order when customer checkout with WooCommerce */
			add_action( 'woocommerce_checkout_order_processed', 'panagea_add_new_booking_order', 15 );
			add_action( 'woocommerce_order_status_changed', 'panagea_woocommerce_payment_complete', 50, 4 );
			add_action( 'woocommerce_thankyou', 'panagea_woocommerce_process_payment_on_thankyou', 50 ); 
			
			add_filter( 'product_type_selector', 'panagea_add_custom_product_type' );
			add_filter( 'template_include', 'panagea_woo_disable_template_access' );

		}
	}
}

if ( ! function_exists( 'panagea_woocommerce_init' ) ) {
	function panagea_woocommerce_init() {

		if ( ! empty( panagea_get_opt(  'enable_woocommerce_integration' ) ) ) {
			// create necessary product category terms
			$product_cats = array(
					'hotel'			=> esc_html__( 'Hotels', 'panagea' ),
					'tour'			=> esc_html__( 'Tours', 'panagea' ),
					'restaurant'	=> esc_html__( 'restaurants', 'panagea' ),
				);
			foreach ( $product_cats as $slug => $name ) {
				if ( ! term_exists( $slug , 'product_cat' ) ) {
					panagea_woo_create_product_category( $slug, $name );
				}
			}

			add_filter( 'post_type_link', 'panagea_woo_update_product_link', 10, 4  );
		}
	}
}

/*
 * Create Woocommerce product category terms
 */
if ( ! function_exists( 'panagea_woo_create_product_category' ) ) {
	function panagea_woo_create_product_category( $term_slug, $term_name ) {
		wp_insert_term(
			$term_name,
			'product_cat', // the taxonomy
			array(
				'description'	=> esc_html__( 'Custom Category for WooCommerce integration', 'panagea' ),
				'slug'			=> $term_slug,
			)
		);
	}
}

/*
 * Return WooCommerce Cart Page URL
 */
if ( ! function_exists( 'panagea_get_woocommerce_cart_url' ) ) { 
	function panagea_get_woocommerce_cart_url() { 
		if ( panagea_is_woocommerce_integration_enabled() ) { 
			return wc_get_cart_url();
		}
		
		return '';
	}
}


/**
 * Register the Hotel product type after init
 */
if ( ! function_exists( 'panagea_register_simple_hotel_tour_product_type' ) ) { 
	function panagea_register_simple_hotel_tour_product_type() {

		class WC_Product_Hotel extends WC_Product {

			public function __construct( $product ) {
				$this->product_type = 'simple_hotel';
				parent::__construct( $product );
			}

		}

		class WC_Product_Tour extends WC_Product {

			public function __construct( $product ) {
				$this->product_type = 'simple_tour';
				parent::__construct( $product );
			}

		}

		class WC_Product_Restaurant extends WC_Product {

			public function __construct( $product ) {
				$this->product_type = 'simple_restaurant';
				parent::__construct( $product );
			}

		}

	}
}

/*
 * Add Hotel/Tour Booking Order but set as deposit not paid when checkout processed
 */
if ( ! function_exists( 'panagea_add_new_booking_order' ) ) { 
	function panagea_add_new_booking_order( $order_id ) { 
		global $wpdb;

		$order = new WC_Order( $order_id );
		$items = $order->get_items();
		$customer_id = $order->get_user_id(); 

		$order_info = array();
		$order_info['first_name'] = $order->get_billing_first_name();
		$order_info['last_name'] = $order->get_billing_last_name();
		$order_info['email'] = $order->get_billing_email();
		$order_info['phone'] = $order->get_billing_phone();
		$order_info['country'] = $order->get_billing_country();
		$order_info['address1'] = $order->get_billing_address_1();
		if ( $order->get_billing_address_2() ) { 
			$order_info['address2'] = $order->get_billing_address_2();
		} else { 
			$order_info['address2'] = '';
		}
		$order_info['city'] = $order->get_billing_city();
		$order_info['state'] = $order->get_billing_state();
		$order_info['zip'] = $order->get_billing_postcode();
		$order_info['special_requirements'] = $order->get_customer_note();

		foreach ( $items as $item ) {
			$flag_custom = false;
			$total_price = 0;
			$total_adults = 0;
			$total_kids = 0;
			
			$product_id = $item['product_id'];
			$hotel_tour_id = panagea_post_org_id( get_post_meta( $product_id, '_panagea_post_id', true ) );
			
			$total = get_post_meta( $product_id, '_panagea_total_price', true );
			if ( ! empty( $total ) && $total ) { 
				$total_price += $total;
			}

			$booking_info = get_post_meta( $product_id, '_panagea_booking_info' );

			if ( $hotel_tour_id ) { 
				if ( get_post_type( $hotel_tour_id ) == 'tour' ) { 
					$flag_custom = true;

					$deposit_rate = get_post_meta( $hotel_tour_id, '_tour_security_deposit', true );
					$booking_date = get_post_meta( $product_id, '_panagea_booking_date', true );
					$booking_date = date( 'Y-m-d', panagea_strtotime( $booking_date ) );
					$booking_time = get_post_meta( $product_id, '_panagea_booking_time', true );					
					$order_info['date_from'] = $booking_date;
					$total_adults += $booking_info[0]['adults'];
					$total_kids += $booking_info[0]['kids'];
				} else if ( get_post_type( $hotel_tour_id ) == 'hotel' ) { 
					$flag_custom = true;

					$deposit_rate = get_post_meta( $hotel_tour_id, '_hotel_security_deposit', true );
					$booking_date_from = get_post_meta( $product_id, '_panagea_booking_date_from', true );
					$booking_date_to = get_post_meta( $product_id, '_panagea_booking_date_to', true );

					$order_info['date_from'] = date( 'Y-m-d', panagea_strtotime( $booking_date_from ) );
					$order_info['date_to'] = date( 'Y-m-d', panagea_strtotime( $booking_date_to ) );

					$total_adults += $booking_info[0]['adults'];
					$total_kids += $booking_info[0]['kids'];
				} elseif ( get_post_type( $hotel_tour_id ) == 'restaurant' ) { 
					$flag_custom = true;

					$deposit_rate = get_post_meta( $hotel_tour_id, '_restaurant_security_deposit', true );
					$booking_date = get_post_meta( $product_id, '_panagea_booking_date', true );
					$booking_date = date( 'Y-m-d', panagea_strtotime( $booking_date ) );
					$booking_time = get_post_meta( $product_id, '_panagea_booking_time', true );					
					$order_info['date_from'] = $booking_date;
					$total_adults += $booking_info[0]['adults'];
				}
			}

			$sql = $wpdb->prepare( 'SELECT id FROM ' . PANAGEA_ORDER_TABLE . ' WHERE woo_product_id = %d', $product_id );
			$result = $wpdb->get_var( $sql );

			if ( $flag_custom && empty( $result ) ) { 

				$order_info['total_price'] = $total_price;
				$order_info['total_adults'] = $total_adults;
				$order_info['total_kids'] = $total_kids;
				$order_info['status'] = 'new';
				$order_info['deposit_paid'] = 0;

				$decimal_prec = ( ! empty( panagea_get_opt( 'decimal_prec' ) ) ) ? panagea_get_opt( 'decimal_prec' ) : 2;
				$order_info['deposit_price'] = round( $deposit_rate / 100 * $total_price, $decimal_prec );

				//$order_info['mail_sent'] = 1;
				$order_info['post_id'] = $hotel_tour_id;

				// Insert Booking Order into PANAGEA_ORDER_TABLE
				$latest_order_id = $wpdb->get_var( 'SELECT id FROM ' . PANAGEA_ORDER_TABLE . ' ORDER BY id DESC LIMIT 1' );
				$booking_no = mt_rand( 1000, 9999 );
				$booking_no .= $latest_order_id;
				$pin_code = mt_rand( 1000, 9999 );

				$order_info['booking_no'] = $booking_no;
				$order_info['pin_code'] = $pin_code;
				$order_info['currency_code'] = get_woocommerce_currency();
				$order_info['exchange_rate'] = 1;
				$order_info['created'] = date( 'Y-m-d H:i:s' );
				$order_info['post_type'] = get_post_type( $hotel_tour_id );
				$order_info['woo_product_id'] = $product_id;
				$order_info['woo_order_id'] = $order_id;

				if ( $wpdb->insert( PANAGEA_ORDER_TABLE, $order_info ) ) {

					$panagea_order_id = $wpdb->insert_id;

					if ( ! empty( $booking_info[0] ) ) {
						if ( get_post_type( $hotel_tour_id ) == 'tour' ) { 
							$tour_booking_info = array();
							$tour_booking_info['order_id'] = $panagea_order_id;
							$tour_booking_info['tour_id'] = $hotel_tour_id;
							$tour_booking_info['tour_date'] = $booking_date;
							$tour_booking_info['tour_time'] = $booking_time;
							$tour_booking_info['adults'] = $booking_info[0]['adults'];
							$tour_booking_info['kids'] = $booking_info[0]['kids'];
							$tour_booking_info['total_price'] = $booking_info[0]['total'];

							$wpdb->insert( PANAGEA_TOUR_BOOKINGS_TABLE, $tour_booking_info );
							//panagea_tour_generate_conf_mail( $panagea_order_id );
						} elseif ( get_post_type( $hotel_tour_id ) == 'restaurant' ) { 
							$restaurant_booking_info = array();
							$restaurant_booking_info['order_id'] = $panagea_order_id;
							$restaurant_booking_info['restaurant_id'] = $hotel_tour_id;
							$restaurant_booking_info['restaurant_date'] = $booking_date;
							$restaurant_booking_info['restaurant_time'] = $booking_time;
							$restaurant_booking_info['adults'] = $booking_info[0]['adults'];
							$restaurant_booking_info['kids'] = $booking_info[0]['kids'];
							$restaurant_booking_info['total_price'] = $booking_info[0]['total'];

							$wpdb->insert( PANAGEA_RESTAURANT_BOOKINGS_TABLE, $restaurant_booking_info );
							//panagea_restaurant_generate_conf_mail( $panagea_order_id );
						} else { 
							
							$room_booking_info = array();
							$room_booking_info['order_id'] = $panagea_order_id;
							$room_booking_info['hotel_id'] = $hotel_tour_id;
							$room_booking_info['room_type_id'] = $booking_info[0]['room_id'];
							$room_booking_info['rooms'] = $booking_info[0]['room_qty'];
							$room_booking_info['adults'] = $booking_info[0]['adults'];
							$room_booking_info['kids'] = $booking_info[0]['kids'];
							$room_booking_info['total_price'] = $booking_info[0]['total'];
							$room_booking_info['room_price'] = $booking_info[0]['total'];

							$wpdb->insert( PANAGEA_HOTEL_BOOKINGS_TABLE, $room_booking_info );
							//panagea_hotel_generate_conf_mail( $panagea_order_id );
						}
					}
				}
			}
		}
	}
}

/*
 * Set order as deposit paid when payment completed
 */
if ( ! function_exists( 'panagea_woocommerce_payment_complete' ) ) {
	function panagea_woocommerce_payment_complete( $order_id, $prev_status, $current_status, $original_order ) {
		global $wpdb;

		if ( empty( $original_order ) ) { 
			$order = new WC_Order( $order_id );
		} else { 
			$order = $original_order;
		}

		$items = $order->get_items();
		
		foreach ( $items as $item ) {
						
			$product_id = $item['product_id'];
			$hotel_tour_id = panagea_post_org_id( get_post_meta( $product_id, '_panagea_post_id', true ) );

			if ( $hotel_tour_id && ( get_post_type( $hotel_tour_id ) == 'tour' || get_post_type( $hotel_tour_id ) == 'hotel' || get_post_type( $hotel_tour_id ) == 'restaurant' ) ) {

				$new_data = array( 'woo_product_id' => $product_id );
				if ( ! empty( $original_order ) ) {
					if ( 'completed' == $current_status ) { 
						$new_data['deposit_paid'] = 1;
						$new_data['status'] = 'confirmed';
					} else if ( 'processing' == $current_status || 'pending' == $current_status ) { 
						$new_data['deposit_paid'] = 1;
						$new_data['status'] = 'new';
					}
				} else {
					$payment_method = get_post_meta( $order_id, '_payment_method', true );
					$new_data['status'] = 'new';
					if ( 'cheque' != $payment_method && 'cod' != $payment_method ) { 
						$new_data['deposit_paid'] = 1;
					}
				}

				$wpdb->update( PANAGEA_ORDER_TABLE, $new_data, array( 'woo_product_id' => $product_id ) );
				$sql = $wpdb->prepare( 'SELECT id FROM ' . PANAGEA_ORDER_TABLE . ' WHERE woo_product_id = %d', $product_id );
				$panagea_order_id = $wpdb->get_var( $sql );

				if ( get_post_type( $hotel_tour_id ) == 'tour' ) {
					panagea_tour_generate_conf_mail( $panagea_order_id );
				} elseif ( get_post_type( $hotel_tour_id ) == 'hotel' ) {
					panagea_hotel_generate_conf_mail( $panagea_order_id );
				} else {
					panagea_restaurant_generate_conf_mail( $panagea_order_id );
				}
			}
		}
	}
}

/*
 * on thankyou page after process payment
 */
if ( ! function_exists( 'panagea_woocommerce_process_payment_on_thankyou' ) ) { 
	function panagea_woocommerce_process_payment_on_thankyou( $order_id ) { 
		//panagea_woocommerce_payment_complete( $order_id, null, null, null );
	}
}

/**
 * Add to product type drop down.
 */
if ( ! function_exists( 'panagea_add_custom_product_type' ) ) { 
	function panagea_add_custom_product_type( $types ){
		$types[ 'simple_hotel' ] = esc_html__( 'Hotel', 'panagea' );
		$types[ 'simple_tour' ] = esc_html__( 'Tour', 'panagea' );
		$types[ 'simple_restaurant' ] = esc_html__( 'Restaurant', 'panagea' );
		return $types;
	}
}

/*
 * Disable generated product link and set it property link
 */
if ( ! function_exists( 'panagea_woo_update_product_link' ) ) {
	function panagea_woo_update_product_link( $post_link, $post ) {
		if ( $post->post_type === 'product' ) {
			$panagea_post_id = get_post_meta( $post->ID, '_panagea_post_id', true );
			if ( ! empty( $panagea_post_id ) ) {
				$post_link = get_permalink( $panagea_post_id );
			}
		}
		return $post_link;
	}
}

/*
 * disable direct access to product page templates.
 */
if ( ! function_exists( 'panagea_woo_disable_template_access' ) ) {
	function panagea_woo_disable_template_access( $template ) {
		if ( ( is_single() && get_post_type() == 'product' ) // product detail page
				|| is_tax( 'product_cat' ) // product category archive page
				|| is_tax( 'product_tag' ) // product tag archive page
				|| is_post_type_archive( 'product' ) // product post type archive page
				|| ( function_exists( 'wc_get_page_id' ) && is_page( wc_get_page_id( 'shop' ) ) ) ) // shop page
		{
			return locate_template( '404.php' );
		}
		return $template;
	}
}

/* Filter shop page query not to show beta products */
if ( ! function_exists( 'panagea_shop_filter_certain_cat' ) ) { 
    function panagea_shop_filter_certain_cat( $query ) {
        if ( !is_admin() && is_post_type_archive( 'product' ) && $query->is_main_query() ) {
           $query->set('tax_query', array(
                array(
                    'taxonomy'  => 'product_cat',
                    'field'     => 'slug',
                    'terms'     => array( 'hotel', 'tour', 'restaurant' ),
                    'operator'  => 'NOT IN'
                    )
                )
           );   
        }
    }
}