<?php
/**
 * Title: Histoire avec photo à badges
 * Slug: socle/photo-badges
 * Categories: socle-sections
 * Description: Texte de présentation à gauche, photo à droite avec trois badges posés dessus (ancienneté, équipe, garantie). Sur mobile, les badges passent sous la photo.
 * Keywords: histoire, entreprise, équipe, photo, badges
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:heading {"className":"is-style-filet"} -->
<h2 class="wp-block-heading is-style-filet"><?php esc_html_e( 'Notre histoire, en quelques lignes', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo wp_kses( __( 'Racontez <strong>la création de l’entreprise</strong>, ce qui a changé depuis et ce qui n’a pas bougé : votre façon de travailler.', 'socle' ), array( 'strong' => array() ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Deux ou trois paragraphes suffisent. Mettez en gras les mots qui comptent pour vos clients.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
<!-- wp:group {"className":"socle-photo-badges","layout":{"type":"default"}} -->
<div class="wp-block-group socle-photo-badges">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/schema-chauffage.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Illustration : remplacez-la par une photo de votre équipe ou de vos locaux', 'socle' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"socle-badge-flottant socle-icone-maison"} -->
<p class="socle-badge-flottant socle-icone-maison"><strong><?php esc_html_e( 'Depuis 2010', 'socle' ); ?></strong><?php esc_html_e( 'Créée dans la commune', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"socle-badge-flottant socle-icone-equipe"} -->
<p class="socle-badge-flottant socle-icone-equipe"><strong><?php esc_html_e( '3 personnes', 'socle' ); ?></strong><?php esc_html_e( 'Une équipe qui se connaît', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"socle-badge-flottant socle-icone-garantie"} -->
<p class="socle-badge-flottant socle-icone-garantie"><strong><?php esc_html_e( 'Garantie décennale', 'socle' ); ?></strong><?php esc_html_e( 'Attestation sur demande', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
