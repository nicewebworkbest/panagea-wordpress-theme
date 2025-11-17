<?php
/* Restaurant List Page Template */
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

get_header();

global $post_list, $paged_post_list, $count, $search, $form_position, $current_view, $s, $order_by, $order, $restaurant_type, $district, $rating_filter, $page, $per_page;

$order_array = array( 'ASC', 'DESC' );
$order_by_array = array(
	''			=> '',
	'price'		=> 'price',
	'rating'	=> 'rating'
);
$order_defaults = array(
	'price'		=> 'ASC',
	'rating'	=> 'DESC'
);

if ( isset( $_REQUEST['view'] ) && ! empty( $_REQUEST['view'] ) ) { 
	$current_view = sanitize_text_field( $_REQUEST['view'] );
} elseif ( ! empty( panagea_get_opt( 'restaurant_list_default_view' ) ) ) { 
	$current_view = panagea_get_opt( 'restaurant_list_default_view' );
} else { 
	$current_view = 'list';
}

if ( isset( $_REQUEST['search'] ) ) {
	if ( $_REQUEST['search'] == 'on' ) {
		$search = true;
	} else {
		$search = false;
	}
} elseif ( ! empty( panagea_get_opt( 'restaurant_search' ) ) ) { 
	$search = true;
}

if ( isset( $_REQUEST['form_position'] ) && ! empty( $_REQUEST['form_position'] ) ) { 
	$form_position = sanitize_text_field( $_REQUEST['form_position'] );
} elseif ( ! empty( panagea_get_opt( 'restaurant_search_form_position' ) ) ) { 
	$form_position = panagea_get_opt( 'restaurant_search_form_position' );
} else { 
	$form_position = 'sidebar';
}

if ( isset( $_REQUEST['show_map_view'] ) ) {
	if ( $_REQUEST['show_map_view'] == 'on' ) { 
		$show_map_view = true;
	} else {
		$show_map_view = false;
	}
} elseif ( ! empty( panagea_get_opt( 'restaurant_map_view' ) ) ) { 
	$show_map_view = true;
}

$s = isset($_REQUEST['s']) ? sanitize_text_field( $_REQUEST['s'] ) : '';
$order_by = ( isset( $_REQUEST['order_by'] ) && array_key_exists( $_REQUEST['order_by'], $order_by_array ) ) ? sanitize_text_field( $_REQUEST['order_by'] ) : '';
$order = ( isset( $_REQUEST['order'] ) && in_array( $_REQUEST['order'], $order_array ) ) ? sanitize_text_field( $_REQUEST['order'] ) : 'ASC';
$restaurant_type = ( isset( $_REQUEST['restaurant_types'] ) ) ? ( is_array( $_REQUEST['restaurant_types'] ) ? $_REQUEST['restaurant_types'] : array( $_REQUEST['restaurant_types'] ) ) : array();
$district = ( isset( $_REQUEST['districts'] ) ) ? ( is_array( $_REQUEST['districts'] ) ? $_REQUEST['districts'] : array( $_REQUEST['districts'] ) ) : array();
$rating_filter = ( isset( $_REQUEST['rating_filter'] ) && is_array( $_REQUEST['rating_filter'] ) ) ? $_REQUEST['rating_filter'] : array();

$search_result = panagea_restaurant_get_search_result( array(
													's'				=> $s,
													'restaurant_type'		=> $restaurant_type,
													'district'		=> $district,
													'rating_filter'	=> $rating_filter,
													'order_by'		=> $order_by_array[$order_by],
													'order'			=> $order
												) );
$post_list = $search_result['ids'];
$count = $search_result['count'];

$page = ( isset( $_REQUEST['page'] ) && ( is_numeric( $_REQUEST['page'] ) ) && ( $_REQUEST['page'] >= 1 ) ) ? sanitize_text_field( $_REQUEST['page'] ) : 1;
$per_page = ( ! empty( panagea_get_opt( 'restaurant_posts' ) ) && is_numeric( panagea_get_opt( 'restaurant_posts' ) ) ) ? panagea_get_opt( 'restaurant_posts' ) : 6;
$paged_post_list = array_slice( $post_list, ( $page - 1 ) * $per_page, $per_page );

$map_zoom = empty( panagea_get_opt( 'restaurant_list_zoom' ) ) ? 14 : panagea_get_opt( 'restaurant_list_zoom' );

$restaurant_marker_img_url = panagea_restaurant_map_marker();
$header_img_src = panagea_get_header_image_src( 'restaurant' );
?>
	<main>
		<?php
		if ( ! empty( $header_img_src ) ) {
			$header_img_height = panagea_get_header_image_height( 'restaurant' );
			$header_content = panagea_get_header_content( 'restaurant' );
			?>
			<section class="hero_in restaurants_detail" style="height: <?php echo esc_attr( $header_img_height ); ?>px;">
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
		?>

		<?php panagea_breadcrumbs(); ?>

		<div class="filters_listing sticky_horizontal">
			<div class="container">
				<ul class="clearfix">
					<li>
						<?php if ( ! empty( panagea_get_opt( 'restaurant_list_filter_nav' ) ) ) : ?>
							<div class="switch-field">
								<input type="radio" id="all" name="listing_filter" value="all" checked data-filter="*" class="selected">
								<label for="all"><?php echo esc_html__( 'All', 'panagea' ); ?></label>
								<input type="radio" id="popular" name="listing_filter" value="popular" data-filter=".popular">
								<label for="popular"><?php echo esc_html__( 'Popular', 'panagea' ); ?></label>
								<input type="radio" id="featured" name="listing_filter" value="featured" data-filter=".featured">
								<label for="featured"><?php echo esc_html__( 'Featured', 'panagea' ); ?></label>
							</div>
						<?php endif; ?>
					</li>
					<li>
						<div class="layout_view">
							<a href="<?php echo esc_url( add_query_arg( array( 'view' => 'grid' ) ) ) ?>" class="<?php echo ( 'grid' == $current_view ) ? 'active' : ''; ?>" title="<?php esc_attr_e( 'Grid View', 'panagea' ) ?>"><i class="icon-th"></i></a>
							<a href="<?php echo esc_url( add_query_arg( array( 'view' => 'list' ) ) ) ?>" class="<?php echo ( 'list' == $current_view ) ? 'active' : ''; ?>" title="<?php esc_attr_e( 'List View', 'panagea' ) ?>"><i class="icon-list"></i></a>
						</div>
					</li>
					<?php if ( ! empty( $show_map_view ) ) : ?>
						<li>
							<a class="btn_map" data-toggle="collapse" href="#collapseMap" aria-expanded="false" aria-controls="collapseMap" data-text-swap="<?php esc_attr_e( 'Hide map', 'panagea' ); ?>" data-text-original="<?php esc_attr_e( 'View on map', 'panagea' ); ?>"><?php esc_html_e( 'View on map', 'panagea' ); ?></a>
						</li>
					<?php endif; ?>
				</ul>
			</div>
			<!-- /container -->
		</div>
		<!-- /filters -->
		
			<div class="collapse" id="collapseMap">
				<div id="map" class="map"></div>
			</div>
			<!-- End Map -->
		

		<div class="container margin_60_35">
			<?php
			if ( ( ! empty( $search ) ) && ( $form_position == 'sidebar' ) ) {
				panagea_get_template( 'restaurant-list-with-sidebar.php', '/templates/restaurant' );
			} else {
				panagea_get_template( 'restaurant-list-with-no-sidebar.php', '/templates/restaurant' );
			}
			?>
		</div>
		<div class="bottom-content">
			<?php
				$bottom_content = panagea_get_bottom_content( 'restaurant' );
				echo balancetags( $bottom_content );
			?>
		</div>
	</main>
	<!--/main-->
	<script type="text/javascript">
		$ = jQuery.noConflict();
		$(document).ready(function(){
			<?php
			if ( ! empty( $post_list ) ) {
				$center = array();
				?>
				var markersData = {
					<?php
					foreach ( $post_list as $post_obj ) {
						$post_id = $post_obj['restaurant_id'];
						$t_types = wp_get_post_terms( $post_id, 'restaurant_type' );
						if ( $t_types && ! is_wp_error( $t_types ) ) {
							$type = $t_types[0];
						}
						$restaurant_pos = get_post_meta( $post_id, '_restaurant_loc', true );
						if ( ! empty( $restaurant_pos ) ) {
							$restaurant_pos = explode( ',', $restaurant_pos );
							$center = $restaurant_pos;
						}
						$featured_img = get_the_post_thumbnail_url( $post_id, 'panagea-map-thumb' );

						if ( ! empty( panagea_get_opt( 'restaurant_review' ) ) ) {
							$review = get_post_meta( panagea_post_org_id( $post_id ), '_review', true );
							$review = number_format( round( ( ! empty( $review ) ) ? (float) $review : 0, 1 ), 1 );
							$rating_text = panagea_get_review_based_text( $review ) . ' | ' . $review;
						} else {
							$rating_text = '';
						}

						$phone = get_post_meta( $post_id, '_restaurant_phone', true );
						if ( ! empty( $restaurant_pos ) ) {
							?>
								'<?php echo esc_js( $post_id ); ?>': [{
										type_point:						'<?php echo ( isset( $type ) ) ? esc_js( $type->name ) : ''; ?>',
										name:							'<?php echo get_the_title( $post_id ); ?>',
										location_latitude:				<?php echo esc_js( $restaurant_pos[0] ); ?>, 
										location_longitude:				<?php echo esc_js( $restaurant_pos[1] ); ?>,
										map_image_url: 					'<?php echo ( isset( $featured_img ) ) ? esc_url( $featured_img ) : ''; ?>',
										rate: 							'<?php echo esc_js( $rating_text ); ?>',
										name_point: 					'<?php echo get_the_title( $post_id ); ?>',
										get_directions_start_address: 	'',
										phone: 							'<?php echo esc_js( $phone ); ?>',
										url_point: 						'<?php echo get_permalink( $post_id ); ?>',
										marker: 						'<?php echo esc_js( $restaurant_marker_img_url ); ?>'
									}],
							
							<?php
						}
					}
					?>
				}

				<?php
				if ( ! empty( $center ) ) {
					?>
					var lati = <?php echo esc_js( $center[0] ); ?>;
					var long = <?php echo esc_js( $center[1] ); ?>;
					var _center = [lati, long];
					renderMap( _center, markersData, <?php echo esc_js( $map_zoom ); ?>, google.maps.MapTypeId.ROADMAP, false );
					<?php
				}
			}
			?>
		});
	</script>
<?php
get_footer();