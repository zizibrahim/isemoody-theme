<?php
/**
 * Template part: Newsletter signup strip (used in footer on all pages).
 *
 * @package IseMoody
 */

if (!defined('ABSPATH')) {
	exit;
}

$newsletter_message = get_transient('isemoody_newsletter_message');
if ($newsletter_message) {
	delete_transient('isemoody_newsletter_message');
}
?>
<section class="newsletter-strip">
	<div class="container">
		<div class="newsletter-strip__inner">
		<div class="newsletter-strip__header">
				<h2 class="newsletter-strip__title text-gradient" data-scramble-on-scroll><?php esc_html_e('NEWSLETTER', 'isemoody'); ?></h2>
				<p class="newsletter-strip__tagline"><?php esc_html_e('Join our private circle for early access, exclusive releases, and handcrafted stories. Every Friday, one subscriber receives one of our pieces — on us.', 'isemoody'); ?></p>
				<p class="newsletter-strip__benefit"><?php esc_html_e('🎁 Every Friday — one subscriber wins a free piece.', 'isemoody'); ?></p>
			</div>
			<div class="newsletter-strip__form-block">
				<div id="newsletter-message" class="newsletter-strip__message-wrap" role="status" aria-live="polite">
					<?php if (!empty($newsletter_message)): ?>
						<p class="newsletter-strip__message newsletter-strip__message--<?php echo esc_attr($newsletter_message['type']); ?>"><?php echo esc_html($newsletter_message['text']); ?></p>
					<?php
endif; ?>
				</div>
				<form class="newsletter-form" action="<?php echo esc_url(home_url('/')); ?>" method="post">
					<?php wp_nonce_field('isemoody_newsletter', 'isemoody_newsletter_nonce'); ?>
					<input type="email" name="newsletter_email" placeholder="<?php esc_attr_e('Your email address', 'isemoody'); ?>" required>
					<button type="submit" class="btn-ripple magnetic-btn liquid-fill-btn"><?php esc_html_e('Join the Private List', 'isemoody'); ?></button>
				</form>
			</div>
		</div>
	</div>
</section>
