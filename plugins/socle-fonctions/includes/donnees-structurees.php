<?php
/**
 * Données structurées « entreprise locale » (schema.org), générées depuis la fiche.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	static function () {
		if ( ! is_front_page() || '' === socle_info( 'nom' ) ) {
			return;
		}

		// Adresse : seulement les champs remplis (une adresse vide est signalée comme erreur par Google).
		$adresse = array_filter(
			array(
				'streetAddress'   => socle_info( 'adresse' ),
				'postalCode'      => socle_info( 'code_postal' ),
				'addressLocality' => socle_info( 'ville' ),
			),
			'strlen'
		);
		$icone   = get_site_icon_url( 512 );

		$donnees = array(
			'@context'    => 'https://schema.org',
			// Type adaptable par site : option socle_type_schema ou filtre du même nom (ex. Plumber, HVACBusiness).
			'@type'       => apply_filters( 'socle_type_schema', get_option( 'socle_type_schema', 'LocalBusiness' ) ),
			'name'        => socle_info( 'nom' ),
			'url'         => home_url( '/' ),
			'telephone'   => socle_info( 'telephone' ),
			'email'       => socle_info( 'email' ),
			'description' => get_bloginfo( 'description' ),
			'logo'        => $icone,
			'image'       => $icone,
			'address'     => $adresse ? array_merge( array( '@type' => 'PostalAddress' ), $adresse, array( 'addressCountry' => 'FR' ) ) : '',
			'areaServed'  => socle_info( 'zone' ),
		);

		printf(
			"<script type=\"application/ld+json\">%s</script>\n",
			wp_json_encode( array_filter( $donnees ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
		);
	}
);
