<?php
/**
 * Single Customer Story (testimonial) – full review in a new page.
 *
 * @package IseMoody
 */

defined('ABSPATH') || exit;

get_header();

// Function to strip emojis for a cleaner editorial look
if (!function_exists('isemoody_strip_emojis')) {
	function isemoody_strip_emojis($content)
	{
		return preg_replace('/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u', '', $content);
	}
}

while (have_posts()) {
	the_post();
	add_filter('the_content', 'isemoody_strip_emojis', 1);

	$name = get_post_meta(get_the_ID(), '_testimonial_customer_name', true);
	if (empty($name)) {
		$name = get_the_title();
	}
	$img = '';
	if (has_post_thumbnail()) {
		$img = get_the_post_thumbnail_url(get_the_ID(), 'medium');
	}
?>
	<main class="site-main single-testimonial-page">
		<div class="container container--editorial">
			<nav class="editorial-nav">
				<a href="<?php echo esc_url(home_url('/#testimonials')); ?>" class="editorial-nav__link">
					<span class="editorial-nav__arrow"></span>
					<?php esc_html_e('Back to Customers Stories', 'isemoody'); ?>
				</a>
			</nav>

			<article class="testimonial-editorial">
				<header class="testimonial-editorial__header">
					<div class="testimonial-editorial__avatar-wrap">
						<?php if ($img): ?>
							<img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" class="testimonial-editorial__avatar">
						<?php
	else: ?>
							<div class="testimonial-editorial__avatar-placeholder"></div>
						<?php
	endif; ?>
					</div>
					<div class="testimonial-editorial__meta">
						<span class="testimonial-editorial__quote-icon"></span>
						<h1 class="testimonial-editorial__customer-name"><?php echo esc_html($name); ?></h1>
						<div class="testimonial-editorial__divider"></div>
					</div>
				</header>

				<div class="testimonial-editorial__body">
					<div class="testimonial-editorial__content content-editorial">
						<?php the_content(); ?>
					</div>
				</div>
			</article>
		</div>
	</main>
	<?php
	remove_filter('the_content', 'isemoody_strip_emojis', 1);
}

get_footer();
