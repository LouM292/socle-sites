// Tests du site de l'atelier ATENUMIS (identité « Prisme ») :
// pages, accessibilité, discrétion (ni téléphone ni nom de personne), portfolio des démos, formulaire.
// Prérequis : studio wp --path ... socle remplir-demo --demo=atenumis
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { seulementPour } = require( './demo-active' );

seulementPour( 'Atenumis' );

const PAGES = [
	'/',
	'/sites-internet/',
	'/automatisation/',
	'/maintenance/',
	'/sur-mesure/',
	'/methode/',
	'/realisations/',
	'/realisations/cuivrance-plombier-chauffagiste/',
	'/devis/',
	'/mentions-legales/',
	'/confidentialite/',
];

test.describe( 'Pages du site ATENUMIS', () => {
	for ( const adresse of PAGES ) {
		test( `${ adresse } : affichée, un seul titre principal, sans erreur, accessible`, async ( { page } ) => {
			const erreurs = [];
			page.on( 'console', ( msg ) => msg.type() === 'error' && erreurs.push( msg.text() ) );
			page.on( 'pageerror', ( err ) => erreurs.push( err.message ) );

			const reponse = await page.goto( adresse );
			expect( reponse.status() ).toBe( 200 );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			await expect( page.locator( 'html' ) ).toHaveAttribute( 'lang', /^fr/ );
			await expect( page ).toHaveTitle( /ATENUMIS/ );

			const axe = await new AxeBuilder( { page } )
				.withTags( [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa' ] )
				.analyze();
			const problemes = axe.violations.map( ( v ) => `${ v.id } (${ v.nodes.length }) : ${ v.nodes.map( ( n ) => n.target.join( ' ' ) ).slice( 0, 3 ).join( ', ' ) }` );
			expect( problemes, 'Règles d’accessibilité non respectées' ).toEqual( [] );
			expect( erreurs ).toEqual( [] );
		} );
	}

	test( 'les liens internes de chaque page mènent tous à une page existante', async ( { page, request, baseURL } ) => {
		const vus = new Set();
		for ( const adresse of [ '/', '/sites-internet/', '/automatisation/', '/maintenance/', '/sur-mesure/', '/methode/' ] ) {
			await page.goto( adresse );
			const liens = await page.locator( 'a[href]' ).evaluateAll( ( as ) => as.map( ( a ) => a.href ) );
			for ( const lien of liens.filter( ( l ) => l.startsWith( baseURL ) ).map( ( l ) => l.split( '#' )[ 0 ] ) ) {
				if ( vus.has( lien ) ) {
					continue;
				}
				vus.add( lien );
				const reponse = await request.get( lien );
				expect( reponse.status(), lien ).toBeLessThan( 400 );
			}
		}
	} );

	test( 'menu principal : les six rubriques et le bouton devis', async ( { page, isMobile } ) => {
		test.skip( isMobile, 'Menu replié sur mobile.' );
		await page.goto( '/' );
		const menu = page.locator( 'header nav' ).first();
		for ( const rubrique of [ 'Sites internet', 'Automatisation', 'Maintenance', 'Sur-mesure', 'Réalisations', 'Méthode' ] ) {
			await expect( menu.getByRole( 'link', { name: rubrique, exact: true } ) ).toBeVisible();
		}
		await expect( page.locator( 'header .socle-bouton-devis a' ) ).toHaveAttribute( 'href', /\/devis\/$/ );
	} );

	test( 'identité Prisme : polices locales, fond gris clair, aucune requête externe', async ( { page } ) => {
		const externes = [];
		page.on( 'request', ( r ) => /^https?:/.test( r.url() ) && ! /localhost|127\.0\.0\.1/.test( r.url() ) && externes.push( r.url() ) );
		await page.goto( '/' );
		const styles = await page.evaluate( () => ( {
			fond: getComputedStyle( document.body ).backgroundColor,
			police: getComputedStyle( document.body ).fontFamily,
			titres: getComputedStyle( document.querySelector( 'h1' ) ).fontFamily,
		} ) );
		expect( styles.fond ).toBe( 'rgb(244, 245, 249)' );
		expect( styles.police ).toMatch( /Inter/ );
		expect( styles.titres ).toMatch( /Sora/ );
		expect( externes ).toEqual( [] );
	} );

	test( 'les quatre métiers de l’accueil, une couleur chacun, mènent à leur page', async ( { page } ) => {
		await page.goto( '/' );
		const metiers = page.locator( '.socle-pr-metier' );
		await expect( metiers ).toHaveCount( 4 );
		const fonds = await metiers.evaluateAll( ( els ) => els.map( ( e ) => getComputedStyle( e ).backgroundColor ) );
		expect( new Set( fonds ).size ).toBe( 4 );
		for ( const adresse of [ '/automatisation/', '/sites-internet/', '/maintenance/', '/sur-mesure/' ] ) {
			await expect( page.locator( `.socle-pr-metier h3 a[href$="${ adresse }"]` ) ).toHaveCount( 1 );
		}
	} );

	test( 'icône du site, e-mail dans le pied de page, bandeau sans promesse de devis en 48 h', async ( { page } ) => {
		await page.goto( '/' );
		await expect( page.locator( 'link[rel~="icon"]' ).first() ).toHaveAttribute( 'href', /icone/ );
		await expect( page.locator( 'footer .socle-pied-email a' ) ).toHaveAttribute( 'href', /^mailto:/ );
		const donnees = JSON.parse( await page.locator( 'script[type="application/ld+json"]' ).first().textContent() );
		expect( donnees.address ).toBeUndefined();
		await page.goto( '/realisations/' );
		await expect( page.locator( 'main' ) ).toContainText( 'Une réponse sous 48 h ouvrées.' );
		await expect( page.locator( 'main' ) ).not.toContainText( 'Un devis clair, sous 48 h' );
	} );

	test( 'description pour les moteurs et données structurées', async ( { page } ) => {
		for ( const adresse of [ '/', '/sites-internet/', '/automatisation/', '/devis/' ] ) {
			await page.goto( adresse );
			await expect( page.locator( 'meta[name="description"]' ) ).toHaveAttribute( 'content', /.{50,}/ );
		}
		await page.goto( '/' );
		const donnees = JSON.parse( await page.locator( 'script[type="application/ld+json"]' ).first().textContent() );
		expect( donnees[ '@type' ] ).toBe( 'ProfessionalService' );
		expect( donnees.name ).toBe( 'ATENUMIS' );
		expect( donnees.telephone ).toBeUndefined();
	} );
} );

test.describe( 'Vraie entreprise, discrète', () => {
	test( 'pas de mode démo : ni bandeau, ni exclusion des moteurs', async ( { page } ) => {
		await page.goto( '/' );
		await expect( page.locator( '.socle-bandeau-demo' ) ).toHaveCount( 0 );
		await expect( page.locator( 'meta[name="robots"][content*="noindex"]' ) ).toHaveCount( 0 );
	} );

	test( 'aucun téléphone ni bouton d’appel, nulle part', async ( { page } ) => {
		for ( const adresse of [ '/', '/devis/', '/realisations/', '/cette-page-n-existe-pas/' ] ) {
			await page.goto( adresse );
			await expect( page.locator( 'a[href^="tel:"]' ), adresse ).toHaveCount( 0 );
			await expect( page.locator( '.socle-appel' ), adresse ).toHaveCount( 0 );
		}
	} );

	test( 'barre mobile : un seul bouton, vers le devis', async ( { page, isMobile } ) => {
		await page.goto( '/methode/' );
		const barre = page.locator( '.socle-barre-mobile' );
		if ( isMobile ) {
			await expect( barre ).toBeVisible();
			await expect( barre.locator( 'a' ) ).toHaveCount( 1 );
			await expect( barre.locator( 'a' ) ).toHaveAttribute( 'href', /\/devis\/$/ );
		} else {
			await expect( barre ).toBeHidden();
		}
	} );

	test( 'mentions légales : nom de l’exploitant tiré de la fiche, à compléter s’il manque', async ( { page } ) => {
		await page.goto( '/mentions-legales/' );
		const main = page.locator( 'main' );
		await expect( main ).toContainText( 'ATENUMIS' );
		await expect( main ).toContainText( 'Exploitant (entreprise individuelle)' );
		await expect( main ).toContainText( /Réglages > Infos entreprise|EI/ );
	} );
} );

test.describe( 'Réalisations : les démos', () => {
	test( 'deux réalisations, signalées comme démonstrations', async ( { page } ) => {
		await page.goto( '/realisations/' );
		const cartes = page.locator( '.socle-realisations .wp-block-post' );
		await expect( cartes ).toHaveCount( 2 );
		await expect( cartes.first() ).toContainText( 'Démo' );
	} );

	test( 'fiche d’une démo : trois captures d’écran légendées, mention fictive', async ( { page } ) => {
		await page.goto( '/realisations/feuillance-paysagiste/' );
		await expect( page.locator( 'main' ) ).toContainText( 'Site de démonstration' );
		const images = page.locator( 'main .wp-block-gallery img' );
		await expect( images ).toHaveCount( 3 );
		await expect( images.first() ).toHaveAttribute( 'alt', /^Capture d’écran/ );
		await expect( page.locator( 'main .wp-block-gallery figcaption' ).first() ).toContainText( 'Capture d’écran' );
	} );

	test( 'toutes les images ont un texte de remplacement', async ( { page } ) => {
		for ( const adresse of [ '/', '/sites-internet/', '/realisations/' ] ) {
			await page.goto( adresse );
			const sansAlt = await page.locator( 'main img:not([alt])' ).count();
			expect( sansAlt, adresse ).toBe( 0 );
		}
	} );
} );

test.describe( 'Formulaire', () => {
	test( 'mode prestataire de services : « Votre commune », sans type de lieu, e-mail obligatoire, envoi confirmé', async ( { page } ) => {
		await page.goto( '/devis/' );
		await expect( page.getByLabel( 'Type de lieu' ) ).toHaveCount( 0 );
		await expect( page.getByLabel( 'Quand vous rappeler ?' ) ).toHaveCount( 0 );
		await expect( page.getByLabel( 'E-mail *' ) ).toHaveAttribute( 'required', '' );
		await expect( page.getByLabel( 'Téléphone (facultatif)' ) ).not.toHaveAttribute( 'required', '' );
		await page.getByLabel( 'Site internet', { exact: true } ).check();
		await page.getByLabel( 'Création d’un site', { exact: true } ).check();
		await page.getByLabel( 'Votre commune *' ).fill( 'Brest' );
		await page.getByLabel( 'Décrivez votre besoin *' ).fill( 'Test automatique : site vitrine pour une menuiserie.' );
		await page.getByLabel( 'Nom *' ).fill( 'Test automatique' );
		await page.getByLabel( 'E-mail *' ).fill( 'test@exemple.fr' );
		await page.getByLabel( /J’accepte/ ).check();
		await page.waitForTimeout( 3200 );
		await page.getByRole( 'button', { name: /Envoyer/ } ).click();
		await expect( page ).toHaveURL( /devis=merci/ );
		await expect( page.locator( '.socle-devis__merci' ) ).toContainText( 'par e-mail' );
	} );
} );
