<?php
/**
 * Template part for displaying page content (used for Cart, Checkout, and other pages).
 * Uses the_content() so shortcodes like [woocommerce_cart] are rendered.
 *
 * @package IseMoody
 */

if (!defined('ABSPATH')) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php if (!is_cart() && !is_checkout()): ?>
		<header class="entry-header">
			<?php the_title('<h1 class="entry-title">', '</h1>'); ?>
		</header>
	<?php
endif; ?>
	<div class="entry-content">
		<?php the_content(); ?>
	</div>
</article>
