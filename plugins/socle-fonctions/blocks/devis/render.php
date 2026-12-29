<?php
/**
 * Rendu du formulaire de devis (côté serveur, fonctionne sans JavaScript).
 *
 * @package Socle
 *
 * @var array    $attributes Attributs du bloc.
 * @var WP_Block $block      Bloc.
 */

defined( 'ABSPATH' ) || exit;

$socle_types    = socle_devis_lire_types( '' !== $attributes['types'] ? $attributes['types'] : socle_devis_types_par_defaut() );
$socle_communes = array_filter( array_map( 'trim', explode( ',', (string) $attributes['communes'] ) ) );
$socle_delai    = '' !== $attributes['delaiReponse'] ? $attributes['delaiReponse'] : __( 'Réponse sous 48 h ouvrées.', 'socle-fonctions' );
$socle_merci    = '' !== $attributes['messageMerci'] ? $attributes['messageMerci'] : __( 'Nous avons bien reçu votre demande et nous vous recontactons rapidement. Pour une urgence, appelez-nous directement.', 'socle-fonctions' );
$socle_services = ! empty( $attributes['services'] ); // Prestataire de services (pas de chantier ni de lieu à visiter).
$socle_etat     = socle_devis_etat();
$socle_erreurs  = $socle_etat['erreurs'];
$socle_valeurs  = $socle_etat['valeurs'];
$socle_page     = get_permalink();
$socle_confid   = get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/confidentialite/' );
$socle_envoye   = isset( $_GET['devis'] ) && 'merci' === $_GET['devis']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple affichage.

// Demande préparée par un lien du site (?type=…&projet=…), par exemple depuis le composeur de salle de bains.
// phpcs:disable WordPress.Security.NonceVerification.Recommended -- simple préremplissage, rien n'est enregistré.
if ( ! $socle_valeurs && isset( $_GET['projet'] ) && is_string( $_GET['projet'] ) ) {
	$socle_type_voulu         = isset( $_GET['type'] ) && is_string( $_GET['type'] ) ? sanitize_text_field( wp_unslash( $_GET['type'] ) ) : '';
	$socle_valeurs['message'] = mb_substr( sanitize_text_field( wp_unslash( $_GET['projet'] ) ), 0, 300 );
	$socle_valeurs['type']    = in_array( $socle_type_voulu, wp_list_pluck( $socle_types, 'nom' ), true ) ? $socle_type_voulu : '';
}
// phpcs:enable WordPress.Security.NonceVerification.Recommended

/**
 * Valeur déjà saisie (après une erreur).
 *
 * @param string $cle Champ.
 * @return string
 */
$socle_val = static function ( $cle ) use ( $socle_valeurs ) {
	return (string) ( $socle_valeurs[ $cle ] ?? '' );
};

/**
 * Attributs d'accessibilité d'un champ selon qu'il est en erreur ou non.
 *
 * @param string $cle  Champ.
 * @param string $aide Identifiant du texte d'aide, s'il y en a un.
 * @return string
 */
$socle_aria = static function ( $cle, $aide = '' ) use ( $socle_erreurs ) {
	$decrit = array_filter( array( $aide, isset( $socle_erreurs[ $cle ] ) ? "socle-erreur-$cle" : '' ) );
	$html   = isset( $socle_erreurs[ $cle ] ) ? ' aria-invalid="true"' : '';
	return $decrit ? $html . ' aria-describedby="' . esc_attr( implode( ' ', $decrit ) ) . '"' : $html;
};

/**
 * Message d'erreur sous un champ.
 *
 * @param string $cle Champ.
 */
$socle_erreur = static function ( $cle ) use ( $socle_erreurs ) {
	if ( isset( $socle_erreurs[ $cle ] ) ) {
		printf( '<p class="socle-devis__erreur" id="socle-erreur-%s">%s</p>', esc_attr( $cle ), esc_html( $socle_erreurs[ $cle ] ) );
	}
};

// Premier champ de chaque erreur, pour les liens du résumé.
$socle_ancres = array(
	'type'         => 'socle-type-0',
	'commune'      => 'socle-commune',
	'message'      => 'socle-message',
	'nom'          => 'socle-nom',
	'telephone'    => 'socle-telephone',
	'email'        => 'socle-email',
	'consentement' => 'socle-consentement',
	'envoi'        => 'socle-envoyer',
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'socle-devis' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fourni échappé par WordPress. ?> id="socle-devis">
<?php if ( $socle_envoye ) : ?>
	<div class="socle-devis__merci" role="status" tabindex="-1">
		<h2><?php esc_html_e( 'Merci, votre demande est bien envoyée', 'socle-fonctions' ); ?></h2>
		<p><?php echo esc_html( $socle_merci ); ?></p>
		<p><a href="<?php echo esc_url( $socle_page . '#socle-devis' ); ?>"><?php esc_html_e( 'Envoyer une autre demande', 'socle-fonctions' ); ?></a></p>
	</div>
<?php else : ?>
	<form method="post" action="<?php echo esc_url( $socle_page . '#socle-devis' ); ?>">
		<?php if ( $socle_erreurs ) : ?>
			<div class="socle-devis__resume" role="alert" tabindex="-1">
				<h2><?php esc_html_e( 'Votre demande n’est pas encore partie', 'socle-fonctions' ); ?></h2>
				<ul>
					<?php foreach ( $socle_erreurs as $socle_cle => $socle_message ) : ?>
						<li><a href="#<?php echo esc_attr( $socle_ancres[ $socle_cle ] ?? 'socle-devis' ); ?>"><?php echo esc_html( $socle_message ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<p class="socle-devis__note"><?php esc_html_e( 'Les champs marqués d’un astérisque (*) sont obligatoires.', 'socle-fonctions' ); ?> <?php echo esc_html( $socle_delai ); ?></p>

		<fieldset<?php echo $socle_aria( 'type' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction. ?>>
			<legend><?php esc_html_e( 'Votre demande concerne *', 'socle-fonctions' ); ?></legend>
			<?php $socle_erreur( 'type' ); ?>
			<div class="socle-devis__options">
				<?php foreach ( $socle_types as $socle_i => $socle_type ) : ?>
					<div class="socle-devis__option">
						<input type="radio" name="type" id="socle-type-<?php echo (int) $socle_i; ?>" value="<?php echo esc_attr( $socle_type['nom'] ); ?>" required <?php checked( $socle_val( 'type' ), $socle_type['nom'] ); ?>>
						<label for="socle-type-<?php echo (int) $socle_i; ?>"><?php echo esc_html( $socle_type['nom'] ); ?></label>
						<?php if ( $socle_type['precisions'] ) : ?>
							<fieldset class="socle-devis__precision">
								<legend><?php esc_html_e( 'Précisez (facultatif)', 'socle-fonctions' ); ?></legend>
								<div class="socle-devis__options">
									<?php foreach ( $socle_type['precisions'] as $socle_j => $socle_precision ) : ?>
										<div class="socle-devis__case">
											<input type="radio" name="precision_<?php echo esc_attr( md5( $socle_type['nom'] ) ); ?>" id="socle-precision-<?php echo (int) $socle_i . '-' . (int) $socle_j; ?>" value="<?php echo esc_attr( $socle_precision ); ?>" <?php checked( $socle_val( 'type' ) === $socle_type['nom'] && $socle_val( 'precision' ) === $socle_precision ); ?>>
											<label for="socle-precision-<?php echo (int) $socle_i . '-' . (int) $socle_j; ?>"><?php echo esc_html( $socle_precision ); ?></label>
										</div>
									<?php endforeach; ?>
								</div>
							</fieldset>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<fieldset>
			<legend><?php esc_html_e( 'Délai souhaité', 'socle-fonctions' ); ?></legend>
			<div class="socle-devis__options">
				<?php foreach ( socle_devis_choix( 'delai' ) as $socle_i => $socle_choix ) : ?>
					<div class="socle-devis__case">
						<input type="radio" name="delai" id="socle-delai-<?php echo (int) $socle_i; ?>" value="<?php echo esc_attr( $socle_choix ); ?>" <?php checked( $socle_val( 'delai' ), $socle_choix ); ?>>
						<label for="socle-delai-<?php echo (int) $socle_i; ?>"><?php echo esc_html( $socle_choix ); ?></label>
					</div>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<div class="socle-devis__grille">
			<div class="socle-devis__champ">
				<label for="socle-commune"><?php echo esc_html( $socle_services ? __( 'Votre commune *', 'socle-fonctions' ) : __( 'Commune du chantier *', 'socle-fonctions' ) ); ?></label>
				<?php $socle_erreur( 'commune' ); ?>
				<input type="text" id="socle-commune" name="commune" required autocomplete="address-level2" value="<?php echo esc_attr( $socle_val( 'commune' ) ); ?>"<?php echo $socle_communes ? ' list="socle-communes"' : ''; ?><?php echo $socle_aria( 'commune' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction. ?>>
				<?php if ( $socle_communes ) : ?>
					<datalist id="socle-communes">
						<?php foreach ( $socle_communes as $socle_commune ) : ?>
							<option value="<?php echo esc_attr( $socle_commune ); ?>"></option>
						<?php endforeach; ?>
					</datalist>
				<?php endif; ?>
			</div>
			<?php if ( ! $socle_services ) : ?>
			<div class="socle-devis__champ">
				<label for="socle-logement"><?php esc_html_e( 'Type de lieu', 'socle-fonctions' ); ?></label>
				<select id="socle-logement" name="logement">
					<option value=""><?php esc_html_e( 'Choisir (facultatif)', 'socle-fonctions' ); ?></option>
					<?php foreach ( socle_devis_choix( 'logement' ) as $socle_choix ) : ?>
						<option value="<?php echo esc_attr( $socle_choix ); ?>" <?php selected( $socle_val( 'logement' ), $socle_choix ); ?>><?php echo esc_html( $socle_choix ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php endif; ?>
		</div>

		<div class="socle-devis__champ">
			<label for="socle-message"><?php esc_html_e( 'Décrivez votre besoin *', 'socle-fonctions' ); ?>
				<span class="socle-devis__aide" id="socle-aide-message"><?php echo esc_html( '' !== $attributes['aide'] ? $attributes['aide'] : ( $socle_services ? __( 'Votre activité, ce que vous attendez, votre site actuel s’il existe.', 'socle-fonctions' ) : __( 'Ce qui se passe, depuis quand, l’équipement concerné (marque, âge) si vous le connaissez.', 'socle-fonctions' ) ) ); ?></span>
			</label>
			<?php $socle_erreur( 'message' ); ?>
			<textarea id="socle-message" name="message" required minlength="10" maxlength="3000" rows="5"<?php echo $socle_aria( 'message', 'socle-aide-message' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction. ?>><?php echo esc_textarea( $socle_val( 'message' ) ); ?></textarea>
		</div>

		<div class="socle-devis__grille">
			<div class="socle-devis__champ">
				<label for="socle-nom"><?php esc_html_e( 'Nom *', 'socle-fonctions' ); ?></label>
				<?php $socle_erreur( 'nom' ); ?>
				<input type="text" id="socle-nom" name="nom" required autocomplete="name" value="<?php echo esc_attr( $socle_val( 'nom' ) ); ?>"<?php echo $socle_aria( 'nom' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction. ?>>
			</div>
			<?php if ( $socle_services ) : // Réponse par e-mail : e-mail obligatoire, téléphone facultatif, pas de rappel. ?>
			<div class="socle-devis__champ">
				<label for="socle-email"><?php esc_html_e( 'E-mail *', 'socle-fonctions' ); ?></label>
				<?php $socle_erreur( 'email' ); ?>
				<input type="email" id="socle-email" name="email" required autocomplete="email" value="<?php echo esc_attr( $socle_val( 'email' ) ); ?>"<?php echo $socle_aria( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction. ?>>
			</div>
			<div class="socle-devis__champ">
				<label for="socle-telephone"><?php esc_html_e( 'Téléphone (facultatif)', 'socle-fonctions' ); ?></label>
				<?php $socle_erreur( 'telephone' ); ?>
				<input type="tel" id="socle-telephone" name="telephone" autocomplete="tel" value="<?php echo esc_attr( $socle_val( 'telephone' ) ); ?>"<?php echo $socle_aria( 'telephone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction. ?>>
			</div>
			<?php else : ?>
			<div class="socle-devis__champ">
				<label for="socle-telephone"><?php esc_html_e( 'Téléphone *', 'socle-fonctions' ); ?></label>
				<?php $socle_erreur( 'telephone' ); ?>
				<input type="tel" id="socle-telephone" name="telephone" required autocomplete="tel" value="<?php echo esc_attr( $socle_val( 'telephone' ) ); ?>"<?php echo $socle_aria( 'telephone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction. ?>>
			</div>
			<div class="socle-devis__champ">
				<label for="socle-email"><?php esc_html_e( 'E-mail (facultatif)', 'socle-fonctions' ); ?></label>
				<?php $socle_erreur( 'email' ); ?>
				<input type="email" id="socle-email" name="email" autocomplete="email" value="<?php echo esc_attr( $socle_val( 'email' ) ); ?>"<?php echo $socle_aria( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction. ?>>
			</div>
			<div class="socle-devis__champ">
				<label for="socle-rappel"><?php esc_html_e( 'Quand vous rappeler ?', 'socle-fonctions' ); ?></label>
				<select id="socle-rappel" name="rappel">
					<?php foreach ( socle_devis_choix( 'rappel' ) as $socle_choix ) : ?>
						<option value="<?php echo esc_attr( $socle_choix ); ?>" <?php selected( $socle_val( 'rappel' ), $socle_choix ); ?>><?php echo esc_html( $socle_choix ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php endif; ?>
		</div>

		<div class="socle-devis__piege" aria-hidden="true">
			<label for="socle-site-web"><?php esc_html_e( 'Ne pas remplir ce champ', 'socle-fonctions' ); ?></label>
			<input type="text" id="socle-site-web" name="site_web" tabindex="-1" autocomplete="off" value="">
		</div>
		<input type="hidden" name="socle_devis" value="1">
		<input type="hidden" name="socle_jeton" value="<?php echo esc_attr( socle_devis_jeton() ); ?>">

		<div>
			<?php $socle_erreur( 'consentement' ); ?>
			<div class="socle-devis__case">
				<input type="checkbox" id="socle-consentement" name="consentement" value="1" required<?php echo $socle_aria( 'consentement' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé dans la fonction. ?>>
				<label for="socle-consentement">
					<?php
					printf(
						/* translators: %s: lien vers la politique de confidentialité. */
						esc_html__( 'J’accepte que ces informations servent uniquement à répondre à ma demande. Elles sont conservées 3 ans au plus. %s *', 'socle-fonctions' ),
						'<a href="' . esc_url( $socle_confid ) . '">' . esc_html__( 'En savoir plus', 'socle-fonctions' ) . '</a>'
					);
					?>
				</label>
			</div>
		</div>

		<?php $socle_erreur( 'envoi' ); ?>
		<button type="submit" id="socle-envoyer" class="wp-element-button"><?php esc_html_e( 'Envoyer ma demande', 'socle-fonctions' ); ?></button>
	</form>
<?php endif; ?>
<?php if ( $socle_envoye || $socle_erreurs ) : ?>
	<script>window.addEventListener( 'load', function () { var e = document.querySelector( '.socle-devis__merci, .socle-devis__resume' ); if ( e ) { e.focus(); } } );</script>
<?php endif; ?>
</div>
