// The bar on narrow screens (fixture.php): hidden until the first section,
// "3/7 Stories" after, and the list of the sections it opens.
const { test, expect } = require( '@playwright/test' );
const { open, scrollToStop } = require( './kit' );

test.skip( ( { isMobile } ) => ! isMobile, 'the bar is for narrow screens' );

test( 'No line; the bar once the first section is reached, with the current one', async ( { page } ) => {
	const errors = await open( page, 'default' );
	await expect( page.locator( '.wpsp' ) ).toBeHidden();
	await expect( page.locator( '.wpsp-bar' ) ).toBeHidden();
	await scrollToStop( page, 2 );
	await expect( page.locator( '.wpsp-bar' ) ).toBeVisible();
	await expect( page.locator( '.wpsp-bar__num' ) ).toHaveText( '3/7' );
	await expect( page.locator( '.wpsp-bar__text' ) ).toHaveText( 'Stories' );
	expect( errors ).toEqual( [] );
} );

test( 'The list: opens on the current section, Escape closes it and gives the focus back', async ( { page } ) => {
	await open( page, 'default' );
	await scrollToStop( page, 3 );
	await page.locator( '.wpsp-bar__open' ).click();
	const sheet = page.getByRole( 'dialog', { name: 'Sections' } );
	await expect( sheet ).toBeVisible();
	await expect( sheet.locator( '[aria-current="location"]' ) ).toHaveText( 'The client area' );
	await expect( sheet.locator( '[aria-current="location"]' ) ).toBeFocused();
	await page.keyboard.press( 'Escape' );
	await expect( sheet ).toBeHidden();
	await expect( page.locator( '.wpsp-bar__open' ) ).toBeFocused();
} );

test( 'The list: Tab stays in it; a section in it goes there and closes it', async ( { page } ) => {
	await open( page, 'default' );
	await scrollToStop( page, 1 );
	await page.locator( '.wpsp-bar__open' ).click();
	const sheet = page.getByRole( 'dialog', { name: 'Sections' } );
	await sheet.locator( 'a' ).last().focus();
	await page.keyboard.press( 'Tab' );
	await expect( sheet.getByRole( 'button', { name: 'Close' } ) ).toBeFocused();

	await sheet.getByRole( 'link', { name: 'Photos' } ).click();
	await expect( sheet ).toBeHidden();
	await expect( page.locator( '.wpsp-bar__text' ) ).toHaveText( 'Photos' );
} );
