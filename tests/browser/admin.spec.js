// Scroll Progress → Line in the admin: the live preview follows the form and
// keeps its place, rows that depend on another field, the list of points
// typed by hand, the phone preview, saving, and the unsaved-changes question.
// Logs in through wp.php (command line); the saved settings are put back.
const fs = require( 'fs' );
const os = require( 'os' );
const path = require( 'path' );
const { execFileSync } = require( 'child_process' );
const { test, expect } = require( '@playwright/test' );

const PHP = process.env.WP_SCROLL_PROGRESS_PHP || 'php';
const WP_LOAD = process.env.WP_SCROLL_PROGRESS_WP_LOAD || path.resolve( __dirname, '../../../../../wp-load.php' );
const HOST = new URL( process.env.WP_SCROLL_PROGRESS_SITE || 'https://wordpress-test.local' ).hostname;
const PAGE = '/wp-admin/admin.php?page=wp-scroll-progress';

function wp( ...args ) {
	return execFileSync( PHP, [ '-d', 'display_startup_errors=0', path.join( __dirname, 'wp.php' ), WP_LOAD, ...args ], { encoding: 'utf8' } );
}

test.skip( ( { isMobile } ) => isMobile, 'the admin page, at a desktop size' );
test.skip( ! fs.existsSync( WP_LOAD ), 'needs the site\'s wp-load.php (WP_SCROLL_PROGRESS_WP_LOAD)' );
test.describe.configure( { mode: 'serial' } );

let saved;
test.beforeAll( () => {
	saved = path.join( os.tmpdir(), 'wpsp-line-' + process.pid + '.json' );
	fs.writeFileSync( saved, wp( 'get' ) );
} );
test.afterAll( () => {
	wp( 'put', saved );
	fs.unlinkSync( saved );
} );

test.beforeEach( async ( { context, page } ) => {
	await context.addCookies( JSON.parse( wp( 'cookies', HOST ) ) );
	await page.setViewportSize( { width: 1600, height: 1000 } );
} );

// The preview's page, once it has the line (or the bar).
function preview( page ) {
	return page.frames().find( ( f ) => f !== page.mainFrame() );
}

async function fresh( page ) {
	await page.waitForResponse( ( r ) => r.url().includes( 'admin-ajax.php' ) );
	await page.waitForTimeout( 400 );
}

async function open( page ) {
	const errors = [];
	page.on( 'pageerror', ( e ) => errors.push( e.message ) );
	const loaded = fresh( page );
	await page.goto( PAGE );
	await loaded;
	return errors;
}

test( 'The preview shows the line, follows a change and keeps its place', async ( { page } ) => {
	const errors = await open( page );
	expect( await preview( page ).locator( '.wpsp__point' ).count() ).toBe( 6 );
	await preview( page ).evaluate( () => window.scrollTo( 0, 1500 ) );
	await page.waitForTimeout( 300 );
	const loaded = fresh( page );
	await page.locator( '.wpsp-segments__item', { hasText: 'Right' } ).click();
	await loaded;
	expect( await preview( page ).locator( '.wpsp.wpsp--right' ).count() ).toBe( 1 );
	expect( await preview( page ).evaluate( () => window.scrollY ) ).toBe( 1500 );
	expect( await preview( page ).locator( '.wpsp__point.is-passed' ).count() ).toBeGreaterThan( 0 );
	// A slider moves its number, and the preview follows.
	const again = fresh( page );
	await page.locator( '[data-wpsp-range="wpsp-line-width"]' ).fill( '5' );
	await again;
	await expect( page.locator( '#wpsp-line-width' ) ).toHaveValue( '5' );
	expect( await preview( page ).locator( '.wpsp' ).evaluate( ( el ) => el.style.getPropertyValue( '--wpsp-width' ) ) ).toBe( '5px' );
	// A point in the preview goes to its section there.
	await preview( page ).evaluate( () => document.querySelectorAll( '.wpsp__point' )[ 4 ].click() );
	await page.waitForTimeout( 1200 );
	expect( await preview( page ).evaluate( () => document.activeElement.id ) ).toBe( 'wpsp-reviews' );
	expect( errors ).toEqual( [] );
} );

test( 'Rows that depend on another field show only with it', async ( { page } ) => {
	await open( page );
	const headings = page.locator( '[data-wpsp-when="source=headings"]' );
	await expect( headings ).toBeVisible();
	await page.selectOption( '#wpsp-source', 'none' );
	await expect( headings ).toBeHidden();
	await expect( page.locator( '[data-wpsp-when="source=headings|sections"]' ).first() ).toBeHidden();
	await page.locator( '.wpsp-markers__item', { hasText: 'None' } ).click();
	await expect( page.locator( '[data-wpsp-when="marker=plumb|drop|circle|arrow"]' ) ).toBeHidden();
	await page.locator( '#wpsp-bar' ).uncheck();
	await expect( page.locator( '[data-wpsp-when="bar=1"]' ).first() ).toBeHidden();
	await expect( page.locator( '[data-wpsp-when="show_on=singular"]' ) ).toBeHidden();
	await page.locator( '.wpsp-segments__item', { hasText: 'Single posts' } ).click();
	await expect( page.locator( '[data-wpsp-when="show_on=singular"]' ) ).toBeVisible();
	// The marker tiles are drawn with the site's own shapes.
	expect( await page.locator( '.wpsp-markers__tile svg' ).count() ).toBe( 4 );
} );

test( 'Points by hand: added, moved, removed, numbered in order; links below the line', async ( { page } ) => {
	await open( page );
	const add = page.locator( '.wpsp-points__add' );
	await add.click();
	await expect( page.locator( '.wpsp-point__label' ).last() ).toBeFocused();
	await page.locator( '.wpsp-point__label' ).last().fill( 'Shop' );
	await page.locator( '.wpsp-point__target' ).last().fill( '/shop/' );
	await add.click();
	await page.locator( '.wpsp-point__label' ).last().fill( 'Prices' );
	await page.locator( '.wpsp-point__target' ).last().fill( '#prices' );
	await add.click();
	await page.locator( '.wpsp-point__label' ).last().fill( 'Gone' );
	const loaded = fresh( page );
	await page.locator( '.wpsp-point' ).nth( 1 ).locator( '[data-wpsp-move="-1"]' ).click();
	await loaded;
	expect( await preview( page ).locator( '.wpsp__point--link' ).count() ).toBe( 1 );
	await page.locator( '.wpsp-point' ).last().locator( '.wpsp-point__remove' ).click();
	await expect( page.locator( '.wpsp-point__label' ).last() ).toBeFocused();
	const names = await page.locator( '.wpsp-point input' ).evaluateAll( ( list ) => list.map( ( i ) => i.name + '=' + i.value ) );
	expect( names ).toEqual( [
		'wp_scroll_progress_line[points][0][label]=Prices',
		'wp_scroll_progress_line[points][0][target]=#prices',
		'wp_scroll_progress_line[points][1][label]=Shop',
		'wp_scroll_progress_line[points][1][target]=/shop/',
	] );
} );

test( 'The phone preview: no line, the bar once a section is reached', async ( { page } ) => {
	await open( page );
	await page.locator( '[data-wpsp-mode="phone"]' ).click();
	await expect( page.locator( '[data-wpsp-mode="phone"]' ) ).toHaveAttribute( 'aria-pressed', 'true' );
	await page.waitForTimeout( 300 );
	expect( await preview( page ).evaluate( () => window.innerWidth ) ).toBe( 390 );
	expect( await preview( page ).locator( '.wpsp' ).isHidden() ).toBe( true );
	await preview( page ).evaluate( () => window.scrollTo( 0, document.getElementById( 'services' ).offsetTop ) );
	await expect( preview( page ).locator( '.wpsp-bar' ) ).toBeVisible();
	await expect( preview( page ).locator( '.wpsp-bar__num' ) ).toHaveText( '3/6' );
} );

test( 'Saved as set; leaving with changes asks first', async ( { page } ) => {
	await open( page );
	await page.locator( '.wpsp-segments__item', { hasText: 'Right' } ).click();
	await page.fill( '#wpsp-exclude', '7, 7, x, 12' );
	await page.locator( '.wpsp-points__add' ).click();
	await page.locator( '.wpsp-point__label' ).last().fill( 'Contact' );
	await page.locator( '.wpsp-point__target' ).last().fill( '/contact/' );
	await page.locator( '#submit' ).click();
	await expect( page.locator( '#setting-error-settings_updated' ) ).toBeVisible();
	const now = JSON.parse( wp( 'get' ) );
	expect( [ now.side, now.exclude, now.points ] ).toEqual( [ 'right', [ 7, 12 ], [ { label: 'Contact', target: '/contact/' } ] ] );
	await expect( page.locator( '#wpsp-exclude' ) ).toHaveValue( '7, 12' );

	// Not saved yet: the browser asks.
	await page.fill( '#wpsp-offset', '50' );
	let asked = false;
	page.on( 'dialog', ( dialog ) => {
		asked = dialog.type() === 'beforeunload';
		dialog.dismiss();
	} );
	await page.goto( '/wp-admin/', { timeout: 3000 } ).catch( () => {} );
	expect( asked ).toBe( true );
} );

test( 'Settings → Language: the plugin in Ukrainian, then back in English', async ( { page } ) => {
	const choose = async ( code ) => {
		await page.goto( '/wp-admin/admin.php?page=wp-scroll-progress-settings' );
		await page.selectOption( '#wpsp-language', code );
		await page.locator( '#submit' ).click();
		await expect( page.locator( '#setting-error-settings_updated' ) ).toBeVisible();
	};
	await choose( 'uk' );
	try {
		await expect( page.locator( '.wpsp-settings h1' ) ).toHaveText( 'Налаштування WP Scroll Progress' );
		await expect( page.locator( '#adminmenu .wp-submenu a[href$="page=wp-scroll-progress"]' ) ).toHaveText( 'Лінія' );
		await open( page );
		await expect( page.locator( '.wpsp-line h1' ) ).toHaveText( 'Лінія прогресу прокрутки' );
		await expect( page.locator( '.wpsp-points__add' ) ).toHaveText( 'Додати точку' );
		expect( await preview( page ).locator( 'main h2' ).first().textContent() ).toBe( 'Вступ' );
	} finally {
		await choose( 'en' );
	}
	await expect( page.locator( '.wpsp-settings h1' ) ).toHaveText( 'WP Scroll Progress settings' );
} );
