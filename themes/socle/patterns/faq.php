<?php
/**
 * Title: Questions fréquentes
 * Slug: socle/faq
 * Categories: socle-sections
 * Description: Questions dépliables.
 * Keywords: faq, questions
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Questions fréquentes', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"socle-faq","layout":{"type":"constrained"}} -->
<div class="wp-block-group socle-faq">
<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Quels sont vos délais ?', 'socle' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Indiquez vos délais habituels pour une urgence et pour un chantier planifié.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Le devis est-il gratuit ?', 'socle' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Précisez si le devis est gratuit, et dans quels cas un déplacement est facturé.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Quelles garanties proposez-vous ?', 'socle' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Citez votre assurance, vos garanties et vos qualifications.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Comment se passe le paiement ?', 'socle' ); ?></summary>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Acompte, solde, moyens de paiement acceptés.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
