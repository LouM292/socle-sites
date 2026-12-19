<?php
/**
 * Title: Trois photos en mosaïque
 * Slug: socle/mosaique-photos
 * Categories: socle-sections
 * Description: Trois photos verticales côte à côte, avec légende.
 * Keywords: photos, galerie, mosaïque
 * Viewport Width: 1440
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","className":"socle-mosaique"} -->
<div class="wp-block-columns alignwide socle-mosaique"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/photo-a-remplacer.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Photo à remplacer', 'socle' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/photo-a-remplacer.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Photo à remplacer', 'socle' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/illustrations/photo-a-remplacer.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Photo à remplacer', 'socle' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
