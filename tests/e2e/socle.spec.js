// Premier test automatique du socle.
// Prérequis : le site testé a le thème Socle, l'extension Socle – fonctions
// et les données de démo (studio wp socle remplir-demo).
const { test, expect } = require( '@playwright/test' );

test.describe( 'Accueil', () => {
	test( 'la page répond, sans erreur dans la console', async ( { page } ) => {
		const erreurs = [];
		page.on( 'console', ( msg ) => msg.type() === 'error' && erreurs.push( msg.text() ) );
		page.on( 'pageerror', ( err ) => erreurs.push( err.message ) );

		const reponse = await page.goto( '/' );
		expect( reponse.status() ).toBe( 200 );
		await expect( page.locator( 'h1' ).first() ).toBeVisible();
		expect( erreurs ).toEqual( [] );
	} );

	test( 'le téléphone vient de la fiche Infos entreprise', async ( { page } ) => {
		test.skip( process.env.SOCLE_DEMO === 'Atenumis', 'Le site ATENUMIS n’affiche pas de téléphone (voir atenumis.spec.js).' );
		await page.goto( '/' );
		const bouton = page.locator( 'header .socle-appel a' );
		await expect( bouton ).toHaveAttribute( 'href', /^tel:\+33\d{9}$/ );
		await expect( bouton ).toHaveText( /\d{2} \d{2} \d{2} \d{2} \d{2}/ );
		await expect( page.locator( 'footer .socle-telephone' ) ).toHaveText( /\d{2} \d{2}/ );
	} );

	test( 'mode démo : bandeau visible et site non indexé', async ( { page } ) => {
		test.skip( process.env.SOCLE_DEMO === 'Atenumis', 'Le site ATENUMIS est une vraie entreprise : pas de mode démo.' );
		await page.goto( '/' );
		await expect( page.locator( '.socle-bandeau-demo' ) ).toContainText( 'Site de démonstration' );
		await expect( page.locator( 'meta[name="robots"]' ) ).toHaveAttribute( 'content', /noindex/ );
	} );

	test( 'données structurées présentes et lisibles', async ( { page } ) => {
		await page.goto( '/' );
		const brut = await page.locator( 'script[type="application/ld+json"]' ).first().textContent();
		const donnees = JSON.parse( brut );
		expect( donnees[ '@type' ] ).toBeTruthy();
		expect( donnees.telephone || donnees.email ).toBeTruthy();
	} );
} );

test( 'une adresse inconnue renvoie une vraie page 404', async ( { page } ) => {
	const reponse = await page.goto( '/cette-page-n-existe-pas/' );
	expect( reponse.status() ).toBe( 404 );
	await expect( page.locator( 'h1' ) ).toHaveText( 'Page introuvable' );
} );
