<?php
/**
 * The template for displaying product content within loops.
 *
 * @package IseMoody
 * @see https://github.com/woocommerce/woocommerce/blob/trunk/plugins/woocommerce/templates/content-product.php
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, 'WC_Product' ) || ! $product->is_visible() ) {
	return;
}

$permalink    = $product->get_permalink();
$image        = $product->get_image( 'woocommerce_thumbnail' );
$name         = $product->get_name();
$price        = $product->get_price_html();
$is_out_of_stock = ! $product->is_in_stock();
$out_of_stock_class = $is_out_of_stock ? ' product-card--out-of-stock' : '';
?>
<li <?php wc_product_class( '', $product ); ?>>
	<div class="product-card fabric-texture flip-card split-reveal<?php echo esc_attr( $out_of_stock_class ); ?>">
		<div class="flip-card__inner">
			<div class="flip-card__front">
				<a href="<?php echo esc_url( $permalink ); ?>" class="product-card__image">
					<?php echo $image; ?>
					<?php if ( $is_out_of_stock ) : ?>
						<div class="product-card__out-of-stock" aria-hidden="true">
							<span class="product-card__out-of-stock-label"><?php esc_html_e( 'Out of stock', 'woocommerce' ); ?></span>
							<span class="product-card__out-of-stock-sub"><?php esc_html_e( 'Check back later', 'isemoody' ); ?></span>
						</div>
					<?php endif; ?>
					<span class="product-card__overlay"><?php esc_html_e( 'View', 'isemoody' ); ?></span>
				</a>
			</div>
			<div class="flip-card__back">
				<a href="<?php echo esc_url( $permalink ); ?>" class="product-card__quick-add"><?php esc_html_e( 'Quick View', 'isemoody' ); ?></a>
				<?php woocommerce_template_loop_add_to_cart(); ?>
			</div>
		</div>
		<div class="product-card__content">
			<h3 class="product-card__title">
				<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $name ); ?></a>
			</h3>
			<span class="product-card__price"><?php echo $price; ?></span>
		</div>
	</div>
</li>
