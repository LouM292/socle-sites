<?php
/**
 * Title: Composeur de salle de bains
 * Slug: socle/composeur-salle-de-bains
 * Categories: socle-sections
 * Description: Le visiteur choisit carrelage, robinetterie et meuble : l’image change et son choix part avec la demande de devis. Images de synthèse dans assets/composeur.
 * Keywords: salle de bains, choix, couleurs, matières, devis
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"socle-ab-pale socle-ab-ciel","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull socle-ab-pale socle-ab-ciel">
<!-- wp:group {"align":"wide","className":"socle-ab-ouverture","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide socle-ab-ouverture">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Composez votre salle de bains', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"socle-chapeau"} -->
<p class="socle-chapeau"><?php esc_html_e( 'Choisissez le carrelage de la douche, la robinetterie et le meuble. Envoyez-nous le résultat, on le chiffre.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"socle-composeur","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide socle-composeur">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"socle-composeur__vue"} -->
<figure class="wp-block-image size-large socle-composeur__vue"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/composeur/bleu-cuivre-chene.webp" alt="<?php esc_attr_e( 'Image de synthèse : salle de bains, carrelage bleu nuit, robinetterie cuivre, meuble chêne', 'socle' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"socle-composeur__choix","layout":{"type":"default"}} -->
<div class="wp-block-group socle-composeur__choix">
<!-- wp:group {"className":"socle-composeur__groupe","layout":{"type":"default"}} -->
<div class="wp-block-group socle-composeur__groupe">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Carrelage de la douche', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item {"className":"socle-teinte-bleu"} -->
<li class="socle-teinte-bleu"><?php esc_html_e( 'Bleu nuit', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"className":"socle-teinte-blanc"} -->
<li class="socle-teinte-blanc"><?php esc_html_e( 'Blanc', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"className":"socle-teinte-vert"} -->
<li class="socle-teinte-vert"><?php esc_html_e( 'Vert sauge', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"className":"socle-teinte-anthracite"} -->
<li class="socle-teinte-anthracite"><?php esc_html_e( 'Anthracite', 'socle' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"socle-composeur__groupe","layout":{"type":"default"}} -->
<div class="wp-block-group socle-composeur__groupe">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Robinetterie', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item {"className":"socle-teinte-cuivre"} -->
<li class="socle-teinte-cuivre"><?php esc_html_e( 'Cuivre', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"className":"socle-teinte-chrome"} -->
<li class="socle-teinte-chrome"><?php esc_html_e( 'Chrome', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"className":"socle-teinte-noir"} -->
<li class="socle-teinte-noir"><?php esc_html_e( 'Noir mat', 'socle' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"socle-composeur__groupe","layout":{"type":"default"}} -->
<div class="wp-block-group socle-composeur__groupe">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Meuble', 'socle' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item {"className":"socle-teinte-chene"} -->
<li class="socle-teinte-chene"><?php esc_html_e( 'Chêne', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"className":"socle-teinte-noyer"} -->
<li class="socle-teinte-noyer"><?php esc_html_e( 'Noyer', 'socle' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"className":"socle-teinte-anthracite"} -->
<li class="socle-teinte-anthracite"><?php esc_html_e( 'Anthracite', 'socle' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/devis/' ) ); ?>"><?php esc_html_e( 'Faire chiffrer ce projet', 'socle' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"socle-mention"} -->
<p class="socle-mention"><?php esc_html_e( 'Images de synthèse, couleurs indicatives.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
