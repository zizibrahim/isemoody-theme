<?php
/**
 * IseMoody Theme Functions and Definitions
 *
 * @package IseMoody
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
	exit;
}

define('ISEMOODY_VERSION', '1.0.0');

/**
 * Filter to fix Local WP Live Link URLs (Safe Version)
 * Replaces localhost:10004 with the current host only for specific media filters.
 */
function isemoody_fix_image_urls($url)
{
	if (empty($url) || !is_string($url))
		return $url;

	$current_host = $_SERVER['HTTP_HOST'] ?? '';
	if (strpos($current_host, 'localhost') === false && (strpos($url, 'localhost:10004') !== false || strpos($url, 'localhost') !== false)) {
		$url = str_replace('localhost:10004', $current_host, $url);
		$url = str_replace('localhost', $current_host, $url);
		if (is_ssl() && strpos($url, 'http://') === 0) {
			$url = str_replace('http://', 'https://', $url);
		}
	}
	return $url;
}

// Note: Low-level media filters like wp_get_attachment_url were removed here 
// as they conflict with Local WP's built-in Live Link serialization logic. 
// We handle URL fixing manually for specific custom fields instead.

/**
 * Theme Setup
 */
function isemoody_setup()
{
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
	add_theme_support('custom-logo', array(
		'height' => 100,
		'width' => 300,
		'flex-height' => true,
		'flex-width' => true,
	));
	add_theme_support('responsive-embeds');

	// WooCommerce support.
	add_theme_support('woocommerce');
	add_theme_support('wc-product-gallery-zoom');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');

	load_theme_textdomain('isemoody', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'isemoody_setup');

// Remove default WooCommerce tabs at the bottom, as we place them in the left gallery column
remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);

/**
 * Register Navigation Menus
 */
function isemoody_register_menus()
{
	register_nav_menus(array(
		'primary' => __('Primary Menu', 'isemoody'),
		'footer' => __('Footer Menu', 'isemoody'),
	));
}
add_action('after_setup_theme', 'isemoody_register_menus');

/**
 * Enqueue Scripts and Styles
 */
function isemoody_enqueue_assets()
{
	// Google Fonts: Cormorant Garamond (serif), DM Sans (sans-serif).
	wp_enqueue_style(
		'isemoody-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
		array(),
		null
	);

	// Use filemtime for cache busting during development so CSS changes appear immediately.
	$style_version = file_exists(get_stylesheet_directory() . '/style.css')
		? filemtime(get_stylesheet_directory() . '/style.css')
		: ISEMOODY_VERSION;
	// Load after WooCommerce so theme overrides apply (woocommerce-general is optional).
	$style_deps = array('isemoody-fonts');
	if (class_exists('WooCommerce') && wp_style_is('woocommerce-general', 'registered')) {
		$style_deps[] = 'woocommerce-general';
	}

	// Enqueue Theme Animations (filemtime for cache busting when editing).
	$animations_version = file_exists(get_template_directory() . '/animations.css')
		? filemtime(get_template_directory() . '/animations.css')
		: ISEMOODY_VERSION;
	wp_enqueue_style(
		'isemoody-animations',
		get_template_directory_uri() . '/animations.css',
		array(),
		$animations_version
	);
	// Add animations as a dependency for the main style.
	$style_deps[] = 'isemoody-animations';

	wp_enqueue_style(
		'isemoody-style',
		get_stylesheet_uri(),
		$style_deps,
		$style_version
	);

	$main_js_version = file_exists(get_template_directory() . '/assets/js/main.js')
		? filemtime(get_template_directory() . '/assets/js/main.js')
		: ISEMOODY_VERSION;
	wp_enqueue_script(
		'isemoody-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array('jquery'),
		$main_js_version,
		true
	);
	wp_localize_script('isemoody-main', 'isemoody_newsletter', array(
		'ajax_url' => admin_url('admin-ajax.php'),
	));
	if (is_front_page()) {
		wp_localize_script('isemoody-main', 'isemoody_testimonial', array(
			'ajax_url' => admin_url('admin-ajax.php'),
			'action' => 'isemoody_submit_testimonial',
		));
	}
	if (function_exists('is_shop') && (is_shop() || is_product_category())) {
		$price_bounds = function_exists('isemoody_shop_filter_price_bounds') ? isemoody_shop_filter_price_bounds() : array('min' => 0, 'max' => 0);
		wp_localize_script('isemoody-main', 'isemoody_shop_filters', array(
			'price_min' => (int)$price_bounds['min'],
			'price_max' => (int)$price_bounds['max'],
		));
	}

	// Cart page: extra CSS and quantity +/- script so cart works correctly.
	if (function_exists('is_cart') && is_cart()) {
		$cart_css = get_stylesheet_directory() . '/assets/css/cart.css';
		$cart_version = file_exists($cart_css) ? filemtime($cart_css) : ISEMOODY_VERSION;
		wp_enqueue_style(
			'isemoody-cart',
			get_stylesheet_directory_uri() . '/assets/css/cart.css',
			array('isemoody-style'),
			$cart_version
		);
		$cart_js = get_stylesheet_directory() . '/assets/js/cart-quantity.js';
		$cart_js_version = file_exists($cart_js) ? filemtime($cart_js) : ISEMOODY_VERSION;
		wp_enqueue_script(
			'isemoody-cart-quantity',
			get_stylesheet_directory_uri() . '/assets/js/cart-quantity.js',
			array(),
			$cart_js_version,
			true
		);
	}
	// Checkout page AND Order Received: extra CSS.
	if (function_exists('is_checkout') && (is_checkout() || is_order_received_page())) {
		$checkout_css = get_stylesheet_directory() . '/assets/css/checkout.css';
		$checkout_version = file_exists($checkout_css) ? filemtime($checkout_css) : ISEMOODY_VERSION;
		wp_enqueue_style(
			'isemoody-checkout',
			get_stylesheet_directory_uri() . '/assets/css/checkout.css',
			array('isemoody-style'),
			$checkout_version
		);

		// MODERN PAYMENT ASSETS
		$payment_css = get_stylesheet_directory() . '/assets/css/payment-modern.css';
		$payment_version = file_exists($payment_css) ? filemtime($payment_css) : ISEMOODY_VERSION;
		wp_enqueue_style(
			'isemoody-payment-modern',
			get_stylesheet_directory_uri() . '/assets/css/payment-modern.css',
			array('isemoody-checkout'),
			$payment_version
		);

		$checkout_js = get_stylesheet_directory() . '/assets/js/checkout-custom.js';
		$checkout_js_version = file_exists($checkout_js) ? filemtime($checkout_js) : ISEMOODY_VERSION;
		wp_enqueue_script(
			'isemoody-checkout',
			get_stylesheet_directory_uri() . '/assets/js/checkout-custom.js',
			array('jquery'),
			$checkout_js_version,
			true
		);

		$payment_js = get_stylesheet_directory() . '/assets/js/payment-modern.js';
		$payment_js_version = file_exists($payment_js) ? filemtime($payment_js) : ISEMOODY_VERSION;
		wp_enqueue_script(
			'isemoody-payment-modern-js',
			get_stylesheet_directory_uri() . '/assets/js/payment-modern.js',
			array('jquery'),
			$payment_js_version,
			true
		);
	}
	// SHOP MODERN ASSETS
	if (function_exists('is_shop') && (is_shop() || is_product_taxonomy())) {
		$shop_css = get_stylesheet_directory() . '/assets/css/shop-modern.css';
		$shop_version = file_exists($shop_css) ? filemtime($shop_css) : ISEMOODY_VERSION;
		wp_enqueue_style(
			'isemoody-shop-modern',
			get_stylesheet_directory_uri() . '/assets/css/shop-modern.css',
			array('isemoody-style'),
			time() . 'v2' // Force refresh
		);

		$shop_js = get_stylesheet_directory() . '/assets/js/shop-modern.js';
		$shop_version_js = file_exists($shop_js) ? filemtime($shop_js) : ISEMOODY_VERSION;
		wp_enqueue_script(
			'isemoody-shop-modern',
			get_stylesheet_directory_uri() . '/assets/js/shop-modern.js',
			array('jquery'),
			time() . 'v2', // Force refresh
			true
		);
	}

	// About & Contact page: Leaflet map (Morocco, Spain, Estonia).
	$is_map_page = is_page(array('about', 'about-us', 'About', 'About Us', 'contact', 'Contact', 'Contact Us'));
	if (!$is_map_page && is_page_template(array('page-about.php', 'page-contact.php'))) {
		$is_map_page = true;
	}
	if (!$is_map_page && isset($_SERVER['REQUEST_URI'])) {
		$request_uri = sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI']));
		$path = trim(strtok($request_uri, '?'), '/');
		$path = str_replace('\\', '/', $path);
		$map_paths = array('about', 'about-us', 'contact', 'contact-us');
		foreach ($map_paths as $m_path) {
			if ($path === $m_path || strpos($path, $m_path . '/') === 0) {
				$is_map_page = true;
				break;
			}
		}
	}
	if ($is_map_page) {
		wp_enqueue_style(
			'leaflet',
			'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.css',
			array(),
			'1.9.4'
		);
		wp_enqueue_script(
			'leaflet',
			'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.js',
			array(),
			'1.9.4',
			true
		);
		$about_map_css = get_template_directory() . '/assets/css/about-map.css';
		$about_map_css_version = file_exists($about_map_css) ? filemtime($about_map_css) : ISEMOODY_VERSION;
		wp_enqueue_style(
			'isemoody-about-map',
			get_template_directory_uri() . '/assets/css/about-map.css',
			array('isemoody-style', 'leaflet'),
			$about_map_css_version
		);
		$about_map_js = get_template_directory() . '/assets/js/about-map.js';
		$about_map_js_version = file_exists($about_map_js) ? filemtime($about_map_js) : ISEMOODY_VERSION;
		wp_enqueue_script(
			'isemoody-about-map',
			get_template_directory_uri() . '/assets/js/about-map.js',
			array('leaflet'),
			$about_map_js_version,
			true
		);
		wp_localize_script('isemoody-about-map', 'isemoody_about_map', array(
			'markers' => array(
					array(
					'lat' => 21.0079,
					'lng' => -10.9408,
					'label' => __('Mauritanie', 'isemoody'),
					'popup' => __('Where the tissue came from', 'isemoody'),
				),
					array(
					'lat' => 31.7917,
					'lng' => -7.0926,
					'label' => __('Morocco', 'isemoody'),
					'popup' => __('Where our items are handcrafted', 'isemoody'),
				),
					array(
					'lat' => 40.4168,
					'lng' => -3.7038,
					'label' => __('Spain', 'isemoody'),
					'popup' => __('Where items are delivered from', 'isemoody'),
				),
					array(
					'lat' => 58.5953,
					'lng' => 25.0136,
					'label' => __('Estonia', 'isemoody'),
					'popup' => __('Where Ilona is from', 'isemoody'),
				),
			),
		));
	}
}
add_action('wp_enqueue_scripts', 'isemoody_enqueue_assets');

/**
 * Register Widget Areas (Footer)
 */
function isemoody_widgets_init()
{
	register_sidebar(array(
		'name' => __('Footer Column 1', 'isemoody'),
		'id' => 'footer-1',
		'description' => __('Additional Info column', 'isemoody'),
		'before_widget' => '<div class="footer-widget">',
		'after_widget' => '</div>',
		'before_title' => '<h3 class="footer-widget__title">',
		'after_title' => '</h3>',
	));

	register_sidebar(array(
		'name' => __('Footer Column 2', 'isemoody'),
		'id' => 'footer-2',
		'description' => __('Customer Service column', 'isemoody'),
		'before_widget' => '<div class="footer-widget">',
		'after_widget' => '</div>',
		'before_title' => '<h3 class="footer-widget__title">',
		'after_title' => '</h3>',
	));

	register_sidebar(array(
		'name' => __('Footer Column 3', 'isemoody'),
		'id' => 'footer-3',
		'description' => __('Follow Us column', 'isemoody'),
		'before_widget' => '<div class="footer-widget">',
		'after_widget' => '</div>',
		'before_title' => '<h3 class="footer-widget__title">',
		'after_title' => '</h3>',
	));

	register_sidebar(array(
		'name' => __('Footer Column 4', 'isemoody'),
		'id' => 'footer-4',
		'description' => __('Contact column', 'isemoody'),
		'before_widget' => '<div class="footer-widget">',
		'after_widget' => '</div>',
		'before_title' => '<h3 class="footer-widget__title">',
		'after_title' => '</h3>',
	));
}
add_action('widgets_init', 'isemoody_widgets_init');

/**
 * Register Contact page theme mods in Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function isemoody_customize_register_contact($wp_customize)
{
	require_once get_template_directory() . '/inc/class-wp-customize-contact-faq-control.php';

	$wp_customize->add_section(
		'isemoody_contact',
		array(
		'title' => __('Contact Page', 'isemoody'),
		'priority' => 50,
	)
	);

	$wp_customize->add_setting(
		'isemoody_contact_hero_title',
		array(
		'default' => __('Contact Us', 'isemoody'),
		'sanitize_callback' => 'sanitize_text_field',
	)
	);
	$wp_customize->add_control(
		'isemoody_contact_hero_title',
		array(
		'label' => __('Hero Title', 'isemoody'),
		'section' => 'isemoody_contact',
		'type' => 'text',
	)
	);

	$wp_customize->add_setting(
		'isemoody_contact_hero_subtitle',
		array(
		'default' => __('Get in touch', 'isemoody'),
		'sanitize_callback' => 'sanitize_text_field',
	)
	);
	$wp_customize->add_control(
		'isemoody_contact_hero_subtitle',
		array(
		'label' => __('Hero Subtitle', 'isemoody'),
		'section' => 'isemoody_contact',
		'type' => 'text',
	)
	);

	$wp_customize->add_setting(
		'isemoody_contact_email',
		array(
		'default' => 'moody@isemoody.com',
		'sanitize_callback' => 'sanitize_email',
	)
	);
	$wp_customize->add_control(
		'isemoody_contact_email',
		array(
		'label' => __('Contact Form Email', 'isemoody'),
		'description' => __('Messages from the contact form will be sent here.', 'isemoody'),
		'section' => 'isemoody_contact',
		'type' => 'email',
	)
	);

	$wp_customize->add_setting(
		'isemoody_contact_facebook',
		array(
		'default' => 'https://web.facebook.com/ilona.abdulla',
		'sanitize_callback' => 'esc_url_raw',
	)
	);
	$wp_customize->add_control(
		'isemoody_contact_facebook',
		array(
		'label' => __('Facebook URL', 'isemoody'),
		'section' => 'isemoody_contact',
		'type' => 'url',
	)
	);

	$wp_customize->add_setting(
		'isemoody_contact_twitter',
		array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
	)
	);
	$wp_customize->add_control(
		'isemoody_contact_twitter',
		array(
		'label' => __('Twitter/X URL', 'isemoody'),
		'section' => 'isemoody_contact',
		'type' => 'url',
	)
	);

	$wp_customize->add_setting(
		'isemoody_contact_instagram',
		array(
		'default' => 'https://www.instagram.com/ilona_abdullaeva/',
		'sanitize_callback' => 'esc_url_raw',
	)
	);
	$wp_customize->add_control(
		'isemoody_contact_instagram',
		array(
		'label' => __('Instagram URL', 'isemoody'),
		'section' => 'isemoody_contact',
		'type' => 'url',
	)
	);

	$wp_customize->add_setting(
		'isemoody_contact_faq',
		array(
		'default' => array(),
		'sanitize_callback' => 'isemoody_sanitize_contact_faq',
	)
	);
	$wp_customize->add_control(
		new WP_Customize_Contact_FAQ_Control(
		$wp_customize,
		'isemoody_contact_faq',
		array(
		'label' => __('FAQ Items', 'isemoody'),
		'description' => __('Add question and answer pairs for the FAQ accordion. Leave question empty to remove.', 'isemoody'),
		'section' => 'isemoody_contact',
	)
		)
	);
}
add_action('customize_register', 'isemoody_customize_register_contact');

/**
 * Register Hero section theme mods in Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function isemoody_customize_register_hero($wp_customize)
{
	$wp_customize->add_section(
		'isemoody_hero',
		array(
		'title' => __('Hero Section', 'isemoody'),
		'priority' => 30,
		'description' => __('Manage the homepage hero content and background.', 'isemoody'),
	)
	);

	// Hero Title
	$wp_customize->add_setting(
		'isemoody_hero_title',
		array(
		'default' => __('The World First Online Collection of One-of-a-Kind Hand Print Dresses', 'isemoody'),
		'sanitize_callback' => 'sanitize_text_field',
	)
	);
	$wp_customize->add_control(
		'isemoody_hero_title',
		array(
		'label' => __('Hero Title', 'isemoody'),
		'section' => 'isemoody_hero',
		'type' => 'textarea',
	)
	);

	// Hero Subtitle
	$wp_customize->add_setting(
		'isemoody_hero_subtitle',
		array(
		'default' => __('directed and created by Ilona Abdullaeva', 'isemoody'),
		'sanitize_callback' => 'sanitize_text_field',
	)
	);
	$wp_customize->add_control(
		'isemoody_hero_subtitle',
		array(
		'label' => __('Hero Subtitle', 'isemoody'),
		'section' => 'isemoody_hero',
		'type' => 'text',
	)
	);

	// Hero Button Text
	$wp_customize->add_setting(
		'isemoody_hero_btn_text',
		array(
		'default' => __('SHOP NOW', 'isemoody'),
		'sanitize_callback' => 'sanitize_text_field',
	)
	);
	$wp_customize->add_control(
		'isemoody_hero_btn_text',
		array(
		'label' => __('Button Text', 'isemoody'),
		'section' => 'isemoody_hero',
		'type' => 'text',
	)
	);

	// Hero Button URL
	$wp_customize->add_setting(
		'isemoody_hero_btn_url',
		array(
		'default' => home_url('/shop/'),
		'sanitize_callback' => 'esc_url_raw',
	)
	);
	$wp_customize->add_control(
		'isemoody_hero_btn_url',
		array(
		'label' => __('Button URL', 'isemoody'),
		'section' => 'isemoody_hero',
		'type' => 'url',
	)
	);

	// Hero Background Image
	$wp_customize->add_setting(
		'isemoody_hero_image',
		array(
		'default' => get_template_directory_uri() . '/assets/images/hero.png',
		'sanitize_callback' => 'esc_url_raw',
	)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
		$wp_customize,
		'isemoody_hero_image',
		array(
		'label' => __('Background Image', 'isemoody'),
		'description' => __('Fallback image if video is not used or supported.', 'isemoody'),
		'section' => 'isemoody_hero',
	)
		)
	);

	// Hero Background Video URL
	$wp_customize->add_setting(
		'isemoody_hero_video_url',
		array(
		'default' => '',
		'sanitize_callback' => 'sanitize_text_field',
	)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
		$wp_customize,
		'isemoody_hero_video_url',
		array(
		'label' => __('Background Video', 'isemoody'),
		'description' => __('Upload an MP4 video or select from library for the hero background.', 'isemoody'),
		'section' => 'isemoody_hero',
		'mime_type' => 'video',
	)
		)
	);
}
add_action('customize_register', 'isemoody_customize_register_hero');

/**
 * Register About page theme mods in Customizer (map section title).
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function isemoody_customize_register_about($wp_customize)
{
	$wp_customize->add_section(
		'isemoody_about',
		array(
		'title' => __('About Page', 'isemoody'),
		'priority' => 45,
	)
	);
	$wp_customize->add_setting(
		'isemoody_about_map_title',
		array(
		'default' => __('Where We Create & Deliver', 'isemoody'),
		'sanitize_callback' => 'sanitize_text_field',
	)
	);
	$wp_customize->add_control(
		'isemoody_about_map_title',
		array(
		'label' => __('Map Section Title', 'isemoody'),
		'description' => __('Heading above the map (Morocco, Spain, Estonia).', 'isemoody'),
		'section' => 'isemoody_about',
		'type' => 'text',
	)
	);
}
add_action('customize_register', 'isemoody_customize_register_about');

/**
 * Sanitize contact FAQ theme mod.
 *
 * @param mixed $value Raw value (array or JSON string).
 * @return array Array of { question, answer } items.
 */
function isemoody_sanitize_contact_faq($value)
{
	if (is_array($value)) {
		$out = array();
		foreach ($value as $item) {
			$q = isset($item['question']) ? sanitize_text_field($item['question']) : '';
			$a = isset($item['answer']) ? wp_kses_post($item['answer']) : '';
			if ($q) {
				$out[] = array('question' => $q, 'answer' => $a);
			}
		}
		return $out;
	}
	if (is_string($value)) {
		$decoded = json_decode($value, true);
		if (is_array($decoded)) {
			return isemoody_sanitize_contact_faq($decoded);
		}
	}
	return array();
}

/**
 * Enqueue scripts for Contact FAQ Customizer control.
 */
function isemoody_contact_faq_control_scripts()
{
	$script = <<<'JS'






















































































(function() {
	var api = wp.customize;
	if (!api || !api.control) return;
	api.control('isemoody_contact_faq', function(control) {
		var container = control.container.find('.isemoody-contact-faq-control');
		if (!container.length) return;
		function collectFaq() {
			var out = [];
			container.find('.isemoody-contact-faq-item').each(function() {
				var q = jQuery(this).find('.isemoody-faq-question').val();
				var a = jQuery(this).find('.isemoody-faq-answer').val();
				if (q) out.push({ question: q, answer: a });
			});
			return out;
		}
		function updateSetting() {
			var data = collectFaq();
			var json = JSON.stringify(data);
			control.setting.set(json);
			container.find('input[data-customize-setting-link]').val(json);
		}
		container.on('change keyup', '.isemoody-faq-question, .isemoody-faq-answer', updateSetting);
		container.on('click', '.isemoody-add-faq', function() {
			var items = container.find('.isemoody-contact-faq-items');
			items.append('<div class="isemoody-contact-faq-item"><input type="text" class="isemoody-faq-question" placeholder="Question"><textarea class="isemoody-faq-answer" rows="2" placeholder="Answer"></textarea></div>');
			updateSetting();
		});
	});
})();
JS;
	wp_add_inline_script('customize-controls', $script);
}
add_action('customize_controls_enqueue_scripts', 'isemoody_contact_faq_control_scripts');



/**
 * Check if a product (by ID) is already in the cart.
 * Works for simple and variable products (cart stores parent product_id).
 *
 * @param int $product_id Product ID.
 * @return bool
 */
function isemoody_product_in_cart($product_id)
{
	if (!function_exists('WC') || !WC()->cart) {
		return false;
	}
	$product_ids = array_column(WC()->cart->get_cart(), 'product_id');
	return in_array((int)$product_id, array_map('intval', $product_ids), true);
}

/**
 * Customize WooCommerce Add to Cart button text.
 *
 * @param string $text Button text.
 * @return string
 */
function isemoody_add_to_cart_text($text)
{
	return __('ADD TO CART', 'isemoody');
}
add_filter('woocommerce_product_single_add_to_cart_text', 'isemoody_add_to_cart_text');

/**
 * On shop/archive: replace Add to cart button with "Already in cart" when product is in cart.
 *
 * @param string     $link    Add to cart link HTML.
 * @param WC_Product $product Product object.
 * @param array      $args    Button args.
 * @return string
 */
function isemoody_loop_add_to_cart_already_in_cart($link, $product, $args)
{
	if (!$product || !isemoody_product_in_cart($product->get_id())) {
		return $link;
	}
	return '<span class="already-in-cart-msg already-in-cart-msg--loop" role="status">' . esc_html__('Already in cart', 'isemoody') . '</span>';
}
add_filter('woocommerce_loop_add_to_cart_link', 'isemoody_loop_add_to_cart_already_in_cart', 10, 3);

/**
 * Customize WooCommerce product tab labels (Estonian).
 *
 * @param array $tabs Default tabs.
 * @return array
 */
function isemoody_product_tabs($tabs)
{
	if (isset($tabs['description'])) {
		$tabs['description']['title'] = __('DESCRIPTION', 'isemoody');
	}
	if (isset($tabs['additional_information'])) {
		$tabs['additional_information']['title'] = __('SIZE GUIDE', 'isemoody');
	}

	// Add Garment Care tab
	$tabs['garment_care'] = array(
		'title' => __('GARMENT CARE', 'isemoody'),
		'priority' => 50,
		'callback' => 'isemoody_garment_care_tab_content',
	);

	// Add Shipping & Returns tab
	$tabs['shipping_returns'] = array(
		'title' => __('SHIPPING & RETURNS', 'isemoody'),
		'priority' => 60,
		'callback' => 'isemoody_shipping_returns_tab_content',
	);

	// Add Craftsmanship tab
	$tabs['craftsmanship'] = array(
		'title' => __('CRAFTSMANSHIP', 'isemoody'),
		'priority' => 70,
		'callback' => 'isemoody_craftsmanship_tab_content',
	);

	// Remove reviews tab from single product page.
	unset($tabs['reviews']);
	return $tabs;
}
add_filter('woocommerce_product_tabs', 'isemoody_product_tabs');

/**
 * Remove default breadcrumb from hook (we output it in our template).
 */
function isemoody_remove_woocommerce_breadcrumb()
{
	remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
}
add_action('init', 'isemoody_remove_woocommerce_breadcrumb', 20);

/**
 * Resolve attribute taxonomy name: WooCommerce may use underscore or hyphen (e.g. pa_product_type vs pa_product-type), and color vs colour.
 * Returns the first registered taxonomy from the candidates, or null.
 *
 * @param string[] $candidates Taxonomy names to try (e.g. array('pa_product_type', 'pa_product-type')).
 * @return string|null
 */
function isemoody_shop_filter_resolve_taxonomy($candidates)
{
	foreach ((array)$candidates as $tax) {
		if (taxonomy_exists($tax)) {
			return $tax;
		}
	}
	return null;
}

/**
 * Shop filters: apply attribute filters and price range from GET to product query.
 * Params: filter_product_type, filter_print_type, filter_occasion, filter_color (comma-separated slugs), min_price, max_price.
 * Supports both underscore and hyphen taxonomy slugs (e.g. pa_product_type or pa_product-type) and pa_color or pa_colour.
 */
function isemoody_shop_filters_product_query($q, $query)
{
	if (!function_exists('is_shop') || (!is_shop() && !is_product_category())) {
		return;
	}
	$tax_filter_candidates = array(
		'filter_product_type' => array('pa_product_type', 'pa_product-type'),
		'filter_print_type' => array('pa_print_type', 'pa_print-type'),
		'filter_occasion' => array('pa_occasion'),
		'filter_color' => array('pa_color', 'pa_colour'),
	);
	$existing_tax = $q->get('tax_query');
	if (!is_array($existing_tax)) {
		$existing_tax = array();
	}
	$added = 0;
	foreach ($tax_filter_candidates as $param => $candidates) {
		$taxonomy = isemoody_shop_filter_resolve_taxonomy($candidates);
		if ($taxonomy === null) {
			continue;
		}
		$raw = isset($_GET[$param]) ? sanitize_text_field(wp_unslash($_GET[$param])) : '';
		if ($raw === '') {
			continue;
		}
		$slugs = array_map('trim', explode(',', $raw));
		$slugs = array_filter($slugs);
		if (empty($slugs)) {
			continue;
		}
		$existing_tax[] = array(
			'taxonomy' => $taxonomy,
			'field' => 'slug',
			'terms' => $slugs,
			'operator' => 'IN',
		);
		$added++;
	}
	if ($added > 0) {
		$q->set('tax_query', $existing_tax);
	}

	$min_price = isset($_GET['min_price']) ? absint(wp_unslash($_GET['min_price'])) : null;
	$max_price = isset($_GET['max_price']) ? absint(wp_unslash($_GET['max_price'])) : null;
	if ($min_price !== null || $max_price !== null) {
		$price_clauses = array();
		if ($min_price !== null && $min_price > 0) {
			$price_clauses[] = array(
				'key' => '_price',
				'value' => $min_price,
				'compare' => '>=',
				'type' => 'NUMERIC',
			);
		}
		if ($max_price !== null && $max_price > 0) {
			$price_clauses[] = array(
				'key' => '_price',
				'value' => $max_price,
				'compare' => '<=',
				'type' => 'NUMERIC',
			);
		}
		if (!empty($price_clauses)) {
			$existing_meta = $q->get('meta_query');
			if (!is_array($existing_meta)) {
				$existing_meta = array();
			}
			$price_meta = array_merge(array('relation' => 'AND'), $price_clauses);
			$existing_meta[] = $price_meta;
			$q->set('meta_query', $existing_meta);
		}
	}
}
add_action('woocommerce_product_query', 'isemoody_shop_filters_product_query', 20, 2);

/**
 * Get min and max price for current shop (for filter UI). Uses direct DB query.
 *
 * @return array{min: int, max: int}
 */
function isemoody_shop_filter_price_bounds()
{
	$min = 0;
	$max = 0;
	global $wpdb;
	$q = "SELECT MIN(CAST(meta_value AS UNSIGNED)) AS min_price, MAX(CAST(meta_value AS UNSIGNED)) AS max_price FROM {$wpdb->postmeta} m INNER JOIN {$wpdb->posts} p ON p.ID = m.post_id AND p.post_type = 'product' AND p.post_status = 'publish' WHERE meta_key = '_price' AND meta_value != ''";
	$row = $wpdb->get_row($q);
	if ($row && (int)$row->max_price > 0) {
		$min = (int)$row->min_price;
		$max = (int)$row->max_price;
	}
	return array('min' => $min, 'max' => $max);
}

/**
 * Get filter groups for shop (attribute taxonomies + terms). Used by archive-product.php.
 * Order: Product Type, Print Type, Occasion, Colour (swatch).
 * Supports both underscore and hyphen taxonomy slugs (e.g. pa_product_type or pa_product-type) and pa_color or pa_colour.
 *
 * @return array<int, array{param: string, label: string, taxonomy: string, type: string, terms: array, current: string[]}>
 */
function isemoody_shop_filter_groups()
{
	$groups = array(
			array(
			'param' => 'filter_product_type',
			'candidates' => array('pa_product_type', 'pa_product-type'),
			'label' => __('Product Type', 'isemoody'),
			'type' => 'checkbox',
		),
			array(
			'param' => 'filter_print_type',
			'candidates' => array('pa_print_type', 'pa_print-type'),
			'label' => __('Print Type', 'isemoody'),
			'type' => 'checkbox',
		),
			array(
			'param' => 'filter_occasion',
			'candidates' => array('pa_occasion'),
			'label' => __('Occasion', 'isemoody'),
			'type' => 'checkbox',
		),
			array(
			'param' => 'filter_color',
			'candidates' => array('pa_color', 'pa_colour'),
			'label' => __('Colour', 'isemoody'),
			'type' => 'swatch',
		),
	);
	$out = array();
	foreach ($groups as $g) {
		$taxonomy = isemoody_shop_filter_resolve_taxonomy($g['candidates']);
		if ($taxonomy === null) {
			continue;
		}
		$terms = get_terms(array(
			'taxonomy' => $taxonomy,
			'hide_empty' => false,
			'orderby' => 'name',
			'order' => 'ASC',
		));
		if (is_wp_error($terms) || empty($terms)) {
			continue;
		}
		$current = isset($_GET[$g['param']]) ? array_map('trim', explode(',', sanitize_text_field(wp_unslash($_GET[$g['param']])))) : array();
		$current = array_filter($current);
		$out[] = array(
			'param' => $g['param'],
			'label' => $g['label'],
			'taxonomy' => $taxonomy,
			'type' => $g['type'],
			'terms' => $terms,
			'current' => $current,
		);
	}
	return $out;
}

/**
 * Move cart notices to custom position (below cart header, custom styling).
 */
function isemoody_cart_notices_position()
{
	if (function_exists('is_cart') && is_cart()) {
		remove_action('woocommerce_before_cart', 'woocommerce_output_all_notices', 10);
	}
}
add_action('wp', 'isemoody_cart_notices_position', 5);

/**
 * Force Cart page template when viewing the cart.
 * Ensures our custom cart layout (breadcrumb, CART title, single card, ORDER SUMMARY, You may also like) always loads.
 *
 * @param string $template Template path.
 * @return string
 */
function isemoody_template_cart($template)
{
	if (function_exists('is_cart') && is_cart()) {
		$cart_template = get_template_directory() . '/page-cart.php';
		if (file_exists($cart_template)) {
			return $cart_template;
		}
	}
	return $template;
}
add_filter('template_include', 'isemoody_template_cart', 999);

/**
 * Force classic checkout so theme template (form-checkout.php) is used.
 * When the Checkout page uses the WooCommerce Checkout block, our custom layout is bypassed.
 * This replaces the block output with the classic shortcode so the theme's checkout design loads.
 *
 * @param string $block_content The block output.
 * @param array  $block        The block data.
 * @return string
 */
function isemoody_force_classic_checkout_block($block_content, $block)
{
	if (!isset($block['blockName']) || $block['blockName'] !== 'woocommerce/checkout') {
		return $block_content;
	}
	if (!function_exists('is_checkout') || !is_checkout() || !function_exists('do_shortcode')) {
		return $block_content;
	}
	return do_shortcode('[woocommerce_checkout]');
}
add_filter('render_block', 'isemoody_force_classic_checkout_block', 10, 2);

/**
 * Cart page value-prop icons (inline SVG).
 *
 * @return string SVG markup.
 */
function isemoody_cart_icon_check()
{
	return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';
}

function isemoody_cart_icon_delivery()
{
	return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>';
}

function isemoody_cart_icon_returns()
{
	return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>';
}

// Collections page template disabled - client has no collections yet.
// function isemoody_template_collections($template) { ... }
// add_filter('template_include', 'isemoody_template_collections', 999);

/**
 * Force About Us template for the About page.
 * Ensures the About page content displays even if the template wasn't manually selected.
 *
 * @param string $template The path to the template file.
 * @return string
 */
function isemoody_template_about($template)
{
	$use_about = false;

	if (is_page(array('about', 'about-us', 'About', 'About Us'))) {
		$use_about = true;
	}

	if (!$use_about) {
		$request_uri = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';
		$path = trim(strtok($request_uri, '?'), '/');
		if ($path === 'about' || $path === 'about-us' || strpos($path, 'about/') === 0 || strpos($path, 'about-us/') === 0) {
			$use_about = true;
		}
	}

	if ($use_about) {
		$about_template = get_template_directory() . '/page-about.php';
		if (file_exists($about_template)) {
			return $about_template;
		}
	}
	return $template;
}
add_filter('template_include', 'isemoody_template_about', 999);

/**
 * Force Contact Us template for the Contact page.
 *
 * @param string $template The path to the template file.
 * @return string
 */
function isemoody_template_contact($template)
{
	$use_contact = false;

	if (is_page(array('contact', 'contact-us', 'Contact', 'Contact Us'))) {
		$use_contact = true;
	}

	if (!$use_contact) {
		$request_uri = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';
		$path = trim(strtok($request_uri, '?'), '/');
		if ($path === 'contact' || $path === 'contact-us' || strpos($path, 'contact/') === 0 || strpos($path, 'contact-us/') === 0) {
			$use_contact = true;
		}
	}

	if ($use_contact) {
		$contact_template = get_template_directory() . '/page-contact.php';
		if (file_exists($contact_template)) {
			return $contact_template;
		}
	}
	return $template;
}
add_filter('template_include', 'isemoody_template_contact', 999);

/**
 * Add body class for Contact page so unified styling applies.
 *
 * @param array $classes Body classes.
 * @return array
 */
function isemoody_body_class_contact_page($classes)
{
	$template = '';
	if (is_page()) {
		$template = get_page_template_slug();
	}
	if ($template === 'page-contact.php' || (function_exists('isemoody_template_contact') && is_page(array('contact', 'contact-us')))) {
		$classes[] = 'contact-page';
	}
	return $classes;
}
add_filter('body_class', 'isemoody_body_class_contact_page');

/**
 * Handle contact form submission.
 */
function isemoody_handle_contact_form()
{
	if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['isemoody_contact_nonce']) || !isset($_POST['contact_name'])) {
		return;
	}

	$request_uri = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';
	$path = trim(strtok($request_uri, '?'), '/');
	$is_contact = is_page(array('contact', 'contact-us')) || $path === 'contact' || $path === 'contact-us';
	if (!$is_contact) {
		return;
	}

	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['isemoody_contact_nonce'])), 'isemoody_contact_form')) {
		set_transient('isemoody_contact_form_message', array('type' => 'error', 'text' => __('Security check failed. Please try again.', 'isemoody')), 45);
		wp_safe_redirect(wp_get_referer() ? wp_get_referer() : home_url('/contact/'));
		exit;
	}

	$name = sanitize_text_field(wp_unslash($_POST['contact_name'] ?? ''));
	$email = sanitize_email(wp_unslash($_POST['contact_email'] ?? ''));
	$message = isset($_POST['contact_message']) ? wp_kses_post(wp_unslash($_POST['contact_message'])) : '';

	if (empty($name) || empty($email) || !is_email($email) || empty($message)) {
		set_transient('isemoody_contact_form_message', array('type' => 'error', 'text' => __('Please fill in all fields correctly.', 'isemoody')), 45);
		wp_safe_redirect(wp_get_referer() ? wp_get_referer() : home_url('/contact/'));
		exit;
	}

	$to = get_theme_mod('isemoody_contact_email', 'asmaezouggari08@gmail.com');
	$subject = sprintf(__('Contact form message from %s', 'isemoody'), get_bloginfo('name'));
	$body = sprintf(
		"%s: %s\n%s: %s\n\n%s:\n%s",
		__('Name', 'isemoody'),
		$name,
		__('Email', 'isemoody'),
		$email,
		__('Message', 'isemoody'),
		$message
	);
	$headers = array('Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email);

	$sent = wp_mail($to, $subject, $body, $headers);

	if ($sent) {
		set_transient('isemoody_contact_form_message', array('type' => 'success', 'text' => __('Thank you! Your message has been sent.', 'isemoody')), 45);
	}
	else {
		set_transient('isemoody_contact_form_message', array('type' => 'error', 'text' => __('Something went wrong. Please try again later.', 'isemoody')), 45);
	}

	wp_safe_redirect(wp_get_referer() ? wp_get_referer() : home_url('/contact/'));
	exit;
}
add_action('template_redirect', 'isemoody_handle_contact_form', 5);

/**
 * Register Testimonials (reviews) custom post type.
 */
function isemoody_register_testimonial_cpt()
{
	register_post_type('isemoody_testimonial', array(
		'labels' => array(
			'name' => __('Testimonials', 'isemoody'),
			'singular_name' => __('Testimonial', 'isemoody'),
			'add_new' => __('Add testimonial', 'isemoody'),
			'add_new_item' => __('Add new testimonial', 'isemoody'),
			'edit_item' => __('Edit testimonial', 'isemoody'),
			'view_item' => __('View testimonial', 'isemoody'),
			'view_items' => __('View testimonials', 'isemoody'),
			'search_items' => __('Search testimonials', 'isemoody'),
			'not_found' => __('No testimonials found.', 'isemoody'),
			'not_found_in_trash' => __('No testimonials found in trash.', 'isemoody'),
		),
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true,
		'show_in_menu' => true,
		'menu_icon' => 'dashicons-testimonial',
		'menu_position' => 57,
		'supports' => array('title', 'editor', 'thumbnail'),
		'has_archive' => false,
		'rewrite' => array('slug' => 'customer-story'),
		'capability_type' => 'post',
		'map_meta_cap' => true,
	));

	// One-time flush so /customer-story/... URLs work (after enabling publicly_queryable + rewrite).
	if (get_option('isemoody_flush_testimonial_rewrite') !== 'done') {
		flush_rewrite_rules();
		update_option('isemoody_flush_testimonial_rewrite', 'done');
	}
}
add_action('init', 'isemoody_register_testimonial_cpt');

/**
 * Add meta box for testimonial customer name in admin.
 */
function isemoody_testimonial_meta_box()
{
	add_meta_box(
		'isemoody_testimonial_name',
		__('Customer name', 'isemoody'),
		'isemoody_testimonial_name_callback',
		'isemoody_testimonial',
		'normal'
	);
}
function isemoody_testimonial_name_callback($post)
{
	$name = get_post_meta($post->ID, '_testimonial_customer_name', true);
	wp_nonce_field('isemoody_testimonial_name', 'isemoody_testimonial_name_nonce');
	echo '<p><input type="text" name="testimonial_customer_name" value="' . esc_attr($name) . '" class="widefat" placeholder="' . esc_attr__('e.g. Maria K.', 'isemoody') . '"></p>';
	echo '<p class="description">' . esc_html__('Display name shown under the review. Featured image = customer avatar.', 'isemoody') . '</p>';
}
function isemoody_testimonial_save_meta($post_id)
{
	if (!isset($_POST['isemoody_testimonial_name_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['isemoody_testimonial_name_nonce'])), 'isemoody_testimonial_name')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}
	if (isset($_POST['testimonial_customer_name'])) {
		update_post_meta($post_id, '_testimonial_customer_name', sanitize_text_field(wp_unslash($_POST['testimonial_customer_name'])));
	}
}
add_action('add_meta_boxes', 'isemoody_testimonial_meta_box');
add_action('save_post_isemoody_testimonial', 'isemoody_testimonial_save_meta');

/**
 * Trim testimonial content to a short excerpt for the homepage cards.
 *
 * @param string $html Full content (may contain HTML).
 * @param int    $num_words Number of words to keep. Default 25.
 * @return string Plain text excerpt with ellipsis if truncated.
 */
function isemoody_testimonial_excerpt($html, $num_words = 25)
{
	$text = wp_strip_all_tags($html);
	$text = trim(preg_replace('/\s+/', ' ', $text));
	if (str_word_count($text) <= $num_words) {
		return $text;
	}
	$words = array_slice(preg_split('/\s+/', $text), 0, $num_words);
	return implode(' ', $words) . ' …';
}

/**
 * Handle testimonial (review) form submission from front page.
 */
function isemoody_handle_testimonial_form()
{
	if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['isemoody_testimonial_nonce']) || !isset($_POST['testimonial_name'])) {
		return;
	}
	if (!is_front_page()) {
		return;
	}
	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['isemoody_testimonial_nonce'])), 'isemoody_testimonial_form')) {
		set_transient('isemoody_testimonial_message', array('type' => 'error', 'text' => __('Security check failed. Please try again.', 'isemoody')), 45);
		wp_safe_redirect(home_url('/#testimonials'));
		exit;
	}
	$name = sanitize_text_field(wp_unslash($_POST['testimonial_name'] ?? ''));
	$text = isset($_POST['testimonial_text']) ? wp_kses_post(wp_unslash($_POST['testimonial_text'])) : '';
	if (empty($name) || empty(trim($text))) {
		set_transient('isemoody_testimonial_message', array('type' => 'error', 'text' => __('Please enter your name and review.', 'isemoody')), 45);
		wp_safe_redirect(home_url('/#testimonials'));
		exit;
	}
	$post_id = wp_insert_post(array(
		'post_type' => 'isemoody_testimonial',
		'post_status' => 'draft',
		'post_title' => sprintf(__('Review by %s', 'isemoody'), $name),
		'post_content' => $text,
		'post_author' => 1,
		'meta_input' => array(
			'_testimonial_customer_name' => $name,
		),
	), true);
	if (is_wp_error($post_id)) {
		set_transient('isemoody_testimonial_message', array('type' => 'error', 'text' => __('Your review could not be submitted. Please try again.', 'isemoody')), 45);
	}
	else {
		set_transient('isemoody_testimonial_message', array('type' => 'success', 'text' => __('Thank you for your review.', 'isemoody')), 45);
	}
	wp_safe_redirect(home_url('/#testimonials'));
	exit;
}
add_action('template_redirect', 'isemoody_handle_testimonial_form', 5);

/**
 * AJAX handler for testimonial form (no page refresh).
 */
function isemoody_ajax_submit_testimonial()
{
	if (!isset($_POST['isemoody_testimonial_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['isemoody_testimonial_nonce'])), 'isemoody_testimonial_form')) {
		wp_send_json_error(array('message' => __('Security check failed. Please try again.', 'isemoody')));
	}
	$name = sanitize_text_field(wp_unslash($_POST['testimonial_name'] ?? ''));
	$text = isset($_POST['testimonial_text']) ? wp_kses_post(wp_unslash($_POST['testimonial_text'])) : '';
	if (empty($name) || empty(trim($text))) {
		wp_send_json_error(array('message' => __('Please enter your name and review.', 'isemoody')));
	}
	$post_id = wp_insert_post(array(
		'post_type' => 'isemoody_testimonial',
		'post_status' => 'draft',
		'post_title' => sprintf(__('Review by %s', 'isemoody'), $name),
		'post_content' => $text,
		'post_author' => 1,
		'meta_input' => array('_testimonial_customer_name' => $name),
	), true);
	if (is_wp_error($post_id)) {
		wp_send_json_error(array('message' => __('Your review could not be submitted. Please try again.', 'isemoody')));
	}
	wp_send_json_success(array('message' => __('Thank you for your review.', 'isemoody')));
}
add_action('wp_ajax_isemoody_submit_testimonial', 'isemoody_ajax_submit_testimonial');
add_action('wp_ajax_nopriv_isemoody_submit_testimonial', 'isemoody_ajax_submit_testimonial');

/**
 * Handle newsletter signup: save subscriber email and send confirmation to each subscriber.
 * Emails are sent via WordPress wp_mail(). If confirmations are not received, use an SMTP plugin
 * (e.g. WP Mail SMTP, Post SMTP) and set the "From" address to match your domain or SMTP account.
 */
function isemoody_handle_newsletter_form()
{
	if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['isemoody_newsletter_nonce']) || !isset($_POST['newsletter_email'])) {
		return;
	}
	if (!is_front_page()) {
		return;
	}
	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['isemoody_newsletter_nonce'])), 'isemoody_newsletter')) {
		set_transient('isemoody_newsletter_message', array('type' => 'error', 'text' => __('Security check failed. Please try again.', 'isemoody')), 45);
		wp_safe_redirect(home_url('/'));
		exit;
	}
	$email = sanitize_email(wp_unslash($_POST['newsletter_email']));
	if (empty($email) || !is_email($email)) {
		set_transient('isemoody_newsletter_message', array('type' => 'error', 'text' => __('Please enter a valid email address.', 'isemoody')), 45);
		wp_safe_redirect(home_url('/'));
		exit;
	}
	$subscribers = get_option('isemoody_newsletter_subscribers', array());
	if (!is_array($subscribers)) {
		$subscribers = array();
	}
	$is_new = !in_array($email, $subscribers, true);
	if ($is_new) {
		$subscribers[] = $email;
		update_option('isemoody_newsletter_subscribers', $subscribers);
	}
	$admin_email = get_theme_mod('isemoody_contact_email', get_option('admin_email'));
	$from_email = is_email($admin_email) ? $admin_email : get_option('admin_email');
	$from_name = get_bloginfo('name');
	$subject = sprintf(__('You’re subscribed to %s', 'isemoody'), $from_name);
	$body = sprintf(
		__("Hello,\n\nThank you for subscribing to our newsletter. You’ll receive updates and news from us.\n\n— %s", 'isemoody'),
		$from_name
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'From: ' . $from_name . ' <' . $from_email . '>',
		'Reply-To: ' . $from_email,
	);
	$sent = wp_mail($email, $subject, $body, $headers);
	if ($sent) {
		set_transient('isemoody_newsletter_message', array('type' => 'success', 'text' => __('Thank you! Check your email to confirm your subscription.', 'isemoody')), 45);
	}
	else {
		if ($is_new) {
			$subscribers = array_diff($subscribers, array($email));
			update_option('isemoody_newsletter_subscribers', array_values($subscribers));
		}
		set_transient('isemoody_newsletter_message', array('type' => 'error', 'text' => __('Something went wrong. Please try again later.', 'isemoody')), 45);
	}
	// Notify site owner of every new signup (same headers as contact form)
	if ($is_new && $admin_email && is_email($admin_email)) {
		wp_mail(
			$admin_email,
			sprintf(__('[%s] New newsletter signup', 'isemoody'), get_bloginfo('name')),
			sprintf(__("New newsletter subscriber: %s\n\nTotal subscribers: %d", 'isemoody'), $email, count($subscribers)),
			array('Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email)
		);
	}
	wp_safe_redirect(home_url('/'));
	exit;
}
add_action('template_redirect', 'isemoody_handle_newsletter_form', 5);

/**
 * AJAX newsletter signup: no page refresh, return JSON. Also improves email deliverability with From header.
 */
function isemoody_ajax_newsletter_subscribe()
{
	check_ajax_referer('isemoody_newsletter', 'isemoody_newsletter_nonce');
	$email = isset($_POST['newsletter_email']) ? sanitize_email(wp_unslash($_POST['newsletter_email'])) : '';
	if (empty($email) || !is_email($email)) {
		wp_send_json_error(array('message' => __('Please enter a valid email address.', 'isemoody')));
	}
	$subscribers = get_option('isemoody_newsletter_subscribers', array());
	if (!is_array($subscribers)) {
		$subscribers = array();
	}
	$is_new = !in_array($email, $subscribers, true);
	if ($is_new) {
		$subscribers[] = $email;
		update_option('isemoody_newsletter_subscribers', $subscribers);
	}
	// Use same recipient as contact form (Appearance → Customize → Contact)
	$to_admin = get_theme_mod('isemoody_contact_email', get_option('admin_email'));
	if (empty($to_admin) || !is_email($to_admin)) {
		$to_admin = get_option('admin_email');
	}
	$from_email = $to_admin;
	$from_name = get_bloginfo('name');
	// Send notification to you FIRST (same headers as contact form so it should deliver)
	if ($is_new && $to_admin) {
		wp_mail(
			$to_admin,
			sprintf(__('[%s] New newsletter signup', 'isemoody'), get_bloginfo('name')),
			sprintf(__("New newsletter subscriber: %s\n\nTotal subscribers: %d", 'isemoody'), $email, count($subscribers)),
			array('Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email)
		);
	}
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'From: ' . $from_name . ' <' . $from_email . '>',
		'Reply-To: ' . $from_email,
		'X-Mailer: WordPress',
	);
	$headers = apply_filters('isemoody_newsletter_confirmation_headers', $headers, $email);
	$subject = sprintf(__('You’re subscribed to %s', 'isemoody'), $from_name);
	$body = sprintf(
		__("Hello,\n\nThank you for subscribing to our newsletter. You'll receive updates and news from us.\n\n— %s", 'isemoody'),
		$from_name
	);
	$body = apply_filters('isemoody_newsletter_confirmation_body', $body, $email);
	$sent = wp_mail($email, $subject, $body, $headers);
	if ($sent) {
		wp_send_json_success(array('message' => __('Thank you! Check your inbox for a confirmation from us.', 'isemoody')));
	}
	if ($is_new) {
		$subscribers = array_diff($subscribers, array($email));
		update_option('isemoody_newsletter_subscribers', array_values($subscribers));
	}
	wp_send_json_error(array('message' => __('Email could not be sent. Please try again later or contact us.', 'isemoody')));
}
add_action('wp_ajax_isemoody_newsletter_subscribe', 'isemoody_ajax_newsletter_subscribe');
add_action('wp_ajax_nopriv_isemoody_newsletter_subscribe', 'isemoody_ajax_newsletter_subscribe');

/**
 * Add product-grid class to shop product loop for consistent styling.
 *
 * @param string $html The loop start HTML.
 * @return string
 */
function isemoody_shop_product_loop_class($html)
{
	if (is_shop() || is_product_category() || is_product()) {
		$html = str_replace('class="products ', 'class="products product-grid ', $html);
	}
	return $html;
}
add_filter('woocommerce_product_loop_start', 'isemoody_shop_product_loop_class');

/**
 * Default menu fallback when no menu is assigned.
 *
 * @return void
 */
function isemoody_default_menu()
{
	$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
?>
	<ul>
		<li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('HOME', 'isemoody'); ?></a></li>
		<li><a href="<?php echo esc_url($shop_url); ?>"><?php esc_html_e('SHOP', 'isemoody'); ?></a></li>
		<!-- Collections removed: client has no collections yet -->
		<li><a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('ABOUT US', 'isemoody'); ?></a></li>
		<li><a href="https://isemoodysisterhood.sendsmaily.net/landing-pages/3ccd4288-3a69-4064-a545-8dbd4a5f5e52/html/" target="_blank" rel="noopener noreferrer"><?php esc_html_e('ISEMOODY SISTERHOOD', 'isemoody'); ?></a></li>
		<li><a href="<?php echo esc_url(home_url('/limited-edition/')); ?>"><?php esc_html_e('LIMITED EDITION', 'isemoody'); ?></a></li>
		<li><a href="<?php echo esc_url(home_url('/garment-care/')); ?>"><?php esc_html_e('GARMENT CARE', 'isemoody'); ?></a></li>
		<li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('CONTACT', 'isemoody'); ?></a></li>
	</ul>
	<?php
}

/**
 * Force all products to be sold individually.
 */
add_filter('woocommerce_is_sold_individually', '__return_true');
/**
 * Output the header cart count badge.
 *
 * @return void
 */
function isemoody_header_cart_count()
{
	if (!function_exists('WC')) {
		return;
	}
	$count = WC()->cart->get_cart_contents_count();
?>
	<span class="header-cart__count <?php echo $count > 0 ? 'has-items' : ''; ?>" id="header-cart-count">
		<?php echo esc_html($count); ?>
	</span>
<?php
}

/**
 * Reorder and refine checkout fields to match premium layout.
 *
 * @param array $fields Existing fields.
 * @return array
 */
function isemoody_reorder_checkout_fields($fields)
{
	// Move email to the top of billing
	if (isset($fields['billing']['billing_email'])) {
		$fields['billing']['billing_email']['priority'] = 1;
		$fields['billing']['billing_email']['class'] = array('form-row-wide', 'checkout-field--email');
		$fields['billing']['billing_email']['placeholder'] = __('Email Address', 'isemoody');
	}

	// Adjust other billing fields priorities and set clear placeholders (default labels/placeholders)
	if (isset($fields['billing']['billing_first_name'])) {
		$fields['billing']['billing_first_name']['priority'] = 10;
		$fields['billing']['billing_first_name']['placeholder'] = __('First name', 'woocommerce');
	}
	if (isset($fields['billing']['billing_last_name'])) {
		$fields['billing']['billing_last_name']['priority'] = 20;
		$fields['billing']['billing_last_name']['placeholder'] = __('Last name', 'woocommerce');
	}
	if (isset($fields['billing']['billing_address_1'])) {
		$fields['billing']['billing_address_1']['priority'] = 30;
		$fields['billing']['billing_address_1']['placeholder'] = __('Street address', 'woocommerce');
	}
	if (isset($fields['billing']['billing_address_2'])) {
		$fields['billing']['billing_address_2']['priority'] = 40;
		$fields['billing']['billing_address_2']['placeholder'] = __('Apartment, suite, unit, etc. (optional)', 'woocommerce');
	}
	if (isset($fields['billing']['billing_city'])) {
		$fields['billing']['billing_city']['priority'] = 50;
		$fields['billing']['billing_city']['placeholder'] = __('City', 'woocommerce');
	}
	if (isset($fields['billing']['billing_postcode'])) {
		$fields['billing']['billing_postcode']['priority'] = 60;
		$fields['billing']['billing_postcode']['placeholder'] = __('Postcode / ZIP', 'woocommerce');
	}
	if (isset($fields['billing']['billing_country'])) {
		$fields['billing']['billing_country']['priority'] = 70;
	}
	if (isset($fields['billing']['billing_phone'])) {
		$fields['billing']['billing_phone']['priority'] = 80;
		$fields['billing']['billing_phone']['placeholder'] = __('Phone', 'woocommerce');
	}

	return $fields;
}
add_filter('woocommerce_checkout_fields', 'isemoody_reorder_checkout_fields');

/**
 * Remove checkout fields we don't want (like order notes) to keep it boutique.
 */
function isemoody_remove_checkout_sections($fields)
{
	unset($fields['order']['order_comments']);
	return $fields;
}
add_filter('woocommerce_checkout_fields', 'isemoody_remove_checkout_sections');
add_filter('woocommerce_enable_order_notes_field', '__return_false');

/**
 * Move coupon to end of Order Summary (after totals table), matching reference layout.
 * Remove from default position (before checkout form) so it is not duplicated.
 */
function isemoody_checkout_coupon_after_order_summary()
{
	if (!function_exists('woocommerce_checkout_coupon_form')) {
		return;
	}
	remove_action('woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10);
	add_action('isemoody_after_checkout_review_table', 'isemoody_output_checkout_coupon_once', 10);
}

/**
 * Output coupon once, wrapped so we can hide any duplicate with CSS.
 */
function isemoody_output_checkout_coupon_once()
{
	echo '<div class="checkout-coupon-in-order-summary">';
	woocommerce_checkout_coupon_form();
	echo '</div>';
}
add_action('wp_loaded', 'isemoody_checkout_coupon_after_order_summary', 99);

/**
 * Remove payment from order review so we can place it in the left column.
 */
function isemoody_remove_payment_from_order_review()
{
	remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20);
}
add_action('woocommerce_init', 'isemoody_remove_payment_from_order_review');

/**
 * Add custom cart fragments for AJAX updates.
 *
 * @param array $fragments Existing fragments.
 * @return array
 */
function isemoody_cart_fragments($fragments)
{
	ob_start();
?>
	<span class="cart-page__main-total-amount" id="isemoody-cart-main-total"><?php wc_cart_totals_subtotal_html(); ?></span>
<?php
	$fragments['#isemoody-cart-main-total'] = ob_get_clean();

	// Header cart count fragment
	ob_start();
	isemoody_header_cart_count();
	$fragments['#header-cart-count'] = ob_get_clean();

	// Cart notice area fragment
	ob_start();
?>
	<div class="cart-page__notice-wrap woocommerce-notices-wrapper">
		<?php wc_print_notices(); ?>
	</div>
	<?php
	$fragments['.cart-page__notice-wrap'] = ob_get_clean();

	return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'isemoody_cart_fragments');
add_filter('woocommerce_update_order_review_fragments', 'isemoody_cart_fragments');


/**
 * Add Garment Care link to single product pages
 */
function isemoody_add_garment_care_link()
{
	echo '<div class="product-garment-care-link" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(0,0,0,0.05);">
            <a href="' . esc_url(home_url('/garment-care/')) . '" style="display: inline-flex; align-items: center; color: var(--color-shop-accent, #bfa068); font-size: 0.95rem; font-weight: 500; text-decoration: none; transition: opacity 0.3s;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;"><path d="M12 2v6M12 8l-6 6h12l-6-6zM6 14v8h12v-8"/></svg>
                ' . esc_html__('View Garment Care Guide', 'isemoody') . '
            </a>
          </div>';
}
add_action('woocommerce_single_product_summary', 'isemoody_add_garment_care_link', 35);


/**
 * Append Garment Care to the primary nav menu (if Custom Menu is used).
 */
function isemoody_add_garment_care_to_menu($items, $args)
{
	if ($args->theme_location == 'primary') {
		$items .= '<li><a href="' . esc_url(home_url('/garment-care/')) . '">' . esc_html__('GARMENT CARE', 'isemoody') . '</a></li>';
	}
	return $items;
}
add_filter('wp_nav_menu_items', 'isemoody_add_garment_care_to_menu', 10, 2);



add_action('init', 'isemoody_temp_create_page');
function isemoody_temp_create_page()
{
	if (!get_option('isemoody_garment_page_created_v2')) {
		$page = get_page_by_path('garment-care');
		if (!$page) {
			$post_id = wp_insert_post(array(
				'post_title' => 'Garment Care',
				'post_status' => 'publish',
				'post_type' => 'page',
				'post_name' => 'garment-care',
				'post_content' => ''
			));
			if (!is_wp_error($post_id)) {
				update_post_meta($post_id, '_wp_page_template', 'page-garment-care.php');
			}
		}
		else {
			update_post_meta($page->ID, '_wp_page_template', 'page-garment-care.php');
		}
		update_option('isemoody_garment_page_created_v2', 1);
	}
}

/**
 * ==============================================================================
 * Inline Product Story Fields (Right Column Layout)
 * ==============================================================================
 */

// 1. Add Custom Fields to Product Data 'General' Tab
function isemoody_add_product_story_fields()
{
	echo '<div class="options_group">';

	// Story Image
	woocommerce_wp_text_input(array(
		'id' => '_product_story_image',
		'label' => __('Product Story Image URL', 'isemoody'),
		'desc_tip' => 'true',
		'description' => __('Paste the URL of the image for the Meaning of This Dress section.', 'isemoody'),
	));

	// Story Text
	woocommerce_wp_textarea_input(array(
		'id' => '_product_story_text',
		'label' => __('Product Story Text', 'isemoody'),
		'desc_tip' => 'true',
		'description' => __('Enter the short backstory text for this product.', 'isemoody')
	));

	// Story Link
	woocommerce_wp_text_input(array(
		'id' => '_product_story_link',
		'label' => __('Product Story Button Link', 'isemoody'),
		'desc_tip' => 'true',
		'description' => __('Enter the URL where the "READ THE STORY" button should go.', 'isemoody')
	));

	echo '</div>';
}
add_action('woocommerce_product_options_general_product_data', 'isemoody_add_product_story_fields');

// 2. Save Custom Fields
function isemoody_save_product_story_fields($post_id)
{
	$story_image = isset($_POST['_product_story_image']) ? sanitize_text_field($_POST['_product_story_image']) : '';
	$story_text = isset($_POST['_product_story_text']) ? sanitize_textarea_field(wp_unslash($_POST['_product_story_text'])) : '';
	$story_link = isset($_POST['_product_story_link']) ? esc_url_raw($_POST['_product_story_link']) : '';

	update_post_meta($post_id, '_product_story_image', $story_image);
	update_post_meta($post_id, '_product_story_text', $story_text);
	update_post_meta($post_id, '_product_story_link', $story_link);
}
add_action('woocommerce_process_product_meta', 'isemoody_save_product_story_fields');

// 3. Display Custom Fields on Single Product Page (Inline Summary Section)
function isemoody_display_product_story()
{
	global $product;

	if (is_a($product, 'WC_Product')) {
		$post_id = $product->get_id();
	}
	elseif (is_product()) {
		$post_id = get_queried_object_id();
	}
	else {
		return;
	}

	$text = get_post_meta($post_id, '_product_story_text', true);
	$image_url = get_post_meta($post_id, '_product_story_image', true);

	$image_url = isemoody_fix_image_urls($image_url);

	// Fallback to the WooCommerce long description (content) if the custom field is empty
	if (empty($text)) {
		$post_obj = get_post($post_id);
		if ($post_obj && !empty($post_obj->post_content)) {
			$text = $post_obj->post_content; // Allow content with tags
		}
	}

	// Provide a beautiful placeholder if both custom field and content are empty
	if (empty(trim($text))) {
		$text = "Every piece in our collection carries a unique story. <strong>Handcrafted</strong> with meticulous attention to detail, this garment is a testament to <strong>timeless elegance</strong> and sustainable <strong>craftsmanship</strong>. Discover the inspiration woven into its very fabric.";
	}

?>
	<div class="product-story-inline">
		<?php if ($image_url): ?>
			<div class="product-story-inline__image">
				<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($product->get_name()); ?>">
			</div>
		<?php
	endif; ?>
		<div class="product-story-inline__body">
			<p><?php echo wp_kses_post(nl2br($text)); ?></p>
		</div>
	</div>
<?php
}
// Note: Hook removed here, will be called directly or via specific action in template

// 4. Product Accordion Script (Converts WooCommerce Tabs to Accordion)
function isemoody_product_accordion_js()
{
	if (!is_product())
		return;
?>
    <script>
    jQuery(document).ready(function($) {
        // Find each tab and its panel
        $('.product-accordion-wrapper .wc-tabs li a').each(function() {
            var $tabLink = $(this);
            var targetPanelId = $tabLink.attr('href');
            var tabText = $tabLink.text().toLowerCase();
            tabText = tabText.charAt(0).toUpperCase() + tabText.slice(1);
            
            // Create toggle button
            var $toggleBtn = $('<button class="isemoody-accordion-toggle"></button>').text(tabText);
            
            // Insert toggle button right before its panel
            $(targetPanelId).before($toggleBtn).hide(); // Force hide immediately
            
            // Bind click event
            $toggleBtn.on('click', function(e) {
                e.preventDefault();
                $(this).toggleClass('active');
                $(targetPanelId).stop().slideToggle(300);
            });
        });

        // Remove WooCommerce default active states to ensure all are closed
        setTimeout(function() {
            $('.wc-tabs li').removeClass('active');
            $('.woocommerce-Tabs-panel').hide();
            $('.isemoody-accordion-toggle').removeClass('active');
        }, 10);
    });
    </script>
    <?php
}
add_action('wp_footer', 'isemoody_product_accordion_js', 99);

/**
 * Content for the custom product tabs.
 */
function isemoody_garment_care_tab_content()
{
	echo '<p>' . esc_html__('Each piece is meticulously hand-dyed using traditional silk techniques. To preserve the vibrant colors and delicate nature of the silk, we recommend:', 'isemoody') . '</p>';
	echo '<ul>
            <li>' . esc_html__('Hand wash only in cold water with mild silk detergent.', 'isemoody') . '</li>
            <li>' . esc_html__('Do not bleach or tumble dry.', 'isemoody') . '</li>
            <li>' . esc_html__('Iron on low heat while slightly damp.', 'isemoody') . '</li>
            <li>' . esc_html__('Store away from direct sunlight to maintain the unique hues.', 'isemoody') . '</li>
          </ul>';
}

function isemoody_shipping_returns_tab_content()
{
	echo '<p>' . esc_html__('We take great care in packaging our one-of-a-kind silk pieces for their journey to you.', 'isemoody') . '</p>';
	echo '<ul>
            <li><strong>' . esc_html__('Shipping & Duties:', 'isemoody') . '</strong> ' . esc_html__('We ship free worldwide.', 'isemoody') . '</li>
            <li><strong>' . esc_html__('Delivery Times:', 'isemoody') . '</strong> ' . esc_html__('Delivery times are calculated at checkout based on your location.', 'isemoody') . '</li>
            <li><strong>' . esc_html__('Customs & Import Taxes:', 'isemoody') . '</strong> ' . esc_html__('Any customs duties or import taxes are the responsibility of the buyer, as these are determined by the destination country.', 'isemoody') . '</li>
            <li><strong>' . esc_html__('Returns:', 'isemoody') . '</strong> ' . esc_html__('Due to the unique, hand-dyed nature of our products, we offer returns within 14 days of delivery provided the piece is in its original, unworn condition.', 'isemoody') . '</li>
          </ul>';
}

function isemoody_craftsmanship_tab_content()
{
	echo '<p>' . esc_html__('Handmade with soul in Morocco, our garments represent a bridge between ancient tradition and modern elegance. Every pattern is born from a single moment of inspiration, ensuring no two pieces are ever truly identical.', 'isemoody') . '</p>';
}

/**
 * Customizer: Craftsmanship Gallery images (up to 8)
 * Appearance → Customize → About Page: Craftsmanship Gallery
 */
function isemoody_craftsmanship_gallery_customizer($wp_customize)
{
	$wp_customize->add_section('isemoody_craft_gallery', array(
		'title' => __('About Page: Craftsmanship Gallery', 'isemoody'),
		'priority' => 160,
	));

	for ($i = 1; $i <= 8; $i++) {
		$wp_customize->add_setting('isemoody_craft_gallery_' . $i, array(
			'default' => '',
			'sanitize_callback' => 'esc_url_raw',
		));

		$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'isemoody_craft_gallery_ctrl_' . $i, array(
			'label' => sprintf(__('Gallery Image %d', 'isemoody'), $i),
			'section' => 'isemoody_craft_gallery',
			'settings' => 'isemoody_craft_gallery_' . $i,
		)));
	}
}
add_action('customize_register', 'isemoody_craftsmanship_gallery_customizer');

/**
 * Customizer: Mobile Hero Images (Home, Shop, Garment Care)
 * Appearance → Customize → Hero: Mobile Images
 */
function isemoody_mobile_hero_customizer($wp_customize)
{
	$wp_customize->add_section('isemoody_mobile_hero', array(
		'title' => __('Hero: Mobile Images', 'isemoody'),
		'priority' => 30,
	));

	// Home page mobile hero image
	$wp_customize->add_setting('isemoody_hero_image_mobile', array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
	));
	$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'isemoody_hero_image_mobile_ctrl', array(
		'label' => __('Home Page – Mobile Hero Image', 'isemoody'),
		'description' => __('Portrait image for phones (≤ 768px). Recommended: 750 × 1100 px, JPEG/WebP.', 'isemoody'),
		'section' => 'isemoody_mobile_hero',
		'settings' => 'isemoody_hero_image_mobile',
	)));

	// Shop page mobile hero image
	$wp_customize->add_setting('isemoody_shop_hero_image_mobile', array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
	));
	$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'isemoody_shop_hero_image_mobile_ctrl', array(
		'label' => __('Shop Page – Mobile Hero Image', 'isemoody'),
		'description' => __('Portrait image for phones (≤ 768px). Recommended: 750 × 500 px, JPEG/WebP.', 'isemoody'),
		'section' => 'isemoody_mobile_hero',
		'settings' => 'isemoody_shop_hero_image_mobile',
	)));

	// Garment Care page mobile hero image
	$wp_customize->add_setting('isemoody_garment_hero_image_mobile', array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
	));
	$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'isemoody_garment_hero_image_mobile_ctrl', array(
		'label' => __('Garment Care Page – Mobile Hero Image', 'isemoody'),
		'description' => __('Portrait image for phones (≤ 768px). Recommended: 750 × 500 px, JPEG/WebP.', 'isemoody'),
		'section' => 'isemoody_mobile_hero',
		'settings' => 'isemoody_garment_hero_image_mobile',
	)));
}
add_action('customize_register', 'isemoody_mobile_hero_customizer');
