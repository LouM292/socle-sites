// Ne lance que les tests de la démo installée sur le site testé.
// La démo est repérée une seule fois, avant tous les tests, par tests/verifier-site.js.
const { test } = require( '@playwright/test' );

/**
 * Ne garde les tests du fichier que si le site testé porte cette démo.
 *
 * @param {string} nom Nom de la démo : Cuivrance ou Feuillance.
 */
function seulementPour( nom ) {
	test.beforeEach( () => {
		const demo = process.env.SOCLE_DEMO;
		test.skip( demo !== nom, `Démo ${ nom } non installée sur ce site (démo actuelle : ${ demo }).` );
	} );
}

module.exports = { seulementPour };
