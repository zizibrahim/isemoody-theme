<?php
/**
 * The main template file.
 *
 * @package IseMoody
 */

get_header();
?>


	<?php
if (have_posts()) {
	while (have_posts()) {
		the_post();
		get_template_part('content', get_post_type());
	}
}
else {
	get_template_part('content', 'none');
}
?>

<?php
get_footer();