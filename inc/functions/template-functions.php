<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/*
 * enqueue script function
 */
if ( ! function_exists( 'panagea_enqueue_scripts' ) ) {
	function panagea_enqueue_scripts() {

		$theme_version = panagea_theme_version();
		$custom_css = panagea_get_custom_css();

		$depends = array();
		$suffix = defined( 'WP_DEBUG' ) && WP_DEBUG ? '' : '.min';

		wp_enqueue_style( 'google-fonts', panagea_google_fonts(), array(), $theme_version, 'all' );
		wp_enqueue_style( 'font-awesome', PANAGEA_URI . '/css/font-awesome/css/font-awesome.min.css', NULL, '4.7.0', 'all' );
		wp_enqueue_style( 'panagea_style_icons', PANAGEA_URI . '/css/icon_fonts/css/all_icons.min.css' );		
		wp_enqueue_style( 'bootstrap_4.1', PANAGEA_URI . '/css/bootstrap.min.css' );
		wp_enqueue_style( 'jquery_ui', PANAGEA_URI .'/css/jquery-ui.min.css' );
		
		if ( is_multisite() ) {
			$blog_id = get_current_blog_id();
			wp_enqueue_style( 'panagea_style_main', PANAGEA_URI . '/css/theme' . $blog_id . '.css', array(), $theme_version, 'all' );
		} else {
			wp_enqueue_style( 'panagea_style_main', PANAGEA_URI . '/css/theme.css', array(), $theme_version, 'all' );
		}

		wp_enqueue_style( 'panagea_style_vendors', PANAGEA_URI . '/css/vendors.min.css' );
		wp_enqueue_style( 'panagea_style_custom', PANAGEA_URI . '/css/custom.css' );
		wp_enqueue_style( 'panagea_child_theme_css', get_stylesheet_directory_uri() . '/style.css' );

		if ( current_user_can( 'edit_theme_options' ) ) { 
			wp_enqueue_style( 'panagea_admin_bar', PANAGEA_URI . '/css/admin/admin_bar.css' );
		}

		wp_add_inline_style( 'panagea_style_main', $custom_css );

		if ( ! empty( panagea_get_opt( 'map_api_key' ) ) ) { 
			wp_enqueue_script( 'google_map', '//maps.googleapis.com/maps/api/js?key=' . panagea_get_opt( 'map_api_key' ), array(), '', true );
		} else { 
			wp_enqueue_script( 'google_map', '//maps.googleapis.com/maps/api/js', array(), '', true );
		}

		wp_enqueue_script( 'jquery-ui-autocomplete' );
		wp_enqueue_script( 'jquery_validate', PANAGEA_URI . '/js/jquery.validate.min.js', array( 'jquery' ), '', true );
		wp_enqueue_script( 'bootstrap', PANAGEA_URI . '/js/bootstrap.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'wow', PANAGEA_URI . '/js/wow.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'retina-replace', PANAGEA_URI . '/js/retina-replace.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'owl-carousel', PANAGEA_URI . '/js/owl.carousel.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'magnific-popup', PANAGEA_URI . '/js/jquery.magnific-popup.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'resize-sensor', PANAGEA_URI . '/js/ResizeSensor.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'theia-sticky-sidebar', PANAGEA_URI . '/js/theia-sticky-sidebar.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'sticky-kit', PANAGEA_URI . '/js/sticky-kit.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'icheck', PANAGEA_URI . '/js/icheck.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'jquery-mmenu', PANAGEA_URI . '/js/jquery.mmenu.all.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'jquery-nice-select', PANAGEA_URI . '/js/jquery.nice-select.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'ion-rangeslider', PANAGEA_URI . '/js/ion.rangeSlider.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'check-switchery', PANAGEA_URI . '/js/check.switchery.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'jquery-instagramfeed', PANAGEA_URI . '/js/jquery.instagramFeed.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'moment', PANAGEA_URI . '/js/moment.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'daterangepicker', PANAGEA_URI . '/js/daterangepicker.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'isotope', PANAGEA_URI . '/js/isotope.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'cookie', PANAGEA_URI . '/js/jquery.cookiebar.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'jquery-flexslider', PANAGEA_URI . '/js/jquery.flexslider.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'panagea_script_main', PANAGEA_URI . '/js/main' . $suffix . '.js', array( 'jquery' ), $theme_version, true );
		wp_localize_script( 'panagea_script_main', 'ajaxurl', admin_url( 'admin-ajax.php' ) );
		$ajax_nonce = wp_create_nonce( "panagea-ajax" );
		wp_localize_script( 'panagea_script_main', 'ajax_nonce', $ajax_nonce );

		$cookie_notification = panagea_get_opt( 'cookie_notification' );
		if ( ! empty( $cookie_notification ) ) {
			$cookie_notification_text = panagea_get_opt( 'cookie_notification_text' );
			$terms_page = panagea_get_opt( 'terms_page' );
			if ( ! empty( $terms_page ) ) {
				$terms_page_url = esc_url( panagea_get_permalink_clang( $terms_page ) );
			} else {
				$terms_page_url = '#';
			}
			$cookie_notification = array(
										'description'	=> $cookie_notification_text,
										'accept_text'	=> esc_html__( 'I accept', 'panagea' ),
										'policy_text'	=> esc_html__( 'Privacy Policy', 'panagea' ),
										'url'			=> $terms_page_url
									);
			wp_localize_script( 'panagea_script_main', 'cookie_notification', $cookie_notification );	
		}
		
		wp_localize_script( 'panagea_script_main', 'copyright_text', esc_html__( '© 2018 Panagea', 'panagea' ) );
		
		wp_enqueue_script( 'panagea_script_map', PANAGEA_URI . '/js/map' . $suffix . '.js', array( 'jquery' ), $theme_version, true );
		wp_localize_script( 'panagea_script_map', 'close_box_url', PANAGEA_IMAGE_URL . '/close_infobox.png' );
		wp_enqueue_script( 'infobox', PANAGEA_URI . '/js/infobox.min.js', array( 'jquery' ), $theme_version, true );
	}
}

/*
 * admin enqueue script function
 */
if ( ! function_exists( 'panagea_admin_scripts' ) ) { 
	function panagea_admin_scripts() { 

		wp_enqueue_style( 'panagea_admin_bar', PANAGEA_URI . '/css/admin/admin_bar.css' );
		wp_enqueue_style( 'panagea_admin_css', PANAGEA_URI . '/css/admin/admin.css' );
		wp_enqueue_style( 'panagea_vc_custom_css', PANAGEA_URI . '/css/admin/js_composer.css' );

		wp_enqueue_script( 'panagea_admin_js', PANAGEA_URI . '/js/admin/admin.js', array('jquery'), '', true );
		
		if ( class_exists( 'RWMB_Loader' ) ) {
			wp_enqueue_script( 'rwmb', RWMB_JS_URL . 'script.js', array( 'jquery' ), RWMB_VER, true );
			wp_enqueue_script( 'rwmb-clone', RWMB_JS_URL . 'clone.js', array( 'jquery-ui-sortable' ), RWMB_VER, true );
			RWMB_Date_Field::admin_enqueue_scripts();
		}
		wp_enqueue_script( 'wp-color-picker' );

	}
}

/*
 * get header image src function
 */
if ( ! function_exists( 'panagea_get_header_image_src' ) ) {
	function panagea_get_header_image_src( $post_id = 0, $size = 'full' ) {

		if ( empty( $post_id ) ) {
			global $post;
			$post_id = $post->ID;
		}

		$header_img_ids = get_post_meta( $post_id, '_header_image', true );
		if ( ! empty( $header_img_ids ) ) {
			$header_img = wp_get_attachment_image_src( $header_img_ids, $size );
			return $header_img[0];
		}

		if ( 'hotel' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'hotel_header_img' ) ) ) {
				return panagea_get_opt( 'hotel_header_img', 'url' );
			}
		} elseif ( 'tour' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'tour_header_img' ) ) ) {
				return panagea_get_opt( 'tour_header_img', 'url' );	
			}
		} elseif ( 'restaurant' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'restaurant_header_img' ) ) ) {
				return panagea_get_opt( 'restaurant_header_img', 'url' );	
			}
		} elseif ( 'product' == get_post_type( $post_id ) ) { 
			if ( ! empty( panagea_get_opt( 'product_header_img' ) ) ) {
				return panagea_get_opt( 'product_header_img', 'url' );
			}
		} elseif ( 'post' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'post_header_img' ) ) ) {
				return panagea_get_opt( 'post_header_img', 'url' );
			}
		} elseif ( 'page' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'page_header_img' ) ) ) {
				return panagea_get_opt( 'page_header_img', 'url' );
			}
		}

		if ( is_post_type_archive( 'tour' ) ) {
			if ( ! empty( panagea_get_opt( 'tour_header_img' ) ) ) {
				return panagea_get_opt( 'tour_header_img', 'url' );
			}
		} elseif ( is_post_type_archive( 'restaurant' ) ) {
			if ( ! empty( panagea_get_opt( 'restaurant_header_img' ) ) ) {
				return panagea_get_opt( 'restaurant_header_img', 'url' );
			}
		} elseif ( is_post_type_archive( 'hotel' ) ) {
			if ( ! empty( panagea_get_opt( 'hotel_header_img' ) ) ) {
				return panagea_get_opt( 'hotel_header_img', 'url' );
			}
		} elseif ( class_exists( 'WooCommerce' ) && is_shop() ) {
			if ( ! empty( panagea_get_opt( 'shop_header_img' ) ) ) {
				return panagea_get_opt( 'shop_header_img', 'url' );
			}
		} elseif ( is_archive() || is_home() ) {
			if ( ! empty( panagea_get_opt( 'blog_header_img' ) ) ) {
				return panagea_get_opt( 'blog_header_img', 'url' );
			}
		}

		if ( ! empty( panagea_get_opt( 'header_img' ) ) ) {
			return panagea_get_opt( 'header_img', 'url' );
		}

		return '';
	}
}

/*
 * get header image height function
 */
if ( ! function_exists( 'panagea_get_header_image_height' ) ) {
	function panagea_get_header_image_height( $post_id = 0 ) {

		if ( empty( $post_id ) ) {
			global $post;
			$post_id = $post->ID;
		}

		$post_header_img_height = get_post_meta( $post_id, '_header_image_height', true );
		if ( ! empty( $post_header_img_height ) && is_numeric( $post_header_img_height ) ) {
			return $post_header_img_height;
		}

		if ( 'hotel' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'hotel_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'hotel_header_img_height' )['height'] );
			}
		} elseif ( 'tour' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'tour_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'tour_header_img_height' )['height'] );
			}
		} elseif ( 'restaurant' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'restaurant_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'restaurant_header_img_height' )['height'] );
			}
		} elseif ( 'product' == get_post_type( $post_id ) ) { 
			if ( ! empty( panagea_get_opt( 'product_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'product_header_img_height' )['height'] );
			}
		} elseif ( 'post' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'post_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'post_header_img_height' )['height'] );
			}
		} elseif ( 'page' == get_post_type( $post_id ) ) {
			if ( ! empty( panagea_get_opt( 'page_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'page_header_img_height' )['height'] );
			}
		}

		if ( is_post_type_archive( 'tour' ) ) {
			if ( ! empty( panagea_get_opt( 'tour_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'tour_header_img_height' )['height'] );
			}
		} elseif ( is_post_type_archive( 'restaurant' ) ) {
			if ( ! empty( panagea_get_opt( 'restaurant_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'restaurant_header_img_height' )['height'] );
			}
		} elseif ( is_post_type_archive( 'hotel' ) ) {
			if ( ! empty( panagea_get_opt( 'hotel_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'hotel_header_img_height' )['height'] );
			}
		} elseif ( class_exists( 'WooCommerce' ) && is_shop() ) {
			if ( ! empty( panagea_get_opt( 'shop_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'shop_header_img_height' )['height'] );
			}
		} elseif ( is_archive() || is_home() ) {
			if ( ! empty( panagea_get_opt( 'blog_header_img_height' ) ) ) {
				return intval( panagea_get_opt( 'blog_header_img_height' )['height'] );
			}
		}

		if ( ! empty( panagea_get_opt( 'header_img_height' ) ) ) {
			return intval( panagea_get_opt( 'header_img_height' )['height'] );
		}
		
		return 620;
	}
}

/*
 * get header content
 */
if ( ! function_exists( 'panagea_get_header_content' ) ) {
	function panagea_get_header_content( $post_id = 0 ) {

		if ( empty( $post_id ) ) {
			global $post;
			$post_id = $post->ID;
		}

		$post_header_content = get_post_meta( $post_id, '_header_content', true );
		if ( ! empty( $post_header_content ) ) {
			return do_shortcode( '[html_block block_id="' . $post_header_content . '"]' );
		}

		if ( is_archive() || is_home() || is_search() ) {
			if ( is_post_type_archive( 'tour' ) ) {
				if ( ! empty( panagea_get_opt( 'tour_header_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'tour_header_content' ) . '"]' );
				}
			} elseif ( is_post_type_archive( 'restaurant' ) ) {
				if ( ! empty( panagea_get_opt( 'restaurant_header_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'restaurant_header_content' ) . '"]' );
				}
			} elseif ( is_post_type_archive( 'hotel' ) ) {
				if ( ! empty( panagea_get_opt( 'hotel_header_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'hotel_header_content' ) . '"]' );
				}
			} elseif ( class_exists( 'WooCommerce' ) && is_shop() ) {
				if ( ! empty( panagea_get_opt( 'shop_header_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'shop_header_content' ) . '"]' );
				}
			} else {
				if ( ! empty( panagea_get_opt( 'blog_header_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'blog_header_content' ) . '"]' );
				}
			}
		}
		
		return '';
	}
}

/*
 * get bottom content
 */
if ( ! function_exists( 'panagea_get_bottom_content' ) ) {
	function panagea_get_bottom_content( $post_id = 0 ) {
		
		if ( empty( $post_id ) ) {
			global $post;
			$post_id = $post->ID;
		}

		$post_bottom_content = get_post_meta( $post_id, '_bottom_content', true );
		if ( ! empty( $post_bottom_content ) ) {
			return do_shortcode( '[html_block block_id="' . $post_bottom_content . '"]' );
		}

		if ( is_archive() || is_home() || is_search() ) {
			if ( is_post_type_archive( 'tour' ) ) {
				if ( ! empty( panagea_get_opt( 'tour_bottom_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'tour_bottom_content' ) . '"]' );
				}
			} elseif ( is_post_type_archive( 'restaurant' ) ) {
				if ( ! empty( panagea_get_opt( 'restaurant_bottom_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'restaurant_bottom_content' ) . '"]' );
				}
			} elseif ( is_post_type_archive( 'hotel' ) ) {
				if ( ! empty( panagea_get_opt( 'hotel_bottom_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'hotel_bottom_content' ) . '"]' );
				}
			} elseif ( class_exists( 'WooCommerce' ) && is_shop() ) {
				if ( ! empty( panagea_get_opt( 'shop_bottom_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'shop_bottom_content' ) . '"]' );
				}
			} else {
				if ( ! empty( panagea_get_opt( 'blog_bottom_content' ) ) ) {
					return do_shortcode( '[html_block block_id="' . panagea_get_opt( 'blog_bottom_content' ) . '"]' );
				}
			}
		}
		
		return '';
	}
}

/*
 * body_class filter
 */
if ( ! function_exists( 'panagea_body_class' ) ) {
	function panagea_body_class( $classes ) {
		return $classes;
	}
}

/*
 * body_class filter
 */
if ( ! function_exists( 'panagea_inline_script' ) ) {
	function panagea_inline_script() {

		if ( ! empty( panagea_get_opt( 'custom_js' ) ) ) {
			wp_add_inline_script( 'panagea_script_main', panagea_get_opt( 'custom_js' ) );
		}
	}
}

/*
 * get custom css to add inline css
 */
if ( ! function_exists( 'panagea_get_custom_css' ) ) {
	function panagea_get_custom_css() {

		$custom_css = "";
		// site custom css
		if ( ! empty( panagea_get_opt( 'custom_css' ) ) ) {
			$custom_css .= panagea_get_opt( 'custom_css' );
		}
		// post custom css
		$custom_css .= get_post_meta( get_queried_object_id(), '_custom_css', true );
		return $custom_css;
	}
}


/*
 * get logo url function
 */
if ( ! function_exists( 'panagea_logo_url' ) ) {
	function panagea_logo_url() {
		
		$url = '';
		if ( ! empty( panagea_get_opt( 'logo' ) ) && ! empty( panagea_get_opt( 'logo', 'url' ) ) ) {
			$url = panagea_get_opt( 'logo', 'url' );
		} else {
			$url = PANAGEA_IMAGE_URL . '/logo.png';
		}
		return $url;
	}
}

/*
 * get logo url function
 */
if ( ! function_exists( 'panagea_logo_sticky_url' ) ) {
	function panagea_logo_sticky_url() {

		if ( ! empty( panagea_get_opt( 'logo_sticky' ) ) && ! empty( panagea_get_opt( 'logo_sticky', 'url' ) ) ) {
			$url = panagea_get_opt( 'logo_sticky', 'url' );
		} else {
			$url = PANAGEA_IMAGE_URL . '/logo_sticky.png';
		}
		return $url;
	}
}

/*
 * get logo url function
 */
if ( ! function_exists( 'panagea_favicon_url' ) ) {
	function panagea_favicon_url() {

		if ( ! empty( panagea_get_opt( 'favicon' ) ) && ! empty( panagea_get_opt( 'favicon', 'url' ) ) ) {
			$url = panagea_get_opt( 'favicon', 'url' );
		} else {
			$url = PANAGEA_IMAGE_URL . '/favicon.ico';
		}

		return $url;
	}
}

/*
 * get login page url function
 */
if ( ! function_exists( 'panagea_login_url' ) ) {
	function panagea_login_url() {

		$login_url = '';
		if ( ! empty( panagea_get_opt( 'modal_login' ) ) ) {
			$login_url = '#sign-in-dialog';
		} else {
			if ( ! empty( panagea_get_opt( 'login_page' ) ) ) {
				$login_url = panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) );
			} else {
				$login_url = wp_login_url( panagea_redirect_url() );
			}
		}

		return $login_url;
	}
}

/*
 * get login page url function
 */
if ( ! function_exists( 'panagea_redirect_url' ) ) {
	function panagea_redirect_url() {
		
		if ( ! empty( panagea_get_opt( 'redirect_page' ) ) ) {
			return panagea_get_permalink_clang( panagea_get_opt( 'redirect_page' ) );
		} else {
			return panagea_get_current_page_url();
		}
	}
}

/*
 * get signup page url function
 */
if ( ! function_exists( 'panagea_signup_url' ) ) {
	function panagea_signup_url() {
		
		$signup_url = '';
		if ( ! get_option('users_can_register') ) {
			return $signup_url;
		}
		if ( ! empty( panagea_get_opt( 'modal_login' ) ) ) {
			$signup_url = '#panagea-signup';
		} else {
			if ( ! empty( panagea_get_opt( 'login_page' ) ) ) {
				$signup_url = add_query_arg( 'action', 'register', panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) );
			} else {
				$signup_url = wp_registration_url();
			}
		}
		return $signup_url;
	}
}

/*
 * get redirect page after login page url function
 */
if ( ! function_exists( 'panagea_start_page_url' ) ) {
	function panagea_start_page_url() {
		
		$start_page_url = '';
		if ( ! empty( panagea_get_opt( 'redirect_page' ) ) ) {
			$start_page_url = panagea_get_permalink_clang( panagea_get_opt( 'redirect_page' ) );
		} else {
			$start_page_url = esc_url( home_url('/') );
		}
		return $start_page_url;
	}
}

/*
 * get wishlist page url function
 */
if ( ! function_exists( 'panagea_wishlist_page_url' ) ) {
	function panagea_wishlist_page_url() {

		$wishlist_page = '';
		if ( ! empty( panagea_get_opt( 'wishlist' ) ) ) {
			$wishlist_page = panagea_get_permalink_clang( panagea_get_opt( 'wishlist' ) );
		}
		
		return $wishlist_page;
	}
}

/**
 * get Theme Version
 */
if ( ! function_exists( 'panagea_theme_version' ) ) {
	function panagea_theme_version() {
		$panagea_theme = wp_get_theme();
		return $panagea_theme->get( 'Version' );
	}
}

/**
 * register Google Fonts
 */
if ( ! function_exists( 'panagea_google_fonts' ) ) {

	function panagea_google_fonts() {
		
		$fonts_url = '';
		$body_font_base = panagea_get_opt( 'body_font_base' );
		$menu_font = panagea_get_opt( 'menu-font' );
		$menu_popup_font = panagea_get_opt( 'menu-popup-font' );

		if ( isset( $body_font_base ) || isset( $menu_font ) || isset( $menu_popup_font ) ) {
			$body_font_base_family = $body_font_base['font-family'];
			$body_font_base_weight = "700,600,500,400,300";

			$menu_font_family = $menu_font['font-family'];
			$menu_font_weight = $menu_font['font-weight'];

			$menu_popup_font_family = $menu_popup_font['font-family'];
			$menu_popup_font_weight = $menu_popup_font['font-weight'];

			$font_families = array();

			if ( 'true' == $body_font_base['google'] || '1' == $body_font_base['google'] ) { 
				$font_families[] = $body_font_base_family . ':' . $body_font_base_weight;
			};

			if ( 'true' == $menu_font['google'] || '1' == $menu_font['google'] ) { 
				$font_families[] = $menu_font_family . ':' . $menu_font_weight;
			};

			if ( 'true' == $menu_popup_font['google'] || '1' == $menu_popup_font['google'] ) { 
				$font_families[] = $menu_popup_font_family . ':' . $menu_popup_font_weight;
			};

			// Remove duplicate values
			$font_families = array_unique( $font_families );

			// Combine multiple fonts into one request

			$query_args = array( 
				'family' => implode( '|', $font_families ),
			);

			$fonts_url = add_query_arg( $query_args, '//fonts.googleapis.com/css' );

			return esc_url_raw( $fonts_url );
		}

		return '';
	}
}

if ( ! function_exists( 'panagea_body_classes' ) ) { 
	function panagea_body_classes( $classes ) { 
		global $post;

		if ( is_single() ) { 
			if ( is_singular( 'product' ) ) { 
				$enable_header_img = get_post_meta( $post->ID, '_show_header_image', true );

				if ( $enable_header_img == 'show' || empty( $enable_header_img ) ) { 
					$header_img_src = panagea_get_header_image_src( $post->ID );

					if ( empty( $header_img_src ) ) { 
						$classes[] = 'no-header-image';
					} 
				} else { 
					$classes[] = 'no-header-image';
				}
			} else { 
				$header_img_src = panagea_get_header_image_src( $post->ID );

				if ( empty( $header_img_src ) ) { 
					$classes[] = 'no-header-image';
				} 
			}
		} else { 
			$header_img_src = panagea_get_header_image_src( 'archive' );

			if ( empty( $header_img_src ) ) { 
				$classes[] = 'no-header-image';
			} 
		}
		
		if ( empty( panagea_get_opt( 'header_sticky' ) ) ) { 
			$classes[] = ' no-sticky-header';
		}

		return $classes;
	}
}

/*
 * get extra body classes after check if there's header image
 */
if ( ! function_exists( 'panagea_get_extra_body_class' ) ) { 
	function panagea_get_extra_body_class() { 
		global $post;

		$body_class = '';

		if ( is_single() ) { 
			if ( is_singular( 'product' ) ) { 
				$enable_header_img = get_post_meta( $post->ID, '_show_header_image', true );

				if ( $enable_header_img == 'show' || empty( $enable_header_img ) ) { 
					$header_img_src = panagea_get_header_image_src( $post->ID );

					if ( empty( $header_img_src ) ) { 
						$body_class = 'no-header-image';
					} 
				} else { 
					$body_class = 'no-header-image';
				}
			} else { 
				$header_img_src = panagea_get_header_image_src( $post->ID );

				if ( empty( $header_img_src ) ) { 
					$body_class = 'no-header-image';
				} 
			}
		} else { 
			$header_img_src = panagea_get_header_image_src( 'archive' );

			if ( empty( $header_img_src ) ) { 
				$body_class = 'no-header-image';
			} 
		}
		
		if ( empty( panagea_get_opt( 'header_sticky' ) ) ) { 
			$body_class .= ' no-sticky-header';
		}

		return $body_class;
	}
}

/*
 * get header logo height
 */
if ( ! function_exists( 'panagea_get_header_logo_height' ) ) {
	function panagea_get_header_logo_height() {
		
		$height = 36;
		
		if ( ! empty( panagea_get_opt( 'logo_size_header' ) ) && is_array( panagea_get_opt( 'logo_size_header' ) ) && isset( panagea_get_opt( 'logo_size_header' )['height'] ) ) {
			$height = intval( panagea_get_opt( 'logo_size_header' )['height'] );
			if ( empty( $height ) ) {
				$height = 36;
			}
		}
		
		return $height;
	}
}

/*
 * get header logo width
 */
if ( ! function_exists( 'panagea_get_header_logo_width' ) ) {
	function panagea_get_header_logo_width() {
		
		$width = 150;
		
		if ( ! empty( panagea_get_opt( 'logo_size_header' ) ) && is_array( panagea_get_opt( 'logo_size_header' ) ) && isset( panagea_get_opt( 'logo_size_header' )['width'] ) ) {
			$width = intval( panagea_get_opt( 'logo_size_header' )['width'] );
			if ( empty( $width ) ) {
				$width = 150;
			}
		}
		
		return $width;
	}
}

/*
 * get header image height function
 */
if ( ! function_exists( 'panagea_get_sidebar_position' ) ) {
	function panagea_get_sidebar_position( $post_id = 0 ) {
		
		if ( empty( $post_id ) ) {
			global $post;
			$post_id = $post->ID;
		}
		
		if ( 'blog' == $post_id ) {
			return ( ! empty( panagea_get_opt( 'blog_page_layout' ) ) ) ? panagea_get_opt( 'blog_page_layout' ) : 'left';
		}elseif ( 'shop' == $post_id ) {
			return ( ! empty( panagea_get_opt( 'shop_page_layout' ) ) ) ? panagea_get_opt( 'shop_page_layout' ) : 'left';
		} else {
			
			$sidebar_position = get_post_meta( $post_id, '_panagea_sidebar_position', true );
			
			if ( ! empty( $sidebar_position ) && ( 'default' != $sidebar_position ) ) {
				return $sidebar_position;
			}
			if ( 'post' == get_post_type( $post_id ) ) {
				return ( ! empty( panagea_get_opt( 'def_post_layout' ) ) ) ? panagea_get_opt( 'def_post_layout' ) : 'left';
			} elseif ( 'page' == get_post_type( $post_id ) ) {
				return ( ! empty( panagea_get_opt( 'def_page_layout' ) ) ) ? panagea_get_opt( 'def_page_layout' ) : 'left';
			} elseif ( 'product' == get_post_type( $post_id ) ) { 
				return ( ! empty( panagea_get_opt( 'product_page_layout' ) ) ) ? panagea_get_opt( 'product_page_layout' ) : 'right';
			}
		}
		
		return 'left';
	}
}

/*
 * get current page url
 */
if ( ! function_exists( 'panagea_get_current_page_url' ) ) {
	function panagea_get_current_page_url() {
		global $wp;
		
		return esc_url( home_url( add_query_arg( array(), $wp->request ) ) );
	}
}

/*
 * template locate and include function
 */
if ( ! function_exists( 'panagea_get_template' ) ) {
	function panagea_get_template( $template_name, $template_path = '' ) {
		$template = locate_template(
			array(
				trailingslashit( $template_path ) . $template_name,
				$template_name
			)
		);
		include( $template );
	}
}

/*
 * redirect home function
 */
if ( ! function_exists( 'panagea_redirect_home' ) ) {
	function panagea_redirect_home() {
		wp_redirect( esc_url( home_url('/') ) );
		exit;
	}
}

if ( ! function_exists( 'panagea_show404' ) ) {
	function panagea_show404( $template ) {
		global $wp_query;

		$template404 = $template;

		if ( ! empty( panagea_get_opt( '404_page' ) ) ) {
			$wp_query = null;
			$wp_query = new WP_Query();
			$wp_query->query( 'page_id=' . panagea_get_opt( '404_page' ) );
			$wp_query->the_post();
			$template404 = get_page_template();
			rewind_posts();
		}
		
		return $template404;
	}
}

/*
 * get avatar function
 */
if ( ! function_exists( 'panagea_get_avatar' ) ) {
	function panagea_get_avatar( $user_data ) {
		if ( empty( $user_data['size'] ) ) {
			$size = 80;
		} else {
			$size = $user_data['size'];
		}

		$photo = '';
		$class = '';
		if ( ! empty( $user_data['class'] ) ) {
			$class = $user_data['class'];
		}
		
		if ( ! empty( $user_data['id'] ) ) {
			$photo_url = get_user_meta( $user_data['id'], 'photo_url', true );
			if ( ! empty( $photo_url ) ) {
				$photo = '<img width="' . esc_attr( $size ) . '" height="' . esc_attr( $size ) . '" alt="' . esc_attr__( 'avatar', 'panagea' ) . '" src="' . esc_attr( $photo_url ) . '" class="' . esc_attr( $class ) . '">';
			}
		}
		if ( empty( $photo ) ) {
			$photo = panagea_get_default_avatar( $user_data['email'], $size, $class );
		}
		return $photo;
	}
}

/*
 * check if gravatar exists function
 */
if ( ! function_exists( 'panagea_get_default_avatar' ) ) {
	function panagea_get_default_avatar( $email, $size=96, $class='' ) {

		return get_avatar( $email, $size );
	}
}

/*
 * get review text based on review rating
 */
if ( ! function_exists( 'panagea_get_review_based_text' ) ) {
	function panagea_get_review_based_text( $review ) {
		$review_base_text = array(
							'0'		=> esc_html__( 'No Rating', 'panagea' ),
							'1'		=> esc_html__( 'Accursed', 'panagea' ),
							'2'		=> esc_html__( 'Bad', 'panagea' ),
							'3'		=> esc_html__( 'Poor', 'panagea' ),
							'4'		=> esc_html__( 'Subpar', 'panagea' ),
							'5' 	=> esc_html__( 'Mediocre', 'panagea' ),
							'6'		=> esc_html__( 'Alright', 'panagea' ),
							'7'		=> esc_html__( 'Good', 'panagea' ),
							'8'		=> esc_html__( 'Great', 'panagea' ),
							'9'		=> esc_html__( 'Superb', 'panagea' ),
							'10'	=> esc_html__( 'Sterling', 'panagea' ),
						);
		return $review_base_text[round( $review )];
	}
}

/*
 * register default side bars
 */
if ( ! function_exists( 'panagea_register_sidebar' ) ) {
	function panagea_register_sidebar() {

		$args = array(
			'name'			=> esc_html__( 'Blog Sidebar', 'panagea' ),
			'id'			=> 'sidebar-post',
			'description'	=> '',
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="widget %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h4 class="widgettitle">',
			'after_title'	=> '</h4>' );
		register_sidebar( $args );

		$args = array(
			'name'			=> esc_html__( 'Hotel Sidebar', 'panagea' ),
			'id'			=> 'sidebar-hotel',
			'description'	=> esc_html__( 'This will be shown on the hotel detail page', 'panagea' ),
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="widget %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h4 class="widgettitle">',
			'after_title'	=> '</h4>' );
		register_sidebar( $args );

		$args = array(
			'name'			=> esc_html__( 'Tour Sidebar', 'panagea' ),
			'id'			=> 'sidebar-tour',
			'description'	=> esc_html__( 'This will be shown on the tour detail page', 'panagea' ),
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="widget %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h4 class="widgettitle">',
			'after_title'	=> '</h4>' );
		register_sidebar( $args );

		$args = array(
			'name'			=> esc_html__( 'Restaurant Sidebar', 'panagea' ),
			'id'			=> 'sidebar-restaurant',
			'description'	=> esc_html__( 'This will be shown on the restaurant detail page', 'panagea' ),
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="widget %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h4 class="widgettitle">',
			'after_title'	=> '</h4>' );
		register_sidebar( $args );

		$args = array(
			'name'			=> esc_html__( 'Footer Widget 1', 'panagea' ),
			'id'			=> 'sidebar-footer-1',
			'description'	=> '',
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="small-box %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h3 class="widgettitle">',
			'after_title'	=> '</h3>' );
		register_sidebar( $args );

		$args = array(
			'name'			=> esc_html__( 'Footer Widget 2', 'panagea' ),
			'id'			=> 'sidebar-footer-2',
			'description'	=> '',
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="small-box %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h3 class="widgettitle">',
			'after_title'	=> '</h3>' );
		register_sidebar( $args );

		$args = array(
			'name'			=> esc_html__( 'Footer Widget 3', 'panagea' ),
			'id'			=> 'sidebar-footer-3',
			'description'	=> '',
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="small-box %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h3 class="widgettitle">',
			'after_title'	=> '</h3>' );
		register_sidebar( $args );

		$args = array(
			'name'			=> esc_html__( 'Footer Widget 4', 'panagea' ),
			'id'			=> 'sidebar-footer-4',
			'description'	=> '',
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="small-box %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h3 class="widgettitle">',
			'after_title'	=> '</h3>' );
		register_sidebar( $args );

		$args = array(
			'name'			=> esc_html__( 'Footer Widget 5', 'panagea' ),
			'id'			=> 'sidebar-footer-5',
			'description'	=> '',
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="small-box %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h3 class="widgettitle">',
			'after_title'	=> '</h3>' );
		register_sidebar( $args );

		$args = array(
			'name'			=> esc_html__( 'FAQ', 'panagea' ),
			'id'			=> 'panagea-custom-sidebar-faq',
			'description'	=> '',
			'class'			=> '',
			'before_widget'	=> '<div id="%1$s" class="small-box %2$s">',
			'after_widget'	=> '</div>',
			'before_title'	=> '<h3 class="widgettitle">',
			'after_title'	=> '</h3>' );
		register_sidebar( $args );
	}
}

/*
 * Breadcrumbs
 */
if ( ! function_exists( 'panagea_breadcrumbs' ) ) {
	function panagea_breadcrumbs() {
		if ( empty( panagea_get_opt( 'header_breadcrumb' ) ) ) {
			return;
		}

		global $post;
		if ( is_home() ) {}
		else {
			echo '<div id="position"><div class="container">';
			echo '<ul>';

			if ( ! is_front_page() ) {
				echo '<li><a href="' . esc_url( home_url('/') ) . '" title="' . esc_attr__( 'Home', 'panagea' ) . '">' . esc_html__( 'Home', 'panagea' ) . '</a></li>';
			}

			if( is_single() ) {
				if ( ( 'post' == $post->post_type ) ) {
					// default blog post breadcrumb
					$categories_1 = get_the_category( $post->ID );

					if( $categories_1 ):
						foreach( $categories_1 as $cat_1 ):
							$cat_1_ids[] = $cat_1->term_id;
						endforeach;
						$cat_1_line = implode( ',', $cat_1_ids );
					endif;

					$categories = get_categories( array(
						'include' => $cat_1_line,
						'orderby' => 'id'
					) );

					if ( $categories ) {
						foreach ( $categories as $cat ) {
							$cats[] = '<li><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '" title="' . esc_attr( $cat->name ) . '">' . $cat->name . '</a></li>';
						}
						echo wp_kses_post( join( '', $cats ) );
					}

					echo '<li class="active">' . esc_html( get_the_title() ) . '</li>';
				} else if ( 'product' == $post->post_type ) {
					// product page breadcrumb
					global $woocommerce;

					$shop_page_id = 0;
					if ( version_compare( $woocommerce->version, '3.0', ">=" ) ) {
						$shop_page_id = wc_get_page_id( 'shop' );
					} else { 
						$shop_page_id = woocommerce_get_page_id( 'shop' );
					}

					echo '<li><a href="' . get_permalink( $shop_page_id ) . '" title="' . esc_attr( get_the_title( $shop_page_id ) ) . '">' . esc_html__( 'Shop', 'panagea' ) . '</a></li>';

					$categories = get_the_terms( $post->ID, 'product_cat' );
					$category   = '';

					if ( $categories ) { 
						$max_count = 0;

						foreach ( $categories as $cat ) {
							if ( $max_count < $cat->count ) { 
								$max_count  = $cat->count;
								$category   = $cat;
							}
						}

						$cats   = array();
						$cats[] = '<li><a href="' . esc_url( get_term_link( $category->term_id ) ) . '" title="' . esc_attr( $category->name ) . '">' . $category->name . '</a></li>';

						$parent_cats = get_ancestors( $category->term_id, 'product_cat', 'taxonomy' );

						if ( $parent_cats ) { 
							foreach ( $parent_cats as $key => $parent_cat ) {
								$term = get_term( $parent_cat, 'product_cat' );
								array_unshift( $cats, '<li><a href="' . esc_url( get_term_link( $parent_cat ) ) . '" title="' . esc_attr( $term->name ) . '">' . $term->name . '</a></li>' );
							}
						}

						echo wp_kses_post( join( '', $cats ) );
					}

					echo '<li class="active">' . esc_html( get_the_title() ) . '</li>';
				} else if ( 'tour' == $post->post_type ) {
					echo '<li><a href="' . get_post_type_archive_link( 'tour' ) . '" title="' . esc_attr__( 'Tours', 'panagea' ) . '">' .esc_html__( 'Tours', 'panagea' ) . '</a></li>';
					echo '<li class="active">' . esc_html( get_the_title() ) . '</li>';
				} else if ( 'restaurant' == $post->post_type ) {
					echo '<li><a href="' . get_post_type_archive_link( 'restaurant' ) . '" title="' . esc_attr__( 'Restaurants', 'panagea' ) . '">' . esc_html__( 'Restaurants', 'panagea' ) . '</a></li>';
					echo '<li class="active">' . esc_html( get_the_title() ) . '</li>';
				} else if ( 'hotel' == $post->post_type ) {
					echo '<li><a href="' . get_post_type_archive_link( 'hotel' ) . '" title="' . esc_attr__( 'Hotels', 'panagea' ) . '">' . esc_html__( 'Hotels', 'panagea' ) . '</a></li>';
					echo '<li class="active">' . esc_html( get_the_title() ) . '</li>';
				} else {
					// other single post breadcrumb
					echo '<li class="active">' . esc_html( get_the_title() ) . '</li>';
				}
			}

			if ( is_page() && ! is_front_page() ) {
				$parents = array();
				$parent_id = $post->post_parent;
				while ( $parent_id ) {
					$_page = get_page( $parent_id );
					$parents[] = '<li><a href="' . esc_url( panagea_get_permalink_clang( $_page->ID ) ) . '" title="' . esc_attr( get_the_title( $_page->ID ) ) . '">' . esc_html( get_the_title( $_page->ID ) ) . '</a></li>';
					$parent_id = $_page->post_parent;
				}
				$parents = array_reverse( $parents );
				echo wp_kses_post( join( '', $parents ) );
				echo '<li class="active">' . esc_html( get_the_title() ) . '</li>';
			}

			if ( is_category() ) {
				$parents    = array();
				$category   = get_category( get_query_var( 'cat' ) );
				$parent_cat = $category;

				while( ! empty( $parent_cat->parent ) ) {
					$parent_cat = get_category( $parent_cat->parent );
					$parents[]  = '<li><a href="' . esc_url( get_category_link( $parent_cat->cat_ID ) ) . '">' . $parent_cat->cat_name . '</a></li>';
				}

				$parents = array_reverse( $parents );
				echo wp_kses_post( join( '', $parents ) );

				echo '<li class="active">' . esc_html( $category->cat_name ) . '</li>';
			}

			if ( is_tax() ) {
				if ( is_tax( 'product_cat' ) ) { 
					global $woocommerce;

					$shop_page_id = 0;
					if ( version_compare( $woocommerce->version, '3.0', ">=" ) ) {
						$shop_page_id = wc_get_page_id( 'shop' );
					} else { 
						$shop_page_id = woocommerce_get_page_id( 'shop' );
					}

					echo '<li><a href="' . get_permalink( $shop_page_id ) . '" title="' . get_the_title( $shop_page_id ) . '">' . esc_html__( 'Shop', 'panagea' ) . '</a></li>';
				}

				$taxonomy = get_query_var( 'taxonomy' );
				$term = get_term_by( 'slug', get_query_var( 'term' ), $taxonomy );

				$parents = array();
				$parent_term = $term;

				while ( ! empty( $parent_term->parent ) ) :
					$parent_term = get_term( $parent_term->parent, $taxonomy );
					$parents[] = '<li><a href="' . esc_url( get_term_link( $parent_term->term_id, $taxonomy ) ) . '" title="' . esc_attr( $parent_term->name ) . '">' . esc_html( $parent_term->name ) . '</a></li>';
				endwhile;

				$parents = array_reverse( $parents );
				echo join( '', $parents );

				echo '<li class="active">' . esc_html( $term->name ) . '</li>';
			}

			if( is_tag() ) {
				echo '<li class="active">' . esc_html( single_tag_title( '', FALSE ) ) . '</li>';
			}

			if( is_404() ) {
				echo '<li class="active">' . esc_html__( "404 - Page not Found", 'panagea' ) . '</li>';
			}

			if ( is_search() ) {
				echo '<li class="active">';
				echo esc_html__( 'Search Results', 'panagea' );
				echo "</li>";
			}

			if( is_year() ) {
				echo '<li>' . esc_attr( get_the_time('Y') ) . '</li>';
			}

			echo '</ul></div></div>';
		}
	}
}

/*
 * remove redux tools page
 */
if ( ! function_exists( 'panagea_remove_redux_menu' ) ) {
	function panagea_remove_redux_menu() {
		remove_submenu_page('tools.php','redux-about');
	}
}

if ( ! function_exists( 'panagea_map_marker' ) ) {
	function panagea_map_marker() {
		if ( ! empty( panagea_get_opt( 'map_marker_img' ) ) && ! empty( panagea_get_opt( 'map_marker_img', 'url' ) ) ) {
			return panagea_get_opt( 'map_marker_img', 'url' );
		}

		return PANAGEA_IMAGE_URL . "/pins/map-marker.png";		
	}
}

/*
 * comment template
 */
if ( ! function_exists( 'panagea_comment' ) ) {
	function panagea_comment( $comment, $args, $depth ) {
		$GLOBALS['comment'] = $comment; ?>
		<li <?php comment_class(); ?> id="comment-<?php comment_ID() ?>">
			<div class="comment-content">
				<div class="avatar">
					<a href="#">
						<?php echo panagea_get_avatar( array( 'id' => $comment->user_id, 'email' => $comment->comment_author_email, 'size' => 68 ) ); ?>
					</a>
				</div>
				<div class="comment_right clearfix">
					<div class="comment_info">
						<?php echo esc_html__( 'By', 'panagea' ); ?> <?php echo get_comment_author_link(); ?><span>|</span> <?php comment_date(); ?> <span>|</span><?php comment_reply_link( array_merge( $args, array( 'depth' => $depth ) ) ); ?>
					</div>
					<?php comment_text(); ?>
				</div>
			</div>
	<?php }
}

/*
 * enqueue comment js
 */
if ( ! function_exists('panagea_enqueue_comment_reply') ) {
	function panagea_enqueue_comment_reply() {
		if ( get_option( 'thread_comments' ) ) { 
			wp_enqueue_script( 'comment-reply' ); 
		}
	}
}

/*
 * login failed function
 */
if ( ! function_exists( 'panagea_login_failed' ) ) {
	function panagea_login_failed( $user ) {
		if ( ! empty( panagea_get_opt( 'login_page' ) ) ) {
			wp_redirect( add_query_arg( array( 'login' => 'failed', 'user' => $user ), panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) ) );
			exit();
		}
	}
}

/*
 * lost password function
 */
if ( ! function_exists( 'panagea_lost_password' ) ) {
	function panagea_lost_password() {
		if ( ! empty( panagea_get_opt( 'login_page' ) ) && empty( $_GET['no_redirect'] ) ) {
			wp_redirect( add_query_arg( $_GET, panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) ) );
			exit;
		}
	}
}

/*
 * Authentication function
 */
if ( ! function_exists( 'panagea_authenticate' ) ) {
	function panagea_authenticate( $user, $username, $password  ){
		if ( ! empty( panagea_get_opt( 'login_page' ) ) && ( empty( $username ) || empty( $password ) ) && empty( $_GET['no_redirect'] ) ) {
			wp_redirect( add_query_arg( $_GET, panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) ) );
			exit;
		}
	}
}

if ( ! function_exists( 'panagea_open_comments_for_panagea_post_type' ) ) {
	function panagea_open_comments_for_panagea_post_type( $status, $post_type, $comment_type ) {
		if ( 'page' !== $post_type ) {
			return $status;
		}
		return 'open';
	}
}

/* 
 * Redirect single room page to Hotel page
*/
if ( ! function_exists( 'panagea_update_rooms_url' ) ) { 
	function panagea_update_rooms_url( $post_link, $post ) { 
		if ( $post->post_type === 'room_type' ) {
			$hotel_id = get_post_meta( $post->ID, '_room_hotel_id', true );
			$hotel_id = panagea_post_org_id( $hotel_id );

			if ( ! empty( $hotel_id ) ) {
				$post_link = get_permalink( $hotel_id );
			}
		}

		return $post_link;
	}
}

/*
 * template chooser
 */
if ( ! function_exists( 'panagea_template_chooser' ) ) {
	function panagea_template_chooser( $template ) {
		global $post;

		if ( ! empty( panagea_get_opt( 'wishlist' ) ) && ( ! empty( $post ) ) && ( panagea_get_opt( 'wishlist' ) == $post->ID || panagea_get_opt( 'wishlist' ) == panagea_post_org_id( $post->ID ) ) ) {
			$new_template = locate_template( array( 'templates/wishlist.php' ) );
			
			if ( '' != $new_template ) {
				return $new_template ;
			}
		}

		$post_type = get_query_var( 'post_type' );
		if ( is_search() && $post_type == 'hotel' ) {
			return locate_template( 'archive-hotel.php' );
		} elseif ( is_search() && $post_type == 'tour' ) {
			return locate_template( 'archive-tour.php' );
		} elseif ( is_search() && $post_type == 'restaurant' ) {
			return locate_template( 'archive-restaurant.php' );
		}

		return $template;
	}
}

/*
 * wp_title filter
 */
if ( ! function_exists( 'panagea_wp_title' ) ) {
	function panagea_wp_title( $title, $sep ) {
		if ( is_feed() ) {
			return $title;
		}

		if ( is_page_template( 'templates/template-login.php' ) ) {
			if ( isset( $_GET['action'] ) && ( $_GET['action'] == 'register' ) ) {
				$title = esc_html__( 'Registration Form', 'panagea' );
			} else if ( isset( $_GET['action'] ) && ( $_GET['action'] == 'lostpassword' ) ) {
				$title = esc_html__( 'Lost Password', 'panagea' );
			} else {
				$title = esc_html__( 'Login', 'panagea' );
			}
			$title .= ' - ';
			$title .= get_bloginfo( 'name', 'display' );
		}

		return $title;
	}
}

function panagea_password_form() {
	global $post;
	$post = get_post( $post );
	$label = 'pwbox-' . ( empty( $post->ID ) ? rand() : $post->ID );
	$output = '<form action="' . esc_url( site_url( 'wp-login.php?action=postpass', 'login_post' ) ) . '" class="post-password-form" method="post">
	<p>' . esc_html__( 'This content is password protected. To view it please enter your password below:', 'panagea' ) . '</p>
	<p><label><input name="post_password" id="' . $label . '" type="password" size="20" class="form-control" placeholder="' . esc_attr__( 'Password', 'panagea' ) . '"/></label> <input type="submit" name="Submit" class="btn_1" value="' . esc_attr__( 'Enter', 'panagea' ) . '" /></p></form>
	';
	return $output;
}