<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if ( ! function_exists( 'panagea_get_restaurant_available_days' ) ) {
	function panagea_get_restaurant_available_days( $post_id ) {
		$monday_available = get_post_meta( $post_id, '_restaurant_monday_available', true );
		$tuesday_available = get_post_meta( $post_id, '_restaurant_tuesday_available', true );
		$wednesday_available = get_post_meta( $post_id, '_restaurant_wednesday_available', true );
		$thursday_available = get_post_meta( $post_id, '_restaurant_thursday_available', true );
		$friday_available = get_post_meta( $post_id, '_restaurant_friday_available', true );
		$saturday_available = get_post_meta( $post_id, '_restaurant_saturday_available', true );
		$sunday_available = get_post_meta( $post_id, '_restaurant_sunday_available', true );

		$restaurant_available_days = array();
		
		if ( ! empty( $monday_available ) ) {
			$restaurant_available_days[] = 1;
		}
		if ( ! empty( $tuesday_available ) ) {
			$restaurant_available_days[] = 2;
		}
		if ( ! empty( $wednesday_available ) ) {
			$restaurant_available_days[] = 3;
		}
		if ( ! empty( $thursday_available ) ) {
			$restaurant_available_days[] = 4;
		}
		if ( ! empty( $friday_available ) ) {
			$restaurant_available_days[] = 5;
		}
		if ( ! empty( $saturday_available ) ) {
			$restaurant_available_days[] = 6;
		}
		if ( ! empty( $sunday_available ) ) {
			$restaurant_available_days[] = 0;
		}

		return $restaurant_available_days;
	}
}

if ( ! function_exists( 'panagea_restaurant_check_availability' ) ) {
	function panagea_restaurant_check_availability( $post_id, $date, $time = '', $adults = 1 ) {
		// validation
		
		if ( empty( $post_id ) || 'restaurant' != get_post_type( $post_id )  ) {
			return false;
		}

		$max_people =  get_post_meta( $post_id, '_restaurant_max_people', true );
		if ( empty( $max_people ) ) {
			return true; // max people empty means no limit
		}

		$is_repeated =  get_post_meta( $post_id, '_restaurant_repeated', true );
		$restaurant_start_date = get_post_meta( $post_id, '_restaurant_start_date', true );
		$restaurant_end_date = get_post_meta( $post_id, '_restaurant_end_date', true );

		$restaurant_date = get_post_meta( $post_id, '_restaurant_date', true );
	
		if ( empty( $is_repeated ) ) {
			if ( panagea_strtotime( $restaurant_date ) != panagea_strtotime( $date ) ) {
				return esc_html__( 'Sold Out', 'panagea' );
			}
		}
		if ( ! empty( $is_repeated ) ) {
			if ( ( panagea_strtotime( $date ) < panagea_strtotime( $restaurant_start_date ) ) || ( ! empty( $restaurant_end_date ) && ( panagea_strtotime( $date ) > panagea_strtotime( $restaurant_end_date ) ) ) ) {
				return esc_html__( 'Sold Out', 'panagea' );
			}
			if ( ! in_array( date( 'w', panagea_strtotime( $date ) ), panagea_get_restaurant_available_days( $post_id ) ) ) {
				return esc_html__( 'Sold Out', 'panagea' );
			}
		}

		$post_id = esc_sql( panagea_restaurant_org_id( $post_id ) );
		
		global $wpdb;
		$where = "1=1";
		$where .= " AND restaurant_id=%d";
		$where .= " AND restaurant_date=%s";
		$where = $wpdb->prepare( $where, $post_id, date( 'Y-m-d', panagea_strtotime( $date ) ) );
		if ( ! empty( $time ) ) {
			$where .= $wpdb->prepare( "AND restaurant_time=%s", $time );
		}
		$sql = "SELECT SUM(adults) FROM " . PANAGEA_RESTAURANT_BOOKINGS_TABLE . " WHERE $where";
		$booked_count = $wpdb->get_var( $sql );
		if ( $booked_count + $adults <= $max_people ) {
			return true;
		} elseif ( $booked_count >= $max_people ) {
			return esc_html__( 'Sold Out', 'panagea' );
		} else {
			return sprintf( esc_html__( 'Exceed Persons. Only %d persons available', 'panagea' ), $max_people - $booked_count );
		}
	}
}

/*
 * create product for selected Restaurant
 */
if ( ! function_exists( 'panagea_create_restaurant_product' ) ) { 
	function panagea_create_restaurant_product( $restaurant_id, $date, $time, $adults ) { 
		$deposit_rate = get_post_meta( $restaurant_id, '_restaurant_security_deposit', true );
		$deposit_rate = empty( $deposit_rate ) ? 0 : $deposit_rate;
		$uid = $restaurant_id . $date . $time;

		$restaurant_product = array(
			'post_title'     => get_the_title( $restaurant_id ),
			'post_content'   => '',
			'post_status'    => 'publish',
			'post_type'      => 'product',
			'comment_status' => 'closed'
		);

		//Create Restaurant Product
		$restaurant_product_id = wp_insert_post( $restaurant_product );

		if( $restaurant_product_id ) { 
			$attach_id = get_post_meta( $restaurant_id, "_thumbnail_id", true );
			update_post_meta( $restaurant_product_id, '_thumbnail_id', $attach_id );

			wp_set_object_terms( $restaurant_product_id, 'restaurant', 'product_cat' );
			wp_set_object_terms( $restaurant_product_id, 'simple_restaurant', 'product_type' );

			$default_attributes = array();
			update_post_meta( $restaurant_product_id, '_sku', 'sku' . $uid );
			update_post_meta( $restaurant_product_id, '_stock_status', 'instock' );
			update_post_meta( $restaurant_product_id, '_visibility', 'visible' );
			update_post_meta( $restaurant_product_id, '_virtual', 'yes');
			update_post_meta( $restaurant_product_id, '_default_attributes', $default_attributes );
			update_post_meta( $restaurant_product_id, '_manage_stock', 'no' );
			update_post_meta( $restaurant_product_id, '_backorders', 'no' );

			$total_price = panagea_restaurant_calc_price( $restaurant_id, $date, $adults );

			$booking_price  = $total_price * $deposit_rate / 100;
			update_post_meta( $restaurant_product_id, '_regular_price', $booking_price );
			update_post_meta( $restaurant_product_id, '_sale_price', $booking_price );
			update_post_meta( $restaurant_product_id, '_price', $booking_price );

			update_post_meta( $restaurant_product_id, '_panagea_post_id', $restaurant_id );
			update_post_meta( $restaurant_product_id, '_panagea_booking_date', $date );
			update_post_meta( $restaurant_product_id, '_panagea_booking_time', $time );
			update_post_meta( $restaurant_product_id, '_panagea_total_price', $total_price );

			$booking_info = array();
			$booking_info['restaurant_id'] = $restaurant_id;
			$booking_info['adults'] = $adults;
			$booking_info['total'] = $total_price;

			update_post_meta( $restaurant_product_id, '_panagea_booking_info', $booking_info );

		}

		return $restaurant_product_id;
	}
}

/*
 * calculate restaurant price
 */
if ( ! function_exists( 'panagea_restaurant_calc_price' ) ) {
	function panagea_restaurant_calc_price( $post_id, $date = '', $adults = 1 ) {
		
		$is_repeated =  get_post_meta( $post_id, '_restaurant_repeated', true );
		if ( ! empty( $is_repeated ) ) {
			$weekly_price = panagea_restaurant_get_price_per_day( $post_id );
			$day = date( 'w', panagea_strtotime( $date ) );
			$person_price = $weekly_price[$day];
		} else {
			$person_price = get_post_meta( $post_id, '_restaurant_price', true );
		}

		if ( empty( $person_price ) ) {
			$person_price = 0;
		}

		$total = $person_price * $adults;	
		return $total;
	}
}

/*
 * get restaurant price array for week 
 */
if ( ! function_exists( 'panagea_restaurant_get_price_per_day' ) ) {
	function panagea_restaurant_get_price_per_day( $post_id ) {

		$prices = array();
		
		$person_price = get_post_meta( $post_id, '_restaurant_price', true );
		if ( empty( $person_price ) ) {
			$person_price = 0;
		}

		$prices[0] = get_post_meta( $post_id, '_restaurant_sunday_price', true );
		if ( empty( $prices[0] ) ) {
			$prices[0] = $person_price;
		}
		$prices[1] = get_post_meta( $post_id, '_restaurant_monday_price', true );
		if ( empty( $prices[1] ) ) {
			$prices[1] = $person_price;
		}
		$prices[2] = get_post_meta( $post_id, '_restaurant_tuesday_price', true );
		if ( empty( $prices[2] ) ) {
			$prices[2] = $person_price;
		}
		$prices[3] = get_post_meta( $post_id, '_restaurant_wednesday_price', true );
		if ( empty( $prices[3] ) ) {
			$prices[3] = $person_price;
		}
		$prices[4] = get_post_meta( $post_id, '_restaurant_thursday_price', true );
		if ( empty( $prices[4] ) ) {
			$prices[4] = $person_price;
		}
		$prices[5] = get_post_meta( $post_id, '_restaurant_friday_price', true );
		if ( empty( $prices[5] ) ) {
			$prices[5] = $person_price;
		}
		$prices[6] = get_post_meta( $post_id, '_restaurant_saturday_price', true );
		if ( empty( $prices[6] ) ) {
			$prices[6] = $person_price;
		}

		return $prices;
	}
}

if ( ! function_exists( 'panagea_restaurant_map_marker' ) ) {
	function panagea_restaurant_map_marker() {
		if ( ! empty( panagea_get_opt( 'restaurant_map_marker_img' ) ) && ! empty( panagea_get_opt( 'restaurant_map_marker_img', 'url' ) ) ) {
			return panagea_get_opt( 'restaurant_map_marker_img', 'url' );
		}

		return PANAGEA_IMAGE_URL . "/pins/marker.png";		
	}
}

if ( ! function_exists( 'panagea_restaurant_get_search_result' ) ) {
	function panagea_restaurant_get_search_result( $args ) {
		global $wpdb;

		$s = '';
		$restaurant_type = array();
		$district = array();
		$rating_filter = array();
		$order_by = '';
		$order = '';

		extract( $args );

		$tbl_posts = esc_sql( $wpdb->posts );
		$tbl_postmeta = esc_sql( $wpdb->postmeta );
		$tbl_terms = esc_sql( $wpdb->prefix . 'terms' );
		$tbl_term_taxonomy = esc_sql( $wpdb->prefix . 'term_taxonomy' );
		$tbl_term_relationships = esc_sql( $wpdb->prefix . 'term_relationships' );
		$tbl_icl_translations = esc_sql( $wpdb->prefix . 'icl_translations' );
		$temp_tbl_name = panagea_get_temp_table_name();

		$sql = "SELECT DISTINCT post_s1.ID AS restaurant_id 
					FROM {$tbl_posts} AS post_s1 
					WHERE (post_s1.post_status = 'publish') AND (post_s1.post_type = 'restaurant')";

		if ( ! empty( $s ) ) {
			$sql .= " AND ( (post_s1.post_title LIKE '%{$s}%') OR (post_s1.post_content LIKE '%{$s}%') )";
		}

		// if wpml is enabled do search by default language post
		if ( defined( 'ICL_LANGUAGE_CODE' ) && ( panagea_get_lang_count() > 1 ) ) {
			$sql = "SELECT DISTINCT it2.element_id AS restaurant_id FROM ({$sql}) AS t0
						INNER JOIN {$tbl_icl_translations} it1 ON (it1.element_type = 'post_restaurant') AND it1.element_id = t0.restaurant_id
						INNER JOIN {$tbl_icl_translations} it2 ON (it2.element_type = 'post_restaurant') AND it2.language_code='" . ICL_LANGUAGE_CODE . "' AND it2.trid = it1.trid ";
		}

		$sql = "CREATE TEMPORARY TABLE IF NOT EXISTS {$temp_tbl_name} AS " . $sql;
		$wpdb->query( $sql );

		$sql = " FROM {$temp_tbl_name} as t1
				INNER JOIN {$tbl_posts} post_s1 ON (t1.restaurant_id = post_s1.ID) AND (post_s1.post_status = 'publish') AND (post_s1.post_type = 'restaurant')";
		$where = ' WHERE 1=1';

		// restaurant_type filter
		if ( ! empty( $restaurant_type ) && trim( implode( '', $restaurant_type ) ) != "" ) {
			$sql .= " INNER JOIN {$tbl_term_relationships} AS tr ON tr.object_id = post_s1.ID 
					INNER JOIN {$tbl_term_taxonomy} AS tt ON tt.term_taxonomy_id = tr.term_taxonomy_id";
			$where .= " AND tt.taxonomy = 'restaurant_type' AND tt.term_id IN (" . esc_sql( implode( ',', $restaurant_type ) ) . ")";
		}

		// district filter
		if ( ! empty( $district ) && trim( implode( '', $district ) ) != "" ) {
			$sql .= " INNER JOIN {$tbl_term_relationships} AS tr1 ON tr1.object_id = post_s1.ID 
					INNER JOIN {$tbl_term_taxonomy} AS tt1 ON tt1.term_taxonomy_id = tr1.term_taxonomy_id";
			$where .= " AND tt1.taxonomy = 'district' AND tt1.term_id IN (" . esc_sql( implode( ',', $district ) ) . ")";
		}

		// review filter
		if ( ! empty( $rating_filter ) && trim( implode( '', $rating_filter ) ) != "" ) {
			$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_rating ON post_s1.ID = meta_rating.post_id AND meta_rating.meta_key = '_review'";
			$where .= " AND round( cast( IFNULL( meta_rating.meta_value, 0 ) AS decimal(2,0) ) ) IN ( " . esc_sql( implode( ',', $rating_filter ) ) . " )";
		}

		$sql .= $where;
		$count_sql = "SELECT COUNT(DISTINCT t1.restaurant_id)" . $sql;
		$count = $wpdb->get_var( $count_sql );

		$main_sql = "SELECT DISTINCT t1.restaurant_id AS restaurant_id" . $sql;
		$ids = $wpdb->get_results( $main_sql, ARRAY_A );

		return array( 'count' => $count, 'ids' => $ids );
	}
}

if ( ! function_exists( 'panagea_restaurant_get_search_result_count' ) ) {
	function panagea_restaurant_get_search_result_count( $args ) {
		global $wpdb;

		$restaurant_type = array();
		$district = array();
		$rating_filter = array();
		extract( $args );

		$tbl_posts = esc_sql( $wpdb->posts );
		$tbl_postmeta = esc_sql( $wpdb->postmeta );
		$tbl_terms = esc_sql( $wpdb->prefix . 'terms' );
		$tbl_term_taxonomy = esc_sql( $wpdb->prefix . 'term_taxonomy' );
		$tbl_term_relationships = esc_sql( $wpdb->prefix . 'term_relationships' );
		$temp_tbl_name = panagea_get_temp_table_name();
		$result = array();

		if ( $by == 'restaurant_type' ) {

			$sql = "SELECT tt.term_id as restaurant_type, COUNT(*) AS counts FROM {$temp_tbl_name} AS t1  
					INNER JOIN {$tbl_posts} post_s1 ON (t1.restaurant_id = post_s1.ID) AND (post_s1.post_status = 'publish') AND (post_s1.post_type = 'restaurant')
					INNER JOIN {$tbl_term_relationships} AS tr ON tr.object_id = t1.restaurant_id 
					INNER JOIN {$tbl_term_taxonomy} AS tt ON tt.term_taxonomy_id = tr.term_taxonomy_id";
			$where = " WHERE 1=1 AND tt.taxonomy = 'restaurant_type'";

			if ( ! empty( $rating_filter ) && trim( implode( '', $rating_filter ) ) != "" ) {
				$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_rating ON t1.restaurant_id = meta_rating.post_id AND meta_rating.meta_key = '_review'";
				$where .= " AND cast( IFNULL( meta_rating.meta_value, 0 ) AS decimal(2,0) ) IN ( " . esc_sql( implode( ',', $rating_filter) ) . " )";
			}

			if ( ! empty( $district ) && trim( implode( '', $district ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr1 
						INNER JOIN {$tbl_term_taxonomy} AS tt1 ON ( tr1.term_taxonomy_id= tt1.term_taxonomy_id )
						WHERE tt1.taxonomy = 'district' AND tt1.term_id IN (" . esc_sql( implode( ',', $district ) ) . ") AND tr1.object_id = t1.restaurant_id ) = " . count( $district ) . ")";
			}

			$sql .= $where . " GROUP BY tt.term_id";

			$result = $wpdb->get_results( $sql, ARRAY_A );

			$keys = array_map(
						function( $a ) { 
							return $a['restaurant_type'];
						},
						$result );

			$values = array_map(
						function( $a ) {
							return $a['counts'];
						},
						$result );
			$result = array_combine( $keys , $values );

		} elseif ( $by == 'district' ) {

			$sql = "SELECT tt.term_id as district, COUNT(*) AS counts FROM {$temp_tbl_name} AS t1  
					INNER JOIN {$tbl_posts} post_s1 ON (t1.restaurant_id = post_s1.ID) AND (post_s1.post_status = 'publish') AND (post_s1.post_type = 'restaurant')
					INNER JOIN {$tbl_term_relationships} AS tr ON tr.object_id = t1.restaurant_id 
					INNER JOIN {$tbl_term_taxonomy} AS tt ON tt.term_taxonomy_id = tr.term_taxonomy_id";
			$where = " WHERE 1=1 AND tt.taxonomy = 'district'";

			if ( ! empty( $rating_filter ) && trim( implode( '', $rating_filter ) ) != "" ) {
				$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_rating ON t1.restaurant_id = meta_rating.post_id AND meta_rating.meta_key = '_review'";
				$where .= " AND cast( IFNULL( meta_rating.meta_value, 0 ) AS decimal(2,0) ) IN ( " . esc_sql( implode( ',', $rating_filter) ) . " )";
			}

			if ( ! empty( $restaurant_type ) && trim( implode( '', $restaurant_type ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr1 
						INNER JOIN {$tbl_term_taxonomy} AS tt1 ON ( tr1.term_taxonomy_id= tt1.term_taxonomy_id )
						WHERE tt1.taxonomy = 'restaurant_type' AND tt1.term_id IN (" . esc_sql( implode( ',', $restaurant_type ) ) . ") AND tr1.object_id = t1.restaurant_id ) = " . count( $restaurant_type ) . ")";
			}

			$sql .= $where . " GROUP BY tt.term_id";

			$result = $wpdb->get_results( $sql, ARRAY_A );

			$keys = array_map(
						function( $a ) {
							return $a['district'];
						},
						$result );
			$values = array_map(
						function( $a ) {
							return $a['counts'];
						},
						$result );

			$result = array_combine( $keys , $values );

		} elseif ( $by == 'rating_filter' ) {

			$sql = "SELECT meta_rating_values.rating, COUNT(*) AS counts FROM {$temp_tbl_name} AS t1
			  		INNER JOIN {$tbl_posts} post_s1 ON (t1.restaurant_id = post_s1.ID) AND (post_s1.post_status = 'publish') AND (post_s1.post_type = 'restaurant')
			  		LEFT JOIN {$tbl_postmeta} AS meta_rating ON t1.restaurant_id = meta_rating.post_id AND meta_rating.meta_key = '_review'
			  		LEFT JOIN ( SELECT 0 AS rating UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10) AS meta_rating_values
			  		ON cast( IFNULL( meta_rating.meta_value, 0 ) AS decimal(2,0) ) = meta_rating_values.rating";
			$where = " WHERE 1=1 ";

			if ( ! empty( $restaurant_type ) && trim( implode( '', $restaurant_type ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr1 
						INNER JOIN {$tbl_term_taxonomy} AS tt1 ON ( tr1.term_taxonomy_id= tt1.term_taxonomy_id )
						WHERE tt1.taxonomy = 'restaurant_type' AND tt1.term_id IN (" . esc_sql( implode( ',', $restaurant_type ) ) . ") AND tr1.object_id = t1.restaurant_id ) = " . count( $restaurant_type ) . ")";
			}

			if ( ! empty( $district ) && trim( implode( '', $district ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr2 
						INNER JOIN {$tbl_term_taxonomy} AS tt2 ON ( tr2.term_taxonomy_id= tt2.term_taxonomy_id )
						WHERE tt2.taxonomy = 'district' AND tt2.term_id IN (" . esc_sql( implode( ',', $district ) ) . ") AND tr2.object_id = t1.restaurant_id ) = " . count( $district ) . ")";
			}

			$sql .= $where . " GROUP BY meta_rating_values.rating";

			$result = $wpdb->get_results( $sql, ARRAY_A );

			$keys = array_map(
						function( $a ) {
							return $a['rating'];
						},
						$result );
			$values = array_map(
						function( $a ) {
							return $a['counts'];
						},
						$result );

			$result = array_combine( $keys , $values );
		}

		return $result;
	}
}

/*
 * Get restaurants from ids
 */
if ( ! function_exists( 'panagea_restaurant_get_restaurants_from_id' ) ) {
	function panagea_restaurant_get_restaurants_from_id( $ids ) {
		if ( ! is_array( $ids ) ) {
			return false;
		}

		$results = array();
		foreach( $ids as $id ) {
			$result = get_post( $id );
			if ( ! empty( $result ) && ! is_wp_error( $result ) ) {
				if ( $result->post_type == 'restaurant' ) {
					$results[] = $result;
				}
			}
		}
		return $results;
	}
}

/*
 * Get special( latest, featured or popular ) restaurants and return data
 */
if ( ! function_exists( 'panagea_restaurant_get_special_restaurants' ) ) {
	function panagea_restaurant_get_special_restaurants( $type = 'latest', $count = 4, $exclude_ids, $restaurant_type = array(), $district = array() ) {
		$args = array(
				'post_type'			=> 'restaurant',
				'suppress_filters'	=> 0,
				'posts_per_page'	=> $count,
				'post_status'		=> 'publish',
			);

		if ( ! empty( $exclude_ids ) ) {
			$args['post__not_in'] = $exclude_ids;
		}

		if ( ! empty( $restaurant_type ) ) {
			if ( is_numeric( $restaurant_type[0] ) ) {
				$args['tax_query'] = array(
						array(
							'taxonomy'	=> 'restaurant_type',
							'field'		=> 'term_id',
							'terms'		=> $restaurant_type
							)
					);
			} else {
				$args['tax_query'] = array(
						array(
							'taxonomy'	=> 'restaurant_type',
							'field'		=> 'name',
							'terms'		=> $restaurant_type
							)
					);
			}
		}

		if ( ! empty( $district ) ) {
			if ( is_numeric( $district[0] ) ) {
				$args['tax_query'] = array(
						array(
							'taxonomy'	=> 'district',
							'field'		=> 'term_id',
							'terms'		=> $district
							)
					);
			} else {
				$args['tax_query'] = array(
						array(
							'taxonomy'	=> 'district',
							'field'		=> 'name',
							'terms'		=> $district
							)
					);
			}
		}

		if ( $type == 'featured'  ) {
			$args = array_merge( $args, array(
				'orderby'		=> 'rand',
				'meta_key'		=> '_restaurant_featured',
				'meta_value'	=> '1',
			) );
		} elseif ( $type == 'popular'  ) {
			$args = array_merge( $args, array(
				'orderby'		=> 'rand',
				'meta_key'		=> '_restaurant_popular',
				'meta_value'	=> '1',
			) );
		} else {
			$args = array_merge( $args, array(
				'orderby'	=> 'post_date',
				'order'		=> 'DESC',
			) );
		}

		return get_posts( $args );
		
	}
}

/*
 * send booking confirmation email function
 */
if ( ! function_exists( 'panagea_restaurant_generate_conf_mail' ) ) {
	function panagea_restaurant_generate_conf_mail( $order_id ) {
		global $wpdb;
		
		$order = new Panagea_Order( $order_id );
		$order_data = $order->get_order_info();
		
		if ( empty( $order_data ) || ! function_exists( 'panagea_send_mail' ) ) {
			return false;
		}
			
		// server variables
		$admin_email = get_option( 'admin_email' );
		$home_url = esc_url( home_url( '/' ) );
		$site_name = filter_input( INPUT_SERVER, 'SERVER_NAME' );
		$logo_url = esc_url( panagea_logo_url() );
		$order_data['restaurant_id'] = panagea_restaurant_clang_id( $order_data['post_id'] );

		// restaurant info
		$restaurant_name = get_the_title( $order_data['restaurant_id'] );
		if ( ! empty( $order_data['date_from'] ) && '0000-00-00' != $order_data['date_from'] ) {
			$restaurant_name .= ' - ' . date_i18n( 'j F Y', strtotime( $order_data['date_from'] ) );
		}
		$restaurant_url = esc_url( panagea_get_permalink_clang( $order_data['restaurant_id'] ) );
		$restaurant_thumbnail = get_the_post_thumbnail( $order_data['restaurant_id'], 'medium' );
		$restaurant_address = get_post_meta( $order_data['restaurant_id'], '_restaurant_address', true );
		$restaurant_email = get_post_meta( $order_data['restaurant_id'], '_restaurant_email', true );
		$restaurant_phone = get_post_meta( $order_data['restaurant_id'], '_restaurant_phone', true );

		// booking info
		$booking_date = date_i18n( 'j F Y', strtotime( $order_data['date_from'] ) );
		$booking_data = $order->get_restaurants();
		$booking_time = $booking_data['restaurant_time'];

		$booking_adults = $order_data['total_adults'];
		$booking_kids = $order_data['total_kids'];
		$booking_total_price = esc_html( panagea_price( $order_data['total_price'] * $order_data['exchange_rate'], "", $order_data['currency_code'], 0 ) );
		$booking_deposit_price = esc_html( $order_data['deposit_price'] . $order_data['currency_code'] );
		$booking_deposit_paid = esc_html( empty( $order_data['deposit_paid'] ) ? 'No' : 'Yes' );
		$booking_no = $order_data['booking_no'];
		$booking_pincode = $order_data['pin_code'];

		// customer info
		$customer_first_name = $order_data['first_name'];
		$customer_last_name = $order_data['last_name'];
		$customer_email = $order_data['email'];
		$customer_country_code = $order_data['country'];
		$customer_phone = $order_data['phone'];
		$customer_address1 = $order_data['address1'];
		$customer_address2 = $order_data['address2'];
		$customer_city = $order_data['city'];
		$customer_zip = $order_data['zip'];
		$customer_country = $order_data['country'];
		$customer_special_requirements = $order_data['special_requirements'];

		$variables = array( 'home_url',
							'site_name',
							'logo_url',
							'restaurant_name',
							'restaurant_url',
							'restaurant_thumbnail',
							'restaurant_address',
							'restaurant_email',
							'restaurant_phone',
							'booking_no',
							'booking_pincode',
							'booking_date',
							'booking_time',
							'booking_adults',
							'booking_kids',
							'booking_total_price',
							'booking_deposit_paid',
							'booking_deposit_price',
							'customer_first_name',
							'customer_last_name',
							'customer_email',
							'customer_country_code',
							'customer_phone',
							'customer_address1',
							'customer_address2',
							'customer_city',
							'customer_zip',
							'customer_country',
							'customer_special_requirements',
						);

		if ( empty( $subject ) ) {
			$subject = empty( panagea_get_opt( 'restaurant_confirm_email_subject' ) ) ? 'Booking Confirmation Email Subject' : panagea_get_opt( 'restaurant_confirm_email_subject' );
		}

		if ( empty( $description ) ) {
			$description = empty( panagea_get_opt( 'restaurant_confirm_email_description' ) ) ? 'Booking Confirmation Email Description' : panagea_get_opt( 'restaurant_confirm_email_description' );
		}

		foreach ( $variables as $variable ) {
			$subject = str_replace( "[" . $variable . "]", $$variable, $subject );
			$description = str_replace( "[" . $variable . "]", $$variable, $description );
		}

		/* mailing function to customer */
		if ( ! empty( panagea_get_opt( 'restaurant_booked_notify_customer' ) ) ) {
		$mail_sent = panagea_send_mail( $site_name, $admin_email, $customer_email, $subject, $description );
		}		

		/* mailing function to admin */
		if ( ! empty( panagea_get_opt( 'restaurant_booked_notify_admin' ) ) ) {
			$subject = empty( panagea_get_opt( 'restaurant_admin_email_subject' ) ) ? 'You received a booking' : panagea_get_opt( 'restaurant_admin_email_subject' );
			$description = empty( panagea_get_opt( 'restaurant_admin_email_description' ) ) ? 'Booking Details' : panagea_get_opt( 'restaurant_admin_email_description' );

			foreach ( $variables as $variable ) {
				$subject = str_replace( "[" . $variable . "]", $$variable, $subject );
				$description = str_replace( "[" . $variable . "]", $$variable, $description );
			}

			panagea_send_mail( $site_name, $admin_email, $admin_email, $subject, $description );
		}

		/* mailing function to business owner */
		if ( ! empty( panagea_get_opt( 'restaurant_booked_notify_bowner' ) ) ) {
			$subject = empty( panagea_get_opt( 'restaurant_bowner_email_subject' ) ) ? 'You received a booking' : panagea_get_opt( 'restaurant_bowner_email_subject' );
			$description = empty( panagea_get_opt( 'restaurant_bowner_email_description' ) ) ? 'Booking Details' : panagea_get_opt( 'restaurant_bowner_email_description' );

			$bowner_address = '';
			if ( ! empty( $restaurant_email ) ) {
				$bowner_address = $restaurant_email;
			} else {
				$post_author_id = get_post_field( 'post_author', $order_data['restaurant_id'] );
				$bowner = get_user_by( 'id', $post_author_id );
				if ( ! empty( $bowner ) ) {
					$bowner_address = $bowner->user_email;
				}
			}

			foreach ( $variables as $variable ) {
				$subject = str_replace( "[" . $variable . "]", $$variable, $subject );
				$description = str_replace( "[" . $variable . "]", $$variable, $description );
			}

			if ( ! empty( $bowner_address ) ) {
				panagea_send_mail( $site_name, $admin_email, $bowner_address, $subject, $description );
			}
		}
		return true;
		
	}
}