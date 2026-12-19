<?php
/**
 * Title: Avis en grande citation
 * Slug: socle/citation-geante
 * Categories: socle-sections
 * Description: Un avis client en très grand, sur fond clair, marqué fictif tant qu’il n’est pas réel.
 * Keywords: avis, témoignage, citation
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-claire","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-claire" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"align":"wide","className":"is-style-etiquette"} -->
<p class="alignwide is-style-etiquette"><?php esc_html_e( '(05) Ils en parlent · Avis fictifs – démonstration', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:quote {"align":"wide","className":"socle-citation-geante"} -->
<blockquote class="wp-block-quote alignwide socle-citation-geante"><!-- wp:paragraph -->
<p><?php esc_html_e( '« Notre talus en friche est devenu un escalier de granit qu’on traverse dix fois par jour. Le chantier a duré une semaine, à la date annoncée. »', 'socle' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Claire et Yann, Plougastel-Daoulas (avis fictif)', 'socle' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->
