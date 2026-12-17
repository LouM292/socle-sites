<?php
/**
 * Title: Accroche (haut de page d’accueil)
 * Slug: socle/accroche
 * Categories: socle-sections
 * Description: Promesse, sous-titre, boutons Appeler et Devis, illustration et badge.
 * Keywords: hero, accueil, accroche
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"socle-accroche","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull socle-accroche" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
<!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( 'Votre métier · Votre ville', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Votre promesse en une phrase claire', 'socle' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Ce que vous faites, pour qui, et où : en une ou deux lignes. Ajoutez un engagement concret, comme un délai d’intervention.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"socle-appel","metadata":{"bindings":{"url":{"source":"socle/infos","args":{"key":"telephone_lien"}}}}} -->
<div class="wp-block-button socle-appel"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Appeler maintenant', 'socle' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/devis/' ) ); ?>"><?php esc_html_e( 'Demander un devis', 'socle' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
<!-- wp:group {"className":"socle-illustration","layout":{"type":"default"}} -->
<div class="wp-block-group socle-illustration">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/schema-chauffage.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Illustration : schéma d’installation de chauffage', 'socle' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"socle-badge is-style-etiquette"} -->
<p class="socle-badge is-style-etiquette"><?php echo wp_kses_post( __( 'Urgence<strong>7 j/7 · sous 24 h</strong>', 'socle' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
