<?php
/* 404 Page Template */
if ( ! defined( 'ABSPATH' ) ) { 
    exit; 
}

get_header();?>

<main>
	<div id="error_page">
		<div class="container">
			<div class="row justify-content-center text-center">
				<div class="col-xl-7 col-lg-9">
					<h2><?php esc_html_e( '404', 'panagea' ); ?> <i class="icon_error-triangle_alt"></i></h2>
					<p><?php esc_html_e( 'We\'re sorry, but the page you were looking for doesn\'t exist.', 'panagea' ); ?></p>
					<form method="get" class="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<div class="search_bar_error">
							<input type="text" class="form-control" placeholder="<?php echo esc_attr__( 'What are you looking for?', 'panagea' ) ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
							<input type="submit" value="<?php echo esc_attr__( 'Search', 'panagea' ); ?>">
						</div>
						<input type="hidden" name="post_type" value="post">
					</form>
				</div>
			</div>
			<!-- /row -->
		</div>
		<!-- /container -->
	</div>
	<!-- /error_page -->
</main>
<!--/main-->

<?php

get_footer();