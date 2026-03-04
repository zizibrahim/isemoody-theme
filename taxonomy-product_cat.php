<?php
/**
 * The template for displaying product category archives.
 *
 * @package IseMoody
 */

defined( 'ABSPATH' ) || exit;

get_header();

$term = get_queried_object();
$thumbnail_id = $term && isset( $term->term_id ) ? get_term_meta( $term->term_id, 'thumbnail_id', true ) : 0;
?>

<main class="site-main category-archive">
	<?php if ( $term ) : ?>
		<header class="category-hero" data-parallax-section>
			<?php if ( $thumbnail_id ) : ?>
				<div class="category-hero__bg" data-parallax-bg style="background-image: url('<?php echo esc_url( wp_get_attachment_image_url( $thumbnail_id, 'large' ) ); ?>');"></div>
			<?php endif; ?>
			<div class="category-hero__overlay"></div>
			<div class="category-hero__content container">
				<h1 class="category-hero__title"><?php echo esc_html( $term->name ); ?></h1>
				<?php
				$description = trim( $term->description );
				if ( $description && $description !== $term->name ) :
					?>
					<div class="category-hero__description"><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
				<?php endif; ?>
			</div>
		</header>
	<?php endif; ?>

	<div class="category-products container">
		<nav class="category-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'isemoody' ); ?>">
			<?php woocommerce_breadcrumb(); ?>
		</nav>

		<?php if ( function_exists( 'woocommerce_product_loop' ) ) : ?>
			<?php if ( woocommerce_product_loop() ) : ?>
				<div class="category-products__meta">
					<p class="woocommerce-result-count">
						<?php woocommerce_result_count(); ?>
					</p>
					<?php woocommerce_catalog_ordering(); ?>
				</div>

				<?php woocommerce_product_loop_start(); ?>
				<?php
				while ( have_posts() ) {
					the_post();
					wc_get_template_part( 'content', 'product' );
				}
				?>
				<?php woocommerce_product_loop_end(); ?>

				<?php woocommerce_pagination(); ?>
			<?php else : ?>
				<div class="category-empty">
					<p class="category-empty__title"><?php esc_html_e( 'No products in this collection yet.', 'isemoody' ); ?></p>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="category-empty__btn"><?php esc_html_e( 'Browse all', 'isemoody' ); ?></a>
				</div>
			<?php endif; ?>
		<?php else : ?>
			<div class="category-empty">
				<p class="category-empty__title"><?php esc_html_e( 'WooCommerce is required to display products.', 'isemoody' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
