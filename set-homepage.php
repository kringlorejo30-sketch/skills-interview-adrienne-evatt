<?php
/**
 * One-time setup: sets the Workshop page as the front page and updates site identity.
 * INSTRUCTIONS: Upload to public_html/adrienne/ → visit the URL while logged into WP admin → DELETE this file.
 */

require_once __DIR__ . '/wp-load.php';

if ( ! current_user_can( 'manage_options' ) ) {
	auth_redirect();
	exit;
}

// Update site identity
update_option( 'blogname', 'Adrienne Evatt Coaching' );
update_option( 'blogdescription', 'Build your amazing life, one beautiful day at a time.' );

// Find the workshop page by slug
$workshop = get_page_by_path( 'workshop' );

if ( ! $workshop ) {
	wp_die(
		'<p style="font-family:sans-serif;padding:40px;">Could not find a page with slug "workshop".<br>'
		. 'Make sure the workshop page exists in WordPress before running this script.<br><br>'
		. '<a href="' . esc_url( admin_url( 'edit.php?post_type=page' ) ) . '">→ View all pages</a></p>'
	);
}

// Set as static front page
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $workshop->ID );

echo '<div style="font-family:sans-serif;padding:40px;max-width:600px;">';
echo '<h2>✅ Setup Complete</h2>';
echo '<p><strong>Homepage</strong> set to: "' . esc_html( $workshop->post_title ) . '" (ID ' . intval( $workshop->ID ) . ')</p>';
echo '<p><strong>Site title</strong> updated to: Adrienne Evatt Coaching</p>';
echo '<p><strong>Tagline</strong> updated to: Build your amazing life, one beautiful day at a time.</p>';
echo '<p><a href="' . esc_url( home_url( '/' ) ) . '">→ View Homepage</a> &nbsp;|&nbsp; ';
echo '<a href="' . esc_url( admin_url( 'options-reading.php' ) ) . '">→ Verify in Settings → Reading</a></p>';
echo '<p style="color:red;font-weight:bold;">⚠️ Delete this file from your server now!<br>(public_html/adrienne/set-homepage.php)</p>';
echo '</div>';
