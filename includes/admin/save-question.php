<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_save_question() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed' );
	}
	check_admin_referer( 'sqac_save' );

	global $wpdb;
	$question = sanitize_textarea_field( wp_unslash( $_POST['question'] ?? '' ) );
	$answer   = sanitize_textarea_field( wp_unslash( $_POST['answer'] ?? '' ) );

	if ( '' !== $question && '' !== $answer ) {
		$wpdb->insert( sqac_questions_table(), array(
			'question'    => $question,
			'answer'      => $answer,
			'answer_type' => isset( $_POST['as_options'] ) ? 'checkbox' : 'text',
			'is_active'   => isset( $_POST['is_active'] ) ? 1 : 0,
		) );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=sqac-chatbot' ) );
	exit;
}
add_action( 'admin_post_sqac_save', 'sqac_save_question' );
