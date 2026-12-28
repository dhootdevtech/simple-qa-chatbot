<?php
// Admin panel: menu (v2), question form (v3), chat logs (v7).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Step 1: add "Chatbot" to the left menu.
function sqac_add_menu() {
	add_menu_page(
		'Simple Q&A Chatbot',  // Browser tab title.
		'Chatbot',             // Menu label.
		'manage_options',      // Who can see it: administrators.
		'sqac-chatbot',        // Unique page slug.
		'sqac_render_page',    // Function that prints the page.
		'dashicons-format-chat',
		26                     // Position in the menu.
	);
}
add_action( 'admin_menu', 'sqac_add_menu' );

// Step 2: print the page.
function sqac_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap sqac-wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<p>Installed on: <?php echo esc_html( get_option( 'sqac_installed_on' ) ); ?></p>
		<p>In version 3 you will add questions and answers here.</p>
	</div>
	<?php
}

// Step 3: load our CSS only on our own page.
function sqac_admin_assets( $hook ) {
	if ( 'toplevel_page_sqac-chatbot' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'sqac-admin', SQAC_URL . 'assets/css/admin.css', array(), SQAC_VERSION );
}
add_action( 'admin_enqueue_scripts', 'sqac_admin_assets' );