<?php
// Admin panel: menu (v2), question form (v3), chat logs (v7).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_add_menu() {
	add_menu_page( 'Simple Q&A Chatbot', 'Chatbot', 'manage_options', 'sqac-chatbot', 'sqac_render_page', 'dashicons-format-chat', 26 );
}
add_action( 'admin_menu', 'sqac_add_menu' );

function sqac_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $wpdb;
	$table = sqac_questions_table();
	$rows  = $wpdb->get_results( "SELECT * FROM $table ORDER BY id DESC" );
	?>
	<div class="wrap sqac-wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<h2>Add a question</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="sqac_save">
			<?php wp_nonce_field( 'sqac_save' ); ?>
			<p><label>Question<br><textarea name="question" rows="2" cols="60" required></textarea></label></p>
			<p><label>Answer (for checkbox options, write one per line)<br><textarea name="answer" rows="4" cols="60" required></textarea></label></p>
			<p><label><input type="checkbox" name="as_options" value="1"> Show answer as checkbox options</label></p>
			<p><label><input type="checkbox" name="is_active" value="1" checked> Show in chatbot</label></p>
			<?php submit_button( 'Save question' ); ?>
		</form>

		<h2>Saved questions</h2>
		<table class="widefat striped">
			<thead><tr><th>Question</th><th>Answer</th><th>Type</th><th>Active</th><th>Action</th></tr></thead>
			<tbody>
			<?php foreach ( $rows as $row ) : ?>
				<tr>
					<td><?php echo esc_html( $row->question ); ?></td>
					<td><?php echo nl2br( esc_html( $row->answer ) ); ?></td>
					<td><?php echo esc_html( $row->answer_type ); ?></td>
					<td><?php echo $row->is_active ? 'Yes' : 'No'; ?></td>
					<td><a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=sqac_delete&id=' . $row->id ), 'sqac_delete_' . $row->id ) ); ?>">Delete</a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

// Save: check the person, check the nonce, clean the data, insert.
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

function sqac_admin_assets( $hook ) {
	if ( 'toplevel_page_sqac-chatbot' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'sqac-admin', SQAC_URL . 'assets/css/admin.css', array(), SQAC_VERSION );
}
add_action( 'admin_enqueue_scripts', 'sqac_admin_assets' );