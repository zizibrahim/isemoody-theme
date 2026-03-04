<?php
/**
 * Template Name: Contact Us
 * The template for displaying the Contact Us page.
 *
 * @package IseMoody
 */

defined('ABSPATH') || exit;

get_header();
?>


	<?php
$contact_email = get_theme_mod('isemoody_contact_email', 'asmaezouggari08@gmail.com');
$contact_facebook = get_theme_mod('isemoody_contact_facebook', 'https://www.facebook.com/IseMoody/');
$contact_twitter = get_theme_mod('isemoody_contact_twitter', '');
$contact_instagram = get_theme_mod('isemoody_contact_instagram', 'https://www.instagram.com/isemoody_sisterhood');
$contact_pinterest = get_theme_mod('isemoody_contact_pinterest', 'https://pin.it/LP47CQqUt');

$morocco_flag_src = get_template_directory_uri() . '/assets/images/morocco-flag.png';
$spain_flag_src = get_template_directory_uri() . '/assets/images/spain-flag.png';
$morocco_flag_path = get_template_directory() . '/assets/images/morocco-flag.png';
$spain_flag_path = get_template_directory() . '/assets/images/spain-flag.png';
$estonia_flag_src = get_template_directory_uri() . '/assets/images/estonia-flag.png';
$estonia_flag_path = get_template_directory() . '/assets/images/estonia-flag.png';

$icon_facebook_src = get_template_directory_uri() . '/assets/images/facebook-icon.png';
$icon_instagram_src = get_template_directory_uri() . '/assets/images/instagram-icon.png';
$icon_email_src = get_template_directory_uri() . '/assets/images/email-icon.png';
$icon_facebook_path = get_template_directory() . '/assets/images/facebook-icon.png';
$icon_instagram_path = get_template_directory() . '/assets/images/instagram-icon.png';
$icon_email_path = get_template_directory() . '/assets/images/email-icon.png';

$contact_faq = get_theme_mod('isemoody_contact_faq', array());
if (is_string($contact_faq)) {
	$decoded = json_decode($contact_faq, true);
	$contact_faq = is_array($decoded) ? $decoded : array();
}
if (empty($contact_faq)) {
	$contact_faq = array(
			array(
			'question' => __('How long does shipping take?', 'isemoody'),
			'answer' => __('We deliver from Spain. Standard shipping takes 5-7 business days within Europe.', 'isemoody'),
		),

			array(
			'question' => __('Where are your pieces made?', 'isemoody'),
			'answer' => __('Each piece is handcrafted in Morocco with care and attention to detail.', 'isemoody'),
		),
	);
}

$form_message = get_transient('isemoody_contact_form_message');
if ($form_message) {
	delete_transient('isemoody_contact_form_message');
}
?>

	<section class="contact-form-section">
		<div class="container">
			<h2 class="contact-form-section__title animate-on-scroll reveal-blur"><?php esc_html_e('CONTACT FORM', 'isemoody'); ?></h2>
			<div class="contact-form-section__grid">
				<div class="contact-form__wrapper animate-on-scroll reveal-left">
					<?php if ($form_message): ?>
						<div class="contact-form__message <?php echo esc_attr($form_message['type']); ?>">
							<?php echo esc_html($form_message['text']); ?>
						</div>
					<?php
endif; ?>
					<form class="contact-form" method="post" action="">
						<?php wp_nonce_field('isemoody_contact_form', 'isemoody_contact_nonce'); ?>
						<p class="contact-form__field">
							<label for="contact-name"><?php esc_html_e('Name', 'isemoody'); ?></label>
							<input type="text" id="contact-name" name="contact_name" required placeholder="<?php esc_attr_e('Name', 'isemoody'); ?>">
						</p>
						<p class="contact-form__field">
							<label for="contact-email"><?php esc_html_e('Email', 'isemoody'); ?></label>
							<input type="email" id="contact-email" name="contact_email" required placeholder="<?php esc_attr_e('Email', 'isemoody'); ?>">
						</p>
						<p class="contact-form__field">
							<label for="contact-message"><?php esc_html_e('Message', 'isemoody'); ?></label>
							<textarea id="contact-message" name="contact_message" rows="5" required placeholder="<?php esc_attr_e('Message', 'isemoody'); ?>"></textarea>
						</p>
						<p class="contact-form__submit">
							<button type="submit" class="btn-ripple magnetic-btn"><?php esc_html_e('SEND MESSAGE', 'isemoody'); ?></button>
						</p>
					</form>
				</div>
				<div class="contact-info__wrapper animate-on-scroll reveal-right">
					<div class="about-map-wrapper animate-on-scroll reveal-up" style="max-width: 100%; margin-bottom: 2rem;">
						<div id="contact-map" class="about-map" style="height: 400px;" role="img" aria-label="<?php echo esc_attr(__('Map showing Morocco where items are handcrafted, Spain where items are delivered, and Estonia where Ilona is from', 'isemoody')); ?>"></div>
					</div>

					<div class="about-map-messages" style="grid-template-columns: 1fr; gap: 0.75rem; margin-bottom: 2rem; max-width: 100%;" role="region" aria-label="<?php esc_attr_e('Where we create and deliver', 'isemoody'); ?>">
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

					<div class="contact-info-box contact-info-box--stagger contact-info-box--centered" data-stagger="3">
						<div class="contact-info-box__text">
							<div class="contact-info-box__socials">
								<?php if ($contact_facebook): ?>
									<a href="<?php echo esc_url($contact_facebook); ?>" target="_blank" rel="noopener noreferrer" class="contact-social-icon" aria-label="<?php esc_attr_e('Facebook', 'isemoody'); ?>">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
									</a>
								<?php
endif; ?>

								<?php if ($contact_twitter): ?>
									<a href="<?php echo esc_url($contact_twitter); ?>" target="_blank" rel="noopener noreferrer" class="contact-social-icon" aria-label="<?php esc_attr_e('Twitter', 'isemoody'); ?>">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
									</a>
								<?php
endif; ?>

								<?php if ($contact_instagram): ?>
									<a href="<?php echo esc_url($contact_instagram); ?>" target="_blank" rel="noopener noreferrer" class="contact-social-icon" aria-label="<?php esc_attr_e('Instagram', 'isemoody'); ?>">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
									</a>
								<?php
endif; ?>

								<a href="mailto:<?php echo esc_attr($contact_email); ?>" class="contact-social-icon" aria-label="<?php esc_attr_e('Email', 'isemoody'); ?>">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
								</a>

								<?php if ($contact_pinterest): ?>
									<a href="<?php echo esc_url($contact_pinterest); ?>" target="_blank" rel="noopener noreferrer" class="contact-social-icon" aria-label="<?php esc_attr_e('Pinterest', 'isemoody'); ?>">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.367 18.624 0 12.017 0z"/></svg>
									</a>
								<?php
endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


	<section class="contact-faq">
		<div class="container">
			<h2 class="contact-faq__title animate-on-scroll reveal-blur"><?php esc_html_e('FREQUENTLY ASKED QUESTIONS', 'isemoody'); ?></h2>
			<div class="contact-faq__list animate-on-scroll reveal-up">
				<?php foreach ($contact_faq as $index => $faq): ?>
					<?php
	$q = isset($faq['question']) ? $faq['question'] : '';
	$a = isset($faq['answer']) ? $faq['answer'] : '';
	if (!$q) {
		continue;
	}
?>
					<details class="contact-faq__item">
						<summary class="contact-faq__question">
							<span class="contact-faq__question-text"><?php echo esc_html($q); ?></span>
							<span class="contact-faq__chevron" aria-hidden="true">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
							</span>
						</summary>
						<div class="contact-faq__answer">
							<div class="contact-faq__answer-inner"><?php echo wp_kses_post(wpautop($a)); ?></div>
						</div>
					</details>
				<?php
endforeach; ?>
			</div>
		</div>
	</section>


<?php
get_footer();
