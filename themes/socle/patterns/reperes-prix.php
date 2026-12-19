<?php
/**
 * Title: Repères de prix
 * Slug: socle/reperes-prix
 * Categories: socle-sections
 * Description: Texte à gauche, tableau de prix indicatifs à droite, sur fond clair.
 * Keywords: prix, tarifs, tableau
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-claire","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-claire" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( '(02) Repères de prix', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Des fourchettes avant même la visite.', 'socle' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Prix indicatifs, pose comprise. Le devis ferme arrive après l’esquisse, poste par poste.', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:table {"hasFixedLayout":false,"className":"socle-tarifs"} -->
<figure class="wp-block-table socle-tarifs"><table><tbody><tr><td><?php esc_html_e( 'Terrasse en bois de pays, 20 m²', 'socle' ); ?></td><td><?php esc_html_e( 'à partir de 3 800 €', 'socle' ); ?></td></tr><tr><td><?php esc_html_e( 'Allée en pas japonais, 10 m', 'socle' ); ?></td><td><?php esc_html_e( 'à partir de 1 200 €', 'socle' ); ?></td></tr><tr><td><?php esc_html_e( 'Muret en pierre sèche, 8 m', 'socle' ); ?></td><td><?php esc_html_e( 'à partir de 2 400 €', 'socle' ); ?></td></tr><tr><td><?php esc_html_e( 'Haie libre plantée, 15 m', 'socle' ); ?></td><td><?php esc_html_e( 'à partir de 900 €', 'socle' ); ?></td></tr><tr><td><?php esc_html_e( 'Jardin complet, 300 m²', 'socle' ); ?></td><td><?php esc_html_e( 'sur esquisse', 'socle' ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php esc_html_e( 'Tarifs fictifs – démonstration. À remplacer par les prix réels de l’entreprise.', 'socle' ); ?></figcaption></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
