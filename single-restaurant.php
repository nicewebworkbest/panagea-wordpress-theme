<?php
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

get_header();

global $post_id, $review, $reviews, $review_count;

if ( have_posts() ) {
	while ( have_posts() ) : the_post();

		$post_id = get_the_ID();
		
		$is_repeated = get_post_meta( $post_id, '_restaurant_repeated', true );
		$restaurant_start_date = get_post_meta( $post_id, '_restaurant_start_date', true );
		$restaurant_end_date = get_post_meta( $post_id, '_restaurant_end_date', true );
		$restaurant_date = get_post_meta( $post_id, '_restaurant_date', true );
		$restaurant_time = get_post_meta( $post_id, '_restaurant_time', true );
		if ( ! empty( $restaurant_time ) ) {
			$restaurant_time = array_map( 'trim', explode( ',', $restaurant_time ) );
		}
		$restaurant_security_deposit = get_post_meta( $post_id, '_restaurant_security_deposit', true );

		$restaurant_available_days = panagea_get_restaurant_available_days( $post_id );
		$restaurant_prices = panagea_restaurant_get_price_per_day( $post_id );
		$restaurant_prices_html = array();
		foreach ( $restaurant_prices as $key => $value ) {
			$restaurant_prices_html[$key] = panagea_price( $value ) . ' <small>' . esc_html__( 'person', 'panagea' ) . '</small>';
		}

		$person_price = get_post_meta( $post_id, '_restaurant_price', true );
		if ( empty( $person_price ) ) {
			$person_price = 0;
		}

		$phone = get_post_meta( $post_id, '_restaurant_phone', true );
		$address = get_post_meta( $post_id, '_restaurant_address', true );
		$gallery_imgs = get_post_meta( $post_id, '_restaurant_gallery_imgs' );
		$featured_img = get_the_post_thumbnail_url( $post_id, 'panagea-map-thumb' );

		if ( ! empty( panagea_get_opt( 'restaurant_review' ) ) ) {
			$review = get_post_meta( panagea_post_org_id( $post_id ), '_review', true );
			$review = number_format( round( ( ! empty( $review ) ) ? (float) $review : 0, 1 ), 1 );
			$reviews = panagea_get_reviews( $post_id );
			$review_count = count( $reviews );
		}
		
		$is_fixed_sidebar = get_post_meta( $post_id, '_restaurant_fixed_sidebar', true );
		$header_show_title = get_post_meta( $post_id, '_header_show_title', true );
		$restaurant_setting = get_post_meta( $post_id, '_restaurant_booking_type', true );
		$restaurant_setting = empty( $restaurant_setting ) ? 'default' : $restaurant_setting;
		$inquiry_form = get_post_meta( $post_id, '_restaurant_inquiry_form', true );
		$affiliate_desc = get_post_meta( $post_id, '_restaurant_affiliate_desc', true );
		$empty_booking_desc = get_post_meta( $post_id, '_restaurant_empty_booking_desc', true );
		$external_link = get_post_meta( $post_id, '_restaurant_external_link', true );
		$external_link = empty( $external_link ) ? '#' : $external_link;

		$restaurant_pos = get_post_meta( $post_id, '_restaurant_loc', true );
		if ( ! empty( $restaurant_pos ) ) {
			$restaurant_pos = explode( ',', $restaurant_pos );
		}

		$t_types = wp_get_post_terms( $post_id, 'restaurant_type' );
		if ( $t_types && ! is_wp_error( $t_types ) ) {
			$restaurant_type = $t_types[0];
		}

		$restaurant_marker_img_url = panagea_restaurant_map_marker();
		$slider_shortcode = get_post_meta( $post_id, '_slider_shortcode', true );
		$header_img_src = panagea_get_header_image_src( $post_id );
		$map_zoom = 14;

		$view_count = get_post_meta( $post_id, '_restaurant_view_count', true );
		if ( empty( $view_count ) ) {
			$view_count = 0;
		}
		update_post_meta( $post_id, '_restaurant_view_count', $view_count + 1 );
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
			<section class="hero_in restaurants_detail" style="height: <?php echo esc_attr( $header_img_height ); ?>px;">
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
						<?php if ( ! empty( panagea_get_opt( 'restaurant_review' ) ) ) : ?>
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
							<?php if ( ! empty( $restaurant_pos ) ) : ?>
								<hr>
								<h3><?php echo esc_html__( 'Location', 'panagea' ); ?></h3>
								<div id="map" class="map map_single add_bottom_30"></div>
								<!-- End Map -->
							<?php endif; ?>
						</section>
						<!-- /section -->

						<?php if ( ! empty( panagea_get_opt( 'restaurant_review' ) ) ) : ?>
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
								</div>
								<?php if ( ! empty( panagea_get_opt( 'restaurant_review' ) ) ) : ?>
									<div class="score">
										<span><?php echo esc_html( panagea_get_review_based_text( $review ) ); ?><em><?php echo esc_html( $review_count ); ?> <?php echo esc_html__( 'Reviews', 'panagea' ); ?></em></span><strong><?php echo esc_html( $review ); ?></strong>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( 'external' == $restaurant_setting ) : ?>

								<div class="short-description add_bottom_15">
									<?php
									if ( ! empty( $affiliate_desc ) ) {
										echo balancetags( $affiliate_desc );
									}
									?>
								</div>
								<a href="<?php echo esc_url( $external_link ); ?>" class="btn_1 full-width purchase"><?php echo esc_html__( 'Check now', 'panagea' ); ?></a>
							
							<?php elseif ( 'inquiry' == $restaurant_setting ) : ?>
							
								<div class="inquiry-form-wrapper">
									<?php echo do_shortcode( $inquiry_form ); ?>
								</div>
							
							<?php elseif ( 'default' == $restaurant_setting ) : ?>

								<?php if ( panagea_get_woocommerce_cart_url() ) : ?>
									<div class="booking-form-wrapper">
										<form method="get" id="booking-form" action="<?php echo esc_url( panagea_get_woocommerce_cart_url() ); ?>">
											<input type="hidden" name="restaurant_id" value="<?php echo esc_attr( $post_id ); ?>">
											<input type="hidden" name="action" value="panagea_restaurant_check_price">
											<?php wp_nonce_field( 'restaurant_add_cart', 'restaurant_add_cart_wpnonce' ); ?>
											
											<?php 
											$lang_code = panagea_get_lang_code_for_page( panagea_get_opt( 'restaurant_cart_page' ) );
											if ( ! empty( $lang_code ) ) { 
												?>
												<input type="hidden" name="lang" value="<?php echo esc_attr( $lang_code ); ?>">
												<?php 
											} 
											
											if ( empty( $is_repeated ) ) {
												if ( ! empty( $restaurant_date ) ) {
												?>
													<div class="form-group">
														<input class="form-control" type="text" name="date" placeholder="<?php esc_attr_e( 'When..', 'panagea' ); ?>" value="<?php echo esc_attr( date( panagea_get_date_format( 'php' ), panagea_strtotime( $restaurant_date ) ) ); ?>" disabled>
														<i class="icon_calendar"></i>
													</div>
												<?php	
												} else {
													echo esc_html__( 'Please set restaurant date in backend.', 'panagea' );
												}
											} else {
												?>
												<div class="form-group">
													<input class="form-control date" type="text" name="date" placeholder="<?php esc_attr_e( 'When..', 'panagea' ); ?>">
													<i class="icon_calendar"></i>
												</div>
												<?php
												if ( ! empty( $restaurant_time ) && is_array( $restaurant_time ) ) {
												?>
													<div class="form-group clearfix">
														<div class="custom-select-form">
														<select class="wide" name="time">
															<?php foreach ( $restaurant_time as $t ) : ?>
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
												</div>
											</div>
											<div class="restaurant total-price"></div>
											<input type="submit" class="add_top_15 btn_1 full-width purchase book-now-btn" value="<?php echo esc_attr__( 'Add Cart', 'panagea' ); ?>">
											<input type="submit" class="add_top_15 btn_1 full-width purchase check-price-btn" value="<?php echo esc_attr__( 'Check Price', 'panagea' ); ?>">
										</form>
									</div>
								<?php else : ?>
									
									<?php echo wp_kses_post( sprintf( esc_html__( 'Please enable WooCommerce Integration on <a href="%s">Theme Options</a>/Woocommerce Integration', 'panagea' ), esc_url( admin_url( 'admin.php?page=theme_options' ) ) ) ); ?>
								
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

									<a class="btn_1 full-width outline wishlist btn-add-wishlist" href="#" data-label-add="<?php esc_html_e( 'Add to wishlist', 'panagea' ); ?>" data-label-remove="<?php esc_html_e( 'Remove from wishlist', 'panagea' ); ?>" data-post-id="<?php echo esc_attr( $post_id ) ?>"<?php echo ( in_array( panagea_restaurant_org_id( $post_id ), $wishlist ) ) ? ' style="display:none;"' : '' ?>><i class="icon_heart"></i> <?php echo esc_html__( 'Add to wishlist', 'panagea' ) ?></a>
									<a class="btn_1 full-width outline wishlist btn-remove-wishlist" href="#" data-label-add="<?php esc_html_e( 'Add to wishlist', 'panagea' ); ?>" data-label-remove="<?php esc_html_e( 'Remove from wishlist', 'panagea' ); ?>" data-post-id="<?php echo esc_attr( $post_id ) ?>"<?php echo ( ! in_array( panagea_restaurant_org_id( $post_id ), $wishlist ) ) ? ' style="display:none;"' : '' ?>><i class="icon_heart"></i> <?php esc_html_e( 'Remove from wishlist', 'panagea' ); ?></a>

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

							if ( ! empty( $restaurant_security_deposit ) && 'default' == $restaurant_setting ) {
							?>
								<div class="text-center"><small><?php echo esc_html__( 'Deposit amount is ', 'panagea' ) . $restaurant_security_deposit . '%'; ?></small></div>
							<?php	
							}
							?>
						</div>

						<?php if ( is_active_sidebar( 'sidebar-restaurant' ) ) : ?>
							<?php dynamic_sidebar( 'sidebar-restaurant' ); ?>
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
		$restaurant_start_date_milli_sec = 0;
		if ( ! empty( $restaurant_start_date ) ) {
			$restaurant_start_date_milli_sec = strtotime( $restaurant_start_date) * 1000;
		}

		$restaurant_end_date_milli_sec = 9999*365*24*60*60*1000;
		if ( ! empty( $restaurant_end_date ) ) {
			$restaurant_end_date_milli_sec = strtotime( $restaurant_end_date) * 1000;
		}

		$date_format = strtoupper( panagea_get_date_format( 'html' ) );
	?>

	<script type="text/javascript">
		var ajaxurl = '<?php echo esc_js( admin_url( 'admin-ajax.php' ) ) ?>';

		jQuery(document).ready(function(){

			var available_days = <?php echo json_encode( $restaurant_available_days ); ?>;
			var restaurant_prices_html = <?php echo json_encode( $restaurant_prices_html ); ?>;
			var today = new Date();
			var restaurant_start_date = new Date( <?php echo esc_js( $restaurant_start_date_milli_sec ); ?> );
			var restaurant_end_date = new Date( <?php echo esc_js( $restaurant_end_date_milli_sec ); ?> );
			var date_format = "<?php echo esc_js( $date_format ); ?>";
			var available_first_date = restaurant_end_date;
			
			today.setHours(0, 0, 0, 0);
			restaurant_start_date.setHours(0, 0, 0, 0);
			restaurant_end_date.setHours(0, 0, 0, 0);
			
			if ( today > restaurant_start_date ) {
				restaurant_start_date = today;
			}

			for(var i=0;i<7;i++) {
				restaurant_start_date.setDate( restaurant_start_date.getDate() + i );
				if ( jQuery.inArray( restaurant_start_date.getDay(), available_days ) >= 0 ) {
					break;
				}
			}
			

			jQuery('input.date').daterangepicker({
				minDate: restaurant_start_date,
				maxDate: restaurant_end_date,
				singleDatePicker: true,
				autoApply: true,
				linkedCalendars: false,
				showCustomRangeLabel: false,
				locale: {
					format: date_format,
				},
				isInvalidDate: function (date) {
					var day = date.day();

					if ( available_days.length == 0 ) {
						if ( available_first_date >= date && date >= restaurant_start_date) {
							available_first_date = date;
						}
						return false;
					}

					if ( jQuery.inArray( day, available_days ) >= 0 ) {
						if ( available_first_date >= date && date >= restaurant_start_date) {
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
				if ( ! empty( $restaurant_pos ) ) {
					if ( ! empty( panagea_get_opt( 'restaurant_review' ) ) ) {
						$rating_text = panagea_get_review_based_text( $review ) . ' | ' . $review;
					} else {
						$rating_text = '';
					}
				?>
					var lati = <?php echo esc_js( $restaurant_pos[0] ); ?>;
					var long = <?php echo esc_js( $restaurant_pos[1] ); ?>;
					var _center = [lati, long];
					var markersData = {
							'<?php echo esc_js( $post_id ); ?>': [{
									type_point: 					'<?php echo ( isset( $restaurant_type ) ) ? esc_js( $restaurant_type->name ) : ''; ?>',
									name: 							'<?php echo get_the_title(); ?>',
									location_latitude: 				lati, 
									location_longitude: 			long,
									map_image_url: 					'<?php echo ( isset( $featured_img ) ) ? esc_url( $featured_img ) : ''; ?>',
									rate: 							'<?php echo esc_js( $rating_text ); ?>',
									name_point: 					'<?php echo get_the_title(); ?>',
									get_directions_start_address: 	'',
									phone: 							'<?php echo esc_js( $phone ); ?>',
									url_point: 						'',
									marker: 						'<?php echo esc_js( $restaurant_marker_img_url ); ?>'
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
							jQuery('#booking-form input[name="action"]').val('panagea_add_restaurant_to_woo_cart');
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
				jQuery('#booking-form input[name="action"]').val('panagea_restaurant_check_price');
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
				jQuery(this).closest('.box_detail.booking').find('.price-fields span').first().html( restaurant_prices_html[d] );
			});

			jQuery('input.date').trigger('change');
		});
	</script>

<?php
	endwhile;
}

get_footer();