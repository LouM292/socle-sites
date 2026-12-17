<?php
/**
 * Commandes WP-CLI de l'atelier (non utilisées chez le client).
 * Dans Studio : studio wp socle remplir-demo
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

WP_CLI::add_command(
	'socle remplir-demo',
	/**
	 * Remplit la fiche avec l'entreprise fictive de démonstration et active le mode démo.
	 */
	static function () {
		update_option(
			'socle_infos',
			array(
				'nom'         => 'Plomberie Démo',
				'activite'    => 'Plombier-chauffagiste',
				'telephone'   => '01 23 45 67 89',
				'email'       => 'contact@example.test',
				'adresse'     => '1 rue de l’Exemple',
				'code_postal' => '00000',
				'ville'       => 'Villedémo',
				'horaires'    => "Lundi au vendredi : 8 h – 18 h\nSamedi : 9 h – 12 h",
				'zone'        => 'Villedémo et 20 km autour',
				'siret'       => '000 000 000 00000',
			)
		);
		update_option( 'socle_demo', 1 );
		update_option( 'blogname', 'Plomberie Démo' );
		update_option( 'blogdescription', 'Dépannage, chauffage et salles de bains' );
		WP_CLI::success( 'Fiche de démonstration remplie, mode démo actif. Nom provisoire : à remplacer par le nom fictif vérifié.' );
	}
);
