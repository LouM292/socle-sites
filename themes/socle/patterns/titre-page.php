<?php
/**
 * Title: Titre de page
 * Slug: socle/titre-page
 * Categories: socle-sections
 * Description: Étiquette, titre, introduction et boutons, en haut d’une page intérieure.
 * Keywords: titre, en-tête, page
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"socle-accroche","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull socle-accroche" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( 'Rubrique', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Titre de la page', 'socle' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Une ou deux phrases qui disent au visiteur ce qu’il trouvera ici et ce qu’il peut faire ensuite.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"socle-appel","metadata":{"bindings":{"url":{"source":"socle/infos","args":{"key":"telephone_lien"}}}}} -->
<div class="wp-block-button socle-appel"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Appeler', 'socle' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/devis/' ) ); ?>"><?php esc_html_e( 'Demander un devis', 'socle' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
