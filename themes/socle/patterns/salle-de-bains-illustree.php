<?php
/**
 * Title: Salle de bains illustrée
 * Slug: socle/salle-de-bains-illustree
 * Categories: socle-sections
 * Description: Image de synthèse d’une salle de bains avec six repères. À placer dans un groupe « socle-piece », avant une liste « socle-piece__liste » de six éléments (titre en gras, phrase, puis en italique ce qui ne se voit pas) : survoler ou toucher un élément l’éclaire et dessine ce qui est caché derrière.
 * Keywords: plombier, salle de bains, douche, survol, illustration
 * Viewport Width: 900
 *
 * @package Socle
 */

?>
<!-- wp:html -->
<div class="socle-piece__vue">
<div class="socle-piece__cadre"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/salle-de-bains.webp' ) ); ?>" width="1600" height="1100" alt="<?php esc_attr_e( 'Image de synthèse : salle de bains avec douche de plain-pied, carrelage bleu, meuble vasque en chêne, WC suspendu et sèche-serviettes noir', 'socle' ); ?>"/>
<?php require get_theme_file_path( 'assets/illustrations/salle-de-bains.svg' ); ?>
<?php
foreach ( array( '27.8,85.7', '17.1,47.5', '48.8,64.3', '76,83.5', '92.7,47.6', '33.7,52.3' ) as $socle_i => $socle_point ) {
	list( $socle_x, $socle_y ) = explode( ',', $socle_point );
	printf( '<span class="socle-piece__point" aria-hidden="true" data-zone="%1$d" style="left:%2$s%%;top:%3$s%%">%1$d</span>', (int) $socle_i + 1, esc_attr( $socle_x ), esc_attr( $socle_y ) );
}
?>
</div>
<p class="socle-piece__note" aria-hidden="true" data-invite="<?php esc_attr_e( 'Survolez ou touchez un numéro.', 'socle' ); ?>"></p>
</div>
<!-- /wp:html -->
