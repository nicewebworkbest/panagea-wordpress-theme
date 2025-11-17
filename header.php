<?php
/* Main Header Template */
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!-- Favicons-->
	<?php if ( function_exists( 'wp_site_icon' ) && has_site_icon() ) : ?>
		<?php wp_site_icon(); ?>
	<?php else : ?>
		<link rel="shortcut icon" href="<?php echo esc_url( panagea_favicon_url() ); ?>" type="image/x-icon">
	<?php endif; ?>
	
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
		
	<div id="page">

	<?php
	$header_class = 'header';
	if ( ! empty ( panagea_get_opt( 'header_style' ) ) && ( panagea_get_opt( 'header_style' ) == 'plain' ) ) {
			$header_class .= ' plain';
	}
	?>
		<?php if ( ! empty( panagea_get_opt( 'preload' ) ) ) : ?>
			<div id="preloader"><div data-loader="circle-side"></div></div><!-- /Page Preload -->
		<?php endif; ?>
		<header class="<?php echo esc_attr( $header_class ); ?>">
			<div id="logo">
				<a href="<?php echo esc_url( home_url('/') ); ?>">
					<img src="<?php echo esc_url( panagea_logo_url() ); ?>" width="<?php echo esc_attr( panagea_get_header_logo_width() ); ?>" height="<?php echo esc_attr( panagea_get_header_logo_height() ); ?>" data-retina="true" alt="<?php esc_attr_e( 'Panagea', 'panagea' ); ?>" class="logo_normal">
					<img src="<?php echo esc_url( panagea_logo_sticky_url() ) ?>" width="<?php echo esc_attr( panagea_get_header_logo_width() ) ?>" height="<?php echo esc_attr( panagea_get_header_logo_height() ) ?>" data-retina="true" alt="<?php esc_attr_e( 'Panagea', 'panagea' ); ?>" class="logo_sticky">
				</a>
			</div>
			<ul id="top_menu">

				<?php
				if ( ! empty( panagea_get_opt( 'header_top_bar_mini_cart' ) ) && panagea_is_woocommerce_integration_enabled() ) :
					?>
					<li>
						<a href="<?php echo esc_url( panagea_get_woocommerce_cart_url() ); ?>" class="cart-menu-btn" title="<?php esc_attr_e( 'Cart', 'panagea' ); ?>"><strong><?php echo sprintf( '%d', WC()->cart->cart_contents_count ); ?></strong></a>
					</li>
					<?php 
				endif;
				?>

				<?php
				if ( ! empty( panagea_get_opt( 'header_top_bar_login' ) ) ) :
					if ( is_user_logged_in() ) {
					?>
						<li><a href="<?php echo esc_url( wp_logout_url( panagea_get_current_page_url() ) ); ?>" class="login" title="<?php esc_attr_e( 'Sign Out', 'panagea' ); ?>"></a></li>
						<?php 
					} else { 
						?>
						<li>
							<a href="<?php echo esc_url( panagea_login_url() ); ?>" id="<?php echo ! empty( panagea_get_opt( 'modal_login' ) ) ? 'sign-in' : ''; ?>" class="login" title="<?php esc_attr_e( 'Sign In', 'panagea' ); ?>"></a>
						</li>
					<?php
					}
				endif;
				?>

				<?php 
				if ( ! empty( panagea_get_opt( 'header_top_bar_wishlist' ) ) ) :
					$wishlist_link = panagea_wishlist_page_url();
					if ( ! empty( $wishlist_link ) ) : 
						?>
						<li>
							<a href="<?php echo esc_url( $wishlist_link ); ?>" class="wishlist_bt_top" title="<?php esc_attr_e( 'Your wishlist', 'panagea' ); ?>"><?php esc_html_e( 'Your wishlist', 'panagea' ); ?></a>
						</li>
						<?php 
					endif; 
				endif;
				?>

				<?php 
				if ( ! empty( panagea_get_opt( 'header_top_bar_enable_custom' ) ) ) :
					?>
					<li>
						<?php echo panagea_get_opt( 'header_top_bar_custom' ); ?>
					</li>
					<?php 
				endif;
				?>
				
			</ul>
			<!-- /top_menu -->
			<a href="#menu" class="btn_mobile">
				<div class="hamburger hamburger--spin" id="hamburger">
					<div class="hamburger-box">
						<div class="hamburger-inner"></div>
					</div>
				</div>
			</a>
			<nav id="menu" class="main-menu">
				<?php 
					if ( has_nav_menu( 'header-menu' ) ) {
						wp_nav_menu( array( 'theme_location' => 'header-menu' ) ); 
					} else { 
						?>
						<div>
							<ul>
								<li class="menu-item"><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e( 'Home', 'panagea'); ?></a></li>
								<li class="menu-item"><a href="<?php echo esc_url( admin_url('nav-menus.php') ); ?>"><?php esc_html_e( 'Configure', 'panagea'); ?></a></li>
							</ul>
						</div>
						<?php 
					} 
				?>
			</nav>

		</header>
		<!-- /header -->