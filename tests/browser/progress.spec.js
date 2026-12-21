// The plain line (assets/js/progress.js; cases.php "plain", "plain-1",
// "top"): no points, the part read from the top of the page to its end; at
// the side with its marker, or across the top; at the side, it goes across
// the top on a narrow window. Only the plain line goes across the top. And
// "Fade the ends" (cases.php "fade", "top-fade").
const { test, expect } = require( '@playwright/test' );
const { open } = require( './kit' );

function frame( page ) {
	return page.evaluate( () => new Promise( ( done ) => requestAnimationFrame( () => requestAnimationFrame( done ) ) ) );
}

// Scrolls to `share` (0…1) of the page and waits for the line.
async function scrollTo( page, share ) {
	await page.evaluate( ( s ) => window.scrollTo( 0, Math.round( window.wpScrollProgress.maxScroll() * s ) ), share );
	await frame( page );
}

function box( page, selector ) {
	return page.locator( selector ).evaluate( ( el ) => {
		const r = el.getBoundingClientRect();
		return { top: r.top, left: r.left, width: r.width, height: r.height };
	} );
}

test.describe( 'Wide screens', () => {
	test.skip( ( { isMobile } ) => isMobile, 'a wide window' );

	test( 'Plain line: no points, filled as far as the page is read, the marker at its end', async ( { page } ) => {
		const errors = await open( page, 'plain' );
		const line = page.locator( '.wpsp' );
		await expect( page.locator( '.wpsp__track' ) ).toBeVisible();
		await expect( line ).toHaveClass( /wpsp--plain/ );
		await expect( line ).not.toHaveClass( /wpsp--top/ );
		expect( await page.locator( '.wpsp__point' ).count() ).toBe( 0 );
		expect( await page.locator( '.wpsp-bar' ).count() ).toBe( 0 );
		const track = await box( page, '.wpsp__track' );
		expect( Math.round( track.top ) ).toBe( 160 );
		expect( Math.round( track.height ) ).toBe( 480 );
		expect( ( await box( page, '.wpsp__fill' ) ).height ).toBe( 0 );
		for ( const share of [ 0.5, 1 ] ) {
			await scrollTo( page, share );
			expect( Math.abs( ( await box( page, '.wpsp__fill' ) ).height - track.height * share ) ).toBeLessThan( 2 );
		}
		// The marker hangs at the end of the part read.
		const bob = await box( page, '.wpsp__bob svg' );
		expect( Math.abs( bob.top - ( track.top + track.height ) ) ).toBeLessThan( 8 );
		expect( errors ).toEqual( [] );
	} );

	test( 'Plain line: shows on a page with fewer than two sections too', async ( { page } ) => {
		await open( page, 'plain-1' );
		await expect( page.locator( '.wpsp__track' ) ).toBeVisible();
	} );

	test( 'Across the top: the window\'s full width, the line\'s width high, filled from the left', async ( { page } ) => {
		const errors = await open( page, 'top' );
		const line = page.locator( '.wpsp' );
		await expect( line ).toHaveClass( /wpsp--top/ );
		const bar = await box( page, '.wpsp' );
		expect( [ bar.top, bar.left, bar.width, bar.height ] ).toEqual( [ 0, 0, 1280, 4 ] );
		expect( ( await box( page, '.wpsp__fill' ) ).width ).toBe( 0 );
		await scrollTo( page, 0.25 );
		expect( Math.abs( ( await box( page, '.wpsp__fill' ) ).width - 320 ) ).toBeLessThan( 2 );
		await scrollTo( page, 1 );
		expect( Math.round( ( await box( page, '.wpsp__fill' ) ).width ) ).toBe( 1280 );
		await expect( page.locator( '.wpsp__bob' ) ).toBeHidden();
		expect( errors ).toEqual( [] );
	} );

	test( 'The line with points never goes across the top: at the left instead', async ( { page } ) => {
		await open( page, 'top-dots' );
		await expect( page.locator( '.wpsp' ) ).toHaveClass( /wpsp--left/ );
		expect( await page.locator( '.wpsp__point' ).count() ).toBe( 7 );
	} );
} );

test.describe( 'Narrow screens', () => {
	test.skip( ( { isMobile } ) => ! isMobile, 'a phone' );

	test( 'A plain line at the side goes across the top; no bar below', async ( { page } ) => {
		await open( page, 'plain' );
		await expect( page.locator( '.wpsp' ) ).toHaveClass( /wpsp--top/ );
		expect( ( await box( page, '.wpsp' ) ).width ).toBe( 390 );
		expect( await page.locator( '.wpsp-bar' ).count() ).toBe( 0 );
		await scrollTo( page, 0.5 );
		expect( Math.abs( ( await box( page, '.wpsp__fill' ) ).width - 195 ) ).toBeLessThan( 2 );
	} );

	test( 'Across the top on a phone too', async ( { page } ) => {
		await open( page, 'top' );
		await expect( page.locator( '.wpsp' ) ).toBeVisible();
		expect( ( await box( page, '.wpsp' ) ).width ).toBe( 390 );
	} );
} );

test.describe( 'Fade the ends', () => {
	test.skip( ( { isMobile } ) => isMobile, 'a wide window' );

	// The mask of the track and of the part read: [ image, size ].
	function masks( page ) {
		return page.evaluate( () => [ '.wpsp__track', '.wpsp__fill' ].map( ( s ) => {
			const c = getComputedStyle( document.querySelector( s ) );
			return [ c.maskImage || c.webkitMaskImage, c.maskSize || c.webkitMaskSize ];
		} ) );
	}

	test( 'Off: no fade', async ( { page } ) => {
		await open( page, 'default' );
		expect( ( await masks( page ) ).map( ( m ) => m[ 0 ] ) ).toEqual( [ 'none', 'none' ] );
	} );

	test( 'At the side: the track and the part read fade out at both ends, over the track\'s length; the points do not', async ( { page } ) => {
		const errors = await open( page, 'fade' );
		await expect( page.locator( '.wpsp' ) ).toHaveClass( /wpsp--fade/ );
		const track = await box( page, '.wpsp__track' );
		for ( const [ image, size ] of await masks( page ) ) {
			expect( image ).toContain( 'linear-gradient' );
			expect( image ).toContain( '15%' );
			expect( size ).toBe( '100% ' + Math.round( track.height ) + 'px' );
		}
		const point = await page.evaluate( () => getComputedStyle( document.querySelector( '.wpsp__point' ) ).maskImage );
		expect( point ).toBe( 'none' );
		expect( errors ).toEqual( [] );
	} );

	test( 'Across the top: to the left and right', async ( { page } ) => {
		await open( page, 'top-fade' );
		for ( const [ image, size ] of await masks( page ) ) {
			expect( image ).toContain( 'to right' );
			expect( size ).toBe( '1280px 100%' );
		}
	} );
} );
