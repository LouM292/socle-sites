/**
 * Composeur : choisir des matières et voir le résultat (composition « Composez votre salle de bains »).
 * Sans JavaScript, on voit l'image de départ, la liste des choix et le bouton.
 * Les images s'appellent <choix 1>-<choix 2>-<choix 3>.webp, dans le dossier de l'image de départ.
 */
( function () {
	const textes = window.socleComposeur || {};

	document.querySelectorAll( '.socle-composeur' ).forEach( function ( bloc, n ) {
		const vue = bloc.querySelector( '.socle-composeur__vue' );
		const depart = vue && vue.querySelector( 'img' );
		const groupes = [ ...bloc.querySelectorAll( '.socle-composeur__groupe' ) ];
		if ( ! depart || ! groupes.length ) {
			return;
		}
		const dossier = depart.src.slice( 0, depart.src.lastIndexOf( '/' ) + 1 );
		const actuels = depart.src.slice( dossier.length ).replace( /\.\w+$/, '' ).split( '-' );
		const bouton = bloc.querySelector( '.wp-block-button__link' );
		const adresse = bouton ? new URL( bouton.href ) : null;

		const decrire = () => groupes.map( ( g ) => g.dataset.nom + ' ' + g.querySelector( 'input:checked' ).dataset.nom ).join( ', ' );
		// Le bouton emporte le projet choisi vers le formulaire de devis.
		const lier = function ( phrase ) {
			if ( adresse ) {
				adresse.searchParams.set( 'type', textes.type || '' );
				adresse.searchParams.set( 'projet', ( textes.projet || '%s' ).replace( '%s', phrase ) );
				bouton.href = adresse.href;
			}
		};
		const maj = function () {
			const choisis = groupes.map( ( g ) => g.querySelector( 'input:checked' ) );
			const phrase = decrire();
			const image = new Image();
			image.alt = ( textes.image || '%s' ).replace( '%s', phrase );
			image.width = depart.naturalWidth || 1000;
			image.height = depart.naturalHeight || 750;
			image.src = dossier + choisis.map( ( c ) => c.value ).join( '-' ) + '.webp';
			vue.dataset.attendue = image.src;
			image.decode().then( function () {
				if ( vue.dataset.attendue !== image.src ) {
					return;
				}
				const cadre = vue.querySelector( 'img' ).parentNode;
				[ ...cadre.querySelectorAll( 'img' ) ].slice( 0, -1 ).forEach( ( i ) => i.remove() );
				cadre.querySelector( 'img' ).alt = '';
				cadre.append( image );
				if ( ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
					image.animate( [ { opacity: 0 }, { opacity: 1 } ], 350 );
				}
			} ).catch( function () {} );
			lier( phrase );
		};

		groupes.forEach( function ( groupe, g ) {
			const titre = groupe.querySelector( 'h2, h3, h4' );
			const liste = groupe.querySelector( 'ul' );
			titre.id = titre.id || 'socle-composeur-' + n + '-' + g;
			groupe.dataset.nom = titre.textContent.trim().split( ' ' )[ 0 ].toLowerCase();

			const choix = document.createElement( 'div' );
			choix.className = 'socle-composeur__teintes';
			choix.setAttribute( 'role', 'radiogroup' );
			choix.setAttribute( 'aria-labelledby', titre.id );
			const nom = document.createElement( 'p' );
			nom.className = 'socle-composeur__nom';
			nom.setAttribute( 'aria-hidden', 'true' );

			[ ...liste.children ].forEach( function ( li ) {
				const cle = ( li.className.match( /socle-teinte-(\w+)/ ) || [] )[ 1 ];
				const label = document.createElement( 'label' );
				const input = document.createElement( 'input' );
				const pastille = document.createElement( 'span' );
				const texte = li.textContent.trim();
				label.className = 'socle-teinte-' + cle;
				label.title = texte;
				Object.assign( input, { type: 'radio', name: 'socle-composeur-' + n + '-' + g, value: cle, checked: cle === actuels[ g ] } );
				input.setAttribute( 'aria-label', texte );
				input.dataset.nom = texte.toLowerCase();
				input.addEventListener( 'change', function () {
					nom.textContent = texte;
					maj();
				} );
				if ( input.checked ) {
					nom.textContent = texte;
				}
				label.append( input, pastille );
				choix.append( label );
			} );
			liste.replaceWith( choix, nom );
		} );
		bloc.classList.add( 'est-actif' );
		lier( decrire() );
	} );
} )();
