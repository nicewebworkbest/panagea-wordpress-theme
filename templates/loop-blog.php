<?php 
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

$post_id = get_the_ID(); 
?>
<article id="post-<?php echo esc_attr( $post_id ); ?>" <?php post_class( 'blog wow fadeIn' ); ?>>
	<div class="<?php echo has_post_thumbnail() ? 'row' : ''; ?> no-gutters">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="col-lg-7">
			
				<figure>
					<a href="<?php the_permalink(); ?>">
						<?php the_post_thumbnail( 'full' ); ?>
						<div class="preview"><span><?php esc_html_e( 'Read more', 'panagea' ); ?></span></div>
					</a>
				</figure>
			</div>

			<div class="col-lg-5">
		<?php endif; ?>
		
				<div class="post_info">
					<small><?php echo get_the_date(); ?></small>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?> </a></h3>
					<?php the_excerpt(); ?>
					<div class="post-read-more">
						<a href="<?php echo esc_url( apply_filters( 'the_permalink', get_permalink() ) ); ?>">
							<?php esc_html_e( 'Continue Reading', 'panagea' ); ?>
						</a>
					</div>
					<ul>
						<li>
							<div class="thumb"><?php echo panagea_get_avatar( array( 'id' => get_the_author_meta( 'ID' ), 'email' => get_the_author_meta( 'user_email' ) ) ); ?></div> <?php echo get_the_author_meta( 'display_name' ); ?>
						</li>
						<li><i class="icon_comment_alt"></i> <?php echo get_comments_number(); ?></li>
					</ul>
				</div>
		<?php if ( has_post_thumbnail() ) : ?>
			</div>
		<?php endif; ?>
	</div>
</article>