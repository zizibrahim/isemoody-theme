<?php
/**
 * Customizer control for Contact FAQ repeater.
 *
 * @package IseMoody
 */

if (!defined('ABSPATH')) {
	exit;
}

require_once ABSPATH . 'wp-includes/class-wp-customize-control.php';

/**
 * Contact FAQ repeater control.
 */
class WP_Customize_Contact_FAQ_Control extends WP_Customize_Control
{

	public $type = 'contact_faq';

	public function render_content()
	{
		$value = $this->value();
		if (!is_array($value)) {
			$value = array();
		}
		$defaults = array(
				array(
				'question' => __('How long does shipping take?', 'isemoody'),
				'answer' => __('We deliver from Spain. Standard shipping takes 5-7 business days within Europe.', 'isemoody'),
			),

				array(
				'question' => __('Where are your pieces made?', 'isemoody'),
				'answer' => __('Each piece is handcrafted in Morocco with care and attention to detail.', 'isemoody'),
			),
		);
		if (empty($value)) {
			$value = $defaults;
		}
?>
		<div class="isemoody-contact-faq-control">
			<?php if (!empty($this->label)): ?>
				<span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
			<?php
		endif; ?>
			<?php if (!empty($this->description)): ?>
				<span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
			<?php
		endif; ?>
			<div class="isemoody-contact-faq-items">
				<?php foreach ($value as $i => $item): ?>
					<div class="isemoody-contact-faq-item">
						<input type="text" class="isemoody-faq-question" placeholder="<?php esc_attr_e('Question', 'isemoody'); ?>" value="<?php echo esc_attr(isset($item['question']) ? $item['question'] : ''); ?>">
						<textarea class="isemoody-faq-answer" rows="2" placeholder="<?php esc_attr_e('Answer', 'isemoody'); ?>"><?php echo esc_textarea(isset($item['answer']) ? $item['answer'] : ''); ?></textarea>
					</div>
				<?php
		endforeach; ?>
			</div>
			<button type="button" class="button isemoody-add-faq"><?php esc_html_e('Add FAQ', 'isemoody'); ?></button>
			<input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr(wp_json_encode($value)); ?>">
		</div>
		<?php
	}
}
