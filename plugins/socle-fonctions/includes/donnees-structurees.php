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

		$donnees = array(
			'@context'   => 'https://schema.org',
			// Type adaptable par site : option socle_type_schema ou filtre du même nom (ex. Plumber, HVACBusiness).
			'@type'      => apply_filters( 'socle_type_schema', get_option( 'socle_type_schema', 'LocalBusiness' ) ),
			'name'       => socle_info( 'nom' ),
			'url'        => home_url( '/' ),
			'telephone'  => socle_info( 'telephone' ),
			'email'      => socle_info( 'email' ),
			'address'    => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => socle_info( 'adresse' ),
				'postalCode'      => socle_info( 'code_postal' ),
				'addressLocality' => socle_info( 'ville' ),
				'addressCountry'  => 'FR',
			),
			'areaServed' => socle_info( 'zone' ),
		);

		printf(
			"<script type=\"application/ld+json\">%s</script>\n",
			wp_json_encode( array_filter( $donnees ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
		);
	}
);
