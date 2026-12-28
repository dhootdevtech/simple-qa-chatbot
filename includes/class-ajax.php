<?php
// Sends replies without reloading the page (v5), saves chats (v6).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// One option per line, empty lines removed.
function sqac_get_options( $answer ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", $answer ) ), 'strlen' ) );
}

// Find a question by id (button click) or by typed text.
function sqac_find_row( $id, $message ) {
	global $wpdb;
	$table = sqac_questions_table();

	if ( $id ) {
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d AND is_active = 1", $id ) );
	}
	$message = trim( $message, " ?!." );
	if ( strlen( $message ) < 3 ) {
		return null;
	}
	foreach ( $wpdb->get_results( "SELECT * FROM $table WHERE is_active = 1" ) as $row ) {
		$question = trim( $row->question, " ?!." );
		if ( false !== stripos( $question, $message ) || false !== stripos( $message, $question ) ) {
			return $row;
		}
	}
	return null;
}

function sqac_reply() {
	check_ajax_referer( 'sqac_chat', 'nonce' );

	$id      = absint( $_POST['id'] ?? 0 );
	$message = sanitize_text_field( wp_unslash( $_POST['message'] ?? '' ) );
	$choices = sanitize_text_field( wp_unslash( $_POST['choices'] ?? '' ) );
	$row     = sqac_find_row( $id, $message );

	$data = array( 'reply' => "Sorry, I don't know that yet.", 'options' => array(), 'id' => 0 );

	if ( $row && '' !== $choices ) {
		$data['reply'] = 'Thanks! You chose: ' . $choices;
	} elseif ( $row && 'checkbox' === $row->answer_type ) {
		$data = array( 'reply' => 'Please choose:', 'options' => sqac_get_options( $row->answer ), 'id' => (int) $row->id );
	} elseif ( $row ) {
		$data['reply'] = $row->answer;
	}

	// What did the visitor send: a choice, typed text, or a button?
	$said = '' !== $choices ? $choices : $message;
	if ( '' === $said && $row ) {
		$said = $row->question;
	}
	if ( '' !== $said ) {
		$options = $data['options'] ? ' ' . implode( ', ', $data['options'] ) : '';
		sqac_save_chat( $said, $data['reply'] . $options );
	}

	wp_send_json_success( $data );
}
add_action( 'wp_ajax_sqac_reply', 'sqac_reply' );
add_action( 'wp_ajax_nopriv_sqac_reply', 'sqac_reply' );