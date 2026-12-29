<?php
/**
 * SEO de base, sans extension : description de chaque page tirée de son extrait.
 * Aperçu de partage (Open Graph) : titre, description et image de la page.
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

/**
 * Une extension SEO est-elle active ? Elle fournit alors ses propres balises.
 *
 * @return bool
 */
function socle_seo_externe() {
	return defined( 'THE_SEO_FRAMEWORK_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' );
}

/**
 * Description de la page affichée : extrait, description de la liste des réalisations ou slogan.
 * Une réalisation a un extrait très court (commune · type) : on lui ajoute le début de son texte.
 *
 * @return string
 */
function socle_seo_description() {
	$description = '';
	if ( is_singular() ) {
		$description = has_excerpt() ? get_the_excerpt() : '';
		if ( is_singular( 'realisation' ) ) {
			$texte       = preg_match( '#<p[^>]*>(.*?)</p>#s', (string) get_post()->post_content, $trouve ) ? preg_replace( '#<em>.*?</em>#s', '', $trouve[1] ) : '';
			$description = implode( '. ', array_filter( array( $description, trim( wp_strip_all_tags( $texte ) ) ) ) );
		}
	} elseif ( is_post_type_archive( 'realisation' ) ) {
		$description = (string) get_option( 'socle_description_realisations', '' );
	}
	if ( '' === $description && is_front_page() ) {
		$description = get_bloginfo( 'description' );
	}
	$description = trim( wp_strip_all_tags( $description ) );
	return mb_strlen( $description ) > 160 ? rtrim( wp_html_excerpt( $description, 159 ), ' ,;:' ) . '…' : $description;
}

/**
 * Image de l'aperçu de partage : image mise en avant, sinon image de partage du site, sinon icône du site.
 *
 * @return array Adresse, largeur, hauteur ; tableau vide sans image.
 */
function socle_seo_image() {
	$candidats = array(
		is_singular() ? (int) get_post_thumbnail_id() : 0,
		(int) get_option( 'socle_image_partage', 0 ),
		(int) get_option( 'site_icon', 0 ),
	);
	foreach ( array_filter( $candidats ) as $id ) {
		$image = wp_get_attachment_image_src( $id, 'full' );
		if ( $image ) {
			return array( $image[0], (int) $image[1], (int) $image[2] );
		}
	}
	return array();
}

add_action(
	'wp_head',
	static function () {
		if ( socle_seo_externe() ) {
			return;
		}
		$description = socle_seo_description();
		if ( '' !== $description ) {
			printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
		}
	},
	1
);

// Aperçu affiché quand on envoie l'adresse du site par SMS, WhatsApp, Messenger ou e-mail (Open Graph).
add_action(
	'wp_head',
	static function () {
		if ( socle_seo_externe() || is_404() || is_search() ) {
			return;
		}
		$adresse = is_post_type_archive( 'realisation' ) ? get_post_type_archive_link( 'realisation' ) : ( is_front_page() ? home_url( '/' ) : (string) wp_get_canonical_url() );
		$balises = array(
			'og:type'        => 'website',
			'og:locale'      => 'fr_FR',
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:title'       => wp_get_document_title(),
			'og:description' => socle_seo_description(),
			'og:url'         => $adresse,
		);
		$image   = socle_seo_image();
		if ( $image ) {
			$balises['og:image']        = $image[0];
			$balises['og:image:width']  = (string) $image[1];
			$balises['og:image:height'] = (string) $image[2];
		}
		foreach ( array_filter( $balises ) as $propriete => $valeur ) {
			// Le titre de WordPress est déjà encodé (&rsquo;, &#8211;…) : on le décode avant de l'échapper.
			printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $propriete ), esc_attr( html_entity_decode( $valeur, ENT_QUOTES, 'UTF-8' ) ) );
		}
		printf( "<meta name=\"twitter:card\" content=\"%s\">\n", $image && $image[1] >= 600 ? 'summary_large_image' : 'summary' );
		// Adresse de référence de la liste des réalisations (WordPress ne la donne que pour les pages).
		if ( is_post_type_archive( 'realisation' ) && ! is_paged() ) {
			printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $adresse ) );
		}
	},
	3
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

/**
 * Page des mentions légales à garder hors des moteurs de recherche ?
 * Oui dès que la fiche porte le nom d'un exploitant (entreprise individuelle) : la page reste publique
 * et liée dans le pied de page, mais une recherche sur ce nom ne doit pas y mener.
 *
 * @return WP_Post|null Page concernée.
 */
function socle_mentions_non_indexees() {
	return '' !== socle_info( 'exploitant' ) ? get_page_by_path( 'mentions-legales' ) : null;
}

add_filter(
	'wp_robots',
	static function ( $robots ) {
		$mentions = socle_mentions_non_indexees();
		if ( $mentions && is_page( $mentions->ID ) ) {
			$robots['noindex']   = true;
			$robots['noarchive'] = true;
		}
		return $robots;
	}
);

// Une page non indexée n'a pas sa place dans le plan du site.
add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( $args, $type ) {
		$mentions = 'page' === $type ? socle_mentions_non_indexees() : null;
		if ( $mentions ) {
			$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), array( $mentions->ID ) ); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- une seule page exclue.
		}
		return $args;
	},
	10,
	2
);
