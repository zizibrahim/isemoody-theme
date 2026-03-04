<?php
/**
 * Template for About Us page when slug is "about-us".
 * Loads page-about.php to avoid duplication.
 *
 * @package IseMoody
 */

defined( 'ABSPATH' ) || exit;

load_template( get_template_directory() . '/page-about.php', true );
