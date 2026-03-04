<?php

defined('ABSPATH') || exit;

get_header();
?>

<main class="site-main shop-archive">
	<!-- 1. Hero Section (Mindblowing V2) -->
	<?php
$hero_image = get_theme_mod('isemoody_hero_image', get_template_directory_uri() . '/assets/images/hero.png');
$hero_image_mobile = get_theme_mod('isemoody_shop_hero_image_mobile', '');
$shop_mobile_style = $hero_image_mobile ? ' --hero-bg-mobile: url(' . esc_url($hero_image_mobile) . ');' : '';
?>
	<header class="shop-hero hero--with-video-support">
		<div class="shop-hero__bg" style="background-image: url('<?php echo esc_url($hero_image); ?>');<?php echo $shop_mobile_style; ?>">
		</div>
		<div class="shop-hero__overlay"></div>
		<div class="shop-hero__orb shop-hero__orb--1" aria-hidden="true"></div>
		<div class="shop-hero__orb shop-hero__orb--2" aria-hidden="true"></div>
		
		<div class="shop-hero__content container">
			<span class="shop-hero__label"><?php esc_html_e('The IseMoody Collection', 'isemoody'); ?></span>
			<h1 class="shop-hero__title"><?php woocommerce_page_title(); ?></h1>
		</div>
	</header>

	<!-- 2. Sticky Glass Breadcrumb Bar -->
	<div class="shop-breadcrumb-bar">
		<div class="container">
			<?php woocommerce_breadcrumb(); ?>
		</div>
	</div>

	<div class="shop-products">
		<div class="container shop-products__inner">
			<button type="button" class="shop-filters-toggle" id="shop-filters-toggle" aria-controls="shop-filters" aria-expanded="false"><?php esc_html_e('Filters', 'isemoody'); ?></button>
			<aside id="shop-filters" class="shop-filters" aria-labelledby="shop-filters-toggle">
				<?php
$filter_groups = function_exists('isemoody_shop_filter_groups') ? isemoody_shop_filter_groups() : array();
$price_bounds = function_exists('isemoody_shop_filter_price_bounds') ? isemoody_shop_filter_price_bounds() : array('min' => 0, 'max' => 0);
$min_val = isset($_GET['min_price']) ? absint($_GET['min_price']) : $price_bounds['min'];
$max_val = isset($_GET['max_price']) ? absint($_GET['max_price']) : $price_bounds['max'];
if ($price_bounds['max'] <= 0 && $price_bounds['min'] <= 0) {
	$price_bounds['min'] = 0;
	$price_bounds['max'] = 500;
}
$shop_base = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$clear_filters_url = $shop_base;
if (is_product_category()) {
	$term_link = get_term_link(get_queried_object());
	if (!is_wp_error($term_link)) {
		$clear_filters_url = $term_link;
	}
}
?>
				<div class="shop-filters__inner">
					<!-- Mobile close row (only visible on mobile via CSS) -->
					<div class="shop-filters__close">
						<span class="shop-filters__close-label"><?php esc_html_e('Filters', 'isemoody'); ?></span>
						<button type="button" class="shop-filters__close-btn" id="shop-filters-close" aria-label="<?php esc_attr_e('Close filters', 'isemoody'); ?>">&#x2715;</button>
					</div>
					<?php foreach ($filter_groups as $group): ?>
						<details class="shop-filters__accordion shop-filters__group" data-filter-param="<?php echo esc_attr($group['param']); ?>" open>
							<summary class="shop-filters__label"><?php echo esc_html($group['label']); ?></summary>
							<?php if ($group['type'] === 'swatch'): ?>
								<div class="shop-filters__swatches">
									<?php foreach ($group['terms'] as $term):
			$checked = in_array($term->slug, $group['current'], true);
			$color_hex = get_term_meta($term->term_id, 'product_attribute_color', true);
			if (empty($color_hex) && preg_match('/^#?([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $term->slug)) {
				$color_hex = '#' . ltrim($term->slug, '#');
			}
?>
										<button type="button" class="shop-filters__swatch <?php echo $checked ? 'is-selected' : ''; ?>" data-term-slug="<?php echo esc_attr($term->slug); ?>" data-filter-param="<?php echo esc_attr($group['param']); ?>" title="<?php echo esc_attr($term->name); ?>" <?php if ($color_hex): ?> style="background-color:<?php echo esc_attr($color_hex); ?>"<?php
			endif; ?>>
											<?php if (empty($color_hex)): ?><span class="shop-filters__swatch-label"><?php echo esc_html($term->name); ?></span><?php
			endif; ?>
										</button>
									<?php
		endforeach; ?>
								</div>
							<?php
	else: ?>
								<ul class="shop-filters__list">
									<?php foreach ($group['terms'] as $term):
			$checked = in_array($term->slug, $group['current'], true);
?>
										<li>
											<label class="shop-filters__checkbox">
												<input type="checkbox" name="<?php echo esc_attr($group['param']); ?>[]" value="<?php echo esc_attr($term->slug); ?>" data-filter-param="<?php echo esc_attr($group['param']); ?>" <?php checked($checked); ?>>
												<span><?php echo esc_html($term->name); ?></span>
											</label>
										</li>
									<?php
		endforeach; ?>
								</ul>
							<?php
	endif; ?>
						</details>
					<?php
endforeach; ?>

					<details class="shop-filters__accordion shop-filters__group shop-filters__group--price" data-filter-param="price" open>
						<summary class="shop-filters__label"><?php esc_html_e('Price', 'isemoody'); ?></summary>
						<div class="shop-filters__price">
							<div class="shop-filters__price-range">
								<div class="shop-filters__price-track"><div class="shop-filters__price-track-fill"></div></div>
								<label for="shop-filter-price-min" class="screen-reader-text"><?php esc_html_e('Min price', 'isemoody'); ?></label>
								<input type="range" class="shop-filters__range" id="shop-filter-price-min" name="min_price" min="<?php echo esc_attr($price_bounds['min']); ?>" max="<?php echo esc_attr($price_bounds['max']); ?>" value="<?php echo esc_attr($min_val); ?>">
								<label for="shop-filter-price-max" class="screen-reader-text"><?php esc_html_e('Max price', 'isemoody'); ?></label>
								<input type="range" class="shop-filters__range" id="shop-filter-price-max" name="max_price" min="<?php echo esc_attr($price_bounds['min']); ?>" max="<?php echo esc_attr($price_bounds['max']); ?>" value="<?php echo esc_attr($max_val > 0 ? $max_val : $price_bounds['max']); ?>">
							</div>
							<span class="shop-filters__price-values"><span id="shop-filter-price-min-display"><?php echo esc_html((string)$min_val); ?></span> – <span id="shop-filter-price-max-display"><?php echo esc_html((string)($max_val > 0 ? $max_val : $price_bounds['max'])); ?></span></span>
						</div>
					</details>

					<div class="shop-filters__actions">
						<button type="button" class="shop-filters__apply button is-luxury"><?php esc_html_e('Apply filters', 'isemoody'); ?></button>
						<a href="<?php echo esc_url($clear_filters_url); ?>" class="shop-filters__clear"><?php esc_html_e('Clear filters', 'isemoody'); ?></a>
					</div>
				</div>
			</aside>

			<div class="shop-products__main">
				<?php if (woocommerce_product_loop()): ?>
					<div id="shop-archive-ajax-wrap">
						<div class="shop-toolbar">
							<div class="shop-toolbar__result-count">
								<?php woocommerce_result_count(); ?>
							</div>
							<div class="shop-toolbar__ordering">
								<?php woocommerce_catalog_ordering(); ?>
							</div>
						</div>

						<?php woocommerce_product_loop_start(); ?>
						<?php
	if (wc_get_loop_prop('total')) {
		while (have_posts()) {
			the_post();
			do_action('woocommerce_shop_loop');
			wc_get_template_part('content', 'product');
		}
	}
?>
						<?php woocommerce_product_loop_end(); ?>

						<div class="shop-pagination">
							<?php woocommerce_pagination(); ?>
						</div>
					</div><!-- #shop-archive-ajax-wrap -->
				<?php
else: ?>
					<?php
	$clear_url = $shop_base;
	if (is_product_category()) {
		$term_link = get_term_link(get_queried_object());
		if (!is_wp_error($term_link)) {
			$clear_url = $term_link;
		}
	}
?>
					<div class="shop-empty">
						<p class="shop-empty__title"><?php esc_html_e('No pieces found matching your selection.', 'isemoody'); ?></p>
						<a href="<?php echo esc_url($clear_url); ?>" class="button is-luxury"><?php esc_html_e('Clear filters', 'isemoody'); ?></a>
					</div>
				<?php
endif; ?>
			</div>
		</div>
	</div>


</main>

<?php
get_footer();
