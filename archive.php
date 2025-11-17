<?php
/* Default Archive Page Template */
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

get_header();

$header_img_src = panagea_get_header_image_src( 'blog' );
$sidebar_position = panagea_get_sidebar_position( 'blog' );
$content_class = 'post-content';
if ( 'no' != $sidebar_position ) {
	$content_class .= ' col-lg-9';
}

?>
<main>
<?php
	if ( ! empty( $header_img_src ) ) {
		$header_img_height = panagea_get_header_image_height( 'blog' );
		$header_content = panagea_get_header_content( 'blog' );
		?>
		<section class="hero_in" style="height: <?php echo esc_attr( $header_img_height ); ?>px;">
			<div class="bg-wrapper" style="height: <?php echo esc_attr( $header_img_height ); ?>px;">
				<div class="effect-bg" style="background: url(<?php echo esc_url( $header_img_src ); ?>) center center / cover no-repeat;"></div>
			</div>
			<div class="wrapper">
				<div class="container">
					<?php echo balancetags( $header_content ); ?>
				</div>
			</div>
		</section>
		<!--/hero_in-->
	<?php
	}

	if ( ! is_home() ) {
		panagea_breadcrumbs();
	}
	?>		

	<div class="container margin_60_35">
		<div class="<?php if ( 'no' != $sidebar_position ) echo 'row' ?>">
			<?php if ( 'left' == $sidebar_position ) : ?>
				<aside class="col-lg-3">
					<?php generated_dynamic_sidebar(); ?>
				</aside><!-- End aside -->
			<?php endif; ?>

			<div class="<?php echo esc_attr( $content_class ); ?>">
				<?php
				if ( have_posts() ) { 
					while( have_posts() ) {
						the_post();
						panagea_get_template( 'loop-blog.php', '/templates' ); 
					}
				} else {
					esc_html_e( 'Nothing Found', 'panagea' );
				}
				?>

				<nav aria-label="...">
					<?php echo paginate_links( array(
													'type'		=> 'list',
													'prev_text'	=> esc_html__( 'Prev', 'panagea' ),
													'next_text'	=> esc_html__( 'Next', 'panagea' ),
												) ); ?>
				</nav>
			</div>

			<?php if ( 'right' == $sidebar_position ) : ?>
				<aside class="col-lg-3">
					<?php generated_dynamic_sidebar(); ?>
				</aside><!-- End aside -->
			<?php endif; ?>
		</div>
	</div><!-- end post -->	
	<div class="bottom-content">
		<?php
			$bottom_content = panagea_get_bottom_content( 'blog' );
			echo balancetags( $bottom_content );
		?>
	</div>
</main>	
<?php 
get_footer();