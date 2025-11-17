<?php
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

get_header();

if ( have_posts() ) {
	while ( have_posts() ) : the_post();

		$post_id = get_the_ID();

		$slider_shortcode = get_post_meta( $post_id, '_slider_shortcode', true );
		$tour_marker_img_url = panagea_tour_map_marker();
		$header_img_src = panagea_get_header_image_src( $post_id );

		$sidebar_position = panagea_get_sidebar_position( $post_id );
		$content_class = 'post-content';
		if ( 'no' != $sidebar_position ) {
			$content_class .= ' col-lg-9';
		}

		$wishlist = array();
		if ( is_user_logged_in() ) {
			$user_id = get_current_user_id();
			$wishlist = get_user_meta( $user_id, 'wishlist', true );
		}
?>
	<main>
	<?php
		if ( ! empty( $slider_shortcode ) ) {
			echo '<div class="full-slider-wrapper">';
			echo do_shortcode( $slider_shortcode );
			echo '</div>';
		} elseif ( ! empty( $header_img_src ) ) {
			$header_img_height = panagea_get_header_image_height( $post_id );
			$header_content = panagea_get_header_content( $post_id );
			?>
			<section class="hero_in tours" style="height: <?php echo esc_attr( $header_img_height ); ?>px;">
				<div class="bg-wrapper" style="height: <?php echo esc_attr( $header_img_height ); ?>px;">
					<div class="effect-bg" style="background: url(<?php echo esc_url( $header_img_src ); ?>) center center / cover no-repeat;"></div>
				</div>
				<div class="wrapper">
					<div class="container">
						<?php echo balancetags( $header_content ); ?>
					</div>
					<?php
						if ( ! empty( $gallery_imgs ) ) {
							?>
							<span class="magnific-gallery">
								<?php 
								foreach ( $gallery_imgs as $gallery_img ) {
									?>
									<a href="<?php echo esc_url( wp_get_attachment_url( $gallery_img, 'full' ) ); ?>" class="btn_photos" data-effect="mfp-zoom-in"><?php esc_html_e( 'View photos', 'panagea' ); ?></a>
									<?php
								}
								?>
							</span>
							<?php
						}
					?>
				</div>
			</section>
			<!--/hero_in-->
		<?php
		}
	
		if ( ! is_front_page() ) {
			panagea_breadcrumbs();
		}
		?>

		<div class="container margin_60_35">
			<div class="row">
				<?php
				if ( empty( $wishlist ) ) {
					if ( is_user_logged_in() ) {
						echo '<h5 class="empty-list">' . esc_html__( 'Your wishlist is empty.', 'panagea' ) . '</h5>';
					} else {
						echo '<h5 class="empty-list">' . esc_html__( 'You need to login to check your wishlist', 'panagea' ) . '</h5>';
					}
				} else {
					foreach( $wishlist as $post_id ) {
						global $post_id;
						$post_id = panagea_post_clang_id( $post_id );
						$post_type = get_post_type( $post_id );
						if ( ! empty( $post_type ) ) {
							panagea_get_template( 'loop-grid.php', '/templates/' . get_post_type( $post_id ) . '/');
						}
					}
				}
				?>
			</div>
		</div>

		<div class="bg_color_1">
			<div class="container margin_60_35">

				<div class="<?php if ( 'no' != $sidebar_position ) echo 'row' ?>">
					<?php if ( 'left' == $sidebar_position ) : ?>
						<aside class="col-md-3 add_bottom_30">
							<?php generated_dynamic_sidebar(); ?>
						</aside><!-- End aside -->
					<?php endif; ?>

					<div class="<?php echo esc_attr( $content_class ); ?>">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'full', array('class' => 'img-fluid') );
						}
						
						the_content();

						wp_link_pages('before=<div class="page-links">&after=</div>');
						
						if ( comments_open() || get_comments_number() ) {
							comments_template();
						}
						?>
					</div>

					<?php if ( 'right' == $sidebar_position ) : ?>
						<aside class="col-md-3 add_bottom_30">
							<?php generated_dynamic_sidebar(); ?>
						</aside><!-- End aside -->
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="bottom-content">
			<?php
				$bottom_content = panagea_get_bottom_content( $post_id );
				echo balancetags( $bottom_content );
			?>
		</div>
		
		<?php 
	endwhile;
}


get_footer();