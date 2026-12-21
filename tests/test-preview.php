<?php
/**
 * The Line page's live preview (WP_Scroll_Progress_Preview): only with the
 * nonce and access, the posted settings cleaned, a sample page with the
 * line's own files.
 */

class Test_WP_Scroll_Progress_Preview extends WP_Ajax_UnitTestCase {

	public function set_up() {
		parent::set_up();
		WP_Scroll_Progress_Roles::forget();
	}

	public function tear_down() {
		WP_Scroll_Progress_Roles::forget();
		$_POST = array();
		parent::tear_down();
	}

	/**
	 * Call the preview as the browser does.
	 *
	 * @param array $post The form.
	 * @return array|null The JSON answer.
	 */
	private function ask( $post ) {
		$_POST = $post;
		try {
			$this->_handleAjax( WP_Scroll_Progress_Preview::ACTION );
		} catch ( WPAjaxDieContinueException $e ) {
			unset( $e );
		}
		return json_decode( $this->_last_response, true );
	}

	public function test_the_sample_page_with_the_posted_settings() {
		$this->_setRole( 'administrator' );
		$answer = $this->ask(
			array(
				'preview_nonce'           => wp_create_nonce( WP_Scroll_Progress_Preview::ACTION ),
				'wp_scroll_progress_line' => array(
					'side'   => 'right',
					'area'   => '.entry-content',
					'points' => array( array( 'label' => '</script><script>alert(1)</script>', 'target' => '#about' ) ),
					'accent' => 'red;}body{display:none',
				),
			)
		);
		$this->assertTrue( $answer['success'] );
		$html = $answer['data']['html'];
		$this->assertStringContainsString( '<!DOCTYPE html>', $html );
		$this->assertStringContainsString( '"side":"right"', $html );
		$this->assertStringContainsString( '"area":""', $html, 'the sample page has its own <main>' );
		$this->assertStringContainsString( '"accent":"#d9a40c"', $html );
		$this->assertStringNotContainsString( '<script>alert', $html );
		foreach ( array_merge( WP_Scroll_Progress_Frontend::SCRIPTS, array( 'preview-frame' ) ) as $name ) {
			$this->assertStringContainsString( 'assets/js/' . $name . '.js', $html, $name );
		}
		$this->assertSame( 6, substr_count( $html, '<h2>' ) );
	}

	public function test_switched_off_no_line() {
		$this->_setRole( 'administrator' );
		$answer = $this->ask(
			array(
				'preview_nonce'           => wp_create_nonce( WP_Scroll_Progress_Preview::ACTION ),
				'wp_scroll_progress_line' => array( 'enabled' => '0' ),
			)
		);
		$this->assertStringNotContainsString( 'wpScrollProgressConfig', $answer['data']['html'] );
		$this->assertStringContainsString( 'The line is switched off.', $answer['data']['html'] );
	}

	public function test_not_without_the_nonce() {
		$this->_setRole( 'administrator' );
		$this->expectException( WPAjaxDieStopException::class );
		$_POST = array( 'preview_nonce' => 'wrong' );
		$this->_handleAjax( WP_Scroll_Progress_Preview::ACTION );
	}

	public function test_not_without_access() {
		$this->_setRole( 'editor' );
		$answer = $this->ask( array( 'preview_nonce' => wp_create_nonce( WP_Scroll_Progress_Preview::ACTION ) ) );
		$this->assertFalse( $answer['success'] );
	}
}
