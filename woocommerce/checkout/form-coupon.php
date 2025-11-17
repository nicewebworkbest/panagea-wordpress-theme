<?php
/**
 * Checkout coupon form
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.4.4
 */

defined( 'ABSPATH' ) || exit;

if ( ! wc_coupons_enabled() || ! empty( WC()->cart->applied_coupons ) ) { // @codingStandardsIgnoreLine.
	return;
}

?>
<div class="coupon-form-wrapper">
	<div class="woocommerce-form-coupon-toggle">
		<?php wc_print_notice( apply_filters( 'woocommerce_checkout_coupon_message', __( 'Have a coupon?', 'panagea' ) . ' <a href="#" class="showcoupon">' . __( 'Click here to enter your code', 'panagea' ) . '</a>' ), 'notice' ); ?>
	</div>

	<form class="checkout_coupon woocommerce-form-coupon" method="post" style="display:none">

		<p><?php esc_html_e( 'If you have a coupon code, please apply it below.', 'panagea' ); ?></p>

		<p class="form-row form-row-first">
			<input type="text" name="coupon_code" class="input-text form-control" placeholder="<?php esc_attr_e( 'Coupon code', 'panagea' ); ?>" id="coupon_code" value="" />
		</p>

		<p class="form-row form-row-last">
			<button type="submit" class="btn_1 outline" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'panagea' ); ?>"><?php esc_html_e( 'Apply coupon', 'panagea' ); ?></button>
		</p>

		<div class="clear"></div>
	</form>
</div>
