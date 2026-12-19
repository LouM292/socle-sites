<?php
/**
 * Title: En-tête de page géant
 * Slug: socle/en-tete-geant
 * Categories: socle-sections
 * Description: Fil d’Ariane, titre géant en capitales, chapeau et photo verticale.
 * Keywords: en-tête, titre, page intérieure
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"socle-entete-geant","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull socle-entete-geant" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:58%"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><a href="#"><?php esc_html_e( 'Accueil', 'socle' ); ?></a> <?php esc_html_e( '/ Créer un jardin', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"socle-titre-page"} -->
<h1 class="wp-block-heading socle-titre-page"><?php esc_html_e( 'Créer', 'socle' ); ?><br><?php esc_html_e( 'un jardin', 'socle' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"socle-chapeau"} -->
<p class="socle-chapeau"><?php esc_html_e( 'Nous dessinons et construisons des jardins entiers, ou une seule pièce : une terrasse, une allée, un mur qui tient la pente.', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"socle-photo-haute"} -->
<figure class="wp-block-image size-large socle-photo-haute"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/photo-a-remplacer.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Photo à remplacer', 'socle' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
