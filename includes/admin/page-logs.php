<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sqac_render_logs() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $wpdb;
	$table    = sqac_chats_table();
	$per_page = 20;
	$page     = max( 1, absint( $_GET['paged'] ?? 1 ) );
	$total    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table" );
	$rows     = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table ORDER BY id DESC LIMIT %d OFFSET %d", $per_page, ( $page - 1 ) * $per_page ) );
	?>
	<div class="wrap">
		<h1>Chat Logs (<?php echo esc_html( $total ); ?>)</h1>
		<table class="widefat striped">
			<thead><tr><th>Date</th><th>IP address</th><th>Visitor said</th><th>Bot replied</th></tr></thead>
			<tbody>
			<?php foreach ( $rows as $row ) : ?>
				<tr>
					<td><?php echo esc_html( $row->created_at ); ?></td>
					<td><?php echo esc_html( $row->ip_address ); ?></td>
					<td><?php echo esc_html( $row->user_message ); ?></td>
					<td><?php echo esc_html( $row->bot_reply ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<p>
			<?php
			echo wp_kses_post( (string) paginate_links( array(
				'base'    => add_query_arg( 'paged', '%#%' ),
				'format'  => '',
				'current' => $page,
				'total'   => (int) ceil( $total / $per_page ),
			) ) );
			?>
		</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Delete all chats? This cannot be undone.');">
			<input type="hidden" name="action" value="sqac_clear_logs">
			<?php wp_nonce_field( 'sqac_clear_logs' ); ?>
			<?php submit_button( 'Delete all chats', 'delete' ); ?>
		</form>
	</div>
	<?php
}
