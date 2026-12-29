<?php
/**
 * Plugin Name:       Socle – fonctions
 * Description:       Fonctions communes des sites vitrines : infos entreprise, réalisations, formulaire de devis, carte de zone, mode démonstration, données structurées, SEO de base, réglages de sécurité.
 * Version:           0.7.1
 * Requires at least: 7.0
 * Requires PHP:      8.1
 * Author:            Atelier (nom provisoire)
 * License:           GPL-2.0-or-later
 * Text Domain:       socle-fonctions
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

define( 'SOCLE_FONCTIONS_VERSION', '0.7.1' );
define( 'SOCLE_FONCTIONS_DIR', __DIR__ );

require_once __DIR__ . '/includes/infos-entreprise.php';
require_once __DIR__ . '/includes/realisations.php';
require_once __DIR__ . '/includes/demandes.php';
require_once __DIR__ . '/includes/carte-zone.php';
require_once __DIR__ . '/includes/blocs.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/mode-demo.php';
require_once __DIR__ . '/includes/donnees-structurees.php';
require_once __DIR__ . '/includes/securite.php';

if ( ( defined( 'WP_CLI' ) && WP_CLI ) || is_admin() ) {
	require_once __DIR__ . '/includes/demos.php';
	require_once __DIR__ . '/includes/commandes-cli.php';
}
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/includes/commandes-export.php';
}
if ( is_admin() ) {
	require_once __DIR__ . '/includes/remplir-admin.php';
}

register_activation_hook(
	__FILE__,
	static function () {
		socle_enregistrer_realisations();
		socle_enregistrer_demandes();
		flush_rewrite_rules();
	}
);

register_deactivation_hook(
	__FILE__,
	static function () {
		wp_clear_scheduled_hook( 'socle_purger_demandes' );
	}
);
