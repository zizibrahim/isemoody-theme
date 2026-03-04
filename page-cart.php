<?php
/**
 * Template Name: Cart
 * Used when visiting the cart URL so the custom cart layout always shows (breadcrumb, CART title, single card, ORDER SUMMARY, You may also like).
 *
 * @package IseMoody
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main">
	<?php
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		echo do_shortcode( '[woocommerce_cart]' );
	} else {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	}
	?>
</main>

<?php
get_footer();
