<?php
/**
 * Title: Coordonnées
 * Slug: socle/coordonnees
 * Categories: socle-sections
 * Description: Téléphone, e-mail, horaires, zone et adresse, tirés de la fiche Infos entreprise.
 * Keywords: contact, coordonnées, horaires
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"className":"socle-coordonnees","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group socle-coordonnees">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Téléphone', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"socle-appel","metadata":{"bindings":{"text":{"source":"socle/infos","args":{"key":"telephone"}},"url":{"source":"socle/infos","args":{"key":"telephone_lien"}}}}} -->
<div class="wp-block-button socle-appel"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Téléphone', 'socle' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'E-mail', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"text":{"source":"socle/infos","args":{"key":"email"}},"url":{"source":"socle/infos","args":{"key":"email_lien"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'E-mail', 'socle' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Horaires', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"socle/infos","args":{"key":"horaires"}}}}} -->
<p><?php esc_html_e( 'Horaires', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Zone d’intervention', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"socle/infos","args":{"key":"zone"}}}}} -->
<p><?php esc_html_e( 'Zone', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Adresse', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"socle/infos","args":{"key":"adresse_complete"}}}}} -->
<p><?php esc_html_e( 'Adresse', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
