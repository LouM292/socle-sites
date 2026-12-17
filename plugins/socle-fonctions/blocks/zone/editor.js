/**
 * Carte de zone dans l'éditeur : aperçu rendu par le serveur et réglages.
 */
( function ( wp ) {
	const el = wp.element.createElement;
	const __ = wp.i18n.__;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, TextareaControl, RangeControl, ToggleControl } = wp.components;
	const ServerSideRender = wp.serverSideRender;

	wp.blocks.registerBlockType( 'socle/zone', {
		edit( { attributes, setAttributes } ) {
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Zone', 'socle-fonctions' ) },
						el( TextareaControl, {
							label: __( 'Communes', 'socle-fonctions' ),
							help: __( 'Une commune par ligne : Nom ; latitude ; longitude. La première est le centre de la carte.', 'socle-fonctions' ),
							value: attributes.communes,
							rows: 10,
							onChange: ( communes ) => setAttributes( { communes } ),
						} ),
						el( RangeControl, {
							label: __( 'Rayon d’intervention (km)', 'socle-fonctions' ),
							value: attributes.rayon,
							min: 5,
							max: 80,
							onChange: ( rayon ) => setAttributes( { rayon } ),
						} ),
						el( ToggleControl, {
							label: __( 'Afficher la liste des communes', 'socle-fonctions' ),
							checked: attributes.afficherListe,
							onChange: ( afficherListe ) => setAttributes( { afficherListe } ),
						} )
					)
				),
				el( ServerSideRender, { block: 'socle/zone', attributes } )
			);
		},
		save: () => null,
	} );
} )( window.wp );
