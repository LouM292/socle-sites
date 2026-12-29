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

	test( 'sites internet : les six contrôles et la question « le faire moi-même »', async ( { page } ) => {
		await page.goto( '/sites-internet/' );
		await expect( page.getByRole( 'heading', { level: 2, name: /Contrôlé avant/ } ) ).toBeVisible();
		await expect( page.locator( '.socle-pr-engagements h3' ) ).toHaveCount( 6 );
		await page.getByText( 'Pourquoi ne pas faire mon site moi-même ?' ).click();
		await expect( page.getByText( /C’est ce travail que vous nous confiez/ ) ).toBeVisible();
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

test.describe( 'Page Automatisation : trois exemples en carrousel', () => {
	test.beforeEach( async ( { page } ) => {
		await page.goto( '/automatisation/' );
	} );

	test( 'chaque exemple a sa vidéo sous-titrée et trois illustrations, titres au-dessus', async ( { page, request } ) => {
		const carrousels = page.locator( '.socle-pr-carrousel' );
		await expect( carrousels ).toHaveCount( 3 );
		for ( const carrousel of await carrousels.all() ) {
			await expect( carrousel.locator( '.socle-pr-vue' ) ).toHaveCount( 4 );
			await expect( carrousel.locator( 'figcaption' ) ).toHaveCount( 0 );
			const images = carrousel.locator( 'img' );
			await expect( images ).toHaveCount( 3 );
			for ( const image of await images.all() ) {
				await expect( image ).toHaveAttribute( 'alt', /^(?!Photo|Capture).{20,}/ );
			}
			const video = carrousel.locator( 'video' );
			const fichiers = [
				[ await video.getAttribute( 'src' ), /\.mp4$/ ],
				[ await video.getAttribute( 'poster' ), /\.webp$/ ],
				[ await video.locator( 'track[srclang="fr"]' ).getAttribute( 'src' ), /\.vtt$/ ],
			];
			for ( const [ adresse, extension ] of fichiers ) {
				expect( adresse ).toMatch( extension );
				expect( ( await request.head( adresse ) ).status(), adresse ).toBe( 200 );
			}
			const titre = await carrousel.locator( '.socle-pr-vue h3' ).first().boundingBox();
			const affiche = await video.boundingBox();
			expect( titre.y + titre.height ).toBeLessThanOrEqual( affiche.y );
		}
	} );

	test( 'flèches et points font défiler, sans élargir la page', async ( { page } ) => {
		const carrousel = page.locator( '.socle-pr-carrousel' ).first();
		const points = carrousel.locator( '.socle-pr-points button' );
		await expect( carrousel.getByRole( 'button', { name: 'Image précédente' } ) ).toBeDisabled();
		await carrousel.getByRole( 'button', { name: 'Image suivante' } ).click();
		await expect( points.nth( 1 ) ).toHaveAttribute( 'aria-current', 'true' );
		await expect( carrousel.locator( '.socle-pr-vue' ).nth( 1 ).locator( 'img' ) ).toBeInViewport( { ratio: 0.5 } );
		await points.nth( 3 ).click();
		await expect( points.nth( 3 ) ).toHaveAttribute( 'aria-current', 'true' );
		await expect( carrousel.getByRole( 'button', { name: 'Image suivante' } ) ).toBeDisabled();
		const debordement = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
		expect( debordement ).toBe( 0 );
	} );

	test( 'la vidéo ne se charge qu’au clic, sans requête externe', async ( { page } ) => {
		const requetes = [];
		page.on( 'request', ( r ) => /^https?:/.test( r.url() ) && requetes.push( r.url() ) );
		await page.reload();
		expect( requetes.filter( ( u ) => u.endsWith( '.mp4' ) ) ).toEqual( [] );
		await page.getByRole( 'button', { name: /^Voir la vidéo/ } ).first().click();
		await expect( page.locator( '.socle-pr-carrousel video' ).first() ).toHaveJSProperty( 'controls', true );
		await expect.poll( () => requetes.filter( ( u ) => u.endsWith( '.mp4' ) ).length ).toBeGreaterThan( 0 );
		expect( requetes.filter( ( u ) => ! /localhost|127\.0\.0\.1/.test( u ) ) ).toEqual( [] );
	} );

	test( 'exemples signalés comme fictifs, crédits des vidéos présents', async ( { page } ) => {
		const credits = page.locator( '.socle-pr-credits' );
		await expect( credits.locator( 'summary' ) ).toContainText( 'fictifs' );
		await expect( credits ).toContainText( 'CC BY 4.0' );
		await expect( credits ).toContainText( 'Mixkit' );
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
		await expect( main ).toContainText( 'Téléphone' );
		await expect( main ).not.toContainText( 'À COMPLÉTER :' );
	} );

	test( 'mentions légales : hors de Google et du plan du site dès que le nom de l’exploitant est saisi', async ( { page } ) => {
		await page.goto( '/mentions-legales/' );
		const texte = await page.locator( 'main' ).innerText();
		const exploitant = ( texte.match( /Exploitant \(entreprise individuelle\)\s+(.+)/ ) || [ '', '' ] )[ 1 ].trim();
		test.skip( '' === exploitant || exploitant.includes( 'À COMPLÉTER' ), 'nom de l’exploitant pas encore saisi dans la fiche' );
		await expect( page.locator( 'meta[name="robots"]' ) ).toHaveAttribute( 'content', /noindex/ );
		const plan = await ( await page.request.get( '/wp-sitemap-posts-page-1.xml' ) ).text();
		expect( plan ).not.toContain( '/mentions-legales/' );
		expect( plan ).toContain( '/devis/' );
		for ( const adresse of [ '/', '/devis/', '/confidentialite/', '/methode/', '/realisations/' ] ) {
			expect( await ( await page.request.get( adresse ) ).text(), adresse ).not.toContain( exploitant );
		}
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

	test( 'bandeau foncé des réalisations : le titre reste lisible', async ( { page } ) => {
		await page.goto( '/realisations/' );
		const couleurs = await page.locator( '.is-style-section-accent h2' ).first().evaluate( ( titre ) => ( {
			titre: getComputedStyle( titre ).color,
			bandeau: getComputedStyle( titre.closest( '.is-style-section-accent' ) ).color,
		} ) );
		expect( couleurs.titre ).toBe( couleurs.bandeau );
	} );

	test( 'chaque page a une description pour les moteurs de recherche', async ( { page } ) => {
		for ( const adresse of [ '/', '/sites-internet/', '/devis/', '/realisations/', '/mentions-legales/', '/confidentialite/' ] ) {
			await page.goto( adresse );
			await expect( page.locator( 'meta[name="description"]' ), adresse ).toHaveAttribute( 'content', /.{40,}/ );
		}
	} );

	test( 'les pages « auteur » ne dévoilent pas l’identifiant de connexion', async ( { request } ) => {
		const reponse = await request.get( '/?author=1', { maxRedirects: 0 } );
		expect( reponse.status() ).toBe( 301 );
		expect( reponse.headers().location ).not.toContain( 'author' );
	} );

	test( 'la liste des comptes et les aperçus intégrés ne dévoilent aucun nom', async ( { request } ) => {
		const comptes = await request.get( '/wp-json/wp/v2/users' );
		expect( comptes.status() ).toBe( 404 );
		const apercu = await request.get( '/wp-json/oembed/1.0/embed?url=' + encodeURIComponent( new URL( '/', comptes.url() ).href ) );
		const donnees = await apercu.json();
		expect( donnees.author_name ).toBeUndefined();
	} );

	test( 'les captures des démos mènent aux sites de démo en ligne, dans un nouvel onglet', async ( { page } ) => {
		for ( const adresse of [ '/', '/sites-internet/', '/realisations/cuivrance-plombier-chauffagiste/' ] ) {
			await page.goto( adresse );
			const liens = page.locator( 'a[href="https://plombier.atenumis.fr/"]' );
			expect( await liens.count(), adresse ).toBeGreaterThan( 0 );
			await expect( liens.first() ).toHaveAttribute( 'target', '_blank' );
		}
		await page.goto( '/' );
		await expect( page.getByRole( 'link', { name: 'Visiter la démo Feuillance' } ) ).toHaveAttribute( 'href', 'https://paysagiste.atenumis.fr/' );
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
