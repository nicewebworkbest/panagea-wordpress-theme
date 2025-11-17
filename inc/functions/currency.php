<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/*
 * Currency converter
 */
if ( ! function_exists( 'panagea_currency_converter' ) ) {
	function panagea_currency_converter( $amount, $from_currency, $to_currency ) {
		if ( strtoupper( $from_currency ) == strtoupper( $to_currency ) ) {
			return $amount;
		}

		$converter = 'free_currency_converter';
		$converted_amount = 0.0;

		//google currency convert
		if ( 'google_converter' == $converter ) {
			$amount = urlencode( $amount );
			$from_currency = urlencode( $from_currency );
			$to_currency = urlencode( $to_currency );
			$remote_get_raw = wp_remote_get( "https://finance.google.com/finance/converter?a=$amount&from=$from_currency&to=$to_currency" );
			$result = '';

			if ( ! is_wp_error( $remote_get_raw ) ) {
				$result = $remote_get_raw['body'];
				$result = explode( "<span class=bld>", $result );

				if ( is_array( $result ) && isset( $result[1] ) ) {
					$result = explode( "</span>", $result[1] );
				} else {
					return false;
				}
			} else {
				return false;
			}

			$converted_amount = floatval( preg_replace( "/[^0-9\.]/", null, $result[0] ) );
		} elseif ( $converter == 'free_currency_converter' ) {
			$apikey = panagea_get_opt( 'currency_converter_key' );
			if ( empty( $apikey ) ) {
				return $converted_amount;
			}

			$from_Currency = urlencode( strtoupper( $from_currency ) );
			$to_Currency = urlencode( strtoupper( $to_currency ) );
			$query =  "{$from_Currency}_{$to_Currency}";

			if ( panagea_get_opt( 'currency_converter_key_type' ) == 'premium' ) {
				$json = file_get_contents("https://api.currconv.com/api/v7/convert?q={$query}&compact=ultra&apiKey={$apikey}");			
			} else {
			$json = file_get_contents("https://free.currconv.com/api/v7/convert?q={$query}&compact=ultra&apiKey={$apikey}");
			}

			$obj = json_decode($json, true);

			return floatval($obj["$query"]);
			/*$remote_get_raw = wp_remote_get( "http://free.currencyconverterapi.com/api/v6/convert?q=$from_currency" . "_" . "$to_currency&compact=ultra&apiKey=157eb0b5281c2725fa68" );

			if ( ! is_wp_error( $remote_get_raw ) ) {
				$data = json_decode( $remote_get_raw['body'], true );
				$currency_key = strtoupper( $from_currency . '_' . $to_currency );

				$converted_amount = $data[$currency_key];
			}*/
		}

		return $converted_amount;
	}
}

/*
 * Get all currencies from DB
 */
if ( ! function_exists( 'panagea_get_all_available_currencies' ) ) {
	function panagea_get_all_available_currencies() {
		global $wpdb;

		$sql = $wpdb->prepare( "SHOW TABLES LIKE %s", PANAGEA_CURRENCIES_TABLE );
		if( $wpdb->get_var( $sql ) != PANAGEA_CURRENCIES_TABLE ) {
			return;
		}

		$sql = "SELECT * FROM " . PANAGEA_CURRENCIES_TABLE;
		$results = $wpdb->get_results( $sql, ARRAY_A );

		$all_currencies = array();
		foreach ( $results as $result ) {
			if ( ! empty( $result['currency_code'] ) ) {
				$all_currencies[strtolower( $result['currency_code'] )] = $result['currency_label'];
			}
		}

		return $all_currencies;
	}
}

/*
 * Get default site currencies after theme setup
 */
if ( ! function_exists( 'panagea_get_default_available_currencies' ) ) {
	function panagea_get_default_available_currencies() {
		return array(
			'usd' => '1',
			'eur' => '1'
		);
	}
}

/*
 * Get currency symbol from currency code
 */
if ( ! function_exists( 'panagea_get_currency_symbol' ) ) {
	function panagea_get_currency_symbol( $currency_code ) {
		global $wpdb;

		$sql = $wpdb->prepare( "SHOW TABLES LIKE %s", PANAGEA_CURRENCIES_TABLE );
		if( $wpdb->get_var( $sql ) != PANAGEA_CURRENCIES_TABLE ) {
			return;
		}
		
		if ( empty( $currency_code ) ) {
			return false;
		}

		$sql = $wpdb->prepare( "SELECT currency_symbol FROM " . PANAGEA_CURRENCIES_TABLE . " where currency_code = %s limit 1", $currency_code );
		$currency_symbol = $wpdb->get_var( $sql );

		return $currency_symbol;
	}
}

/*
 * Get current user currency
 */
if ( ! function_exists( 'panagea_get_user_currency' ) ) {
	function panagea_get_user_currency() {

		$currency = panagea_get_def_currency();

		if ( ! empty( $_GET['selected_currency'] ) ) {
			$currency = sanitize_text_field( $_GET['selected_currency'] );
		} elseif ( ! empty( $_SESSION['user_currency'] ) ) {
			$currency = $_SESSION['user_currency'];
		} elseif ( ! empty( $_COOKIE['selected_currency'] ) ) {
			$currency = sanitize_text_field( $_COOKIE['selected_currency'] );
		}

		if ( ! array_key_exists( $currency, panagea_get_opt( 'site_currencies' ) ) ) {
			$currency = panagea_get_def_currency();
		}

		return $currency;
	}
}

/*
 * Return site defaul currency symbol
 */
if ( ! function_exists( 'panagea_get_site_currency_symbol' ) ) {
	function panagea_get_site_currency_symbol() {
		return panagea_get_currency_symbol( panagea_get_def_currency() );
	}
}

/*
 * init curency function
 */
if ( ! function_exists( 'panagea_init_currency' ) ) {
	function panagea_init_currency() {

		if ( ! class_exists( 'Panagea_Booking' ) ) {
			return;
		}
		if ( ! empty( $_GET['selected_currency'] ) ) {
			if ( ! array_key_exists( $_GET['selected_currency'] , panagea_get_opt( 'site_currencies' ) ) ) {
				$_GET['selected_currency'] = panagea_get_def_currency();
			}

			$_SESSION['user_currency'] = sanitize_text_field( $_GET['selected_currency'] );
			$_SESSION['exchange_rate'] = panagea_currency_converter( 1 , panagea_get_def_currency(), $_SESSION['user_currency'] );
			$_SESSION['currency_symbol'] = panagea_get_currency_symbol( $_SESSION['user_currency'] );

			setcookie( "selected_currency", $_SESSION['user_currency'], time() + 3600 * 24 * 365 );

			if ( is_user_logged_in() ) {
				$current_user = wp_get_current_user();
				update_user_meta( $current_user->ID, 'selected_currency', $_SESSION['user_currency'] );
			}
		}

		//user_currency init
		if ( empty( $_SESSION['user_currency'] ) ) {
			$user_currency = '';
			if ( is_user_logged_in() ) {
				$current_user = wp_get_current_user();
				$user_currency = get_user_meta( $current_user->ID, 'selected_currency', true );
			}

			if ( ! empty( $user_currency ) ) {
				$_SESSION['user_currency'] = $user_currency;
			} elseif ( isset( $_COOKIE['selected_currency'] ) ) {
				$_SESSION['user_currency'] = $_COOKIE['selected_currency'];
			} else {
				$_SESSION['user_currency'] = panagea_get_def_currency();
			}
		}

		//exchange_rate init
		if ( empty( $_SESSION['exchange_rate'] ) ) {
			$_SESSION['exchange_rate'] = panagea_currency_converter( 1 , panagea_get_def_currency(), $_SESSION['user_currency'] );
		}

		//currency_symbol init
		if ( empty( $_SESSION['currency_symbol'] ) ) {
			$_SESSION['currency_symbol'] = panagea_get_currency_symbol( $_SESSION['user_currency'] );
		}
	}
}

/*
 * check multi currency
 */
if ( ! function_exists( 'panagea_is_multi_currency' ) ) {
	function panagea_is_multi_currency( ) {

		if ( ! empty( panagea_get_opt( 'site_currencies' ) ) && is_array( panagea_get_opt( 'site_currencies' ) ) && count( array_filter( panagea_get_opt( 'site_currencies' ) ) ) > 1 ) {
			return true;
		} else {
			return false;
		}
	}
}

/*
 * price format
 */
if ( ! function_exists( 'panagea_get_price_format' ) ) {
	function panagea_get_price_format( $type = "" ) {

		$currency_pos = ! empty( panagea_get_opt( 'cs_pos' ) ) ? panagea_get_opt( 'cs_pos' ) : 'left';
		$format = '%1$s%2$s';

		if ( 'special' == $type ) {
			switch ( $currency_pos ) {
				case 'right' :
					$format = '<span>%2$s<sup>%1$s</sup></span>';
					break;
				case 'left_space' :
					$format = '<span><sup>%1$s</sup>&nbsp;%2$s</span>';
					break;
				case 'right_space' :
					$format = '<span>%2$s&nbsp;<sup>%1$s</sup></span>';
					break;
				case 'left' :
				default:
					$format = '<span><sup>%1$s</sup>%2$s</span>';
					break;
			}
		} else {
			switch ( $currency_pos ) {
				case 'left' :
					$format = '%1$s%2$s';
					break;
				case 'right' :
					$format = '%2$s%1$s';
					break;
				case 'left_space' :
					$format = '%1$s&nbsp;%2$s';
					break;
				case 'right_space' :
					$format = '%2$s&nbsp;%1$s';
					break;
			}
		}

		return apply_filters( 'panagea_price_format', $format, $currency_pos, $type );
	}
}

/*
 * price function
 */
if ( ! function_exists( 'panagea_price' ) ) {
	function panagea_price( $amount, $type="", $currency = '', $convert = 1 ) {

		$exchange_rate = 1;
		$currency_symbol = '';

		if ( empty( $currency ) ) {
			if ( ! isset( $_SESSION['exchange_rate'] ) || ! isset( $_SESSION['currency_symbol'] ) ) {panagea_init_currency();
			}
			$exchange_rate = $_SESSION['exchange_rate'];
			$currency_symbol = $_SESSION['currency_symbol'];
		} else {
			$exchange_rate = panagea_currency_converter( 1 , panagea_get_def_currency(), $currency );
			$currency_symbol = panagea_get_currency_symbol( $currency );
		}
	
		if ( $convert ) { 
			$amount *= $exchange_rate; 
		}

		$decimal_prec = ( panagea_get_opt( 'decimal_prec' ) !== false ) ? panagea_get_opt( 'decimal_prec' ) : 2;
		$decimal_sep = ( ! empty( panagea_get_opt( 'decimal_sep' ) ) ) ? panagea_get_opt( 'decimal_sep' ) : '.';
		$thousands_sep = ( ! empty( panagea_get_opt( 'thousands_sep' ) ) ) ? panagea_get_opt( 'thousands_sep' ) : ',';
		$price_label = number_format( $amount, $decimal_prec, $decimal_sep, $thousands_sep );

		$format = panagea_get_price_format( $type );

		return sprintf( $format, $currency_symbol, $price_label );
	}
}

/*
 * return default currency code
 */
if ( ! function_exists( 'panagea_get_def_currency' ) ) {
	function panagea_get_def_currency() {

		$currency = 'usd';
		if ( ! empty( panagea_get_opt( 'def_currency' ) ) ) { 
			$currency = panagea_get_opt( 'def_currency' );
		}

		return $currency;
	}
}