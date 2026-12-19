<?php
/**
 * Title: Chantier à la une (avant / après)
 * Slug: socle/chantier-avant-apres
 * Categories: socle-sections
 * Description: Un chantier mis en avant : photos avant / après à comparer au curseur, domaines, description et travaux réalisés. Uniquement vos propres chantiers, avec l’accord du client.
 * Keywords: avant, après, chantier, rénovation, réalisation
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","className":"is-style-filet"} -->
<h2 class="wp-block-heading has-text-align-center is-style-filet"><?php esc_html_e( 'Avant, après : un chantier récent', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"socle-chantier-une","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center socle-chantier-une">
<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:socle/avant-apres /-->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
<!-- wp:list {"className":"is-style-pastilles"} -->
<ul class="wp-block-list is-style-pastilles">
<!-- wp:list-item -->
<li><?php esc_html_e( 'Plomberie', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Sanitaires', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Sols et murs', 'socle' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Titre du chantier et commune', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Ce qui n’allait pas, ce qui a été fait, en combien de temps.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-coches"} -->
<ul class="wp-block-list is-style-coches">
<!-- wp:list-item -->
<li><?php esc_html_e( 'Travaux réalisés n° 1', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Travaux réalisés n° 2', 'socle' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
