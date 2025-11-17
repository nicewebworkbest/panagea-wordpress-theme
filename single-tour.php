<?php
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

get_header();

global $post_id, $review, $reviews, $review_count;

if ( have_posts() ) {
	while ( have_posts() ) : the_post();

		$post_id = get_the_ID();
		
		$is_repeated = get_post_meta( $post_id, '_tour_repeated', true );
		$tour_start_date = get_post_meta( $post_id, '_tour_start_date', true );
		$tour_end_date = get_post_meta( $post_id, '_tour_end_date', true );
		$tour_date = get_post_meta( $post_id, '_tour_date', true );
		$tour_time = get_post_meta( $post_id, '_tour_time', true );
		if ( ! empty( $tour_time ) ) {
			$tour_time = array_map( 'trim', explode( ',', $tour_time ) );
		}
		$tour_security_deposit = get_post_meta( $post_id, '_tour_security_deposit', true );

		$tour_available_days = panagea_get_tour_available_days( $post_id );
		$tour_prices = panagea_tour_get_price_per_day( $post_id );
		$tour_prices_html = array();
		foreach ( $tour_prices as $key => $value ) {
			$tour_prices_html[$key] = panagea_price( $value ) . ' <small>' . esc_html__( 'person', 'panagea' ) . '</small>';
		}

		$person_price = get_post_meta( $post_id, '_tour_price', true );
		if ( empty( $person_price ) ) {
			$person_price = 0;
		}

		$charge_child = get_post_meta( $post_id, '_tour_charge_child', true );
		$child_price = get_post_meta( $post_id, '_tour_price_child', true );
		$phone = get_post_meta( $post_id, '_tour_phone', true );
		$address = get_post_meta( $post_id, '_tour_address', true );
		$gallery_imgs = get_post_meta( $post_id, '_tour_gallery_imgs' );
		$featured_img = get_the_post_thumbnail_url( $post_id, 'panagea-map-thumb' );

		if ( ! empty( panagea_get_opt( 'tour_review' ) ) ) {
			$review = get_post_meta( panagea_post_org_id( $post_id ), '_review', true );
			$review = number_format( round( ( ! empty( $review ) ) ? (float) $review : 0, 1 ), 1 );
			$reviews = panagea_get_reviews( $post_id );
			$review_count = count( $reviews );
		}
		
		$is_fixed_sidebar = get_post_meta( $post_id, '_tour_fixed_sidebar', true );
		$header_show_title = get_post_meta( $post_id, '_header_show_title', true );
		$tour_setting = get_post_meta( $post_id, '_tour_booking_type', true );
		$tour_setting = empty( $tour_setting ) ? 'default' : $tour_setting;
		$inquiry_form = get_post_meta( $post_id, '_tour_inquiry_form', true );
		$affiliate_desc = get_post_meta( $post_id, '_tour_affiliate_desc', true );
		$empty_booking_desc = get_post_meta( $post_id, '_tour_empty_booking_desc', true );
		$external_link = get_post_meta( $post_id, '_tour_external_link', true );
		$external_link = empty( $external_link ) ? '#' : $external_link;

		$tour_pos = get_post_meta( $post_id, '_tour_loc', true );
		if ( ! empty( $tour_pos ) ) {
			$tour_pos = explode( ',', $tour_pos );
		}

		$t_types = wp_get_post_terms( $post_id, 'tour_type' );
		if ( $t_types && ! is_wp_error( $t_types ) ) {
			$tour_type = $t_types[0];
		}

		$tour_marker_img_url = panagea_tour_map_marker();
		$slider_shortcode = get_post_meta( $post_id, '_slider_shortcode', true );
		$header_img_src = panagea_get_header_image_src( $post_id );
		$map_zoom = 14;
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
			<section class="hero_in tours_detail" style="height: <?php echo esc_attr( $header_img_height ); ?>px;">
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
	?>
		<?php panagea_breadcrumbs(); ?>
		<div class="bg_color_1">
			<nav class="secondary_nav sticky_horizontal">
				<div class="container">
					<ul class="clearfix">
						<li><a href="#description" class="active"><?php echo esc_html__( 'Description', 'panagea' ); ?></a></li>
						<?php if ( ! empty( panagea_get_opt( 'tour_review' ) ) ) : ?>
							<li><a href="#reviews"><?php echo esc_html__( 'Reviews', 'panagea' ); ?></a></li>
						<?php endif; ?>
						<li><a href="#sidebar"><?php echo esc_html__( 'Booking', 'panagea' ); ?></a></li>
					</ul>
				</div>
			</nav>
			<div class="container margin_60_35">
				<div class="row">
					<div class="col-lg-8">
						<section id="description">
							<?php the_content(); ?>
							<?php if ( ! empty( $tour_pos ) ) : ?>
								<hr>
								<h3><?php echo esc_html__( 'Location', 'panagea' ); ?></h3>
								<div id="map" class="map map_single add_bottom_30"></div>
								<!-- End Map -->
							<?php endif; ?>
						</section>
						<!-- /section -->

						<?php if ( ! empty( panagea_get_opt( 'tour_review' ) ) ) : ?>
							<section id="reviews">
								<?php panagea_get_template( 'review-list.php', '/templates/review/' ); ?>
							</section>
							<!-- /section -->
							<hr>
							<div class="add-review">
								<?php panagea_get_template( 'review-form.php', '/templates/review/' ); ?>
							</div>
						<?php endif; ?>

					</div>
					<!-- /col -->
					
					<aside class="col-lg-4 <?php echo ( ! empty( $is_fixed_sidebar ) ) ? esc_attr( 'sticky_sidebar' ) : ''; ?>" id="sidebar">
						<div class="box_detail booking">
							<div class="price">
								<div class="price-fields">
									<span><?php echo panagea_price( $person_price ); ?> <small><?php echo esc_html__( 'person', 'panagea' ); ?></small></span>
									<?php if ( ! empty( $charge_child ) && ! empty( $child_price ) ) : ?>
										<span class="child-price"><?php echo panagea_price( $child_price ); ?> <small><?php echo esc_html__( 'child', 'panagea' ); ?></small></span>
									<?php endif; ?>
								</div>
								<?php if ( ! empty( panagea_get_opt( 'tour_review' ) ) ) : ?>
									<div class="score">
										<span><?php echo esc_html( panagea_get_review_based_text( $review ) ); ?><em><?php echo esc_html( $review_count ); ?> <?php echo esc_html__( 'Reviews', 'panagea' ); ?></em></span><strong><?php echo esc_html( $review ); ?></strong>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( 'external' == $tour_setting ) : ?>

								<div class="short-description add_bottom_15">
									<?php
									if ( ! empty( $affiliate_desc ) ) {
										echo balancetags( $affiliate_desc );
									}
									?>
								</div>
								<a href="<?php echo esc_url( $external_link ); ?>" class="btn_1 full-width purchase"><?php echo esc_html__( 'Check now', 'panagea' ); ?></a>
							
							<?php elseif ( 'inquiry' == $tour_setting ) : ?>
								
								<div class="inquiry-form-wrapper">
									<?php echo do_shortcode( $inquiry_form ); ?>
								</div>
							
							<?php elseif ( 'default' == $tour_setting ) : ?>

								<?php if ( panagea_get_woocommerce_cart_url() ) : ?>
									<div class="booking-form-wrapper">
										<form method="get" id="booking-form" action="<?php echo esc_url( panagea_get_woocommerce_cart_url() ); ?>">
											<input type="hidden" name="tour_id" value="<?php echo esc_attr( $post_id ); ?>">
											<input type="hidden" name="action" value="panagea_tour_check_price">
											<?php wp_nonce_field( 'tour_add_cart', 'tour_add_cart_wpnonce' ); ?>
											
											<?php 
											$lang_code = panagea_get_lang_code_for_page( panagea_get_opt( 'tour_cart_page' ) );
											if ( ! empty( $lang_code ) ) { 
												?>
												<input type="hidden" name="lang" value="<?php echo esc_attr( $lang_code ); ?>">
												<?php 
											} 
											
											if ( empty( $is_repeated ) ) {
												if ( ! empty( $tour_date ) ) {
												?>
													<div class="form-group">
														<input class="form-control" type="text" name="date" placeholder="<?php esc_attr_e( 'When..', 'panagea' ); ?>" value="<?php echo esc_attr( date( panagea_get_date_format( 'php' ), panagea_strtotime( $tour_date ) ) ); ?>" disabled>
														<i class="icon_calendar disabled"></i>
													</div>
												<?php	
												} else {
													echo esc_html__( 'Please set tour date in backend.', 'panagea' );
												}
											} else {
												?>
												<div class="form-group">
													<input onfocus="blur();" class="form-control date" type="text" name="date" placeholder="<?php esc_attr_e( 'When..', 'panagea' ); ?>">
													<i class="icon_calendar"></i>
												</div>
												<?php
												if ( ! empty( $tour_time ) && is_array( $tour_time ) ) {
												?>
													<div class="form-group clearfix">
														<div class="custom-select-form">
														<select class="wide" name="time">
															<?php foreach ( $tour_time as $t ) : ?>
																<option value="<?php echo esc_attr( $t ); ?>"><?php echo esc_html( $t ); ?></option>
															<?php endforeach; ?>
														</select>
														</div>
													</div>
												<?php
												}
											} ?>
											
											<div class="panel-dropdown">
												<a href="#"><?php echo esc_html__( 'Guests', 'panagea' ); ?> <span class="qtyTotal">1</span></a>
												<div class="panel-dropdown-content right">
													<div class="qtyButtons">
														<label><?php echo esc_html__( 'Adults', 'panagea' ); ?></label>
														<input type="text" name="adults" value="1" class="qtyInput">
													</div>
													<?php if ( ! empty( $charge_child ) ) : ?>
														<div class="qtyButtons">
															<label><?php echo esc_html__( 'Kids', 'panagea' ); ?></label>
															<input type="text" name="kids" value="0" class="qtyInput">
														</div>
													<?php endif; ?>
												</div>
											</div>
											<div class="tour total-price"></div>
											<input type="submit" class="add_top_15 btn_1 full-width purchase book-now-btn" value="<?php echo esc_attr__( 'Add Cart', 'panagea' ); ?>">
											<input type="submit" class="add_top_15 btn_1 full-width purchase check-price-btn" value="<?php echo esc_attr__( 'Check Price', 'panagea' ); ?>">
										</form>
									</div>
								<?php else : ?>
									
									<?php echo wp_kses_post( sprintf( __( 'Please enable WooCommerce Integration on <a href="%s">Theme Options</a>/Woocommerce Integration', 'panagea' ), esc_url( admin_url( 'admin.php?page=theme_options' ) ) ) ); ?>
								
								<?php endif; ?>
							<?php else : ?>

								<div class="short-description add_bottom_15">
									<?php
									if ( ! empty( $empty_booking_desc ) ) {
										echo balancetags( $empty_booking_desc );
									}
									?>
								</div>

							<?php endif; ?>	
							
							<?php
							if ( ! empty( panagea_wishlist_page_url() ) ) :
								if ( is_user_logged_in() ) {
									$user_id = get_current_user_id();
									$wishlist = get_user_meta( $user_id, 'wishlist', true );
									if ( empty( $wishlist ) ) 
										$wishlist = array(); 
									?>

									<a class="btn_1 full-width outline wishlist btn-add-wishlist" href="#" data-label-add="<?php esc_html_e( 'Add to wishlist', 'panagea' ); ?>" data-label-remove="<?php esc_html_e( 'Remove from wishlist', 'panagea' ); ?>" data-post-id="<?php echo esc_attr( $post_id ) ?>"<?php echo ( in_array( panagea_tour_org_id( $post_id ), $wishlist ) ) ? ' style="display:none;"' : '' ?>><i class="icon_heart"></i> <?php echo esc_html__( 'Add to wishlist', 'panagea' ) ?></a>
									<a class="btn_1 full-width outline wishlist btn-remove-wishlist" href="#" data-label-add="<?php esc_html_e( 'Add to wishlist', 'panagea' ); ?>" data-label-remove="<?php esc_html_e( 'Remove from wishlist', 'panagea' ); ?>" data-post-id="<?php echo esc_attr( $post_id ) ?>"<?php echo ( ! in_array( panagea_tour_org_id( $post_id ), $wishlist ) ) ? ' style="display:none;"' : '' ?>><i class="icon_heart"></i> <?php esc_html_e( 'Remove from wishlist', 'panagea' ); ?></a>

								<?php 
								} else { 
								?>

									<div class="add_top_30">
										<div class="text-center"><?php esc_html_e( 'To save your wishlist please login.', 'panagea' ); ?></div>

										<?php if ( empty( panagea_get_opt( 'login_page' ) ) ) { ?>
											<a href="#" class="btn_1 rounded full-width"><?php esc_html_e( 'login', 'panagea' ); ?></a>
										<?php } else { ?>
											<a href="<?php echo esc_url( panagea_get_permalink_clang( panagea_get_opt( 'login_page' ) ) ); ?>" class="btn_1 rounded full-width"><?php esc_html_e( 'login', 'panagea' ); ?></a>
										<?php } ?>
									</div>

								<?php 
								} 
							endif; 

							if ( ! empty( $tour_security_deposit ) && 'default' == $tour_setting ) {
							?>
								<div class="text-center"><small><?php echo esc_html__( 'Deposit amount is ', 'panagea' ) . $tour_security_deposit . '%'; ?></small></div>
							<?php
							}
							?>
						</div>

						<?php if ( is_active_sidebar( 'sidebar-tour' ) ) : ?>
							<?php dynamic_sidebar( 'sidebar-tour' ); ?>
						<?php endif; ?>

					</aside>
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /bg_color_1 -->
		
		<div class="bottom-content">
			<?php
				$bottom_content = panagea_get_bottom_content( $post_id );
				echo balancetags( $bottom_content );
			?>
		</div>
	</main>
	<!--/main-->
	
	<?php
		$tour_start_date_milli_sec = 0;
		if ( ! empty( $tour_start_date ) ) {
			$tour_start_date_milli_sec = strtotime( $tour_start_date) * 1000;
		}

		$tour_end_date_milli_sec = 9999*365*24*60*60*1000;
		if ( ! empty( $tour_end_date ) ) {
			$tour_end_date_milli_sec = strtotime( $tour_end_date) * 1000;
		}

		$date_format = strtoupper( panagea_get_date_format( 'html' ) );
	?>

	<script type="text/javascript">
		//$ = jQuery.noConflict();
		var ajaxurl = '<?php echo esc_js( admin_url( 'admin-ajax.php' ) ) ?>';

		jQuery(document).ready(function(){

			var available_days = <?php echo json_encode( $tour_available_days ); ?>;
			var tour_prices_html = <?php echo json_encode( $tour_prices_html ); ?>;
			var today = new Date();
			var tour_start_date = new Date( <?php echo esc_js( $tour_start_date_milli_sec ); ?> );
			var tour_end_date = new Date( <?php echo esc_js( $tour_end_date_milli_sec ); ?> );
			var date_format = "<?php echo esc_js( $date_format ); ?>";
			var available_first_date = tour_end_date;
			
			today.setHours(0, 0, 0, 0);
			tour_start_date.setHours(0, 0, 0, 0);
			tour_end_date.setHours(0, 0, 0, 0);
			
			if ( today > tour_start_date ) {
				tour_start_date.setTime( today.getTime() );
			}

			var ddd = tour_start_date.getDate();
			var week_day = tour_start_date.getDay();
			for(var i=0;i<7;i++) {
				if ( jQuery.inArray( ( week_day + i ) % 7, available_days ) >= 0 ) {
				tour_start_date.setDate( ddd + i );
					break;
				}
			}
			
			jQuery('input.date').daterangepicker({
				minDate: tour_start_date,
				maxDate: tour_end_date,
				singleDatePicker: true,
				autoApply: true,
				linkedCalendars: false,
				showCustomRangeLabel: false,
				locale: {
					format: date_format,
					/*"customRangeLabel": "Custom",
					"daysOfWeek": [
						"Su",
						"Mo",
						"Tu",
						"We",
						"Th",
						"Fr",
						"Sa"
					],
					"monthNames": [
						"January",
						"February",
						"March",
						"April",
						"May",
						"June",
						"July",
						"August",
						"September",
						"October",
						"November",
						"December"
					],*/
				},
				isInvalidDate: function (date) {
					var day = date.day();

					if ( available_days.length == 0 ) {
						if ( available_first_date >= date && date >= tour_start_date) {
							available_first_date = date;
						}
						return false;
					}

					if ( jQuery.inArray( day, available_days ) >= 0 ) {
						if ( available_first_date >= date && date >= tour_start_date) {
							available_first_date = date;
						}
						return false;
					} else {
						return true;
					}
				},
			}, function(start, end, label) {
				
			});

			<?php
				if ( ! empty( $tour_pos ) ) {
					if ( ! empty( panagea_get_opt( 'tour_review' ) ) ) {
						$rating_text = panagea_get_review_based_text( $review ) . ' | ' . $review;
					} else {
						$rating_text = '';
					}
				?>
					var lati = <?php echo esc_js( $tour_pos[0] ); ?>;
					var long = <?php echo esc_js( $tour_pos[1] ); ?>;
					var _center = [lati, long];
					var markersData = {
							'<?php echo esc_js( $post_id ); ?>': [{
									type_point: 					'<?php echo ( isset( $tour_type ) ) ? esc_js( $tour_type->name ) : ''; ?>',
									name: 							'<?php echo get_the_title(); ?>',
									location_latitude: 				lati, 
									location_longitude: 			long,
									map_image_url: 					'<?php echo ( isset( $featured_img ) ) ? esc_url( $featured_img ) : ''; ?>',
									rate: 							'<?php echo esc_js( $rating_text ); ?>',
									name_point: 					'<?php echo get_the_title(); ?>',
									get_directions_start_address: 	'',
									phone: 							'<?php echo esc_js( $phone ); ?>',
									url_point: 						'',
									marker: 						'<?php echo esc_js( $tour_marker_img_url ); ?>'
								}],
						}
					renderMap( _center, markersData,  <?php echo esc_js( $map_zoom ); ?>, google.maps.MapTypeId.ROADMAP, false );
				<?php
				}
			?>

			jQuery('.book-now-btn').on( 'click', function(e){
				e.preventDefault();

				jQuery('.box_detail.booking').addClass('form-loading');
				jQuery.ajax({
					url: ajaxurl,
					type: "POST",
					data: jQuery('#booking-form').serialize(),
					success: function(response){
						jQuery('.box_detail.booking').removeClass('form-loading');
						if (response.success == 1) {
							document.location.href=jQuery("#booking-form").attr('action');
						} else {
							alert(response.message);
						}
					}
				});
				
			});

			jQuery('.check-price-btn').on( 'click', function(e){
				e.preventDefault();

				jQuery('.box_detail.booking').addClass('form-loading');
				jQuery.ajax({
					url: ajaxurl,
					type: "POST",
					data: jQuery('#booking-form').serialize(),
					success: function(response){
						jQuery('.box_detail.booking').removeClass('form-loading');

						if (response.success == 1) {
							jQuery('#booking-form .check-price-btn').hide();
							jQuery('#booking-form .book-now-btn').show();
							jQuery('#booking-form input[name="action"]').val('panagea_add_tour_to_woo_cart');
							jQuery('.total-price').html(response.message).removeClass('success failed').addClass('success');
						} else {
							jQuery('.total-price').html(response.message).removeClass('success failed').addClass('failed');
						}						
					}
				});
				
			});

			jQuery('#booking-form input').on('change', function(e){
				e.preventDefault();

				jQuery('#booking-form .check-price-btn').show();
				jQuery('#booking-form input[name="action"]').val('panagea_tour_check_price');
				jQuery('#booking-form .book-now-btn').hide();
			});


			jQuery('input.date').on('change', function(e){
				e.preventDefault();

				var day;
				if ( date_format == 'dd/mm/yyyy' ) {
					var day_str = jQuery(this).val().split('/');
					day = new Date( day_str[1]+'/'+day_str[0]+'/'+day_str[2] );
				} else {
					day = new Date( jQuery(this).val() );
				}
				
				var d = day.getDay();
				jQuery(this).closest('.box_detail.booking').find('.price-fields span').first().html( tour_prices_html[d] );
			});

			jQuery('input.date').trigger('change');
		});
	</script>

<?php
	endwhile;
}

get_footer();