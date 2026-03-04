<?php
/**
 * The front page template for the IseMoody theme.
 *
 * @package IseMoody
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>


	<?php
// Hero Section.
$hero_title = get_theme_mod('isemoody_hero_title', __('The World First Online Collection of One-of-a-Kind Hand Print Dresses', 'isemoody'));
$hero_subtitle = get_theme_mod('isemoody_hero_subtitle', __('directed and created by Ilona Abdullaeva', 'isemoody'));
$hero_btn_url = get_theme_mod('isemoody_hero_btn_url', home_url('/shop/'));
$hero_btn = get_theme_mod('isemoody_hero_btn_text', __('SHOP NOW', 'isemoody'));
$hero_image = get_theme_mod('isemoody_hero_image', get_template_directory_uri() . '/assets/images/hero.png');
$hero_image_mobile = get_theme_mod('isemoody_hero_image_mobile', '');
$hero_video_id = get_theme_mod('isemoody_hero_video_url', '');
$hero_video_url = is_numeric($hero_video_id) ? wp_get_attachment_url($hero_video_id) : $hero_video_id;
$hero_mobile_style = $hero_image_mobile ? ' --hero-bg-mobile: url(' . esc_url($hero_image_mobile) . ');' : '';
?>
	<section class="hero hero--with-image hero--with-video-support" data-parallax-hero>
		<div class="hero__bg hero__parallax-layer" data-parallax-speed="0.5" style="background-image: url('<?php echo esc_url($hero_image); ?>');<?php echo $hero_mobile_style; ?>" aria-hidden="true">
			<?php if ($hero_video_url): ?>
				<video class="hero__video" autoplay muted loop playsinline poster="<?php echo esc_url($hero_image); ?>">
					<source src="<?php echo esc_url($hero_video_url); ?>" type="video/mp4">
				</video>
			<?php
endif; ?>
		</div>
		<div class="hero__overlay"></div>
		<div class="hero__content container">
			<h1 class="hero__title" data-hero-title="<?php echo esc_attr($hero_title); ?>"><?php echo esc_html($hero_title); ?></h1>
			<?php if ($hero_subtitle): ?>
				<p class="hero__subtitle"><?php echo esc_html($hero_subtitle); ?></p>
			<?php
endif; ?>
			<p class="hero__morph"><span class="morph-word" data-morph-words="Hand Print|Unique|Eco-Friendly"><?php esc_html_e('Hand Print', 'isemoody'); ?></span></p>
			<a href="<?php echo esc_url($hero_btn_url); ?>" class="hero__button btn-ripple magnetic-btn"><?php echo esc_html($hero_btn); ?></a>
		</div>
	</section>

	<div class="front-page__content">
	<?php
// Feature stickers - Handcrafted, Cotton, Eco-Friendly, Fast Delivery.
?>
	<section class="features">
		<div class="container">
			<h2 class="features__title section-grid__title text-gradient" data-scramble-on-scroll><?php esc_html_e('Our Values', 'isemoody'); ?></h2>
			<div class="features__grid features__grid--values">
				<div class="feature-block feature-block--value">
					<span class="feature-block__value-title"><?php esc_html_e('Ritual & Transformation', 'isemoody'); ?></span>
					<p class="feature-block__value-desc"><?php esc_html_e('Clothing can be more than something we wear.', 'isemoody'); ?></p>
				</div>
				<div class="feature-block feature-block--value">
					<span class="feature-block__value-title"><?php esc_html_e('Craft & Cultural Origin', 'isemoody'); ?></span>
					<p class="feature-block__value-desc"><?php esc_html_e('From the desert traditions of the Sahara to the artisan ateliers of Fez.', 'isemoody'); ?></p>
				</div>
				<div class="feature-block feature-block--value">
					<span class="feature-block__value-title"><?php esc_html_e('Inner Confidence & Emotional Depth', 'isemoody'); ?></span>
					<p class="feature-block__value-desc"><?php esc_html_e('Dresses created for women who already know their strength or are ready to rediscover it.', 'isemoody'); ?></p>
				</div>
				<div class="feature-block feature-block--value">
					<span class="feature-block__value-title"><?php esc_html_e('Sisterhood & Belonging', 'isemoody'); ?></span>
					<p class="feature-block__value-desc"><?php esc_html_e('Each piece becomes part of a growing global sisterhood of women who choose depth, beauty and authenticity.', 'isemoody'); ?></p>
				</div>
			</div>
		</div>
	</section>


	<?php
// Product Card Grid.
?>
	<section class="section-grid">
		<div class="container">
			<h2 class="section-grid__title text-gradient" data-scramble-on-scroll><?php esc_html_e('PRODUCT CARD', 'isemoody'); ?></h2>
			<div class="product-grid">
				<?php
$products = array();
if (function_exists('wc_get_products')) {
	$products = wc_get_products(array(
		'status' => 'publish',
		'limit' => 4,
		'orderby' => 'date',
		'order' => 'DESC',
	));
}
if (!empty($products)) {
	foreach ($products as $product) {
		$is_out = !$product->is_in_stock();
?>
							<a href="<?php echo esc_url($product->get_permalink()); ?>" class="product-card category-card reveal-card split-reveal<?php echo $is_out ? ' product-card--out-of-stock' : ''; ?>">
								<div class="reveal-card__media">
									<?php echo $product->get_image('large'); ?>
									<?php if ($is_out): ?>
										<div class="product-card__out-of-stock" aria-hidden="true">
											<span class="product-card__out-of-stock-label"><?php esc_html_e('Out of stock', 'woocommerce'); ?></span>
											<span class="product-card__out-of-stock-sub"><?php esc_html_e('Check back later', 'isemoody'); ?></span>
										</div>
									<?php
		endif; ?>
								</div>
								<div class="reveal-card__overlay">
									<span class="reveal-card__label"><?php echo esc_html($product->get_name()); ?></span>
									<span class="reveal-card__price"><?php echo $product->get_price_html(); ?></span>
									<span class="reveal-card__cta"><?php esc_html_e('View', 'isemoody'); ?></span>
								</div>
							</a>
						<?php
	}
}
else {
	// Fallback placeholder cards.
	for ($i = 1; $i <= 4; $i++) {
?>
							<a href="<?php echo esc_url(home_url('/shop/')); ?>" class="product-card category-card reveal-card split-reveal">
								<div class="reveal-card__media">
									<div class="reveal-card__placeholder">
										<span class="reveal-card__name"><?php printf(esc_html__('Product %d', 'isemoody'), $i); ?></span>
										<div class="reveal-card__shine"></div>
									</div>
								</div>
								<div class="reveal-card__overlay">
									<span class="reveal-card__label"><?php printf(esc_html__('Product name %d', 'isemoody'), $i); ?></span>
									<span class="reveal-card__price">€ XX.XX</span>
									<span class="reveal-card__cta"><?php esc_html_e('View', 'isemoody'); ?></span>
								</div>
							</a>
						<?php
	}
}
?>
			</div>

			<div class="section-grid__footer animate-on-scroll reveal-up" style="text-align: center; margin-top: 5rem;">
				<a href="<?php echo esc_url(home_url('/shop/')); ?>" class="shop-all-btn">
					<span class="shop-all-btn__text"><?php esc_html_e('SHOP ALL COLLECTIONS', 'isemoody'); ?></span>
					<span class="shop-all-btn__icon" aria-hidden="true">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="5" y1="12" x2="19" y2="12"></line>
							<polyline points="12 5 19 12 12 19"></polyline>
						</svg>
					</span>
				</a>
			</div>
		</div>
	</section>

	<?php
// Our Story Section.
$story_title = get_theme_mod('isemoody_story_title', __('OUR STORY', 'isemoody'));
$story_content = get_theme_mod('isemoody_story_content', __('Behind every IseMoody creation is a team dedicated to bringing unique, hand-printed designs to life. We collaborate closely – sharing ideas, refining details, and ensuring each piece meets our exacting standards. This is the human touch that makes our collections truly one-of-a-kind. Where creativity meets craftsmanship, and every dress tells a story worth wearing.', 'isemoody'));
$story_image = get_theme_mod('isemoody_story_image', get_template_directory_uri() . '/assets/images/our-story.png');
?>
	<section class="story-section">
		<div class="container">
			<div class="story-section__inner">
				<div class="story-section__image">
					<?php if ($story_image): ?>
						<img src="<?php echo esc_url($story_image); ?>" alt="<?php echo esc_attr($story_title); ?>">
					<?php
else: ?>
						<div style="width:100%;height:100%;background:var(--color-bg-alt);display:flex;align-items:center;justify-content:center;color:var(--color-text-muted);"><?php esc_html_e('Our image', 'isemoody'); ?></div>
					<?php
endif; ?>
				</div>
				<div class="story-section__content">
					<h2><?php echo esc_html($story_title); ?></h2>
					<p><?php echo wp_kses_post(wpautop($story_content)); ?></p>
				</div>
			</div>
		</div>
	</section>

	<?php do_action('isemoody_dress_stories_home_section'); ?>

	<?php
// Testimonials Section – real reviews from CPT + fallback.
$testimonials_query = new WP_Query(array(
	'post_type' => 'isemoody_testimonial',
	'post_status' => 'publish',
	'posts_per_page' => 12,
	'orderby' => 'date',
	'order' => 'DESC',
));
$testimonials = array();
if ($testimonials_query->have_posts()) {
	while ($testimonials_query->have_posts()) {
		$testimonials_query->the_post();
		$name = get_post_meta(get_the_ID(), '_testimonial_customer_name', true);
		if (empty($name)) {
			$name = get_the_title();
		}
		$img = '';
		if (has_post_thumbnail()) {
			$img = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
		}
		$testimonials[] = array(
			'id' => get_the_ID(),
			'text' => wpautop(get_the_content()),
			'name' => $name,
			'image' => $img,
		);
	}
	wp_reset_postdata();
}
if (empty($testimonials)) {
	$testimonials = array(
			array('id' => 0, 'text' => __('Fantastic quality and fast delivery! Highly recommend.', 'isemoody'), 'name' => 'Maria K.', 'image' => ''),
			array('id' => 0, 'text' => __('So glad I found this local craft shop. The products are beautiful.', 'isemoody'), 'name' => 'Liis T.', 'image' => ''),
			array('id' => 0, 'text' => __('Excellent customer service and quality products.', 'isemoody'), 'name' => 'Anna R.', 'image' => ''),
			array('id' => 0, 'text' => __('Very happy with my purchase. Will definitely order again.', 'isemoody'), 'name' => 'Kadri S.', 'image' => ''),
	);
}
?>
	<section class="testimonials-section" id="testimonials">
		<div class="container">
			<h2 class="testimonials-section__title text-gradient" data-scramble-on-scroll><?php esc_html_e('Customers Stories', 'isemoody'); ?></h2>
			<div class="testimonials-grid">
				<?php foreach ($testimonials as $t):
	$avatar_url = !empty($t['image']) ? $t['image'] : '';
?>
					<a href="<?php echo esc_url(!empty($t['id']) ? get_permalink($t['id']) : home_url('/#testimonials')); ?>" class="testimonial-card animate-on-scroll reveal-up">
						<span class="testimonial-quote">"</span>
						<div class="testimonial-card__avatar">
							<?php if ($avatar_url): ?>
								<img src="<?php echo esc_url($avatar_url); ?>" alt="<?php echo esc_attr($t['name']); ?>">
							<?php
	else: ?>
								<div class="testimonial-card__avatar-placeholder"></div>
							<?php
	endif; ?>
						</div>
						<div class="testimonial-card__content">
							<?php
	$excerpt = function_exists('isemoody_testimonial_excerpt') ? isemoody_testimonial_excerpt($t['text'], 15) : wp_strip_all_tags($t['text']);
?>
							<p><?php echo esc_html($excerpt); ?></p>
							<p><strong><?php echo esc_html($t['name']); ?></strong></p>
							<p class="testimonial-card__read-more">
								<span class="testimonial-card__read-more-text"><?php esc_html_e('Read more', 'isemoody'); ?></span>
							</p>
						</div>
					</a>
				<?php
endforeach; ?>
			</div>
		</div>
	</section>

	</div><!-- .front-page__content -->

<?php
get_footer();
