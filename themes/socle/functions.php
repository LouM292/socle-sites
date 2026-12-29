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
		add_editor_style( array( 'assets/socle.css', 'assets/editeur.css' ) );
	}
);

// Feuille de style des sections (mise en page commune à toutes les identités).
add_action(
	'wp_enqueue_scripts',
	static function () {
		$version = wp_get_theme( 'socle' )->get( 'Version' );
		wp_enqueue_style( 'socle', get_template_directory_uri() . '/assets/socle.css', array(), $version );
	}
);

add_action(
	'init',
	static function () {
		// Catégorie de compositions propre au socle, en tête de la liste.
		register_block_pattern_category(
			'socle-sections',
			array( 'label' => __( 'Sections du socle', 'socle' ) )
		);
		register_block_pattern_category(
			'socle-pages',
			array( 'label' => __( 'Pages complètes du socle', 'socle' ) )
		);

		// Styles de sections proposés dans l'éditeur (bloc Groupe).
		register_block_style(
			'core/group',
			array(
				'name'  => 'section-claire',
				'label' => __( 'Section claire', 'socle' ),
			)
		);
		register_block_style(
			'core/group',
			array(
				'name'  => 'section-sombre',
				'label' => __( 'Section sombre', 'socle' ),
			)
		);
		register_block_style(
			'core/group',
			array(
				'name'  => 'section-accent',
				'label' => __( 'Bandeau d’accent', 'socle' ),
			)
		);
		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'etiquette',
				'label' => __( 'Étiquette', 'socle' ),
			)
		);
		register_block_style(
			'core/list',
			array(
				'name'  => 'coches',
				'label' => __( 'Liste à coches', 'socle' ),
			)
		);
		register_block_style(
			'core/list',
			array(
				'name'  => 'pastilles',
				'label' => __( 'Pastilles', 'socle' ),
			)
		);
		register_block_style(
			'core/heading',
			array(
				'name'  => 'filet',
				'label' => __( 'Titre avec filet', 'socle' ),
			)
		);
	}
);

// Feuille propre à l'identité active, si elle en a une (assets/identites/<identité>.css) :
// l'identité la déclare dans settings.custom.identite. Chargée sur le site et dans l'éditeur.
add_action(
	'enqueue_block_assets',
	static function () {
		// Sans ce réglage dans l'identité, WordPress renvoie tout le tableau des réglages au lieu d'une valeur vide.
		$identite = wp_get_global_settings( array( 'custom', 'identite' ) );
		$identite = is_string( $identite ) ? sanitize_file_name( $identite ) : '';
		$fichier  = "/assets/identites/$identite.css";
		if ( '' === $identite || ! is_readable( get_template_directory() . $fichier ) ) {
			return;
		}
		$version = wp_get_theme( 'socle' )->get( 'Version' );
		// Sur le site, après la feuille commune (dans l'éditeur, elle est déjà chargée par add_editor_style).
		$avant = is_admin() ? array() : array( 'socle' );
		if ( $avant ) {
			wp_register_style( 'socle', get_template_directory_uri() . '/assets/socle.css', array(), $version );
		}
		wp_enqueue_style( "socle-identite-$identite", get_template_directory_uri() . $fichier, $avant, $version );
	}
);

// Carrousels : flèches, points et bouton de lecture, seulement sur les pages qui en contiennent un.
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! is_singular() || ! str_contains( (string) get_post_field( 'post_content', get_queried_object_id() ), 'socle-pr-carrousel' ) ) {
			return;
		}
		wp_enqueue_script(
			'socle-carrousel',
			get_template_directory_uri() . '/assets/carrousel.js',
			array(),
			wp_get_theme( 'socle' )->get( 'Version' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_localize_script(
			'socle-carrousel',
			'socleCarrousel',
			array(
				'carrousel'  => __( 'carrousel', 'socle' ),
				'precedente' => __( 'Image précédente', 'socle' ),
				'suivante'   => __( 'Image suivante', 'socle' ),
				/* translators: 1: numéro de l'image, 2: nombre d'images, 3: titre de l'image. */
				'position'   => __( '%1$s sur %2$s : %3$s', 'socle' ),
				'voir'       => __( 'Voir la vidéo', 'socle' ),
			)
		);
	}
);

// Composeur (choix de matières) : seulement sur les pages qui en contiennent un.
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! is_singular() || ! str_contains( (string) get_post_field( 'post_content', get_queried_object_id() ), 'socle-composeur' ) ) {
			return;
		}
		wp_enqueue_script(
			'socle-composeur',
			get_template_directory_uri() . '/assets/composeur.js',
			array(),
			wp_get_theme( 'socle' )->get( 'Version' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_localize_script(
			'socle-composeur',
			'socleComposeur',
			array(
				/* translators: %s: matières choisies, par exemple « carrelage bleu nuit, robinetterie cuivre, meuble chêne ». */
				'image'  => __( 'Image de synthèse : salle de bains, %s', 'socle' ),
				/* translators: %s: matières choisies. */
				'projet' => __( 'Salle de bains composée sur le site : %s.', 'socle' ),
				'type'   => __( 'Salle de bains', 'socle' ),
			)
		);
	}
);

// Précharge les polices du texte et des titres de l'identité active : texte affiché plus tôt, sans saut de mise en page.
add_action(
	'wp_head',
	static function () {
		$familles = wp_get_global_settings( array( 'typography', 'fontFamilies' ) );
		foreach ( array_merge( ...array_values( array_filter( (array) $familles, 'is_array' ) ) ) as $famille ) {
			if ( ! in_array( $famille['slug'] ?? '', array( 'texte', 'titres' ), true ) || empty( $famille['fontFace'][0]['src'] ) ) {
				continue;
			}
			$src = (array) $famille['fontFace'][0]['src'];
			$src = str_replace( 'file:./', get_stylesheet_directory_uri() . '/', (string) $src[0] );
			if ( ! str_ends_with( $src, '.woff2' ) ) {
				continue;
			}
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $src ) );
		}
	},
	2
);
