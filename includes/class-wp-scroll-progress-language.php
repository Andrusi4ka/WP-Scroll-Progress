<?php
/**
 * The plugin's own language, chosen under Scroll Progress → Settings:
 * English (the texts as written) or Ukrainian (languages/…-uk.mo), whatever
 * the language of WordPress. It covers the plugin's pages and the line's
 * texts on the site.
 *
 * Ukrainian is there for a while only. To take it away: this class (and its
 * require and init), the Language row in views/settings-page.php, the files
 * languages/wp-scroll-progress-uk.*, tests/test-language.php.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Language {

	const OPTION = 'wp_scroll_progress_language';

	// Code => its name, written in the language itself (never translated).
	const LANGUAGES = array(
		'en' => 'English',
		'uk' => 'Українська',
	);

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_filter( 'load_textdomain_mofile', array( __CLASS__, 'mofile' ), 10, 2 );
		// After load_plugin_textdomain() (init, 10) in the main file.
		add_action( 'init', array( __CLASS__, 'load' ), 11 );
	}

	/**
	 * WordPress loads a plugin's translation only for its own language, so
	 * the chosen one is loaded here (through mofile()).
	 */
	public static function load() {
		if ( 'en' !== self::current() ) {
			unload_textdomain( 'wp-scroll-progress', true );
			load_textdomain( 'wp-scroll-progress', WP_SCROLL_PROGRESS_DIR . 'languages/wp-scroll-progress-' . self::current() . '.mo' );
		}
	}

	public static function register() {
		register_setting(
			WP_Scroll_Progress_Roles_Page::GROUP,
			self::OPTION,
			array(
				'type'              => 'string',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => 'en',
				'show_in_rest'      => false,
			)
		);
	}

	/**
	 * @param mixed $value Posted.
	 * @return string One of LANGUAGES' codes; English for anything else.
	 */
	public static function sanitize( $value ) {
		return is_string( $value ) && isset( self::LANGUAGES[ $value ] ) ? $value : 'en';
	}

	/**
	 * @return string The chosen language's code.
	 */
	public static function current() {
		return self::sanitize( get_option( self::OPTION, 'en' ) );
	}

	/**
	 * The plugin's translation file, by the chosen language rather than by
	 * WordPress's: none for English (WordPress's own Ukrainian, say, is not
	 * used either), the plugin's own file for Ukrainian.
	 *
	 * @param string $mofile The file WordPress would load.
	 * @param string $domain Its text domain.
	 * @return string
	 */
	public static function mofile( $mofile, $domain ) {
		if ( 'wp-scroll-progress' !== $domain ) {
			return $mofile;
		}
		$language = self::current();
		return 'en' === $language ? '' : WP_SCROLL_PROGRESS_DIR . 'languages/wp-scroll-progress-' . $language . '.mo';
	}
}
