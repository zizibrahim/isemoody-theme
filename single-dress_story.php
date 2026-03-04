<?php
/**
 * Template for displaying a single Dress Story.
 *
 * @package IseMoody
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="container dress-story-single">
	<?php
	while ( have_posts() ) {
		the_post();
		$image_id = get_post_thumbnail_id();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'dress-story-single__article' ); ?>>
			<header class="dress-story-single__header">
				<h1 class="dress-story-single__title"><?php the_title(); ?></h1>
			</header>
			<?php if ( $image_id ) : ?>
				<div class="dress-story-single__image">
					<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'dress-story-single__img' ) ); ?>
				</div>
			<?php endif; ?>
			<div class="dress-story-single__content entry-content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	}
	?>
</div>

<?php
get_footer();
