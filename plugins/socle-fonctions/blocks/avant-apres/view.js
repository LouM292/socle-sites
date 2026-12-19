/**
 * Curseur avant / après : déplace la séparation entre les deux photos.
 * Sans JavaScript, les deux photos restent affichées côte à côte.
 */
( function () {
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
	} );
} )();
