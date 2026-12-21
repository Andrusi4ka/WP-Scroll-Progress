// Helpers of the browser tests: open a case of fixture.php, scroll to the
// moment a section becomes current, read the points and the line.
const path = require( 'path' );

const FIXTURE = '/wp-content/plugins/' + path.basename( path.resolve( __dirname, '../..' ) ) + '/tests/browser/fixture.php';

// Opens a case; returns the list of the page's errors (filled as they come).
async function open( page, name ) {
	const errors = [];
	page.on( 'pageerror', ( e ) => errors.push( e.message ) );
	page.on( 'console', ( m ) => {
		if ( m.type() === 'error' ) {
			errors.push( m.text() );
		}
	} );
	await page.goto( FIXTURE + '?case=' + name );
	await page.waitForLoadState( 'load' );
	// The line measures again after load: one frame for it.
	await page.evaluate( () => new Promise( ( done ) => requestAnimationFrame( () => requestAnimationFrame( done ) ) ) );
	return errors;
}

// Scrolls to where section `i` becomes the current one, and waits for the line.
async function scrollToStop( page, i ) {
	await page.evaluate( ( n ) => {
		const api = window.wpScrollProgress;
		const page = api.findPoints( window.wpScrollProgressConfig ).filter( ( p ) => ! p.link );
		window.scrollTo( 0, Math.ceil( api.stops( page )[ n ] ) );
	}, i );
	await page.evaluate( () => new Promise( ( done ) => requestAnimationFrame( () => requestAnimationFrame( done ) ) ) );
}

function points( page ) {
	return page.locator( '.wpsp__point' ).evaluateAll( ( list ) => list.map( ( a ) => a.getAttribute( 'aria-label' ) ) );
}

// The middle of point `i`, in the window.
function pointY( page, i ) {
	return page.locator( '.wpsp__point' ).nth( i ).evaluate( ( a ) => {
		const box = a.getBoundingClientRect();
		return box.top + box.height / 2;
	} );
}

function fillEnd( page ) {
	return page.locator( '.wpsp__fill' ).evaluate( ( f ) => f.getBoundingClientRect().bottom );
}

module.exports = { open, scrollToStop, points, pointY, fillEnd };
