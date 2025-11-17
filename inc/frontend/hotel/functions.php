<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if ( ! function_exists( 'panagea_hotel_map_marker' ) ) {
	function panagea_hotel_map_marker() {
		if ( ! empty( panagea_get_opt( 'hotel_map_marker_img' ) ) && ! empty( panagea_get_opt( 'hotel_map_marker_img', 'url' ) ) ) {
			return panagea_get_opt( 'hotel_map_marker_img', 'url' );
		}

		return PANAGEA_IMAGE_URL . "/pins/marker.png";		
	}
}

if ( ! function_exists( 'panagea_hotel_calc_room_price' ) ) {
	function panagea_hotel_calc_room_price( $hotel_id, $room_type_id, $from_date, $to_date, $adults = 1, $kids = 0 ) {
		global $wpdb;

		$hotel_id = panagea_hotel_org_id( $hotel_id );
		$room_type_id = panagea_room_org_id( $room_type_id );
		//validation
		$room_hotel_id = get_post_meta( $room_type_id, '_room_hotel_id', true );
		if ( $room_hotel_id != $hotel_id ) {
			return esc_html__( 'Room Type Id is not matched.', 'panagea' );
		}

		$max_adults = get_post_meta( $room_type_id, '_room_max_adults', true );
		if ( empty( $max_adults ) ) {
			$max_adults = 1;
		}
		$max_kids = get_post_meta( $room_type_id, '_room_max_kids', true );
		if ( empty( $max_adults ) ) {
			$max_kids = 0;
		}

		if ( ( time() - ( 60*60*24 ) ) > panagea_strtotime( $from_date ) ) {
			return esc_html__( 'Wrong Check In date. Please check again.', 'panagea' );
		}
		$minimum_stay = get_post_meta( $hotel_id, '_hotel_minimum_stay', true );
		$minimum_stay = is_numeric( $minimum_stay ) ? $minimum_stay : 0;
		
		if ( ! panagea_strtotime( $from_date ) || ! panagea_strtotime( $to_date ) || ( panagea_strtotime( $from_date ) >= panagea_strtotime( $to_date ) ) ) {
			return esc_html__( 'Wrong Booking Date. Please check again.', 'panagea' );
		}
		if ( panagea_strtotime( $from_date .' + ' . $minimum_stay . ' days' ) > panagea_strtotime( $to_date ) ) {
			return esc_html__( 'You should book at least', 'panagea' ) . ' ' . $minimum_stay . ' ' . esc_html__( 'days.', 'panagea' );
		}

		$rooms = panagea_get_required_room_count( $adults, $kids, $max_adults, $max_kids );

		$from_date_obj = new DateTime( '@' . panagea_strtotime( $from_date ) );
		$to_date_obj = new DateTime( '@' . panagea_strtotime( $to_date ) );
		$date_interval = DateInterval::createFromDateString( '1 day' );
		$period = new DatePeriod( $from_date_obj, $date_interval, $to_date_obj );

		$price_data = array();
		$total_price = 0.0;

		$hotel_id = esc_sql( $hotel_id );
		$room_type_id = esc_sql( $room_type_id );
		$rooms = esc_sql( $rooms );
		$adults = esc_sql( $adults );
		$kids = esc_sql( $kids );

		foreach ( $period as $dt ) {

			$check_date = esc_sql( $dt->format( "Y-m-d" ) );
			$check_dates[] = $check_date;
			$day = esc_sql( date( 'w', panagea_strtotime( $check_date ) ) );

			$sql = $wpdb->prepare( "SELECT vacancies.room_type_id, IFNULL(vacancy_price.price_per_room, vacancies.price_per_room) AS price_per_room, IFNULL(vacancy_price.price_per_person, vacancies.price_per_person) AS price_per_person, IFNULL(vacancy_price.price_per_child, vacancies.price_per_child) AS price_per_child
					FROM (SELECT id, room_type_id, rooms, price_per_room, price_per_person, price_per_child
							FROM " . PANAGEA_HOTEL_VACANCIES_TABLE . " 
							WHERE 1=1 AND hotel_id=%s AND room_type_id = %s AND date_from <= %s AND date_to > %s ) AS vacancies
					LEFT JOIN (SELECT hotel_booking.room_type_id, SUM(hotel_booking.rooms) AS rooms 
							FROM " . PANAGEA_HOTEL_BOOKINGS_TABLE . " AS hotel_booking 
							INNER JOIN " . PANAGEA_ORDER_TABLE . " as hotel_order on hotel_order.id = hotel_booking.order_id
							WHERE 1=1 AND hotel_order.status!='cancelled' AND hotel_order.post_id=%s AND hotel_booking.room_type_id = %s AND hotel_order.date_to > %s AND hotel_order.date_from <= %s
					) AS bookings ON vacancies.room_type_id = bookings.room_type_id
					LEFT JOIN " . PANAGEA_HOTEL_VACANCY_PRICE_TABLE . " AS vacancy_price
					ON vacancy_price.vacancy_id=vacancies.id AND vacancy_price.week_day = %s
					WHERE vacancies.rooms - IFNULL(bookings.rooms,0) >= %s;", $hotel_id, $room_type_id, $check_date, $check_date, $hotel_id, $room_type_id, $check_date, $check_date, $day, $rooms );
			$result = $wpdb->get_row( $sql ); // object (room_type_id, price_per_room, price_per_person, price_per_child)

			if ( empty( $result ) ) { //if no available rooms on selected date
				return esc_html__( 'Sold Out', 'panagea' );
			} else {
				$price_per_room = (float) $result->price_per_room;
				$price_per_person = (float) $result->price_per_person;
				$price_per_child = (float) $result->price_per_child;
				$day_price = $price_per_room * $rooms + $price_per_person * $adults + $price_per_child * $kids;
				$total_price += $day_price;
			}
		}

		return array(
			'rooms'			=> $rooms,
			'total_price'	=> $total_price
		);
	}
}

if ( ! function_exists( 'panagea_get_required_room_count' ) ) {
	function panagea_get_required_room_count( $adults, $kids, $max_adults, $max_kids ) {
		if ( $max_kids == 0 ) {
			$room_count = ceil( ( $adults + $kids ) / $max_adults );
		} else {
			$room_a = ceil( $adults / $max_adults );
			$room_k = ceil( $kids / $max_kids );
			if ( $room_a >= $room_k ) {
				$room_count = $room_a;
			} else {
				$room_count = $room_a + ceil( ( $kids - $room_a * $max_kids ) / ( $max_adults + $max_kids ) );
			}
		}
		return $room_count;
	}
}

/*
 * Create product for selected Hotel
 */
if ( ! function_exists( 'panagea_create_hotel_product' ) ) { 
	function panagea_create_hotel_product( $hotel_id, $date_from, $date_to, $room_type_id, $adults, $kids, $rooms, $total_price ) { 

		$deposit_rate = get_post_meta( $hotel_id, '_hotel_security_deposit', true );
		$deposit_rate = empty( $deposit_rate ) ? 0 : $deposit_rate;
		$uid = $hotel_id . $date_from . $date_to;

		$hotel_product = array(
			'post_title'     => get_the_title( $hotel_id ),
			'post_content'   => '',
			'post_status'    => 'publish',
			'post_type'      => 'product',
			'comment_status' => 'closed'
		);

		//Create Hotel Product
		$hotel_product_id = wp_insert_post( $hotel_product );

		if( $hotel_product_id ) { 
			
			$attach_id  = get_post_meta( $hotel_id, "_thumbnail_id", true );

			add_post_meta( $hotel_product_id, '_thumbnail_id', $attach_id );

			wp_set_object_terms( $hotel_product_id, 'hotel', 'product_cat' );
			wp_set_object_terms( $hotel_product_id, 'simple_hotel', 'product_type' );

			$default_attributes = array();
			update_post_meta( $hotel_product_id, '_sku', 'sku' . $uid );
			update_post_meta( $hotel_product_id, '_stock_status', 'instock' );
			update_post_meta( $hotel_product_id, '_visibility', 'visible' );
			update_post_meta( $hotel_product_id, '_virtual', 'yes');
			update_post_meta( $hotel_product_id, '_default_attributes', $default_attributes );
			update_post_meta( $hotel_product_id, '_manage_stock', 'no' );
			update_post_meta( $hotel_product_id, '_backorders', 'no' );



			$booking_price = $total_price * $deposit_rate / 100;
			update_post_meta( $hotel_product_id, '_regular_price', $booking_price );
			update_post_meta( $hotel_product_id, '_sale_price', $booking_price );
			update_post_meta( $hotel_product_id, '_price', $booking_price );

			update_post_meta( $hotel_product_id, '_panagea_post_id', $hotel_id );
			update_post_meta( $hotel_product_id, '_panagea_booking_date_from', $date_from );
			update_post_meta( $hotel_product_id, '_panagea_booking_date_to', $date_to );
			update_post_meta( $hotel_product_id, '_panagea_total_price', $total_price );

			$booking_info = array();
			
			$booking_info['room_id']  = $room_type_id;
			$booking_info['room_qty'] = $rooms;
			$booking_info['adults']   = $adults;
			$booking_info['kids']     = $kids;
			$booking_info['total']    = $total_price;

			update_post_meta( $hotel_product_id, '_panagea_booking_info', $booking_info );

		}

		return $hotel_product_id;
	}
}

if ( ! function_exists( 'panagea_hotel_get_search_result' ) ) {
	function panagea_hotel_get_search_result( $args ) {
		global $wpdb;

		$s = '';
		$hotel_type = array();
		$district = array();
		$rating_filter = array();
		$star_filter = array();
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

		$sql = "SELECT DISTINCT post_s1.ID AS hotel_id 
					FROM {$tbl_posts} AS post_s1 
					WHERE (post_s1.post_status = 'publish') AND (post_s1.post_type = 'hotel')";

		if ( ! empty( $s ) ) {
			$sql .= " AND ( (post_s1.post_title LIKE '%{$s}%') OR (post_s1.post_content LIKE '%{$s}%') )";
		}

		// if wpml is enabled do search by default language post
		if ( defined('ICL_LANGUAGE_CODE') && ( panagea_get_lang_count() > 1 ) ) {
			$sql = "SELECT DISTINCT it2.element_id AS hotel_id FROM ({$sql}) AS t0
						INNER JOIN {$tbl_icl_translations} it1 ON (it1.element_type = 'post_hotel') AND it1.element_id = t0.hotel_id
						INNER JOIN {$tbl_icl_translations} it2 ON (it2.element_type = 'post_hotel') AND it2.language_code='" . ICL_LANGUAGE_CODE . "' AND it2.trid = it1.trid ";
		}

		$sql = "CREATE TEMPORARY TABLE IF NOT EXISTS {$temp_tbl_name} AS " . $sql;
		$wpdb->query( $sql );

		$sql = " FROM {$temp_tbl_name} as t1
				INNER JOIN {$tbl_posts} post_s1 ON (t1.hotel_id = post_s1.ID) AND (post_s1.post_status = 'publish') AND (post_s1.post_type = 'hotel')";
		$where = ' WHERE 1=1';

		// hotel_type filter
		if ( ! empty( $hotel_type ) && trim( implode( '', $hotel_type ) ) != "" ) {
			$sql .= " INNER JOIN {$tbl_term_relationships} AS tr ON tr.object_id = post_s1.ID 
					INNER JOIN {$tbl_term_taxonomy} AS tt ON tt.term_taxonomy_id = tr.term_taxonomy_id";
			$where .= " AND tt.taxonomy = 'hotel_type' AND tt.term_id IN (" . esc_sql( implode( ',', $hotel_type ) ) . ")";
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

		// star filter
		if ( ! empty( $star_filter ) && trim( implode( '', $star_filter ) ) != "" ) {
			$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_star ON post_s1.ID = meta_star.post_id AND meta_star.meta_key = '_hotel_star'";
			$where .= " AND meta_star.meta_value IN ( " . esc_sql( implode( ',', $star_filter ) ) . " )";
		}

		$sql .= $where;
		$count_sql = "SELECT COUNT(DISTINCT t1.hotel_id)" . $sql;
		$count = $wpdb->get_var( $count_sql );

		$main_sql = "SELECT DISTINCT t1.hotel_id AS hotel_id" . $sql;
		$ids = $wpdb->get_results( $main_sql, ARRAY_A );

		return array( 'count' => $count, 'ids' => $ids );
	}
}

if ( ! function_exists( 'panagea_hotel_get_search_result_count' ) ) {
	function panagea_hotel_get_search_result_count( $args ) {
		global $wpdb;

		$hotel_type = array();
		$district = array();
		$rating_filter = array();
		$star_filter = array();
		extract( $args );

		$tbl_posts = esc_sql( $wpdb->posts );
		$tbl_postmeta = esc_sql( $wpdb->postmeta );
		$tbl_terms = esc_sql( $wpdb->prefix . 'terms' );
		$tbl_term_taxonomy = esc_sql( $wpdb->prefix . 'term_taxonomy' );
		$tbl_term_relationships = esc_sql( $wpdb->prefix . 'term_relationships' );
		$temp_tbl_name = panagea_get_temp_table_name();
		$result = array();

		if ( $by == 'hotel_type' ) {

			$sql = "SELECT tt.term_id as hotel_type, COUNT(*) AS counts FROM {$temp_tbl_name} AS t1  
					INNER JOIN {$tbl_posts} post_s1 ON (t1.hotel_id = post_s1.ID) AND (post_s1.post_status = 'publish') AND (post_s1.post_type = 'hotel')
					INNER JOIN {$tbl_term_relationships} AS tr ON tr.object_id = t1.hotel_id 
					INNER JOIN {$tbl_term_taxonomy} AS tt ON tt.term_taxonomy_id = tr.term_taxonomy_id";
			$where = " WHERE 1=1 AND tt.taxonomy = 'hotel_type'";

			if ( ! empty( $rating_filter ) && trim( implode( '', $rating_filter ) ) != "" ) {
				$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_rating ON t1.hotel_id = meta_rating.post_id AND meta_rating.meta_key = '_review'";
				$where .= " AND cast( IFNULL( meta_rating.meta_value, 0 ) AS decimal(2,0) ) IN ( " . esc_sql( implode( ',', $rating_filter) ) . " )";
			}

			if ( ! empty( $star_filter ) && trim( implode( '', $star_filter ) ) != "" ) {
				$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_star ON t1.hotel_id = meta_star.post_id AND meta_star.meta_key = '_hotel_star'";
				$where .= " AND meta_star.meta_value IN ( " . esc_sql( implode( ',', $star_filter) ) . " )";
			}

			if ( ! empty( $district ) && trim( implode( '', $district ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr1 
						INNER JOIN {$tbl_term_taxonomy} AS tt1 ON ( tr1.term_taxonomy_id= tt1.term_taxonomy_id )
						WHERE tt1.taxonomy = 'district' AND tt1.term_id IN (" . esc_sql( implode( ',', $district ) ) . ") AND tr1.object_id = t1.hotel_id ) = " . count( $district ) . ")";
			}

			$sql .= $where . " GROUP BY tt.term_id";

			$result = $wpdb->get_results( $sql, ARRAY_A );

			$keys = array_map(
						function( $a ) { 
							return $a['hotel_type'];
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
					INNER JOIN {$tbl_posts} post_s1 ON (t1.hotel_id = post_s1.ID) AND (post_s1.post_status = 'publish') AND (post_s1.post_type = 'hotel')
					INNER JOIN {$tbl_term_relationships} AS tr ON tr.object_id = t1.hotel_id 
					INNER JOIN {$tbl_term_taxonomy} AS tt ON tt.term_taxonomy_id = tr.term_taxonomy_id";
			$where = " WHERE 1=1 AND tt.taxonomy = 'district'";

			if ( ! empty( $rating_filter ) && trim( implode( '', $rating_filter ) ) != "" ) {
				$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_rating ON t1.hotel_id = meta_rating.post_id AND meta_rating.meta_key = '_review'";
				$where .= " AND cast( IFNULL( meta_rating.meta_value, 0 ) AS decimal(2,0) ) IN ( " . esc_sql( implode( ',', $rating_filter) ) . " )";
			}

			if ( ! empty( $star_filter ) && trim( implode( '', $star_filter ) ) != "" ) {
				$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_star ON t1.hotel_id = meta_star.post_id AND meta_star.meta_key = '_hotel_star'";
				$where .= " AND meta_star.meta_value IN ( " . esc_sql( implode( ',', $star_filter) ) . " )";
			}

			if ( ! empty( $hotel_type ) && trim( implode( '', $hotel_type ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr1 
						INNER JOIN {$tbl_term_taxonomy} AS tt1 ON ( tr1.term_taxonomy_id= tt1.term_taxonomy_id )
						WHERE tt1.taxonomy = 'hotel_type' AND tt1.term_id IN (" . esc_sql( implode( ',', $hotel_type ) ) . ") AND tr1.object_id = t1.hotel_id ) = " . count( $hotel_type ) . ")";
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
					INNER JOIN {$tbl_posts} post_s1 ON (t1.hotel_id = post_s1.ID) AND (post_s1.post_status = 'publish') AND (post_s1.post_type = 'hotel')
					LEFT JOIN {$tbl_postmeta} AS meta_rating ON t1.hotel_id = meta_rating.post_id AND meta_rating.meta_key = '_review'
					LEFT JOIN ( SELECT 0 AS rating UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10) AS meta_rating_values
					ON cast( IFNULL( meta_rating.meta_value, 0 ) AS decimal(2,0) ) = meta_rating_values.rating";
			$where = " WHERE 1=1 ";

			if ( ! empty( $hotel_type ) && trim( implode( '', $hotel_type ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr1 
						INNER JOIN {$tbl_term_taxonomy} AS tt1 ON ( tr1.term_taxonomy_id= tt1.term_taxonomy_id )
						WHERE tt1.taxonomy = 'hotel_type' AND tt1.term_id IN (" . esc_sql( implode( ',', $hotel_type ) ) . ") AND tr1.object_id = t1.hotel_id ) = " . count( $hotel_type ) . ")";
			}

			if ( ! empty( $district ) && trim( implode( '', $district ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr2 
						INNER JOIN {$tbl_term_taxonomy} AS tt2 ON ( tr2.term_taxonomy_id= tt2.term_taxonomy_id )
						WHERE tt2.taxonomy = 'district' AND tt2.term_id IN (" . esc_sql( implode( ',', $district ) ) . ") AND tr2.object_id = t1.hotel_id ) = " . count( $district ) . ")";
			}

			if ( ! empty( $star_filter ) && trim( implode( '', $star_filter ) ) != "" ) {
				$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_star ON t1.hotel_id = meta_star.post_id AND meta_star.meta_key = '_hotel_star'";
				$where .= " AND meta_star.meta_value IN ( " . esc_sql( implode( ',', $star_filter) ) . " )";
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
		} elseif ( $by == 'star_filter' ) {

			$sql = "SELECT meta_star_values.star, COUNT(*) AS counts FROM {$temp_tbl_name} AS t1
					INNER JOIN {$tbl_posts} post_s1 ON (t1.hotel_id = post_s1.ID) AND (post_s1.post_status = 'publish') AND (post_s1.post_type = 'hotel')
					LEFT JOIN {$tbl_postmeta} AS meta_star ON t1.hotel_id = meta_star.post_id AND meta_star.meta_key = '_hotel_star'
					LEFT JOIN ( SELECT 3 AS star UNION SELECT 4 UNION SELECT 5) AS meta_star_values
					ON meta_star.meta_value = meta_star_values.star";
			$where = " WHERE 1=1 ";

			if ( ! empty( $hotel_type ) && trim( implode( '', $hotel_type ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr1 
						INNER JOIN {$tbl_term_taxonomy} AS tt1 ON ( tr1.term_taxonomy_id= tt1.term_taxonomy_id )
						WHERE tt1.taxonomy = 'hotel_type' AND tt1.term_id IN (" . esc_sql( implode( ',', $hotel_type ) ) . ") AND tr1.object_id = t1.hotel_id ) = " . count( $hotel_type ) . ")";
			}

			if ( ! empty( $district ) && trim( implode( '', $district ) ) != "" ) {
				$where .= " AND (( SELECT COUNT(1) FROM {$tbl_term_relationships} AS tr2 
						INNER JOIN {$tbl_term_taxonomy} AS tt2 ON ( tr2.term_taxonomy_id= tt2.term_taxonomy_id )
						WHERE tt2.taxonomy = 'district' AND tt2.term_id IN (" . esc_sql( implode( ',', $district ) ) . ") AND tr2.object_id = t1.hotel_id ) = " . count( $district ) . ")";
			}

			if ( ! empty( $rating_filter ) && trim( implode( '', $rating_filter ) ) != "" ) {
				$sql .= " LEFT JOIN {$tbl_postmeta} AS meta_rating ON t1.hotel_id = meta_rating.post_id AND meta_rating.meta_key = '_hotel_rating'";
				$where .= " AND meta_rating.meta_value ( " . esc_sql( implode( ',', $rating_filter) ) . " )";
			}

			$sql .= $where . " GROUP BY meta_star_values.star";

			$result = $wpdb->get_results( $sql, ARRAY_A );

			$keys = array_map(
						function( $a ) {
							return $a['star'];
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
 * Get hotels from ids
 */
if ( ! function_exists( 'panagea_hotel_get_hotels_from_id' ) ) {
	function panagea_hotel_get_hotels_from_id( $ids ) {
		if ( ! is_array( $ids ) ) {
			return false;
		}

		$results = array();
		foreach( $ids as $id ) {
			$result = get_post( $id );
			if ( ! empty( $result ) && ! is_wp_error( $result ) ) {
				if ( $result->post_type == 'hotel' ) {
					$results[] = $result;
				}
			}
		}
		return $results;
	}
}

/*
 * Get special( latest, featured or popular ) hotels and return data
 */
if ( ! function_exists( 'panagea_hotel_get_special_hotels' ) ) {
	function panagea_hotel_get_special_hotels( $type = 'latest', $count = 4, $exclude_ids, $hotel_type = array(), $district = array() ) {
		$args = array(
				'post_type'			=> 'hotel',
				'suppress_filters'	=> 0,
				'posts_per_page'	=> $count,
				'post_status'		=> 'publish',
			);

		if ( ! empty( $exclude_ids ) ) {
			$args['post__not_in'] = $exclude_ids;
		}

		if ( ! empty( $hotel_type ) ) {
			if ( is_numeric( $hotel_type[0] ) ) {
				$args['tax_query'] = array(
						array(
							'taxonomy'	=> 'hotel_type',
							'field'		=> 'term_id',
							'terms'		=> $hotel_type
							)
					);
			} else {
				$args['tax_query'] = array(
						array(
							'taxonomy'	=> 'hotel_type',
							'field'		=> 'name',
							'terms'		=> $hotel_type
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
				'meta_key'		=> '_hotel_featured',
				'meta_value'	=> '1',
			) );
		} elseif ( $type == 'popular'  ) {
			$args = array_merge( $args, array(
				'orderby'		=> 'rand',
				'meta_key'		=> '_hotel_popular',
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
if ( ! function_exists( 'panagea_hotel_generate_conf_mail' ) ) {
	function panagea_hotel_generate_conf_mail( $order_id ) {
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
		$order_data['hotel_id'] = panagea_hotel_clang_id( $order_data['post_id'] );

		// hotel info
		$hotel_name = get_the_title( $order_data['hotel_id'] );
		$hotel_url = esc_url( panagea_get_permalink_clang( $order_data['hotel_id'] ) );
		$hotel_thumbnail = get_the_post_thumbnail( $order_data['hotel_id'], 'medium' );
		$hotel_address = get_post_meta( $order_data['hotel_id'], '_hotel_address', true );
		$hotel_phone = get_post_meta( $order_data['hotel_id'], '_hotel_phone', true );
		$hotel_email = get_post_meta( $order_data['hotel_id'], '_hotel_email', true );

		// room info
		$booking_rooms = '<table><tbody><tr><th>' . esc_html__( 'Room Name', 'panagea' ) . '</th><th>' . esc_html__( 'Rooms', 'panagea' ) . '</th><th>' . esc_html__( 'Adults', 'panagea' ) . '</th><th>' . esc_html__( 'Kids', 'panagea' ) . '</th><th>' . esc_html__( 'Total Price', 'panagea' ) . '</th></tr>';
		$rooms_booking_data = $order->get_rooms();
		if ( ! empty( $rooms_booking_data ) ) {
			foreach ( $rooms_booking_data as $key => $room_data ) {
				$room_type_id = panagea_room_clang_id( $room_data['room_type_id'] );
				$room_type_title = esc_html( get_the_title( $room_type_id ) );
				$booking_rooms .= '<tr><td>' . $room_type_title . '</td><td>' . $room_data['rooms'] . '</td><td>' . $room_data['adults'] . '</td><td>' . $room_data['kids'] . '</td><td>' . $room_data['total_price'] . '</td></tr>';
			}
		}
		$booking_rooms .= '</tbody></table>';

		// booking info
		$date_from = new DateTime( $order_data['date_from'] );
		$date_to = new DateTime( $order_data['date_to'] );
		$number1 = $date_from->format( 'U' );
		$number2 = $date_to->format( 'U' );
		$booking_nights = ( $number2 - $number1 ) / ( 3600 * 24 );
		$booking_from_date = date_i18n( 'j F Y', strtotime( $order_data['date_from'] ) );
		$booking_to_date = date_i18n( 'j F Y', strtotime( $order_data['date_to'] ) );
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

		$variables = array( 
			'home_url',
			'site_name',
			'logo_url',
			'hotel_name',
			'hotel_url',
			'hotel_thumbnail',
			'hotel_address',
			'hotel_email',
			'hotel_phone',
			'booking_rooms',
			'booking_no',
			'booking_pincode',
			'booking_from_date',
			'booking_to_date',
			'booking_nights',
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
			$subject = empty( panagea_get_opt( 'hotel_confirm_email_subject' ) ) ? 'Booking Confirmation Email Subject' : panagea_get_opt( 'hotel_confirm_email_subject' );
		}

		if ( empty( $description ) ) {
			$description = empty( panagea_get_opt( 'hotel_confirm_email_description' ) ) ? 'Booking Confirmation Email Description' : panagea_get_opt( 'hotel_confirm_email_description' );
		}

		foreach ( $variables as $variable ) {
			$subject = str_replace( "[" . $variable . "]", $$variable, $subject );
			$description = str_replace( "[" . $variable . "]", $$variable, $description );
		}

		/* mailing function to customer */
		if ( ! empty( panagea_get_opt( 'hotel_booked_notify_customer' ) ) ) {
		$mail_sent = panagea_send_mail( $site_name, $admin_email, $customer_email, $subject, $description );
		}

		/* mailing function to admin */
		if ( ! empty( panagea_get_opt( 'hotel_booked_notify_admin' ) ) ) {
			$subject = empty( panagea_get_opt( 'hotel_admin_email_subject' ) ) ? 'You received a booking' : panagea_get_opt( 'hotel_admin_email_subject' );
			$description = empty( panagea_get_opt( 'hotel_admin_email_description' ) ) ? 'Booking Details' : panagea_get_opt( 'hotel_admin_email_description' );

			foreach ( $variables as $variable ) {
				$subject = str_replace( "[" . $variable . "]", $$variable, $subject );
				$description = str_replace( "[" . $variable . "]", $$variable, $description );
			}

			panagea_send_mail( $site_name, $admin_email, $admin_email, $subject, $description );
		}

		/* mailing function to business owner */
		if ( ! empty( panagea_get_opt( 'hotel_booked_notify_bowner' ) ) ) {
			$subject = empty( panagea_get_opt( 'hotel_bowner_email_subject' ) ) ? 'You received a booking' : panagea_get_opt( 'hotel_bowner_email_subject' );
			$description = empty( panagea_get_opt( 'hotel_bowner_email_description' ) ) ? 'Booking Details' : panagea_get_opt( 'hotel_bowner_email_description' );

			$bowner_address = '';
			if ( ! empty( $hotel_email ) ) {
				$bowner_address = $hotel_email;
			} else {
				$post_author_id = get_post_field( 'post_author', $order_data['hotel_id'] );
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