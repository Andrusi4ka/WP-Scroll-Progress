<?php
/**
 * For the admin's browser tests (admin.spec.js), from the command line
 * only: never a page of the site.
 *
 *   php wp.php <wp-load.php> cookies <host>  An administrator's login cookies (JSON), for an hour.
 *   php wp.php <wp-load.php> get             The line's saved settings (JSON; null: none).
 *   php wp.php <wp-load.php> put <file>      Saves them back from a file the "get" wrote.
 *   php wp.php <wp-load.php> language [code] The plugin's language; with a code, sets it first.
 */

if ( 'cli' !== PHP_SAPI || $argc < 3 ) {
	exit( 1 );
}

$wpsp_host            = isset( $argv[3] ) ? $argv[3] : 'localhost';
$_SERVER['HTTP_HOST'] = 'cookies' === $argv[2] ? $wpsp_host : 'localhost';
require $argv[1];

if ( 'cookies' === $argv[2] ) {
	$wpsp_admin  = get_users( array( 'role' => 'administrator', 'number' => 1 ) );
	$wpsp_id     = $wpsp_admin[0]->ID;
	$wpsp_expire = time() + HOUR_IN_SECONDS;
	$wpsp_token  = WP_Session_Tokens::get_instance( $wpsp_id )->create( $wpsp_expire );
	$wpsp_cookie = function ( $name, $scheme ) use ( $wpsp_id, $wpsp_expire, $wpsp_token, $wpsp_host ) {
		return array( 'name' => $name, 'value' => wp_generate_auth_cookie( $wpsp_id, $wpsp_expire, $scheme, $wpsp_token ), 'domain' => $wpsp_host, 'path' => '/', 'secure' => true );
	};
	echo wp_json_encode( array( $wpsp_cookie( SECURE_AUTH_COOKIE, 'secure_auth' ), $wpsp_cookie( LOGGED_IN_COOKIE, 'logged_in' ) ) );
} elseif ( 'get' === $argv[2] ) {
	echo wp_json_encode( get_option( 'wp_scroll_progress_line', null ) );
} elseif ( 'put' === $argv[2] && isset( $argv[3] ) ) {
	$wpsp_saved = json_decode( (string) file_get_contents( $argv[3] ), true );
	if ( null === $wpsp_saved ) {
		delete_option( 'wp_scroll_progress_line' );
	} else {
		update_option( 'wp_scroll_progress_line', $wpsp_saved );
	}
} elseif ( 'language' === $argv[2] ) {
	if ( isset( $argv[3] ) ) {
		update_option( WP_Scroll_Progress_Language::OPTION, $argv[3] );
	}
	echo WP_Scroll_Progress_Language::current();
}
