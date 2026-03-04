<?php
/**
 * The footer for the IseMoody theme.
 *
 * @package IseMoody
 */

if (!defined('ABSPATH')) {
	exit;
}
?>

	</main><!-- .site-main -->

	<?php
global $wp_query;
$is_le_page = isset($wp_query->query_vars['limited-edition']) || array_key_exists('limited-edition', (array)$wp_query->query_vars);
if (!$is_le_page): ?>
		<?php get_template_part('template-parts/newsletter-strip'); ?>
	<?php
endif; ?>

	<?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3') || is_active_sidebar('footer-4')): ?>
		<footer class="site-footer footer-visible">
			<div class="footer-widgets">
				<?php if (is_active_sidebar('footer-1')): ?>
					<?php dynamic_sidebar('footer-1'); ?>
				<?php
	endif; ?>
				<?php if (is_active_sidebar('footer-2')): ?>
					<?php dynamic_sidebar('footer-2'); ?>
				<?php
	endif; ?>
				<?php if (is_active_sidebar('footer-3')): ?>
					<?php dynamic_sidebar('footer-3'); ?>
				<?php
	endif; ?>
				<?php if (is_active_sidebar('footer-4')): ?>
					<?php dynamic_sidebar('footer-4'); ?>
				<?php
	endif; ?>
			</div>
		</footer>
	<?php
else:
	$footer_email = get_theme_mod('isemoody_contact_email', 'asmaezouggari08@gmail.com');
	$footer_facebook = get_theme_mod('isemoody_contact_facebook', 'https://web.facebook.com/ilona.abdulla');
	$footer_instagram = get_theme_mod('isemoody_contact_instagram', 'https://www.instagram.com/ilona_abdullaeva/');
?>
		<footer class="site-footer footer-visible">
			<div class="footer-widgets">
				<div class="footer-widget">
					<h3 class="footer-widget__title"><?php esc_html_e('ADDITIONAL INFO', 'isemoody'); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url(home_url('/terms/')); ?>"><?php esc_html_e('Terms of Purchase', 'isemoody'); ?></a></li>
						<li><a href="<?php echo esc_url(home_url('/privacy/')); ?>"><?php esc_html_e('Privacy Policy', 'isemoody'); ?></a></li>
					</ul>
				</div>
				<div class="footer-widget">
					<h3 class="footer-widget__title"><?php esc_html_e('CUSTOMER SERVICE', 'isemoody'); ?></h3>
					<ul>
						<li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact', 'isemoody'); ?></a></li>
						<li><a href="<?php echo esc_url(home_url('/garment-care/')); ?>"><?php esc_html_e('Garment Care', 'isemoody'); ?></a></li>
					</ul>
				</div>
				<div class="footer-widget">
					<h3 class="footer-widget__title"><?php esc_html_e('FOLLOW US', 'isemoody'); ?></h3>
					<div class="footer-follow__icons">
						<?php if ($footer_facebook): ?>
							<a href="<?php echo esc_url($footer_facebook); ?>" target="_blank" rel="noopener noreferrer" class="contact-follow__icon" aria-label="<?php esc_attr_e('Facebook', 'isemoody'); ?>">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
							</a>
						<?php
	endif; ?>
						<?php if ($footer_instagram): ?>
							<a href="<?php echo esc_url($footer_instagram); ?>" target="_blank" rel="noopener noreferrer" class="contact-follow__icon" aria-label="<?php esc_attr_e('Instagram', 'isemoody'); ?>">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
							</a>
						<?php
	endif; ?>
						<a href="mailto:<?php echo esc_attr($footer_email); ?>" class="contact-follow__icon" aria-label="<?php esc_attr_e('Email', 'isemoody'); ?>">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
						</a>
					</div>
				</div>
				<div class="footer-widget">
					<h3 class="footer-widget__title"><?php esc_html_e('CONTACT', 'isemoody'); ?></h3>
					<p><a href="mailto:<?php echo esc_attr($footer_email); ?>"><?php echo esc_html($footer_email); ?></a></p>
				</div>
			</div>
		</footer>
	<?php
endif; ?>

<?php wp_footer(); ?>
</body>
</html>
