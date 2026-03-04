<?php
/**
 * Product quantity input
 *
 * @package IseMoody
 * @see https://github.com/woocommerce/woocommerce/blob/trunk/plugins/woocommerce/templates/global/quantity-input.php
 */

defined('ABSPATH') || exit;

if ($max_value && $min_value === $max_value) {
?>
	<div class="quantity hidden">
		<input type="hidden" id="<?php echo esc_attr($input_id); ?>" class="qty" name="<?php echo esc_attr($input_name); ?>" value="<?php echo esc_attr($min_value); ?>" />
	</div>
	<?php
}
else {
    /* translators: %s: Custom quantity input. */
    $label = !empty($args['product_name']) ? sprintf(esc_html__('%s quantity', 'woocommerce'), wp_strip_all_tags($args['product_name'])) : esc_html__('Quantity', 'woocommerce');
?>
	<div class="quantity">
		<?php do_action('woocommerce_before_quantity_input_field'); ?>
		<label class="screen-reader-text" for="<?php echo esc_attr($input_id); ?>"><?php echo esc_html($label); ?></label>
		<div class="quantity__wrapper">
			<button type="button" class="quantity__btn quantity__btn--minus" aria-label="<?php esc_attr_e('Decrease quantity', 'isemoody'); ?>">&minus;</button>
			<input
				type="number"
				id="<?php echo esc_attr($input_id); ?>"
				class="<?php echo esc_attr(join(' ', (array)$classes)); ?> qty"
				name="<?php echo esc_attr($input_name); ?>"
				value="<?php echo esc_attr($input_value); ?>"
				aria-label="<?php esc_attr_e('Product quantity', 'woocommerce'); ?>"
				size="4"
				min="<?php echo esc_attr($min_value); ?>"
				max="<?php echo esc_attr(0 < $max_value ? $max_value : ''); ?>"
				<?php if (!$readonly): ?>
					step="<?php echo esc_attr($step); ?>"
					placeholder="<?php echo esc_attr($placeholder); ?>"
					inputmode="<?php echo esc_attr($inputmode); ?>"
					autocomplete="<?php echo esc_attr(isset($autocomplete) ? $autocomplete : 'on'); ?>"
				<?php
    endif; ?>
			/>
			<button type="button" class="quantity__btn quantity__btn--plus" aria-label="<?php esc_attr_e('Increase quantity', 'isemoody'); ?>">&plus;</button>
		</div>
		<?php do_action('woocommerce_after_quantity_input_field'); ?>
	</div>
	<?php
}
