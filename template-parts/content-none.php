<?php
/**
 * Template part for displaying a message when no posts are found.
 *
 * @package IseMoody
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="no-results">
	<h1 class="entry-title"><?php esc_html_e( 'Nothing Found', 'isemoody' ); ?></h1>
	<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for.', 'isemoody' ); ?></p>
</section>
