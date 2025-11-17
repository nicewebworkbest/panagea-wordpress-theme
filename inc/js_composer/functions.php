<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Filters For autocomplete param:
// For suggestion: vc_autocomplete_[shortcode_name]_[param_name]_callback

// "Tour Type" field in "Tours" Visual Composer element
add_filter( 'vc_autocomplete_tours_tour_type_callback', 'panagea_tour_type_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_tours_tour_type_render', 'panagea_tour_type_autocomplete_render', 10 );

// "District" field in "Tours" Visual Composer element
add_filter( 'vc_autocomplete_tours_district_callback', 'panagea_district_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_tours_district_render', 'panagea_district_autocomplete_render', 10 );

// "Tour IDs" field in "Tours" Visual Composer element
add_filter( 'vc_autocomplete_tours_post_ids_callback', 'panagea_tour_ids_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_tours_post_ids_render', 'panagea_tour_ids_autocomplete_render', 10 );

// "Hotel Type" field in "Hotels" Visual Composer element
add_filter( 'vc_autocomplete_hotels_hotel_type_callback', 'panagea_hotel_type_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_hotels_hotel_type_render', 'panagea_hotel_type_autocomplete_render', 10 );

// "District" field in "Hotels" Visual Composer element
add_filter( 'vc_autocomplete_hotels_district_callback', 'panagea_district_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_hotels_district_render', 'panagea_district_autocomplete_render', 10 );

// "Hotel IDs" field in "Hotels" Visual Composer element
add_filter( 'vc_autocomplete_hotels_post_ids_callback', 'panagea_hotel_ids_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_hotels_post_ids_render', 'panagea_hotel_ids_autocomplete_render', 10 );

// "Restaurant Type" field in "Restaurants" Visual Composer element
add_filter( 'vc_autocomplete_restaurants_restaurant_type_callback', 'panagea_restaurant_type_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_restaurants_restaurant_type_render', 'panagea_restaurant_type_autocomplete_render', 10 );

// "District" field in "Restaurants" Visual Composer element
add_filter( 'vc_autocomplete_restaurants_district_callback', 'panagea_district_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_restaurants_district_render', 'panagea_district_autocomplete_render', 10 );

// "Restaurant IDs" field in "Restaurants" Visual Composer element
add_filter( 'vc_autocomplete_restaurants_post_ids_callback', 'panagea_restaurant_ids_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_restaurants_post_ids_render', 'panagea_restaurant_ids_autocomplete_render', 10 );

// "Post IDs" field in "map" Visual Composer element
add_filter( 'vc_autocomplete_map_post_ids_callback', 'panagea_map_post_ids_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_map_post_ids_render', 'panagea_map_post_ids_autocomplete_render', 10 );

// "Post IDs" field in "posts" Visual Composer element
add_filter( 'vc_autocomplete_posts_post_ids_callback', 'panagea_posts_post_ids_autocomplete_suggestor', 10, 3 );
add_filter( 'vc_autocomplete_posts_post_ids_render', 'panagea_map_post_ids_autocomplete_render', 10 );

/*
 * Suggestor for "Tour Type" field
 */
if ( ! function_exists( 'panagea_tour_type_autocomplete_suggestor' ) ) { 
	function panagea_tour_type_autocomplete_suggestor( $query, $tag, $param_name ) { 
		global $wpdb;

		$query = trim( $query );

		$terms = get_terms( array(
			'taxonomy'		=> 'tour_type',
			'hide_empty'	=> false,
			'name__like'	=> $query,
		) );

		$result = array();
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
			$data = array();
				$data['value'] = $term->term_id;
				$data['label'] = esc_html__( 'Id', 'panagea' ) . ': ' . $term->term_id . ( ( strlen( $term->name ) > 0 ) ? ' - ' . esc_html__( 'Name', 'panagea' ) . ': ' . $term->name : '' ) . ( ( strlen( $value['slug'] ) > 0 ) ? ' - ' . esc_html__( 'Slug', 'panagea' ) . ': ' . $term->slug : '' );
				$result[] = $data;
			}
		}

		return $result;
	}
}

/*
 * Renderer for "Tour Type" field
 */
if ( ! function_exists( 'panagea_tour_type_autocomplete_render' ) ) { 
	function panagea_tour_type_autocomplete_render( $query ) { 
		$query = $query['value'];
		$cat_id = (int) $query;
		$term = get_term( $cat_id, 'tour_type' );

		if ( ! is_wp_error( $term ) ) { 
			$term_slug = $term->slug;
			$term_title = $term->name;
			$term_id = $term->term_id;

			$term_slug_display = '';
			if ( ! empty( $term_slug ) ) {
				$term_slug_display = ' - ' . esc_html__( 'Slug', 'panagea' ) . ': ' . $term_slug;
			}

			$term_title_display = '';
			if ( ! empty( $term_title ) ) {
				$term_title_display = ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $term_title;
			}

			$term_id_display = esc_html__( 'Id', 'panagea' ) . ': ' . $term_id;

			$data = array();
			$data['value'] = $term_id;
			$data['label'] = $term_id_display . $term_title_display . $term_slug_display;

			return $data;
		}

		return false;
	}
}

/*
 * Suggestor for "District" field
 */
if ( ! function_exists( 'panagea_district_autocomplete_suggestor' ) ) { 
	function panagea_district_autocomplete_suggestor( $query, $tag, $param_name ) { 
		global $wpdb;

		$query = trim( $query );

		$terms = get_terms( array(
			'taxonomy'		=> 'district',
			'hide_empty'	=> false,
			'name__like'	=> $query,
		) );

		$result = array();
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
			$data = array();
				$data['value'] = $term->term_id;
				$data['label'] = esc_html__( 'Id', 'panagea' ) . ': ' . $term->term_id . ( ( strlen( $term->name ) > 0 ) ? ' - ' . esc_html__( 'Name', 'panagea' ) . ': ' . $term->name : '' ) . ( ( strlen( $value['slug'] ) > 0 ) ? ' - ' . esc_html__( 'Slug', 'panagea' ) . ': ' . $term->slug : '' );
				$result[] = $data;
			}
		}

		return $result;
	}
}

/*
 * Renderer for "District" field
 */
if ( ! function_exists( 'panagea_district_autocomplete_render' ) ) { 
	function panagea_district_autocomplete_render( $query ) { 
		$query = $query['value'];
		$cat_id = (int) $query;
		$term = get_term( $cat_id, 'district' );

		if ( ! is_wp_error( $term ) ) { 
			$term_slug = $term->slug;
			$term_title = $term->name;
			$term_id = $term->term_id;

			$term_slug_display = '';
			if ( ! empty( $term_slug ) ) {
				$term_slug_display = ' - ' . esc_html__( 'Slug', 'panagea' ) . ': ' . $term_slug;
			}

			$term_title_display = '';
			if ( ! empty( $term_title ) ) {
				$term_title_display = ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $term_title;
			}

			$term_id_display = esc_html__( 'Id', 'panagea' ) . ': ' . $term_id;

			$data = array();
			$data['value'] = $term_id;
			$data['label'] = $term_id_display . $term_title_display . $term_slug_display;

			return $data;
		}

		return false;
	}
}

/*
 * Suggestor for "Tour IDs" field
 */
if ( ! function_exists( 'panagea_tour_ids_autocomplete_suggestor' ) ) { 
	function panagea_tour_ids_autocomplete_suggestor( $query, $tag, $param_name ) { 
		global $wpdb;

		$tour_id = (int) $query;
		$tour_infos = $wpdb->get_results( $wpdb->prepare( "SELECT a.ID AS id, a.post_title AS title
			FROM {$wpdb->posts} AS a
			WHERE a.post_type = 'tour' AND a.post_status = 'publish' AND ( a.ID = '%d' OR a.post_title LIKE '%%%s%%' )", $tour_id > 0 ? $tour_id : - 1, stripslashes( $query ) ), ARRAY_A );

		$results = array();
		if ( is_array( $tour_infos ) && ! empty( $tour_infos ) ) {
			foreach ( $tour_infos as $value ) {
				$data = array();

				$data['value'] = $value['id'];
				$data['label'] = esc_html__( 'Id', 'panagea' ) . ': ' . $value['id'] . ( ( strlen( $value['title'] ) > 0 ) ? ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $value['title'] : '' );

				$results[] = $data;
			}
		}

		return $results;
	}
}

/*
 * Renderer for "Tour IDs" field
 */
if ( ! function_exists( 'panagea_tour_ids_autocomplete_render' ) ) { 
	function panagea_tour_ids_autocomplete_render( $query ) { 
		$query = trim( $query['value'] ); // get value from requested

		if ( ! empty( $query ) ) {
			// get tour
			$tour_object = get_post( (int) $query );

			if ( is_object( $tour_object ) ) {
				$tour_title = $tour_object->post_title;
				$tour_id = $tour_object->ID;

				$tour_title_display = '';
				if ( ! empty( $tour_title ) ) {
					$tour_title_display = ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $tour_title;
				}

				$tour_id_display = esc_html__( 'Id', 'panagea' ) . ': ' . $tour_id;

				$data = array();
				$data['value'] = $tour_id;
				$data['label'] = $tour_id_display . $tour_title_display;

				return $data;
			}

			return false;
		}

		return false;
	}
}

/*
 * Suggestor for "Hotel Type" field
 */
if ( ! function_exists( 'panagea_hotel_type_autocomplete_suggestor' ) ) { 
	function panagea_hotel_type_autocomplete_suggestor( $query, $tag, $param_name ) { 
		global $wpdb;

		$query = trim( $query );

		$terms = get_terms( array(
			'taxonomy'		=> 'hotel_type',
			'hide_empty'	=> false,
			'name__like'	=> $query,
		) );

		$result = array();
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
			$data = array();
				$data['value'] = $term->term_id;
				$data['label'] = esc_html__( 'Id', 'panagea' ) . ': ' . $term->term_id . ( ( strlen( $term->name ) > 0 ) ? ' - ' . esc_html__( 'Name', 'panagea' ) . ': ' . $term->name : '' ) . ( ( strlen( $value['slug'] ) > 0 ) ? ' - ' . esc_html__( 'Slug', 'panagea' ) . ': ' . $term->slug : '' );
				$result[] = $data;
			}
		}

		return $result;
	}
}

/*
 * Renderer for "Hotel Type" field
 */
if ( ! function_exists( 'panagea_hotel_type_autocomplete_render' ) ) { 
	function panagea_hotel_type_autocomplete_render( $query ) { 
		$query = $query['value'];
		$cat_id = (int) $query;
		$term = get_term( $cat_id, 'hotel_type' );

		if ( ! is_wp_error( $term ) ) { 
			$term_slug = $term->slug;
			$term_title = $term->name;
			$term_id = $term->term_id;

			$term_slug_display = '';
			if ( ! empty( $term_slug ) ) {
				$term_slug_display = ' - ' . esc_html__( 'Slug', 'panagea' ) . ': ' . $term_slug;
			}

			$term_title_display = '';
			if ( ! empty( $term_title ) ) {
				$term_title_display = ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $term_title;
			}

			$term_id_display = esc_html__( 'Id', 'panagea' ) . ': ' . $term_id;

			$data = array();
			$data['value'] = $term_id;
			$data['label'] = $term_id_display . $term_title_display . $term_slug_display;

			return $data;
		}

		return false;
	}
}

/*
 * Suggestor for "Hotel IDs" field
 */
if ( ! function_exists( 'panagea_hotel_ids_autocomplete_suggestor' ) ) { 
	function panagea_hotel_ids_autocomplete_suggestor( $query, $tag, $param_name ) { 
		global $wpdb;

		$hotel_id = (int) $query;
		$hotel_infos = $wpdb->get_results( $wpdb->prepare( "SELECT a.ID AS id, a.post_title AS title
			FROM {$wpdb->posts} AS a
			WHERE a.post_type = 'hotel' AND a.post_status = 'publish' AND ( a.ID = '%d' OR a.post_title LIKE '%%%s%%' )", $hotel_id > 0 ? $hotel_id : - 1, stripslashes( $query ) ), ARRAY_A );

		$results = array();
		if ( is_array( $hotel_infos ) && ! empty( $hotel_infos ) ) {
			foreach ( $hotel_infos as $value ) {
				$data = array();

				$data['value'] = $value['id'];
				$data['label'] = esc_html__( 'Id', 'panagea' ) . ': ' . $value['id'] . ( ( strlen( $value['title'] ) > 0 ) ? ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $value['title'] : '' );

				$results[] = $data;
			}
		}

		return $results;
	}
}

/*
 * Renderer for "Hotel IDs" field
 */
if ( ! function_exists( 'panagea_hotel_ids_autocomplete_render' ) ) { 
	function panagea_hotel_ids_autocomplete_render( $query ) { 
		$query = trim( $query['value'] ); // get value from requested

		if ( ! empty( $query ) ) {
			// get hotel
			$hotel_object = get_post( (int) $query );

			if ( is_object( $hotel_object ) ) {
				$hotel_title = $hotel_object->post_title;
				$hotel_id = $hotel_object->ID;

				$hotel_title_display = '';
				if ( ! empty( $hotel_title ) ) {
					$hotel_title_display = ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $hotel_title;
				}

				$hotel_id_display = esc_html__( 'Id', 'panagea' ) . ': ' . $hotel_id;

				$data = array();
				$data['value'] = $hotel_id;
				$data['label'] = $hotel_id_display . $hotel_title_display;

				return $data;
			}

			return false;
		}

		return false;
	}
}

/*
 * Suggestor for "Restaurant Type" field
 */
if ( ! function_exists( 'panagea_restaurant_type_autocomplete_suggestor' ) ) { 
	function panagea_restaurant_type_autocomplete_suggestor( $query, $tag, $param_name ) { 
		global $wpdb;

		$query = trim( $query );

		$terms = get_terms( array(
			'taxonomy'		=> 'restaurant_type',
			'hide_empty'	=> false,
			'name__like'	=> $query,
		) );

		$result = array();
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
			$data = array();
				$data['value'] = $term->term_id;
				$data['label'] = esc_html__( 'Id', 'panagea' ) . ': ' . $term->term_id . ( ( strlen( $term->name ) > 0 ) ? ' - ' . esc_html__( 'Name', 'panagea' ) . ': ' . $term->name : '' ) . ( ( strlen( $value['slug'] ) > 0 ) ? ' - ' . esc_html__( 'Slug', 'panagea' ) . ': ' . $term->slug : '' );
				$result[] = $data;
			}
		}

		return $result;
	}
}

/*
 * Renderer for "Restaurant Type" field
 */
if ( ! function_exists( 'panagea_restaurant_type_autocomplete_render' ) ) { 
	function panagea_restaurant_type_autocomplete_render( $query ) { 
		$query = $query['value'];
		$cat_id = (int) $query;
		$term = get_term( $cat_id, 'restaurant_type' );

		if ( ! is_wp_error( $term ) ) { 
			$term_slug = $term->slug;
			$term_title = $term->name;
			$term_id = $term->term_id;

			$term_slug_display = '';
			if ( ! empty( $term_slug ) ) {
				$term_slug_display = ' - ' . esc_html__( 'Slug', 'panagea' ) . ': ' . $term_slug;
			}

			$term_title_display = '';
			if ( ! empty( $term_title ) ) {
				$term_title_display = ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $term_title;
			}

			$term_id_display = esc_html__( 'Id', 'panagea' ) . ': ' . $term_id;

			$data = array();
			$data['value'] = $term_id;
			$data['label'] = $term_id_display . $term_title_display . $term_slug_display;

			return $data;
		}

		return false;
	}
}

/*
 * Suggestor for "Restaurant IDs" field
 */
if ( ! function_exists( 'panagea_restaurant_ids_autocomplete_suggestor' ) ) { 
	function panagea_restaurant_ids_autocomplete_suggestor( $query, $tag, $param_name ) { 
		global $wpdb;

		$restaurant_id = (int) $query;
		$restaurant_infos = $wpdb->get_results( $wpdb->prepare( "SELECT a.ID AS id, a.post_title AS title
			FROM {$wpdb->posts} AS a
			WHERE a.post_type = 'restaurant' AND a.post_status = 'publish' AND ( a.ID = '%d' OR a.post_title LIKE '%%%s%%' )", $restaurant_id > 0 ? $restaurant_id : - 1, stripslashes( $query ) ), ARRAY_A );

		$results = array();
		if ( is_array( $restaurant_infos ) && ! empty( $restaurant_infos ) ) {
			foreach ( $restaurant_infos as $value ) {
				$data = array();

				$data['value'] = $value['id'];
				$data['label'] = esc_html__( 'Id', 'panagea' ) . ': ' . $value['id'] . ( ( strlen( $value['title'] ) > 0 ) ? ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $value['title'] : '' );

				$results[] = $data;
			}
		}

		return $results;
	}
}

/*
 * Renderer for "Restaurant IDs" field
 */
if ( ! function_exists( 'panagea_restaurant_ids_autocomplete_render' ) ) { 
	function panagea_restaurant_ids_autocomplete_render( $query ) { 
		$query = trim( $query['value'] ); // get value from requested

		if ( ! empty( $query ) ) {
			// get restaurant
			$restaurant_object = get_post( (int) $query );

			if ( is_object( $restaurant_object ) ) {
				$restaurant_title = $restaurant_object->post_title;
				$restaurant_id = $restaurant_object->ID;

				$restaurant_title_display = '';
				if ( ! empty( $restaurant_title ) ) {
					$restaurant_title_display = ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $restaurant_title;
				}

				$restaurant_id_display = esc_html__( 'Id', 'panagea' ) . ': ' . $restaurant_id;

				$data = array();
				$data['value'] = $restaurant_id;
				$data['label'] = $restaurant_id_display . $restaurant_title_display;

				return $data;
			}

			return false;
		}

		return false;
	}
}

/*
 * Suggestor for "Post IDs" field
 */
if ( ! function_exists( 'panagea_map_post_ids_autocomplete_suggestor' ) ) { 
	function panagea_map_post_ids_autocomplete_suggestor( $query, $tag, $param_name ) { 
		global $wpdb;

		$post_id = (int) $query;
		$post_infos = $wpdb->get_results( $wpdb->prepare( "SELECT a.ID AS id, a.post_title AS title
			FROM {$wpdb->posts} AS a
			WHERE a.post_type IN ( 'hotel', 'tour', 'restaurant' ) AND a.post_status = 'publish' AND ( a.ID = '%d' OR a.post_title LIKE '%%%s%%' )", $post_id > 0 ? $post_id : - 1, stripslashes( $query ) ), ARRAY_A );

		$results = array();
		if ( is_array( $post_infos ) && ! empty( $post_infos ) ) {
			foreach ( $post_infos as $value ) {
				$data = array();

				$data['value'] = $value['id'];
				$data['label'] = esc_html__( 'Id', 'panagea' ) . ': ' . $value['id'] . ( ( strlen( $value['title'] ) > 0 ) ? ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $value['title'] : '' );

				$results[] = $data;
			}
		}

		return $results;
	}
}

/*
 * Renderer for "Post IDs" field
 */
if ( ! function_exists( 'panagea_map_post_ids_autocomplete_render' ) ) { 
	function panagea_map_post_ids_autocomplete_render( $query ) { 
		$query = trim( $query['value'] ); // get value from requested

		if ( ! empty( $query ) ) {
			// get post
			$post_object = get_post( (int) $query );

			if ( is_object( $post_object ) ) {
				$post_title = $post_object->post_title;
				$post_id = $post_object->ID;

				$post_title_display = '';
				if ( ! empty( $post_title ) ) {
					$post_title_display = ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $post_title;
				}

				$post_id_display = esc_html__( 'Id', 'panagea' ) . ': ' . $post_id;

				$data = array();
				$data['value'] = $post_id;
				$data['label'] = $post_id_display . $post_title_display;

				return $data;
			}

			return false;
		}

		return false;
	}
}

/*
 * Suggestor for "Post IDs" field
 */
if ( ! function_exists( 'panagea_posts_post_ids_autocomplete_suggestor' ) ) { 
	function panagea_posts_post_ids_autocomplete_suggestor( $query, $tag, $param_name ) { 
		global $wpdb;

		$post_id = (int) $query;
		$post_infos = $wpdb->get_results( $wpdb->prepare( "SELECT a.ID AS id, a.post_title AS title
			FROM {$wpdb->posts} AS a
			WHERE a.post_type = 'post' AND a.post_status = 'publish' AND ( a.ID = '%d' OR a.post_title LIKE '%%%s%%' )", $post_id > 0 ? $post_id : - 1, stripslashes( $query ) ), ARRAY_A );

		$results = array();
		if ( is_array( $post_infos ) && ! empty( $post_infos ) ) {
			foreach ( $post_infos as $value ) {
				$data = array();

				$data['value'] = $value['id'];
				$data['label'] = esc_html__( 'Id', 'panagea' ) . ': ' . $value['id'] . ( ( strlen( $value['title'] ) > 0 ) ? ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $value['title'] : '' );

				$results[] = $data;
			}
		}

		return $results;
	}
}

/*
 * Renderer for "Post IDs" field
 */
if ( ! function_exists( 'panagea_posts_post_ids_autocomplete_render' ) ) { 
	function panagea_posts_post_ids_autocomplete_render( $query ) { 
		$query = trim( $query['value'] ); // get value from requested

		if ( ! empty( $query ) ) {
			// get post
			$post_object = get_post( (int) $query );

			if ( is_object( $post_object ) ) {
				$post_title = $post_object->post_title;
				$post_id = $post_object->ID;

				$post_title_display = '';
				if ( ! empty( $post_title ) ) {
					$post_title_display = ' - ' . esc_html__( 'Title', 'panagea' ) . ': ' . $post_title;
				}

				$post_id_display = esc_html__( 'Id', 'panagea' ) . ': ' . $post_id;

				$data = array();
				$data['value'] = $post_id;
				$data['label'] = $post_id_display . $post_title_display;

				return $data;
			}

			return false;
		}

		return false;
	}
}