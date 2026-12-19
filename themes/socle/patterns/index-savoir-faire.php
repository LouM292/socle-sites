<?php
/**
 * Title: Index des savoir-faire
 * Slug: socle/index-savoir-faire
 * Categories: socle-sections
 * Description: Phrase d’ouverture puis lignes numérotées cliquables : grand titre, phrase, flèche.
 * Keywords: prestations, services, liste, index
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns {"align":"wide","className":"socle-ouverture"} -->
<div class="wp-block-columns alignwide socle-ouverture"><!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( '(01) Savoir-faire', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"75%"} -->
<div class="wp-block-column" style="flex-basis:75%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Un seul interlocuteur, de l’esquisse au premier arrosage. Puis des années d’entretien, si vous le souhaitez.', 'socle' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"socle-index","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide socle-index"><!-- wp:group {"className":"socle-index__ligne","layout":{"type":"default"}} -->
<div class="wp-block-group socle-index__ligne"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( '01', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#"><?php esc_html_e( 'Conception', 'socle' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"socle-index__texte"} -->
<p class="socle-index__texte"><?php esc_html_e( 'Plans, coupes, images 3D et palette végétale adaptée à votre sol et à l’exposition.', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"socle-index__ligne","layout":{"type":"default"}} -->
<div class="wp-block-group socle-index__ligne"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( '02', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#"><?php esc_html_e( 'Construction', 'socle' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"socle-index__texte"} -->
<p class="socle-index__texte"><?php esc_html_e( 'Terrasses bois et pierre, murets, bassins, éclairage, arrosage enterré.', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"socle-index__ligne","layout":{"type":"default"}} -->
<div class="wp-block-group socle-index__ligne"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( '03', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#"><?php esc_html_e( 'Entretien', 'socle' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"socle-index__texte"} -->
<p class="socle-index__texte"><?php esc_html_e( 'Contrat à l’année, taille architecturée, un jardinier qui connaît votre jardin.', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
