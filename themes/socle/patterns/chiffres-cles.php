<?php
/**
 * Title: Chiffres clés (cartes avec pictogramme)
 * Slug: socle/chiffres-cles
 * Categories: socle-sections
 * Description: Trois cartes : pictogramme, chiffre et libellé. Des chiffres vrais et vérifiables uniquement. Pictogramme : classe socle-icone-maison, equipe, zone, garantie, horloge ou cle.
 * Keywords: chiffres, atouts, ancienneté, réassurance
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:columns {"align":"wide","className":"socle-chiffres"} -->
<div class="wp-block-columns alignwide socle-chiffres">
<!-- wp:column {"className":"socle-icone-maison"} -->
<div class="wp-block-column socle-icone-maison">
<!-- wp:paragraph {"className":"socle-chiffre__valeur"} -->
<p class="socle-chiffre__valeur"><?php esc_html_e( 'Depuis 2010', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"socle-chiffre__libelle"} -->
<p class="socle-chiffre__libelle"><?php esc_html_e( 'Une entreprise de la commune', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"socle-icone-cle"} -->
<div class="wp-block-column socle-icone-cle">
<!-- wp:paragraph {"className":"socle-chiffre__valeur"} -->
<p class="socle-chiffre__valeur"><?php esc_html_e( '500 chantiers', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"socle-chiffre__libelle"} -->
<p class="socle-chiffre__libelle"><?php esc_html_e( 'Réalisés dans le secteur', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"socle-icone-zone"} -->
<div class="wp-block-column socle-icone-zone">
<!-- wp:paragraph {"className":"socle-chiffre__valeur"} -->
<p class="socle-chiffre__valeur"><?php esc_html_e( '20 km autour', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"socle-chiffre__libelle"} -->
<p class="socle-chiffre__libelle"><?php esc_html_e( 'Notre zone d’intervention', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
