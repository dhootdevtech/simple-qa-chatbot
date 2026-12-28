<?php
// Runs only when the user DELETES the plugin.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'sqac_installed_on' );
