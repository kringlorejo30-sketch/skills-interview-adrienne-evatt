<?php
/**
 * One-time setup script: creates the Workshop Landing template directly in the WordPress DB.
 * INSTRUCTIONS: Upload to public_html/adrienne/ → visit the URL while logged into WP admin → DELETE this file.
 */

// Load WordPress
require_once __DIR__ . '/wp-load.php';

// Must be logged in as admin
if ( ! current_user_can( 'manage_options' ) ) {
	auth_redirect();
	exit;
}

// Read the template HTML from the theme directory
$template_file = get_template_directory() . '/templates/workshop-landing.html';

if ( ! file_exists( $template_file ) ) {
	wp_die( 'Template file not found at: ' . esc_html( $template_file ) . '<br>FTP may not have finished or went to the wrong path.' );
}

$content = file_get_contents( $template_file );

// Check if the template already exists in the DB
$existing = get_posts( array(
	'post_type'      => 'wp_template',
	'post_name__in'  => array( 'workshop-landing' ),
	'posts_per_page' => 1,
	'post_status'    => 'any',
) );

if ( ! empty( $existing ) ) {
	// Update existing
	$post_id = wp_update_post( array(
		'ID'           => $existing[0]->ID,
		'post_content' => $content,
		'post_title'   => 'Workshop Landing',
		'post_status'  => 'publish',
	) );
	$action = 'Updated';
} else {
	// Create new
	$post_id = wp_insert_post( array(
		'post_title'   => 'Workshop Landing',
		'post_name'    => 'workshop-landing',
		'post_type'    => 'wp_template',
		'post_status'  => 'publish',
		'post_content' => $content,
	) );
	$action = 'Created';
}

if ( is_wp_error( $post_id ) ) {
	wp_die( 'Error: ' . esc_html( $post_id->get_error_message() ) );
}

// Assign to the active theme
wp_set_post_terms( $post_id, get_stylesheet(), 'wp_theme' );

echo '<h2 style="font-family:sans-serif;padding:40px;">';
echo '✅ ' . esc_html( $action ) . ' Workshop Landing template (post ID ' . intval( $post_id ) . ').<br><br>';
echo '<a href="' . esc_url( admin_url( 'site-editor.php?path=/templates' ) ) . '">→ Open Site Editor Templates to verify</a><br><br>';
echo '<strong style="color:red;">⚠️ Delete this file from your server now! (public_html/adrienne/create-workshop-template.php)</strong>';
echo '</h2>';
