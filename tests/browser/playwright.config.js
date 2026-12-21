// Browser tests of WP Scroll Progress (see README.md): fixture.php on the
// local site, in the installed Chrome, at a desktop and a phone size.
const { defineConfig } = require( '@playwright/test' );

module.exports = defineConfig( {
	testDir: '.',
	testMatch: '*.spec.js',
	timeout: 30000,
	fullyParallel: true,
	workers: 4,
	reporter: [ [ 'list' ] ],
	use: {
		baseURL: process.env.WP_SCROLL_PROGRESS_SITE || 'https://wordpress-test.local',
		channel: 'chrome',
		ignoreHTTPSErrors: true,
	},
	projects: [
		{ name: 'desktop', use: { viewport: { width: 1280, height: 800 } } },
		{ name: 'phone', use: { viewport: { width: 390, height: 800 }, isMobile: true, hasTouch: true } },
	],
} );
