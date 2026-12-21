<?php
/**
 * Runs when the plugin is deleted under Plugins (not on deactivation or an
 * update): removes everything the plugin stored in the database. Nothing of
 * the media library is touched.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once __DIR__ . '/beacon/load.php';

// All in a function of its own: nothing left in the global scope.
( function () {
	$uninstall_site = function () {
		global $wpdb;

		// Options: the line's settings, the roles, the versions for "What's new", and any later ones.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'wp_scroll_progress_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one-off cleanup.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s", $wpdb->esc_like( '_transient_wp_scroll_progress_' ) . '%', $wpdb->esc_like( '_transient_timeout_wp_scroll_progress_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one-off cleanup.
		wp_cache_flush();

		// Tells the centre, and removes what the beacon stored (with the last of Relevant's plugins).
		Relevant_Beacon_Loader::uninstall( 'wp-scroll-progress' );
	};

	if ( is_multisite() ) {
		foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $site_id ) {
			switch_to_blog( $site_id );
			$uninstall_site();
			restore_current_blog();
		}
	} else {
		$uninstall_site();
	}

	// Per user: the version whose "What's new" they have seen (users are shared by a network's sites).
	delete_metadata( 'user', 0, 'wp_scroll_progress_seen_version', '', true );

	// The update checker's stored state.
	delete_site_option( 'external_updates-wp-scroll-progress' );
} )();
