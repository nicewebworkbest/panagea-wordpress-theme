<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

include( 'social-widget.php' );
include( 'contact-widget.php' );
include( 'currency-language-switcher-widget.php' );
include( 'recent-posts-widget.php' );

if ( ! function_exists( 'panagea_register_widgets' ) ) {
	function panagea_register_widgets() {
		register_widget( 'PanageaSocialWidget' );
		register_widget( 'PanageaContactWidget' );
		register_widget( 'PanageaCurrencyLanguageSwitcherWidget' );
		register_widget( 'PanageaRecentPostsWidget' );
	}
}

add_action( 'widgets_init', 'panagea_register_widgets' );