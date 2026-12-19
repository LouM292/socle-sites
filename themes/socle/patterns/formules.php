<?php
/**
 * Title: Formules (contrats)
 * Slug: socle/formules
 * Categories: socle-sections
 * Description: Trois formules en cartes, celle du milieu mise en avant.
 * Keywords: tarifs, contrats, formules, abonnement
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","className":"socle-ouverture"} -->
<div class="wp-block-columns alignwide socle-ouverture"><!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( '(01) Contrats', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"75%"} -->
<div class="wp-block-column" style="flex-basis:75%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Trois formules, sans engagement de durée. Le même jardinier à chaque passage.', 'socle' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"socle-formules"} -->
<div class="wp-block-columns alignwide socle-formules"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( '4 passages par an', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Essentiel', 'socle' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"socle-formule__prix"} -->
<p class="socle-formule__prix"><?php esc_html_e( 'dès 65 € / mois', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Taille des haies deux fois par an', 'socle' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Désherbage manuel des massifs', 'socle' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Évacuation des déchets verts', 'socle' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/devis/' ) ); ?>"><?php esc_html_e( 'Choisir Essentiel', 'socle' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"socle-formule--mise-en-avant"} -->
<div class="wp-block-column socle-formule--mise-en-avant"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( 'Une visite par mois', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Saisons', 'socle' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"socle-formule__prix"} -->
<p class="socle-formule__prix"><?php esc_html_e( 'dès 140 € / mois', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Tout l’Essentiel, plus la tonte de mars à novembre', 'socle' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Taille architecturée des topiaires et arbustes', 'socle' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Paillage et nettoyage de la terrasse', 'socle' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/devis/' ) ); ?>"><?php esc_html_e( 'Choisir Saisons', 'socle' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( 'À la carte', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Sur mesure', 'socle' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"socle-formule__prix"} -->
<p class="socle-formule__prix"><?php esc_html_e( 'sur devis', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Grands jardins, copropriétés, résidences secondaires', 'socle' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Arrosage et éclairage suivis', 'socle' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Compte rendu photo après chaque passage', 'socle' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/devis/' ) ); ?>"><?php esc_html_e( 'En parler', 'socle' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"align":"wide","className":"is-style-etiquette","textColor":"muted"} -->
<p class="alignwide is-style-etiquette has-muted-color has-text-color"><?php esc_html_e( 'Tarifs fictifs – démonstration. Les travaux d’entretien du jardin peuvent ouvrir droit à un crédit d’impôt de 50 % si l’entreprise est déclarée « services à la personne » : à vérifier pour chaque client.', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
