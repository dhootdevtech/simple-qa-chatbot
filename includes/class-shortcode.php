<?php
// Shortcode [sqa_chatbot] (v4, live chat in v5).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_shortcode() {
	global $wpdb;
	$table = sqac_questions_table();
	$rows  = $wpdb->get_results( "SELECT * FROM $table WHERE is_active = 1 ORDER BY id ASC" );

	wp_enqueue_style( 'sqac-chatbot', SQAC_URL . 'assets/css/chatbot.css', array(), SQAC_VERSION );
	wp_enqueue_script( 'sqac-chatbot', SQAC_URL . 'assets/js/chatbot.js', array(), SQAC_VERSION, true );
	// Give the JavaScript the address to call and a nonce.
	wp_localize_script( 'sqac-chatbot', 'sqacData', array(
		'url'   => admin_url( 'admin-ajax.php' ),
		'nonce' => wp_create_nonce( 'sqac_chat' ),
	) );

	ob_start();
	?>
	<div class="sqac-chat">
		<div class="sqac-title">Hi! Ask me a question</div>
		<div class="sqac-log"></div>
		<div class="sqac-questions">
			<?php foreach ( $rows as $row ) : ?>
				<button type="button" data-id="<?php echo esc_attr( $row->id ); ?>"><?php echo esc_html( $row->question ); ?></button>
			<?php endforeach; ?>
		</div>
		<form class="sqac-form">
			<input type="text" placeholder="Type your question" required>
			<button type="submit">Send</button>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sqa_chatbot', 'sqac_shortcode' );