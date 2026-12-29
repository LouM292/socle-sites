/**
 * Pièce à survoler (composition « Salle de bains illustrée ») : survoler, toucher ou atteindre au clavier
 * un élément l'éclaire sur l'image et dessine ce qui est caché derrière.
 * Sans JavaScript, on voit l'image, les numéros et la liste complète.
 */
( function () {
	document.querySelectorAll( '.socle-piece' ).forEach( function ( bloc ) {
		const vue = bloc.querySelector( '.socle-piece__vue' );
		const note = bloc.querySelector( '.socle-piece__note' );
		const lignes = [ ...bloc.querySelectorAll( '.socle-piece__liste > li' ) ];
		if ( ! vue || ! note || ! lignes.length ) {
			return;
		}
		let actif = 0;
		let minuteries = [];

		const montrer = function ( n ) {
			actif = n;
			bloc.classList.toggle( 'est-eclaire', n > 0 );
			vue.querySelectorAll( '.socle-piece__zone, .socle-piece__point' ).forEach( ( e ) => e.classList.toggle( 'est-visible', Number( e.dataset.zone ) === n ) );
			lignes.forEach( function ( li, i ) {
				li.classList.toggle( 'est-visible', i + 1 === n );
				li.querySelector( 'button' ).setAttribute( 'aria-pressed', String( i + 1 === n ) );
			} );
			const cache = n && lignes[ n - 1 ].querySelector( 'em' );
			note.textContent = cache ? cache.textContent : note.dataset.invite;
		};
		// Au premier geste du visiteur, la petite démonstration s'arrête.
		const choisir = function ( n ) {
			minuteries.forEach( clearTimeout );
			minuteries = [];
			montrer( n );
		};

		lignes.forEach( function ( li ) {
			const titre = li.querySelector( 'strong' );
			const bouton = document.createElement( 'button' );
			bouton.type = 'button';
			bouton.append( ...titre.childNodes );
			titre.append( bouton );
		} );
		montrer( 0 );
		bloc.classList.add( 'est-actif' );

		const ecouter = function ( element, n ) {
			element.addEventListener( 'pointerenter', ( e ) => e.pointerType === 'mouse' && choisir( n ) );
			// Au doigt, un second appui referme ; à la souris, le survol suffit.
			element.addEventListener( 'click', ( e ) => choisir( e.pointerType === 'mouse' || actif !== n ? n : 0 ) );
		};
		lignes.forEach( ( li, i ) => ecouter( li, i + 1 ) );
		vue.querySelectorAll( '.socle-piece__point, .socle-piece__cibles path' ).forEach( ( e ) => ecouter( e, Number( e.dataset.zone ) ) );
		bloc.addEventListener( 'pointerleave', ( e ) => e.pointerType === 'mouse' && choisir( 0 ) );
		bloc.addEventListener( 'keydown', ( e ) => e.key === 'Escape' && choisir( 0 ) );

		if ( ! ( 'IntersectionObserver' in window ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			return;
		}
		// Une seule fois, à l'arrivée sur l'image : deux éléments s'éclairent pour montrer le principe.
		const guetteur = new IntersectionObserver( function ( vues ) {
			if ( ! vues[ 0 ].isIntersecting ) {
				return;
			}
			guetteur.disconnect();
			if ( ! actif ) {
				minuteries = [ [ 1, 700 ], [ 4, 3000 ], [ 0, 5300 ] ].map( ( [ n, delai ] ) => setTimeout( () => montrer( n ), delai ) );
			}
		}, { threshold: 0.7 } );
		guetteur.observe( vue.querySelector( '.socle-piece__cadre' ) );
	} );
} )();
