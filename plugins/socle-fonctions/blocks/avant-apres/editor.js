/**
 * Avant / après dans l'éditeur : choix des deux photos, aperçu rendu par le serveur.
 */
( function ( wp ) {
	const el = wp.element.createElement;
	const __ = wp.i18n.__;
	const { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } = wp.blockEditor;
	const { PanelBody, Button, TextControl, Notice } = wp.components;
	const ServerSideRender = wp.serverSideRender;

	function choixPhoto( libelle, id, surChoix ) {
		return el(
			MediaUploadCheck,
			null,
			el( MediaUpload, {
				allowedTypes: [ 'image' ],
				value: id,
				onSelect: ( media ) => surChoix( media.id ),
				render: ( { open } ) =>
					el(
						'p',
						null,
						el( Button, { variant: id ? 'secondary' : 'primary', onClick: open }, id ? libelle + ' : ' + __( 'changer', 'socle-fonctions' ) : libelle + ' : ' + __( 'choisir', 'socle-fonctions' ) )
					),
			} )
		);
	}

	wp.blocks.registerBlockType( 'socle/avant-apres', {
		edit( { attributes, setAttributes } ) {
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Photos', 'socle-fonctions' ) },
						el(
							Notice,
							{ status: 'warning', isDismissible: false },
							__( 'Uniquement des photos de vos propres chantiers, prises avec l’accord du client, sans retouche du résultat. Pas de visage, de plaque ni d’adresse reconnaissable.', 'socle-fonctions' )
						),
						choixPhoto( __( 'Photo avant', 'socle-fonctions' ), attributes.avantId, ( avantId ) => setAttributes( { avantId } ) ),
						choixPhoto( __( 'Photo après', 'socle-fonctions' ), attributes.apresId, ( apresId ) => setAttributes( { apresId } ) ),
						el( TextControl, {
							label: __( 'Légende (facultative)', 'socle-fonctions' ),
							help: __( 'Exemple : salle de bains à Guipavas, mars 2026.', 'socle-fonctions' ),
							value: attributes.legende,
							onChange: ( legende ) => setAttributes( { legende } ),
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Libellés', 'socle-fonctions' ), initialOpen: false },
						el( TextControl, {
							label: __( 'Libellé de la photo avant', 'socle-fonctions' ),
							placeholder: __( 'Avant', 'socle-fonctions' ),
							value: attributes.libelleAvant,
							onChange: ( libelleAvant ) => setAttributes( { libelleAvant } ),
						} ),
						el( TextControl, {
							label: __( 'Libellé de la photo après', 'socle-fonctions' ),
							placeholder: __( 'Après', 'socle-fonctions' ),
							value: attributes.libelleApres,
							onChange: ( libelleApres ) => setAttributes( { libelleApres } ),
						} )
					)
				),
				el( ServerSideRender, { block: 'socle/avant-apres', attributes } )
			);
		},
		save: () => null,
	} );
} )( window.wp );
