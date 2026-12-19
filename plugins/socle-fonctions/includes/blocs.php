<?php
/**
 * Blocs sur mesure du socle (3 au maximum, rendus côté serveur) :
 * formulaire de devis, carte de zone et avant / après. Le quota est atteint :
 * toute nouvelle section passe par les blocs natifs et les compositions.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_block_type( SOCLE_FONCTIONS_DIR . '/blocks/devis' );
		register_block_type( SOCLE_FONCTIONS_DIR . '/blocks/zone' );
		register_block_type( SOCLE_FONCTIONS_DIR . '/blocks/avant-apres' );
	}
);
