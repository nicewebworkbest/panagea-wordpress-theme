<?php
/*
 Template Name: Login Page Template
 */
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

get_header();

$signup_url = add_query_arg( 'action', 'register', panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) );
$login_url = strtok( filter_input( INPUT_SERVER, 'REQUEST_URI' ), '?' );

if ( have_posts() ) :
	while ( have_posts() ) : the_post(); ?>

	<div id="login">
		<aside>
			<figure>
				<a href="<?php echo esc_url( home_url('/') ); ?>">
					<img src="<?php echo esc_url( panagea_logo_sticky_url() ) ?>" width="<?php echo esc_attr( panagea_get_header_logo_width() ) ?>" height="<?php echo esc_attr( panagea_get_header_logo_height() ) ?>" data-retina="true" alt="<?php esc_attr_e( 'Panagea', 'panagea' ); ?>" class="logo_sticky">
				</a>
			</figure>
			<?php if ( isset( $_GET['action'] ) && ( $_GET['action'] == 'register' ) ) { ?>
				<form name="registerform" class="login-form" action="<?php echo esc_url( wp_registration_url() )?>" method="post">
					<?php
					if ( class_exists( 'APSL_Lite_Class' ) ) {
						echo do_shortcode( "[apsl-login-lite]" );
						echo '<div class="divider"><span>Or</span></div>';
					}
					?>

					<?php 
					if ( isset( $_GET['error_code'] ) && ! empty( $_GET['error_code'] ) ) { 
						switch ( $_GET['error_code'] ) {
							case 'empty_username':
								?>
								<div class="alert alert-info">
									<span id="login_error"><strong><?php _e('Error: ', 'panagea') ?></strong><?php _e( 'Please enter a username', 'panagea' ); ?></span>
								</div>
								<?php
								break;

							case 'invalid_username':
								?>
								<div class="alert alert-info">
									<span id="login_error"><strong><?php _e('Error: ', 'panagea') ?></strong><?php _e( "The username isn't correct", "panagea" ); ?></span>
								</div>
								<?php
								break;

							case 'username_exists':
								?>
								<div class="alert alert-info">
									<span id="login_error"><strong><?php _e('Error: ', 'panagea') ?></strong><?php _e( "This username is already registered. Please choose another one.", "panagea" ); ?></span>
								</div>
								<?php
								break;

							case 'empty_email':
								?>
								<div class="alert alert-info">
									<span id="login_error"><strong><?php _e('Error: ', 'panagea') ?></strong><?php _e( 'Please enter an email address', 'panagea' ); ?></span>
								</div>
								<?php
								break;

							case 'invalid_email':
								?>
								<div class="alert alert-info">
									<span id="login_error"><strong><?php _e('Error: ', 'panagea') ?></strong><?php _e( "The email address isn't correct", "panagea" ); ?></span>
								</div>
								<?php
								break;

							case 'email_exists':
								?>
								<div class="alert alert-info">
									<span id="login_error"><strong><?php _e('Error: ', 'panagea') ?></strong><?php _e( "This email is already registered, please choose another one.", "panagea" ); ?></span>
								</div>
								<?php
								break;
							
							default:
								break;
						}
					} else { 
						?>

						<p id="reg_passmail"><?php _e( 'Registration confirmation will be e-mailed to you.', 'panagea') ?></p>

						<?php
					}
					?>

					<div class="form-group">
						<label><?php esc_html_e( 'Username', 'panagea' ); ?></label>
						<input type="text" name="user_login" class="form-control" placeholder="<?php esc_attr_e( 'Username', 'panagea' ); ?>">
						<i class="ti-user"></i>
					</div>

					<div class="form-group">
						<label><?php esc_html_e( 'Email', 'panagea' ); ?></label>
						<input type="email" name="user_email" class="form-control" placeholder="<?php esc_attr_e( 'Email', 'panagea' ); ?>">
					</div>

					<input type="hidden" name="redirect_to" value="<?php echo esc_url( add_query_arg( 'checkemail', 'registered', panagea_get_current_page_url() ) ); ?>">

					<div id="pass-info" class="clearfix"></div>

					<button class="btn_1 rounded full-width add_top_30"><?php esc_html_e( 'Register Now!', 'panagea' ); ?></button>
					
					<div class="text-center add_top_10"><?php esc_html_e( 'Already have an acccount?', 'panagea' ); ?> <strong><a href="<?php echo esc_url( $login_url );?>"><?php esc_html_e( 'Sign In', 'panagea' ); ?></a></strong></div>
				</form>
			<?php } else if ( isset( $_GET['action'] ) && ( $_GET['action'] == 'lostpassword' ) ) { ?>
				<form name="lostpasswordform" class="login-form" action="<?php echo esc_url( wp_lostpassword_url() ) ?>" method="post">
					<?php
					if ( class_exists( 'APSL_Lite_Class' ) ) {
						echo do_shortcode( "[apsl-login-lite]" );
						echo '<div class="divider"><span>Or</span></div>';
					}
					?>

					<div class="form-group">
						<?php esc_html_e( 'Please enter your username or email address. You will receive a link to create a new password via email.', 'panagea' ); ?>
					</div>

					<div class="form-group">
						<label><?php esc_html_e( 'Username or E-mail', 'panagea' ); ?></label>
						<input type="text" name="user_login"  class="form-control" placeholder="<?php esc_attr_e( 'Username or E-mail', 'panagea' ); ?>" value="">
					</div>

					<button type="submit" class="btn_1 rounded full-width add_top_30"><?php esc_html_e( 'Get New Password', 'panagea' ); ?></button>

					<input type="hidden" name="redirect_to" value="<?php echo esc_url( add_query_arg( 'checkemail', 'confirm', $login_url ) ); ?>">

					<br />

					<div class="text-center add_top_10">
						<strong><a href="<?php echo esc_url( $login_url );?>" class="underline"><?php esc_html_e( 'Login', 'panagea' ); ?></a></strong>
						<?php if ( get_option('users_can_register') ) { ?>
						 | <strong><a href="<?php echo esc_url( $signup_url ); ?>" class="underline"><?php esc_html_e( "Sign Up", 'panagea' ); ?></a></strong>
						<?php } ?>
					</div>
				</form>
			<?php } else { ?>
				<form name="loginform" class="login-form" action="<?php echo esc_url( wp_login_url() ); ?>" method="post">
					<?php
					if ( class_exists( 'APSL_Lite_Class' ) ) {
						echo do_shortcode( "[apsl-login-lite]" );
						echo '<div class="divider"><span>Or</span></div>';
					}
					?>

					<?php if ( ! empty( $_GET['login'] ) && ( $_GET['login'] == 'failed' ) ) { ?>
						<div class="alert alert-info"><span class=""><?php _e( 'Invalid username or password', 'panagea' ); ?></span></div>
					<?php } ?>

					<div class="form-group">
						<?php if ( isset( $_GET['checkemail'] ) ) {
							esc_html_e( 'Check your e-mail for the confirmation link.', 'panagea' );
						} ?>
					</div>

					<div class="form-group">
						<label><?php esc_html_e( 'Username', 'panagea' ); ?></label>
						<input type="text" name="log" class="form-control" placeholder="<?php esc_attr_e( 'Username', 'panagea' ); ?>" value="<?php echo empty($_GET['user']) ? '' : esc_attr( $_GET['user'] ) ?>">
						<i class="ti-user"></i>
					</div>

					<div class="form-group">
						<label><?php esc_html_e( 'Password', 'panagea' ); ?></label>
						<input type="password" name="pwd" class="form-control" placeholder="<?php esc_attr_e( 'Password', 'panagea' ); ?>">
						<i class="icon_lock_alt"></i>
					</div>

					<div class="clearfix add_bottom_30">
						<div class="checkboxes float-left">
							<label class="container_check"><?php esc_html_e( 'Remember me', 'panagea' ); ?>
								<input type="checkbox" name="rememberme" tabindex="3" value="forever" id="rememberme">
								<span class="checkmark"></span>
							</label>
						</div>
						<div class="float-right mt-1">
							<a id="forgot" href="<?php echo esc_url( add_query_arg( 'action', 'lostpassword', $login_url ) ); ?>"><?php esc_html_e( 'Forgot password?', 'panagea' ); ?></a>
						</div>
					</div>

					<button type="submit" class="btn_1 rounded full-width"><?php esc_html_e( 'Login to Panagea', 'panagea'); ?></button>

					<input type="hidden" name="redirect_to" value="<?php echo esc_url( panagea_start_page_url() ); ?>">

					<?php if ( get_option('users_can_register') ) { ?>
						<div class="text-center add_top_10">
							<?php esc_html_e( 'New to Panagea?', 'panagea' ); ?> <strong><a href="<?php echo esc_url( $signup_url ); ?>"><?php esc_html_e( 'Sign up!', 'panagea' ); ?></a></strong>
						</div>
					<?php } ?>
				</form>
			<?php }?>
			<?php if ( ! empty( panagea_get_opt( 'copyright' ) ) ) { ?>
				<div class="copy"><?php echo panagea_get_opt( 'copyright' ); ?></div>
			<?php } ?>
		</aside>
	</div>
	<!-- /login -->

	<?php if ( ! empty( panagea_get_opt( 'login_page_bg_image' ) ) && ! empty( panagea_get_opt( 'login_page_bg_image', 'url' ) ) ) { ?>
		<style type="text/css">
			.page-template-template-login{ background-image: url(<?php echo esc_url( panagea_get_opt( 'login_page_bg_image', 'url' ) ); ?>); }
		</style>
	<?php } ?>

	<?php 
	endwhile;
endif;

get_footer();