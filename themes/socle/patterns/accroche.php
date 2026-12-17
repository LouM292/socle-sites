<?php
/**
 * Title: Accroche (haut de page d'accueil)
 * Slug: socle/accroche
 * Categories: socle-sections
 * Description: Promesse, sous-titre et deux boutons : appeler et demander un devis.
 * Keywords: hero, accueil, accroche
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"socle-accroche","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull socle-accroche has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading"><?php esc_html_e( 'Votre promesse en une phrase claire', 'socle' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"fontSize":"large","textColor":"muted"} -->
	<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Ce que vous faites, pour qui, et où : en une ou deux lignes.', 'socle' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"socle-appel","metadata":{"bindings":{"url":{"source":"socle/infos","args":{"key":"telephone_lien"}}}}} -->
		<div class="wp-block-button socle-appel"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Appeler', 'socle' ); ?></a></div>
		<!-- /wp:button -->
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/devis/"><?php esc_html_e( 'Demander un devis', 'socle' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
