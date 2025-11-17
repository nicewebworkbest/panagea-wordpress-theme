<?php
/**
 * Theme Option Value Compile
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
function panagea_hex2rgb( $hex ) {
	$hex = str_replace( "#", "", $hex );
				
	if( strlen( $hex ) == 3 ) {
		$r = hexdec( substr( $hex, 0, 1 ) . substr( $hex, 0, 1 ) );
		$g = hexdec( substr( $hex, 1, 1 ) . substr( $hex, 1, 1 ) );
		$b = hexdec( substr( $hex, 2, 1 ) . substr( $hex, 2, 1 ) );
	} else {
		$r = hexdec( substr( $hex, 0, 2 ) );
		$g = hexdec( substr( $hex, 2, 2 ) );
		$b = hexdec( substr( $hex, 4, 2 ) );
	}
	$rgb = array( $r, $g, $b );
	return implode( ",", $rgb );
}
?>


//-------------------- Base Colors --------------------//
$body-color:					<?php if ( ! empty( panagea_get_opt( 'body_background_color') ) ) { echo panagea_get_opt( 'body_background_color'); } else { echo '#f8f8f8'; } ?>;
$body-text-color:				<?php if ( ! empty( panagea_get_opt( 'body_font_base', 'color') ) ) { echo panagea_get_opt( 'body_font_base', 'color'); } else { echo '#555'; } ?>;
$heading-color:				 	<?php if ( ! empty( panagea_get_opt( 'heading_color') ) ) { echo panagea_get_opt( 'heading_color'); } else { echo '#333'; } ?>;
$header-background-color:		<?php if ( ! empty( panagea_get_opt( 'header_background_color') ) ) { echo panagea_get_opt( 'header_background_color'); } else { echo '#fff'; } ?>;
$header-sticky-bg-color:		<?php if ( ! empty( panagea_get_opt( 'header-sticky-bg-color') ) ) { echo panagea_get_opt( 'header-sticky-bg-color'); } else { echo '#fff'; } ?>;
$menu-popup-bg-color:			<?php if ( ! empty( panagea_get_opt( 'menu-popup-bg-color') ) ) { echo panagea_get_opt( 'menu-popup-bg-color'); } else { echo '#fff'; } ?>;

$color-1:						<?php if ( ! empty( panagea_get_opt( 'skin_color') ) ) { echo panagea_get_opt( 'skin_color'); } else { echo '#fc5b62'; } ?>;
$color-2:						#0054a6;
$color-3:						#32a067;
$color-4:						#121921;
$color-5:						#FFC107;

$block-reveal-color-1:			$color-2;

$border-color-2:				#ededed;
$border-color-3:				#d2d8dd;

//-------------------- Line Height Variables --------------------//
$line-height-base:				1.6;
$line-height-large:				1.8;
$line-height-none:				1;

//-------------------- Fonts --------------------//
$font-main:						<?php if ( ! empty( panagea_get_opt( 'body_font_base', 'font-family') ) ) { echo panagea_get_opt( 'body_font_base', 'font-family'); } else { echo 'Poppins'; } ?>, Helvetica, sans-serif;
$font-size-base:				<?php if ( ! empty( panagea_get_opt( 'body_font_base', 'font-size' ) ) ) { echo panagea_get_opt( 'body_font_base', 'font-size' ); } else { echo '14px'; } ?>;
$menu-font:						<?php if ( ! empty( panagea_get_opt( 'menu-font', 'font-family') ) ) { echo panagea_get_opt( 'menu-font', 'font-family'); } else { echo 'Poppins'; } ?>, Helvetica, sans-serif;
$menu-font-size:				<?php if ( ! empty( panagea_get_opt( 'menu-font', 'font-size' ) ) ) { echo panagea_get_opt( 'menu-font', 'font-size' ); } else { echo '14px'; } ?>;
$menu-font-weight:				<?php if ( ! empty( panagea_get_opt( 'menu-font', 'font-weight' ) ) ) { echo panagea_get_opt( 'menu-font', 'font-weight' ); } else { echo '500'; } ?>;
$menu-color:					<?php if ( ! empty( panagea_get_opt( 'menu-font-color', 'regular' ) ) ) { echo panagea_get_opt( 'menu-font-color', 'regular' ); } else { echo '#fff'; } ?>;
$menu-hover-color:				<?php if ( ! empty( panagea_get_opt( 'menu-font-color', 'hover' ) ) ) { echo panagea_get_opt( 'menu-font-color', 'hover' ); } else { echo '#fff'; } ?>;
$menu-popup-font:				<?php if ( ! empty( panagea_get_opt( 'menu-popup-font', 'font-family') ) ) { echo panagea_get_opt( 'menu-popup-font', 'font-family'); } else { echo 'Poppins'; } ?>, Helvetica, sans-serif;
$menu-popup-font-size:			<?php if ( ! empty( panagea_get_opt( 'menu-popup-font', 'font-size' ) ) ) { echo panagea_get_opt( 'menu-popup-font', 'font-size' ); } else { echo '13px'; } ?>;
$menu-popup-font-weight:		<?php if ( ! empty( panagea_get_opt( 'menu-popup-font', 'font-weight' ) ) ) { echo panagea_get_opt( 'menu-popup-font', 'font-weight' ); } else { echo '400'; } ?>;
$menu-popup-color:				<?php if ( ! empty( panagea_get_opt( 'menu-popup-font-color', 'regular' ) ) ) { echo panagea_get_opt( 'menu-popup-font-color', 'regular' ); } else { echo '#555'; } ?>;
$menu-popup-hover-color:		<?php if ( ! empty( panagea_get_opt( 'menu-popup-font-color', 'hover' ) ) ) { echo panagea_get_opt( 'menu-popup-font-color', 'hover' ); } else { echo '#fc5b62'; } ?>;
$menu-sticky-color:			 	<?php if ( ! empty( panagea_get_opt( 'menu-sticky-font-color', 'regular' ) ) ) { echo panagea_get_opt( 'menu-sticky-font-color', 'regular' ); } else { echo '#444'; } ?>;
$menu-sticky-hover-color:		<?php if ( ! empty( panagea_get_opt( 'menu-sticky-font-color', 'hover' ) ) ) { echo panagea_get_opt( 'menu-sticky-font-color', 'hover' ); } else { echo '#fc5b62'; } ?>;

//-------------------- Pricing tables -------------------- //
$pt-number: 3; // number of pricing tables
$header-mobile-height: 80px;
$pt-margin: 0.015; // distance between tables - percentage value
$pt-features-number: 6;
$pt-feature-mobile-width: 100px;

//-------------------- Responsive sizes -------------------- //
$large-device-width: 1199px; // Large devices (desktops, less than 1200px)
$medium-device-width: 991px; // Medium devices (tablets, less than 992px)
$small-device-width: 767px;	// Small devices (landscape phones, less than 768px)
$extra-small-device-width: 575px;	// Extra small devices (portrait phones, less than 576px)
