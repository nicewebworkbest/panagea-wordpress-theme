<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/*
 * init function
 */
if ( ! function_exists( 'panagea_init' ) ) {
	function panagea_init() {
		ob_start();
		// register header nav menu location
		register_nav_menu( 'header-menu', 'Header Menu' );

		add_action( 'redux/options/panagea/saved', 'panagea_compile_theme_css', 10 );
		add_action( 'redux/options/panagea/import', 'panagea_compile_theme_css', 10 );
		add_action( 'redux/options/panagea/reset', 'panagea_compile_theme_css', 10 );
		add_action( 'redux/options/panagea/section/reset', 'panagea_compile_theme_css', 10 );

		add_filter( 'excerpt_length', 'panagea_excerpt_length', 999 );
	}
}

/*
 * change excerpt length
 */
function panagea_excerpt_length( $length ) {
	return 30;
}

/*
 * function to register required plugins
 */
if ( ! function_exists( 'panagea_register_required_plugins' ) ) {
	function panagea_register_required_plugins() {
		$plugins = array(
			array(
				'name'					=> 'PanageaBooking',
				'slug'					=> 'panagea-booking',
				'source'				=> 'https://c-themes.com/plugins/panagea-booking.zip',
				'required'				=> true,
				'force_activation'		=> false,
				'force_deactivation'	=> false,
				'version'				=> '1.1.8',
				'external_url'			=> '',
				'image_url'				=> PANAGEA_URI . '/img/admin/plugins/panagea_booking.jpg',
				'check_str'				=> 'Panagea_Booking'
			),
			array(
				'name'				=> 'Redux Framework',
				'slug'				=> 'redux-framework',
				'required'			=> true,
				'image_url'			=> PANAGEA_URI . '/img/admin/plugins/redux_options.jpg',
				'check_str'			=> 'ReduxFramework'
			),
			array(
				'name'				=> 'Meta Box',
				'slug'				=> 'meta-box',
				'required'			=> true,
				'image_url'			=> PANAGEA_URI . '/img/admin/plugins/metabox.jpg',
				'check_str'			=> 'RWMB_Loader'
			),
			array(
				'name'					=> 'WPBakery Page Builder',
				'slug'					=> 'js_composer',
				'source'				=> 'https://c-themes.com/plugins/js_composer.zip',
				'required'				=> true,
				'version'				=> '6.6.0',
				'force_activation'		=> false,
				'force_deactivation'	=> false,
				'external_url'			=> '',
				'image_url'				=> PANAGEA_URI . '/img/admin/plugins/visual_composer.jpg',
				'check_str'				=> 'Vc_Manager'
			),
			array(
				'name'					=> 'WooCommerce',
				'slug'					=> 'woocommerce',
				'required'				=> false,
				'image_url'				=> PANAGEA_URI . '/img/admin/plugins/woocommerce.jpg',
				'check_str'				=> 'WooCommerce'
			),
			array(
				'name'					=> 'Contact Form 7',
				'slug'					=> 'contact-form-7',
				'required'				=> true,
				'image_url'				=> PANAGEA_URI . '/img/admin/plugins/contact_form_7.jpg',
				'check_str'				=> 'WPCF7'
			),
			array(
				'name'					=> 'MailChimp for WordPress',
				'slug'					=> 'mailchimp-for-wp',
				'required'				=> true,
				'image_url'				=> PANAGEA_URI . '/img/admin/plugins/mailchimp-for-wp.jpg',
				'check_str'				=> 'MC4WP_MailChimp'
			),
			array(
				'name'					=> 'Social Login WordPress Plugin - AccessPress Social Login Lite',
				'slug'					=> 'accesspress-social-login-lite',
				'required'				=> false,
				'image_url'				=> PANAGEA_URI . '/img/admin/plugins/accesspress_social_login_lite.jpg',
				'check_str'				=> 'APSL_Lite_Class'
			),
			array(
				'name'					=> 'Revolution Slider',
				'slug'					=> 'revslider',
				'source'				=> 'https://c-themes.com/plugins/revslider.zip',
				'required'				=> true,
				'version'				=> '6.4.6',
				'force_activation'		=> false,
				'force_deactivation'	=> false,
				'external_url'			=> '',
				'image_url'				=> PANAGEA_URI . '/img/admin/plugins/revolution_slider.jpg',
				'check_str'				=> 'RevSliderFront'
			),
			array(
				'name'					=> 'WP Mail SMTP by WPForms',
				'slug'					=> 'wp-mail-smtp',
				'required'				=> false,
				'image_url'				=> PANAGEA_URI . '/img/admin/plugins/wp_mail_smtp.jpg',
				'check_str'				=> 'wp_mail_smtp'
			),
		);

		$config = array(
			'default_path'		=> '',
			'menu'				=> 'install-required-plugins',
			'has_notices'		=> true,
			'dismissable'		=> true,
			'dismiss_msg'		=> '',
			'is_automatic'		=> false,
			'message'			=> '',
			'strings'			=> array(
				'page_title'						=> esc_html__( 'Install Required Plugins', 'panagea' ),
				'menu_title'						=> esc_html__( 'Install Plugins', 'panagea' ),
				'installing'						=> esc_html__( 'Installing Plugin: %s', 'panagea' ), // %s = plugin name.
				'oops'								=> esc_html__( 'Something went wrong with the plugin API.', 'panagea' ),
				'notice_can_install_required'		=> _n_noop( 'This theme requires the following plugin: %1$s.', 'This theme requires the following plugins: %1$s.', 'panagea' ), // %1$s = plugin name(s).
				'notice_can_install_recommended'	=> _n_noop( 'This theme recommends the following plugin: %1$s.', 'This theme recommends the following plugins: %1$s.', 'panagea' ), // %1$s = plugin name(s).
				'notice_cannot_install'				=> _n_noop( 'Sorry, but you do not have the correct permissions to install the %s plugin. Contact the administrator of this site for help on getting the plugin installed.', 'Sorry, but you do not have the correct permissions to install the %s plugins. Contact the administrator of this site for help on getting the plugins installed.', 'panagea' ),
				'notice_can_activate_required'		=> _n_noop( 'The following required plugin is currently inactive: %1$s.', 'The following required plugins are currently inactive: %1$s.', 'panagea' ),
				'notice_can_activate_recommended'	=> _n_noop( 'The following recommended plugin is currently inactive: %1$s.', 'The following recommended plugins are currently inactive: %1$s.', 'panagea' ),
				'notice_cannot_activate'			=> _n_noop( 'Sorry, but you do not have the correct permissions to activate the %s plugin. Contact the administrator of this site for help on getting the plugin activated.', 'Sorry, but you do not have the correct permissions to activate the %s plugins. Contact the administrator of this site for help on getting the plugins activated.', 'panagea' ),
				'notice_ask_to_update'				=> _n_noop( 'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.', 'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.', 'panagea' ),
				'notice_cannot_update'				=> _n_noop( 'Sorry, but you do not have the correct permissions to update the %s plugin. Contact the administrator of this site for help on getting the plugin updated.', 'Sorry, but you do not have the correct permissions to update the %s plugins. Contact the administrator of this site for help on getting the plugins updated.', 'panagea' ),
				'install_link'						=> _n_noop( 'Begin installing plugin', 'Begin installing plugins', 'panagea' ),
				'activate_link'						=> _n_noop( 'Begin activating plugin', 'Begin activating plugins', 'panagea' ),
				'return'							=> esc_html__( 'Return to Required Plugins Installer', 'panagea' ),
				'plugin_activated'					=> esc_html__( 'Plugin activated successfully.', 'panagea' ),
				'complete'							=> esc_html__( 'All plugins installed and activated successfully. %s', 'panagea' ),
				'nag_type'							=> 'updated'
			)
		);

		tgmpa( $plugins, $config );

	}
}

/*
 * Return google map url with API key
*/
if ( ! function_exists( 'panagea_google_map_url' ) ) { 
	function panagea_google_map_url( $map_url ) { 

		if ( ! empty( panagea_get_opt( 'map_api_key' ) ) ) { 
			$map_url = '//maps.googleapis.com/maps/api/js?key=' . panagea_get_opt( 'map_api_key' );
		} else {

		}
		return $map_url;
	}
}

/*
 * is hotel module enabled
 */
if ( ! function_exists( 'panagea_is_hotel_enabled' ) ) {
	function panagea_is_hotel_enabled() {
		return apply_filters( 'panagea_is_hotel_enabled', in_array( 'hotel', panagea_get_available_modules() ) );
	}
}

/*
 * is tour module enabled
 */
if ( ! function_exists( 'panagea_is_tour_enabled' ) ) {
	function panagea_is_tour_enabled() {
		return apply_filters( 'panagea_is_tour_enabled', in_array( 'tour', panagea_get_available_modules() ) );
	}
}

/*
 * is restaurant module enabled
 */
if ( ! function_exists( 'panagea_is_restaurant_enabled' ) ) {
	function panagea_is_restaurant_enabled() {
		return apply_filters( 'panagea_is_restaurant_enabled', in_array( 'restaurant', panagea_get_available_modules() ) );
	}
}

/* function to get all modules that enabled */
if ( ! function_exists( 'panagea_get_available_modules' ) ) {
	function panagea_get_available_modules() {
		
		$modules = array();
		
		if ( empty( panagea_get_opt( 'disable_hotel' ) ) ) {
			$modules[] = 'hotel';
		}
		
		if ( empty( panagea_get_opt( 'disable_tour' ) ) ) {
			$modules[] = 'tour';
		}

		if ( empty( panagea_get_opt( 'disable_restaurant' ) ) ) {
			$modules[] = 'restaurant';
		}
		
		return $modules;
	}
}

/*
 * calculate review rate action and update it
 */
if ( ! function_exists( 'panagea_review_calculate_rating' ) ) {
	function panagea_review_calculate_rating( $post_id ) {
		global $wpdb;

		$sql = $wpdb->prepare( 'SELECT SUM(review_rating) AS review_rating, COUNT(id) AS review_count FROM ' . PANAGEA_REVIEWS_TABLE . ' WHERE status="approved" AND post_id=%d', $post_id );
		$review_data = $wpdb->get_row( $sql, ARRAY_A );

		$rating = 0;

		if ( ! empty( $review_data ) ) {
			$rating = round( $review_data['review_rating'] / $review_data['review_count'], 1 );
		}

		update_post_meta( $post_id, '_review', $rating );
	}
}

/*
 * get reviews
 */
if ( ! function_exists( 'panagea_get_reviews' ) ) {
	function panagea_get_reviews( $post_id ) {
		global $wpdb;

		$post_id = panagea_post_org_id( $post_id );

		$sql = $wpdb->prepare( 'SELECT * FROM ' . PANAGEA_REVIEWS_TABLE . ' WHERE status="approved" AND post_id=%d', $post_id );
		$review_data = $wpdb->get_results( $sql, ARRAY_A );
		
		return $review_data;		
	}
}

/**
 * get Panagea Theme Option Value
 */
if ( ! function_exists( 'panagea_get_opt' ) ) {

	function panagea_get_opt( $slug, $sub_slug = '' ) {
		global $panagea_options;

		if ( isset( $panagea_options[$slug] ) ) {
			if ( ! empty( $sub_slug ) && isset( $panagea_options[$slug][$sub_slug] ) ) {
				$panagea_opt_val = $panagea_options[$slug][$sub_slug];	
			} else {
				$panagea_opt_val = $panagea_options[$slug];	
			}
			return $panagea_opt_val;
		} else {
			return false;
		}
	}

}

if ( ! function_exists( 'panagea_get_date_format' ) ) {
	function panagea_get_date_format( $language='' ) {
		if ( ! empty( panagea_get_opt( 'date_format' ) ) ) {
			if ( $language == 'php' ) {
				switch ( panagea_get_opt( 'date_format' ) ) {
					case 'dd/mm/yyyy':
						return 'd/m/Y';
						break;
					case 'yyyy-mm-dd':
						return 'Y-m-d';
						break;
					case 'mm/dd/yyyy':
					default:
						return 'm/d/Y';
						break;
				}
			} else {
				return panagea_get_opt( 'date_format' );
			}
		} else {
			if ( $language == 'php' ) {
				return 'm/d/Y';
			} else {
				return 'mm/dd/yyyy';
			}
		}
	}
}

if ( ! function_exists( 'panagea_site_date_format' ) ) {
	function panagea_site_date_format() {
		return apply_filters( 'panagea_site_date_format', get_option( 'date_format' ) );
	}
}

/*
 * get site date format
 */
if ( ! function_exists( 'panagea_sanitize_date' ) ) {
	function panagea_sanitize_date( $input_date ) {
		$date_obj = date_create_from_format( panagea_get_date_format( 'php' ), $input_date );
		if ( ! $date_obj ) {
			return '';
		}
		return sanitize_text_field( $input_date );
	}
}

/*
 * function to make it enable d/m/Y strtotime
 */
if ( ! function_exists( 'panagea_strtotime' ) ) {
	function panagea_strtotime( $input_date ) {
		if ( panagea_get_date_format('php') == 'd/m/Y' ) {
			$input_date = str_replace( '/', '-', $input_date );
		}
		return strtotime( $input_date);
	}
}

/*
 * function to make it enable d/m/Y strtotime
 */
if ( ! function_exists( 'panagea_get_phptime' ) ) {
	function panagea_get_phptime( $input_date ) {
		if ( ! panagea_strtotime( $input_date ) ) {
			return '';
		}
		$return_value =  date( panagea_get_date_format( 'php' ), panagea_strtotime( $input_date ) );
		return $return_value;
	}
}

/*
 * get day interval
 */
if ( ! function_exists( 'panagea_get_day_interval' ) ) {
	function panagea_get_day_interval( $date_from, $date_to ) {
		$date_from = new DateTime( '@' . panagea_strtotime( $date_from ) );
		$date_to = new DateTime( '@' . panagea_strtotime( $date_to ) );
		$interval = $date_from->diff($date_to);
		return $interval->d;
	}
}

/*
 * get temporary table name
 */
if ( ! function_exists( 'panagea_get_temp_table_name' ) ) {
	function panagea_get_temp_table_name() {
		$temp_tbl_name = str_replace( ' ', '', 'Search_' . session_id() ); // Replaces all spaces with hyphens.
		return esc_sql( preg_replace('/[^A-Za-z0-9\-]/', '', $temp_tbl_name) ); // Removes special chars.
	}
}

/*
 * get order default values
 */
if ( ! function_exists( 'panagea_order_default_order_data' ) ) {
	function panagea_order_default_order_data( $type='new' ) {
		$default_order_data = array( 
			'first_name'			=> '',
			'last_name'				=> '',
			'email'					=> '',
			'phone'					=> '',
			'address1'				=> '',
			'address2'				=> '',
			'city'					=> '',
			'state'					=> '',
			'zip'					=> '',
			'country'				=> '',
			'special_requirements'	=> '',
			'post_id'				=> '',
			'total_adults'			=> '',
			'total_kids'			=> '',
			'total_price'			=> '',
			'deposit_price'			=> 0,
			'currency_code'			=> '',
			'exchange_rate'			=> 1,
			'deposit_price'			=> 0,
			'deposit_paid'			=> 1,
			'date_from'				=> '',
			'date_to'				=> '',
			'booking_no'			=> '',
			'pin_code'				=> '',
			'status'				=> 'new',
			'updated'				=> date( 'Y-m-d H:i:s' ),
		);

		if ( $type == 'new' ) {
			$temp = array( 
				'created'	=> date( 'Y-m-d H:i:s' ),
				'mail_sent'	=> '',
				'other'		=> '',
				'id'		=> '' 
			);

			$default_order_data = array_merge( $default_order_data, $temp );
		}

		return $default_order_data;
	}
}

/*
 * functions after theme setup
 */
if ( ! function_exists( 'panagea_after_setup_theme' ) ) {
	function panagea_after_setup_theme() {
		add_role( 'panagea_busowner', 'Business Owner' );
		$role = get_role( 'panagea_busowner' );
		$role->add_cap( 'read' );
		$role->add_cap( 'upload_files' );
		$role->add_cap( 'edit_posts' );
	}
}

/*
 * business owner user registration
 */
if ( ! function_exists( 'panagea_user_register' ) ) {
	function panagea_user_register( $user_id, $password = "", $meta = array() ) {
		if ( ! empty( $_POST['user_role'] ) && ( $_POST['user_role'] == 'business_owner') ) {
			$userdata = array();
			$userdata['ID'] = $user_id;
			$userdata['role'] = 'panagea_busowner';
			wp_update_user($userdata);
		}
	}
}

/*
 * Redirect users to "SignUp" page when they try to original Register form.
 */
if ( ! function_exists( 'panagea_register_form' ) ) {
    function panagea_register_form(){

        $http_post = ( 'POST' == $_SERVER['REQUEST_METHOD'] );

        if ( !$http_post ) { 
            $signup_url = add_query_arg( 'action', 'register', panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) );
            wp_redirect( $signup_url );
            exit;
        } else { 
            $error_code = '';
            $user_login = isset( $_POST['user_login'] ) ? $_POST['user_login'] : '';
            $user_email = isset( $_POST['user_email'] ) ? $_POST['user_email'] : '';

            $sanitized_user_login = sanitize_user( $user_login );

            $user_email = apply_filters( 'user_registration_email', $user_email );

            // Check the username
            if ( $sanitized_user_login == '' ) {
                $error_code = 'empty_username';
            } elseif ( ! ( $sanitized_user_login == $user_login && ! empty( $sanitized_user_login ) ) ) {
                $error_code = 'invalid_username';
            } elseif ( username_exists( $sanitized_user_login ) ) {
                $error_code = 'username_exists';
            } else {
                /** This filter is documented in wp-includes/user.php */
                $illegal_user_logins = array_map( 'strtolower', (array) apply_filters( 'illegal_user_logins', array() ) );
                if ( in_array( strtolower( $sanitized_user_login ), $illegal_user_logins ) ) {
                    $error_code = 'invalid_username';
                }
            }

            // Check the email address
            if ( $user_email == '' ) {
                $error_code = 'empty_email';
            } elseif ( ! is_email( $user_email ) ) {
                $error_code = 'invalid_email';
            } elseif ( email_exists( $user_email ) ) {
                $error_code = 'email_exists';
            }

            if ( ! empty( $error_code ) ) {
                $signup_url = add_query_arg( 'action', 'register', panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) );
                $signup_url = add_query_arg( 'error_code', $error_code, $signup_url );

                wp_redirect( $signup_url );
                exit;
            }
        }
    }
}

/*
 * Authentication function
 */
if ( ! function_exists( 'panagea_authenticate' ) ) {
    function panagea_authenticate( $user, $username, $password ){

        if ( ! empty( panagea_get_opt( 'login_page' ) ) && ( empty( $username ) || empty( $password ) ) && empty( $_GET['no_redirect'] ) ) {
            wp_redirect( add_query_arg( $_GET, panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) ) );
            exit;
        }
    }
}

/*
 * login failed function
 */
if ( ! function_exists( 'panagea_login_failed' ) ) {
    function panagea_login_failed( $user ) {
        global $panagea_options;

        if ( ! empty( panagea_get_opt( 'login_page' ) ) ) {
            wp_redirect( add_query_arg( array( 'login' => 'failed', 'user' => $user ), panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) ) );
            exit();
        }
    }
}
