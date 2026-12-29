<?php
/**
 * Page Outils > Remplir le site : le même remplissage que « wp socle remplir-demo »,
 * en un clic, pour un site en ligne où WP-CLI n'est pas disponible (mise en ligne chez l'hébergeur).
 *
 * La page n'apparaît que sur un site encore vide (fiche sans nom) ou déjà rempli par l'atelier
 * (option socle_demo_nom) : jamais sur le site d'un client qui a saisi sa fiche lui-même.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

/**
 * La page « Remplir le site » est-elle proposée sur ce site ?
 *
 * @return bool
 */
function socle_remplir_disponible() {
	return get_option( 'socle_demo_nom' ) || '' === (string) socle_info( 'nom' );
}

add_action(
	'admin_menu',
	static function () {
		if ( ! socle_remplir_disponible() ) {
			return;
		}
		add_management_page(
			__( 'Remplir le site', 'socle-fonctions' ),
			__( 'Remplir le site', 'socle-fonctions' ),
			'manage_options',
			'socle-remplir',
			'socle_afficher_page_remplir'
		);
	}
);

/**
 * Lance le remplissage demandé par le formulaire, puis revient sur la page avec le résultat.
 */
function socle_traiter_remplir() {
	if ( ! current_user_can( 'manage_options' ) || ! socle_remplir_disponible() ) {
		wp_die( esc_html__( 'Action non autorisée.', 'socle-fonctions' ) );
	}
	check_admin_referer( 'socle_remplir' );

	$demo    = sanitize_key( wp_unslash( $_POST['socle_demo'] ?? '' ) );
	$ecraser = ! empty( $_POST['socle_ecraser'] );

	// Les images et vidéos de la démo prennent un peu de temps à importer.
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged -- import ponctuel des images.
	}
	$resultat = socle_remplir_demo( $demo, $ecraser );
	flush_rewrite_rules();

	set_transient(
		'socle_remplir_resultat_' . get_current_user_id(),
		array(
			'erreur'         => is_wp_error( $resultat ),
			'message'        => is_wp_error( $resultat ) ? $resultat->get_error_message() : $resultat,
			'avertissements' => socle_demo_avertir(),
		),
		10 * MINUTE_IN_SECONDS
	);
	wp_safe_redirect( admin_url( 'tools.php?page=socle-remplir' ) );
	exit;
}
add_action( 'admin_post_socle_remplir', 'socle_traiter_remplir' );

/**
 * Affiche la page Outils > Remplir le site.
 */
function socle_afficher_page_remplir() {
	$cle      = 'socle_remplir_resultat_' . get_current_user_id();
	$resultat = get_transient( $cle );
	delete_transient( $cle );
	$actuelle = get_option( 'socle_demo_nom', '' );
	$noms     = array(
		'atenumis'   => __( 'ATENUMIS (site de l’atelier, vraie entreprise)', 'socle-fonctions' ),
		'cuivrance'  => __( 'Cuivrance (démo plombier, entreprise fictive)', 'socle-fonctions' ),
		'feuillance' => __( 'Feuillance (démo paysagiste, entreprise fictive)', 'socle-fonctions' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Remplir le site', 'socle-fonctions' ); ?></h1>

		<?php if ( $resultat ) : ?>
			<div class="notice <?php echo $resultat['erreur'] ? 'notice-error' : 'notice-success'; ?>">
				<p><?php echo esc_html( $resultat['message'] ); ?></p>
				<?php foreach ( $resultat['avertissements'] as $avertissement ) : ?>
					<p><?php echo esc_html( $avertissement ); ?></p>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<p><?php esc_html_e( 'Installe les pages, les images, le menu et l’apparence du site choisi. Les pages que vous avez modifiées ici sont gardées, sauf si vous cochez la case.', 'socle-fonctions' ); ?></p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="socle_remplir">
			<?php wp_nonce_field( 'socle_remplir' ); ?>
			<fieldset>
				<legend class="screen-reader-text"><?php esc_html_e( 'Site à installer', 'socle-fonctions' ); ?></legend>
				<?php foreach ( socle_demos() as $demo ) : ?>
					<p>
						<label>
							<input type="radio" name="socle_demo" value="<?php echo esc_attr( $demo ); ?>" <?php checked( $actuelle ? $actuelle : 'atenumis', $demo ); ?> required>
							<?php echo esc_html( $noms[ $demo ] ?? $demo ); ?>
						</label>
					</p>
				<?php endforeach; ?>
			</fieldset>
			<p>
				<label>
					<input type="checkbox" name="socle_ecraser" value="1">
					<?php esc_html_e( 'Remplacer aussi les pages que j’ai modifiées (mes modifications seront perdues)', 'socle-fonctions' ); ?>
				</label>
			</p>
			<?php submit_button( __( 'Remplir le site', 'socle-fonctions' ) ); ?>
			<p class="description"><?php esc_html_e( 'Comptez jusqu’à une minute : ne fermez pas la page avant le message de réussite.', 'socle-fonctions' ); ?></p>
		</form>
	</div>
	<?php
}
