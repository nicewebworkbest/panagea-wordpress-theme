<?php
/* Restaurant List with No Sidebar Page Template */
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

global $post_list, $paged_post_list, $count, $search, $form_position, $current_view, $s, $order_by, $order, $restaurant_type, $district, $rating_filter, $page, $per_page, $post_id, $before_list_class;

$all_restaurant_types = get_terms( 'restaurant_type', array( 'hide_empty' => 0 ) );
$all_districts = get_terms( 'district', array( 'hide_empty' => 0 ) );

if ( ( ! empty( $search ) ) && ( $form_position == 'top' ) ) : ?>
	<div class="col-lg-12">
		<form role="search" method="get" id="search-restaurant-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" >
			<input type="hidden" name="post_type" value="restaurant">
			<div class="row no-gutters custom-search-input-2 inner">
				<div class="col-lg-4">
					<div class="form-group">
						<input name="s" class="form-control" type="text" placeholder="<?php esc_attr_e( 'What are you looking for...', 'panagea' ); ?>" value="<?php echo esc_attr( $s ); ?>">
						<i class="icon_search"></i>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="form-group">
						<?php if ( ! empty( $all_districts ) ) : ?>
							<select class="wide" name="districts[]">
								<option value="" selected><?php esc_html_e( 'All Districts', 'panagea' ); ?></option>
								<?php
								foreach ( $all_districts as $each_district ) {
									$term_id = $each_district->term_id;
									$selected = in_array( $term_id, $district ) ? 'selected' : '';
									?>
									<option value="<?php echo esc_attr( $term_id ); ?>" <?php echo esc_attr( $selected ); ?>><?php echo esc_html( $each_district->name ); ?></option>
									<?php 
								} 
								?>
							</select>
						<?php endif; ?>
					</div>
				</div>
				<div class="col-lg-3">
					<?php if ( ! empty( $all_restaurant_types ) ) : ?>
						<select class="wide" name="restaurant_types[]">
							<option value="" selected><?php esc_html_e( 'All Categories', 'panagea' ); ?></option>
							<?php
							foreach ( $all_restaurant_types as $each_restaurant_type ) {
								$term_id = $each_restaurant_type->term_id;
								$selected = in_array( $term_id, $restaurant_type ) ? 'selected' : '';
								?>
								<option value="<?php echo esc_attr( $term_id ); ?>" <?php echo esc_attr( $selected ); ?>><?php echo esc_html( $each_restaurant_type->name ); ?></option>
								<?php 
							} 
							?>
						</select>
					<?php endif; ?>
				</div>
				<div class="col-lg-2">
					<input type="submit" class="btn_search" value="<?php esc_attr_e( 'Search', 'panagea' ); ?>">
				</div>
			</div>
			<!-- /row -->
		</form>
	</div>
	<!-- /custom-search-input-2 -->
<?php endif; ?>

<div class="list-wrapper">
	<?php
	$wrapper_class = '';
	$sub_wrapper_class = '';

	if ( empty( $post_list ) ) {
		?>
		<h5 class="empty-list"><?php esc_html_e( 'No available restaurants', 'panagea' ); ?></h5>
		<?php
	} else {
		if ( $current_view == 'grid' ) {
			$before_list_class = 'col-xl-4 col-lg-6 col-md-6';
			$sub_wrapper_class = 'row';
		} else {
			$before_list_class = 'box_list';
		}
		
		if ( ! empty( panagea_get_opt( 'restaurant_list_filter_nav' ) ) ) {
			$before_list_class .= ' isotope-item';
			$wrapper_class = ' isotope-wrapper';
		} else {
			if ( $current_view == 'grid' ) {
				$wrapper_class = ' wrapper-grid';
			}
		}

		?>

		<div class="<?php echo esc_attr( $wrapper_class ); ?>">
			<div class="<?php echo esc_attr( $sub_wrapper_class ); ?>">
				<?php
					foreach ( $paged_post_list as $post_obj ) {
						$post_id = $post_obj['restaurant_id'];
						panagea_get_template( 'loop-' . $current_view . '.php', '/templates/restaurant/');
					}
				?>
			</div>
		</div>
		<!-- /row/isotope -->
						
		<?php
		if ( ! empty( panagea_get_opt( 'ajax_pagination' ) ) ) { 
			if ( $count > $per_page * $page ) { 
			?>
				<p class="text-center"><a href="<?php echo esc_url( add_query_arg( array( 'page' => ( $page + 1 ) ) ) ); ?>" class="btn_1 rounded add_top_30 btn-load-more" data-view="<?php echo esc_attr( $current_view ); ?>" data-search-params="<?php echo esc_attr( http_build_query( $_GET, '', '&amp;' ) ) ?>"><?php esc_html_e( 'Load more', 'panagea' ); ?></a></p>
			<?php 
			}
		} else {
			unset( $_GET['page'] );

			$pagenum_link = strtok( filter_input( INPUT_SERVER, 'REQUEST_URI' ), '?' ) . '%_%';
			$total = ceil( $count / $per_page );
			$args = array(
				'base'		=> $pagenum_link,
				'total'		=> $total,
				'format'	=> '?page=%#%',
				'current'	=> $page,
				'show_all'	=> false,
				'prev_next'	=> true,
				'prev_text'	=> esc_html__( 'Previous', 'panagea' ),
				'next_text'	=> esc_html__( 'Next', 'panagea' ),
				'end_size'	=> 1,
				'mid_size'	=> 2,
				'type'		=> 'list',
				'add_args'	=> $_GET,
			);

			echo paginate_links( $args );
		}
	}
	?>
</div>
<!-- /col -->