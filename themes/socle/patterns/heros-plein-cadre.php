<?php
/**
 * Title: Accroche plein cadre
 * Slug: socle/heros-plein-cadre
 * Categories: socle-sections
 * Description: Grande photo plein écran, chapeau, coordonnées en étiquette et titre géant en bas. Pour le haut de l’accueil.
 * Keywords: accueil, hero, photo, titre géant
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/photo-a-remplacer.svg' ) ); ?>","dimRatio":50,"overlayColor":"base","isUserOverlayColor":true,"minHeight":92,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full","className":"socle-heros","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left socle-heros" style="min-height:92vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/photo-a-remplacer.svg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-base-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","className":"socle-heros__haut"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom socle-heros__haut"><!-- wp:column {"verticalAlignment":"bottom","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:45%"><!-- wp:paragraph {"className":"socle-chapeau"} -->
<p class="socle-chapeau"><?php esc_html_e( 'Paysagiste au pays de Brest. Pierre, bois, eau et végétal, pour des jardins qui tiennent face au vent d’ouest.', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:55%"><!-- wp:paragraph {"className":"is-style-etiquette socle-heros__coord"} -->
<p class="is-style-etiquette socle-heros__coord"><?php esc_html_e( '48°23′ N · 4°29′ O', 'socle' ); ?><br><?php esc_html_e( 'Brest · Guipavas · Landerneau', 'socle' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading {"level":1,"align":"wide","className":"socle-titre-geant"} -->
<h1 class="wp-block-heading alignwide socle-titre-geant"><?php esc_html_e( 'Paysages', 'socle' ); ?><br><mark><?php esc_html_e( 'construits.', 'socle' ); ?></mark></h1>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->
