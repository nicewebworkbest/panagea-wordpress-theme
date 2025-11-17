<?php
if ( ! class_exists( 'Redux' ) ) {
	return;
}

$opt_name = "panagea";
$theme = wp_get_theme(); // For use with some settings. Not necessary.

$args = array(
	'opt_name'				=> $opt_name,
	'disable_tracking'		=> true,
	'display_name'			=> $theme->get( 'Name' ),
	'display_version'		=> $theme->get( 'Version' ),
	'menu_type'				=> 'submenu',
	'allow_sub_menu'		=> false,
	'menu_title'			=> esc_html__( 'Theme Options', 'panagea' ),
	'page_title'			=> esc_html__( 'Panagea Theme Options', 'panagea' ),
	'google_api_key'		=> '',
	'google_update_weekly'	=> false,
	'async_typography'		=> true,
	'admin_bar'				=> false,
	'admin_bar_icon'		=> 'dashicons-portfolio',
	'admin_bar_priority'	=> 50,
	'global_variable'		=> 'panagea_options',
	'dev_mode'				=> false,
	'update_notice'			=> false,
	'customizer'			=> true,
	'page_priority'			=> null,
	'page_parent'			=> 'panagea',
	'page_permissions'		=> 'manage_options',
	'menu_icon'				=> '',
	'last_tab'				=> '',
	'page_icon'				=> 'icon-themes',
	'page_slug'				=> 'theme_options',
	'save_defaults'			=> true,
	'default_show'			=> false,
	'default_mark'			=> '',
	'show_import_export'	=> true,
	'transient_time'		=> 60 * MINUTE_IN_SECONDS,
	'output'				=> true,
	'output_tag'			=> true,
	'database'				=> '',
	'system_info'			=> false,
	'hints'					=> array(
		'icon'			=> 'el el-question-sign',
		'icon_position'	=> 'right',
		'icon_color'	=> 'lightgray',
		'icon_size'		=> 'normal',
		'tip_style'		=> array(
			'color'			=> 'red',
			'shadow'		=> true,
			'rounded'		=> false,
			'style'			=> '',
		),
		'tip_position'	=> array(
			'my'	=> 'top left',
			'at'	=> 'bottom right',
		),
		'tip_effect'	=> array(
			'show'	=> array(
				'effect'	=> 'slide',
				'duration'	=> '500',
				'event'		=> 'mouseover',
			),
			'hide'	=> array(
				'effect'	=> 'slide',
				'duration'	=> '500',
				'event'		=> 'click mouseleave',
			),
		),
	)
);

$args['intro_text'] = '';
$args['footer_text'] = '&copy; 2018 Panagea';

Redux::setArgs( $opt_name, $args );

$tabs = array(
	array(
		'id'		=> 'redux-help-tab-1',
		'title'		=> esc_html__( 'Theme Information', 'panagea' ),
		'content'	=> wp_kses( __( '<p>If you have any question please check documentation <a href="https://c-themes.com/documentation/panagea/">Documentation</a>. And that are beyond the scope of documentation, please feel free to contact us.</p>', 'panagea' ), array( 'a' => array( 'href' => array(), 'title' => array() ), 'p' => array(), ) )
	),
);
Redux::setHelpTab( $opt_name, $tabs );

// Set the help sidebar
$content = '<p></p>';
Redux::setHelpSidebar( $opt_name, $content );

Redux::setSection( $opt_name, array(
	'title'		=> esc_html__( 'Basic Settings', 'panagea' ),
	'id'		=> 'basic-settings',
	'icon'		=> 'el el-home',
	'fields'	=> array(
		array(
			'id'			=> 'skin_color',
			'type'			=> 'color',
			'title'			=> esc_html__( 'Site Skin Color', 'panagea' ), 
			'subtitle'		=> esc_html__( 'Select a Site Skin Color', 'panagea' ),
			'transparent'	=> false,
			'default'		=> '#fc5b62'
		),
		array(
			'id'		=> 'email',
			'type'		=> 'text',
			'title'		=> esc_html__( 'E-Mail Address', 'panagea' ),
			'subtitle'	=> esc_html__( 'Set email address', 'panagea' ),
			'default'	=> '',
			'validate'	=> 'email'
		),
		array(
			'id'		=> 'phone_no',
			'type'		=> 'text',
			'title'		=> esc_html__( 'Phone Number', 'panagea' ),
			'subtitle'	=> esc_html__( 'Set phone number', 'panagea' ),
			'desc'		=> esc_html__( 'Leave blank to hide phone number field', 'panagea' ),
			'default'	=> '',
		),
		array(
			'id'		=> 'map_api_key',
			'type'		=> 'text',
			'title'		=> esc_html__( 'Google Map API Key', 'panagea' ),
			'subtitle'	=> esc_html__( 'Input API key to show Google Maps', 'panagea' ),
			'desc'		=> wp_kses( __( 'If you don\'t have Map API key, you can get from <a href="https://developers.google.com/maps/documentation/javascript/get-api-key#get-an-api-key">Here</a>', 'panagea' ), array( 'a' => array( 'href' => array(), 'title' => array() ),  'br' => array(), 'em' => array(), 'strong' => array(), ) ),
			'default'	=> '',
		),
		array(
				'id'		=> 'map_marker_img',
				'type'	 	=> 'media',
				'url'		=> true,
				'title'		=> esc_html__( 'Default Marker Image in Google Map', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Set image file for default marker in google map.', 'panagea' ),
				'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/pins/map-marker.png" ),
			),
		array(
			'id'		=> 'modal_login',
			'type'		=> 'switch',
			'title'		=> esc_html__( 'Modal Login/Sign Up', 'panagea' ),
			'subtitle'	=> esc_html__( 'Enable modal login and modal signup.', 'panagea' ),
			'default'	=> true,
		),
		array(
			'id'		=> 'preload',
			'type'		=> 'switch',
			'title'		=> esc_html__( 'Page Preloader', 'panagea' ),
			'subtitle'	=> esc_html__( 'Enable Page Preloader', 'panagea' ),
			'default'	=> true,
		),
		array(
			'id'       => 'ajax_pagination',
			'type'     => 'switch',
			'title'    => esc_html__('Ajax Pagination', 'panagea'),
			'subtitle' => esc_html__('Enable ajax pagination.', 'panagea'),
			'default'  => false,
		),
		array(
			'id'		=> 'date_format',
			'type'		=> 'select',
			'title'		=> esc_html__( 'Date Format', 'panagea' ),
			'subtitle'	=> esc_html__( 'Please select a date format for datepicker.', 'panagea' ),
			'options'	=> array(
				'mm/dd/yyyy'	=> 'mm/dd/yyyy',
				'dd/mm/yyyy'	=> 'dd/mm/yyyy',
				'yyyy-mm-dd'	=> 'yyyy-mm-dd',
				),
			'default'	=> 'mm/dd/yyyy'
		),
		array(
			'id'		=> 'cookie_notification',
			'type'		=> 'switch',
			'title'		=> esc_html__( 'Cookie notification', 'panagea' ),
			'desc'		=> esc_html__( 'Under EU privacy regulations, websites must make it clear to visitors what information about them is being stored. This specifically includes cookies. Turn on this option and user will see info box at the bottom of the page that your web-site is using cookies.', 'panagea' ),
			'default'	=> true,
		),
		array(
			'id'		=> 'cookie_notification_text',
			'type'		=> 'textarea',
			'title'		=> esc_html__( 'Cookie Notification Text', 'panagea' ),
			'default'	=> '',
			'required'	=> array( 'cookie_notification', '=', '1' ),
		),
		array(
			'id'		=> 'info',
			'type'		=> 'info',
			'raw'		=> '<h3 style="margin: 10px 0; color: red;">' . esc_html__( 'Define Custom Styles', 'panagea' ) . '</h3>'
		),
		array(
			'id'			=> 'body_background_color',
			'type'			=> 'color',
			'transparent'	=> false,
			'title'			=> esc_html__( 'Body Background Color', 'panagea' ),
			'default'		=> '#f8f8f8'
		),
		array(
			'id'			=> 'body_font_base',
			'type'			=> 'typography',
			'title'			=> esc_html__( 'Body Font', 'panagea' ),
			'google'		=> true,
			'subsets'		=> false,
			'text-align'	=> false,
			'line-height'	=> false,
			'default'		=> array(
				'color'			=> "#555",
				'google'		=> true,
				'font-family'	=> 'Poppins',
				'font-size'		=> '14px'
			),
			'preview'		=> array(
				'text'				=> esc_html__( '"panagea" is Awesome!!!', 'panagea' ),
				'always_dispolay'	=> true
			)
		),
		array(
			'id'			=> 'heading_color',
			'type'			=> 'color',
			'transparent'	=> false,
			'title'			=> esc_html__( 'Heading Color', 'panagea' ),
			'default'		=> '#333'
		),
	)
) );
Redux::setSection( $opt_name, array(
	'title'		=> esc_html__( 'Header Settings', 'panagea' ),
	'id'		=> 'main-header-settings',
	'icon'		=> 'el el-pencil',
));
Redux::setSection( $opt_name, array(
	'title'	 		=> esc_html__( 'Header Style', 'panagea' ),
	'id'			=> 'header-styles',
	'icon'			=> 'el el-angle-right',
	'subsection'	=> true,
	'fields'		=> array(
		array(
			'id'		=> 'header_style',
			'type'	 	=> 'image_select',
			'title'		=> esc_html__( 'Header Style', 'panagea' ), 
			'subtitle' 	=> esc_html__( 'Select header style', 'panagea' ),
			'options'	=> array(
				'transparent'	=> array(
					'alt'		=> 'transparent', 
					'img'		=> PANAGEA_IMAGE_URL . '/admin/header/transparent.jpg'
				),
				'plain'		 => array(
					'alt'		=> 'plain', 
					'img'		=> PANAGEA_IMAGE_URL . '/admin/header/plain.jpg'
				),
			),
			'default' => 'transparent'
		),
		array(
			'id'		=> 'header_sticky',
			'type'		=> 'switch',
			'title'	 	=> esc_html__( 'Sticky Header', 'panagea' ),
			'desc'		=> esc_html__( 'You can enable/disable Sticky header here.', 'panagea' ),
			'default'	=> true,
			'on'		=> esc_html__( 'Enable', 'panagea' ),
			'off'		=> esc_html__( 'Disable', 'panagea' ),
		),
		array(
			'id'		=> 'header_img',
			'type'	 	=> 'media',
			'url'		=> true,
			'title'		=> esc_html__( 'Default Header Image', 'panagea' ),
			'subtitle' 	=> esc_html__( 'Set a default image file for your header.', 'panagea' ),
			'desc'		=> esc_html__( 'You can override this setting by using Header Image Settings metabox in post edit panel.', 'panagea' ),
			'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/header-img.jpg" ),
		),
		array(
			'id'				=> 'header_img_height',
			'type'				=> 'dimensions',
			'units'				=> 'px',	// You can specify a unit value. Possible: px, em, %
			'units_extended'	=> false,	// Allow users to select any type of unit
			'title'				=> esc_html__( 'Default Header Image Height', 'panagea' ),
			'subtitle'			=> esc_html__( 'Set default height of header image', 'panagea' ),
			'desc'				=> esc_html__( 'You can override this setting by using Header Image Settings metabox in post edit panel.', 'panagea' ),
			'width'				=> false,
			'default'			=> array( 'height' => '620' )
		),
		array(
			'id'		=> 'header_breadcrumb',
			'type'		=> 'switch',
			'title'		=> esc_html__( 'Header Breadcrumb', 'panagea' ),
			'desc'		=> esc_html__( 'You can enable/disable breadcrumb here.', 'panagea' ),
			'default'	=> true,
			'on'		=> esc_html__( 'Show', 'panagea' ),
			'off'		=> esc_html__( 'Hide', 'panagea' ),
		),
		array(
			'id'			=> 'header_background_color',
			'type'			=> 'color',
			'title'			=> esc_html__( 'Header Background Color', 'panagea' ), 
			'subtitle'		=> esc_html__( 'Select a Header Background Color', 'panagea' ),
			'desc'			=> esc_html__( 'This field will take effect in plain header.', 'panagea' ),
			'transparent'	=> false,
			'default'		=> '#fff',
		),
		array(
			'id'			=> 'header-sticky-bg-color',
			'type'			=> 'color',
			'title'	 		=> esc_html__( 'Sticky Header Background Color', 'panagea' ),
			'default'		=> '#fff',
			'transparent'	=> false,
			'validate'		=> 'color',
		),
		array(
			'id'		 	=> 'menu-font',
			'type'			=> 'typography',
			'title'			=> esc_html__( 'Menu Font', 'panagea' ),
			'google'	 	=> true,
			'subsets'		=> false,
			'text-align' 	=> false,
			'color'			=> false,
			'line-height' 	=> false,
			'default'		=> array(
				'google'		=> true,
				'font-weight'	=> '500',
				'font-family'	=> 'Poppins',
				'font-size'	 	=> '14px',
			),
			'preview'	=> array(
				'text'			=> esc_html__( '"Panagea" is Awesome!!!', 'panagea' )
			),
		),
		array(
			'id'		=> 'menu-font-color',
			'type'		=> 'link_color',
			'active'	=> false,
			'title'	 	=> esc_html__( 'Menu Font Color', 'panagea' ),
			'default'	=> array(
				'regular'	=> '#fff',
				'hover'	 	=> '#fff',
			),
		),
		array(
			'id'		 	=> 'menu-popup-font',
			'type'			=> 'typography',
			'title'			=> esc_html__( 'Submenu Font', 'panagea' ),
			'google'	 	=> true,
			'subsets'		=> false,
			'text-align' 	=> false,
			'color'			=> false,
			'line-height' 	=> false,
			'default'		=> array(
				'google'		=> true,
				'font-weight'	=> '400',
				'font-family'	=> 'Poppins',
				'font-size'	 	=> '13px'
			),
			'preview'	=> array(
				'text'			=> esc_html__( '"Panagea" is Awesome!!!', 'panagea' )
			),
		),
		array(
			'id'		=> 'menu-popup-font-color',
			'type'		=> 'link_color',
			'active'	=> false,
			'title'	 	=> esc_html__( 'Submenu Font Color', 'panagea' ),
			'default'	=> array(
				'regular'	=> '#555',
				'hover'	 	=> '#fc5b62',
			),
		),
		array(
			'id'			=> 'menu-popup-bg-color',
			'type'			=> 'color',
			'title'	 		=> esc_html__( 'Submenu Background Color', 'panagea' ),
			'default'		=> '#fff',
			'transparent'	=> false,
			'validate'		=> 'color',
		),
		array(
			'id'		=> 'menu-sticky-font-color',
			'type'		=> 'link_color',
			'active'	=> false,
			'title'	 	=> esc_html__( 'Menu Font Color in Sticky Header', 'panagea' ),
			'default'	=> array(
				'regular'	=> '#444',
				'hover'	 	=> '#fc5b62',
			),
		),
	)
) );

Redux::setSection( $opt_name, array(
	'title'			=> esc_html__( 'Logo & Favicon', 'panagea' ),
	'icon'			=> 'el el-angle-right',
	'subsection' 	=> true,
	'fields'	 	=> array(
		array(
			'id'		=> 'favicon',
			'type'	 	=> 'media',
			'url'		=> true,
			'title'		=> esc_html__( 'Favicon', 'panagea' ),
			'desc'	 	=> '',
			'subtitle' 	=> esc_html__( 'Set a 16x16 ico image for your favicon', 'panagea' ),
			'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/favicon.ico" ),
		),
		array(
			'id'		=> 'logo',
			'type'	 	=> 'media',
			'url'		=> true,
			'title'		=> esc_html__( 'Logo Image', 'panagea' ),
			'desc'	 	=> '',
			'subtitle' 	=> esc_html__( 'Set an image file for your logo', 'panagea' ),
			'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/logo.png" ),
		),
		array(
			'id'		=> 'logo_sticky',
			'type'	 	=> 'media',
			'url'		=> true,
			'title'		=> esc_html__( 'Logo Image In Sticky Header', 'panagea' ),
			'desc'	 	=> '',
			'subtitle' 	=> esc_html__( 'Set an image file for your sticky logo', 'panagea' ),
			'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/logo_sticky.png" ),
		),
		array(
			'id'				=> 'logo_size_header',
			'type'				=> 'dimensions',
			'units'				=> 'px',	// You can specify a unit value. Possible: px, em, %
			'units_extended'	=> 'false',	// Allow users to select any type of unit
			'title'				=> esc_html__( 'Logo Size', 'panagea' ),
			'subtitle'			=> esc_html__( 'Set width and height of logo in header', 'panagea' ),
			'desc'				=> esc_html__( 'Leave blank to use default value that supported by each header style', 'panagea' ),
			'default'			=> array( '150px', '36px' )
		),
	)
) );

Redux::setSection( $opt_name, array(
	'title'			=> esc_html__( 'Top Bar', 'panagea' ),
	'icon'			=> 'el el-angle-right',
	'subsection' 	=> true,
	'fields'		=> array(
		array(
			'id'		=> 'header_top_bar_login',
			'type'		=> 'switch',
			'title'	 	=> esc_html__( 'Login/Logout Link', 'panagea' ),
			'desc'		=> esc_html__( 'If you want to hide Login link, Disable this option', 'panagea' ),
			'default'	=> true,
			'on'		=> esc_html__( 'Show', 'panagea' ),
			'off'		=> esc_html__( 'Hide', 'panagea' ),
		),
		array(
			'id'		=> 'header_top_bar_wishlist',
			'type'		=> 'switch',
			'title'	 	=> esc_html__( 'Wishlist Link', 'panagea' ),
			'desc'		=> esc_html__( 'If you want to hide Wishlist link, Disable this option', 'panagea' ),
			'default'	=> true,
			'on'		=> esc_html__( 'Show', 'panagea' ),
			'off'		=> esc_html__( 'Hide', 'panagea' ),
		),
		array(
			'id'		=> 'header_top_bar_mini_cart',
			'type'		=> 'switch',
			'title'	 	=> esc_html__( 'Cart Link', 'panagea' ),
			'desc'		=> esc_html__( 'If you want to hide Cart link, Disable this option', 'panagea' ),
			'default'	=> true,
			'on'		=> esc_html__( 'Show', 'panagea' ),
			'off'		=> esc_html__( 'Hide', 'panagea' ),
		),
		array(
			'id'		=> 'header_top_bar_enable_custom',
			'type'		=> 'switch',
			'title'	 	=> esc_html__( 'Custom Link', 'panagea' ), 
			'subtitle'	=> esc_html__( 'Custom HTML Allowed', 'panagea' ),
			'default'	=> true,
			'on'		=> esc_html__( 'Show', 'panagea' ),
			'off'		=> esc_html__( 'Hide', 'panagea' ),
		),
		array(
			'id'		=> 'header_top_bar_custom',
			'type'		=> 'textarea',
			'desc'		=> wp_kses( __( 'You add custom link into Top navigation bar. ( <b>Example : </b>&lt;a href="#"&gt;Today Sale!!!&lt;/a&gt; )', 'panagea' ), array( 'a' => array( 'href' => array(), 'title' => array() ),  'br' => array(), 'em' => array(), 'b' => array(), ) ),
			'required'	=> array( 'header_top_bar_enable_custom', '=', '1' ),
		),
	)
) );

Redux::setSection( $opt_name, array(
	'title'		=> esc_html__( 'Page/Post Settings', 'panagea' ),
	'id'		=> 'main-page-post-settings',
	'icon'		=> 'el el-book',
));
Redux::setSection( $opt_name, array(
	'title'			=> esc_html__( 'Single Page Settings', 'panagea' ),
	'id'			=> 'main-page-settings',
	'icon'			=> 'el el-angle-right',
	'subsection'	=> true,
	'fields'	 	=> array(
		array(
			'id'		=> 'def_page_layout',
			'type'	 	=> 'image_select',
			'title'		=> esc_html__( 'Default Single Page Layout', 'panagea' ), 
			'subtitle' 	=> esc_html__( 'Select Default Single Page Layout', 'panagea' ),
			'options'	=> array(
				'left'	=> array(
					'alt'	=> 'left-sidbar', 
					'img'	=> ReduxFramework::$_url.'assets/img/2cl.png'
				),
				'right'	 => array(
					'alt'	=> 'right-sidbar', 
					'img'	=> ReduxFramework::$_url.'assets/img/2cr.png'
				),
				'no'	=> array(
					'alt'	=> 'no-sidbar', 
					'img'	=> ReduxFramework::$_url.'assets/img/1col.png'
				),
			),
			'default' => 'left'
		),
		array(
			'id'		=> 'page_header_img',
			'type'	 	=> 'media',
			'url'		=> true,
			'title'		=> esc_html__( 'Page Header Image', 'panagea' ),
			'desc'	 	=> '',
			'subtitle' 	=> esc_html__( 'Set image file for your page header.', 'panagea' ),
			'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/header-img.jpg" ),
		),
		array(
			'id'				=> 'page_header_img_height',
			'type'				=> 'dimensions',
			'units'				=> 'px',	// You can specify a unit value. Possible: px, em, %
			'units_extended'	=> 'false',	// Allow users to select any type of unit
			'title'				=> esc_html__( 'Page Header Image Height', 'panagea' ),
			'subtitle'			=> esc_html__( 'Set height of page header image', 'panagea' ),
			'width'				=> false,
			'default'			=> array( 'height' => '620' )
		),
	)
));

Redux::setSection( $opt_name, array(
	'title'			=> esc_html__( 'Single Post Settings', 'panagea' ),
	'id'		 	=> 'main-post-settings',
	'icon'			=> 'el el-angle-right',
	'subsection' 	=> true,
	'fields'	 	=> array(
		array(
			'id'		=> 'def_post_layout',
			'type'	 	=> 'image_select',
			'title'		=> esc_html__( 'Default Single Post Layout', 'panagea' ), 
			'subtitle' 	=> esc_html__( 'Select Default Single Post Layout', 'panagea' ),
			'options'	=> array(
				'left'		=> array(
					'alt'	=> 'left-sidbar', 
					'img'	=> ReduxFramework::$_url.'assets/img/2cl.png'
				),
				'right'		=> array(
					'alt'	=> 'right-sidbar', 
					'img'	=> ReduxFramework::$_url.'assets/img/2cr.png'
				),
				'no'		=> array(
					'alt'	=> 'no-sidbar', 
					'img'	=> ReduxFramework::$_url.'assets/img/1col.png'
				),
			),
			'default' => 'left'
		),
		array(
			'id'		=> 'post_header_img',
			'type'	 	=> 'media',
			'url'		=> true,
			'title'		=> esc_html__( 'Post Header Image', 'panagea' ),
			'desc'	 	=> '',
			'subtitle' 	=> esc_html__( 'Set image file for your post header.', 'panagea' ),
			'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/header-img.jpg" ),
		),
		array(
			'id'				=> 'post_header_img_height',
			'type'				=> 'dimensions',
			'units'				=> 'px',	// You can specify a unit value. Possible: px, em, %
			'units_extended'	=> 'false',	// Allow users to select any type of unit
			'title'				=> esc_html__( 'Post Header Image Height', 'panagea' ),
			'subtitle'			=> esc_html__( 'Set height of post header image', 'panagea' ),
			'width'				=> false,
			'default'			=> array( 'height' => '620' )
		),
	)
));

Redux::setSection( $opt_name, array(
	'title'			=> esc_html__( 'Blog Page Settings', 'panagea' ),
	'id'		 	=> 'main-blog-page-settings',
	'icon'			=> 'el el-angle-right',
	'subsection' 	=> true,
	'fields'	 	=> array(
		array(
			'id'		=> 'blog_page_layout',
			'type'	 	=> 'image_select',
			'title'		=> esc_html__( 'Blog Page Layout', 'panagea' ), 
			'subtitle' 	=> esc_html__( 'Select Default Single Post Layout', 'panagea' ),
			'options'	=> array(
				'left'		=> array(
					'alt'	=> 'left-sidbar',
					'img'	=> ReduxFramework::$_url.'assets/img/2cl.png'
				),
				'right'		=> array(
					'alt'	=> 'right-sidbar', 
					'img'	=> ReduxFramework::$_url.'assets/img/2cr.png'
				),
				'no'		=> array(
					'alt'	=> 'no-sidbar', 
					'img'	=> ReduxFramework::$_url.'assets/img/1col.png'
				),
			),
			'default' => 'left'
		),
		array(
			'id'		=> 'blog_header_img',
			'type'	 	=> 'media',
			'url'		=> true,
			'title'		=> esc_html__( 'Blog Page Header Image', 'panagea' ),
			'desc'	 	=> '',
			'subtitle' 	=> esc_html__( 'Set image file for your blog page header.', 'panagea' ),
			'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/header-img.jpg" ),
		),
		array(
			'id'				=> 'blog_header_img_height',
			'type'				=> 'dimensions',
			'units'				=> 'px',	// You can specify a unit value. Possible: px, em, %
			'units_extended'	=> 'false',	// Allow users to select any type of unit
			'title'				=> esc_html__( 'Blog Page Header Image Height', 'panagea' ),
			'subtitle'			=> esc_html__( 'Set height of blog page header image', 'panagea' ),
			'width'				=> false,
			'default'			=> array( 'height' => '620' )
		),
		array(
			'id'		=> 'blog_header_content',
			'title'		=> esc_html__( 'Blog Page Header Content', 'panagea' ),
			'subtitle'	=> esc_html__( 'Set blog page header content.', 'panagea' ),
			'type'	 	=> 'select',
			'data'		=> 'posts',
				'args'		=> array(
					'post_type'			=> 'html_block',
					'posts_per_page'	=> -1,
					'orderby'			=> 'id',
					'order'				=> 'ASC',
				),
			'default'	=> ''
		),
		array(
			'id'		=> 'blog_bottom_content',
			'title'		=> esc_html__( 'Blog Page Bottom Content', 'panagea' ),
			'subtitle'	=> esc_html__( 'Set blog page bottom content.', 'panagea' ),
			'type'	 	=> 'select',
			'data'		=> 'posts',
				'args'		=> array(
					'post_type'			=> 'html_block',
					'posts_per_page'	=> -1,
					'orderby'			=> 'id',
					'order'				=> 'ASC',
				),
			'default'	=> ''
		),
	)
));

Redux::setSection( $opt_name, array(
	'title'		=> esc_html__( 'Special Page Settings', 'panagea' ),
	'icon'		=> 'el el-angle-right',
	'subsection' => true,
	'fields'	 => array(
		array(
			'id'		=> 'login_page',
			'type'		=> 'select',
			'title'		=> esc_html__( 'Login/SignUp Page', 'panagea' ),
			'subtitle'	=> esc_html__( 'You can leave this field blank if you don\'t need Custom Login Page', 'panagea' ),
			'desc'		=> esc_html__( 'If you set wrong page you\'re unable to login. In that case you can login with /wp-login.php?no_redirect=1', 'panagea' ),
			'data'		=> 'posts',
			'args'		=> array(
				'post_type'			=> 'page',
				'posts_per_page'	=> -1,
				'orderby'			=> 'id',
				'order'				=> 'ASC',
			),
			'default'	=> ''
		),
		array(
			'id'		=> 'login_page_bg_image',
			'type'		=> 'media',
			'url'		=> true,
			'title'		=> esc_html__( 'Login/SignUp Page Background Image', 'panagea' ),
			'desc'		=> esc_html__( 'If leave this field empty, default image will be used.', 'panagea' ),
			'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/hero_in_bg_2.jpg" ),
		),
		array(
			'id'		=> 'wishlist',
			'type'	 	=> 'select',
			'title'		=> esc_html__( 'Wishlist Page', 'panagea' ),
			'subtitle'	=> esc_html__( 'Please create a blank page and set it.', 'panagea' ),
			'desc'		=> '',
			'data'		=> 'posts',
			'args'		=> array(
				'post_type'			=> 'page',
				'posts_per_page'	=> -1,
				'orderby'			=> 'id',
				'order'				=> 'ASC',
			),
			'default'	=> ''
		),
		array(
			'id'		=> 'redirect_page',
			'type'	 	=> 'select',
			'title'		=> esc_html__( 'Page to Redirect to on login', 'panagea' ),
			'subtitle'	=> esc_html__( 'Select a Page to Redirect to on login.', 'panagea' ),
			'data'		=> 'posts',
			'args'		=> array(
				'post_type'			=> 'page',
				'posts_per_page'	=> -1,
				'orderby'			=> 'id',
				'order'				=> 'ASC',
			),
			'default'	=> ''
		),
		array(
			'id'		=> '404_page',
			'type'		=> 'select',
			'title'		=> esc_html__( '404 Page', 'panagea' ),
			'subtitle'	=> esc_html__( 'You can leave this field blank if you don\'t need Custom 404 Page', 'panagea' ),
			'data'		=> 'posts',
			'args'		=> array(
				'post_type'			=> 'page',
				'posts_per_page'	=> -1,
				'orderby'			=> 'id',
				'order'				=> 'ASC',
			),
			'default'	=> ''
		),
		array(
			'id'		=> 'terms_page',
			'type'		=> 'select',
			'title'		=> esc_html__( 'Terms & Policy Page', 'panagea' ),
			'data'		=> 'posts',
			'args'		=> array(
				'post_type'			=> 'page',
				'posts_per_page'	=> -1,
				'orderby'			=> 'id',
				'order'				=> 'ASC',
			),
		),
	)
) );

include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
if ( class_exists( 'Panagea_Booking' ) ) {

	// Include Currency functions
	require_once PANAGEA_INC_DIR . '/functions/currency.php';

	ob_start();
	include	PANAGEA_INC_DIR .'/lib/theme_options/email_templates/hotel_confirm_email_description.htm';
	$hotel_confirm_email_description = ob_get_contents();
	ob_end_clean();

	ob_start();
	include	PANAGEA_INC_DIR .'/lib/theme_options/email_templates/hotel_admin_email_description.htm';
	$hotel_admin_email_description = ob_get_contents();
	ob_end_clean();

	ob_start();
	include	PANAGEA_INC_DIR .'/lib/theme_options/email_templates/hotel_bowner_email_description.htm';
	$hotel_bowner_email_description = ob_get_contents();
	ob_end_clean();

	ob_start();
	include	PANAGEA_INC_DIR .'/lib/theme_options/email_templates/tour_confirm_email_description.htm';
	$tour_confirm_email_description = ob_get_contents();
	ob_end_clean();

	ob_start();
	include	PANAGEA_INC_DIR .'/lib/theme_options/email_templates/tour_admin_email_description.htm';
	$tour_admin_email_description = ob_get_contents();
	ob_end_clean();

	ob_start();
	include	PANAGEA_INC_DIR .'/lib/theme_options/email_templates/tour_bowner_email_description.htm';
	$tour_bowner_email_description = ob_get_contents();
	ob_end_clean();

	ob_start();
	include	PANAGEA_INC_DIR .'/lib/theme_options/email_templates/restaurant_confirm_email_description.htm';
	$restaurant_confirm_email_description = ob_get_contents();
	ob_end_clean();

	ob_start();
	include	PANAGEA_INC_DIR .'/lib/theme_options/email_templates/restaurant_admin_email_description.htm';
	$restaurant_admin_email_description = ob_get_contents();
	ob_end_clean();

	ob_start();
	include	PANAGEA_INC_DIR .'/lib/theme_options/email_templates/restaurant_bowner_email_description.htm';
	$restaurant_bowner_email_description = ob_get_contents();
	ob_end_clean();

	Redux::setSection( $opt_name, array(
		'title'		=> esc_html__( 'Currency Settings', 'panagea' ),
		'id'		=> 'currency-settings',
		'icon'		=> 'el el-usd',
		'fields'	=> array(
			array(
				'id'		=> 'def_currency',
				'type'	 	=> 'select',
				'title'		=> esc_html__( 'Default Currency', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Select default currency', 'panagea' ),
				'desc'	 	=> esc_html__( 'All price fields in admin panel will be considered in this currency', 'panagea' ),
				//Must provide key => value pairs for select options
				'options'	=> panagea_get_all_available_currencies(),
				'default'	=> 'usd'
			),
			array(
				'id'		=> 'info1',
				'type'		=> 'info',
				'raw'		=> '<h4 style="margin: 10px 0;">' . __( 'WooCommerce Currency will be used in payment. Woocommerce currency should be same as default currency in <a href="admin.php?page=wc-settings">here</a>', 'panagea' ) . '</h4>'
			),
			array(
				'id'		=> 'site_currencies',
				'type'	 	=> 'checkbox',
				'title'		=> esc_html__( 'Available Currencies', 'panagea' ),
				'subtitle' 	=> __( 'You can select currencies that the website supports. You can manage currency list <a href="admin.php?page=currencies">here</a>.', 'panagea' ),
				'desc'	 	=> '',
				'options'	=> panagea_get_all_available_currencies(),
				'default'	=> panagea_get_default_available_currencies()
			),
			array(
				'id'		=> 'cs_pos',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Currency Symbol Position', 'panagea' ),
				'subtitle' 	=> esc_html__( "Select a Curency Symbol Position for Frontend", 'panagea' ),
				'desc'	 	=> '',
				'options'	=> array(
					'left' 			=> esc_html__( 'Left ($99.99)', 'panagea' ),
					'right' 		=> esc_html__( 'Right (99.99$)', 'panagea' ),
					'left_space' 	=> esc_html__( 'Left with space ($ 99.99)', 'panagea' ),
					'right_space' 	=> esc_html__( 'Right with space (99.99 $)', 'panagea' )
				),
				'default'	=> 'left'
			),
			array(
				'id'		=> 'decimal_prec',
				'type'	 	=> 'select',
				'title'		=> esc_html__( 'Decimal Precision', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Please choose desimal precision', 'panagea' ),
				'desc'	 	=> '',
				'options'	=> array(
								'0' => '0',
								'1' => '1',
								'2' => '2',
								'3' => '3',
								),
				'default'	=> '2'
			),
			array(
				'id'		=> 'thousands_sep',
				'type'	 	=> 'text',
				'title'		=> esc_html__( 'Thousand Separate', 'panagea' ),
				'subtitle' 	=> esc_html__( 'This sets the thousand separator of displayed prices.', 'panagea' ),
				'default'	=> ',',
			),
			array(
				'id'		=> 'decimal_sep',
				'type'	 	=> 'text',
				'title'		=> esc_html__( 'Decimal Separate', 'panagea' ),
				'subtitle' 	=> esc_html__( 'This sets the decimal separator of displayed prices.', 'panagea' ),
				'default'	=> '.',
			),
			array(
				'id'       => 'currency_converter_key_type',
				'type'     => 'button_set',
				'title'    => __( 'Currency Converter Key Type', 'panagea' ),
				'desc'     => __( 'Please check <a href="https://www.currencyconverterapi.com/pricing">here</a> to get currency converter api key.', 'panagea' ),
				'options'  => array(
					'free' => __( 'Free key', 'panagea' ),
					'premium' => __( 'Premium key', 'panagea' )
				),
				'default'  => 'free'
			),
			array(
				'id'       => 'currency_converter_key',
				'type'     => 'text',
				'title'    => __( 'Currency Converter API Key', 'panagea' ),
				'default'  => '',
			),
		)
	) );

	Redux::setSection( $opt_name, array(
		'title'		=> esc_html__( 'Hotel', 'panagea' ),
		'id'		=> 'hotel-settings',
		'icon'		=> 'el el-list',
	) );

	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Hotel Main Settings', 'panagea' ),
		'id'		 	=> 'hotel-main-settings',
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'	 	=> array(
			array(
				'id'		=> 'disable_hotel',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Enable/Disable hotel feature', 'panagea' ),
				'default'	=> 0,
				'options'	=> array(
					'0' => esc_html__( 'Enable', 'panagea' ),
					'1' => esc_html__( 'Disable', 'panagea' )
				),
			),
			array(
				'id'		=> 'hotel_permalink',
				'type'		=> 'text',
				'required'	=> array( 'disable_hotel', '=', '0' ),
				'title'	 	=> esc_html__( 'Hotel Permalink', 'panagea' ),
				'desc'		=> esc_html__( "If you set 'villa' as Hotel permalink, it would make your Hotel links like http://yourwebsite.com/villa/abc/.", 'panagea' ),
				'default'	=> '',
			),
			array(
				'id'		=> 'hotel_review',
				'type'	 	=> 'switch',
				'required' 	=> array( 'disable_hotel', '=', '0' ),
				'title'		=> esc_html__( 'Hotel Review On/Off', 'panagea' ),
				'default'	=> true,
			),
			array(
				'id'		=> 'hotel_map_marker_img',
				'type'	 	=> 'media',
				'required' 	=> array( 'disable_hotel', '=', '0' ),
				'url'		=> true,
				'title'		=> esc_html__( 'Hotel Marker Image in Google Map', 'panagea' ),
				'desc'	 	=> '',
				'subtitle' 	=> esc_html__( 'Set image file for marker of hotels in google map.', 'panagea' ),
				'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/pins/marker.png" ),
			),
		),
	) );

	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Hotel List Page Settings', 'panagea' ),
		'id'		 	=> 'hotel-list-settings',
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'	 	=> array(
			array(
				'id'		=> 'hotel_header_img',
				'type'	 	=> 'media',
				'url'		=> true,
				'title'		=> esc_html__( 'Header Image', 'panagea' ),
				'desc'	 	=> '',
				'subtitle' 	=> esc_html__( 'Set image file for your hotel list page header.', 'panagea' ),
				'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/header-img.jpg" ),
			),
			array(
				'id'			 	=> 'hotel_header_img_height',
				'type'				=> 'dimensions',
				'units'				=> 'px',	// You can specify a unit value. Possible: px, em, %
				'units_extended'	=> 'false',	// Allow users to select any type of unit
				'title'				=> esc_html__( 'Header Image Height', 'panagea' ),
				'subtitle'			=> esc_html__( 'Set height of hotel list page header image', 'panagea' ),
				'width'			 	=> false,
				'default'			=> array( 'height' => '620' )
			),
			array(
				'id'		=> 'hotel_header_content',
				'title'	 	=> esc_html__( 'Page Header Content', 'panagea' ),
				'subtitle'	=> esc_html__( 'Set hotel list page header content.', 'panagea' ),
				'type'	 	=> 'select',
				'data'		=> 'posts',
				'args'		=> array(
					'post_type'			=> 'html_block',
					'posts_per_page'	=> -1,
					'orderby'			=> 'id',
					'order'				=> 'ASC',
				),
				'default'	=> ''
			),	
			array(
				'id'		=> 'hotel_bottom_content',
				'title'	 	=> esc_html__( 'Page Bottom Content', 'panagea' ),
				'subtitle'	=> esc_html__( 'Set hotel list page bottom content.', 'panagea' ),
				'type'	 	=> 'select',
				'data'		=> 'posts',
				'args'		=> array(
					'post_type'			=> 'html_block',
					'posts_per_page'	=> -1,
					'orderby'			=> 'id',
					'order'				=> 'ASC',
				),
				'default'	=> ''
			),	
			array(
				'id'		=> 'hotel_map_view',
				'type'	 	=> 'switch',
				'title'		=> esc_html__( 'Show hotels in map', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Show "view on map" button', 'panagea' ),
				'default'	=> true,
			),
			array(
				'id'		=> 'hotel_list_default_view',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Default View', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Set default view in Hotel List Page', 'panagea' ),
				'default'	=> 'list',
				'options'	=> array(
					'list' => esc_html__( 'List', 'panagea' ),
					'grid' => esc_html__( 'Grid', 'panagea' )
				),
			),
			array(
				'id'		=> 'hotel_list_filter_nav',
				'type'	 	=> 'switch',
				'title'		=> esc_html__( 'Hotel List Filter Nav', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Show filter nav in Hotel List Page', 'panagea' ),
				'default'	=> true,
			),
			array(
				'id'		=> 'hotel_search',
				'title'		=> esc_html__( 'Enable Search', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Enable search in Hotel List Page', 'panagea' ),
				'default'	=> true,
				'type'		=> 'switch'
			),
			array(
				'id'		=> 'hotel_search_form_position',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Search Form Position', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Set where search form will be shown', 'panagea' ),
				'default'	=> 'sidebar',
				'options'	=> array(
					'sidebar'	=> esc_html__( 'Sidebar', 'panagea' ),
					'top' 		=> esc_html__( 'Top', 'panagea' )
				),
				'required' 	=> array( 'hotel_search', '=', 1 ),
			),
			array(
				'id'		=> 'hotel_sticky_search_sidebar',
				'title'	 	=> esc_html__( 'Enable sticky sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'hotel_show_advanced_search_form',
				'title'	 	=> esc_html__( 'Enable advanced search form in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'hotel_show_hotel_type_filter',
				'title'	 	=> esc_html__( 'Show Hotel Type filter in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'hotel_type_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'Hotel type filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'hotel_show_hotel_type_filter', '=', 1 ),
			),
			array(
				'id'		=> 'hotel_show_hotel_type_count',
				'title'	 	=> esc_html__( 'Show Hotel Counts in Hotel Type filter', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_show_hotel_type_filter', '=', 1 ),
			),
			array(
				'id'		=> 'hotel_show_district_filter',
				'title'	 	=> esc_html__( 'Show district filter in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'hotel_district_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'District filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'hotel_show_district_filter', '=', 1 ),
			),
			array(
				'id'		=> 'hotel_show_district_count',
				'title'	 	=> esc_html__( 'Show Hotel Counts in District filter', 'panagea' ),				
				'default'	=> false,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_show_district_filter', '=', 1 ),
			),
			array(
				'id'		=> 'hotel_show_rating_filter',
				'title'	 	=> esc_html__( 'Show Rating filter in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'hotel_rating_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'Rating filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'hotel_show_rating_filter', '=', 1 ),
			),
			array(
				'id'		=> 'hotel_show_rating_count',
				'title'	 	=> esc_html__( 'Show Hotel Counts in Rating filter', 'panagea' ),				
				'default'	=> false,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_show_rating_filter', '=', 1 ),
			),
			array(
				'id'		=> 'hotel_show_star_filter',
				'title'	 	=> esc_html__( 'Show Star filter in sidebar', 'panagea' ),
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'hotel_star_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'Star filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'hotel_show_star_filter', '=', 1 ),
			),
			array(
				'id'		=> 'hotel_show_star_count',
				'title'	 	=> esc_html__( 'Show Hotel Counts in Star filter', 'panagea' ),				
				'default'	=> false,
				'type'		=> 'switch',
				'required' 	=> array( 'hotel_show_rating_filter', '=', 1 ),
			),
			array(
				'id'		=> 'hotel_posts',
				'type'		=> 'text',
				'title'	 	=> esc_html__( 'Hotels per page', 'panagea' ),
				'subtitle'	=> esc_html__( 'Select a number of hotels to show on Hotel List Page', 'panagea' ),
				'default'	=> '12',
			),
			array(
				'id'		=> 'hotel_list_zoom',
				'type'		=> 'text',
				'title'	 	=> esc_html__( 'Map zoom value', 'panagea' ),
				'subtitle'	=> esc_html__( 'Select a zoom value for Map in List page.', 'panagea' ),
				'default'	=> '14',
			),
		),
	) );

	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Hotel Email Settings', 'panagea' ),
		'id'			=> 'hotel-email-settings',
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'	 	=> array(
			array(
				'id'		=> 'hotel_confirm_email_start',
				'type'		=> 'section',
				'title'	 	=> esc_html__( 'Customer Email Setting', 'panagea' ),
				'indent'	=> true,
			),
			array(
				'title'	 	=> esc_html__( 'Customer Notification', 'panagea' ),
				'subtitle'	=> esc_html__( 'enable individual booked email notification to Customer.', 'panagea' ),
				'id'		=> 'hotel_booked_notify_customer',
				'default'	=> true,
				'type'		=> 'switch'
			),
			array(
				'title'	 	=> esc_html__( 'Booking Confirmation Email Subject', 'panagea' ),
				'subtitle'	=> esc_html__( 'Hotel booking confirmation email subject.', 'panagea' ),
				'id'		=> 'hotel_confirm_email_subject',
				'default'	=> 'Your booking at [hotel_name]',
				'type'		=> 'text',
				'required'	=> array( 'hotel_booked_notify_customer', '=', '1' ),
			),
			array(
				'title'	 	=> esc_html__( 'Booking Confirmation Email Description', 'panagea' ),
				'subtitle'	=> esc_html__( 'Hotel booking confirmation email description.', 'panagea' ),
				'id'		=> 'hotel_confirm_email_description',
				'default'	=> $hotel_confirm_email_description,
				'type'		=> 'editor',
				'required'	=> array( 'hotel_booked_notify_customer', '=', '1' ),
			),
			array(
				'id'		=> 'hotel_confirm_email_end',
				'type'		=> 'section',
				'indent'	=> false,
			),
			array(
				'id'		=> 'hotel_admin_email_start',
				'type'		=> 'section',
				'title'	 	=> esc_html__( 'Admin Notification Setting', 'panagea' ),
				'indent'	=> true,
			),
			array(
				'title'	 	=> esc_html__( 'Administrator Notification', 'panagea' ),
				'subtitle'	=> esc_html__( 'enable individual booked email notification to site administrator.', 'panagea' ),
				'id'		=> 'hotel_booked_notify_admin',
				'default'	=> true,
				'type'		=> 'switch'
			),
			array(
				'title'	 	=> esc_html__( 'Administrator Booking Notification Email Subject', 'panagea' ),
				'subtitle'	=> esc_html__( 'Administrator Notification Email Subject for Hotel Booking.', 'panagea' ),
				'id'		=> 'hotel_admin_email_subject',
				'default'	=> 'Received a booking at [hotel_name]',
				'required'	=> array( 'hotel_booked_notify_admin', '=', '1' ),
				'type'		=> 'text'
			),
			array(
				'title'	 	=> esc_html__( 'Administrator Booking Notification Email Description', 'panagea' ),
				'subtitle'	=> esc_html__( 'Administrator Notification Email Description for Hotel Booking.', 'panagea' ),
				'id'		=> 'hotel_admin_email_description',
				'default'	=> $hotel_admin_email_description,
				'required'	=> array( 'hotel_booked_notify_admin', '=', '1' ),
				'type'		=> 'editor'
			),
			array(
				'id'		=> 'hotel_admin_email_end',
				'type'		=> 'section',
				'indent'	=> false,
			),
			array(
				'id'		=> 'hotel_bowner_email_start',
				'type'		=> 'section',
				'title'	 	=> esc_html__( 'Business Owner Notification Setting', 'panagea' ),
				'indent'	=> true,
			),
			array(
				'title'	 	=> esc_html__( 'Business Owner Notification', 'panagea' ),
				'subtitle'	=> esc_html__( 'Enable individual booked email notification to Business Owner.', 'panagea' ),
				'id'		=> 'hotel_booked_notify_bowner',
				'default'	=> false,
				'type'		=> 'switch'
			),
			array(
				'title'	 	=> esc_html__( 'Business Owner Booking Notification Email Subject', 'panagea' ),
				'subtitle'	=> esc_html__( 'Business Owner Notification Email Subject for Hotel Booking.', 'panagea' ),
				'id'		=> 'hotel_bowner_email_subject',
				'default'	=> 'Received a booking at [hotel_name]',
				'required'	=> array( 'hotel_booked_notify_bowner', '=', '1' ),
				'type'		=> 'text'
			),
			array(
				'title'	 	=> esc_html__( 'Business Owner Booking Notification Email Description', 'panagea' ),
				'subtitle'	=> esc_html__( 'Business Owner Notification Email Description for Hotel Booking.', 'panagea' ),
				'id'		=> 'hotel_bowner_email_description',
				'default'	=> $hotel_bowner_email_description,
				'required'	=> array( 'hotel_booked_notify_bowner', '=', '1' ),
				'type'		=> 'editor'
			),
			array(
				'id'		=> 'hotel_bowner_email_end',
				'type'		=> 'section',
				'indent'	=> false,
			),
		),
	) );

	// add-on compatibility
	$hotel_add_on_settings = apply_filters( 'panagea_options_hotel_addon_settings', array() );
	if ( ! empty( $hotel_add_on_settings ) ) {
		Redux::setSection( $opt_name, array(
			'title'			=> esc_html__( 'Hotel Add-On Settings', 'panagea' ),
			'id'		 	=> 'hotel-add-settings',
			'subsection' 	=> true,
			'fields'	 	=> $hotel_add_on_settings
		) );
	}


	Redux::setSection( $opt_name, array(
		'title'	=> esc_html__( 'Tour', 'panagea' ),
		'id'	=> 'tour-settings',
		'icon'	=> 'el el-lines',
	) );

	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Tour Main Settings', 'panagea' ),
		'id'		 	=> 'tour-main-settings',
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'	 	=> array(
			array(
				'id'		=> 'disable_tour',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Enable/Disable tour feature', 'panagea' ),
				'default'	=> 0,
				'options'	=> array(
					'0' => esc_html__( 'Enable', 'panagea' ),
					'1' => esc_html__( 'Disable', 'panagea' )
				),
			),
			array(
				'id'		=> 'tour_permalink',
				'type'		=> 'text',
				'required'	=> array( 'disable_tour', '=', '0' ),
				'title'	 	=> esc_html__( 'Tour Permalink', 'panagea' ),
				'desc'	=> esc_html__( "If you set 'event' as Tour permalink, it would make your Tour links like http://yourwebsite.com/event/abc/.", 'panagea' ),
				'default'	=> '',
			),
			array(
				'id'		=> 'tour_review',
				'type'	 	=> 'switch',
				'required' 	=> array( 'disable_tour', '=', '0' ),
				'title'		=> esc_html__( 'Tour Review On/Off', 'panagea' ),
				'default'	=> true,
			),
			array(
				'id'		=> 'tour_map_marker_img',
				'type'	 	=> 'media',
				'required' 	=> array( 'disable_tour', '=', '0' ),
				'url'		=> true,
				'title'		=> esc_html__( 'Tour Marker Image in Google Map', 'panagea' ),
				'desc'	 	=> '',
				'subtitle' 	=> esc_html__( 'Set image file for marker of tours in google map.', 'panagea' ),
				'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/pins/marker.png" ),
			),
		),
	) );

	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Tour List Page Settings', 'panagea' ),
		'id'		 	=> 'tour-list-settings',
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'		=> array(
			array(
				'id'		=> 'tour_header_img',
				'type'	 	=> 'media',
				'url'		=> true,
				'title'		=> esc_html__( 'Header Image', 'panagea' ),
				'desc'	 	=> '',
				'subtitle' 	=> esc_html__( 'Set image file for your tour list page header.', 'panagea' ),
				'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/header-img.jpg" ),
			),
			array(
				'id'			 	=> 'tour_header_img_height',
				'type'				=> 'dimensions',
				'units'				=> 'px',	// You can specify a unit value. Possible: px, em, %
				'units_extended' 	=> 'false',	// Allow users to select any type of unit
				'title'				=> esc_html__( 'Header Image Height', 'panagea' ),
				'subtitle'			=> esc_html__( 'Set height of tour list page header image', 'panagea' ),
				'width'				=> false,
				'default'			=> array( 'height' => '620' )
			),
			array(
				'id'		=> 'tour_header_content',
				'title'	 	=> esc_html__( 'Page Header Content', 'panagea' ),
				'subtitle'	=> esc_html__( 'Set tour list page header content.', 'panagea' ),
				'type'	 	=> 'select',
				'data'		=> 'posts',
				'args'		=> array(
					'post_type'			=> 'html_block',
					'posts_per_page'	=> -1,
					'orderby'			=> 'id',
					'order'				=> 'ASC',
				),
				'default'	=> ''
			),
			array(
				'id'		=> 'tour_bottom_content',
				'title'	 	=> esc_html__( 'Page Bottom Content', 'panagea' ),
				'subtitle'	=> esc_html__( 'Set tour list page bottom content.', 'panagea' ),
				'type'	 	=> 'select',
				'data'		=> 'posts',
				'args'		=> array(
					'post_type'			=> 'html_block',
					'posts_per_page'	=> -1,
					'orderby'			=> 'id',
					'order'				=> 'ASC',
				),
				'default'	=> ''
			),
			array(
				'id'		=> 'tour_map_view',
				'type'	 	=> 'switch',
				'title'		=> esc_html__( 'Show tours in map', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Show "view on map" button', 'panagea' ),
				'default'	=> true,
			),
			array(
				'id'		=> 'tour_list_default_view',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Default View', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Set default view in Tour List Page', 'panagea' ),
				'default'	=> 'list',
				'options'	=> array(
					'list' => esc_html__( 'List', 'panagea' ),
					'grid' => esc_html__( 'Grid', 'panagea' )
				),
			),
			array(
				'id'		=> 'tour_list_filter_nav',
				'type'	 	=> 'switch',
				'title'		=> esc_html__( 'Tour List Filter Nav', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Show filter nav in Tour List Page', 'panagea' ),
				'default'	=> true,
			),
			array(
				'id'		=> 'tour_search',
				'title'		=> esc_html__( 'Enable Search', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Enable search in Tour List Page', 'panagea' ),
				'default'	=> true,
				'type'		=> 'switch'
			),
			array(
				'id'		=> 'tour_search_form_position',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Search Form Position', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Set where search form will be shown', 'panagea' ),
				'default'	=> 'sidebar',
				'options'	=> array(
					'sidebar'	=> esc_html__( 'Sidebar', 'panagea' ),
					'top' 		=> esc_html__( 'Top', 'panagea' )
				),
				'required' 	=> array( 'tour_search', '=', 1 ),
			),
			array(
				'id'		=> 'tour_sticky_search_sidebar',
				'title'	 	=> esc_html__( 'Enable sticky sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'tour_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'tour_show_advanced_search_form',
				'title'	 	=> esc_html__( 'Enable advanced search form in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'tour_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'tour_show_tour_type_filter',
				'title'	 	=> esc_html__( 'Show Tour Type filter in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'tour_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'tour_type_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'Tour Type filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'tour_show_tour_type_filter', '=', 1 ),
			),
			array(
				'id'		=> 'tour_show_tour_type_count',
				'title'	 	=> esc_html__( 'Show Tour Counts in Tour Type filter', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'tour_show_tour_type_filter', '=', 1 ),
			),			
			array(
				'id'		=> 'tour_show_district_filter',
				'title'	 	=> esc_html__( 'Show district filter in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'tour_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'tour_district_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'District filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'tour_show_district_filter', '=', 1 ),
			),
			array(
				'id'		=> 'tour_show_district_count',
				'title'	 	=> esc_html__( 'Show Tour Counts in District filter', 'panagea' ),				
				'default'	=> false,
				'type'		=> 'switch',
				'required' 	=> array( 'tour_show_district_filter', '=', 1 ),
			),
			array(
				'id'		=> 'tour_show_rating_filter',
				'title'	 	=> esc_html__( 'Show rating filter in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'tour_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'tour_rating_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'Rating filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'tour_show_rating_filter', '=', 1 ),
			),
			array(
				'id'		=> 'tour_show_rating_count',
				'title'	 	=> esc_html__( 'Show Tour Counts in Rating filter', 'panagea' ),				
				'default'	=> false,
				'type'		=> 'switch',
				'required' 	=> array( 'tour_show_rating_filter', '=', 1 ),
			),
			array(
				'id'		=> 'tour_posts',
				'type'	 	=> 'text',
				'title'		=> esc_html__( 'Tours per page', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Select a number of tours to show on Tour List Page', 'panagea' ),
				'default'	=> '12',
			),
			array(
				'id'		=> 'tour_list_zoom',
				'type'	 	=> 'text',
				'title'		=> esc_html__( 'Map zoom value', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Select a zoom value for Map in List page.', 'panagea' ),
				'default'	=> '14',
			),
		),
	) );

	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Tour Email Settings', 'panagea' ),
		'id'		 	=> 'tour-email-settings',
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'	 	=> array(
			array(
				'id'		=> 'tour_confirm_email_start',
				'type'	 	=> 'section',
				'title'		=> esc_html__( 'Customer Email Setting', 'panagea' ),
				'indent'	=> true,
			),
			array(
				'title' 	=> esc_html__( 'Customer Booking Confirmation Notification', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Enable booking confirmation email to customer.', 'panagea' ),
				'id' 		=> 'tour_booked_notify_customer',
				'default' 	=> true,
				'type' 		=> 'switch'
			),
			array(
				'title' 	=> esc_html__( 'Booking Confirmation Email Subject', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Tour booking confirmation email subject.', 'panagea' ),
				'id' 		=> 'tour_confirm_email_subject',
				'default' 	=> 'Your booking at [tour_name]',
				'type'		=> 'text',
				'required' 	=> array( 'tour_booked_notify_customer', '=', '1' ),
			),
			array(
				'title' 	=> esc_html__( 'Booking Confirmation Email Description', 'panagea' ),
				'subtitle' => esc_html__( 'Tour booking confirmation email description.', 'panagea' ),
				'id' 		=> 'tour_confirm_email_description',
				'default' 	=> $tour_confirm_email_description,
				'type' 		=> 'editor',
				'required' 	=> array( 'tour_booked_notify_customer', '=', '1' ),
			),
			array(
				'id'	 	=> 'tour_confirm_email_end',
				'type'		=> 'section',
				'indent' 	=> false,
			),
			array(
				'id'		=> 'tour_admin_email_start',
				'type'	 	=> 'section',
				'title'		=> esc_html__( 'Admin Notification Setting', 'panagea' ),
				'indent'	=> true,
			),
			array(
				'title' 	=> esc_html__( 'Administrator Notification', 'panagea' ),
				'subtitle' 	=> esc_html__( 'enable individual booked email notification to site administrator.', 'panagea' ),
				'id' 		=> 'tour_booked_notify_admin',
				'default' 	=> true,
				'type' 		=> 'switch'
			),
			array(
				'title' 	=> esc_html__( 'Administrator Booking Notification Email Subject', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Administrator Notification Email Subject for Tour Booking.', 'panagea' ),
				'id' 		=> 'tour_admin_email_subject',
				'default' 	=> 'Received a booking at [tour_name]',
				'required' 	=> array( 'tour_booked_notify_admin', '=', '1' ),
				'type' 		=> 'text'
			),
			array(
				'title' 	=> esc_html__( 'Administrator Booking Notification Email Description', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Administrator Notification Email Description for Tour Booking.', 'panagea' ),
				'id' 		=> 'tour_admin_email_description',
				'default' 	=> $tour_admin_email_description,
				'required' 	=> array( 'tour_booked_notify_admin', '=', '1' ),
				'type' 		=> 'editor'
			),
			array(
				'id'	 	=> 'tour_admin_email_end',
				'type'		=> 'section',
				'indent' 	=> false,
			),
			array(
				'id'		=> 'tour_bowner_email_start',
				'type'	 	=> 'section',
				'title'		=> esc_html__( 'Business Owner Notification Setting', 'panagea' ),
				'indent'	=> true,
			),
			array(
				'title' 	=> esc_html__( 'Business Owner Notification', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Enable individual booked email notification to Business Owner.', 'panagea' ),
				'id' 		=> 'tour_booked_notify_bowner',
				'default' 	=> false,
				'type' 		=> 'switch'
			),
			array(
				'title' 	=> esc_html__( 'Business Owner Booking Notification Email Subject', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Business Owner Notification Email Subject for Tour Booking.', 'panagea' ),
				'id' 		=> 'tour_bowner_email_subject',
				'default' 	=> 'Received a booking at [tour_name]',
				'required' 	=> array( 'tour_booked_notify_bowner', '=', '1' ),
				'type' 		=> 'text'
			),
			array(
				'title' 	=> esc_html__( 'Business Owner Booking Notification Email Description', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Business Owner Notification Email Description for Tour Booking.', 'panagea' ),
				'id' 		=> 'tour_bowner_email_description',
				'default' 	=> $tour_bowner_email_description,
				'required' 	=> array( 'tour_booked_notify_bowner', '=', '1' ),
				'type' 		=> 'editor'
			),
			array(
				'id'	 	=> 'tour_bowner_email_end',
				'type'		=> 'section',
				'indent' 	=> false,
			),
		),
	) );

	// add-on compatibility
	$tour_add_on_settings = apply_filters( 'panagea_options_tour_addon_settings', array() );
	if ( ! empty( $tour_add_on_settings ) ) {
		Redux::setSection( $opt_name, array(
			'title'			=> esc_html__( 'Tour Add-On Settings', 'panagea' ),
			'id'		 	=> 'tour-add-settings',
			'subsection' 	=> true,
			'fields'	 	=> $tour_add_on_settings
		) );
	}

	Redux::setSection( $opt_name, array(
		'title'	=> esc_html__( 'Restaurant', 'panagea' ),
		'id'	=> 'restaurant-settings',
		'icon'	=> 'el el-list-alt',
	) );

	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Restaurant Main Settings', 'panagea' ),
		'id'		 	=> 'restaurant-main-settings',
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'	 	=> array(
			array(
				'id'		=> 'disable_restaurant',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Enable/Disable restaurant feature', 'panagea' ),
				'default'	=> 0,
				'options'	=> array(
					'0' => esc_html__( 'Enable', 'panagea' ),
					'1' => esc_html__( 'Disable', 'panagea' )
				),
			),
			array(
				'id'		=> 'restaurant_permalink',
				'type'		=> 'text',
				'required'	=> array( 'disable_restaurant', '=', '0' ),
				'title'	 	=> esc_html__( 'Restaurant Permalink', 'panagea' ),
				'subtitle'	=> esc_html__( "If you set 'bar' as restaurant permalink, it would make your restaurant links like http://yourwebsite.com/bar/abc/.", 'panagea' ),
				'default'	=> '',
			),
			array(
				'id'		=> 'restaurant_review',
				'type'	 	=> 'switch',
				'required' 	=> array( 'disable_restaurant', '=', '0' ),
				'title'		=> esc_html__( 'Restaurant Review On/Off', 'panagea' ),
				'default'	=> true,
			),
			array(
				'id'		=> 'restaurant_map_marker_img',
				'type'	 	=> 'media',
				'required' 	=> array( 'disable_restaurant', '=', '0' ),
				'url'		=> true,
				'title'		=> esc_html__( 'Restaurant Marker Image in Google Map', 'panagea' ),
				'desc'	 	=> '',
				'subtitle' 	=> esc_html__( 'Set image file for marker of restaurants in google map.', 'panagea' ),
				'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/pins/marker.png" ),
			),
		),
	) );

	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Restaurant List Page Settings', 'panagea' ),
		'id'		 	=> 'restaurant-list-settings',
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'		=> array(
			array(
				'id'		=> 'restaurant_header_img',
				'type'	 	=> 'media',
				'url'		=> true,
				'title'		=> esc_html__( 'Header Image', 'panagea' ),
				'desc'	 	=> '',
				'subtitle' 	=> esc_html__( 'Set image file for your restaurant list page header.', 'panagea' ),
				'default'	=> array( 'url' => PANAGEA_IMAGE_URL . "/header-img.jpg" ),
			),
			array(
				'id'			 	=> 'restaurant_header_img_height',
				'type'				=> 'dimensions',
				'units'				=> 'px',	// You can specify a unit value. Possible: px, em, %
				'units_extended' 	=> 'false',	// Allow users to select any type of unit
				'title'				=> esc_html__( 'Header Image Height', 'panagea' ),
				'subtitle'			=> esc_html__( 'Set height of restaurant list page header image', 'panagea' ),
				'width'				=> false,
				'default'			=> array( 'height' => '620' )
			),
			array(
				'id'		=> 'restaurant_header_content',
				'title'	 	=> esc_html__( 'Page Header Content', 'panagea' ),
				'subtitle'	=> esc_html__( 'Set restaurant list page header content.', 'panagea' ),
				'type'	 	=> 'select',
				'data'		=> 'posts',
				'args'		=> array(
					'post_type'			=> 'html_block',
					'posts_per_page'	=> -1,
					'orderby'			=> 'id',
					'order'				=> 'ASC',
				),
				'default'	=> ''
			),
			array(
				'id'		=> 'restaurant_bottom_content',
				'title'	 	=> esc_html__( 'Page Bottom Content', 'panagea' ),
				'subtitle'	=> esc_html__( 'Set restaurant list page bottom content.', 'panagea' ),
				'type'	 	=> 'select',
				'data'		=> 'posts',
				'args'		=> array(
					'post_type'			=> 'html_block',
					'posts_per_page'	=> -1,
					'orderby'			=> 'id',
					'order'				=> 'ASC',
				),
				'default'	=> ''
			),
			array(
				'id'		=> 'restaurant_map_view',
				'type'	 	=> 'switch',
				'title'		=> esc_html__( 'Show restaurants in map', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Show "view on map" button', 'panagea' ),
				'default'	=> true,
			),
			array(
				'id'		=> 'restaurant_list_default_view',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Default View', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Set default view in restaurant List Page', 'panagea' ),
				'default'	=> 'list',
				'options'	=> array(
					'list' => esc_html__( 'List', 'panagea' ),
					'grid' => esc_html__( 'Grid', 'panagea' )
				),
			),
			array(
				'id'		=> 'restaurant_list_filter_nav',
				'type'	 	=> 'switch',
				'title'		=> esc_html__( 'Restaurant List Filter Nav', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Show filter nav in restaurant List Page', 'panagea' ),
				'default'	=> true,
			),
			array(
				'id'		=> 'restaurant_search',
				'title'		=> esc_html__( 'Enable Search', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Enable search in restaurant List Page', 'panagea' ),
				'default'	=> true,
				'type'		=> 'switch'
			),
			array(
				'id'		=> 'restaurant_search_form_position',
				'type'	 	=> 'button_set',
				'title'		=> esc_html__( 'Search Form Position', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Set where search form will be shown', 'panagea' ),
				'default'	=> 'sidebar',
				'options'	=> array(
					'sidebar'	=> esc_html__( 'Sidebar', 'panagea' ),
					'top' 		=> esc_html__( 'Top', 'panagea' )
				),
				'required' 	=> array( 'restaurant_search', '=', 1 ),
			),
			array(
				'id'		=> 'restaurant_sticky_search_sidebar',
				'title'	 	=> esc_html__( 'Enable sticky sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'restaurant_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'restaurant_show_advanced_search_form',
				'title'	 	=> esc_html__( 'Enable advanced search form in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'restaurant_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'restaurant_show_restaurant_type_filter',
				'title'	 	=> esc_html__( 'Show Restaurant Type filter in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'restaurant_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'restaurant_type_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'Restaurant Type filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'restaurant_show_restaurant_type_filter', '=', 1 ),
			),
			array(
				'id'		=> 'restaurant_show_restaurant_type_count',
				'title'	 	=> esc_html__( 'Show Restaurant Counts in restaurant Type filter', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'restaurant_show_restaurant_type_filter', '=', 1 ),
			),			
			array(
				'id'		=> 'restaurant_show_district_filter',
				'title'	 	=> esc_html__( 'Show district filter in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'restaurant_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'restaurant_district_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'District filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'restaurant_show_district_filter', '=', 1 ),
			),
			array(
				'id'		=> 'restaurant_show_district_count',
				'title'	 	=> esc_html__( 'Show Restaurant Counts in District filter', 'panagea' ),				
				'default'	=> false,
				'type'		=> 'switch',
				'required' 	=> array( 'restaurant_show_district_filter', '=', 1 ),
			),
			array(
				'id'		=> 'restaurant_show_rating_filter',
				'title'	 	=> esc_html__( 'Show rating filter in sidebar', 'panagea' ),				
				'default'	=> true,
				'type'		=> 'switch',
				'required' 	=> array( 'restaurant_search_form_position', '=', 'sidebar' ),
			),
			array(
				'id'		=> 'restaurant_rating_filter_checkbox',
				'type'	 	=> 'button_set',
				'title'	 	=> esc_html__( 'Rating filter style in sidebar', 'panagea' ),				
				'default'	=> 'checkbox',
				'options'	=> array(
					'checkbox'	=> esc_html__( 'Checkbox', 'panagea' ),
					'onoff'		=> esc_html__( 'On/Off Button', 'panagea' )
				),
				'required' 	=> array( 'restaurant_show_rating_filter', '=', 1 ),
			),
			array(
				'id'		=> 'restaurant_show_rating_count',
				'title'	 	=> esc_html__( 'Show Restaurant Counts in Rating filter', 'panagea' ),				
				'default'	=> false,
				'type'		=> 'switch',
				'required' 	=> array( 'restaurant_show_rating_filter', '=', 1 ),
			),
			array(
				'id'		=> 'restaurant_posts',
				'type'	 	=> 'text',
				'title'		=> esc_html__( 'Restaurants per page', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Select a number of restaurants to show on restaurant List Page', 'panagea' ),
				'default'	=> '12',
			),
			array(
				'id'		=> 'restaurant_list_zoom',
				'type'	 	=> 'text',
				'title'		=> esc_html__( 'Map zoom value', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Select a zoom value for Map in List page.', 'panagea' ),
				'default'	=> '14',
			),
		),
	) );

	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Restaurant Email Settings', 'panagea' ),
		'id'		 	=> 'restaurant-email-settings',
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'	 	=> array(
			array(
				'id'		=> 'restaurant_confirm_email_start',
				'type'	 	=> 'section',
				'title'		=> esc_html__( 'Customer Email Setting', 'panagea' ),
				'indent'	=> true,
			),
			array(
				'title' 	=> esc_html__( 'Customer Booking Confirmation Notification', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Enable booking confirmation email to customer.', 'panagea' ),
				'id' 		=> 'restaurant_booked_notify_customer',
				'default' 	=> true,
				'type' 		=> 'switch'
			),
			array(
				'title' 	=> esc_html__( 'Booking Confirmation Email Subject', 'panagea' ),
				'subtitle' 	=> esc_html__( 'restaurant booking confirmation email subject.', 'panagea' ),
				'id' 		=> 'restaurant_confirm_email_subject',
				'default' 	=> 'Your booking at [restaurant_name]',
				'type'		=> 'text',
				'required'	=> array( 'restaurant_booked_notify_customer', '=', '1' ),
			),
			array(
				'title' 	=> esc_html__( 'Booking Confirmation Email Description', 'panagea' ),
				'subtitle' => esc_html__( 'restaurant booking confirmation email description.', 'panagea' ),
				'id' 		=> 'restaurant_confirm_email_description',
				'default' 	=> $restaurant_confirm_email_description,
				'type' 		=> 'editor',
				'required'	=> array( 'restaurant_booked_notify_customer', '=', '1' ),
			),
			array(
				'id'	 	=> 'restaurant_confirm_email_end',
				'type'		=> 'section',
				'indent' 	=> false,
			),
			array(
				'id'		=> 'restaurant_admin_email_start',
				'type'	 	=> 'section',
				'title'		=> esc_html__( 'Admin Notification Setting', 'panagea' ),
				'indent'	=> true,
			),
			array(
				'title' 	=> esc_html__( 'Administrator Notification', 'panagea' ),
				'subtitle' 	=> esc_html__( 'enable individual booked email notification to site administrator.', 'panagea' ),
				'id' 		=> 'restaurant_booked_notify_admin',
				'default' 	=> true,
				'type' 		=> 'switch'
			),
			array(
				'title' 	=> esc_html__( 'Administrator Booking Notification Email Subject', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Administrator Notification Email Subject for restaurant Booking.', 'panagea' ),
				'id' 		=> 'restaurant_admin_email_subject',
				'default' 	=> 'Received a booking at [restaurant_name]',
				'required' 	=> array( 'restaurant_booked_notify_admin', '=', '1' ),
				'type' 		=> 'text'
			),
			array(
				'title' 	=> esc_html__( 'Administrator Booking Notification Email Description', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Administrator Notification Email Description for restaurant Booking.', 'panagea' ),
				'id' 		=> 'restaurant_admin_email_description',
				'default' 	=> $restaurant_admin_email_description,
				'required' 	=> array( 'restaurant_booked_notify_admin', '=', '1' ),
				'type' 		=> 'editor'
			),
			array(
				'id'	 	=> 'restaurant_admin_email_end',
				'type'		=> 'section',
				'indent' 	=> false,
			),
			array(
				'id'		=> 'restaurant_bowner_email_start',
				'type'	 	=> 'section',
				'title'		=> esc_html__( 'Business Owner Notification Setting', 'panagea' ),
				'indent'	=> true,
			),
			array(
				'title' 	=> esc_html__( 'Business Owner Notification', 'panagea' ),
				'subtitle' 	=> esc_html__( 'enable individual booked email notification to Business Owner.', 'panagea' ),
				'id' 		=> 'restaurant_booked_notify_bowner',
				'default' 	=> false,
				'type' 		=> 'switch'
			),
			array(
				'title' 	=> esc_html__( 'Business Owner Booking Notification Email Subject', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Business Owner Notification Email Subject for restaurant Booking.', 'panagea' ),
				'id' 		=> 'restaurant_bowner_email_subject',
				'default' 	=> 'Received a booking at [restaurant_name]',
				'required' 	=> array( 'restaurant_booked_notify_bowner', '=', '1' ),
				'type' 		=> 'text'
			),
			array(
				'title' 	=> esc_html__( 'Business Owner Booking Notification Email Description', 'panagea' ),
				'subtitle' 	=> esc_html__( 'Business Owner Notification Email Description for restaurant Booking.', 'panagea' ),
				'id' 		=> 'restaurant_bowner_email_description',
				'default' 	=> $restaurant_bowner_email_description,
				'required' 	=> array( 'restaurant_booked_notify_bowner', '=', '1' ),
				'type' 		=> 'editor'
			),
			array(
				'id'	 	=> 'restaurant_bowner_email_end',
				'type'		=> 'section',
				'indent' 	=> false,
			),
		),
	) );

	// add-on compatibility
	$restaurant_add_on_settings = apply_filters( 'panagea_options_restaurant_addon_settings', array() );
	if ( ! empty( $restaurant_add_on_settings ) ) {
		Redux::setSection( $opt_name, array(
			'title'			=> esc_html__( 'Restaurant Add-On Settings', 'panagea' ),
			'id'		 	=> 'restaurant-add-settings',
			'subsection' 	=> true,
			'fields'	 	=> $restaurant_add_on_settings
		) );
	}
	
}

if ( class_exists( 'WooCommerce' ) ) { 

	Redux::setSection( $opt_name, array(
		'title' => esc_html__( 'WooCommerce', 'panagea' ),
		'id'	=> 'woocommerce-settings',
		'icon'	=> 'el el-shopping-cart'
	) );

	// add-on compatibility
	Redux::setSection( $opt_name, array(
		'title'			=> esc_html__( 'Woocommerce Integration', 'panagea' ),
		'icon'			=> 'el el-angle-right',
		'subsection' 	=> true,
		'fields'	 	=> array(
			array(
				'title'	 	=> esc_html__( 'Woocommerce Integration', 'panagea' ),
				'id'		=> 'enable_woocommerce_integration',
				'default'	=> false,
				'type'		=> 'switch',
				'desc'		=> esc_html__( 'If enable this option, you can use all WooCommerce features including Payment Gateways, Cart and Checkout system', 'panagea' ),
				'on'		=> esc_html__( 'Enable', 'panagea' ),
				'off'		=> esc_html__( 'Disable', 'panagea' ),
			)
		)
	) );
}

Redux::setSection( $opt_name, array(
		'title' => esc_html__( 'Social Settings', 'panagea' ),
		'id'	=> 'social-settings',
	) );
Redux::setSection( $opt_name, array(
	'title'			=> esc_html__( 'Social Links', 'panagea' ),
	'id'		 	=> 'social-links',
	'desc'			=> esc_html__( 'Please use social_buttons shortcode or social buttons widget to show social follow links.', 'panagea' ),
	'subsection'	=> true,
	'fields'	 	=> array(
		array(
			'title' => esc_html__('Facebook', 'panagea'),
			'desc'	=> esc_html__( 'Insert your custom link to show the Facebook icon. Leave blank to hide icon.', 'panagea' ),
			'id'	=> 'facebook',
			'type'	=> 'text',
		),
		array(
			'title' => esc_html__('Twitter', 'panagea'),
			'desc'	=> esc_html__( 'Insert your custom link to show the Twitter icon. Leave blank to hide icon.', 'panagea' ),
			'id'	=> 'twitter',
			'type'	=> 'text',
		),
		array(
			'title' => esc_html__('Google+', 'panagea'),
			'desc'	=> esc_html__( 'Insert your custom link to show the Google+ icon. Leave blank to hide icon.', 'panagea' ),
			'id'	=> 'google',
			'type'	=> 'text',
		),
		array(
			'title' => esc_html__('Instagram', 'panagea'),
			'desc'	=> esc_html__( 'Insert your custom link to show the Instagram icon. Leave blank to hide icon.', 'panagea' ),
			'id'	=> 'instagram',
			'type'	=> 'text',
		),
		array(
			'title' => esc_html__('Pinterest', 'panagea'),
			'desc'	=> esc_html__( 'Insert your custom link to show the Pinterest icon. Leave blank to hide icon.', 'panagea' ),
			'id'	=> 'pinterest',
			'type'	=> 'text',
		),
		array(
			'title' => esc_html__('Vimeo', 'panagea'),
			'desc'	=> esc_html__( 'Insert your custom link to show the Vimeo icon. Leave blank to hide icon.', 'panagea' ),
			'id'	=> 'vimeo',
			'type'	=> 'text',
		),
		array(
			'title' => esc_html__('YouTube', 'panagea'),
			'desc'	=> esc_html__( 'Insert your custom link to show the YouTube icon. Leave blank to hide icon.', 'panagea' ),
			'id'	=> 'youtube-play',
			'type'	=> 'text',
		),
		array(
			'title' => esc_html__('LinkedIn', 'panagea'),
			'desc'	=> esc_html__( 'Insert your custom link to show the LinkedIn icon. Leave blank to hide icon.', 'panagea' ),
			'id'	=> 'linkedin',
			'type'	=> 'text',
		),
	)
) );

Redux::setSection( $opt_name, array(
	'title'			=> esc_html__( 'Social Share', 'panagea' ),
	'id'		 	=> 'social-shares',
	'desc'			=> esc_html__( 'Please use social_buttons shortcode or social buttons widget to show social share links.', 'panagea' ),
	'subsection'	=> true,
	'fields'	 	=> array(
		array(
			'title' => esc_html__('Facebook', 'panagea'),
			'id'	=> 'facebook_share',
			'type'	=> 'switch',
			'default'	=> true,
		),
		array(
			'title' => esc_html__('Twitter', 'panagea'),
			'id'	=> 'twitter_share',
			'type'	=> 'switch',
			'default'	=> true,
		),
		array(
			'title' => esc_html__('Google+', 'panagea'),
			'id'	=> 'google_share',
			'type'	=> 'switch',
			'default'	=> true,
		),
		array(
			'title' => esc_html__('Pinterest', 'panagea'),
			'id'	=> 'pinterest_share',
			'type'	=> 'switch',
			'default'	=> false,
		),
		array(
			'title' => esc_html__('LinkedIn', 'panagea'),
			'id'	=> 'linkedin_share',
			'type'	=> 'switch',
			'default'	=> false,
		),
	)
) );

Redux::setSection( $opt_name, array(
	'title'		=> esc_html__( 'Custom JS & CSS', 'panagea' ),
	'id'		=> 'custom-code',
	'icon'		=> 'el el-brush',
	'fields'	=> array(
		array(
			'id'		=> 'custom_css',
			'type'	 	=> 'ace_editor',
			'title'		=> esc_html__( 'Custom CSS Code', 'panagea' ),
			'subtitle'	=> esc_html__( 'Paste your CSS code here.', 'panagea' ),
			'mode'	 	=> 'css',
			'theme'		=> 'chrome',
			'default'	=> ""
		),
		array(
			'id'		=> 'custom_js',
			'type'	 	=> 'ace_editor',
			'title'		=> esc_html__( 'Custom Javascript Code', 'panagea' ),
			'subtitle' 	=> esc_html__( 'Paste your Javascript code here.', 'panagea' ),
			'mode'	 	=> 'javascript',
			'theme'		=> 'chrome',
			'default'	=> ""
		),
	)
) );