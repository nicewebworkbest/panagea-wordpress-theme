<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if ( ! class_exists( 'Panagea_Order' ) ) {
	class Panagea_Order {
		public $order_id = '';

		public function __construct() {
			$a = func_get_args(); 
			$i = func_num_args(); 
			if ( method_exists( $this, $f = '__construct' . $i ) ) { 
				call_user_func_array( array( $this, $f ), $a ); 
			} 
		}

		public function __construct1( $order_id ) {
			$this->order_id = $order_id;
		}

		public function __construct2( $booking_no, $pin_code ) {
			$this->order_id = $this->get_order_id( $booking_no, $pin_code );
		}


		public static function get_order_id( $booking_no, $pin_code ) {
			global $wpdb;

			$sql = $wpdb->prepare( 'SELECT panagea_order.id FROM ' . PANAGEA_ORDER_TABLE . ' AS panagea_order WHERE panagea_order.booking_no=%s AND panagea_order.pin_code=%s', $booking_no, $pin_code );
			$order_id = $wpdb->get_var( $sql );
			if ( empty( $order_id ) ) {
				return false;
			}

			return $order_id;
		}

		public function get_order_info() {
			global $wpdb;

			if ( empty( $this->order_id ) ) {
				return false;
			}

			$sql = $wpdb->prepare( 'SELECT panagea_order.* FROM ' . PANAGEA_ORDER_TABLE . ' AS panagea_order WHERE panagea_order.id=%s', $this->order_id );
			$order_data = $wpdb->get_row( $sql, ARRAY_A );
			if ( empty( $order_data ) ) {
				return false;
			}

			return $order_data;
		}

		public function get_rooms() {
			global $wpdb;

			if ( empty( $this->order_id ) ) {
				return false;
			}
			
			$sql = $wpdb->prepare( 'SELECT panagea_bookings.* FROM ' . PANAGEA_ORDER_TABLE . ' AS panagea_order 
											INNER JOIN ' . PANAGEA_HOTEL_BOOKINGS_TABLE . ' AS panagea_bookings ON panagea_bookings.order_id = panagea_order.id
											WHERE panagea_order.id=%s', $this->order_id );
			$hotel_data = $wpdb->get_results( $sql, ARRAY_A );
			if ( empty( $hotel_data ) ) {
				return false;
			}

			return $hotel_data;
		}

		public function get_tours() {
			global $wpdb;

			if ( empty( $this->order_id ) ) {
				return false;
			}

			$sql = $wpdb->prepare( 'SELECT panagea_bookings.* FROM ' . PANAGEA_ORDER_TABLE . ' AS panagea_order 
				INNER JOIN ' . PANAGEA_TOUR_BOOKINGS_TABLE . ' AS panagea_bookings ON panagea_bookings.order_id = panagea_order.id
				WHERE panagea_order.id=%s', $this->order_id );
			$tour_data = $wpdb->get_row( $sql, ARRAY_A );
			if ( empty( $tour_data ) ) {
				return false;
			}

			return $tour_data;
		}

		public function get_restaurants() {
			global $wpdb;

			if ( empty( $this->order_id ) ) {
				return false;
			}

			$sql = $wpdb->prepare( 'SELECT panagea_bookings.* FROM ' . PANAGEA_ORDER_TABLE . ' AS panagea_order 
				INNER JOIN ' . PANAGEA_RESTAURANT_BOOKINGS_TABLE . ' AS panagea_bookings ON panagea_bookings.order_id = panagea_order.id
				WHERE panagea_order.id=%s', $this->order_id );
			$restaurant_data = $wpdb->get_row( $sql, ARRAY_A );
			if ( empty( $restaurant_data ) ) {
				return false;
			}

			return $restaurant_data;
		}
	}
}