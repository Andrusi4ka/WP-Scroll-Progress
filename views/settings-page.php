<?php
/**
 * Scroll Progress → Settings: the roles with access.
 *
 * @package WP_Scroll_Progress
 *
 * @var array    $roles   wp_roles()->roles.
 * @var string[] $allowed Roles with access.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap wpsp-settings">
	<h1><?php esc_html_e( 'WP Scroll Progress settings', 'wp-scroll-progress' ); ?></h1>
	<?php settings_errors(); ?>
	<form method="post" action="options.php" data-wp-scroll-progress-unsaved>
		<?php settings_fields( WP_Scroll_Progress_Roles_Page::GROUP ); ?>
		<h2><?php esc_html_e( 'Language', 'wp-scroll-progress' ); ?></h2>
		<p>
			<label for="wpsp-language"><?php esc_html_e( 'The plugin\'s language', 'wp-scroll-progress' ); ?></label>
			<select id="wpsp-language" name="<?php echo esc_attr( WP_Scroll_Progress_Language::OPTION ); ?>">
				<?php foreach ( WP_Scroll_Progress_Language::LANGUAGES as $wpsp_code => $wpsp_name ) : ?>
					<option value="<?php echo esc_attr( $wpsp_code ); ?>" lang="<?php echo esc_attr( $wpsp_code ); ?>" <?php selected( WP_Scroll_Progress_Language::current(), $wpsp_code ); ?>><?php echo esc_html( $wpsp_name ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p class="description"><?php esc_html_e( 'For the plugin\'s pages and the line\'s texts on the site, whatever the language of WordPress.', 'wp-scroll-progress' ); ?></p>
		<h2><?php esc_html_e( 'Access', 'wp-scroll-progress' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Roles that may change the scroll progress line: how it looks and its points. Administrators always have access, and only they open this page.', 'wp-scroll-progress' ); ?></p>
		<table class="widefat striped wpsp-settings__roles">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Role', 'wp-scroll-progress' ); ?></th>
					<th scope="col" class="wpsp-settings__check"><?php esc_html_e( 'Access', 'wp-scroll-progress' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $roles as $role => $data ) : ?>
					<?php
					$full = WP_Scroll_Progress_Roles::is_full( $role );
					$name = translate_user_role( $data['name'] );
					?>
					<tr>
						<th scope="row">
							<label for="<?php echo esc_attr( 'wpsp-role-' . $role ); ?>"><?php echo esc_html( $name ); ?></label>
							<?php if ( $full ) : ?>
								<span class="wpsp-settings__always"><?php esc_html_e( 'always', 'wp-scroll-progress' ); ?></span>
							<?php endif; ?>
						</th>
						<td class="wpsp-settings__check">
							<?php if ( $full ) : ?>
								<input type="checkbox" id="<?php echo esc_attr( 'wpsp-role-' . $role ); ?>" checked disabled>
							<?php else : ?>
								<input type="checkbox" id="<?php echo esc_attr( 'wpsp-role-' . $role ); ?>" name="<?php echo esc_attr( WP_Scroll_Progress_Roles::OPTION ); ?>[]" value="<?php echo esc_attr( $role ); ?>" <?php checked( in_array( $role, $allowed, true ) ); ?>>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php submit_button( __( 'Save Changes', 'wp-scroll-progress' ) ); ?>
	</form>
</div>
