<?php
/**
 * Commandes WP-CLI de l'atelier (non utilisées chez le client).
 * Dans Studio : studio wp socle remplir-demo
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

/**
 * Applique une identité du thème (fichier styles/<identite>.json) comme styles du site.
 * Équivaut à choisir l'identité dans Apparence > Éditeur > Styles.
 *
 * @param string $identite Nom du fichier d'identité, sans .json.
 * @return true|WP_Error
 */
function socle_appliquer_identite( $identite ) {
	$identite = sanitize_file_name( $identite );
	$fichier  = '';
	foreach ( array( get_stylesheet_directory(), get_template_directory() ) as $dossier ) {
		if ( is_readable( "$dossier/styles/$identite.json" ) ) {
			$fichier = "$dossier/styles/$identite.json";
			break;
		}
	}
	if ( ! $fichier ) {
		return new WP_Error( 'socle_identite', "Identité introuvable : $identite" );
	}

	$variation = wp_json_file_decode( $fichier, array( 'associative' => true ) );
	if ( ! is_array( $variation ) ) {
		return new WP_Error( 'socle_identite', "Fichier illisible : $fichier" );
	}

	$styles_site = array(
		'version'                     => WP_Theme_JSON::LATEST_SCHEMA,
		'isGlobalStylesUserThemeJSON' => true,
		'title'                       => $variation['title'] ?? $identite,
		'settings'                    => $variation['settings'] ?? array(),
		'styles'                      => $variation['styles'] ?? array(),
	);

	// La commande tourne sans utilisateur connecté : WordPress ne rattacherait pas les styles
	// au thème et filtrerait le CSS de l'identité. On fait donc ce rattachement nous-mêmes.
	kses_remove_filters();
	$contenu   = wp_slash( wp_json_encode( $styles_site ) );
	$existants = get_posts(
		array(
			'post_type'      => 'wp_global_styles',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- commande d'atelier, une seule requête.
			'tax_query'      => array(
				array(
					'taxonomy' => 'wp_theme',
					'field'    => 'name',
					'terms'    => get_stylesheet(),
				),
			),
		)
	);

	if ( $existants ) {
		$id = wp_update_post(
			array(
				'ID'           => $existants[0],
				'post_content' => $contenu,
			),
			true
		);
	} else {
		$id = wp_insert_post(
			array(
				'post_type'    => 'wp_global_styles',
				'post_status'  => 'publish',
				'post_title'   => 'Custom Styles',
				'post_name'    => 'wp-global-styles-' . rawurlencode( get_stylesheet() ),
				'post_content' => $contenu,
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );
		}
	}
	WP_Theme_JSON_Resolver::clean_cached_data();

	return is_wp_error( $id ) ? $id : true;
}

WP_CLI::add_command(
	'socle remplir-demo',
	/**
	 * Remplit la fiche avec l'entreprise fictive de démonstration, active le mode démo
	 * et applique l'identité choisie.
	 *
	 * ## OPTIONS
	 *
	 * [--identite=<identite>]
	 * : Identité du thème à appliquer (fichier styles/<identite>.json).
	 * ---
	 * default: cuivre-encre
	 * ---
	 *
	 * @param array $args       Arguments positionnels (aucun).
	 * @param array $assoc_args Options.
	 */
	static function ( $args, $assoc_args ) {
		update_option(
			'socle_infos',
			array(
				'nom'         => 'Cuivrance',
				'activite'    => 'Plombier-chauffagiste',
				// Plage 02 61 91 xx xx réservée par l'Arcep aux œuvres de fiction : n'appartient à personne.
				'telephone'   => '02 61 91 12 34',
				'email'       => 'contact@cuivrance.example',
				'adresse'     => 'Adresse fictive',
				'code_postal' => '29200',
				'ville'       => 'Brest',
				'horaires'    => "Lundi au vendredi : 8 h – 18 h\nUrgences : 7 j/7",
				'zone'        => 'Brest et 20 km autour',
				'siret'       => '000 000 000 00000',
			)
		);
		update_option( 'socle_demo', 1 );
		update_option( 'blogname', 'Cuivrance' );
		update_option( 'blogdescription', 'Plomberie, chauffage et salles de bains autour de Brest' );

		$identite = $assoc_args['identite'] ?? 'cuivre-encre';
		$resultat = socle_appliquer_identite( $identite );
		if ( is_wp_error( $resultat ) ) {
			WP_CLI::warning( $resultat->get_error_message() );
		}

		WP_CLI::success( "Fiche de démonstration remplie (Cuivrance, entreprise fictive), mode démo actif, identité « $identite »." );
	}
);
