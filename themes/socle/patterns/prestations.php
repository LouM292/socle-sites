<?php
/**
 * Title: Prestations en 3 colonnes
 * Slug: socle/prestations
 * Categories: socle-sections
 * Description: Trois prestations avec lien, puis quatre engagements.
 * Keywords: services, prestations, offre
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-claire","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-claire" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","className":"socle-entete-section","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide socle-entete-section">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Nos prestations', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( '01 — Prestations', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"align":"wide","className":"socle-cartes"} -->
<div class="wp-block-columns alignwide socle-cartes">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( 'A.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Première prestation', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Ce que vous faites, en deux phrases concrètes. Le bénéfice pour le client avant la technique.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/prestations/' ) ); ?>"><?php esc_html_e( 'En savoir plus →', 'socle' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( 'B.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Deuxième prestation', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Ce que vous faites, en deux phrases concrètes. Le bénéfice pour le client avant la technique.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/prestations/' ) ); ?>"><?php esc_html_e( 'En savoir plus →', 'socle' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( 'C.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Troisième prestation', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Ce que vous faites, en deux phrases concrètes. Le bénéfice pour le client avant la technique.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/prestations/' ) ); ?>"><?php esc_html_e( 'En savoir plus →', 'socle' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:columns {"align":"wide","className":"socle-engagements"} -->
<div class="wp-block-columns alignwide socle-engagements">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Devis écrit</strong>Avant chaque chantier, sans surprise.', 'socle' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Garantie</strong>Votre assurance ou garantie principale.', 'socle' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Chantier propre</strong>Protection des sols, déchets évacués.', 'socle' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Label ou qualification</strong>Ce qu’il permet au client d’obtenir.', 'socle' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
