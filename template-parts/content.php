<?php
/**
 * Template part for displaying post content.
 *
 * @package IseMoody
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h1>' ); ?>
	</header>
	<div class="entry-content">
		<?php the_excerpt(); ?>
	</div>
</article>
