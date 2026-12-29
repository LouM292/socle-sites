// Vérification lancée une seule fois avant tous les tests :
// le site répond-il, et quelle démo porte-t-il (Cuivrance, Feuillance ou le site ATENUMIS) ?
// Si le site ne répond pas, la série s'arrête tout de suite avec un message clair.
module.exports = async ( config ) => {
	const adresse = config.projects[ 0 ].use.baseURL;
	let titre = '';
	let langue = '';
	try {
		const reponse = await fetch( adresse + '/', { signal: AbortSignal.timeout( 20000 ) } );
		const html = await reponse.text();
		titre = ( html.match( /<title>([^<]*)<\/title>/ ) || [ '', '' ] )[ 1 ];
		langue = ( html.match( /<html[^>]* lang="([^"]*)"/ ) || [ '', '' ] )[ 1 ];
	} catch ( erreur ) {
		throw new Error(
			`\n\nLe site ${ adresse } ne répond pas (${ erreur.name === 'TimeoutError' ? 'aucune réponse en 20 secondes' : erreur.message }).\n` +
			'Démarrez-le dans Studio, ou lancez .\\scripts\\tester-demo.ps1 -Demo feuillance (ou cuivrance), qui trouve la bonne adresse.\n'
		);
	}
	if ( titre.includes( 'ATENUMIS' ) ) {
		process.env.SOCLE_DEMO = 'Atenumis';
	} else if ( titre.includes( 'Feuillance' ) ) {
		process.env.SOCLE_DEMO = 'Feuillance';
	} else if ( titre.includes( 'Cuivrance' ) ) {
		process.env.SOCLE_DEMO = 'Cuivrance';
	} else {
		throw new Error(
			`\n\nLe site ${ adresse } répond, mais ce n'est ni Cuivrance, ni Feuillance, ni ATENUMIS (titre : « ${ titre } »).\n` +
			'Vérifiez l\'adresse, ou lancez .\\scripts\\tester-demo.ps1 -Demo feuillance (ou cuivrance, ou atenumis).\n'
		);
	}
	if ( ! langue.startsWith( 'fr' ) ) {
		throw new Error(
			`\n\nLe site ${ adresse } est en « ${ langue || 'langue inconnue' } », pas en français.\n` +
			'Passez-le en français : studio wp --path "<dossier du site>" language core install fr_FR --activate\n' +
			'(le script .\\scripts\\installer-site-demo.ps1 le fait automatiquement).\n'
		);
	}
	console.log( `Site testé : ${ adresse } (démo ${ process.env.SOCLE_DEMO })` );
};
