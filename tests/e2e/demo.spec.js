// Tests de la démo Cuivrance : pages, accessibilité, carte de zone, réalisations, formulaire de devis.
// Prérequis : studio wp --path ... socle remplir-demo (crée les pages, réalisations et menu).
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;
const { seulementPour } = require( './demo-active' );

seulementPour( 'Cuivrance' );

const PAGES = [
	'/',
	'/prestations/',
	'/prestations/pompe-a-chaleur/',
	'/realisations/',
	'/l-entreprise/',
	'/zone-d-intervention/',
	'/devis/',
	'/mentions-legales/',
	'/confidentialite/',
];

test.describe( 'Pages de la démo', () => {
	for ( const adresse of PAGES ) {
		test( `${ adresse } : affichée, un seul titre principal, sans erreur, accessible`, async ( { page } ) => {
			const erreurs = [];
			page.on( 'console', ( msg ) => msg.type() === 'error' && erreurs.push( msg.text() ) );
			page.on( 'pageerror', ( err ) => erreurs.push( err.message ) );

			const reponse = await page.goto( adresse );
			expect( reponse.status() ).toBe( 200 );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			// Le site doit être en français (Réglages > Général > Langue du site).
			await expect( page.locator( 'html' ), 'Langue du site à passer en français' ).toHaveAttribute( 'lang', /^fr/ );
			await expect( page ).toHaveTitle( /Cuivrance/ );

			const axe = await new AxeBuilder( { page } )
				.withTags( [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa' ] )
				.analyze();
			const problemes = axe.violations.map( ( v ) => `${ v.id } (${ v.nodes.length }) : ${ v.nodes.map( ( n ) => n.target.join( ' ' ) ).slice( 0, 3 ).join( ', ' ) }` );
			expect( problemes, 'Règles d’accessibilité non respectées' ).toEqual( [] );
			expect( erreurs ).toEqual( [] );
		} );
	}

	test( 'les liens internes de l’accueil mènent tous à une page existante', async ( { page, request, baseURL } ) => {
		await page.goto( '/' );
		const liens = await page.locator( 'a[href]' ).evaluateAll( ( as ) => as.map( ( a ) => a.href ) );
		const internes = [ ...new Set( liens.filter( ( l ) => l.startsWith( baseURL ) ).map( ( l ) => l.split( '#' )[ 0 ] ) ) ];
		for ( const lien of internes ) {
			const reponse = await request.get( lien );
			expect( reponse.status(), lien ).toBeLessThan( 400 );
		}
	} );

	test( 'chaque page a une description pour les moteurs de recherche', async ( { page } ) => {
		for ( const adresse of [ '/', '/prestations/', '/zone-d-intervention/', '/devis/' ] ) {
			await page.goto( adresse );
			await expect( page.locator( 'meta[name="description"]' ) ).toHaveAttribute( 'content', /.{50,}/ );
		}
	} );

	test( 'données structurées de type plombier', async ( { page } ) => {
		await page.goto( '/' );
		const donnees = JSON.parse( await page.locator( 'script[type="application/ld+json"]' ).first().textContent() );
		expect( donnees[ '@type' ] ).toBe( 'Plumber' );
	} );
} );

test.describe( 'Contenus fictifs signalés', () => {
	test( 'les avis sont marqués comme fictifs', async ( { page } ) => {
		await page.goto( '/' );
		await expect( page.getByText( 'Avis fictifs – démonstration' ) ).toBeVisible();
	} );

	test( 'les chiffres clés sont marqués comme fictifs', async ( { page } ) => {
		await page.goto( '/' );
		await expect( page.getByText( 'Chiffres fictifs – démonstration' ) ).toBeVisible();
		await expect( page.locator( '.socle-chiffres > .wp-block-column' ) ).toHaveCount( 3 );
	} );

	test( 'marques citées en texte, sans logo, sans prétendre à un partenariat', async ( { page } ) => {
		await page.goto( '/prestations/' );
		const marques = page.locator( '.socle-marques' );
		await expect( marques ).toContainText( 'aucun lien avec ces marques' );
		await expect( marques.locator( 'img, svg' ) ).toHaveCount( 0 );
		await expect( marques ).not.toContainText( /partenaire/i );
	} );

	test( 'sept réalisations, illustrations et mention « fictive »', async ( { page } ) => {
		await page.goto( '/realisations/' );
		const cartes = page.locator( '.socle-realisations .wp-block-post' );
		await expect( cartes ).toHaveCount( 7 );
		await cartes.first().locator( 'h2 a' ).click();
		await expect( page.locator( 'main' ) ).toContainText( 'Réalisation fictive' );
		await expect( page.locator( 'main img' ).first() ).toHaveAttribute( 'alt', /^Photo d’illustration/ );
		await expect( page.locator( 'main figcaption' ).first() ).toContainText( /(Photo|Montage) d’illustration.+ \/ (Pexels|Unsplash)/ );
	} );

	test( 'photos d’illustration créditées : accroche, entreprise, mentions légales', async ( { page } ) => {
		await page.goto( '/' );
		const accroche = page.locator( '.socle-illustration img' );
		await expect( accroche ).toHaveAttribute( 'alt', /^Photo d’illustration/ );
		await expect( accroche ).toHaveAttribute( 'src', /\.webp$/ );
		await expect( page.locator( '.socle-illustration figcaption' ) ).toContainText( /Pexels|Unsplash/ );
		await page.goto( '/l-entreprise/' );
		await expect( page.locator( 'main figure img' ).first() ).toHaveAttribute( 'alt', /^Photo d’illustration/ );
		await page.goto( '/mentions-legales/' );
		await expect( page.getByRole( 'heading', { name: 'Crédits photo' } ) ).toBeVisible();
		expect( await page.locator( 'main a[href*="/photo"]' ).count() ).toBeGreaterThanOrEqual( 8 );
	} );
} );

test.describe( 'Identité « Eau vive »', () => {
	test( 'le tuyau relie la photo d’accueil aux trois métiers, une vanne par carte', async ( { page, isMobile } ) => {
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		await page.goto( '/' );
		await expect( page.locator( '.socle-ev-nourrice > .wp-block-column' ) ).toHaveCount( 3 );
		const coude = await page.locator( '.socle-tuyau--coude' ).boundingBox();
		const descente = await page.locator( '.socle-tuyau--descente' ).boundingBox();
		// Même colonne, et aucun trou entre les deux morceaux.
		expect( Math.abs( coude.x - descente.x ) ).toBeLessThan( 1.5 );
		expect( Math.abs( coude.y + coude.height - descente.y ) ).toBeLessThan( 1.5 );
		if ( ! isMobile ) {
			const vanne = () => page.locator( '.socle-ev-nourrice > .wp-block-column' ).first().evaluate( ( c ) => getComputedStyle( c, '::after' ).transform );
			expect( await vanne() ).toBe( 'none' );
			await page.locator( '.socle-ev-nourrice > .wp-block-column' ).first().hover();
			expect( await vanne() ).not.toBe( 'none' );
			// L’eau arrive dans le tube de verre.
			await expect.poll( () => page.locator( '.socle-ev-nourrice .wp-block-image' ).first().evaluate( ( c ) => getComputedStyle( c, '::before' ).backgroundPositionY.split( ', ' )[ 1 ] ) ).toBe( '0px' );
		}
	} );

	test( 'aucune page ne déborde en largeur', async ( { page } ) => {
		for ( const adresse of PAGES ) {
			await page.goto( adresse );
			const [ contenu, ecran ] = await page.evaluate( () => [ document.documentElement.scrollWidth, document.documentElement.clientWidth ] );
			expect( contenu, adresse ).toBeLessThanOrEqual( ecran );
		}
	} );

	test( 'pompe à chaleur : schéma décrit pour les lecteurs d’écran, quatre repères expliqués', async ( { page } ) => {
		await page.goto( '/prestations/pompe-a-chaleur/' );
		await expect( page.locator( '.socle-ev-schema__dessin svg[role="img"]' ) ).toHaveAttribute( 'aria-label', /module intérieur/ );
		await expect( page.locator( '.socle-ev-schema__legende li' ) ).toHaveCount( 4 );
	} );
} );

test.describe( 'Avant / après', () => {
	test( 'le curseur se déplace à la souris et au clavier, la mention d’illustration est visible', async ( { page } ) => {
		await page.goto( '/' );
		const bloc = page.locator( '.socle-avant-apres' ).first();
		await expect( bloc ).toHaveClass( /est-actif/ );
		await expect( bloc.locator( 'figcaption' ) ).toContainText( 'pas un chantier réel' );
		await expect( bloc.locator( 'img' ) ).toHaveCount( 2 );
		const curseur = bloc.getByRole( 'slider', { name: /Comparer les photos Avant et Après/ } );
		await expect( curseur ).toHaveAttribute( 'aria-valuetext', 'Avant visible à 50 %' );

		await curseur.focus();
		await page.keyboard.press( 'ArrowRight' );
		await expect( curseur ).toHaveValue( '51' );
		await page.keyboard.press( 'Home' );
		await expect( curseur ).toHaveAttribute( 'aria-valuetext', 'Avant visible à 0 %' );
		await expect( bloc ).toHaveAttribute( 'style', /--position:\s*0%/ );

		const cadre = await bloc.locator( '.socle-avant-apres__cadre' ).boundingBox();
		await page.mouse.click( cadre.x + cadre.width * 0.75, cadre.y + cadre.height / 2 );
		expect( Number( await curseur.inputValue() ) ).toBeGreaterThan( 65 );
	} );

	test( 'sans JavaScript, les deux photos restent visibles côte à côte', async ( { browser } ) => {
		const contexte = await browser.newContext( { javaScriptEnabled: false } );
		const page = await contexte.newPage();
		await page.goto( '/' );
		const bloc = page.locator( '.socle-avant-apres' ).first();
		await expect( bloc.locator( 'img' ).nth( 0 ) ).toBeVisible();
		await expect( bloc.locator( 'img' ).nth( 1 ) ).toBeVisible();
		await expect( bloc.locator( 'input[type="range"]' ) ).toBeHidden();
		await contexte.close();
	} );

	test( 'la réalisation de démonstration montre aussi l’avant / après', async ( { page } ) => {
		await page.goto( '/realisations/salle-de-bains-des-annees-70-renovee-de-a-a-z/' );
		await expect( page.locator( 'main .socle-avant-apres' ) ).toHaveCount( 1 );
	} );
} );

test.describe( 'Carte de zone', () => {
	test( 'carte dessinée, sans service externe, avec la liste des communes', async ( { page } ) => {
		const externes = [];
		page.on( 'request', ( r ) => ! r.url().startsWith( new URL( page.url() || 'http://x' ).origin ) && r.url().startsWith( 'http' ) && externes.push( r.url() ) );
		await page.goto( '/zone-d-intervention/' );
		const carte = page.locator( '.socle-zone svg[role="img"]' );
		await expect( carte ).toBeVisible();
		await expect( carte.locator( 'title' ) ).toHaveText( /communes desservies/ );
		await expect( page.locator( '.socle-zone__liste li' ) ).toHaveCount( 15 );
		await expect( page.locator( '.socle-zone__liste' ) ).toContainText( 'Guipavas' );
		expect( externes.filter( ( u ) => ! u.includes( 'localhost' ) && ! u.includes( '127.0.0.1' ) ) ).toEqual( [] );
	} );

	test( 'fond de carte réel : contours des communes, communes desservies en couleur, source citée', async ( { page } ) => {
		await page.goto( '/zone-d-intervention/' );
		const carte = page.locator( '.socle-zone svg[role="img"]' );
		expect( await carte.locator( '.socle-zone__commune' ).count() ).toBeGreaterThan( 50 );
		await expect( carte.locator( '.socle-zone__commune--desservie[data-nom="Guipavas"]' ) ).toHaveCount( 1 );
		await expect( carte.locator( '.socle-zone__commune--desservie[data-nom="Brest"]' ) ).toHaveCount( 1 );
		const boite = await carte.locator( '.socle-zone__commune[data-nom="Brest"]' ).boundingBox();
		expect( boite && boite.width ).toBeGreaterThan( 20 );
		await expect( carte.locator( 'script, foreignObject' ) ).toHaveCount( 0 );
		await expect( page.locator( '.socle-zone__source' ) ).toContainText( 'IGN' );
	} );
} );

test.describe( 'Barre d’action sur mobile', () => {
	test( 'Appeler et Devis toujours visibles sur mobile, masqués sur ordinateur', async ( { page, isMobile } ) => {
		await page.goto( '/prestations/' );
		const barre = page.locator( '.socle-barre-mobile' );
		if ( isMobile ) {
			await expect( barre ).toBeVisible();
			await expect( barre.locator( 'a' ).first() ).toHaveAttribute( 'href', /^tel:\+33/ );
			await expect( barre.locator( 'a' ).nth( 1 ) ).toHaveAttribute( 'href', /\/devis\/$/ );
		} else {
			await expect( barre ).toBeHidden();
		}
	} );
} );

test.describe( 'Formulaire de devis', () => {
	/**
	 * Remplit le formulaire avec des données de test.
	 *
	 * @param {import('@playwright/test').Page} page Page.
	 */
	async function remplir( page ) {
		await page.getByLabel( 'Dépannage ou fuite' ).check();
		await page.getByLabel( 'Fuite d’eau' ).check();
		await page.getByLabel( 'Urgent', { exact: true } ).check();
		await page.getByLabel( 'Commune du chantier *' ).fill( 'Guipavas' );
		await page.getByLabel( 'Décrivez votre besoin *' ).fill( 'Test automatique : fuite sous l’évier de la cuisine.' );
		await page.getByLabel( 'Nom *' ).fill( 'Test automatique' );
		await page.getByLabel( 'Téléphone *' ).fill( '06 00 00 00 00' );
		await page.getByLabel( /J’accepte/ ).check();
	}

	test( 'la précision n’apparaît que pour le type choisi', async ( { page } ) => {
		await page.goto( '/devis/' );
		await expect( page.getByLabel( 'Fuite d’eau' ) ).toBeHidden();
		await page.getByLabel( 'Dépannage ou fuite' ).check();
		await expect( page.getByLabel( 'Fuite d’eau' ) ).toBeVisible();
		await expect( page.getByLabel( 'Remplacement de chaudière' ) ).toBeHidden();
	} );

	test( 'un envoi vide affiche des erreurs claires, reliées aux champs', async ( { page } ) => {
		await page.goto( '/devis/' );
		await page.waitForTimeout( 3200 );
		// On désactive les contrôles du navigateur pour tester ceux du serveur.
		await page.locator( '#socle-devis form' ).evaluate( ( f ) => ( f.noValidate = true ) );
		await page.getByRole( 'button', { name: 'Envoyer ma demande' } ).click();

		const resume = page.locator( '.socle-devis__resume' );
		await expect( resume ).toBeVisible();
		await expect( resume ).toBeFocused();
		await expect( resume ).toContainText( 'Choisissez le type de demande' );
		await expect( resume ).toContainText( 'Indiquez un numéro de téléphone valide' );
		await expect( page.locator( '#socle-telephone' ) ).toHaveAttribute( 'aria-invalid', 'true' );
		await expect( page.locator( '#socle-telephone' ) ).toHaveAttribute( 'aria-describedby', 'socle-erreur-telephone' );

		const axe = await new AxeBuilder( { page } ).include( '#socle-devis' ).withTags( [ 'wcag2a', 'wcag2aa' ] ).analyze();
		expect( axe.violations.map( ( v ) => v.id ) ).toEqual( [] );
	} );

	test( 'les valeurs saisies sont gardées après une erreur', async ( { page } ) => {
		await page.goto( '/devis/' );
		await remplir( page );
		await page.getByLabel( 'Téléphone *' ).fill( '12' );
		await page.waitForTimeout( 3200 );
		await page.getByRole( 'button', { name: 'Envoyer ma demande' } ).click();
		await expect( page.locator( '.socle-devis__resume' ) ).toContainText( 'téléphone' );
		await expect( page.getByLabel( 'Commune du chantier *' ) ).toHaveValue( 'Guipavas' );
		await expect( page.getByLabel( 'Fuite d’eau' ) ).toBeChecked();
	} );

	test( 'anti-spam : un envoi trop rapide est refusé', async ( { page } ) => {
		await page.goto( '/devis/' );
		await remplir( page );
		await page.getByRole( 'button', { name: 'Envoyer ma demande' } ).click();
		await expect( page.locator( '.socle-devis__resume' ) ).toContainText( 'n’a pas pu être vérifié' );
	} );

	test( 'anti-spam : le champ piège rempli par un robot est refusé', async ( { page } ) => {
		await page.goto( '/devis/' );
		await remplir( page );
		await page.locator( '#socle-site-web' ).evaluate( ( c ) => ( c.value = 'http://spam.example' ) );
		await page.waitForTimeout( 3200 );
		await page.getByRole( 'button', { name: 'Envoyer ma demande' } ).click();
		await expect( page.locator( '.socle-devis__resume' ) ).toContainText( 'n’a pas pu être vérifié' );
	} );

	test( 'une demande complète est envoyée et confirmée', async ( { page } ) => {
		await page.goto( '/devis/' );
		await remplir( page );
		await page.waitForTimeout( 3200 );
		await page.getByRole( 'button', { name: 'Envoyer ma demande' } ).click();
		await expect( page ).toHaveURL( /devis=merci/ );
		const merci = page.locator( '.socle-devis__merci' );
		await expect( merci ).toContainText( 'Merci, votre demande est bien envoyée' );
		await expect( merci ).toBeFocused();
		// Recharger la page ne renvoie pas la demande.
		const reponse = await page.reload();
		expect( reponse.request().method() ).toBe( 'GET' );
	} );
} );
