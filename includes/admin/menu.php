<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_add_menu() {
	add_menu_page( 'Simple Q&A Chatbot', 'Chatbot', 'manage_options', 'sqac-chatbot', 'sqac_render_page', 'dashicons-format-chat', 26 );
}
add_action( 'admin_menu', 'sqac_add_menu' );
