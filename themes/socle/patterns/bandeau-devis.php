<?php
/**
 * Title: Bandeau d’appel au devis
 * Slug: socle/bandeau-devis
 * Categories: socle-sections
 * Description: Bandeau coloré avec boutons Devis et Appeler.
 * Keywords: devis, appel, contact
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-accent","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-accent" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"metadata":{"bindings":{"content":{"source":"socle/infos","args":{"key":"promesse_devis"}}}}} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Un devis clair, sous 48 h.', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/devis/' ) ); ?>"><?php esc_html_e( 'Demander un devis', 'socle' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"socle-appel is-style-outline","metadata":{"bindings":{"text":{"source":"socle/infos","args":{"key":"telephone"}},"url":{"source":"socle/infos","args":{"key":"telephone_lien"}}}}} -->
<div class="wp-block-button socle-appel is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Appeler', 'socle' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
