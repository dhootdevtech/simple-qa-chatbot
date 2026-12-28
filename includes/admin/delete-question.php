<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_delete_question() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed' );
	}
	$id = absint( $_GET['id'] ?? 0 );
	check_admin_referer( 'sqac_delete_' . $id );

	global $wpdb;
	$wpdb->delete( sqac_questions_table(), array( 'id' => $id ) );
	wp_safe_redirect( admin_url( 'admin.php?page=sqac-chatbot' ) );
	exit;
}
add_action( 'admin_post_sqac_delete', 'sqac_delete_question' );
