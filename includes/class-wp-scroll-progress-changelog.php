<?php
/**
 * The Changelog section of the plugin's readme.txt, as data (for "What's new").
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Changelog {

	/**
	 * The plugin's changelog: version => items, as in readme.txt.
	 *
	 * @return array
	 */
	public static function read() {
		$readme = WP_SCROLL_PROGRESS_DIR . 'readme.txt';
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local plugin file.
		$text = is_readable( $readme ) ? (string) file_get_contents( $readme ) : '';
		return self::parse( $text );
	}

	/**
	 * Parse "== Changelog ==" of a readme: version => items (text). An item
	 * wrapped onto the next lines is joined back.
	 *
	 * @param string $readme The readme's text.
	 * @return array
	 */
	public static function parse( $readme ) {
		$versions = array();
		$current  = null;
		foreach ( explode( "\n", self::section( $readme ) ) as $line ) {
			if ( preg_match( '/^=\s*v?(\d+(?:\.\d+)*)\s*=\s*$/', trim( $line ), $match ) ) {
				$current              = $match[1];
				$versions[ $current ] = array();
			} elseif ( null !== $current && preg_match( '/^\s*[*-]\s+(.+)$/', $line, $match ) ) {
				$versions[ $current ][] = trim( $match[1] );
			} elseif ( null !== $current && '' !== trim( $line ) && $versions[ $current ] ) {
				$last                           = count( $versions[ $current ] ) - 1;
				$versions[ $current ][ $last ] .= ' ' . trim( $line );
			}
		}
		return array_filter( $versions );
	}

	/**
	 * The versions after $from up to $to, newest first. With $from '' only $to.
	 *
	 * @param array  $changelog parse().
	 * @param string $from      Version seen, or ''.
	 * @param string $to        Current version.
	 * @return array version => items
	 */
	public static function between( $changelog, $from, $to ) {
		$out = array();
		foreach ( $changelog as $version => $items ) {
			$version = (string) $version;
			$newer   = '' === $from ? version_compare( $version, $to, '==' ) : version_compare( $version, $from, '>' );
			if ( $newer && version_compare( $version, $to, '<=' ) ) {
				$out[ $version ] = $items;
			}
		}
		uksort(
			$out,
			function ( $a, $b ) {
				return version_compare( $b, $a );
			}
		);
		return $out;
	}

	/**
	 * @param string $readme The readme's text.
	 * @return string The Changelog section's body, or ''.
	 */
	private static function section( $readme ) {
		$readme = str_replace( "\r\n", "\n", (string) $readme );
		if ( ! preg_match( '/^==\s*Changelog\s*==\s*$(.*?)(?=^==[^=]|\z)/ims', $readme, $match ) ) {
			return '';
		}
		return $match[1];
	}
}
