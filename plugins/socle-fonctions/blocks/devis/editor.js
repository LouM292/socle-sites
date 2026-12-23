/**
 * Formulaire de devis dans l'éditeur : aperçu rendu par le serveur et réglages
 * dans la colonne de droite. Écrit sans compilation (pas de JSX).
 */
( function ( wp ) {
	const el = wp.element.createElement;
	const __ = wp.i18n.__;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, TextareaControl, TextControl, ToggleControl, Disabled } = wp.components;
	const ServerSideRender = wp.serverSideRender;

	wp.blocks.registerBlockType( 'socle/devis', {
		edit( { attributes, setAttributes } ) {
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Questions du formulaire', 'socle-fonctions' ) },
						el( TextareaControl, {
							label: __( 'Types de demande', 'socle-fonctions' ),
							help: __( 'Un type par ligne. Précisions facultatives après « : », séparées par des virgules. Exemple : Installation : Chaudière, Pompe à chaleur', 'socle-fonctions' ),
							value: attributes.types,
							rows: 6,
							onChange: ( types ) => setAttributes( { types } ),
						} ),
						el( TextareaControl, {
							label: __( 'Communes proposées', 'socle-fonctions' ),
							help: __( 'Séparées par des virgules. Le visiteur peut aussi en saisir une autre.', 'socle-fonctions' ),
							value: attributes.communes,
							onChange: ( communes ) => setAttributes( { communes } ),
						} ),
						el( TextControl, {
							label: __( 'Délai de réponse annoncé', 'socle-fonctions' ),
							value: attributes.delaiReponse,
							onChange: ( delaiReponse ) => setAttributes( { delaiReponse } ),
						} ),
						el( TextControl, {
							label: __( 'Aide sous « Décrivez votre besoin »', 'socle-fonctions' ),
							help: __( 'Ce que le client peut préciser, selon le métier. Vide : texte par défaut.', 'socle-fonctions' ),
							value: attributes.aide,
							onChange: ( aide ) => setAttributes( { aide } ),
						} ),
						el( TextareaControl, {
							label: __( 'Message après envoi', 'socle-fonctions' ),
							value: attributes.messageMerci,
							onChange: ( messageMerci ) => setAttributes( { messageMerci } ),
						} ),
						el( ToggleControl, {
							label: __( 'Prestataire de services', 'socle-fonctions' ),
							help: __( 'Pas de chantier : « Votre commune » au lieu de « Commune du chantier », sans la question sur le type de lieu.', 'socle-fonctions' ),
							checked: !! attributes.services,
							onChange: ( services ) => setAttributes( { services } ),
						} )
					)
				),
				el( Disabled, null, el( ServerSideRender, { block: 'socle/devis', attributes } ) )
			);
		},
		save: () => null,
	} );
} )( window.wp );
