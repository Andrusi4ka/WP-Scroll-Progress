// The line on wide screens (fixture.php, cases.php): its points, where they
// stand, the line reaching a point just as its section becomes current,
// clicks, the side, the links typed by hand, the marker and its swing.
const { test, expect } = require( '@playwright/test' );
const { open, scrollToStop, points, pointY, fillEnd } = require( './kit' );

test.skip( ( { isMobile } ) => isMobile, 'the line is for wide screens' );

test( 'Points: the headings of <main>, not the header, footer or a hidden one; the plugin\'s files', async ( { page } ) => {
	const errors = await open( page, 'default' );
	expect( await points( page ) ).toEqual( [ 'Who we are', 'What we do', 'Stories', 'The client area', 'Our experts', 'Photos', 'Where to start' ] );
	const files = await page.evaluate( () => performance.getEntriesByType( 'resource' ).map( ( e ) => e.name ).filter( ( n ) => n.includes( '/wp-scroll-progress/assets/' ) ).map( ( n ) => n.replace( /\?.*/, '' ).split( '/' ).pop() ).sort() );
	expect( files ).toEqual( [ 'bar.js', 'frontend.css', 'frontend.js', 'line.js', 'marker.js', 'points.js', 'progress.js' ] );
	// Each heading got an id to link to.
	expect( await page.locator( '.wpsp__point' ).first().getAttribute( 'href' ) ).toBe( '#wpsp-who-we-are' );
	expect( errors ).toEqual( [] );
} );

test( 'At the top nothing is passed; the line reaches a point just as its section becomes current', async ( { page } ) => {
	await open( page, 'default' );
	expect( await page.locator( '.wpsp__point.is-passed' ).count() ).toBe( 0 );
	expect( Math.round( ( await fillEnd( page ) ) - ( await page.locator( '.wpsp__track' ).evaluate( ( t ) => t.getBoundingClientRect().top ) ) ) ).toBe( 0 );
	for ( const i of [ 2, 4, 6 ] ) {
		await scrollToStop( page, i );
		await expect( page.locator( '.wpsp__point[aria-current="location"]' ) ).toHaveAttribute( 'aria-label', ( await points( page ) )[ i ] );
		expect( await page.locator( '.wpsp__point.is-passed' ).count() ).toBe( i + 1 );
		expect( Math.abs( ( await fillEnd( page ) ) - ( await pointY( page, i ) ) ) ).toBeLessThan( 2 );
	}
} );

test( 'Proportional places follow the page; even ones are evenly apart', async ( { page } ) => {
	const gaps = async () => {
		const ys = [];
		for ( let i = 0; i < 7; i++ ) {
			ys.push( await pointY( page, i ) );
		}
		return ys.slice( 1 ).map( ( y, i ) => Math.round( y - ys[ i ] ) );
	};
	await open( page, 'default' );
	const proportional = await gaps();
	expect( Math.max( ...proportional ) - Math.min( ...proportional ) ).toBeGreaterThan( 20 );

	await open( page, 'even' );
	const even = await gaps();
	expect( Math.max( ...even ) - Math.min( ...even ) ).toBeLessThanOrEqual( 1 );
	// Even: still reached just as the section becomes current.
	await scrollToStop( page, 3 );
	expect( Math.abs( ( await fillEnd( page ) ) - ( await pointY( page, 3 ) ) ) ).toBeLessThan( 2 );
} );

test( 'A click on a point goes to its section, keeps its address, moves the focus there', async ( { page } ) => {
	await open( page, 'default' );
	await page.locator( '.wpsp__point' ).nth( 4 ).click();
	await expect.poll( () => page.evaluate( () => Math.round( document.getElementById( 'wpsp-our-experts' ).getBoundingClientRect().top ) ) ).toBeLessThan( 5 );
	expect( page.url() ).toContain( '#wpsp-our-experts' );
	expect( await page.evaluate( () => document.activeElement.id ) ).toBe( 'wpsp-our-experts' );
	await expect( page.locator( '.wpsp__point[aria-current="location"]' ) ).toHaveAttribute( 'aria-label', 'Our experts' );
} );

test( 'The name on hover and on Tab', async ( { page } ) => {
	await open( page, 'default' );
	const tip = page.locator( '.wpsp__point' ).nth( 1 ).locator( '.wpsp__tip' );
	await expect( tip ).toHaveCSS( 'opacity', '0' );
	await page.locator( '.wpsp__point' ).nth( 1 ).hover();
	await expect( tip ).toHaveCSS( 'opacity', '1' );
	await page.mouse.move( 600, 600 );
	await page.locator( '.wpsp__point' ).nth( 0 ).focus();
	await page.keyboard.press( 'Tab' );
	await expect( tip ).toHaveCSS( 'opacity', '1' );
} );

test( 'Right side, a drop and the current name beside it', async ( { page } ) => {
	await open( page, 'right' );
	const box = await page.locator( '.wpsp' ).boundingBox();
	expect( box.x ).toBeGreaterThan( 1200 );
	expect( await page.locator( '.wpsp__marker--drop' ).count() ).toBe( 1 );
	await scrollToStop( page, 2 );
	await expect( page.locator( '.wpsp__label' ) ).toHaveText( 'Stories' );
} );

test( 'Points typed by hand: anchors on the line, a link below it (never passed), a missing anchor left out', async ( { page } ) => {
	const errors = await open( page, 'links' );
	expect( await points( page ) ).toEqual( [ 'Start', 'Photos', 'Contact' ] );
	const link = page.locator( '.wpsp__point--link' );
	expect( await link.getAttribute( 'href' ) ).toBe( '/contact/' );
	const trackEnd = await page.locator( '.wpsp__track' ).evaluate( ( t ) => t.getBoundingClientRect().bottom );
	expect( await pointY( page, 2 ) ).toBeGreaterThan( trackEnd );
	await page.evaluate( () => window.scrollTo( 0, document.documentElement.scrollHeight ) );
	await expect( page.locator( '.wpsp__point.is-passed' ) ).toHaveCount( 2 );
	await expect( link ).not.toHaveClass( /is-passed/ );
	expect( errors ).toEqual( [] );
} );

test( 'Other ways to find the points: sections, and a wrong area selector (the page instead)', async ( { page } ) => {
	await open( page, 'sections' );
	expect( await points( page ) ).toEqual( [ 'Part 1', 'Part 2', 'Part 3', 'Part 4', 'Part 5', 'Part 6', 'Part 7' ] );
	expect( await page.locator( '.wpsp__point' ).first().getAttribute( 'href' ) ).toBe( '#part-1' );

	const errors = await open( page, 'bad-area' );
	expect( ( await points( page ) ).length ).toBe( 7 );
	expect( errors ).toEqual( [] );
} );

test( 'Fewer than two points: no line at all', async ( { page } ) => {
	const errors = await open( page, 'one' );
	expect( await page.locator( '.wpsp, .wpsp-bar' ).count() ).toBe( 0 );
	expect( errors ).toEqual( [] );
} );

test( 'No marker, no swing, no names', async ( { page } ) => {
	await open( page, 'still' );
	expect( await page.locator( '.wpsp__marker' ).count() ).toBe( 0 );
	expect( await page.locator( '.wpsp__tip' ).count() ).toBe( 0 );
	// Its name is still there for screen readers.
	expect( await page.locator( '.wpsp__point' ).first().getAttribute( 'aria-label' ) ).toBe( 'Who we are' );
} );

test( 'The marker swings when the page scrolls, then hangs still', async ( { page } ) => {
	await open( page, 'default' );
	const angle = () => page.locator( '.wpsp__bob' ).evaluate( ( b ) => parseFloat( ( /rotate\((-?[\d.]+)deg\)/.exec( b.style.transform ) || [ 0, 0 ] )[ 1 ] ) );
	await page.mouse.move( 600, 400 );
	await page.mouse.wheel( 0, 900 );
	await expect.poll( async () => Math.abs( await angle() ), { intervals: [ 30 ], timeout: 2000 } ).toBeGreaterThan( 0.5 );
	await expect.poll( angle, { timeout: 8000 } ).toBe( 0 );
} );

test.describe( 'With "reduce motion"', () => {
	test.use( { contextOptions: { reducedMotion: 'reduce' } } );

	test( 'the marker never swings', async ( { page } ) => {
		await open( page, 'default' );
		await page.mouse.move( 600, 400 );
		const seen = [];
		for ( let i = 0; i < 6; i++ ) {
			await page.mouse.wheel( 0, 300 );
			seen.push( await page.locator( '.wpsp__bob' ).evaluate( ( b ) => b.style.transform ) );
		}
		seen.forEach( ( t ) => expect( t ).toMatch( /rotate\(0(\.0+)?deg\)/ ) );
	} );
} );

test( 'Sizes and the name\'s box as set: the marker, the names\' text, a name with no background', async ( { page } ) => {
	await open( page, 'default' );
	const plain = await page.locator( '.wpsp__bob' ).boundingBox();
	expect( [ Math.round( plain.width ), Math.round( plain.height ) ] ).toEqual( [ 24, 32 ] );
	await expect( page.locator( '.wpsp__tip' ).first() ).toHaveCSS( 'background-color', 'rgb(29, 35, 39)' );

	await open( page, 'styled' );
	const bob = await page.locator( '.wpsp__bob' ).boundingBox();
	expect( [ Math.round( bob.width ), Math.round( bob.height ) ] ).toEqual( [ 40, 53 ] );
	await scrollToStop( page, 2 );
	const label = page.locator( '.wpsp__label' );
	await expect( label ).toHaveCSS( 'font-size', '18px' );
	// Beside the marker, not over it.
	expect( ( await label.boundingBox() ).x ).toBeGreaterThanOrEqual( bob.x + bob.width );
	const tip = page.locator( '.wpsp__tip' ).first();
	await expect( tip ).toHaveCSS( 'font-size', '18px' );
	await expect( tip ).toHaveCSS( 'background-color', 'rgba(0, 0, 0, 0)' );
	await expect( tip ).toHaveCSS( 'color', 'rgb(18, 52, 86)' );
	await expect( tip ).toHaveCSS( 'border-top-width', '2px' );
	await expect( tip ).toHaveCSS( 'border-top-color', 'rgb(255, 0, 0)' );
	await expect( tip ).toHaveCSS( 'border-top-left-radius', '0px' );
} );
