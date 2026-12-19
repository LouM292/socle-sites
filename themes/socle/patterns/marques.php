<?php
/**
 * Title: Marques posées (texte, sans logo)
 * Slug: socle/marques
 * Categories: socle-sections
 * Description: Les marques d’équipements que vous installez, en texte. Pas de logo sans l’accord écrit de la marque, et le mot « partenaire » seulement s’il existe un vrai contrat.
 * Keywords: marques, fabricants, équipements, partenaires
 * Viewport Width: 1280
 *
 * @package Socle
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-claire socle-marques","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-claire socle-marques" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center","className":"is-style-filet"} -->
<h2 class="wp-block-heading has-text-align-center is-style-filet"><?php esc_html_e( 'Les marques que nous installons', 'socle' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'Nous posons et entretenons les équipements des grandes marques du marché, choisis avec vous selon votre logement et votre budget.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">
<?php
echo wp_kses(
	__( '<strong>Chauffage et eau chaude :</strong> marques à compléter.<br><strong>Salle de bains :</strong> marques à compléter.', 'socle' ),
	array(
		'strong' => array(),
		'br'     => array(),
	)
);
?>
</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"align":"center","className":"socle-marques__note"} -->
<p class="has-text-align-center socle-marques__note"><?php esc_html_e( 'Les marques citées appartiennent à leurs propriétaires. Leur mention n’indique aucun partenariat.', 'socle' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
