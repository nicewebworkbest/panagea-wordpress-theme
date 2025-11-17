<?php
/**
 * Order Item Details
 *
 * @see 	https://docs.woocommerce.com/document/template-structure/
 * @author  WooThemes
 * @package WooCommerce/Templates
 * @version 3.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
	return;
}
$product_id = $product->get_id();
$hotel_tour_id = get_post_meta( $product_id, '_panagea_post_id', true );

if ( ! empty( $hotel_tour_id ) ) :
	$total_price = get_post_meta( $product_id, '_panagea_total_price', true );
	$booking_info = get_post_meta( $product_id, '_panagea_booking_info' );
	$total_adults = $booking_info[0]['adults'];
	if ( ! empty( $booking_info[0]['kids'] ) ) {
		$total_kids = $booking_info[0]['kids'];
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

	//$product_permalink = get_permalink( panagea_post_clang_id( $hotel_tour_id ) );
	$is_visible = $product && $product->is_visible();
	$product_permalink = apply_filters( 'woocommerce_order_item_permalink', $is_visible ? $product->get_permalink( $item ) : '', $item, $order );
	$thumbnail = $product->get_image();


	?>
	<tr class="<?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'woocommerce-table__line-item order_item', $item, $order ) ); ?>">
		<td>
			<?php printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), wp_kses_post( $thumbnail ) ); ?>
		</td>
		<td class="woocommerce-table__product-name product-name">
			<?php
				echo apply_filters( 'woocommerce_order_item_name', $product_permalink ? sprintf( '<a href="%s">%s</a>', $product_permalink, $item->get_name() ) : $item->get_name(), $item, $is_visible );
			?>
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
				echo panagea_price( $item->get_subtotal() );
			?>
		</td>

	</tr>

	<?php if ( $show_purchase_note && $purchase_note ) : ?>

	<tr class="woocommerce-table__product-purchase-note product-purchase-note">

		<td colspan="2"><?php echo wpautop( do_shortcode( wp_kses_post( $purchase_note ) ) ); ?></td>

	</tr>

	<?php endif; ?>

<?php endif; ?>