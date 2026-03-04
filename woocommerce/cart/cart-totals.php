<?php
/**
 * Cart totals – IseMoody order summary sidebar (ORDER SUMMARY, totals, proceed to checkout, coupon, value props).
 *
 * @package IseMoody
 * @see https://github.com/woocommerce/woocommerce/blob/trunk/plugins/woocommerce/templates/cart/cart-totals.php
 */

defined('ABSPATH') || exit;

?>
<div class="cart_totals cart-page__totals cart-page__summary-card cart-page__reveal <?php echo(WC()->customer->has_calculated_shipping()) ? 'calculated_shipping' : ''; ?>">

	<?php do_action('woocommerce_before_cart_totals'); ?>

	<h2 class="cart-page__summary-title"><?php esc_html_e('ORDER SUMMARY', 'isemoody'); ?></h2>

	<table cellspacing="0" class="shop_table shop_table_responsive cart-page__summary-table">

		<tr class="cart-subtotal">
			<th><?php esc_html_e('Subtotal', 'woocommerce'); ?></th>
			<td data-title="<?php esc_attr_e('Subtotal', 'woocommerce'); ?>"><?php wc_cart_totals_subtotal_html(); ?></td>
		</tr>

		<?php foreach (WC()->cart->get_coupons() as $code => $coupon): ?>
			<tr class="cart-discount coupon-<?php echo esc_attr(sanitize_title($code)); ?>">
				<th><?php wc_cart_totals_coupon_label($coupon); ?></th>
				<td data-title="<?php echo esc_attr(wc_cart_totals_coupon_label($coupon, false)); ?>"><?php wc_cart_totals_coupon_html($coupon); ?></td>
			</tr>
		<?php
endforeach; ?>

		<?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()): ?>
			<?php do_action('woocommerce_cart_totals_before_shipping'); ?>
			<?php wc_cart_totals_shipping_html(); ?>
			<?php do_action('woocommerce_cart_totals_after_shipping'); ?>
		<?php
elseif (WC()->cart->needs_shipping() && 'yes' === get_option('woocommerce_enable_shipping_calc')): ?>
			<tr class="shipping">
				<th><?php esc_html_e('Shipping', 'woocommerce'); ?></th>
				<td data-title="<?php esc_attr_e('Shipping', 'woocommerce'); ?>"><?php woocommerce_shipping_calculator(); ?></td>
			</tr>
		<?php
elseif (WC()->cart->needs_shipping()): ?>
			<tr class="shipping">
				<th><?php esc_html_e('Shipping', 'woocommerce'); ?></th>
				<td data-title="<?php esc_attr_e('Shipping', 'woocommerce'); ?>"><?php esc_html_e('Calculated at checkout', 'isemoody'); ?></td>
			</tr>
		<?php
elseif (!WC()->cart->is_empty()): ?>
			<tr class="shipping">
				<th><?php esc_html_e('Shipping', 'woocommerce'); ?></th>
				<td data-title="<?php esc_attr_e('Shipping', 'woocommerce'); ?>"><?php esc_html_e('Calculated at checkout', 'isemoody'); ?></td>
			</tr>
		<?php
endif; ?>

		<?php foreach (WC()->cart->get_fees() as $fee): ?>
			<tr class="fee">
				<th><?php echo esc_html($fee->name); ?></th>
				<td data-title="<?php echo esc_attr($fee->name); ?>"><?php wc_cart_totals_fee_html($fee); ?></td>
			</tr>
		<?php
endforeach; ?>

		<?php
if (wc_tax_enabled() && !WC()->cart->display_prices_including_tax()) {
	$taxable_address = WC()->customer->get_taxable_address();
	$estimated_text = '';
	if (WC()->customer->is_customer_outside_base() && !WC()->customer->has_calculated_shipping()) {
		$estimated_text = sprintf(' <small>' . esc_html__('(estimated for %s)', 'woocommerce') . '</small>', WC()->countries->estimated_for_prefix($taxable_address[0]) . WC()->countries->countries[$taxable_address[0]]);
	}
	if ('itemized' === get_option('woocommerce_tax_total_display')) {
		foreach (WC()->cart->get_tax_totals() as $code => $tax) {
?>
					<tr class="tax-rate tax-rate-<?php echo esc_attr(sanitize_title($code)); ?>">
						<th><?php echo esc_html($tax->label) . $estimated_text; ?></th>
						<td data-title="<?php echo esc_attr($tax->label); ?>"><?php echo wp_kses_post($tax->formatted_amount); ?></td>
					</tr>
					<?php
		}
	}
	else {
?>
				<tr class="tax-total">
					<th><?php echo esc_html(WC()->countries->tax_or_vat()) . $estimated_text; ?></th>
					<td data-title="<?php echo esc_attr(WC()->countries->tax_or_vat()); ?>"><?php wc_cart_totals_taxes_total_html(); ?></td>
				</tr>
				<?php
	}
}
?>

		<?php do_action('woocommerce_cart_totals_before_order_total'); ?>

		<tr class="order-total">
			<th><?php esc_html_e('Total', 'woocommerce'); ?></th>
			<td data-title="<?php esc_attr_e('Total', 'woocommerce'); ?>"><?php wc_cart_totals_order_total_html(); ?></td>
		</tr>

		<?php do_action('woocommerce_cart_totals_after_order_total'); ?>

	</table>

	<div class="wc-proceed-to-checkout">
		<?php do_action('woocommerce_proceed_to_checkout'); ?>
	</div>

	<?php if (wc_coupons_enabled()): ?>
		<div class="cart-page__coupon">
			<label for="coupon_code_sidebar" class="cart-page__coupon-label"><?php esc_html_e('Coupon code', 'isemoody'); ?></label>
			<form action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post" class="cart-page__coupon-form">
				<input type="text" name="coupon_code" class="input-text" id="coupon_code_sidebar" value="" placeholder="<?php esc_attr_e('Enter code', 'isemoody'); ?>" />
				<button type="submit" class="button cart-page__coupon-apply" name="apply_coupon" value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>"><?php esc_html_e('APPLY', 'isemoody'); ?></button>
				<?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
			</form>
		</div>
	<?php
endif; ?>

	<ul class="cart-page__value-props" aria-label="<?php esc_attr_e('Benefits', 'isemoody'); ?>">
		<li class="cart-page__value-prop">
			<span class="cart-page__value-prop-icon" aria-hidden="true"><?php echo isemoody_cart_icon_check(); ?></span>
			<span><?php esc_html_e('Secure payment', 'isemoody'); ?></span>
		</li>
		<li class="cart-page__value-prop">
			<span class="cart-page__value-prop-icon" aria-hidden="true"><?php echo isemoody_cart_icon_delivery(); ?></span>
			<span><?php esc_html_e('Fast delivery', 'isemoody'); ?></span>
		</li>

	</ul>

	<?php do_action('woocommerce_after_cart_totals'); ?>

</div>
