<?php
/**
 * Show messages (theme override: wrap text so icon and message don't overlap).
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $notices ) {
	return;
}

?>

<?php foreach ( $notices as $notice ) : ?>
	<div class="woocommerce-message cart-page__success-msg"<?php echo wc_get_notice_data_attr( $notice ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> role="alert">
		<span class="cart-page__notice-icon" aria-hidden="true">&#10003;</span>
		<span class="cart-page__notice-text"><?php echo wc_kses_notice( $notice['notice'] ); ?></span>
	</div>
<?php endforeach; ?>
