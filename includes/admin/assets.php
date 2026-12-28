<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_admin_assets( $hook ) {
	if ( 'toplevel_page_sqac-chatbot' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'sqac-admin', SQAC_URL . 'assets/css/admin.css', array(), SQAC_VERSION );
}
add_action( 'admin_enqueue_scripts', 'sqac_admin_assets' );
