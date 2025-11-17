<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/*
 * Create More Tables
 */
if ( ! function_exists( 'panagea_create_extra_tables' ) ) {
	function panagea_create_extra_tables() {
		global $wpdb;
		$installed_db_ver = get_option( "panagea_db_version" );

		if ( $installed_db_ver != PANAGEA_DB_VERSION ) {
			require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
			$sql = "CREATE TABLE " . PANAGEA_HOTEL_VACANCIES_TABLE . " (
						id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
						date_from date DEFAULT '0000-00-00',
						date_to date DEFAULT '9999-12-31',
						hotel_id bigint(20) unsigned DEFAULT NULL,
						room_type_id bigint(20) unsigned DEFAULT NULL,
						rooms tinyint(11) unsigned DEFAULT NULL,
						price_per_room decimal(16,2) DEFAULT '0.00',
						price_per_person decimal(16,2) DEFAULT '0.00',
						price_per_child decimal(16,2) DEFAULT '0.00',
						other text,
						PRIMARY KEY	(id)
					) DEFAULT CHARSET=utf8;";
			dbDelta($sql);

			$sql = "CREATE TABLE " . PANAGEA_HOTEL_VACANCY_PRICE_TABLE . " (
						id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
						vacancy_id bigint(20) unsigned DEFAULT NULL,
						week_day tinyint(2) unsigned DEFAULT NULL,
						price_per_room decimal(16,2) DEFAULT '0.00',
						price_per_person decimal(16,2) DEFAULT '0.00',
						price_per_child decimal(16,2) DEFAULT '0.00',
						PRIMARY KEY	(id)
					) DEFAULT CHARSET=utf8;";
			dbDelta($sql);

			$sql = "CREATE TABLE " . PANAGEA_HOTEL_BOOKINGS_TABLE . " (
						id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
						hotel_id bigint(20) unsigned DEFAULT NULL,
						room_type_id bigint(20) unsigned DEFAULT NULL,
						rooms tinyint(1) unsigned DEFAULT '0',
						adults tinyint(1) unsigned DEFAULT '0',
						kids tinyint(1) unsigned DEFAULT '0',
						room_price decimal(16,2) DEFAULT '0.00',
						tax decimal(16,2) DEFAULT '0.00',
						total_price decimal(16,2) DEFAULT '0.00',
						order_id bigint(20) DEFAULT NULL,
						PRIMARY KEY	(id)
					) DEFAULT CHARSET=utf8;";
			dbDelta($sql);

			$sql = "CREATE TABLE " . PANAGEA_TOUR_BOOKINGS_TABLE . " (
						id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
						tour_id bigint(20) unsigned DEFAULT NULL,
						st_id tinyint(1) DEFAULT '0',
						tour_date date DEFAULT '0000-00-00',
						tour_time varchar(100) DEFAULT NULL,
						adults tinyint(1) unsigned DEFAULT '0',
						kids tinyint(1) unsigned DEFAULT '0',
						total_price decimal(16,2) DEFAULT '0.00',
						order_id bigint(20) unsigned DEFAULT NULL,
						PRIMARY KEY	(id)
					) DEFAULT CHARSET=utf8;";
			dbDelta($sql);

			$sql = "CREATE TABLE " . PANAGEA_RESTAURANT_BOOKINGS_TABLE . " (
						id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
						restaurant_id bigint(20) unsigned DEFAULT NULL,
						st_id tinyint(1) DEFAULT '0',
						restaurant_date date DEFAULT '0000-00-00',
						restaurant_time varchar(100) DEFAULT NULL,
						adults tinyint(1) unsigned DEFAULT '0',
						kids tinyint(1) unsigned DEFAULT '0',
						total_price decimal(16,2) DEFAULT '0.00',
						order_id bigint(20) unsigned DEFAULT NULL,
						PRIMARY KEY	(id)
					) DEFAULT CHARSET=utf8;";
			dbDelta($sql);

			$sql = "CREATE TABLE " . PANAGEA_REVIEWS_TABLE . " (
						id int(11) NOT NULL AUTO_INCREMENT,
						date datetime NOT NULL,
						reviewer_name varchar(150) DEFAULT NULL,
						reviewer_email varchar(150) DEFAULT NULL,
						reviewer_ip varchar(15) DEFAULT NULL,
						review_text text,
						review_rating decimal(3,1) DEFAULT '0.0',
						post_id int(11) NOT NULL DEFAULT '0',
						status varchar(20) DEFAULT '0',
						other text,
						user_id bigint(20) unsigned DEFAULT NULL,
						PRIMARY KEY	(id)
					) DEFAULT CHARSET=utf8;";
			dbDelta($sql);

			$sql = "CREATE TABLE " . PANAGEA_CURRENCIES_TABLE . " (
						id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
						currency_code varchar(10) NOT NULL,
						currency_label varchar(255) NOT NULL,
						currency_symbol varchar(10) DEFAULT NULL,
						exchange_rate decimal(16,8) DEFAULT '1',
						other text,
						PRIMARY KEY	(id)
					) DEFAULT CHARSET=utf8;";
			dbDelta($sql);

			$sql = "CREATE TABLE " . PANAGEA_ORDER_TABLE . " (
						id bigint(20) NOT NULL AUTO_INCREMENT,
						first_name varchar(255) DEFAULT NULL,
						last_name varchar(255) DEFAULT NULL,
						email varchar(255) DEFAULT NULL,
						phone varchar(255) DEFAULT NULL,
						country varchar(255) DEFAULT NULL,
						address1 varchar(255) DEFAULT NULL,
						address2 varchar(255) DEFAULT NULL,
						city varchar(255) DEFAULT NULL,
						state varchar(255) DEFAULT NULL,
						zip varchar(255) DEFAULT NULL,
						special_requirements text CHARACTER SET latin1,
						total_price decimal(16,2) DEFAULT '0.00',
						total_adults int(5) DEFAULT '0',
						total_kids int(5) DEFAULT '0',
						date_from date DEFAULT NULL,
						date_to date DEFAULT NULL,
						post_id bigint(20) DEFAULT NULL,
						woo_order_id bigint(20) DEFAULT NULL,
						woo_product_id bigint(20) DEFAULT NULL,
						booking_no bigint(20) DEFAULT NULL,
						pin_code int(5) DEFAULT NULL,
						status varchar(20) DEFAULT 'new',
						deposit_paid tinyint(1) DEFAULT '0',
						deposit_price decimal(16,2) DEFAULT '0.00',
						currency_code varchar(8) DEFAULT NULL,
						exchange_rate decimal(16,8) DEFAULT NULL,
						other text CHARACTER SET latin1,
						created datetime DEFAULT NULL,
						mail_sent tinyint(1) DEFAULT '0',
						updated datetime DEFAULT NULL,
						post_type varchar(20) DEFAULT NULL,
						PRIMARY KEY	(id)
					) DEFAULT CHARSET=utf8;";
			dbDelta($sql);

			update_option( "panagea_db_version", PANAGEA_DB_VERSION );
		}

		$installed_theme_ver = get_option( "panagea_theme_version" );
		if ( $installed_theme_ver != PANAGEA_VERSION ) {
			update_option( "panagea_theme_version", PANAGEA_VERSION );
		}
	}
}

add_action( "after_switch_theme", "panagea_create_extra_tables" );
?>