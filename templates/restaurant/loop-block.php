<?php 
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

global $post_id, $before_list_class;

if ( ! empty( panagea_get_opt( 'restaurant_review' ) ) ) {
	$review = get_post_meta( $post_id, '_review', true );
	$review = number_format( round( ( ! empty( $review ) ) ? (float) $review : 0, 1 ), 1 );
}

if ( empty( $before_list_class ) ) {
	$wrap_class = 'col-xl-4 col-lg-6 col-md-6';
} else {
	$wrap_class = $before_list_class;
}

if ( ! empty( get_post_meta( $post_id, '_restaurant_popular', true ) ) ) {
	$wrap_class .= ' popular';
}
if ( ! empty( get_post_meta( $post_id, '_restaurant_featured', true ) ) ) {
	$wrap_class .= ' featured';	
}
?>
<div class="<?php echo esc_attr( $wrap_class ); ?>">
	<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="grid_item">
		<figure>
			<?php if ( ! empty( panagea_get_opt( 'restaurant_review' ) ) ) : ?>
				<div class="score"><strong><?php echo esc_html( $review ); ?></strong></div>
			<?php endif; ?>
			<?php echo get_the_post_thumbnail( $post_id, 'panagea-list-thumb', array( 'class' => 'img-fluid' ) ); ?>
			<div class="info">
				<h3><?php echo esc_html( get_the_title( $post_id ) );?></h3>
			</div>
		</figure>
	</a>
</div><!-- End col-md-6 -->