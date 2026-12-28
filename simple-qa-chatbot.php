<?php
/**
 * Plugin Name: Simple Q&A Chatbot
 * Description: A learning chatbot plugin, built version by version.
 * Version:     1.0.0
 * Author:      Your Name
 * License:     GPL-2.0-or-later
 * Text Domain: simple-qa-chatbot
 */

// Stop anyone from opening this file directly in the browser.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Constants: write once, use everywhere.
define( 'SQAC_VERSION', '1.0.0' );
define( 'SQAC_PATH', plugin_dir_path( __FILE__ ) ); // Server folder, for require.
define( 'SQAC_URL', plugin_dir_url( __FILE__ ) );   // Web address, for CSS and JS.

// Load the other files. They are almost empty in v1.
require_once SQAC_PATH . 'includes/class-database.php';
require_once SQAC_PATH . 'includes/class-admin.php';
require_once SQAC_PATH . 'includes/class-shortcode.php';
require_once SQAC_PATH . 'includes/class-ajax.php';

/* 1. Activation hook: runs ONCE, when you click "Activate". */
function sqac_activate() {
	add_option( 'sqac_installed_on', current_time( 'mysql' ) );
	sqac_create_tables();
}
register_activation_hook( __FILE__, 'sqac_activate' );

/* 2. Deactivation hook: runs ONCE, when you click "Deactivate". Keep the data here. */
function sqac_deactivate() {
	// Nothing to clean up yet.
}
register_deactivation_hook( __FILE__, 'sqac_deactivate' );

/* 3. Action: "at this moment, also DO this". */
function sqac_admin_notice() {
	$screen = get_current_screen();
	if ( $screen && 'plugins' === $screen->id ) {
		echo '<div class="notice notice-success"><p>Simple Q&amp;A Chatbot v1 is running.</p></div>';
	}
}
add_action( 'admin_notices', 'sqac_admin_notice' );

/* 4. Action on the public site: view the page source to see this comment. */
function sqac_footer_comment() {
	echo "<!-- Simple Q&A Chatbot is loaded -->\n";
}
add_action( 'wp_footer', 'sqac_footer_comment' );

/* 5. Filter: "take this value, CHANGE it, and give it back". */
function sqac_row_meta( $links, $file ) {
	if ( plugin_basename( __FILE__ ) === $file ) {
		$links[] = 'Learning version';
	}
	return $links; // A filter must always return.
}
add_filter( 'plugin_row_meta', 'sqac_row_meta', 10, 2 );
