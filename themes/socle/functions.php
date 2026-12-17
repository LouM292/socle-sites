<?php
/**
 * Fonctions du thème Socle : uniquement ce qui touche à l'affichage.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function () {
		add_editor_style( 'assets/editeur.css' );
	}
);

// Catégorie de compositions propre au socle, en tête de la liste.
add_action(
	'init',
	static function () {
		register_block_pattern_category(
			'socle-sections',
			array( 'label' => __( 'Sections du socle', 'socle' ) )
		);
	}
);
