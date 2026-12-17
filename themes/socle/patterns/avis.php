<?php
/**
 * Title: Avis clients
 * Slug: socle/avis
 * Categories: socle-sections
 * Description: Trois avis clients en colonnes.
 * Keywords: avis, témoignages, clients
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","className":"socle-entete-section","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide socle-entete-section">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Ce qu’en disent nos clients', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( 'Avis clients', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"align":"wide","className":"socle-avis"} -->
<div class="wp-block-columns alignwide socle-avis">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:quote -->
<blockquote class="wp-block-quote">
<!-- wp:paragraph -->
<p><?php esc_html_e( '« Ce que le client a apprécié, avec ses mots : délai, propreté, prix respecté. »', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<cite><?php esc_html_e( 'Prénom N. · Commune', 'socle' ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:quote -->
<blockquote class="wp-block-quote">
<!-- wp:paragraph -->
<p><?php esc_html_e( '« Ce que le client a apprécié, avec ses mots : délai, propreté, prix respecté. »', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<cite><?php esc_html_e( 'Prénom N. · Commune', 'socle' ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:quote -->
<blockquote class="wp-block-quote">
<!-- wp:paragraph -->
<p><?php esc_html_e( '« Ce que le client a apprécié, avec ses mots : délai, propreté, prix respecté. »', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<cite><?php esc_html_e( 'Prénom N. · Commune', 'socle' ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
