<?php
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

get_header();

if ( have_posts() ) {
	while ( have_posts() ) : the_post();

		$post_id = get_the_ID();

		$slider_shortcode = get_post_meta( $post_id, '_slider_shortcode', true );
		$header_img_src = panagea_get_header_image_src( $post_id );
		$header_show_title = get_post_meta( $post_id, '_header_show_title', true );
		$sidebar_position = panagea_get_sidebar_position( $post_id );
		$content_class = '';
		if ( 'no' != $sidebar_position ) {
			$content_class .= ' col-md-9';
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
			<section class="hero_in" style="height: <?php echo esc_attr( $header_img_height ); ?>px;">
				<div class="bg-wrapper" style="height: <?php echo esc_attr( $header_img_height ); ?>px;">
					<div class="effect-bg" style="background: url(<?php echo esc_url( $header_img_src ); ?>) center center / cover no-repeat;"></div>
				</div>
				
				<div class="wrapper">
					<div class="container">
						<?php if ( ! empty( $header_show_title ) ) : ?>
							<h1 class="fadeInUp"><span></span><?php the_title(); ?></h1>
						<?php endif; ?>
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
			<div class="<?php if ( 'no' != $sidebar_position ) echo 'row' ?>">
				<?php if ( 'left' == $sidebar_position ) : ?>
					<aside class="col-md-3 add_bottom_30">
						<?php generated_dynamic_sidebar(); ?>
					</aside><!-- End aside -->
				<?php endif; ?>

				<div class="<?php echo esc_attr( $content_class ); ?>">
					<?php if ( empty( $slider_shortcode ) && empty( $header_img_src ) ) : ?>
						<h1><?php the_title(); ?></h1>
					<?php endif; ?>
					<?php 
					if ( has_post_thumbnail() ) { 
						the_post_thumbnail( 'full', array( 'class' => 'img-fluid' ) ); 
					}
					?>
					<div class="post-content clearfix">
						<?php
						the_content();
						?>
					</div>
					<?php
					wp_link_pages('before=<div class="page-links"><ul class="page-numbers">&after=</ul></div>&pagelink=<li>%</li>');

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
		</div><!-- end post -->	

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