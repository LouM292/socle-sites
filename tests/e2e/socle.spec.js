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

test( 'page 404 : tous les liens proposés mènent à une page existante', async ( { page, request } ) => {
	await page.goto( '/cette-page-n-existe-pas/' );
	const liens = await page.locator( 'main a[href]:not([href^="tel:"])' ).evaluateAll( ( as ) => as.map( ( a ) => a.href ) );
	expect( liens.length ).toBeGreaterThan( 1 );
	for ( const lien of liens ) {
		expect( ( await request.get( lien ) ).status(), lien ).toBe( 200 );
	}
} );

test( 'aperçu de partage : titre, description et adresse sur l’accueil, photo sur une réalisation', async ( { page } ) => {
	const balise = ( nom ) => page.locator( `meta[property="og:${ nom }"]` );
	await page.goto( '/' );
	await expect( balise( 'title' ) ).toHaveAttribute( 'content', /.{10,}/ );
	await expect( balise( 'description' ) ).toHaveAttribute( 'content', /.{50,}/ );
	await expect( balise( 'url' ) ).toHaveAttribute( 'content', /^https?:/ );
	await page.goto( '/realisations/' );
	await expect( page.locator( 'link[rel="canonical"]' ) ).toHaveCount( 1 );
	await page.locator( '.socle-realisations h2 a' ).first().click();
	await expect( balise( 'image' ) ).toHaveAttribute( 'content', /^https?:.+\.(webp|jpe?g|png)$/ );
	await expect( page.locator( 'meta[name="description"]' ) ).toHaveAttribute( 'content', /.{50,}/ );
} );

// Toutes les pages et réalisations publiées, quelle que soit la démo : la liste vient du site lui-même.
test( 'aucun message d’erreur PHP ni police « machine à écrire », sur aucune page', async ( { page, request } ) => {
	test.setTimeout( 120000 );
	const adresses = [ '/realisations/', '/page-qui-n-existe-pas/' ];
	for ( const type of [ 'pages', 'realisation' ] ) {
		const reponse = await request.get( `/?rest_route=/wp/v2/${ type }&per_page=100&_fields=link` );
		expect( reponse.ok(), type ).toBe( true );
		adresses.push( ...( await reponse.json() ).map( ( { link } ) => new URL( link ).pathname ) );
	}
	for ( const adresse of adresses ) {
		// Visible seulement si le site affiche les erreurs (WP_DEBUG_DISPLAY), comme dans Studio.
		const html = await ( await page.goto( adresse, { waitUntil: 'domcontentloaded' } ) ).text();
		expect( html.match( /(Warning|Notice|Deprecated|(Fatal|Parse) error)(<\/b>)?: .{0,300}/ )?.[ 0 ], adresse ).toBeUndefined();
		const fautifs = await page.evaluate( () => [ ...document.querySelectorAll( 'body, body *' ) ]
			.filter( ( e ) => /mono|consolas|courier/i.test( getComputedStyle( e ).fontFamily ) )
			.map( ( e ) => `${ e.tagName } ${ e.getAttribute( 'class' ) }` ) );
		expect( fautifs, adresse ).toEqual( [] );
	}
} );
