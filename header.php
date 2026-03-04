<?php
/**
 * The header for the IseMoody theme.
 *
 * @package IseMoody
 */

if (!defined('ABSPATH')) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- SVG filters: liquid distortion, glow -->
<svg aria-hidden="true" style="position:absolute;width:0;height:0;">
	<defs>
		<filter id="liquid-distort" x="-20%" y="-20%" width="140%" height="140%">
			<feTurbulence type="fractalNoise" baseFrequency="0.02 0.04" numOctaves="3" result="noise" seed="1"/>
			<feDisplacementMap in="SourceGraphic" in2="noise" scale="8" xChannelSelector="R" yChannelSelector="G"/>
		</filter>
		<filter id="liquid-distort-strong" x="-20%" y="-20%" width="140%" height="140%">
			<feTurbulence type="fractalNoise" baseFrequency="0.03 0.05" numOctaves="4" result="noise" seed="2"/>
			<feDisplacementMap in="SourceGraphic" in2="noise" scale="15" xChannelSelector="R" yChannelSelector="G"/>
		</filter>
		<filter id="glow-soft" x="-50%" y="-50%" width="200%" height="200%">
			<feGaussianBlur stdDeviation="3" result="blur"/>
			<feMerge>
				<feMergeNode in="blur"/>
				<feMergeNode in="SourceGraphic"/>
			</feMerge>
		</filter>
	</defs>
</svg>

<?php if (is_front_page()): ?>
<div class="intro-preloader" id="preloader" aria-hidden="true">
	<div class="intro-preloader__bg"></div>
	<div class="intro-preloader__content">
		<div class="intro-preloader__butterfly" aria-hidden="true">
			<div class="butterfly__body"></div>
			<div class="butterfly__wings">
				<div class="butterfly__wing butterfly__wing--upper-left"></div>
				<div class="butterfly__wing butterfly__wing--lower-left"></div>
				<div class="butterfly__wing butterfly__wing--upper-right"></div>
				<div class="butterfly__wing butterfly__wing--lower-right"></div>
			</div>
		</div>
		<div class="intro-preloader__logo" id="preloader-logo">
			<?php if (file_exists(get_template_directory() . '/assets/images/logo.png')): ?>
				<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" class="site-logo__img" width="160" height="42" loading="eager">
			<?php
	else: ?>
				<span class="intro-preloader__brand"><?php echo esc_html(get_bloginfo('name')); ?></span>
			<?php
	endif; ?>
		</div>
		<div class="intro-preloader__line"></div>
		<div class="intro-preloader__tagline"><?php esc_html_e('one piece • one moment • one you', 'isemoody'); ?></div>
	</div>
</div>
<script>
(function(){
	var p=document.getElementById('preloader');
	if(!p)return;
	var reduced=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var minDuration=reduced?2200:3000;
	var maxDuration=reduced?4000:5000;
	var start=Date.now();
	var done=false;
	function hide(){
		if(done)return;
		done=true;
		var elapsed=Date.now()-start;
		var wait=Math.max(0,minDuration-elapsed);
		setTimeout(function(){p.classList.add('loaded');},wait);
	}
	if(document.readyState==='complete')hide();
	else window.addEventListener('load',hide);
	setTimeout(function(){if(!done)hide();},maxDuration);
})();
</script>
<?php
endif; ?>
<div class="scroll-progress" id="scroll-progress" aria-hidden="true"></div>
<div class="cursor-trail" id="cursor-trail" aria-hidden="true"></div>
<header class="site-header">
	<div class="site-header__inner">
		<a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" rel="home">
			<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" class="site-logo__img" width="140" height="36" loading="eager">
			<span class="site-logo__easter" id="logo-easter" aria-hidden="true"><?php esc_html_e('Handcrafted in Estonia', 'isemoody'); ?></span>
		</a>

		<div class="site-header__actions">
			<a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/')); ?>" class="header-cart" title="<?php esc_attr_e('View your shopping cart', 'isemoody'); ?>">
				<span class="header-cart__icon">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
						<line x1="3" y1="6" x2="21" y2="6"></line>
						<path d="M16 10a4 4 0 0 1-8 0"></path>
					</svg>
				</span>
				<?php if (function_exists('isemoody_header_cart_count'))
	isemoody_header_cart_count(); ?>
			</a>
		</div>

		<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle menu', 'isemoody'); ?>">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
				<line x1="3" y1="6" x2="21" y2="6"></line>
				<line x1="3" y1="12" x2="21" y2="12"></line>
				<line x1="3" y1="18" x2="21" y2="18"></line>
			</svg>
		</button>

		<nav id="primary-navigation" class="primary-navigation" aria-label="<?php esc_attr_e('Primary navigation', 'isemoody'); ?>">
			<?php
wp_nav_menu(
	array(
	'theme_location' => 'primary',
	'menu_class' => '',
	'container' => false,
	'fallback_cb' => 'isemoody_default_menu',
	'items_wrap' => '<ul>%3$s</ul>',
)
);
?>
		</nav>
	</div>
</header>

<main class="site-main">
