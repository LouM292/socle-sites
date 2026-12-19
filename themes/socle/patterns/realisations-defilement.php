<?php
/**
 * Title: Réalisations qui défilent
 * Slug: socle/realisations-defilement
 * Categories: socle-sections
 * Description: Grand titre et réalisations récentes en photos verticales qui défilent à l’horizontale.
 * Keywords: réalisations, galerie, défilement, portfolio
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-claire","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-claire" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"className":"socle-titre-grand"} -->
<h2 class="wp-block-heading socle-titre-grand"><?php esc_html_e( 'Réalisations', 'socle' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( '(03) Faire défiler →', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":11,"query":{"perPage":7,"pages":0,"offset":0,"postType":"realisation","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"socle-defilement"} -->
<div class="wp-block-query alignwide socle-defilement"><!-- wp:post-template -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/4","sizeSlug":"large"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"className":"is-style-etiquette","excerptLength":12} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"align":"wide","className":"is-style-etiquette"} -->
<p class="alignwide is-style-etiquette"><?php esc_html_e( 'Réalisations fictives – photos d’illustration ·', 'socle' ); ?> <a href="#"><?php esc_html_e( 'Toutes les réalisations', 'socle' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
