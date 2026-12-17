<?php
/**
 * Title: Formulaire de devis et coordonnées
 * Slug: socle/devis-contact
 * Categories: socle-sections
 * Description: Le formulaire de devis à gauche, les coordonnées à droite.
 * Keywords: devis, formulaire, contact
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Votre demande de devis', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Quelques questions pour bien préparer notre réponse. Pour une urgence, appelez directement.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:socle/devis /-->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%">
<!-- wp:group {"className":"is-style-section-claire socle-encadre","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-claire socle-encadre" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40)">
<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Nous joindre', 'socle' ); ?></h2>
<!-- /wp:heading -->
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
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
