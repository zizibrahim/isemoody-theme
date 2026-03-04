<?php
/**
 * Empty cart – same structure as cart page (breadcrumb, CART title, card, You may also like, buttons).
 *
 * @package IseMoody
 * @see https://github.com/woocommerce/woocommerce/blob/trunk/plugins/woocommerce/templates/cart/cart-empty.php
 */

defined('ABSPATH') || exit;
?>

<div class="cart-page cart-page--empty cart-page--premium">
	<div class="cart-page__container">
		<nav class="cart-page__breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'isemoody'); ?>">
			<?php woocommerce_breadcrumb(); ?>
		</nav>

		<header class="cart-page__header cart-page__reveal">
			<h1 class="cart-page__title"><?php esc_html_e('Cart', 'isemoody'); ?></h1>
			<p class="cart-page__subtitle"><?php esc_html_e('Review your items before checkout.', 'isemoody'); ?></p>
		</header>

		<div class="cart-page__wrap">
			<div class="cart-page__grid">
				<div class="cart-page__main">
					<div class="cart-page__empty-message cart-page__reveal cart-page__empty-state">
						<span class="cart-page__empty-icon" aria-hidden="true"></span>
						<?php do_action('woocommerce_cart_is_empty'); ?>
						<p class="cart-page__empty-heading"><?php esc_html_e('Your cart is empty', 'isemoody'); ?></p>
						<p class="cart-page__empty-desc"><?php esc_html_e('Add something you love and come back here when you\'re ready.', 'isemoody'); ?></p>
						<div class="cart-page__actions cart-page__actions--empty">
							<a href="<?php echo esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))); ?>" class="button cart-page__btn-shop"><?php esc_html_e('Continue Shopping', 'isemoody'); ?></a>
							<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="button cart-page__btn-checkout"><?php esc_html_e('Proceed to Checkout', 'isemoody'); ?></a>
						</div>
					</div>
				</div>
				<aside class="cart-page__sidebar cart-page__sidebar--sticky">
					<?php do_action('woocommerce_before_cart_collaterals'); ?>
					<?php do_action('woocommerce_before_cart_collaterals'); ?>
				</aside>
			</div>
		</div>

		<section class="cart-page__cross-sells">
			<h2 class="cart-page__cross-sells-title"><?php esc_html_e('You may also like', 'isemoody'); ?></h2>
			<?php echo do_shortcode('[products limit="5" columns="5" orderby="date" visibility="visible"]'); ?>
		</section>

		<div class="cart-page__actions cart-page__actions--bottom">
			<a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="button button--outline cart-page__btn-shop"><?php esc_html_e('Continue Shopping', 'isemoody'); ?></a>
			<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="button cart-page__btn-checkout"><?php esc_html_e('Proceed to Checkout', 'isemoody'); ?></a>
		</div>
	</div>
</div>
