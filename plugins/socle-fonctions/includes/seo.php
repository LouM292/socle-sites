<?php
/**
 * SEO de base, sans extension : description de chaque page tirée de son extrait.
 * Titres, adresses propres, balises canoniques et plan du site sont fournis par WordPress.
 * Si une extension SEO est installée (The SEO Framework…), elle prend le relais.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

// Les pages ont un champ « Extrait » : il sert de description pour Google.
add_action(
	'init',
	static function () {
		add_post_type_support( 'page', 'excerpt' );
	}
);

add_action(
	'wp_head',
	static function () {
		if ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
			return;
		}
		$description = '';
		if ( is_singular() ) {
			$description = has_excerpt() ? get_the_excerpt() : '';
		} elseif ( is_post_type_archive( 'realisation' ) ) {
			$description = (string) get_option( 'socle_description_realisations', '' );
		}
		if ( '' === $description && is_front_page() ) {
			$description = get_bloginfo( 'description' );
		}
		$description = trim( wp_strip_all_tags( $description ) );
		if ( '' !== $description ) {
			printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( wp_html_excerpt( $description, 160, '…' ) ) );
		}
	},
	1
);

// Les demandes de devis et les pièces jointes n'ont rien à faire dans le plan du site.
add_filter(
	'wp_sitemaps_post_types',
	static function ( $types ) {
		unset( $types['socle_demande'], $types['attachment'] );
		return $types;
	}
);
add_filter(
	'wp_sitemaps_add_provider',
	static function ( $fournisseur, $nom ) {
		return 'users' === $nom ? false : $fournisseur;
	},
	10,
	2
);
