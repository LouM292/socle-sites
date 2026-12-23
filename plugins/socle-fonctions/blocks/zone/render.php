<?php
/**
 * Rendu de la carte de zone : un dessin SVG calculé à partir des coordonnées
 * des communes. Aucun service de cartographie, aucune requête externe.
 *
 * @package Socle
 *
 * @var array $attributes Attributs du bloc.
 */

defined( 'ABSPATH' ) || exit;

$socle_communes = array();
foreach ( preg_split( '/\R/', (string) $attributes['communes'] ) as $socle_ligne ) {
	$socle_parties = array_map( 'trim', explode( ';', $socle_ligne ) );
	if ( 3 === count( $socle_parties ) && '' !== $socle_parties[0] && is_numeric( $socle_parties[1] ) && is_numeric( $socle_parties[2] ) ) {
		$socle_communes[] = array(
			'nom' => $socle_parties[0],
			'lat' => (float) $socle_parties[1],
			'lon' => (float) $socle_parties[2],
		);
	}
}

if ( ! $socle_communes ) {
	if ( wp_is_serving_rest_request() ) {
		echo '<p>' . esc_html__( 'Ajoutez les communes dans les réglages du bloc (Nom ; latitude ; longitude).', 'socle-fonctions' ) . '</p>';
	}
	return;
}

$socle_rayon   = max( 1, (float) $attributes['rayon'] );
$socle_largeur = SOCLE_ZONE_LARGEUR;
$socle_hauteur = SOCLE_ZONE_HAUTEUR;
$socle_cx      = $socle_largeur / 2;
$socle_cy      = $socle_hauteur / 2;
$socle_echelle = SOCLE_ZONE_RAYON / $socle_rayon; // Pixels par kilomètre.
$socle_centre  = $socle_communes[0];

foreach ( $socle_communes as &$socle_c ) {
	list( $socle_x, $socle_y, $socle_km ) = socle_zone_projeter( $socle_c['lat'], $socle_c['lon'], $socle_centre['lat'], $socle_centre['lon'], $socle_rayon );
	$socle_c['x']                         = round( $socle_x, 1 );
	$socle_c['y']                         = round( $socle_y, 1 );
	$socle_c['km']                        = (int) round( $socle_km );
	$socle_c['dedans']                    = $socle_c['x'] > 0 && $socle_c['x'] < $socle_largeur && $socle_c['y'] > 0 && $socle_c['y'] < $socle_hauteur;
}
unset( $socle_c );

$socle_fond = socle_zone_fond( $attributes['fond'] ?? '', wp_list_pluck( $socle_communes, 'nom' ) );

// Place les noms sans chevauchement : à droite, à gauche, au-dessus ou au-dessous du point.
$socle_boites = array();
foreach ( $socle_communes as $socle_i => $socle_c ) {
	$socle_boites[] = array( $socle_c['x'] - 5, $socle_c['y'] - 5, $socle_c['x'] + 5, $socle_c['y'] + 5 );
}
foreach ( $socle_communes as $socle_i => &$socle_c ) {
	$socle_c['tx']    = $socle_c['x'] + 9;
	$socle_c['ty']    = $socle_c['y'] + 4;
	$socle_c['ancre'] = 'start';
	if ( ! $socle_c['dedans'] ) {
		continue;
	}
	$socle_l      = mb_strlen( $socle_c['nom'] ) * ( 0 === $socle_i ? 10.2 : 7.9 );
	$socle_h      = 0 === $socle_i ? 14 : 11;
	$socle_essais = array(
		array( $socle_c['x'] + 9, $socle_c['y'] + 4, 'start' ),
		array( $socle_c['x'] - 9, $socle_c['y'] + 4, 'end' ),
		array( $socle_c['x'], $socle_c['y'] - 10, 'middle' ),
		array( $socle_c['x'], $socle_c['y'] + 19, 'middle' ),
		array( $socle_c['x'] - 9, $socle_c['y'] - 8, 'end' ),
		array( $socle_c['x'] - 9, $socle_c['y'] + 16, 'end' ),
		array( $socle_c['x'] + 9, $socle_c['y'] - 8, 'start' ),
		array( $socle_c['x'] + 9, $socle_c['y'] + 16, 'start' ),
		array( $socle_c['x'], $socle_c['y'] + 32, 'middle' ),
		array( $socle_c['x'], $socle_c['y'] - 23, 'middle' ),
	);
	foreach ( $socle_essais as $socle_essai ) {
		list( $socle_tx, $socle_ty, $socle_ancre ) = $socle_essai;
		$socle_x0                                  = 'start' === $socle_ancre ? $socle_tx : ( 'end' === $socle_ancre ? $socle_tx - $socle_l : $socle_tx - $socle_l / 2 );
		$socle_b                                   = array( $socle_x0, $socle_ty - $socle_h, $socle_x0 + $socle_l, $socle_ty + 2 );
		$socle_ok                                  = $socle_b[0] > 4 && $socle_b[2] < $socle_largeur - 4;
		foreach ( $socle_boites as $socle_k => $socle_autre ) {
			if ( $socle_k === $socle_i ) {
				continue;
			}
			if ( $socle_b[0] < $socle_autre[2] && $socle_b[2] > $socle_autre[0] && $socle_b[1] < $socle_autre[3] && $socle_b[3] > $socle_autre[1] ) {
				$socle_ok = false;
				break;
			}
		}
		if ( $socle_ok ) {
			break;
		}
	}
	if ( ! $socle_ok && 0 !== $socle_i ) {
		$socle_c['ancre'] = ''; // Aucune place libre : le point reste, le nom est dans la liste sous la carte.
		continue;
	}
	$socle_c['tx']    = $socle_tx;
	$socle_c['ty']    = $socle_ty;
	$socle_c['ancre'] = $socle_ancre;
	$socle_boites[]   = $socle_b;
}
unset( $socle_c );

$socle_id    = wp_unique_id( 'socle-zone-' );
$socle_titre = sprintf(
	/* translators: 1: commune principale, 2: rayon en km, 3: nombre de communes. */
	__( 'Carte schématique : %3$d communes desservies dans un rayon de %2$d km autour de %1$s.', 'socle-fonctions' ),
	$socle_centre['nom'],
	(int) $socle_rayon,
	count( $socle_communes )
);
$socle_pas = $socle_rayon > 40 ? 10 : 5; // Grille et échelle tous les 5 ou 10 km.
?>
<figure <?php echo get_block_wrapper_attributes( array( 'class' => 'socle-zone' . ( $socle_fond ? ' socle-zone--fond' : '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fourni échappé par WordPress. ?>>
	<svg viewBox="0 0 <?php echo (int) $socle_largeur . ' ' . (int) $socle_hauteur; ?>" role="img" aria-labelledby="<?php echo esc_attr( $socle_id ); ?>-titre" focusable="false">
		<title id="<?php echo esc_attr( $socle_id ); ?>-titre"><?php echo esc_html( $socle_titre ); ?></title>
		<g aria-hidden="true">
			<?php if ( $socle_fond ) : ?>
				<rect class="socle-zone__mer" x="0" y="0" width="<?php echo (int) $socle_largeur; ?>" height="<?php echo (int) $socle_hauteur; ?>"></rect>
				<?php echo $socle_fond; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtré par socle_zone_fond(). ?>
			<?php endif; ?>
			<?php for ( $socle_k = -8; $socle_k <= 8; $socle_k++ ) : ?>
				<?php $socle_p = $socle_k * $socle_pas * $socle_echelle; ?>
				<line class="socle-zone__grille" x1="<?php echo esc_attr( round( $socle_cx + $socle_p, 1 ) ); ?>" y1="0" x2="<?php echo esc_attr( round( $socle_cx + $socle_p, 1 ) ); ?>" y2="<?php echo (int) $socle_hauteur; ?>"></line>
				<line class="socle-zone__grille" x1="0" y1="<?php echo esc_attr( round( $socle_cy + $socle_p, 1 ) ); ?>" x2="<?php echo (int) $socle_largeur; ?>" y2="<?php echo esc_attr( round( $socle_cy + $socle_p, 1 ) ); ?>"></line>
			<?php endfor; ?>
			<rect class="socle-zone__cadre" x="0.5" y="0.5" width="<?php echo (int) $socle_largeur - 1; ?>" height="<?php echo (int) $socle_hauteur - 1; ?>"></rect>
			<circle class="socle-zone__rayon" cx="<?php echo esc_attr( $socle_cx ); ?>" cy="<?php echo esc_attr( $socle_cy ); ?>" r="170"></circle>
			<?php foreach ( $socle_communes as $socle_i => $socle_c ) : ?>
				<?php
				if ( ! $socle_c['dedans'] ) {
					continue;
				}
				$socle_est_centre = 0 === $socle_i;
				?>
				<circle class="socle-zone__point<?php echo $socle_est_centre ? ' socle-zone__point--centre' : ''; ?>" cx="<?php echo esc_attr( $socle_c['x'] ); ?>" cy="<?php echo esc_attr( $socle_c['y'] ); ?>" r="<?php echo $socle_est_centre ? 6 : 3.5; ?>"></circle>
				<?php if ( '' !== $socle_c['ancre'] ) : ?>
				<text class="socle-zone__nom<?php echo $socle_est_centre ? ' socle-zone__nom--centre' : ''; ?>" x="<?php echo esc_attr( $socle_c['tx'] ); ?>" y="<?php echo esc_attr( $socle_c['ty'] ); ?>" text-anchor="<?php echo esc_attr( $socle_c['ancre'] ); ?>"><?php echo esc_html( $socle_c['nom'] ); ?></text>
				<?php endif; ?>
			<?php endforeach; ?>
			<line class="socle-zone__echelle" x1="20" y1="<?php echo (int) $socle_hauteur - 20; ?>" x2="<?php echo esc_attr( round( 20 + $socle_pas * $socle_echelle, 1 ) ); ?>" y2="<?php echo (int) $socle_hauteur - 20; ?>"></line>
			<text class="socle-zone__legende" x="20" y="<?php echo (int) $socle_hauteur - 28; ?>"><?php echo esc_html( $socle_pas . ' km' ); ?></text>
			<text class="socle-zone__legende" x="<?php echo (int) $socle_largeur - 20; ?>" y="30" text-anchor="end">N ↑</text>
			<text class="socle-zone__legende" x="<?php echo (int) $socle_largeur - 20; ?>" y="<?php echo (int) $socle_hauteur - 20; ?>" text-anchor="end"><?php echo esc_html( sprintf( /* translators: %d: rayon en km. */ __( 'RAYON %d KM', 'socle-fonctions' ), (int) $socle_rayon ) ); ?></text>
		</g>
	</svg>
	<?php if ( $socle_fond ) : ?>
		<p class="socle-zone__source"><?php esc_html_e( 'Fond de carte : IGN Admin Express, licence ouverte Etalab.', 'socle-fonctions' ); ?></p>
	<?php endif; ?>
	<?php if ( $attributes['afficherListe'] ) : ?>
		<figcaption>
			<ul class="socle-zone__liste">
				<?php foreach ( $socle_communes as $socle_i => $socle_c ) : ?>
					<li>
						<?php
						echo esc_html(
							0 === $socle_i
								? $socle_c['nom']
								/* translators: 1: commune, 2: distance en km. */
								: sprintf( __( '%1$s (%2$d km)', 'socle-fonctions' ), $socle_c['nom'], $socle_c['km'] )
						);
						?>
					</li>
				<?php endforeach; ?>
			</ul>
		</figcaption>
	<?php endif; ?>
</figure>
