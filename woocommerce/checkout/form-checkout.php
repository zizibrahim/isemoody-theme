<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Output actions before checkout form
ob_start();
do_action('woocommerce_before_checkout_form', $checkout);
$before_form = ob_get_clean();
// Remove standard coupon toggle as we are handling it differently if needed, or keeping it clean
// We'll strip the default toggle to avoid clutter
$before_form = preg_replace('/<div[^>]*class="[^"]*(?:woocommerce-form-coupon-toggle|checkout-coupon-toggle)[^"]*"[^>]*>.*?<\/div>\s*<form[^>]*(?:checkout_coupon|woocommerce-form-coupon)[^>]*>.*?<\/form>/s', '', $before_form);
echo $before_form;

// If checkout registration is disabled and not logged in, the user cannot checkout.
if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
    echo esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('You must be logged in to checkout.', 'woocommerce')));
    return;
}

?>

<div class="modern-payment-header">
    <div class="checkout-breadcrumbs">
		<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'isemoody'); ?></a> &gt; 
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>"><?php esc_html_e('Shop', 'isemoody'); ?></a> &gt; 
        <span><?php esc_html_e('Payment', 'isemoody'); ?></span>
	</div>
    <h1 class="modern-main-title"><?php esc_html_e('Payment', 'isemoody'); ?></h1>
    <p class="modern-subtitle"><?php esc_html_e('Enter your payment details below to complete your purchase.', 'isemoody'); ?></p>
</div>

<form name="checkout" method="post" class="checkout woocommerce-checkout modern-payment-form" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__('Checkout', 'woocommerce'); ?>">

	<div class="modern-payment-grid">
        
        <!-- LEFT COLUMN: Payment Method & Contact -->
		<div class="checkout-left-column">
			<?php if ($checkout->get_checkout_fields()): ?>

				<?php do_action('woocommerce_checkout_before_customer_details'); ?>

				<div id="customer_details">
					<div class="checkout-section-modern checkout-section--contact">
						<h3 class="modern-title"><?php esc_html_e('Contact Information', 'isemoody'); ?></h3>
						<?php do_action('woocommerce_checkout_billing'); ?>
                        <?php do_action('woocommerce_checkout_shipping'); ?>
					</div>
				</div>

				<!-- REAL PAYMENT SECTION -->
                <div class="checkout-section-modern checkout-section--payment">
                    <h3 class="modern-title"><?php esc_html_e('Payment Method', 'isemoody'); ?></h3>
                    <div class="delivery-note-highlight" style="margin-top: -10px; margin-bottom: 20px; font-size: 0.9rem; line-height: 1.6; color: #7a7060; border-left: 2px solid #bfa068; padding-left: 12px;">
                        <p style="font-weight: 600; color: #bfa068; margin: 0 0 6px; letter-spacing: 0.04em;"><?php esc_html_e('Shipping & Duties', 'isemoody'); ?></p>
                        <p style="margin: 0 0 4px;"><?php esc_html_e('We ship free worldwide.', 'isemoody'); ?></p>
                        <p style="margin: 0 0 4px;"><?php esc_html_e('Delivery times are calculated at checkout based on your location.', 'isemoody'); ?></p>
                        <p style="margin: 0;"><?php esc_html_e('Any customs duties or import taxes are the responsibility of the buyer, as these are determined by the destination country.', 'isemoody'); ?></p>
                    </div>
                    
                    <!-- We output the payment gatewavs manually here since we unhooked them -->
                    <div id="payment" class="woocommerce-checkout-payment">
                        <?php if (WC()->cart->needs_payment()): ?>
                            <ul class="wc_payment_methods payment_methods methods">
                                <?php
        if (!empty($available_gateways)) {
            foreach ($available_gateways as $gateway) {
                wc_get_template('checkout/payment-method.php', array('gateway' => $gateway));
            }
        }
        else {
            echo '<li class="woocommerce-notice woocommerce-notice--info woocommerce-info">' . apply_filters('woocommerce_no_available_payment_methods_message', WC()->customer->get_billing_country() ? esc_html__('Sorry, it seems that there are no available payment methods for your state. Please contact us if you require assistance or wish to make alternate arrangements.', 'woocommerce') : esc_html__('Please fill in your details above to see available payment methods.', 'woocommerce')) . '</li>';
        }
?>
                            </ul>
                        <?php
    endif; ?>
                        
                        <div class="form-row place-order">
                            <noscript>
                                <?php
    /* translators: $1 and $2 opening and closing emphasis tags respectively */
    printf(esc_html__('Since your browser does not support JavaScript, or it is disabled, please ensure you click the %1$sUpdate Totals%2$s button before placing your order. You may be charged more than the amount stated above if you fail to do so.', 'woocommerce'), '<em>', '</em>');
?>
                                <br/><button type="submit" class="button alt" name="woocommerce_checkout_update_totals" value="<?php esc_attr_e('Update totals', 'woocommerce'); ?>"><?php esc_html_e('Update totals', 'woocommerce'); ?></button>
                            </noscript>
                        </div>
                    </div>

                    <div class="trust-badge-container">
                         <div class="trust-badge-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            <span><?php esc_html_e('Paiement sécurisé SSL', 'isemoody'); ?></span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="#bfa068" stroke="none" style="margin-left:8px;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Satisfaction Guarantee -->
                <div class="satisfaction-guarantee">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="#bfa068" stroke="none"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    <span><?php esc_html_e('Satisfaction Garantie', 'isemoody'); ?></span>
                </div>
                
                <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="back-to-cart-link">
                    <?php esc_html_e('Return to Cart', 'isemoody'); ?>
                </a>

				<?php do_action('woocommerce_checkout_after_customer_details'); ?>

			<?php
endif; ?>
		</div>

        <!-- RIGHT COLUMN: Order Summary -->
		<div class="checkout-right-column">
			<div class="order-summary-modern">
				<h3 class="modern-title" id="order_review_heading"><?php esc_html_e('Order Summary', 'isemoody'); ?></h3>
				
				<?php do_action('woocommerce_checkout_before_order_review'); ?>

				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php do_action('woocommerce_checkout_order_review'); ?>
				</div>

				<?php do_action('woocommerce_checkout_after_order_review'); ?>

                <!-- Place Order Button moved here to right column often, OR kept in left. 
                     Design spec says "Button: Large CTA button". 
                     Usually standard woo hook puts it in #payment. 
                     We need to ensure the button renders. 
                     Since we manually rendered payment methods above, we need to manually render the button 
                     OR rely on the fact that woocommerce_checkout_payment usually renders it.
                     
                     Wait, `woocommerce_checkout_payment` hook renders the methods AND the button.
                     I unhooked it from order_review (right col) and am NOT calling the hook, but manually printing the methods.
                     I need to manually print the button too if I am manual.
                     
                     See below.
                -->
                <button type="submit" class="button alt" name="woocommerce_checkout_place_order" id="place_order" value="<?php esc_attr_e('Place order', 'woocommerce'); ?>" data-value="<?php esc_attr_e('Place order', 'woocommerce'); ?>">
                    <?php echo esc_html(apply_filters('woocommerce_order_button_text', __('Payer maintenant', 'woocommerce'))); ?> 
                    <!-- We might want to append price via JS or PHP if possible, but total often updates via AJAX. 
                         The design says "Payer maintenant - 149 DH". 
                         We can try to add a span that updates. -->
                    <span class="place-order-total-suffix"></span>
                </button>

                <?php wp_nonce_field('woocommerce-checkout', 'woocommerce-checkout-nonce'); ?>
			</div>
		</div>
	</div>

</form>

<?php do_action('woocommerce_after_checkout_form', $checkout); ?>

