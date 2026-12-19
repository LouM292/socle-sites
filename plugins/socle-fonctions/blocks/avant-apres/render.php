<?php
/**
 * Rendu du bloc avant / après : deux photos superposées et un curseur natif
 * (champ « range »), utilisable à la souris, au doigt et au clavier.
 * Sans JavaScript, les deux photos s'affichent côte à côte.
 *
 * @package Socle
 *
 * @var array $attributes Attributs du bloc.
 */

defined( 'ABSPATH' ) || exit;

$socle_avant = (int) $attributes['avantId'];
$socle_apres = (int) $attributes['apresId'];

if ( ! $socle_avant || ! $socle_apres || ! wp_attachment_is_image( $socle_avant ) || ! wp_attachment_is_image( $socle_apres ) ) {
	if ( wp_is_serving_rest_request() ) {
		echo '<p>' . esc_html__( 'Choisissez la photo avant et la photo après dans les réglages du bloc.', 'socle-fonctions' ) . '</p>';
	}
	return;
}

$socle_libelle_avant = '' !== trim( $attributes['libelleAvant'] ) ? $attributes['libelleAvant'] : __( 'Avant', 'socle-fonctions' );
$socle_libelle_apres = '' !== trim( $attributes['libelleApres'] ) ? $attributes['libelleApres'] : __( 'Après', 'socle-fonctions' );

// Les deux photos prennent le format de la photo « après ».
$socle_meta      = wp_get_attachment_metadata( $socle_apres );
$socle_ratio     = ! empty( $socle_meta['width'] ) && ! empty( $socle_meta['height'] ) ? $socle_meta['width'] . ' / ' . $socle_meta['height'] : '4 / 3';
$socle_tailles   = '(max-width: 781px) 100vw, 640px';
$socle_attributs = get_block_wrapper_attributes(
	array(
		'class' => 'socle-avant-apres',
		'style' => '--position:50%;--ratio:' . $socle_ratio,
	)
);
?>
<figure <?php echo $socle_attributs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fourni échappé par WordPress. ?>>
	<div class="socle-avant-apres__cadre">
		<div class="socle-avant-apres__photo socle-avant-apres__photo--apres">
			<?php echo wp_get_attachment_image( $socle_apres, 'large', false, array( 'sizes' => $socle_tailles ) ); ?>
			<span class="socle-avant-apres__libelle"><?php echo esc_html( $socle_libelle_apres ); ?></span>
		</div>
		<div class="socle-avant-apres__photo socle-avant-apres__photo--avant">
			<?php echo wp_get_attachment_image( $socle_avant, 'large', false, array( 'sizes' => $socle_tailles ) ); ?>
			<span class="socle-avant-apres__libelle"><?php echo esc_html( $socle_libelle_avant ); ?></span>
		</div>
		<span class="socle-avant-apres__poignee" aria-hidden="true"></span>
		<input
			type="range"
			class="socle-avant-apres__curseur"
			min="0"
			max="100"
			value="50"
			aria-label="<?php echo esc_attr( sprintf( /* translators: 1: libellé avant, 2: libellé après. */ __( 'Comparer les photos %1$s et %2$s', 'socle-fonctions' ), $socle_libelle_avant, $socle_libelle_apres ) ); ?>"
			data-texte="<?php echo esc_attr( sprintf( /* translators: 1: libellé avant ; %%s reste tel quel (pourcentage). */ __( '%1$s visible à %%s %%', 'socle-fonctions' ), $socle_libelle_avant ) ); ?>"
		>
	</div>
	<?php if ( '' !== trim( $attributes['legende'] ) ) : ?>
		<figcaption class="wp-element-caption">
		<?php
		echo wp_kses(
			$attributes['legende'],
			array(
				'a'      => array( 'href' => true ),
				'em'     => array(),
				'strong' => array(),
			)
		);
		?>
												</figcaption>
	<?php endif; ?>
</figure>
