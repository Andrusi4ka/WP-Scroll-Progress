// Scroll Progress → Line in the admin: the menu of groups, the live preview
// (follows the form, keeps its place, three devices), rows that depend on
// another field, the pages picker, the points typed by hand, saving, and the
// unsaved-changes question. Logs in through wp.php (command line); the saved
// settings and the plugin's language are put back (English while it runs).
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

// Only where these tests run: a skipped project (the phone) must not put the
// settings back while they run in another worker.
let saved, language;
test.beforeAll( ( {}, info ) => {
	if ( info.project.use.isMobile ) {
		return;
	}
	saved = path.join( os.tmpdir(), 'wpsp-line-' + process.pid + '.json' );
	fs.writeFileSync( saved, wp( 'get' ) );
	language = wp( 'language' ).trim();
	wp( 'language', 'en' );
} );
test.afterAll( () => {
	if ( ! saved ) {
		return;
	}
	wp( 'put', saved );
	wp( 'language', language );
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

// Shows a group of the menu (General, Points, Line, Marker, Phones).
async function group( page, name ) {
	await page.locator( `.wpsp-menu__item[data-group="${ name }"]` ).click();
	await expect( page.locator( `#wpsp-group-${ name }` ) ).toBeVisible();
}

test( 'The menu shows one group at a time and remembers it', async ( { page } ) => {
	await open( page );
	await expect( page.locator( '.wpsp-section:visible' ) ).toHaveCount( 1 );
	await expect( page.locator( '#wpsp-group-general' ) ).toBeVisible();
	await group( page, 'marker' );
	await expect( page.locator( '.wpsp-section:visible' ) ).toHaveCount( 1 );
	await expect( page.locator( '.wpsp-menu__item[data-group="marker"]' ) ).toHaveAttribute( 'aria-current', 'true' );
	await expect( page.locator( '.wpsp-menu__item[data-group="general"]' ) ).toHaveAttribute( 'aria-current', 'false' );
	const loaded = fresh( page );
	await page.reload();
	await loaded;
	await expect( page.locator( '#wpsp-group-marker' ) ).toBeVisible();
	// The save button stays under the menu.
	await expect( page.locator( '.wpsp-editor__main #submit' ) ).toBeVisible();
} );

test( 'The preview shows the line, follows a change and keeps its place', async ( { page } ) => {
	const errors = await open( page );
	expect( await preview( page ).locator( '.wpsp__point' ).count() ).toBe( 6 );
	await preview( page ).evaluate( () => window.scrollTo( 0, 1500 ) );
	await page.waitForTimeout( 300 );
	await group( page, 'line' );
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
	await group( page, 'points' );
	const headings = page.locator( '[data-wpsp-when="source=headings"]' );
	await expect( headings ).toBeVisible();
	await page.selectOption( '#wpsp-source', 'none' );
	await expect( headings ).toBeHidden();
	await expect( page.locator( '[data-wpsp-when="source=headings|sections"]' ).first() ).toBeHidden();
	await group( page, 'marker' );
	await page.locator( '.wpsp-markers__item', { hasText: 'None' } ).click();
	for ( const row of await page.locator( '[data-wpsp-when="marker=plumb|drop|circle|arrow"]' ).all() ) {
		await expect( row ).toBeHidden();
	}
	// The marker tiles are drawn with the site's own shapes.
	expect( await page.locator( '.wpsp-markers__tile svg' ).count() ).toBe( 4 );
	await group( page, 'phones' );
	await page.locator( '.wpsp-switch', { has: page.locator( '#wpsp-bar' ) } ).click();
	await expect( page.locator( '#wpsp-bar' ) ).not.toBeChecked();
	await expect( page.locator( '[data-wpsp-when="bar=1"]' ).first() ).toBeHidden();
} );

test( 'Line → Type: a plain line has no Points in the menu, and only it may go across the top', async ( { page } ) => {
	await open( page );
	const top = page.locator( '#wpsp-group-line .wpsp-segments__item', { hasText: /^Top$/ } );
	const points = page.locator( '.wpsp-menu__item[data-group="points"]' );
	await group( page, 'line' );
	await expect( top ).toBeHidden();
	await expect( points ).toBeVisible();
	// No label over the sides: the block's title says it.
	await expect( page.locator( '#wpsp-group-line .wpsp-field', { has: page.locator( 'input[value="left"]' ) } ).locator( '.wpsp-field__label' ) ).toHaveCount( 0 );

	let loaded = fresh( page );
	await page.locator( '.wpsp-segments__item', { hasText: 'Plain line' } ).click();
	await loaded;
	await expect( points ).toBeHidden();
	expect( await preview( page ).locator( '.wpsp.wpsp--plain' ).count() ).toBe( 1 );
	expect( await preview( page ).locator( '.wpsp__point' ).count() ).toBe( 0 );
	await expect( page.locator( '#wpsp-offset' ) ).toBeVisible();
	await expect( page.locator( '#wpsp-point-size' ) ).toBeHidden();
	await group( page, 'marker' );
	await expect( page.locator( '.wpsp-markers' ) ).toBeVisible();
	await expect( page.locator( '#wpsp-tooltips' ) ).toBeHidden();

	await group( page, 'line' );
	loaded = fresh( page );
	await top.click();
	await loaded;
	expect( await preview( page ).locator( '.wpsp.wpsp--top' ).count() ).toBe( 1 );
	await expect( page.locator( '#wpsp-offset' ) ).toBeHidden();
	await expect( page.locator( '#wpsp-line-width' ) ).toBeVisible();
	await group( page, 'marker' );
	await expect( page.locator( '.wpsp-markers' ) ).toBeHidden();
	await expect( page.locator( '#wpsp-group-marker .wpsp-note' ) ).toBeVisible();
	await group( page, 'phones' );
	await expect( page.locator( '#wpsp-min-width' ) ).toBeHidden();
	await expect( page.locator( '#wpsp-group-phones .wpsp-note' ) ).toBeVisible();

	// Back to the line with points: Points again, no Top, the line at the left.
	await group( page, 'line' );
	loaded = fresh( page );
	await page.locator( '.wpsp-segments__item', { hasText: 'With points' } ).click();
	await loaded;
	await expect( points ).toBeVisible();
	await expect( top ).toBeHidden();
	await expect( page.locator( '#wpsp-group-line input[value="left"]' ) ).toBeChecked();
	await expect( page.locator( '#wpsp-offset' ) ).toBeVisible();
	expect( await preview( page ).locator( '.wpsp.wpsp--left' ).count() ).toBe( 1 );
} );

test( 'A plain line saved, the page opens on General even if Points was open last', async ( { page } ) => {
	await open( page );
	await group( page, 'points' );
	await group( page, 'line' );
	await page.locator( '.wpsp-segments__item', { hasText: 'Plain line' } ).click();
	await page.evaluate( () => localStorage.setItem( 'wpScrollProgressGroup', 'points' ) );
	await page.locator( '#submit' ).click();
	await expect( page.locator( '#setting-error-settings_updated' ) ).toBeVisible();
	await expect( page.locator( '.wpsp-menu__item[data-group="points"]' ) ).toBeHidden();
	await expect( page.locator( '#wpsp-group-general' ) ).toBeVisible();
	await expect( page.locator( '#wpsp-group-points' ) ).toBeHidden();
	// Back as it was for the tests after this one.
	await group( page, 'line' );
	await page.locator( '.wpsp-segments__item', { hasText: 'With points' } ).click();
	await page.locator( '#submit' ).click();
	await expect( page.locator( '#setting-error-settings_updated' ) ).toBeVisible();
} );

test( 'Marker and Phones: the size, the name on hover and the bar\'s border, shown only when they apply', async ( { page } ) => {
	await open( page );
	await group( page, 'marker' );
	await expect( page.locator( '#wpsp-marker-size' ) ).toBeVisible();
	await expect( page.locator( '#wpsp-text-size' ) ).toBeVisible();
	const tip = page.locator( '#wpsp-group-marker .wpsp-block[data-wpsp-when="type=sections tooltips=1"]' );
	await expect( tip ).toBeVisible();
	// No border yet: no border color.
	await expect( page.locator( '#wpsp-tip-border-color' ) ).toBeHidden();
	await page.fill( '#wpsp-tip-border', '2' );
	await page.locator( '#wpsp-tip-border' ).dispatchEvent( 'change' );
	await expect( page.locator( '#wpsp-tip-border-color' ) ).toBeVisible();
	await page.locator( '.wpsp-switch', { has: page.locator( '#wpsp-tooltips' ) } ).click();
	await expect( tip ).toBeHidden();
	// A smaller marker in the preview.
	const loaded = fresh( page );
	await page.fill( '#wpsp-marker-size', '16' );
	await page.locator( '#wpsp-marker-size' ).dispatchEvent( 'change' );
	await loaded;
	expect( Math.round( ( await preview( page ).locator( '.wpsp__bob' ).boundingBox() ).width ) ).toBe( 16 );

	await group( page, 'phones' );
	for ( const id of [ '#wpsp-bar-size', '#wpsp-bar-border', '#wpsp-bar-radius', '#wpsp-bar-shadow' ] ) {
		await expect( page.locator( id ) ).toBeVisible();
	}
	await expect( page.locator( '#wpsp-bar-border-color' ) ).toBeHidden();
	await page.locator( '.wpsp-switch', { has: page.locator( '#wpsp-bar' ) } ).click();
	await expect( page.locator( '#wpsp-bar-size' ) ).toBeHidden();
	await expect( page.locator( '#wpsp-bar-shadow' ) ).toBeHidden();
} );

test( 'Pages: All, or the pages ticked; search; closes on Esc', async ( { page } ) => {
	await open( page );
	const toggle = page.locator( '.wpsp-pages__toggle' );
	const panel = page.locator( '.wpsp-pages__panel' );
	const all = page.locator( '.wpsp-pages__all' );
	const first = page.locator( '.wpsp-pages__list input' ).first();
	await expect( toggle ).toHaveText( 'All pages' );
	await toggle.click();
	await expect( panel ).toBeVisible();
	await expect( toggle ).toHaveAttribute( 'aria-expanded', 'true' );
	await expect( all ).toBeChecked();
	const title = ( await page.locator( '.wpsp-pages__item label' ).first().textContent() ).trim();
	await first.check();
	await expect( all ).not.toBeChecked();
	await expect( toggle ).toHaveText( title );
	await all.check();
	await expect( first ).not.toBeChecked();
	await expect( toggle ).toHaveText( 'All pages' );
	await page.fill( '.wpsp-pages__search', 'no page is called this' );
	await expect( page.locator( '.wpsp-pages__list .wpsp-pages__item:visible' ) ).toHaveCount( 0 );
	await expect( page.locator( '.wpsp-pages__item--all' ) ).toBeVisible();
	await expect( page.locator( '.wpsp-pages__none' ) ).toBeVisible();
	await page.keyboard.press( 'Escape' );
	await expect( panel ).toBeHidden();
	await expect( toggle ).toBeFocused();
} );

test( 'Points by hand: added, moved, removed, numbered in order; links below the line', async ( { page } ) => {
	await open( page );
	await group( page, 'points' );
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

test( 'Three devices: the phone has no line, the bar once a section is reached', async ( { page } ) => {
	await open( page );
	const sizes = { desktop: 1280, tablet: 820, mobile: 390 };
	for ( const device of [ 'tablet', 'mobile' ] ) {
		await page.locator( `button[data-device="${ device }"]` ).click();
		await expect( page.locator( `button[data-device="${ device }"]` ) ).toHaveAttribute( 'aria-pressed', 'true' );
		await expect( page.locator( `img.wpsp-preview__device[data-device="${ device }"]` ) ).toBeVisible();
		await expect( page.locator( '.wpsp-preview__device:visible' ) ).toHaveCount( 1 );
		await page.waitForTimeout( 300 );
		expect( await preview( page ).evaluate( () => window.innerWidth ) ).toBe( sizes[ device ] );
	}
	// The device drawn fits in the window.
	const box = await page.locator( '.wpsp-preview__stage' ).boundingBox();
	expect( box.height ).toBeLessThanOrEqual( 1000 );
	expect( await preview( page ).locator( '.wpsp' ).isHidden() ).toBe( true );
	await preview( page ).evaluate( () => window.scrollTo( 0, document.getElementById( 'services' ).offsetTop ) );
	await expect( preview( page ).locator( '.wpsp-bar' ) ).toBeVisible();
	await expect( preview( page ).locator( '.wpsp-bar__num' ) ).toHaveText( '3/6' );
} );

test( 'Saved as set; leaving with changes asks first', async ( { page } ) => {
	await open( page );
	await page.locator( '.wpsp-pages__toggle' ).click();
	const first = page.locator( '.wpsp-pages__list input' ).first();
	const id = Number( await first.getAttribute( 'value' ) );
	await first.check();
	await page.keyboard.press( 'Escape' );
	await group( page, 'line' );
	await page.locator( '.wpsp-segments__item', { hasText: 'Right' } ).click();
	await group( page, 'points' );
	await page.locator( '.wpsp-points__add' ).click();
	await page.locator( '.wpsp-point__label' ).last().fill( 'Contact' );
	await page.locator( '.wpsp-point__target' ).last().fill( '/contact/' );
	await page.locator( '#submit' ).click();
	await expect( page.locator( '#setting-error-settings_updated' ) ).toBeVisible();
	const now = JSON.parse( wp( 'get' ) );
	expect( [ now.side, now.pages, now.points ] ).toEqual( [ 'right', [ id ], [ { label: 'Contact', target: '/contact/' } ] ] );
	await expect( page.locator( '#wpsp-group-points' ) ).toBeVisible();
	await expect( page.locator( `.wpsp-pages__list input[value="${ id }"]` ) ).toBeChecked();

	// Not saved yet: the browser asks.
	await group( page, 'line' );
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
		await expect( page.locator( '.wpsp-menu__item[data-group="general"]' ) ).toHaveText( 'Загальне' );
		await expect( page.locator( '.wpsp-pages__item--all' ) ).toHaveText( 'Усі сторінки' );
		expect( await preview( page ).locator( 'main h2' ).first().textContent() ).toBe( 'Вступ' );
	} finally {
		await choose( 'en' );
	}
	await expect( page.locator( '.wpsp-settings h1' ) ).toHaveText( 'WP Scroll Progress settings' );
} );
