<?php
/**
 * Cart Page – IseMoody layout (breadcrumb, single card with table + order summary, cross-sells).
 *
 * @package IseMoody
 * @see https://github.com/woocommerce/woocommerce/blob/trunk/plugins/woocommerce/templates/cart/cart.php
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_cart');
?>

<div class="cart-page cart-page--premium">
	<div class="cart-page__container">
		<nav class="cart-page__breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'isemoody'); ?>">
			<?php woocommerce_breadcrumb(); ?>
		</nav>

		<header class="cart-page__header cart-page__reveal">
			<h1 class="cart-page__title"><?php esc_html_e('Cart', 'isemoody'); ?></h1>
			<p class="cart-page__subtitle"><?php esc_html_e('Review your items before checkout.', 'isemoody'); ?></p>
		</header>

		<div class="cart-page__notice-wrap woocommerce-notices-wrapper">
			<?php wc_print_notices(); ?>
		</div>

		<div class="cart-page__wrap">
			<div class="cart-page__grid">
				<div class="cart-page__main">
					<form class="woocommerce-cart-form cart-page__form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
						<?php do_action('woocommerce_before_cart_table'); ?>

						<table class="cart-page__table shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
							<thead>
								<tr>
									<th scope="col" class="product-name"><?php esc_html_e('Product', 'woocommerce'); ?></th>
									<th scope="col" class="product-subtotal"><?php esc_html_e('Total', 'woocommerce'); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php do_action('woocommerce_before_cart_contents'); ?>

								<?php
$cart_row_index = 0;
foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
	$_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
	$product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
	$product_name = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);

	if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
		$product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
		$thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('large'), $cart_item, $cart_item_key);
		$remove_link = apply_filters(
			'woocommerce_cart_item_remove_link',
			sprintf(
			'<a role="button" href="%s" class="remove cart-page__remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
			esc_url(wc_get_cart_remove_url($cart_item_key)),
			esc_attr(sprintf(__('Remove %s from cart', 'woocommerce'), wp_strip_all_tags($product_name))),
			esc_attr($product_id),
			esc_attr($_product->get_sku())
		),
			$cart_item_key
		);
?>
										<tr class="woocommerce-cart-form__cart-item cart-page__row cart-page__row--reveal <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>" data-index="<?php echo (int)$cart_row_index; ?>">
											<td scope="row" role="rowheader" class="product-name" data-title="<?php esc_attr_e('Product', 'woocommerce'); ?>">
												<div class="cart-page__product-cell">
													<span class="cart-page__product-thumbnail">
														<?php
		if (!$product_permalink) {
			echo $thumbnail;
		}
		else {
			printf('<a href="%s">%s</a>', esc_url($product_permalink), $thumbnail);
		}
?>
													</span>
													<div class="cart-page__product-info">
														<span class="cart-page__product-title">
															<?php
		if (!$product_permalink) {
			echo wp_kses_post($product_name . '&nbsp;');
		}
		else {
			echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $cart_item_key));
		}
?>
														</span>
														<div class="cart-page__product-meta">
															<?php
		// Get product short description
		$short_description = $_product->get_short_description();
		if (!empty($short_description)) {
			printf('<div class="cart-page__product-short-desc">%s</div>', wp_strip_all_tags($short_description));
		}

		do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key);
		echo wc_get_formatted_cart_item_data($cart_item);

		if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
			echo wp_kses_post(apply_filters('woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__('Available on backorder', 'woocommerce') . '</p>', $product_id));
		}
?>
														</div>
														<span class="cart-page__product-remove-link"><?php echo $remove_link; ?></span>
													</div>
												</div>
											</td>
											<td class="product-subtotal" data-title="<?php esc_attr_e('Subtotal', 'woocommerce'); ?>">
												<?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?>
											</td>
										</tr>
										<?php
		$cart_row_index++;
	}
}
?>

								<?php do_action('woocommerce_cart_contents'); ?>

								<tr class="cart-page__update-row" style="display: none;">
									<td colspan="2" class="actions">
										<input type="hidden" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>" />
										<?php do_action('woocommerce_cart_actions'); ?>
										<?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
									</td>
								</tr>

								<?php do_action('woocommerce_after_cart_contents'); ?>
							</tbody>
						</table>
						<?php do_action('woocommerce_after_cart_table'); ?>
					</form>

					<div class="cart-page__main-total">
						<span class="cart-page__main-total-label"><?php esc_html_e('Total', 'woocommerce'); ?>:</span>
						<span class="cart-page__main-total-amount" id="isemoody-cart-main-total"><?php wc_cart_totals_subtotal_html(); ?></span>
					</div>

					<div class="cart-page__actions cart-page__actions--main">
						<a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="button button--outline cart-page__btn-shop"><?php esc_html_e('Continue Shopping', 'isemoody'); ?></a>
						<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="button cart-page__btn-checkout magnetic-btn"><?php esc_html_e('Proceed to Checkout', 'isemoody'); ?></a>
					</div>
				</div>

				<aside class="cart-page__sidebar cart-page__sidebar--sticky">
					<?php do_action('woocommerce_before_cart_collaterals'); ?>
					<?php wc_get_template('cart/cart-totals.php'); ?>
				</aside>
			</div>
		</div>

		<section class="cart-page__cross-sells">
			<h2 class="cart-page__cross-sells-title"><?php esc_html_e('You may also like', 'isemoody'); ?></h2>
			<?php
$cross_sell_ids = array();
foreach (WC()->cart->get_cart() as $cart_item) {
	$product = $cart_item['data'];
	if ($product && is_a($product, 'WC_Product')) {
		$cross_sell_ids = array_merge($cross_sell_ids, (array)$product->get_cross_sell_ids());
	}
}
$cross_sell_ids = array_unique(array_filter($cross_sell_ids));
if (!empty($cross_sell_ids)) {
	woocommerce_cross_sell_display(5, 5);
}
else {
	echo do_shortcode('[products limit="5" columns="5" orderby="date" visibility="visible"]');
}
?>
		</section>

		<div class="cart-page__actions cart-page__actions--bottom">
			<a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="button button--outline cart-page__btn-shop"><?php esc_html_e('Continue Shopping', 'isemoody'); ?></a>
			<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="button cart-page__btn-checkout magnetic-btn"><?php esc_html_e('Proceed to Checkout', 'isemoody'); ?></a>
		</div>
	</div>
</div>

<?php do_action('woocommerce_after_cart'); ?>
