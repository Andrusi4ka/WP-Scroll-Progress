<?php
/**
 * "What's new" window.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $entries version => items.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wpsp-news" role="dialog" aria-modal="true" aria-labelledby="wpsp-news-title" hidden>
	<div class="wpsp-news__backdrop"></div>
	<div class="wpsp-news__box">
		<div class="wpsp-news__head">
			<h2 class="wpsp-news__title" id="wpsp-news-title">
				<?php
				/* translators: %s: plugin version. */
				echo esc_html( sprintf( __( 'What\'s new in WP Scroll Progress %s', 'wp-scroll-progress' ), WP_SCROLL_PROGRESS_VERSION ) );
				?>
			</h2>
			<button type="button" class="wpsp-news__close" aria-label="<?php esc_attr_e( 'Close', 'wp-scroll-progress' ); ?>">
				<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
			</button>
		</div>
		<div class="wpsp-news__body">
			<?php foreach ( $entries as $version => $items ) : ?>
				<?php if ( count( $entries ) > 1 ) : ?>
					<h3 class="wpsp-news__version"><?php echo esc_html( $version ); ?></h3>
				<?php endif; ?>
				<ul class="wpsp-news__list">
					<?php foreach ( $items as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
		<div class="wpsp-news__foot">
			<a href="<?php echo esc_url( WP_SCROLL_PROGRESS_REPOSITORY . 'releases' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'All releases', 'wp-scroll-progress' ); ?></a>
			<button type="button" class="button button-primary wpsp-news__done"><?php esc_html_e( 'Got it', 'wp-scroll-progress' ); ?></button>
		</div>
	</div>
</div>
