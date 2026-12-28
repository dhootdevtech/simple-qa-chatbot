<?php
// Database tables: questions (v3) and chat history (v6).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The table name uses the site's prefix, usually "wp_".
function sqac_questions_table() {
	global $wpdb;
	return $wpdb->prefix . 'sqac_questions';
}

// Create the table. Runs on activation.
function sqac_create_tables() {
	global $wpdb;
	$table   = sqac_questions_table();
	$charset = $wpdb->get_charset_collate();

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	// dbDelta is picky: one column per line, two spaces after PRIMARY KEY.
	dbDelta( "CREATE TABLE $table (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		question text NOT NULL,
		answer text NOT NULL,
		answer_type varchar(20) NOT NULL DEFAULT 'text',
		is_active tinyint(1) NOT NULL DEFAULT 1,
		PRIMARY KEY  (id)
	) $charset;" );
}
