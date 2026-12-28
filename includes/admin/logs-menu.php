<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_add_logs_menu() {
	add_submenu_page( 'sqac-chatbot', 'Chat Logs', 'Chat Logs', 'manage_options', 'sqac-logs', 'sqac_render_logs' );
}
add_action( 'admin_menu', 'sqac_add_logs_menu' );
