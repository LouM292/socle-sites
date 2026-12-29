<?php
/**
 * Réglages de sécurité et de mises à jour communs à tous les sites.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

// Pas d'édition de fichiers depuis l'administration.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- constante de WordPress.
}

// Mises à jour automatiques de WordPress (y compris majeures), des extensions et des traductions.
add_filter( 'allow_major_auto_core_updates', '__return_true' );
add_filter( 'auto_update_plugin', '__return_true' );
add_filter( 'auto_update_translation', '__return_true' );

// XML-RPC inutile pour un site vitrine.
add_filter( 'xmlrpc_enabled', '__return_false' );

// Ne pas afficher la version de WordPress dans le code des pages.
remove_action( 'wp_head', 'wp_generator' );

// Pas de page « auteur » : elle afficherait l'identifiant de connexion (adresses /?author=1 et /author/…).
// Priorité 1 : avant la redirection de WordPress, qui dévoilerait déjà l'identifiant dans l'adresse.
add_action(
	'template_redirect',
	static function () {
		if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple lecture de l'adresse.
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);

/*
 * Discrétion : le nom du compte qui publie ne doit apparaître nulle part sur le site public.
 */

// Liste des comptes (/wp-json/wp/v2/users) : réservée aux personnes connectées (l'éditeur s'en sert).
add_filter(
	'rest_endpoints',
	static function ( $routes ) {
		if ( ! is_user_logged_in() ) {
			unset( $routes['/wp/v2/users'], $routes['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $routes;
	}
);

// Aperçus intégrés (oEmbed) : pas de nom d'auteur.
add_filter(
	'oembed_response_data',
	static function ( $donnees ) {
		unset( $donnees['author_name'], $donnees['author_url'] );
		return $donnees;
	}
);

// Flux RSS : l'auteur affiché est le nom du site.
add_filter(
	'the_author',
	static function ( $auteur ) {
		return is_feed() ? get_bloginfo( 'name' ) : $auteur;
	}
);

// E-mails envoyés par le site : au nom du site (et non « WordPress »), depuis l'adresse de la fiche
// quand elle est sur le domaine du site (sinon l'hébergeur garde son adresse, pour ne pas finir en indésirables).
add_filter(
	'wp_mail_from_name',
	static function ( $nom ) {
		return 'WordPress' === $nom ? wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) : $nom;
	}
);
add_filter(
	'wp_mail_from',
	static function ( $adresse ) {
		$email   = function_exists( 'socle_info' ) ? (string) socle_info( 'email' ) : '';
		$domaine = preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
		if ( is_email( $email ) && $domaine && strtolower( substr( strrchr( $email, '@' ), 1 ) ) === strtolower( $domaine ) ) {
			return $email;
		}
		return $adresse;
	}
);
