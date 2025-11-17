<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

require_once( PANAGEA_INC_DIR . '/frontend/tour/main.php');
require_once( PANAGEA_INC_DIR . '/frontend/hotel/main.php');
require_once( PANAGEA_INC_DIR . '/frontend/restaurant/main.php');


add_action( 'wp_ajax_add_to_wishlist', 'panagea_ajax_add_to_wishlist' );
add_action( 'wp_ajax_nopriv_add_to_wishlist', 'panagea_ajax_add_to_wishlist' );

/*
 * Handle Add to Wishlist Action on Detail Page
 */
if ( ! function_exists( 'panagea_ajax_add_to_wishlist' ) ) {
	function panagea_ajax_add_to_wishlist() {
		check_ajax_referer( 'panagea-ajax', 'security' );
		$result_json = array( 
			'success'	=> 0, 
			'result'	=> '' 
		);

		if ( ! is_user_logged_in() ) {
			$result_json['success'] = 0;
			$result_json['result'] = esc_html__( 'Please login to update your wishlist.', 'panagea' );

			wp_send_json( $result_json );
		}

		$user_id = get_current_user_id();
		$new_item_id = sanitize_text_field( panagea_post_org_id( $_POST['post_id'] ) );
		$wishlist = get_user_meta( $user_id, 'wishlist', true );

		if ( isset( $_POST['remove'] ) ) {
			//remove
			$wishlist = array_diff( $wishlist, array( $new_item_id ) );

			if ( update_user_meta( $user_id, 'wishlist', $wishlist ) ) {
				$result_json['success'] = 1;
				$result_json['result'] = esc_html__( 'This post has removed from your wishlist successfully.', 'panagea' );
			} else {
				$result_json['success'] = 0;
				$result_json['result'] = esc_html__( 'Sorry, An error occurred while update wishlist.', 'panagea' );
			}
		} else {
			//add
			if ( empty( $wishlist ) ) {
				$wishlist = array();
			}

			if ( ! in_array( $new_item_id, $wishlist) ) {
				array_push( $wishlist, $new_item_id );

				if ( update_user_meta( $user_id, 'wishlist', $wishlist ) ) {
					$result_json['success'] = 1;
					$result_json['result'] = esc_html__( 'This post has added to your wishlist successfully.', 'panagea' );
				} else {
					$result_json['success'] = 0;
					$result_json['result'] = esc_html__( 'Sorry, An error occurred while update wishlist.', 'panagea' );
				}
			} else {
				$result_json['success'] = 1;
				$result_json['result'] = esc_html__( 'Already exists in your wishlist.', 'panagea' );
			}
		}
		
		wp_send_json( $result_json );
	}
}

/*
 * Handle submit reviews ajax request
 */
if ( ! function_exists( 'panagea_ajax_submit_review' ) ) {
	function panagea_ajax_submit_review() {

		check_ajax_referer( 'post-' . $_POST['post_id'] );

		global $wpdb;
		$result_json = array( 'success' => 0, 'result' => '', 'title' => '' );
		if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( $_POST['_wpnonce'], 'post-' . $_POST['post_id'] ) ) {
			$result_json['success'] = 0;
			$result_json['result'] = esc_html__( 'Sorry, your nonce did not verify.', 'panagea' );
			wp_send_json( $result_json );
		}

		$fields = array( 'post_id', 'reviewer_name', 'reviewer_email', 'review_text', 'review_rating' );

		//validation
		$data = array();
		foreach( $fields as $field ) {
			$data[$field] = ( isset( $_POST[$field] ) ) ? sanitize_text_field( $_POST[$field] ) : '';
		}

		if ( ! empty( $data['post_id'] ) ) {
			$data['post_id'] = panagea_post_org_id( $data['post_id'] );
		}

		if ( empty( $data['post_id'] ) || empty( $data['reviewer_name'] ) || empty( $data['reviewer_email'] ) || empty( $data['review_rating'] ) ) {
			$result_json['success'] = 0;
			$result_json['result'] = esc_html__( 'Please input review field.', 'panagea' );
			wp_send_json( $result_json );	
		}

		$data['reviewer_ip'] = filter_input( INPUT_SERVER, 'REMOTE_ADDR' );
		$data['date'] = date( 'Y-m-d H:i:s' );
		$data['status'] = 'pending';

		if ( is_user_logged_in() ) {
			$data['user_id'] = get_current_user_id();
		}

		if ( ! $review_data = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . PANAGEA_REVIEWS_TABLE . ' WHERE reviewer_email=%s AND post_id=%d', $data['reviewer_email'], $data['post_id'] ), ARRAY_A ) ) {
			if ( $wpdb->insert( PANAGEA_REVIEWS_TABLE, $data ) ) {
				$result_json['success'] = 1;
				$result_json['result'] = esc_html__( 'Thank you! Your review has been submitted successfully.', 'panagea' );
			} else {
				$result_json['success'] = 0;
				$result_json['result'] = esc_html__( 'Sorry, An error occurred while add review. Please try again after a while.', 'panagea' );
			}
		} else {
			if ( $wpdb->update( PANAGEA_REVIEWS_TABLE, $data, array( 'reviewer_email' => $data['reviewer_email'], 'post_id' => $data['post_id'] ) ) ) {
				$result_json['success'] = 1;
				$result_json['result'] = esc_html__( 'Thank you! Your review has been submitted successfully.', 'panagea' );
				panagea_review_calculate_rating( $data['post_id'] );
			} else {
				$result_json['success'] = 0;
				$result_json['result'] = esc_html__( 'Sorry, An error occurred while add review. Please try again after a while.', 'panagea' );
			}
		}
		wp_send_json( $result_json );
	}
}