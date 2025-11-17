<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.8.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); ?>
<div class="box_cart">
	<form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
		<?php do_action( 'woocommerce_before_cart_table' ); ?>

		<table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents table table-striped cart-list" cellspacing="0">
			<thead>
				<tr>
					<th class="product-name"><?php esc_html_e( 'Item', 'panagea' ); ?></th>
					<th class="product-date"><?php esc_html_e( 'Date', 'panagea' ); ?></th>
					<th class="product-person"><?php esc_html_e( 'Persons', 'panagea' ); ?></th>
					<th class="product-other_attr"><?php esc_html_e( 'Other information', 'panagea' ); ?></th>
					<!-- <th class="product-quantity"><?php esc_html_e( 'Quantity', 'panagea' ); ?></th> -->
					<th class="product-tprice"><?php esc_html_e( 'Price', 'panagea' ); ?></th>
					<th class="product-subtotal"><?php esc_html_e( 'Deposit Price', 'panagea' ); ?></th>
					<th class="product-remove"><?php esc_html_e( 'Actions', 'panagea' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php do_action( 'woocommerce_before_cart_contents' ); ?>

				<?php
				foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
					$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
					$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

					$is_custom_product = true;
					$hotel_tour_id = get_post_meta( $product_id, '_panagea_post_id', true );
					if ( empty( $hotel_tour_id ) ) { 
						$is_custom_product = false;
						continue;
					}

					$total_price = get_post_meta( $product_id, '_panagea_total_price', true );
					$booking_info = get_post_meta( $product_id, '_panagea_booking_info' );
					$total_adults = $booking_info[0]['adults'];
					if ( ! empty( $booking_info[0]['kids'] ) ) {
						$total_kids = $booking_info[0]['kids'];
					} else {
						$total_kids = '';
					}

					if ( get_post_type( $hotel_tour_id ) == 'tour' ) { 
						$booking_date = get_post_meta( $product_id, '_panagea_booking_date', true );
						$booking_time = get_post_meta( $product_id, '_panagea_booking_time', true );
					} elseif ( get_post_type( $hotel_tour_id ) == 'restaurant' ) { 
						$booking_date = get_post_meta( $product_id, '_panagea_booking_date', true );
						$booking_time = get_post_meta( $product_id, '_panagea_booking_time', true );
					} elseif ( get_post_type( $hotel_tour_id ) == 'hotel' ) { 
						$booking_date_from = get_post_meta( $product_id, '_panagea_booking_date_from', true );
						$booking_date_to = get_post_meta( $product_id, '_panagea_booking_date_to', true );
						$room_type_id = $booking_info[0]['room_id'];
						$rooms_qty = $booking_info[0]['room_qty'];
					}

					if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
						$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
						//$product_permalink = get_permalink( $hotel_tour_id );
						?>
						<tr class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">

							<td class="" data-title="<?php esc_attr_e( 'Item', 'panagea' ); ?>">
								<div class="thumb_cart">
									<?php
									$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );

									if ( ! $product_permalink ) {
										echo wp_kses_post( $thumbnail );
									} else {
										printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), wp_kses_post( $thumbnail ) );
									}
									?>
								</div>
								<span class="item_cart">
									<?php
									if ( ! $product_permalink ) {
										echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) . '&nbsp;' );
									} else {
										echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) );
									}

									do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );

									// Meta data.
									echo wc_get_formatted_cart_item_data( $cart_item ); // PHPCS: XSS ok.

									// Backorder notification.
									if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
										echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'panagea' ) . '</p>' ) );
									}
									?>
								</span>
							</td>

							<td class="product-date" data-title="<?php esc_attr_e( 'Date', 'panagea' ); ?>">
								<?php
								if ( get_post_type( $hotel_tour_id ) == 'tour' || get_post_type( $hotel_tour_id ) == 'restaurant' ) { 
									echo esc_html( panagea_get_phptime( $booking_date ) );
									echo ' ';
									if ( ! empty( $booking_time ) ) {
										echo esc_html( $booking_time );
									}
								} else if ( get_post_type( $hotel_tour_id ) == 'hotel' ) { 
									echo esc_html( panagea_get_phptime( $booking_date_from ) ) . ' ~ ' . esc_html( panagea_get_phptime( $booking_date_to ) );
								}
								?>
							</td>

							<td class="product-person" data-title="<?php esc_attr_e( 'Persons', 'panagea' ); ?>">
								<?php
								echo __( 'Adults: ', 'panagea' ) . esc_html( $total_adults );
								if ( ! empty( $total_kids ) ) {
									echo '  ' . __( 'Kids: ', 'panagea' ) . esc_html( $total_kids );
								}
								?>
							</td>

							<td class="product-other_attr" data-title="<?php esc_attr_e( 'Other information', 'panagea' ); ?>">
								<?php
								if ( get_post_type( $hotel_tour_id ) == 'hotel' ) {
									echo get_the_title( $room_type_id ) . ' (' . esc_html( $rooms_qty ) . ')';
								} else {
									echo '<span>&nbsp;</span>';
								}
								?>
							</td>

							<td class="product-tprice" data-title="<?php esc_attr_e( 'Price', 'panagea' ); ?>">
								<?php echo panagea_price( $total_price ); ?>
							</td>

							<td class="product-subtotal" data-title="<?php esc_attr_e( 'Deposit Price', 'panagea' ); ?>">
								<?php
									echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
								?>
								<?php
								if ( $_product->is_sold_individually() ) {
									$product_quantity = sprintf( '1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key );
								} else {
									$product_quantity = woocommerce_quantity_input( array(
										'input_name'   => "cart[{$cart_item_key}][qty]",
										'input_value'  => $cart_item['quantity'],
										'max_value'    => $_product->get_max_purchase_quantity(),
										'min_value'    => '0',
										'product_name' => $_product->get_name(),
									), $_product, false );
								}

								echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // PHPCS: XSS ok.
								?>
								
							</td>

							<td class="product-remove" data-title="<?php esc_attr_e( 'Actions', 'panagea' ); ?>">
								<?php
									// @codingStandardsIgnoreLine
									echo apply_filters( 'woocommerce_cart_item_remove_link', sprintf(
										'<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s"><i class="icon-trash"></i></a>',
										esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
										__( 'Remove this item', 'panagea' ),
										esc_attr( $product_id ),
										esc_attr( $_product->get_sku() )
									), $cart_item_key );
								?>
							</td>

						</tr>
						<?php
					}
				}
				?>

				<?php do_action( 'woocommerce_cart_contents' ); ?>

				<?php do_action( 'woocommerce_after_cart_contents' ); ?>
			</tbody>
		</table>

		<div class="cart-options clearfix">
			<div class="float-left">
				<div class="apply-coupon coupon">
					<div class="form-group">
						<input type="text" name="coupon_code" class="input-text form-control" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Coupon code', 'panagea' ); ?>" />
					</div>
					<div class="form-group">
						<button type="submit" class="btn_1 outline" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'panagea' ); ?>"><?php esc_attr_e( 'Apply coupon', 'panagea' ); ?></button>
						<?php do_action( 'woocommerce_cart_coupon' ); ?>
					</div>
				</div>
			</div>
			<div class="float-right fix_mobile">
				<!-- <button type="submit" class="btn_1 outline" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'panagea' ); ?>"><?php esc_html_e( 'Update cart', 'panagea' ); ?></button> -->
			</div>
			<?php do_action( 'woocommerce_cart_actions' ); ?>

			<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
		</div>
		<!-- /cart-options -->

		<?php do_action( 'woocommerce_after_cart_table' ); ?>
	</form>
</div>
<div class="cart-collaterals">
	<?php
		/**
		 * Cart collaterals hook.
		 *
		 * @hooked woocommerce_cross_sell_display
		 * @hooked woocommerce_cart_totals - 10
		 */
		do_action( 'woocommerce_cart_collaterals' );
	?>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
