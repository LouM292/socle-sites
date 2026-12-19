// Repère la démo installée sur le site testé (Cuivrance ou Feuillance),
// pour ne lancer que les tests de cette démo.
const { test } = require( '@playwright/test' );

let demo = null;

/**
 * Ne garde les tests du fichier que si le site testé porte cette démo.
 *
 * @param {string} nom Nom de la démo, tel qu'il apparaît dans le titre du site.
 */
function seulementPour( nom ) {
	test.beforeEach( async ( { request } ) => {
		if ( null === demo ) {
			const page = await ( await request.get( '/' ) ).text();
			const titre = ( page.match( /<title>([^<]*)<\/title>/ ) || [ '', '' ] )[ 1 ];
			demo = titre.includes( 'Feuillance' ) ? 'Feuillance' : 'Cuivrance';
		}
		test.skip( demo !== nom, `Démo ${ nom } non installée sur ce site (démo actuelle : ${ demo }).` );
	} );
}

module.exports = { seulementPour };
