<?php
/**
 * Scroll Progress → Line, laid out as Relevant Slider's settings: the menu
 * of groups (a quarter), the chosen group's fields beside it (a quarter),
 * the live preview in the other half. assets/js/line-page.js shows one
 * group at a time and keeps the one chosen last.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wpsp_groups = WP_Scroll_Progress_Line_Page::groups();
$wpsp_first  = key( $wpsp_groups );
?>
<div class="wrap wpsp-line">
	<h1><?php esc_html_e( 'Scroll progress line', 'wp-scroll-progress' ); ?></h1>
	<?php settings_errors(); ?>
	<form id="wpsp-line-form" class="wpsp-editor wpsp-admin" method="post" action="options.php" data-wp-scroll-progress-unsaved>
		<?php settings_fields( WP_Scroll_Progress_Line_Page::GROUP ); ?>
		<div class="wpsp-editor__main">
			<nav class="wpsp-menu" aria-label="<?php esc_attr_e( 'Line settings', 'wp-scroll-progress' ); ?>">
				<?php foreach ( $wpsp_groups as $wpsp_group => $wpsp_meta ) : ?>
					<button type="button" class="wpsp-menu__item" data-group="<?php echo esc_attr( $wpsp_group ); ?>" aria-controls="<?php echo esc_attr( 'wpsp-group-' . $wpsp_group ); ?>" aria-current="<?php echo $wpsp_first === $wpsp_group ? 'true' : 'false'; ?>"<?php echo '' !== $wpsp_meta[2] ? ' data-wpsp-when="' . esc_attr( $wpsp_meta[2] ) . '"' : ''; ?>>
						<span class="dashicons <?php echo esc_attr( $wpsp_meta[1] ); ?>" aria-hidden="true"></span>
						<span class="wpsp-menu__title"><?php echo esc_html( $wpsp_meta[0] ); ?></span>
					</button>
				<?php endforeach; ?>
			</nav>
			<?php submit_button( __( 'Save Changes', 'wp-scroll-progress' ), 'primary', 'submit', false ); ?>
		</div>
		<div class="wpsp-editor__pane">
			<?php foreach ( $wpsp_groups as $wpsp_group => $wpsp_meta ) : ?>
				<fieldset class="wpsp-section" id="<?php echo esc_attr( 'wpsp-group-' . $wpsp_group ); ?>" data-group="<?php echo esc_attr( $wpsp_group ); ?>"<?php echo $wpsp_first === $wpsp_group ? '' : ' hidden'; ?>>
					<legend><?php echo esc_html( $wpsp_meta[0] ); ?></legend>
					<?php wp_scroll_progress_view( 'line-' . $wpsp_group, array( 'settings' => $settings ) ); ?>
				</fieldset>
			<?php endforeach; ?>
		</div>
		<?php wp_scroll_progress_view( 'line-preview' ); ?>
	</form>
</div>
