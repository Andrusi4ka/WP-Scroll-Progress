<?php
/**
 * PHPUnit bootstrap: the WordPress test suite (wp-phpunit, installed by
 * Composer) with this plugin loaded as a must-use plugin.
 */

$wp_scroll_progress_root = dirname( __DIR__ );
$wp_scroll_progress_deps = $wp_scroll_progress_root . '/tests/vendor';

if ( ! file_exists( $wp_scroll_progress_deps . '/autoload.php' ) ) {
	fwrite( STDERR, "Run `composer install` first (see tests/README.md).\n" );
	exit( 1 );
}

define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', $wp_scroll_progress_deps . '/yoast/phpunit-polyfills' );
putenv( 'WP_PHPUNIT__TESTS_CONFIG=' . __DIR__ . '/wp-tests-config.php' );

$wp_scroll_progress_tests_dir = $wp_scroll_progress_deps . '/wp-phpunit/wp-phpunit';
require_once $wp_scroll_progress_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	function () use ( $wp_scroll_progress_root ) {
		require $wp_scroll_progress_root . '/wp-scroll-progress.php';
	}
);

require $wp_scroll_progress_tests_dir . '/includes/bootstrap.php';
require __DIR__ . '/class-wp-scroll-progress-testcase.php';
