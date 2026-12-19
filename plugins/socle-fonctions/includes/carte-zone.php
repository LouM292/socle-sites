<?php
/**
 * Carte de zone : projection commune au bloc « socle/zone » et au fond de carte.
 *
 * Le fond de carte (terre, mer, limites des communes) est un fichier SVG produit une fois
 * par la commande d'atelier `wp socle carte`, à partir des contours officiels des communes
 * (IGN Admin Express, licence ouverte). Il est rangé dans wp-content/uploads/socle-cartes/
 * et affiché directement dans la page : aucun service de cartographie, aucune requête externe.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

// Dimensions du dessin et rayon affiché, en pixels.
const SOCLE_ZONE_LARGEUR = 600;
const SOCLE_ZONE_HAUTEUR = 420;
const SOCLE_ZONE_RAYON   = 170;

/**
 * Projette des coordonnées GPS dans le dessin (projection équirectangulaire locale,
 * précise à quelques mètres près sur 50 km).
 *
 * @param float $lat        Latitude.
 * @param float $lon        Longitude.
 * @param float $centre_lat Latitude du centre de la carte.
 * @param float $centre_lon Longitude du centre de la carte.
 * @param float $rayon_km   Rayon d'intervention en km (dessiné à SOCLE_ZONE_RAYON pixels).
 * @return array{0: float, 1: float, 2: float} x, y en pixels et distance au centre en km.
 */
function socle_zone_projeter( $lat, $lon, $centre_lat, $centre_lon, $rayon_km ) {
	$echelle = SOCLE_ZONE_RAYON / max( 1, (float) $rayon_km );
	$dx      = ( $lon - $centre_lon ) * 111.32 * cos( deg2rad( $centre_lat ) );
	$dy      = ( $lat - $centre_lat ) * 110.57;
	return array(
		SOCLE_ZONE_LARGEUR / 2 + $dx * $echelle,
		SOCLE_ZONE_HAUTEUR / 2 - $dy * $echelle,
		sqrt( $dx ** 2 + $dy ** 2 ),
	);
}

/**
 * Chemin du dossier des fonds de carte (propre à chaque site, hors socle).
 *
 * @return string
 */
function socle_zone_dossier_fonds() {
	return trailingslashit( wp_upload_dir( null, false )['basedir'] ) . 'socle-cartes';
}

/**
 * Normalise un nom de commune pour comparer la liste du bloc et les contours officiels
 * (« Le Relecq-Kerhuon » et « Relecq-Kerhuon » désignent la même commune).
 *
 * @param string $nom Nom.
 * @return string
 */
function socle_zone_cle_commune( $nom ) {
	$nom = remove_accents( mb_strtolower( trim( $nom ) ) );
	$nom = preg_replace( "/^(le|la|les|l')\s*/", '', $nom );
	return preg_replace( '/[^a-z0-9]+/', '-', $nom );
}

/**
 * Contenu du fond de carte, prêt à être placé dans le SVG du bloc.
 * Les communes desservies reçoivent la classe socle-zone__commune--desservie.
 *
 * @param string   $fond        Nom du fond (fichier socle-cartes/<fond>.svg).
 * @param string[] $desservies  Noms des communes desservies.
 * @return string Éléments SVG filtrés, ou chaîne vide.
 */
function socle_zone_fond( $fond, $desservies ) {
	$fond = sanitize_file_name( (string) $fond );
	if ( '' === $fond ) {
		return '';
	}
	$fichier = socle_zone_dossier_fonds() . "/$fond.svg";
	if ( ! is_readable( $fichier ) ) {
		return '';
	}
	$svg = (string) file_get_contents( $fichier ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local du site.
	if ( ! preg_match( '#<svg[^>]*>(.*)</svg>#s', $svg, $m ) ) {
		return '';
	}

	// Seuls des tracés et des textes sont acceptés : rien d'actif ne peut passer.
	$autorise = array(
		'g'    => array( 'class' => true ),
		'path' => array(
			'd'        => true,
			'class'    => true,
			'data-nom' => true,
		),
		'text' => array(
			'x'           => true,
			'y'           => true,
			'class'       => true,
			'text-anchor' => true,
			'transform'   => true,
		),
	);
	$contenu  = wp_kses( $m[1], $autorise );

	$cles = array_flip( array_map( 'socle_zone_cle_commune', $desservies ) );
	return preg_replace_callback(
		// wp_kses peut changer l'ordre des attributs : on cherche data-nom dans toute la balise.
		'#<path class="socle-zone__commune"([^>]*?) data-nom="([^"]*)"#',
		static function ( $p ) use ( $cles ) {
			$classe = isset( $cles[ socle_zone_cle_commune( html_entity_decode( $p[2] ) ) ] ) ? 'socle-zone__commune socle-zone__commune--desservie' : 'socle-zone__commune';
			return '<path class="' . $classe . '"' . $p[1] . ' data-nom="' . $p[2] . '"';
		},
		$contenu
	);
}

/**
 * Liste des fonds de carte disponibles sur ce site (pour les réglages du bloc).
 *
 * @return string[]
 */
function socle_zone_fonds_disponibles() {
	$fichiers = glob( socle_zone_dossier_fonds() . '/*.svg' );
	return array_map( static fn( $f ) => basename( $f, '.svg' ), $fichiers ? $fichiers : array() );
}
