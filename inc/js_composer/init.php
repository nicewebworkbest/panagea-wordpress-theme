<?php

/**
 * Initialize Visual Composer
 */

if ( class_exists( 'Vc_Manager', false ) ) {
	add_action( 'vc_before_init', 'panagea_load_js_composer_functions' );

	function panagea_load_js_composer_functions() {
		require_once PANAGEA_INC_DIR . '/js_composer/functions.php';
		require_once PANAGEA_INC_DIR . '/js_composer/js_composer.php';
	}

	if ( function_exists( 'vc_set_shortcodes_templates_dir' ) ) {
        vc_set_shortcodes_templates_dir( PANAGEA_INC_DIR . '/js_composer/vc_templates' );
    }
}

