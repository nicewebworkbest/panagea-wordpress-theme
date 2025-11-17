<?php
/* Footer Template */
if ( ! defined( 'ABSPATH' ) ) {
	exit; 
}
?>
		<footer>
			<div class="container margin_60_35">
				<div class="row">
					<div class="col-lg-5 col-md-12 p-r-5 sidebar-footer-1">

						<?php if ( is_active_sidebar( 'sidebar-footer-1' ) ) : ?>
							<?php dynamic_sidebar( 'sidebar-footer-1' ); ?>
						<?php endif; ?>

					</div>
					<div class="col-lg-3 col-md-6 ml-lg-auto sidebar-footer-2">

						<?php if ( is_active_sidebar( 'sidebar-footer-2' ) ) : ?>
							<?php dynamic_sidebar( 'sidebar-footer-2' ); ?>
						<?php endif; ?>

					</div>
					<div class="col-lg-3 col-md-6 sidebar-footer-3">

						<?php if ( is_active_sidebar( 'sidebar-footer-3' ) ) : ?>
							<?php dynamic_sidebar( 'sidebar-footer-3' ); ?>
						<?php endif; ?>

					</div>
				</div>
				<!--/row-->
				<hr>
				<div class="row">
					<div class="col-lg-6 sidebar-footer-4">
						<?php if ( is_active_sidebar( 'sidebar-footer-4' ) ) : ?>
							<?php dynamic_sidebar( 'sidebar-footer-4' ); ?>
						<?php endif; ?>
					</div>
					<div class="col-lg-6 sidebar-footer-5">
						<?php if ( is_active_sidebar( 'sidebar-footer-5' ) ) : ?>
							<?php dynamic_sidebar( 'sidebar-footer-5' ); ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</footer>
	<!--/footer-->
	</div>
	<!-- page -->
	
	<!-- Sign In Popup -->
	<div id="sign-in-dialog" class="zoom-anim-dialog mfp-hide">
		<div class="small-dialog-header">
			<h3><?php esc_html_e( 'Sign In', 'panagea' ) ?></h3>
		</div>
		<form name="loginform" action="<?php echo esc_url( wp_login_url() ); ?>" method="post" class="login-form">
			<div class="sign-in-wrapper">
				
				<?php

				$login_url = panagea_get_opt( 'login_page' );
				if ( ! empty( $login_url ) ) {
					$signup_url = add_query_arg( 'action', 'register', panagea_get_permalink_clang( $login_url ) );
					$forgot_url = add_query_arg( 'action', 'lostpassword', panagea_get_permalink_clang( $login_url ) );
				} else {
					$signup_url = wp_registration_url();
					$forgot_url = wp_lostpassword_url();
				}

				if ( class_exists( 'APSL_Lite_Class' ) ) {
					echo do_shortcode( "[apsl-login-lite]" );
					echo '<div class="divider"><span>Or</span></div>';
				}
				?>

				<div class="form-group">
					<label><?php esc_html_e( 'Username', 'panagea' ); ?></label>
					<input type="text" name="log" class="form-control" placeholder="<?php esc_attr_e( 'Username', 'panagea' ); ?>">
					<i class="ti-user"></i>
				</div>

				<div class="form-group">
					<label><?php esc_html_e( 'Password', 'panagea' ); ?></label>
					<input type="password" name="pwd" class="form-control" placeholder="<?php esc_attr_e( 'Password', 'panagea' ); ?>">
						<i class="icon_lock_alt"></i>
				</div>

				<div class="clearfix add_bottom_15">
					<div class="checkboxes float-left">
						<label class="container_check"><?php esc_html_e( 'Remember me', 'panagea' ); ?>
							<input type="checkbox" name="rememberme" tabindex="3" value="forever">
							<span class="checkmark"></span>
						</label>
					</div>
					<div class="float-right mt-1">
						<a id="forgot" href="<?php echo esc_url( $forgot_url ); ?>"><?php esc_html_e( 'Forgot password?', 'panagea' ); ?></a>
					</div>
				</div>

				<div class="text-center"><input type="submit" value="<?php esc_attr_e( 'Log In', 'panagea'); ?>" class="btn_1 full-width"></div>

				<?php if ( get_option('users_can_register') ) { ?>
					<div class="text-center">
						<?php esc_html_e( 'Don\'t have an account?', 'panagea' ); ?> <a href="<?php echo esc_url( $signup_url ); ?>"><?php esc_html_e( 'Sign up!', 'panagea' ); ?></a>
					</div>
				<?php } ?>
			</div>
		</form>
		<!--form -->
	</div>
	<!-- /Sign In Popup -->
	
	<div id="toTop"></div><!-- Back to top button -->
	<?php wp_footer(); ?>
</body>
</html>