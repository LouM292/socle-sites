<?php
/**
 * Type de contenu « Réalisation » : le client publie ses chantiers seul.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enregistre le type de contenu.
 */
function socle_enregistrer_realisations() {
	register_post_type(
		'realisation',
		array(
			'labels'        => array(
				'name'          => __( 'Réalisations', 'socle-fonctions' ),
				'singular_name' => __( 'Réalisation', 'socle-fonctions' ),
				'add_new_item'  => __( 'Ajouter une réalisation', 'socle-fonctions' ),
				'edit_item'     => __( 'Modifier la réalisation', 'socle-fonctions' ),
				'all_items'     => __( 'Toutes les réalisations', 'socle-fonctions' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'realisations' ),
			'menu_icon'     => 'dashicons-format-gallery',
			'menu_position' => 20,
			'show_in_rest'  => true,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			// Gabarit verrouillé : le client remplit, la structure ne bouge pas.
			'template'      => array(
				array( 'core/paragraph', array( 'placeholder' => __( 'Commune, type de travaux, durée du chantier…', 'socle-fonctions' ) ) ),
				// Facultatif : rien ne s'affiche tant que les deux photos ne sont pas choisies.
				array( 'socle/avant-apres', array() ),
				array( 'core/gallery', array() ),
			),
			'template_lock' => 'all',
		)
	);
}
add_action( 'init', 'socle_enregistrer_realisations' );

// Photos plus légères : les tailles créées par WordPress en WebP passent de la qualité 86 à 72 (différence invisible, pages plus rapides sur mobile).
add_filter(
	'wp_editor_set_quality',
	static function ( $qualite, $type ) {
		return 'image/webp' === $type ? 72 : $qualite;
	},
	10,
	2
);
