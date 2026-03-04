<?php
/**
 * Template Name: Collections
 * The template for displaying all product categories (Collections page).
 *
 * @package IseMoody
 */

defined('ABSPATH') || exit;

get_header();

$product_categories = array();
if (taxonomy_exists('product_cat')) {
	$cats = get_terms(array(
		'taxonomy' => 'product_cat',
		'hide_empty' => false,
		'parent' => 0,
		'orderby' => 'menu_order',
		'order' => 'ASC',
	));
	if (!is_wp_error($cats) && !empty($cats)) {
		$product_categories = $cats;
	}
}
?>


	<header class="collections-hero">
		<div class="collections-hero__content container animate-on-scroll">
			<h1 class="collections-hero__title"><?php esc_html_e('Collections', 'isemoody'); ?></h1>
			<p class="collections-hero__subtitle"><?php esc_html_e('Discover our curated selection of hand-printed, one-of-a-kind pieces.', 'isemoody'); ?></p>
			<div class="collections-hero__line" data-line-reveal></div>
		</div>
	</header>

	<section class="collections-grid-section animate-on-scroll">
		<div class="container">
			<?php if (!empty($product_categories)): ?>
				<div class="collections-grid collections-grid--bento">
					<?php foreach ($product_categories as $index => $category): ?>
						<?php
		$thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
		$link = get_term_link($category);
		$count = $category->count;
		$reveal_class = ($index % 3 === 2) ? 'reveal-rotate' : ($index % 2 === 0 ? 'reveal-left' : 'reveal-right');
?>
						<a href="<?php echo esc_url($link); ?>" class="collection-card split-reveal animate-on-scroll <?php echo esc_attr($reveal_class); ?>">
							<div class="collection-card__image">
								<?php if ($thumbnail_id): ?>
									<?php echo wp_get_attachment_image($thumbnail_id, 'large'); ?>
								<?php
		else: ?>
									<div class="collection-card__placeholder">
										<span class="collection-card__name"><?php echo esc_html($category->name); ?></span>
									</div>
								<?php
		endif; ?>
								<div class="collection-card__overlay"></div>
							</div>
							<div class="collection-card__content">
								<h3 class="collection-card__title"><?php echo esc_html($category->name); ?></h3>
								<span class="collection-card__count">
									<?php
		printf(
			/* translators: %d: number of products */
			_n('%d piece', '%d pieces', $count, 'isemoody'),
			$count
		);
?>
								</span>
								<span class="collection-card__cta"><?php esc_html_e('View collection', 'isemoody'); ?> →</span>
							</div>
						</a>
					<?php
	endforeach; ?>
				</div>
			<?php
else: ?>
				<?php
	$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
	$placeholder_collections = array(
		__('Hand Print Dresses', 'isemoody'),
		__('Unique Pieces', 'isemoody'),
		__('Eco-Friendly', 'isemoody'),
		__('New Arrivals', 'isemoody'),
		__('Summer Collection', 'isemoody'),
		__('Limited Edition', 'isemoody'),
	);
?>
				<div class="collections-grid collections-grid--bento">
					<?php foreach ($placeholder_collections as $index => $name): ?>
						<?php $reveal_class = ($index % 3 === 2) ? 'reveal-rotate' : ($index % 2 === 0 ? 'reveal-left' : 'reveal-right'); ?>
						<a href="<?php echo esc_url($shop_url); ?>" class="collection-card split-reveal animate-on-scroll <?php echo esc_attr($reveal_class); ?>">
							<div class="collection-card__image">
								<div class="collection-card__placeholder">
									<span class="collection-card__name"><?php echo esc_html($name); ?></span>
								</div>
								<div class="collection-card__overlay"></div>
							</div>
							<div class="collection-card__content">
								<h3 class="collection-card__title"><?php echo esc_html($name); ?></h3>
								<span class="collection-card__count"><?php esc_html_e('Explore', 'isemoody'); ?></span>
								<span class="collection-card__cta"><?php esc_html_e('View collection', 'isemoody'); ?> →</span>
							</div>
						</a>
					<?php
	endforeach; ?>
				</div>
				<div class="collections-empty collections-empty--below">
					<p class="collections-empty__text"><?php esc_html_e('Add product categories in WooCommerce to display your collections here.', 'isemoody'); ?></p>
					<a href="<?php echo esc_url($shop_url); ?>" class="collections-empty__btn"><?php esc_html_e('Browse shop', 'isemoody'); ?></a>
				</div>
			<?php
endif; ?>
		</div>
	</section>

<?php
get_footer();
