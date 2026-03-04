<?php
/**
 * The template for displaying single product pages.
 *
 * Overrides the default WooCommerce template to match IseMoody wireframe:
 * Big image left, Title/Price/Description right, high-priority 'Lisa Ostukorvi' button.
 *
 * @package IseMoody
 * @see https://github.com/woocommerce/woocommerce/blob/trunk/plugins/woocommerce/templates/single-product.php
 */

defined('ABSPATH') || exit;

get_header();

global $product;
?>

<main class="site-main single-product">

	<div class="container">
		<?php
while (have_posts()) {
	the_post();

	if (!function_exists('wc_get_template_part')) {
		get_template_part('content', 'single');
		continue;
	}
?>

			<?php do_action('woocommerce_before_main_content'); ?>

			<!-- Removed breadcrumb for cleaner layout as per mockup, or can be added back -->

			<div id="product-<?php the_ID(); ?>" <?php wc_product_class('product-layout-new', $product); ?>>
				<div class="product-layout-new__inner">
					
					<!-- LEFT COLUMN: 45% (Gallery) -->
					<div class="product-layout-new__gallery">
						<?php woocommerce_show_product_images(); ?>

						<div class="product-tagline-italic">
							<p><?php esc_html_e('each piece is one of a kind', 'isemoody'); ?></p>
						</div>

						<div class="product-accordion-wrapper">
							<?php woocommerce_output_product_data_tabs(); ?>
						</div>
					</div>

					<!-- RIGHT COLUMN: 55% (Summary) -->
					<div class="product-layout-new__summary product-summary-new">
						<div class="product-title-price-inline">
							<?php woocommerce_template_single_title(); ?>
							
							<div class="product-price-wrapper">
								<?php woocommerce_template_single_price(); ?>
							</div>
						</div>

						<div class="product-short-description-new">
							<?php woocommerce_template_single_excerpt(); ?>
						</div>

						<?php isemoody_display_product_story(); ?>

						<div class="product-atc-box-wrapper">
							<?php
	// Ensure add to cart is wrapped clearly
	woocommerce_template_single_add_to_cart();
?>
						</div>
						
						<ul class="product-trust-bullets">
							<li><span class="bullet-icon">&#10003;</span> <?php esc_html_e('Free delivery worldwide', 'isemoody'); ?></li>
							<li><span class="bullet-icon">&#10003;</span> <?php esc_html_e('Handmade in Morocco', 'isemoody'); ?></li>
							<li><span class="bullet-icon">&#10003;</span> <?php esc_html_e('Limited edition', 'isemoody'); ?></li>
						</ul>

						<?php do_action('isemoody_after_single_product_add_to_cart'); ?>
					</div>
				</div>
			</div>

			<div class="product-related-bottom">
				<?php woocommerce_output_related_products(); ?>
			</div>

			<?php do_action('woocommerce_after_main_content'); ?>
			<?php
}
?>
	</div>
</main>

<?php
get_footer();
