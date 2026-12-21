<?php
/**
 * A page for the browser tests: seven sections of text with the line's
 * settings of one case (cases.php, ?case=name) instead of the saved ones.
 * Local only: from 127.x, and never in the release (tests/ is export-ignore).
 *
 * @package WP_Scroll_Progress
 */

$wpsp_remote = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
if ( 0 !== strpos( $wpsp_remote, '127.' ) && '::1' !== $wpsp_remote ) {
	http_response_code( 403 );
	exit;
}

require dirname( __DIR__, 5 ) . '/wp-load.php';

// In English whatever the plugin's language on this site: the tests read its texts.
add_filter( 'pre_option_' . WP_Scroll_Progress_Language::OPTION, function () {
	return 'en';
} );
unload_textdomain( 'wp-scroll-progress' );

$wpsp_cases = require __DIR__ . '/cases.php';
$wpsp_name  = isset( $_GET['case'] ) ? sanitize_key( wp_unslash( $_GET['case'] ) ) : 'default'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a test page.
$wpsp_case  = isset( $wpsp_cases[ $wpsp_name ] ) ? $wpsp_cases[ $wpsp_name ] : array();

add_filter(
	'pre_option_' . WP_Scroll_Progress_Settings::OPTION,
	function () use ( $wpsp_case ) {
		return $wpsp_case + array( 'enabled' => true );
	}
);
// Only the plugin's own files: no theme, no other plugins' scripts.
add_action(
	'wp_enqueue_scripts',
	function () {
		foreach ( wp_scripts()->queue as $handle ) {
			if ( 0 !== strpos( $handle, 'wp-scroll-progress-' ) ) {
				wp_dequeue_script( $handle );
			}
		}
		foreach ( wp_styles()->queue as $handle ) {
			if ( 0 !== strpos( $handle, 'wp-scroll-progress-' ) ) {
				wp_dequeue_style( $handle );
			}
		}
	},
	PHP_INT_MAX
);
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

$wpsp_sections = array( 'Who we are', 'What we do', 'Stories', 'The client area', 'Our experts', 'Photos', 'Where to start' );
$wpsp_count    = isset( $wpsp_case['_sections'] ) ? (int) $wpsp_case['_sections'] : count( $wpsp_sections );
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>WP Scroll Progress fixture</title>
	<style>
		body { margin: 0; font: 16px/1.6 system-ui, sans-serif; color: #1d2327; }
		header, footer { padding: 24px 80px; background: #f0f0f1; }
		main { max-width: 760px; margin: 0 auto; padding: 0 24px; }
		section { padding: 40px 0; }
		p { margin: 0 0 16px; }
		.hero { height: 85vh; background: #dcdcde; }
	</style>
	<?php wp_head(); ?>
</head>
<body>
	<header><h2>Site header (not a point)</h2></header>
	<?php // A first screen before the sections, as most sites have: nothing passed at the top. ?>
	<div class="hero"></div>
	<main>
		<h2 hidden>Hidden (not a point)</h2>
		<?php for ( $wpsp_i = 0; $wpsp_i < $wpsp_count; $wpsp_i++ ) : ?>
			<section id="<?php echo esc_attr( 'part-' . ( $wpsp_i + 1 ) ); ?>" data-scroll-progress="<?php echo esc_attr( 'Part ' . ( $wpsp_i + 1 ) ); ?>">
				<h2><?php echo esc_html( $wpsp_sections[ $wpsp_i ] ); ?></h2>
				<?php // Sections of different lengths: proportional places differ from even ones. ?>
				<?php for ( $wpsp_p = 0; $wpsp_p < 3 + ( $wpsp_i % 3 ) * 3; $wpsp_p++ ) : ?>
					<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
				<?php endfor; ?>
			</section>
		<?php endfor; ?>
	</main>
	<footer><h2>Site footer (not a point)</h2></footer>
	<?php wp_footer(); ?>
</body>
</html>
