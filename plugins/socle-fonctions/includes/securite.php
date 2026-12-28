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
