<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_clear_logs() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed' );
	}
	check_admin_referer( 'sqac_clear_logs' );

	global $wpdb;
	$table = sqac_chats_table();
	$wpdb->query( "TRUNCATE TABLE $table" );
	wp_safe_redirect( admin_url( 'admin.php?page=sqac-logs' ) );
	exit;
}
add_action( 'admin_post_sqac_clear_logs', 'sqac_clear_logs' );
