<?php
/**
 * One-time attribute seed script.
 * Run this ONCE by visiting: http://127.0.0.1:10004/?run_register_attributes=1
 * DELETE this file after running.
 */

// Guard: only run when triggered via the query param, never automatically.
if (!isset($_GET['run_register_attributes'])) {
    return;
}

// Must be inside WordPress.
if (!defined('ABSPATH')) {
    exit;
}

// Must have WooCommerce.
if (!function_exists('wc_create_attribute')) {
    wp_die('WooCommerce is not active.');
}

$attributes_to_create = array(
        array(
        'name' => 'Product Type',
        'slug' => 'product_type',
        'type' => 'select',
        'order_by' => 'menu_order',
        'has_archives' => false,
    ),
        array(
        'name' => 'Print Type',
        'slug' => 'print_type',
        'type' => 'select',
        'order_by' => 'menu_order',
        'has_archives' => false,
    ),
        array(
        'name' => 'Occasion',
        'slug' => 'occasion',
        'type' => 'select',
        'order_by' => 'menu_order',
        'has_archives' => false,
    ),
        array(
        'name' => 'Colour',
        'slug' => 'colour',
        'type' => 'select',
        'order_by' => 'menu_order',
        'has_archives' => false,
    ),
);

$results = array();

foreach ($attributes_to_create as $attr) {
    // Check if already exists (by slug: WooCommerce prepends 'pa_').
    $taxonomy = 'pa_' . $attr['slug'];
    if (taxonomy_exists($taxonomy)) {
        $results[] = '⚠️  ' . esc_html($attr['name']) . ' already exists — skipped.';
        continue;
    }

    $result = wc_create_attribute($attr);
    if (is_wp_error($result)) {
        $results[] = '❌ ' . esc_html($attr['name']) . ' — Error: ' . esc_html($result->get_error_message());
    }
    else {
        $results[] = '✅ ' . esc_html($attr['name']) . ' created (ID: ' . intval($result) . ')';
    }
}

echo '<html><body style="font-family:sans-serif;padding:40px;max-width:600px;margin:auto;">';
echo '<h2>Attribute Registration Results</h2>';
echo '<ul style="line-height:2;">';
foreach ($results as $line) {
    echo '<li>' . $line . '</li>';
}
echo '</ul>';
echo '<p style="color:#888;">You can now <strong>delete</strong> the file <code>register-attributes.php</code> from your theme directory.</p>';
echo '<p><a href="/wp-admin/edit.php?post_type=product&page=product_attributes">→ Go to WP Admin Attributes page</a></p>';
echo '</body></html>';
exit;
