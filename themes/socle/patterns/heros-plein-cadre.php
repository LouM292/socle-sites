<?php
/**
 * Title: Accroche photo et carte
 * Slug: socle/heros-plein-cadre
 * Categories: socle-sections
 * Description: Grande photo à coins arrondis, avec titre, chapeau, boutons et atouts regroupés dans une carte unie. Pour le haut de l’accueil.
 * Keywords: accueil, hero, photo, titre géant
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--30)"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/photo-a-remplacer.svg' ) ); ?>","dimRatio":0,"overlayColor":"base","isUserOverlayColor":true,"minHeight":84,"minHeightUnit":"vh","contentPosition":"bottom left","align":"wide","className":"socle-heros","layout":{"type":"default"}} -->
<div class="wp-block-cover alignwide has-custom-content-position is-position-bottom-left socle-heros" style="min-height:84vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/photo-a-remplacer.svg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-base-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"socle-heros__carte","layout":{"type":"default"}} -->
<div class="wp-block-group socle-heros__carte"><!-- wp:paragraph {"className":"is-style-etiquette"} -->
<p class="is-style-etiquette"><?php esc_html_e( 'Paysagiste · Brest et 25 km autour', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"socle-titre-geant"} -->
<h1 class="wp-block-heading socle-titre-geant"><?php esc_html_e( 'Des jardins', 'socle' ); ?> <mark><?php esc_html_e( 'construits', 'socle' ); ?></mark> <?php esc_html_e( 'pour durer.', 'socle' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"socle-chapeau"} -->
<p class="socle-chapeau"><?php esc_html_e( 'Pierre, bois, eau et végétal : nous dessinons, construisons puis entretenons des jardins qui tiennent face au vent d’ouest.', 'socle' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/devis/' ) ); ?>"><?php esc_html_e( 'Décrire mon projet', 'socle' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/realisations/' ) ); ?>"><?php esc_html_e( 'Voir les réalisations', 'socle' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:list {"className":"socle-atouts"} -->
<ul class="wp-block-list socle-atouts"><!-- wp:list-item -->
<li><?php esc_html_e( 'Visite et esquisse offertes', 'socle' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Prix ferme avant travaux', 'socle' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Entretien à l’année', 'socle' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->
