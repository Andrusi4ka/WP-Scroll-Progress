<?php
/**
 * The live preview's sample page (WP_Scroll_Progress_Preview::page()): a
 * header, a cover, sections with headings, a footer, and the line's own
 * style and scripts with the posted settings.
 *
 * @package WP_Scroll_Progress
 *
 * @var string   $style   frontend.css URL.
 * @var string[] $scripts Script URLs, in order.
 * @var string   $config  The settings as JSON, safe in a <script>.
 * @var bool     $show    Whether the line is switched on.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wpsp_sections = array(
	'introduction' => __( 'Introduction', 'wp-scroll-progress' ),
	'about'        => __( 'About us', 'wp-scroll-progress' ),
	'services'     => __( 'Services', 'wp-scroll-progress' ),
	'prices'       => __( 'Prices', 'wp-scroll-progress' ),
	'reviews'      => __( 'Reviews', 'wp-scroll-progress' ),
	'contact'      => __( 'Contact', 'wp-scroll-progress' ),
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php esc_html_e( 'Preview', 'wp-scroll-progress' ); ?></title>
<style>
	* { box-sizing: border-box; }
	body { margin: 0; font: 16px/1.6 -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #1d2327; background: #fff; }
	.demo-header, .demo-footer { padding: 18px 8%; background: #f6f7f7; color: #646970; }
	.demo-header { display: flex; gap: 24px; align-items: center; }
	.demo-logo { width: 110px; height: 22px; border-radius: 4px; background: #c3c4c7; }
	.demo-cover { display: flex; align-items: center; min-height: 80vh; padding: 0 12%; background: linear-gradient(135deg, #e7e8ea, #f6f7f7); }
	.demo-cover h1 { margin: 0; font-size: 44px; line-height: 1.15; }
	main { padding: 0 12%; }
	main section { padding: 56px 0 40px; border-bottom: 1px solid #f0f0f1; }
	main h2 { margin: 0 0 18px; font-size: 30px; }
	main h3 { margin: 28px 0 12px; font-size: 20px; }
	.demo-text { height: 12px; margin: 0 0 14px; border-radius: 6px; background: #e4e5e7; }
	.demo-text:nth-child(3n) { width: 82%; }
	.demo-text:nth-child(4n) { width: 64%; }
	.demo-box { height: 220px; margin: 26px 0; border-radius: 8px; background: #f0f0f1; }
	.demo-off { position: fixed; left: 16px; bottom: 16px; padding: 8px 14px; border-radius: 4px; background: #1d2327; color: #fff; font-size: 14px; }
</style>
<link rel="stylesheet" href="<?php echo esc_url( $style ); ?>">
</head>
<body>
<header class="demo-header"><span class="demo-logo"></span><span><?php esc_html_e( 'Sample page', 'wp-scroll-progress' ); ?></span></header>
<div class="demo-cover"><h1><?php esc_html_e( 'How the line looks on a page', 'wp-scroll-progress' ); ?></h1></div>
<main>
	<?php foreach ( array_keys( $wpsp_sections ) as $wpsp_i => $wpsp_id ) : ?>
		<section id="<?php echo esc_attr( $wpsp_id ); ?>">
			<h2><?php echo esc_html( $wpsp_sections[ $wpsp_id ] ); ?></h2>
			<?php for ( $wpsp_n = 0; $wpsp_n < 5; $wpsp_n++ ) : ?>
				<div class="demo-text"></div>
			<?php endfor; ?>
			<?php if ( 1 === $wpsp_i % 2 ) : ?>
				<h3><?php esc_html_e( 'More details', 'wp-scroll-progress' ); ?></h3>
			<?php endif; ?>
			<div class="demo-box"></div>
			<?php for ( $wpsp_n = 0; $wpsp_n < 4; $wpsp_n++ ) : ?>
				<div class="demo-text"></div>
			<?php endfor; ?>
		</section>
	<?php endforeach; ?>
</main>
<footer class="demo-footer"><?php esc_html_e( 'Footer', 'wp-scroll-progress' ); ?></footer>
<?php if ( $show ) : ?>
	<script>window.wpScrollProgressConfig = <?php echo $config; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON with < > & ' " escaped (config_json()). ?>;</script>
	<?php foreach ( $scripts as $wpsp_src ) : ?>
		<script src="<?php echo esc_url( $wpsp_src ); ?>"></script>
	<?php endforeach; ?>
<?php else : ?>
	<div class="demo-off"><?php esc_html_e( 'The line is switched off.', 'wp-scroll-progress' ); ?></div>
	<script src="<?php echo esc_url( end( $scripts ) ); ?>"></script>
<?php endif; ?>
</body>
</html>
