<?php
/**
 * Title: Réalisations récentes
 * Slug: socle/realisations-recentes
 * Categories: socle-sections
 * Description: Les 3 dernières réalisations publiées, avec lien vers toutes.
 * Keywords: chantiers, réalisations, portfolio
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","className":"socle-entete-section","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide socle-entete-section">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Chantiers récents', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/realisations/' ) ); ?>"><?php esc_html_e( 'Toutes les réalisations →', 'socle' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":7,"query":{"perPage":3,"pages":0,"offset":0,"postType":"realisation","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"socle-realisations"} -->
<div class="wp-block-query alignwide socle-realisations">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","sizeSlug":"medium_large"} /-->
<!-- wp:post-excerpt {"className":"is-style-etiquette","excerptLength":20} /-->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
