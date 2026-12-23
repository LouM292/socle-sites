<?php
/**
 * Mode démonstration : bandeau visible et site exclu des moteurs de recherche.
 * Activé par l'option socle_demo (commande : wp socle remplir-demo).
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

/**
 * Le mode démo est-il actif ?
 *
 * @return bool
 */
function socle_mode_demo() {
	return (bool) get_option( 'socle_demo', false );
}

add_action(
	'wp_body_open',
	static function () {
		if ( ! socle_mode_demo() ) {
			return;
		}
		printf(
			'<div class="socle-bandeau-demo" role="note">%s <a href="%s">%s</a></div>',
			esc_html__( 'Site de démonstration : entreprise, avis et réalisations fictifs.', 'socle-fonctions' ),
			esc_url( apply_filters( 'socle_demo_lien_atelier', 'https://atenumis.fr/' ) ),
			esc_html__( 'Créé par ATENUMIS', 'socle-fonctions' )
		);
	}
);

add_filter(
	'wp_robots',
	static function ( $robots ) {
		if ( socle_mode_demo() ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}
		return $robots;
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! socle_mode_demo() ) {
			return;
		}
		wp_register_style( 'socle-demo', false, array(), SOCLE_FONCTIONS_VERSION );
		wp_enqueue_style( 'socle-demo' );
		wp_add_inline_style(
			'socle-demo',
			'.socle-bandeau-demo{background:#111;color:#fff;text-align:center;font-size:.875rem;padding:.4rem 1rem}.socle-bandeau-demo a{color:inherit;font-weight:600;white-space:nowrap}'
		);
	}
);

// Sur la démo, le formulaire fonctionne vraiment : on prévient que personne ne viendra dépanner.
add_filter(
	'render_block_socle/devis',
	static function ( $html ) {
		if ( ! socle_mode_demo() ) {
			return $html;
		}
		$avis = sprintf(
			'<p class="socle-devis__demo"><strong>%s</strong> %s</p>',
			esc_html__( 'Démonstration :', 'socle-fonctions' ),
			esc_html__( 'ce formulaire fonctionne, mais l’entreprise est fictive. Aucun artisan ne recevra votre demande : n’y mettez pas de vraies coordonnées.', 'socle-fonctions' )
		);
		return preg_replace( '/(<div[^>]*id="socle-devis"[^>]*>)/', '$1' . $avis, $html, 1 );
	}
);
