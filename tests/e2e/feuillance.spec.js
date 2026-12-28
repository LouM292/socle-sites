// Tests de la démo Feuillance (paysagiste fictif, identité « Bocage ») :
// pages, accessibilité, photos créditées, contenus fictifs, carte de zone, formulaire.
// Prérequis : studio wp --path ... socle remplir-demo --demo=feuillance
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { seulementPour } = require( './demo-active' );

seulementPour( 'Feuillance' );

const PAGES = [
	'/',
	'/creer-un-jardin/',
	'/entretenir/',
	'/l-atelier/',
	'/realisations/',
	'/realisations/bassin-naturel-et-cascade/',
	'/devis/',
	'/mentions-legales/',
	'/confidentialite/',
];

test.describe( 'Pages de la démo Feuillance', () => {
	for ( const adresse of PAGES ) {
		test( `${ adresse } : affichée, un seul titre principal, sans erreur, accessible`, async ( { page } ) => {
			const erreurs = [];
			page.on( 'console', ( msg ) => msg.type() === 'error' && erreurs.push( msg.text() ) );
			page.on( 'pageerror', ( err ) => erreurs.push( err.message ) );

			const reponse = await page.goto( adresse );
			expect( reponse.status() ).toBe( 200 );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			await expect( page.locator( 'html' ) ).toHaveAttribute( 'lang', /^fr/ );
			await expect( page ).toHaveTitle( /Feuillance/ );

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
		for ( const adresse of [ '/', '/creer-un-jardin/', '/entretenir/', '/l-atelier/' ] ) {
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

	test( 'menu principal : les cinq rubriques', async ( { page, isMobile } ) => {
		test.skip( isMobile, 'Menu replié sur mobile.' );
		await page.goto( '/' );
		const menu = page.locator( 'header nav' ).first();
		for ( const rubrique of [ 'Créer', 'Entretenir', 'Réalisations', 'L’atelier', 'Votre projet' ] ) {
			await expect( menu.getByRole( 'link', { name: rubrique, exact: true } ) ).toBeVisible();
		}
	} );

	test( 'identité Bocage : polices locales, fond vert très pâle, pas de police externe', async ( { page } ) => {
		const externes = [];
		page.on( 'request', ( r ) => /^https?:/.test( r.url() ) && ! /localhost|127\.0\.0\.1/.test( r.url() ) && externes.push( r.url() ) );
		await page.goto( '/' );
		const styles = await page.evaluate( () => ( {
			fond: getComputedStyle( document.body ).backgroundColor,
			police: getComputedStyle( document.body ).fontFamily,
		} ) );
		expect( styles.fond ).toBe( 'rgb(242, 247, 238)' );
		expect( styles.police ).toMatch( /Figtree/ );
		expect( externes ).toEqual( [] );
	} );

	test( 'description pour les moteurs et données structurées', async ( { page } ) => {
		for ( const adresse of [ '/', '/creer-un-jardin/', '/entretenir/', '/devis/' ] ) {
			await page.goto( adresse );
			await expect( page.locator( 'meta[name="description"]' ) ).toHaveAttribute( 'content', /.{50,}/ );
		}
		await page.goto( '/' );
		const donnees = JSON.parse( await page.locator( 'script[type="application/ld+json"]' ).first().textContent() );
		expect( donnees[ '@type' ] ).toBe( 'HomeAndConstructionBusiness' );
		expect( donnees.name ).toBe( 'Feuillance' );
	} );
} );

test.describe( 'Contenus fictifs et photos créditées', () => {
	test( 'avis, chiffres et tarifs marqués comme fictifs', async ( { page } ) => {
		await page.goto( '/l-atelier/' );
		await expect( page.getByText( /Avis fictifs – démonstration/ ) ).toBeVisible();
		await expect( page.getByText( /Chiffres fictifs – démonstration/ ) ).toBeVisible();
		await page.goto( '/creer-un-jardin/' );
		await expect( page.getByText( 'Tarifs fictifs – démonstration' ) ).toBeVisible();
		await page.goto( '/entretenir/' );
		await expect( page.locator( 'main' ) ).toContainText( /fictif/i );
	} );

	test( 'accueil : grande photo créditée et cinq réalisations récentes', async ( { page } ) => {
		await page.goto( '/' );
		const heros = page.locator( '.socle-ouverture-jardin__grande' );
		await expect( heros.locator( 'img' ) ).toHaveAttribute( 'alt', /^Photo d’illustration/ );
		await expect( heros.locator( 'img' ) ).toHaveAttribute( 'src', /\.webp$/ );
		await expect( heros ).toContainText( /Pexels/ );
		await expect( page.getByText( /Réalisations fictives/ ) ).toBeVisible();
		await expect( page.locator( '.socle-vitrine .wp-block-post' ) ).toHaveCount( 5 );
	} );

	test( 'huit réalisations fictives, photo créditée', async ( { page } ) => {
		await page.goto( '/realisations/' );
		const cartes = page.locator( '.socle-realisations .wp-block-post' );
		await expect( cartes ).toHaveCount( 8 );
		await cartes.first().locator( 'h2 a' ).click();
		await expect( page.locator( 'main' ) ).toContainText( 'Réalisation fictive' );
		await expect( page.locator( 'main img' ).first() ).toHaveAttribute( 'alt', /^Photo d’illustration/ );
		await expect( page.locator( 'main figcaption' ).first() ).toContainText( /Photo d’illustration.+ \/ Pexels/ );
	} );

	test( 'plan de jardin : six savoir-faire, chaque lien mène à sa section', async ( { page, isMobile } ) => {
		await page.goto( '/' );
		const plan = page.locator( '.socle-plan' );
		await expect( plan.locator( 'svg[role="img"]' ) ).toHaveAttribute( 'aria-label', /Plan d’un jardin/ );
		const liens = plan.locator( '.socle-plan__liste a' );
		await expect( liens ).toHaveCount( 6 );
		if ( ! isMobile ) {
			// Survoler « Bassins » garde le bassin en couleur et efface le reste du plan.
			await plan.locator( 'li' ).nth( 3 ).hover();
			await expect( plan.locator( '.z4' ) ).toHaveCSS( 'opacity', '1' );
			await expect( plan.locator( '.z1' ) ).toHaveCSS( 'opacity', '0.16' );
		}
		const ancres = await liens.evaluateAll( ( as ) => as.map( ( a ) => new URL( a.href ).hash ) );
		await page.goto( '/creer-un-jardin/' );
		for ( const ancre of ancres ) {
			await expect( page.locator( ancre ) ).toHaveCount( 1 );
		}
	} );

	test( 'toutes les photos de la démo ont un texte de remplacement', async ( { page } ) => {
		for ( const adresse of [ '/', '/creer-un-jardin/', '/entretenir/', '/l-atelier/' ] ) {
			await page.goto( adresse );
			const sansAlt = await page.locator( 'main img:not([alt])' ).count();
			expect( sansAlt, adresse ).toBe( 0 );
		}
	} );

	test( 'mentions légales : Feuillance et crédits des quatorze photos', async ( { page } ) => {
		await page.goto( '/mentions-legales/' );
		await expect( page.locator( 'main' ) ).toContainText( 'Feuillance' );
		await expect( page.locator( 'main' ) ).not.toContainText( 'Cuivrance' );
		await expect( page.getByRole( 'heading', { name: 'Crédits photo' } ) ).toBeVisible();
		expect( await page.locator( 'main a[href*="pexels.com/photo"]' ).count() ).toBeGreaterThanOrEqual( 14 );
	} );
} );

test.describe( 'Zone et contact', () => {
	test( 'carte de Brest à 25 km, vingt communes, sans service externe', async ( { page } ) => {
		await page.goto( '/l-atelier/' );
		const carte = page.locator( '.socle-zone svg[role="img"]' );
		await expect( carte ).toBeVisible();
		await expect( page.locator( '.socle-zone__liste li' ) ).toHaveCount( 20 );
		await expect( carte.locator( '.socle-zone__commune--desservie[data-nom="Plouzané"]' ) ).toHaveCount( 1 );
		await expect( carte.locator( 'script, foreignObject' ) ).toHaveCount( 0 );
		await expect( page.locator( '.socle-zone__source' ) ).toContainText( 'IGN' );
	} );

	test( 'carte : aucun nom de commune ne chevauche un autre', async ( { page } ) => {
		await page.goto( '/l-atelier/' );
		const chevauchements = await page.locator( '.socle-zone__nom' ).evaluateAll( ( noms ) => {
			const boites = noms.map( ( n ) => [ n.textContent, n.getBBox() ] );
			const trouves = [];
			boites.forEach( ( [ a, r ], i ) => boites.slice( i + 1 ).forEach( ( [ b, s ] ) => {
				// 2 px de marge : la boîte d'un texte est un peu plus haute que ses lettres.
				if ( r.x < s.x + s.width && s.x < r.x + r.width && r.y + 2 < s.y + s.height - 2 && s.y + 2 < r.y + r.height - 2 ) {
					trouves.push( `${ a } / ${ b }` );
				}
			} ) );
			return trouves;
		} );
		expect( chevauchements ).toEqual( [] );
	} );

	test( 'formulaire : l’aide parle de jardin, pas d’équipement en panne', async ( { page } ) => {
		await page.goto( '/devis/' );
		await expect( page.locator( '#socle-aide-message' ) ).toContainText( 'surface' );
		await expect( page.locator( '#socle-aide-message' ) ).not.toContainText( 'marque' );
	} );

	test( 'grand appel : coordonnées issues de la fiche et lien vers le projet', async ( { page } ) => {
		await page.goto( '/entretenir/' );
		const appel = page.locator( '.socle-grand-appel' );
		await expect( appel.locator( 'a[href^="tel:+33"]' ) ).toHaveCount( 1 );
		await expect( appel ).toContainText( '02 61 91 56 78' );
		await expect( appel.locator( 'a[href$="/devis/"]' ).first() ).toBeVisible();
	} );

	test( 'barre d’action sur mobile', async ( { page, isMobile } ) => {
		await page.goto( '/creer-un-jardin/' );
		const barre = page.locator( '.socle-barre-mobile' );
		if ( isMobile ) {
			await expect( barre ).toBeVisible();
			await expect( barre.locator( 'a' ).first() ).toHaveAttribute( 'href', /^tel:\+33/ );
		} else {
			await expect( barre ).toBeHidden();
		}
	} );

	test( 'formulaire : types propres au paysagiste et envoi confirmé', async ( { page } ) => {
		await page.goto( '/devis/' );
		await page.getByLabel( 'Création de jardin', { exact: true } ).check();
		await page.getByLabel( 'Terrasse', { exact: true } ).check();
		await page.getByLabel( 'Commune du chantier *' ).fill( 'Plouzané' );
		await page.getByLabel( 'Décrivez votre besoin *' ).fill( 'Test automatique : terrasse de 20 m² derrière la maison.' );
		await page.getByLabel( 'Nom *' ).fill( 'Test automatique' );
		await page.getByLabel( 'Téléphone *' ).fill( '06 00 00 00 00' );
		await page.getByLabel( /J’accepte/ ).check();
		await page.waitForTimeout( 3200 );
		await page.getByRole( 'button', { name: /Envoyer/ } ).click();
		await expect( page ).toHaveURL( /devis=merci/ );
		await expect( page.locator( '.socle-devis__merci' ) ).toContainText( 'Merci' );
	} );
} );
