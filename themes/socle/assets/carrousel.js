/**
 * Carrousels (classe socle-pr-carrousel) : flèches, points, bouton de lecture des vidéos.
 * Sans ce fichier, les images défilent quand même au doigt ou au clavier.
 */
( () => {
	const textes = window.socleCarrousel || {};
	const doux = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'auto' : 'smooth';
	const videos = [ ...document.querySelectorAll( '.socle-pr-carrousel video' ) ];

	const bouton = ( classe, nom, action ) => {
		const b = document.createElement( 'button' );
		b.type = 'button';
		b.className = classe;
		b.setAttribute( 'aria-label', nom );
		b.addEventListener( 'click', action );
		return b;
	};

	// Une seule vidéo à la fois.
	videos.forEach( ( video ) =>
		video.addEventListener( 'play', () => videos.forEach( ( autre ) => autre !== video && autre.pause() ) )
	);

	document.querySelectorAll( '.socle-pr-carrousel' ).forEach( ( carrousel ) => {
		const piste = carrousel.querySelector( '.socle-pr-piste' );
		const vues = piste ? [ ...piste.children ] : [];
		if ( vues.length < 2 ) {
			return;
		}
		const titre = carrousel.parentElement.querySelector( 'h2' )?.textContent || '';
		carrousel.setAttribute( 'role', 'group' );
		carrousel.setAttribute( 'aria-roledescription', textes.carrousel );
		carrousel.setAttribute( 'aria-label', titre );
		piste.tabIndex = 0;
		piste.setAttribute( 'role', 'group' );
		piste.setAttribute( 'aria-label', titre );

		// Vidéo : l'affiche et un bouton, puis les commandes habituelles une fois lancée.
		carrousel.querySelectorAll( 'video' ).forEach( ( video ) => {
			video.setAttribute( 'aria-label', titre );
			video.controls = false;
			const lire = bouton( 'socle-pr-lire', `${ textes.voir } : ${ titre }`, () => {
				lire.remove();
				video.controls = true;
				video.focus();
				video.play().catch( () => {} );
			} );
			const texte = document.createElement( 'span' );
			texte.textContent = textes.voir;
			lire.append( texte );
			video.after( lire );
		} );

		let position = 0;
		const aller = ( n ) => {
			const vue = vues[ Math.max( 0, Math.min( vues.length - 1, n ) ) ];
			piste.scrollTo( { left: vue.offsetLeft - vues[ 0 ].offsetLeft, behavior: doux } );
		};
		const fleche = ( nom, trace, sens ) => {
			const b = bouton( 'socle-pr-fleche', nom, () => aller( position + sens ) );
			b.innerHTML = `<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${ trace }"/></svg>`;
			return b;
		};
		const avant = fleche( textes.precedente, 'M14 5l-6 6 6 6', -1 );
		const apres = fleche( textes.suivante, 'M8 5l6 6-6 6', 1 );
		const points = document.createElement( 'div' );
		points.className = 'socle-pr-points';
		vues.forEach( ( vue, n ) => {
			const nom = ( textes.position || '%1$s/%2$s %3$s' )
				.replace( '%1$s', n + 1 )
				.replace( '%2$s', vues.length )
				.replace( '%3$s', vue.querySelector( 'h3' )?.textContent || '' );
			points.append( bouton( '', nom, () => aller( n ) ) );
		} );
		const commandes = document.createElement( 'div' );
		commandes.className = 'socle-pr-commandes';
		commandes.append( avant, points, apres );
		carrousel.append( commandes );

		const suivre = () => {
			position = Math.round( piste.scrollLeft / ( vues[ 1 ].offsetLeft - vues[ 0 ].offsetLeft ) );
			[ ...points.children ].forEach( ( b, n ) =>
				n === position ? b.setAttribute( 'aria-current', 'true' ) : b.removeAttribute( 'aria-current' )
			);
			avant.disabled = position === 0;
			apres.disabled = position === vues.length - 1;
			vues.forEach( ( vue, n ) => n !== position && vue.querySelector( 'video' )?.pause() );
		};
		piste.addEventListener( 'scroll', suivre, { passive: true } );
		suivre();
	} );
} )();
