<?php
/**
 * Template Name: About Us
 * About Us page – structure: Headline, Our Story, Our Values, Our Craftsmanship, Our Team (x2), CTA.
 *
 * @package IseMoody
 */

defined('ABSPATH') || exit;

get_header();

$about_hero_title = get_theme_mod('isemoody_about_hero_title', __('About Us', 'isemoody'));
$about_hero_subtitle = get_theme_mod('isemoody_about_hero_subtitle', __('Introductory text here.', 'isemoody'));
$about_hero_image = get_theme_mod('isemoody_about_hero_image', '');
$default_hero = get_stylesheet_directory_uri() . '/assets/images/about-hero.png';
if (empty($about_hero_image)) {
	$about_hero_image = $default_hero;
}
$about_story_title = get_theme_mod('isemoody_about_story_title', __('Our Story', 'isemoody'));
$about_story_content = get_theme_mod('isemoody_about_story_content', __('Behind every IseMoody creation is a team dedicated to bringing unique, hand-printed designs to life. We collaborate closely – sharing ideas, refining details, and ensuring each piece meets our exacting standards.', 'isemoody'));
$about_story_image = get_theme_mod('isemoody_about_story_image', '');
if (empty($about_story_image)) {
	$about_story_image = get_stylesheet_directory_uri() . '/assets/images/our-story.png';
}
$about_values_title = get_theme_mod('isemoody_about_values_title', __('Our Values', 'isemoody'));
$about_values_content = get_theme_mod('isemoody_about_values_content', __('Craftsmanship, sustainability, uniqueness, and community guide everything we do. We choose eco-friendly materials, ethical practices, and support local artisans and traditions.', 'isemoody'));
$about_values_image = get_theme_mod('isemoody_about_values_image', '');
if (empty($about_values_image)) {
	$about_values_image = get_stylesheet_directory_uri() . '/assets/images/our-values.png';
}
$about_craft_title = get_theme_mod('isemoody_about_craft_title', __('Our Craftsmanship', 'isemoody'));
$about_craft_content = get_theme_mod('isemoody_about_craft_content', __('Each design is one-of-a-kind, hand-printed with care. We take pride in the human touch that makes our collections truly special.', 'isemoody'));
$about_craft_image = get_theme_mod('isemoody_about_craft_image', '');
if (empty($about_craft_image)) {
	$about_craft_image = get_stylesheet_directory_uri() . '/assets/images/our-craftsmanship.png';
}
$about_team_title = get_theme_mod('isemoody_about_team_title', __('Our Team', 'isemoody'));
$about_map_title = get_theme_mod('isemoody_about_map_title', __('Where We Create & Deliver', 'isemoody'));
$about_cta_title = get_theme_mod('isemoody_about_cta_title', __('Discover Our Shop', 'isemoody'));
$about_cta_text = get_theme_mod('isemoody_about_cta_text', __('Browse our hand-printed, one-of-a-kind pieces.', 'isemoody'));
$about_cta_url = get_theme_mod('isemoody_about_cta_url', home_url('/shop/'));
$about_cta_btn = get_theme_mod('isemoody_about_cta_btn', __('Shop Now', 'isemoody'));
$about_cta_bg = get_theme_mod('isemoody_about_cta_bg', '');
if (empty($about_cta_bg) && file_exists(get_stylesheet_directory() . '/assets/images/about-cta-bg.png')) {
	$about_cta_bg = get_stylesheet_directory_uri() . '/assets/images/about-cta-bg.png';
}

function isemoody_team_image_url($theme_mod_key, $default_file, $alt_bases = array())
{
	$custom = get_theme_mod($theme_mod_key, '');
	if ($custom !== '') {
		return $custom;
	}
	$dir = get_stylesheet_directory() . '/assets/images/team/';
	$base = pathinfo($default_file, PATHINFO_FILENAME);
	$bases_to_try = array_unique(array_merge(array($base, ucfirst($base)), (array)$alt_bases));
	$exts = array('.jpg', '.jpeg', '.png', '.webp');
	foreach ($bases_to_try as $b) {
		foreach ($exts as $ext) {
			$path = $dir . $b . $ext;
			if (file_exists($path)) {
				return get_stylesheet_directory_uri() . '/assets/images/team/' . rawurlencode($b . $ext);
			}
		}
	}
	return '';
}
$about_team_circular = array(
		array('name' => 'Ilona', 'position' => __('Fashion Designer & IseMoody Founder (Estonia/ Morocco)', 'isemoody'), 'image' => isemoody_team_image_url('isemoody_about_team1_image', 'ilona.png')),
		array('name' => 'Raul', 'position' => __('Strategy & Market Director, IseMoody Co-Founder (Estonia)', 'isemoody'), 'image' => isemoody_team_image_url('isemoody_about_team2_image', 'raul.png')),
		array('name' => 'Melody', 'position' => __("Designer's Assistant & Ready-to-Wear Coordinator (Estonia)", 'isemoody'), 'image' => isemoody_team_image_url('isemoody_about_team3_image', 'melody.png')),
);
$about_team_rect = array(
		array('name' => 'Lislotte', 'position' => __('Alchemist of IseMoody visibility (Estonia/ Italy)', 'isemoody'), 'image' => isemoody_team_image_url('isemoody_about_team5_image', 'lislotte.png')),
		array('name' => 'Omaima', 'position' => __('Atelier Seamstress (Morocco)', 'isemoody'), 'image' => isemoody_team_image_url('isemoody_about_team7_image', 'oumaima1.png', array('Oumaima 1'))),
		array('name' => 'Omaima', 'position' => __('Atelier Seamstress (Morocco)', 'isemoody'), 'image' => isemoody_team_image_url('isemoody_about_team8_image', 'oumaima2.png', array('Oumaima 2'))),
);
$about_team_all = array_merge($about_team_circular, $about_team_rect);

// Regional Teams
$spanish_team = array(
		array('name' => __('Spanish Team', 'isemoody'), 'position' => __('Logistics & Delivery Coordinator', 'isemoody'), 'image' => isemoody_team_image_url('isemoody_spanish_team_image', 'spanish-team.png')),
);
$mauritanian_team = array(
		array('name' => __('Mauritanian Team', 'isemoody'), 'position' => __('Tissue Sourcing & Quality Control', 'isemoody'), 'image' => isemoody_team_image_url('isemoody_mauritanian_team_image', 'mauritanian-team.png')),
);
?>

<div class="about-page">
	<!-- 1. OUR STORY (image left, text right) -->
	<section class="about-section about-story">
		<div class="container">
			<div class="about-section__inner about-story__inner">
				<div class="about-section__image about-story__image animate-on-scroll reveal-up">
					<img src="<?php echo esc_url($about_story_image); ?>" alt="<?php echo esc_attr($about_story_title); ?>">
				</div>
				<div class="about-section__content about-story__content animate-on-scroll reveal-up">
					<h2 class="about-section__title about-story__title"><?php echo esc_html($about_story_title); ?></h2>
					<div class="about-section__text about-story__text">
						<?php echo wp_kses_post(wpautop($about_story_content)); ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. OUR VALUES (text left, image right) -->
	<section class="about-section about-values-block">
		<div class="container">
			<div class="about-section__inner about-values-block__inner">
				<div class="about-section__content about-values-block__content animate-on-scroll reveal-up">
					<h2 class="about-section__title about-values-block__title"><?php echo esc_html($about_values_title); ?></h2>
					<div class="about-section__text about-values-block__text">
						<?php echo wp_kses_post(wpautop($about_values_content)); ?>
					</div>
				</div>
				<div class="about-section__image about-values-block__image animate-on-scroll reveal-up">
					<?php if ($about_values_image): ?>
						<img src="<?php echo esc_url($about_values_image); ?>" alt="<?php echo esc_attr($about_values_title); ?>">
					<?php
else: ?>
						<div class="about-section__placeholder"><?php esc_html_e('Image', 'isemoody'); ?></div>
					<?php
endif; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. OUR CRAFTSMANSHIP (original image + overlay gallery strip) -->
	<section class="about-section about-craftsmanship">
		<div class="container">
			<div class="about-section__inner about-craftsmanship__inner">
				<div class="about-section__image about-craftsmanship__image animate-on-scroll reveal-up">

					<!-- Static main image (unchanged) -->
					<?php if ($about_craft_image): ?>
						<img src="<?php echo esc_url($about_craft_image); ?>" alt="<?php echo esc_attr($about_craft_title); ?>" class="craft-main-img">
					<?php
else: ?>
						<div class="about-section__placeholder"><?php esc_html_e('Image', 'isemoody'); ?></div>
					<?php
endif; ?>

					<?php
$craft_gallery = array();
for ($i = 1; $i <= 8; $i++) {
	$img = get_theme_mod('isemoody_craft_gallery_' . $i, '');
	if (!empty($img))
		$craft_gallery[] = $img;
}
?>

					<?php if (!empty($craft_gallery)): ?>
					<!-- Floating gallery strip overlaid on the main image -->
					<div class="craft-overlay-strip" id="craftStrip">
						<div class="craft-overlay-strip__track" id="craftStripTrack">
							<?php foreach ($craft_gallery as $index => $img_url): ?>
								<div class="craft-overlay-strip__thumb<?php echo $index === 0 ? ' is-front' : ''; ?>" data-index="<?php echo $index; ?>">
									<img src="<?php echo esc_url($img_url); ?>" alt="<?php printf(esc_attr__('Craftsmanship photo %d', 'isemoody'), $index + 1); ?>" loading="lazy">
								</div>
							<?php
	endforeach; ?>
						</div>
					</div>
					<?php
endif; ?>

				</div>
				<div class="about-section__content about-craftsmanship__content animate-on-scroll reveal-up">
					<h2 class="about-section__title about-craftsmanship__title"><?php echo esc_html($about_craft_title); ?></h2>
					<div class="about-section__text about-craftsmanship__text">
						<?php echo wp_kses_post(wpautop($about_craft_content)); ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Map: Mauritanie (tissue), Morocco (handcrafted), Spain (delivery), Estonia (Ilona from) -->
	<section class="about-section about-map-section">
		<div class="container">
			<div class="about-map-section__header">
				<h2 class="about-section__title about-map-section__title animate-on-scroll reveal-up"><?php echo esc_html($about_map_title); ?></h2>
			</div>
			<div class="about-map-wrapper animate-on-scroll reveal-up">
				<div id="about-map" class="about-map" role="img" aria-label="<?php echo esc_attr(__('Map showing Morocco where items are handcrafted, Spain where items are delivered, and Estonia where Ilona is from', 'isemoody')); ?>"></div>
			</div>
			<div class="about-map-messages" role="region" aria-label="<?php esc_attr_e('Where we create and deliver', 'isemoody'); ?>">
				<div class="about-map-messages__item">
					<span class="about-map-messages__pin" aria-hidden="true"></span>
					<span class="about-map-messages__label"><?php echo esc_html(__('Mauritanie', 'isemoody')); ?></span>
					<span class="about-map-messages__text"><?php echo esc_html(__('Where the tissue came from', 'isemoody')); ?></span>
				</div>
				<div class="about-map-messages__item">
					<span class="about-map-messages__pin" aria-hidden="true"></span>
					<span class="about-map-messages__label"><?php echo esc_html(__('Morocco', 'isemoody')); ?></span>
					<span class="about-map-messages__text"><?php echo esc_html(__('Where our items are handcrafted', 'isemoody')); ?></span>
				</div>
				<div class="about-map-messages__item">
					<span class="about-map-messages__pin" aria-hidden="true"></span>
					<span class="about-map-messages__label"><?php echo esc_html(__('Spain', 'isemoody')); ?></span>
					<span class="about-map-messages__text"><?php echo esc_html(__('Where items are delivered from', 'isemoody')); ?></span>
				</div>
				<div class="about-map-messages__item">
					<span class="about-map-messages__pin" aria-hidden="true"></span>
					<span class="about-map-messages__label"><?php echo esc_html(__('Estonia', 'isemoody')); ?></span>
					<span class="about-map-messages__text"><?php echo esc_html(__('Where Ilona is from', 'isemoody')); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- 5. OUR TEAM (single horizontal row, scroll to see more) -->
	<section class="about-team about-team--unified about-team--carousel">
		<div class="container">
			<h2 class="about-team__heading animate-on-scroll reveal-blur"><?php echo esc_html($about_team_title); ?></h2>
			<div class="about-team__scroll-wrap">
				<button type="button" class="about-team__arrow about-team__arrow--left" aria-label="<?php esc_attr_e('Previous team members', 'isemoody'); ?>">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
				</button>
				<div class="about-team__scroll" id="about-team-scroll">
					<div class="about-team__track">
						<?php foreach ($about_team_all as $member): ?>
							<div class="about-team__member about-team__member--circular animate-on-scroll reveal-up">
								<div class="about-team__avatar about-team__avatar--circle">
									<?php if (!empty($member['image'])): ?>
										<img src="<?php echo esc_url($member['image']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
									<?php
	else: ?>
										<span class="about-team__avatar-placeholder" aria-hidden="true"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="3"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg></span>
									<?php
	endif; ?>
								</div>
								<span class="about-team__name"><?php echo esc_html($member['name']); ?></span>
								<span class="about-team__position"><?php echo esc_html($member['position']); ?></span>
							</div>
						<?php
endforeach; ?>
					</div>
				</div>
				<button type="button" class="about-team__arrow about-team__arrow--right" aria-label="<?php esc_attr_e('Next team members', 'isemoody'); ?>">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
				</button>
			</div>
		</div>
	</section>

	<!-- 6. REGIONAL TEAMS (Side-by-side) -->
	<section class="about-regional-teams animate-on-scroll reveal-up">
		<div class="container">
			<div class="about-regional-teams__grid">
				<!-- Spanish Team -->
				<div class="about-regional-teams__column Spanish-Team">
					<h3 class="about-regional-teams__title"><?php esc_html_e('Spanish Team', 'isemoody'); ?></h3>
					<div class="about-regional-teams__list">
						<?php foreach ($spanish_team as $member): ?>
							<div class="about-team__member about-team__member--circular">
								<div class="about-team__avatar about-team__avatar--circle">
									<?php if (!empty($member['image'])): ?>
										<img src="<?php echo esc_url($member['image']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
									<?php
	else: ?>
										<span class="about-team__avatar-placeholder" aria-hidden="true"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="3"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg></span>
									<?php
	endif; ?>
								</div>
								<span class="about-team__name"><?php echo esc_html($member['name']); ?></span>
								<span class="about-team__position"><?php echo esc_html($member['position']); ?></span>
							</div>
						<?php
endforeach; ?>
					</div>
				</div>

				<!-- Mauritanian Team -->
				<div class="about-regional-teams__column Mauritanian-Team">
					<h3 class="about-regional-teams__title"><?php esc_html_e('Mauritanian Team', 'isemoody'); ?></h3>
					<div class="about-regional-teams__list">
						<?php foreach ($mauritanian_team as $member): ?>
							<div class="about-team__member about-team__member--circular">
								<div class="about-team__avatar about-team__avatar--circle">
									<?php if (!empty($member['image'])): ?>
										<img src="<?php echo esc_url($member['image']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
									<?php
	else: ?>
										<span class="about-team__avatar-placeholder" aria-hidden="true"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="3"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg></span>
									<?php
	endif; ?>
								</div>
								<span class="about-team__name"><?php echo esc_html($member['name']); ?></span>
								<span class="about-team__position"><?php echo esc_html($member['position']); ?></span>
							</div>
						<?php
endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	</div>

<script>
// ── Craftsmanship Overlay Strip ───────────────────────────────────────────
(function() {
	var strip = document.getElementById('craftStrip');
	if (!strip) return;

	var thumbs  = strip.querySelectorAll('.craft-overlay-strip__thumb');
	var total   = thumbs.length;
	var current = 0;
	var timer   = null;

	// Slide strip up when its section enters the viewport
	var section = strip.closest('.about-craftsmanship');
	var observer = new IntersectionObserver(function(entries) {
		if (entries[0].isIntersecting) {
			setTimeout(function() { strip.classList.add('is-visible'); }, 300);
			observer.disconnect();
		}
	}, { threshold: 0.3 });
	if (section) observer.observe(section);

	function setActive(index) {
		thumbs.forEach(function(t) { t.classList.remove('is-front'); });
		thumbs[index].classList.add('is-front');
		// Scroll thumb into view horizontally within the strip only (no page scroll)
		var track = strip.querySelector('.craft-overlay-strip__track');
		if (track) {
			var thumbLeft = thumbs[index].offsetLeft;
			var thumbWidth = thumbs[index].offsetWidth;
			var trackWidth = track.clientWidth;
			track.scrollLeft = thumbLeft - (trackWidth / 2) + (thumbWidth / 2);
		}
		current = index;
	}

	// Click a thumb to highlight it
	thumbs.forEach(function(thumb, i) {
		thumb.addEventListener('click', function() {
			clearInterval(timer);
			setActive(i);
			timer = setInterval(advance, 3000);
		});
	});

	function advance() {
		setActive((current + 1) % total);
	}

	// Pause on hover
	strip.addEventListener('mouseenter', function() { clearInterval(timer); });
	strip.addEventListener('mouseleave', function() { timer = setInterval(advance, 3000); });

	// Start auto-advance
	timer = setInterval(advance, 3000);
})();

// ── Team carousel ─────────────────────────────────────────────────────────
(function() {
	var wrap = document.querySelector('.about-team--carousel .about-team__scroll-wrap');
	var el = document.getElementById('about-team-scroll');
	if (!wrap || !el) return;
	var btnLeft = wrap.querySelector('.about-team__arrow--left');
	var btnRight = wrap.querySelector('.about-team__arrow--right');
	function updateFade() {
		var scrollLeft = el.scrollLeft;
		var maxScroll = el.scrollWidth - el.clientWidth;
		wrap.classList.toggle('scrolled-start', scrollLeft > 10);
		wrap.classList.toggle('scrolled-end', maxScroll <= 1 || scrollLeft >= maxScroll - 10);
	}
	function scrollBy(direction) {
		var step = el.clientWidth * 0.8;
		el.scrollBy({ left: direction * step, behavior: 'smooth' });
	}
	if (btnLeft) btnLeft.addEventListener('click', function() { scrollBy(-1); });
	if (btnRight) btnRight.addEventListener('click', function() { scrollBy(1); });
	el.addEventListener('scroll', updateFade);
	updateFade();
})();
</script>

<?php
get_footer();
