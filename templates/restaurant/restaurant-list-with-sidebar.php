<?php
/* Restaurant List with Sidebar Page Template */
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

global $post_list, $paged_post_list, $count, $search, $form_position, $current_view, $s, $order_by, $order, $restaurant_type, $district, $rating_filter, $page, $per_page, $post_id, $before_list_class;

if ( isset( $_REQUEST['show_advanced_search_form'] ) ) {
	if ( $_REQUEST['show_advanced_search_form'] == 'on' ) { 
		$show_advanced_search_form = true;
	} else {
		$show_advanced_search_form = false;
	}
} elseif ( ! empty( panagea_get_opt( 'restaurant_show_advanced_search_form' ) ) ) { 
	$show_advanced_search_form = true;
}

if ( isset( $_REQUEST['show_restaurant_type_filter'] ) ) {
	if ( $_REQUEST['show_restaurant_type_filter'] == 'on' ) { 
		$show_restaurant_type_filter = true;
	} else {
		$show_restaurant_type_filter = false;
	}
} elseif ( ! empty( panagea_get_opt( 'restaurant_show_restaurant_type_filter' ) ) ) { 
	$show_restaurant_type_filter = true;
}

if ( isset( $_REQUEST['show_district_filter'] ) ) {
	if ( $_REQUEST['show_district_filter'] == 'on' ) { 
		$show_district_filter = true;
	} else {
		$show_district_filter = false;
	}
} elseif ( ! empty( panagea_get_opt( 'restaurant_show_district_filter' ) ) ) { 
	$show_district_filter = true;
}

if ( isset( $_REQUEST['show_rating_filter'] ) ) {
	if ( $_REQUEST['show_rating_filter'] == 'on' ) { 
		$show_rating_filter = true;
	} else {
		$show_rating_filter = false;
	}
} elseif ( ! empty( panagea_get_opt( 'restaurant_show_rating_filter' ) ) ) { 
	$show_rating_filter = true;
}

$all_restaurant_types = get_terms( 'restaurant_type', array( 'hide_empty' => 0 ) );
$all_districts = get_terms( 'district', array( 'hide_empty' => 0 ) );

?>
	<div class="row">
		<aside class="col-lg-3 <?php echo ( ! empty( panagea_get_opt( 'restaurant_sticky_search_sidebar' ) ) ) ? esc_attr( 'sticky_sidebar' ) : ''; ?>">
			
			<?php if ( ! empty( $show_advanced_search_form ) ) : ?>
				<div class="custom-search-input-2 inner-2">
					<form role="search" method="get" id="search-restaurant-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" >
						<input type="hidden" name="post_type" value="restaurant">
						<div class="form-group">
							<input name="s" class="form-control" type="text" placeholder="<?php esc_attr_e( 'Terms...', 'panagea' ); ?>" value="<?php echo esc_attr( $s ); ?>">
							<i class="icon_search"></i>
						</div>

						<?php if ( empty( $show_district_filter ) ) : ?>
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
						<?php endif; ?>

						<?php if ( empty( $show_restaurant_type_filter ) && ( ! empty( $all_restaurant_types ) ) ) : ?>
							<div class="form-group">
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
							</div>
						<?php endif; ?>

						<input type="submit" class="btn_search" value="<?php esc_attr_e( 'Search', 'panagea' ); ?>">
					</form>
				</div>
				<!-- /custom-search-input-2 -->
			<?php endif; ?>

			<?php if ( ( ! empty( $show_rating_filter ) ) || ( ! empty( $show_restaurant_type_filter ) ) || ( ! empty( $show_district_filter ) ) ) : ?>
				<div id="filters_col">
					<a data-toggle="collapse" href="#collapseFilters" aria-expanded="false" aria-controls="collapseFilters" id="filters_col_bt">Filters </a>
					<div class="collapse show" id="collapseFilters">
						
						<?php if ( ! empty( $show_restaurant_type_filter ) ) : ?>							
							<?php
								$restaurant_show_restaurant_type_count = panagea_get_opt( 'restaurant_show_restaurant_type_count' );
								if ( ! empty( $restaurant_show_restaurant_type_count ) ) {
									$counts_by_restaurant_type = panagea_restaurant_get_search_result_count( array( 
																										'by'			=> 'restaurant_type',
																										's'				=> $s,
																										'district'		=> $district,
																										'rating_filter'	=> $rating_filter,
																									) );
								}
								$restaurant_type_filter_checkbox = panagea_get_opt( 'restaurant_type_filter_checkbox' );
							?>
							<div class="list-filter filter_type" data-base-url="<?php echo esc_url( remove_query_arg( array( 'restaurant_types', 'page' ) ) ); ?>" data-arg="restaurant_types">
								<h6><?php esc_html_e( 'Restaurant Type', 'panagea' ); ?></h6>
								<ul>
									<li>
										<?php if ( ! empty( $restaurant_type_filter_checkbox ) && $restaurant_type_filter_checkbox == 'onoff' ) : ?>
											<label>
												<?php esc_html_e( 'All', 'panagea' ); ?> 
												<?php if ( ! empty( $restaurant_show_restaurant_type_count ) ) : ?>
													<small>(<?php echo ( ! empty( $counts_by_restaurant_type ) ) ? esc_html( array_sum( $counts_by_restaurant_type ) ) : 0; ?>)</small>
												<?php endif; ?>
											</label>
											<input type="checkbox" class="js-switch" name="restaurant_types[]" value="" <?php echo ( empty( $restaurant_type ) ) ? 'checked' : ''; ?> >
										<?php else: ?>
											<label>
												<input type="checkbox" class="icheck" name="restaurant_types[]" value="" <?php echo ( empty( $restaurant_type ) ) ? 'checked' : ''; ?> >
												<?php esc_html_e( 'All', 'panagea' ); ?> 
												<?php if ( ! empty( $restaurant_show_restaurant_type_count ) ) : ?>
													<small>(<?php echo ( ! empty( $counts_by_restaurant_type ) ) ? esc_html( array_sum( $counts_by_restaurant_type ) ) : 0; ?>)</small>
												<?php endif; ?>
											</label>
										<?php endif; ?>
									</li>
									<?php
									foreach ( $all_restaurant_types as $each_restaurant_type ) {
										$term_id = $each_restaurant_type->term_id;
										$checked = in_array( $term_id, $restaurant_type ) ? 'checked' : '';
										?>
										<li>
											<?php if ( ! empty( $restaurant_type_filter_checkbox ) && $restaurant_type_filter_checkbox == 'onoff' ) : ?>
												<label>
													<?php echo esc_html( $each_restaurant_type->name ); ?> 
													<?php if ( ! empty( $restaurant_show_restaurant_type_count ) ) : ?>
														<small>(<?php echo ( empty( $counts_by_restaurant_type[$term_id] ) ) ? 0 : esc_html( $counts_by_restaurant_type[$term_id] ); ?>)</small>
													<?php endif; ?>
												</label>
												<input type="checkbox" class="js-switch" name="restaurant_types[]" value="<?php echo esc_attr( $term_id ); ?>" <?php echo esc_attr( $checked ); ?>>
											<?php else: ?>
												<label>
													<input type="checkbox" class="icheck" name="restaurant_types[]" value="<?php echo esc_attr( $term_id ); ?>" <?php echo esc_attr( $checked ); ?>><?php echo esc_html( $each_restaurant_type->name ); ?> 
													<?php if ( ! empty( $restaurant_show_restaurant_type_count ) ) : ?>
														<small>(<?php echo ( empty( $counts_by_restaurant_type[$term_id] ) ) ? 0 : esc_html( $counts_by_restaurant_type[$term_id] ); ?>)</small>
													<?php endif; ?>
												</label>
											<?php endif; ?>
										</li>
										<?php 
									} 
									?>
								</ul>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $show_district_filter ) ) : ?>
							<?php
								$restaurant_show_district_count = panagea_get_opt( 'restaurant_show_district_count' );
								if ( ! empty( $restaurant_show_district_count ) ) {
									$counts_by_district = panagea_restaurant_get_search_result_count( array( 
																										'by'			=> 'district',
																										's'				=> $s,
																										'restaurant_type'		=> $restaurant_type,
																										'rating_filter'	=> $rating_filter,
																									) );
								}
								$restaurant_district_filter_checkbox = panagea_get_opt( 'restaurant_district_filter_checkbox' );
							?>

							<div class="list-filter filter_type" data-base-url="<?php echo esc_url( remove_query_arg( array( 'districts', 'page' ) ) ); ?>" data-arg="districts">
								<h6><?php esc_html_e( 'District', 'panagea' ); ?></h6>
								<ul>
									<li>
										<?php if ( ! empty( $restaurant_district_filter_checkbox ) && $restaurant_district_filter_checkbox == 'onoff' ) : ?>
											<label>
												<?php esc_html_e( 'All', 'panagea' ); ?> 
												<?php if ( ! empty( $restaurant_show_district_count ) ) : ?>
													<small>(<?php echo ( ! empty( $counts_by_district ) ) ? esc_html( array_sum( $counts_by_district ) ) : 0; ?>)</small>
												<?php endif; ?>
											</label>
											<input type="checkbox" class="js-switch" name="districts[]" value="" <?php echo ( empty( $district ) ) ? 'checked' : ''; ?> >
										<?php else: ?>
											<label>
												<input type="checkbox" class="icheck" name="districts[]" value="" <?php echo ( empty( $district ) ) ? 'checked' : ''; ?> ><?php esc_html_e( 'All', 'panagea' ); ?> 
												<?php if ( ! empty( $restaurant_show_district_count ) ) : ?>
													<small>(<?php echo ( ! empty( $counts_by_district ) ) ? esc_html( array_sum( $counts_by_district ) ) : 0; ?>)</small>
												<?php endif; ?>
											</label>
										<?php endif; ?>
									</li>
									<?php
									foreach ( $all_districts as $each_district ) {
										$term_id = $each_district->term_id;
										$checked = in_array( $term_id, $district ) ? 'checked' : '';
										?>
										<li>
											<?php if ( ! empty( $restaurant_district_filter_checkbox ) && $restaurant_district_filter_checkbox == 'onoff' ) : ?>
												<label>
													<?php echo esc_html( $each_district->name ); ?> 
													<?php if ( ! empty( $restaurant_show_district_count ) ) : ?>
														<small>(<?php echo ( empty( $counts_by_district[$term_id] ) ) ? 0 : esc_html( $counts_by_district[$term_id] ); ?>)</small>
													<?php endif; ?>
													</label>
												<input type="checkbox" class="js-switch" name="districts[]" value="<?php echo esc_attr( $term_id ); ?>" <?php echo esc_attr( $checked ); ?> >
											<?php else: ?>
												<label>
													<input type="checkbox" class="icheck" name="districts[]" value="<?php echo esc_attr( $term_id ); ?>" <?php echo esc_attr( $checked ); ?> ><?php echo esc_html( $each_district->name ); ?> 
													<?php if ( ! empty( $restaurant_show_district_count ) ) : ?>
														<small>(<?php echo ( empty( $counts_by_district[$term_id] ) ) ? 0 : esc_html( $counts_by_district[$term_id] ); ?>)</small>
													<?php endif; ?>
												</label>
											<?php endif; ?>
										</li>
										<?php 
									} 
									?>
								</ul>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $show_rating_filter ) ) : ?>
							<?php
								$restaurant_show_rating_count = panagea_get_opt( 'restaurant_show_rating_count' );
								if ( ! empty( $restaurant_show_rating_count ) ) {
									$counts_by_rating = panagea_restaurant_get_search_result_count( array( 
																									'by'			=> 'rating_filter',
																									's'				=> $s,
																									'restaurant_type'		=> $restaurant_type,
																									'district'		=> $district,
																								) );
								}
								$restaurant_rating_filter_checkbox = panagea_get_opt( 'restaurant_rating_filter_checkbox' );
							?>

							<div class="list-filter filter_type" data-base-url="<?php echo esc_url( remove_query_arg( array( 'rating_filter', 'page' ) ) ); ?>" data-arg="rating_filter">
								<h6><?php esc_html_e( 'Rating', 'panagea' ); ?></h6>
								<ul>
									<li>
										<?php if ( ! empty( $restaurant_rating_filter_checkbox ) && $restaurant_rating_filter_checkbox == 'onoff' ) : ?>
											<label>
												<?php esc_html_e( 'All', 'panagea' ); ?> 
												<?php if ( ! empty( $restaurant_show_rating_count ) ) : ?>
													<small>(<?php echo ( ! empty( $counts_by_rating ) ) ? esc_html( array_sum( $counts_by_rating ) ) : 0; ?>)</small>
												<?php endif; ?>
											</label>
											<input type="checkbox" class="js-switch" name="rating_filter[]" value="" <?php echo ( empty( $rating_filter ) ) ? 'checked' : ''; ?> >
										<?php else: ?>
											<label>
												<input type="checkbox" class="icheck" name="rating_filter[]" value="" <?php echo ( empty( $rating_filter ) ) ? 'checked' : ''; ?> >
												<?php esc_html_e( 'All', 'panagea' ); ?> 
												<?php if ( ! empty( $restaurant_show_rating_count ) ) : ?>
													<small>(<?php echo ( ! empty( $counts_by_rating ) ) ? esc_html( array_sum( $counts_by_rating ) ) : 0; ?>)</small>
												<?php endif; ?>
											</label>
										<?php endif; ?>
									</li>
									
									<?php for ( $index = 10; $index >= 0; $index-- ) : 
										$checked = in_array( $index, $rating_filter ) ? 'checked' : '';
										?>
										<li>
											<?php if ( ! empty( $restaurant_rating_filter_checkbox ) && $restaurant_rating_filter_checkbox == 'onoff' ) : ?>
												<label>
													<?php echo panagea_get_review_based_text( $index ) . ' ' . $index . '+'; ?> 
													<?php if ( ! empty( $restaurant_show_rating_count ) ) : ?>
														<small>(<?php echo ( empty( $counts_by_rating[$index] ) ) ? 0 : esc_html( $counts_by_rating[$index] ); ?>)</small>
													<?php endif; ?>
												</label>
												<input type="checkbox" class="js-switch" name="rating_filter[]" value="<?php echo esc_attr( $index ); ?>" <?php echo esc_attr( $checked ); ?>>
											<?php else: ?>
											<label>
												<input type="checkbox" class="icheck" name="rating_filter[]" value="<?php echo esc_attr( $index ); ?>" <?php echo esc_attr( $checked ); ?>>
												<?php echo panagea_get_review_based_text( $index ) . ' ' . $index . '+'; ?> 
												<?php if ( ! empty( $restaurant_show_rating_count ) ) : ?>
													<small>(<?php echo ( empty( $counts_by_rating[$index] ) ) ? 0 : esc_html( $counts_by_rating[$index] ); ?>)</small>
												<?php endif; ?>
											</label>
											<?php endif; ?>
										</li>
									<?php endfor; ?>									
								</ul>
							</div>
						<?php endif; ?>
					</div>
					<!--/collapse -->
				</div>
				<!--/filters col-->
			<?php endif; ?>
		</aside>
		<!-- /aside -->

		<div class="col-lg-9 list-wrapper">
			<?php
			$wrapper_class = '';
			$sub_wrapper_class = '';
		
			if ( empty( $post_list ) ) {
				?>
				<h5 class="empty-list"><?php esc_html_e( 'No available restaurants', 'panagea' ); ?></h5>
				<?php
			} else {
				if ( $current_view == 'grid' ) {
					$before_list_class = 'col-lg-6 col-md-6';
					$sub_wrapper_class = 'row';
				} else {
					$before_list_class = 'box_list';
				}
				
				if ( ! empty( panagea_get_opt( 'restaurant_list_filter_nav' ) ) ) {
					$before_list_class .= ' isotope-item';
					$wrapper_class = ' isotope-wrapper';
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
	</div>