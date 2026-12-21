<?php
/**
 * Plugin Name:       WP Scroll Progress
 * Description:       A vertical scroll progress line at the edge of the screen: points for the page's sections, a marker that goes down as the page is read, and a bar with the current section on phones.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Relevant AS
 * Author URI:        https://relevant.no/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-scroll-progress
 * Domain Path:       /languages
 * Update URI:        https://github.com/Andrusi4ka/WP-Scroll-Progress
 *
 * @package WP_Scroll_Progress
 */

// No "Plugin URI" on purpose: the Plugins list then shows
// "Version | By Relevant AS | View details | Check for updates".
// "Update URI": updates come from this plugin's GitHub releases, never from
// a plugin of the same folder name on wordpress.org.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WP_SCROLL_PROGRESS_VERSION', '1.1.0' );
define( 'WP_SCROLL_PROGRESS_REPOSITORY', 'https://github.com/Andrusi4ka/WP-Scroll-Progress/' );
define( 'WP_SCROLL_PROGRESS_FILE', __FILE__ );
define( 'WP_SCROLL_PROGRESS_DIR', plugin_dir_path( __FILE__ ) );
define( 'WP_SCROLL_PROGRESS_URL', plugin_dir_url( __FILE__ ) );

require_once WP_SCROLL_PROGRESS_DIR . 'beacon/load.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/functions.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-roles.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-menu.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-roles-page.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-unsaved.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-changelog.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-whats-new.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-updates.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-settings.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-sanitize.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-frontend.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-fields.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-pages-field.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-palette.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-color-picker.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-line-page.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-preview.php';
require_once WP_SCROLL_PROGRESS_DIR . 'includes/class-wp-scroll-progress-language.php';

add_action(
	'init',
	function () {
		load_plugin_textdomain( 'wp-scroll-progress', false, dirname( plugin_basename( WP_SCROLL_PROGRESS_FILE ) ) . '/languages' );
	}
);

WP_Scroll_Progress_Roles::init();
WP_Scroll_Progress_Menu::init();
WP_Scroll_Progress_Roles_Page::init();
WP_Scroll_Progress_Unsaved::init();
WP_Scroll_Progress_Whats_New::init();
WP_Scroll_Progress_Updates::init();
WP_Scroll_Progress_Frontend::init();
WP_Scroll_Progress_Line_Page::init();
WP_Scroll_Progress_Preview::init();
WP_Scroll_Progress_Language::init();

// Reports to Relevant (beacon/README.md): never on the site's own pages.
Relevant_Beacon_Loader::plugin( 'wp-scroll-progress', __FILE__, 'WP Scroll Progress', WP_Scroll_Progress_Roles::ACCESS, 'Andrusi4ka/WP-Scroll-Progress' );
