<?php
// Database tables: questions (v3) and chat history (v6).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_questions_table() {
	global $wpdb;
	return $wpdb->prefix . 'sqac_questions';
}

function sqac_chats_table() {
	global $wpdb;
	return $wpdb->prefix . 'sqac_chats';
}

// Create the tables. Runs on activation.
function sqac_create_tables() {
	global $wpdb;
	$questions = sqac_questions_table();
	$chats     = sqac_chats_table();
	$charset   = $wpdb->get_charset_collate();

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	dbDelta( "CREATE TABLE $questions (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		question text NOT NULL,
		answer text NOT NULL,
		answer_type varchar(20) NOT NULL DEFAULT 'text',
		is_active tinyint(1) NOT NULL DEFAULT 1,
		PRIMARY KEY  (id)
	) $charset;" );

	dbDelta( "CREATE TABLE $chats (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		ip_address varchar(45) NOT NULL DEFAULT '',
		user_message text NOT NULL,
		bot_reply text NOT NULL,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY ip_address (ip_address)
	) $charset;" );
}

// Save one message and its reply.
function sqac_save_chat( $message, $reply ) {
	global $wpdb;
	// REMOTE_ADDR is the address that connected to the server.
	$ip = filter_var( $_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP );

	$wpdb->insert( sqac_chats_table(), array(
		'ip_address'   => $ip ? $ip : '',
		'user_message' => $message,
		'bot_reply'    => $reply,
		'created_at'   => current_time( 'mysql' ),
	) );
}