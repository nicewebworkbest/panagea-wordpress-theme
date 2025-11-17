<?php 
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

global $post_id, $before_list_class;

$wishlist = array();
if ( is_user_logged_in() ) {
	$user_id = get_current_user_id();
	$wishlist = get_user_meta( $user_id, 'wishlist', true );
}
if ( ! is_array( $wishlist ) ) {
	$wishlist = array();
}

$price = get_post_meta( $post_id, '_hotel_price', true );
if ( empty( $price ) ) {
	$price = 0;
}
$hotel_type = wp_get_post_terms( $post_id, 'hotel_type' );
$brief = get_post_meta( $post_id, '_hotel_brief', true );
if ( empty( $brief ) ) {
	$brief = apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) );
	$brief = wp_trim_words( $brief, 20, '' );
}
if ( ! empty( panagea_get_opt( 'hotel_review' ) ) ) {
	$review = get_post_meta( $post_id, '_review', true );
	$review = number_format( round( ( ! empty( $review ) ) ? (float) $review : 0, 1 ), 1 );
	$reviews = panagea_get_reviews( $post_id );
	$review_count = count( $reviews );
}

$featured = get_post_meta( $post_id, '_hotel_featured', true );
$hot = get_post_meta( $post_id, '_hotel_hot', true );
$hotel_star = get_post_meta( $post_id, '_hotel_star', true );
$view_count = get_post_meta( $post_id, '_hotel_view_count', true );
if ( empty( $view_count ) ) {
	$view_count = 0;
}

$wishlist_link = panagea_wishlist_page_url();

if ( empty( $before_list_class ) ) {
	$wrap_class = 'box_list';
} else {
	$wrap_class = $before_list_class;
}

if ( ! empty( get_post_meta( $post_id, '_hotel_popular', true ) ) ) {
	$wrap_class .= ' popular';
}
if ( ! empty( get_post_meta( $post_id, '_hotel_featured', true ) ) ) {
	$wrap_class .= ' featured';	
}
?>
<div class="<?php echo esc_attr( $wrap_class ); ?>">
	<div class="row no-gutters">
		<div class="col-lg-5">
			<figure>
				<?php echo ( ! empty( $hotel_type ) ) ? '<small>' . esc_html( $hotel_type[0]->name ) . '</small>' : ''; ?>
				<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
					<?php echo get_the_post_thumbnail( $post_id, 'panagea-list-thumb', array( 'class' => 'img-fluid' ) ); ?>
					<div class="read_more">
						<span><?php esc_html_e( 'Read more', 'panagea' ); ?></span>
					</div>
				</a>
			</figure>
		</div>
		<div class="col-lg-7">
			<div class="wrapper">
				<?php if ( ! empty( panagea_wishlist_page_url() ) ) : ?>
					<a class="wish_bt btn-add-wishlist" href="#" data-label-add="<?php esc_html_e( 'Add to wishlist', 'panagea' ); ?>" data-label-remove="<?php esc_html_e( 'Remove from wishlist', 'panagea' ); ?>" data-post-id="<?php echo esc_attr( $post_id ) ?>"<?php echo ( in_array( panagea_hotel_org_id( $post_id ), $wishlist ) ) ? ' style="display:none;"' : '' ?>></a>
					<a class="wish_bt liked btn-remove-wishlist" href="#" data-label-add="<?php esc_html_e( 'Add to wishlist', 'panagea' ); ?>" data-label-remove="<?php esc_html_e( 'Remove from wishlist', 'panagea' ); ?>" data-post-id="<?php echo esc_attr( $post_id ) ?>"<?php echo ( ! in_array( panagea_hotel_org_id( $post_id ), $wishlist ) ) ? ' style="display:none;"' : '' ?>></a>
				<?php endif; ?>
				<?php if ( ! empty( $hotel_star ) ) : ?>
					<div class="cat_star">
						<?php for ( $index = 1; $index <= $hotel_star; $index++ ) : ?>
							<i class="icon_star"></i>
						<?php endfor; ?>
					</div>
				<?php endif; ?>
				<h3><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) );?></a></h3>
				<p><?php echo wp_kses_post( $brief ); ?></p>
				<span class="price"><?php esc_html_e( 'From', 'panagea' ); ?> <strong><?php echo panagea_price( $price ); ?></strong> <?php esc_html_e( '/per person', 'panagea' ); ?></span>
			</div>
			<ul>
				<li><i class="ti-eye"></i> <?php echo esc_attr( $view_count ); ?> <?php esc_html_e( 'views', 'panagea' ); ?></li>
				<li>
					<?php if ( ! empty( panagea_get_opt( 'hotel_review' ) ) ) : ?>
						<div class="score"><span><?php echo esc_html( panagea_get_review_based_text( $review ) ); ?><em><?php echo esc_html( $review_count ) . ' ' . esc_html__( 'Reviews', 'panagea' ); ?></em></span><strong><?php echo esc_html( $review ); ?></strong></div>
					<?php endif; ?>
				</li>
			</ul>
		</div>
	</div>
</div>