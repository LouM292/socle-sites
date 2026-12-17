<?php
/**
 * Blocs sur mesure du socle (3 au maximum, rendus côté serveur) :
 * formulaire de devis et carte de zone.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_block_type( SOCLE_FONCTIONS_DIR . '/blocks/devis' );
		register_block_type( SOCLE_FONCTIONS_DIR . '/blocks/zone' );
	}
);
