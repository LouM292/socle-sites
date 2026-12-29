/**
 * Curseur avant / après : déplace la séparation entre les deux photos.
 * Sans JavaScript, les deux photos restent affichées côte à côte.
 */
( function () {
	// À la première apparition, la séparation bouge un peu pour montrer qu'elle se déplace.
	// Rien si la personne a demandé moins d'animations, et arrêt dès qu'elle touche au curseur.
	const inviter = function ( bloc, curseur ) {
		if ( ! window.IntersectionObserver || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			return;
		}
		let arret = false;
		[ 'pointerdown', 'focus', 'input' ].forEach( ( e ) => curseur.addEventListener( e, () => {
			arret = true;
			bloc.style.setProperty( '--position', curseur.value + '%' );
		} ) );
		const observateur = new window.IntersectionObserver( function ( entrees ) {
			if ( ! entrees[ 0 ].isIntersecting ) {
				return;
			}
			observateur.disconnect();
			let debut;
			const pas = function ( t ) {
				if ( arret ) {
					return;
				}
				debut = debut || t;
				const k = Math.min( 1, ( t - debut ) / 1500 );
				bloc.style.setProperty( '--position', 50 + ( 22 * Math.sin( k * Math.PI * 2 ) * ( 1 - k ) ) + '%' );
				if ( k < 1 ) {
					window.requestAnimationFrame( pas );
				}
			};
			window.requestAnimationFrame( pas );
		}, { threshold: 0.6 } );
		observateur.observe( bloc );
	};

	document.querySelectorAll( '.socle-avant-apres' ).forEach( function ( bloc ) {
		const curseur = bloc.querySelector( '.socle-avant-apres__curseur' );
		if ( ! curseur ) {
			return;
		}
		const modele = curseur.dataset.texte || '%s %';
		const maj = function () {
			bloc.style.setProperty( '--position', curseur.value + '%' );
			curseur.setAttribute( 'aria-valuetext', modele.replace( '%s', curseur.value ) );
		};
		curseur.addEventListener( 'input', maj );
		maj();
		bloc.classList.add( 'est-actif' );
		inviter( bloc, curseur );
	} );
} )();
