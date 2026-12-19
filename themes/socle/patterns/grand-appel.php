<?php
/**
 * Title: Grand appel final
 * Slug: socle/grand-appel
 * Categories: socle-sections
 * Description: Panneau d’accent arrondi « On en parle ? », téléphone, e-mail et zone tirés de la fiche, bouton vers le devis. À placer en fin de page.
 * Keywords: contact, devis, appel, fin de page
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"socle-grand-appel","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull socle-grand-appel" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:group {"align":"wide","className":"socle-grand-appel__panneau","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide socle-grand-appel__panneau"><!-- wp:heading {"className":"socle-titre-grand"} -->
<h2 class="wp-block-heading socle-titre-grand"><?php esc_html_e( 'On en parle ?', 'socle' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:column {"verticalAlignment":"bottom","width":"42%","className":"socle-grand-appel__coordonnees"} -->
<div class="wp-block-column is-vertically-aligned-bottom socle-grand-appel__coordonnees" style="flex-basis:42%"><!-- wp:buttons {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"socle-appel socle-grand-appel__lien","metadata":{"bindings":{"text":{"source":"socle/infos","args":{"key":"telephone"}},"url":{"source":"socle/infos","args":{"key":"telephone_lien"}}}}} -->
<div class="wp-block-button socle-appel socle-grand-appel__lien"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Téléphone', 'socle' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"socle-grand-appel__lien","metadata":{"bindings":{"text":{"source":"socle/infos","args":{"key":"email"}},"url":{"source":"socle/infos","args":{"key":"email_lien"}}}}} -->
<div class="wp-block-button socle-grand-appel__lien"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'E-mail', 'socle' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"33%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:33%"><!-- wp:paragraph {"className":"is-style-etiquette","metadata":{"bindings":{"content":{"source":"socle/infos","args":{"key":"zone"}}}}} -->
<p class="is-style-etiquette"><?php esc_html_e( 'Zone d’intervention', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-etiquette socle-horaires","metadata":{"bindings":{"content":{"source":"socle/infos","args":{"key":"horaires"}}}}} -->
<p class="is-style-etiquette socle-horaires"><?php esc_html_e( 'Horaires', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"25%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:25%"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/devis/' ) ); ?>"><?php esc_html_e( 'Décrire mon projet →', 'socle' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
