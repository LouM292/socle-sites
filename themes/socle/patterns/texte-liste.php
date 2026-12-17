<?php
/**
 * Title: Texte et liste à coches
 * Slug: socle/texte-liste
 * Categories: socle-sections
 * Description: Titre, paragraphe et liste.
 * Keywords: texte, liste, détail
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Ce qui est compris', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Un paragraphe d’introduction qui pose le contexte.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-coches"} -->
<ul class="wp-block-list is-style-coches">
<!-- wp:list-item -->
<li><?php esc_html_e( 'Premier point inclus', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Deuxième point inclus', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Troisième point inclus', 'socle' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
