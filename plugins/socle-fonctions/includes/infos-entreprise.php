<?php
/**
 * Fiche « Infos entreprise » : une seule saisie, affichée partout
 * grâce aux liaisons de blocs (Block Bindings).
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

/**
 * Liste des champs de la fiche : clé => libellé.
 *
 * @return array<string, string>
 */
function socle_champs_infos() {
	return array(
		'nom'                => __( 'Nom de l’entreprise', 'socle-fonctions' ),
		'activite'           => __( 'Activité (ex. Plombier-chauffagiste)', 'socle-fonctions' ),
		'telephone'          => __( 'Téléphone', 'socle-fonctions' ),
		'email'              => __( 'E-mail de contact', 'socle-fonctions' ),
		'adresse'            => __( 'Adresse', 'socle-fonctions' ),
		'code_postal'        => __( 'Code postal', 'socle-fonctions' ),
		'ville'              => __( 'Ville', 'socle-fonctions' ),
		'horaires'           => __( 'Horaires', 'socle-fonctions' ),
		'zone'               => __( 'Zone d’intervention', 'socle-fonctions' ),
		'siret'              => __( 'SIRET', 'socle-fonctions' ),
		'exploitant'         => __( 'Nom et prénom de l’exploitant, suivis de « EI » (entreprise individuelle : affichés seulement dans les mentions légales)', 'socle-fonctions' ),
		'mentions_adresse'   => __( 'Adresse de l’entreprise pour les mentions légales (affichée seulement sur cette page)', 'socle-fonctions' ),
		'mentions_telephone' => __( 'Téléphone pour les mentions légales (affiché seulement sur cette page)', 'socle-fonctions' ),
	);
}

/**
 * Valeur d'un champ de la fiche, ou d'une valeur calculée.
 *
 * Valeurs calculées : telephone_lien (tel:+33…), email_lien (mailto:…),
 * adresse_complete, annee (année en cours, pour le pied de page),
 * description_realisations (introduction de la page des réalisations),
 * promesse_devis (titre du bandeau d'appel au devis, selon le délai que l'entreprise peut tenir).
 *
 * @param string $cle Clé du champ.
 * @return string
 */
function socle_info( $cle ) {
	$infos = get_option( 'socle_infos', array() );
	$infos = is_array( $infos ) ? $infos : array();

	switch ( $cle ) {
		case 'telephone_lien':
			$tel = preg_replace( '/[^0-9+]/', '', (string) ( $infos['telephone'] ?? '' ) );
			if ( '' === $tel ) {
				return '';
			}
			if ( str_starts_with( $tel, '0' ) ) {
				$tel = '+33' . substr( $tel, 1 );
			}
			return 'tel:' . $tel;
		case 'email_lien':
			$email = sanitize_email( (string) ( $infos['email'] ?? '' ) );
			return $email ? 'mailto:' . $email : '';
		case 'adresse_complete':
			return trim(
				implode(
					', ',
					array_filter(
						array(
							$infos['adresse'] ?? '',
							trim( ( $infos['code_postal'] ?? '' ) . ' ' . ( $infos['ville'] ?? '' ) ),
						)
					)
				)
			);
		case 'annee':
			return wp_date( 'Y' );
		case 'description_realisations':
			$description = (string) get_option( 'socle_description_realisations', '' );
			return '' !== $description ? $description : __( 'Quelques chantiers récents : la commune, le type de travaux et ce que nous avons fait.', 'socle-fonctions' );
		case 'promesse_devis':
			$promesse = (string) get_option( 'socle_promesse_devis', '' );
			return '' !== $promesse ? $promesse : __( 'Un devis clair, sous 48 h.', 'socle-fonctions' );
	}

	return (string) ( $infos[ $cle ] ?? '' );
}

/**
 * Source de liaison « socle/infos » : un bloc lié affiche la valeur de la fiche.
 * Exemple dans un gabarit :
 * {"metadata":{"bindings":{"content":{"source":"socle/infos","args":{"key":"telephone"}}}}}
 */
add_action(
	'init',
	static function () {
		register_block_bindings_source(
			'socle/infos',
			array(
				'label'              => __( 'Infos entreprise', 'socle-fonctions' ),
				'get_value_callback' => static function ( array $args ) {
					$valeur = socle_info( (string) ( $args['key'] ?? '' ) );
					// Champs obligatoires des mentions légales laissés vides : rappel visible plutôt qu'une ligne blanche.
					if ( '' === $valeur && in_array( $args['key'] ?? '', array( 'exploitant', 'siret', 'mentions_adresse', 'mentions_telephone' ), true ) ) {
						return esc_html__( '[À COMPLÉTER dans Réglages > Infos entreprise]', 'socle-fonctions' );
					}
					// Les horaires sur plusieurs lignes restent lisibles.
					return 'horaires' === ( $args['key'] ?? '' ) ? nl2br( esc_html( $valeur ) ) : esc_html( $valeur );
				},
			)
		);
	}
);

/**
 * Page de réglages : Réglages > Infos entreprise.
 */
add_action(
	'admin_init',
	static function () {
		register_setting(
			'socle_infos',
			'socle_infos',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'socle_nettoyer_infos',
				'default'           => array(),
			)
		);
	}
);

/**
 * Nettoie les valeurs saisies.
 *
 * @param mixed $valeurs Valeurs envoyées par le formulaire.
 * @return array<string, string>
 */
function socle_nettoyer_infos( $valeurs ) {
	$propres = array();
	$valeurs = is_array( $valeurs ) ? $valeurs : array();
	foreach ( array_keys( socle_champs_infos() ) as $cle ) {
		$brut = (string) ( $valeurs[ $cle ] ?? '' );
		if ( 'email' === $cle ) {
			$propres[ $cle ] = sanitize_email( $brut );
		} elseif ( in_array( $cle, array( 'horaires', 'zone' ), true ) ) {
			$propres[ $cle ] = sanitize_textarea_field( $brut );
		} else {
			$propres[ $cle ] = sanitize_text_field( $brut );
		}
	}
	return $propres;
}

add_action(
	'admin_menu',
	static function () {
		add_options_page(
			__( 'Infos entreprise', 'socle-fonctions' ),
			__( 'Infos entreprise', 'socle-fonctions' ),
			'edit_pages',
			'socle-infos',
			'socle_afficher_page_infos'
		);
	}
);

/**
 * Les éditeurs (compte du client au quotidien) peuvent enregistrer la fiche.
 */
add_filter(
	'option_page_capability_socle_infos',
	static function () {
		return 'edit_pages';
	}
);

/**
 * Affiche la page de réglages.
 */
function socle_afficher_page_infos() {
	$infos = get_option( 'socle_infos', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Infos entreprise', 'socle-fonctions' ); ?></h1>
		<p><?php esc_html_e( 'Saisies une seule fois, ces informations s’affichent dans l’en-tête, le pied de page, la page contact et les données lues par Google.', 'socle-fonctions' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'socle_infos' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( socle_champs_infos() as $cle => $libelle ) : ?>
					<tr>
						<th scope="row"><label for="socle-<?php echo esc_attr( $cle ); ?>"><?php echo esc_html( $libelle ); ?></label></th>
						<td>
							<?php if ( in_array( $cle, array( 'horaires', 'zone' ), true ) ) : ?>
								<textarea id="socle-<?php echo esc_attr( $cle ); ?>" name="socle_infos[<?php echo esc_attr( $cle ); ?>]" rows="4" class="large-text"><?php echo esc_textarea( $infos[ $cle ] ?? '' ); ?></textarea>
							<?php else : ?>
								<input type="<?php echo 'email' === $cle ? 'email' : 'text'; ?>" id="socle-<?php echo esc_attr( $cle ); ?>" name="socle_infos[<?php echo esc_attr( $cle ); ?>]" value="<?php echo esc_attr( $infos[ $cle ] ?? '' ); ?>" class="regular-text">
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Fiche sans téléphone (activité joignable par e-mail et formulaire seulement) :
 * les boutons « Appeler » disparaissent, celui de l'en-tête devient « Demander un devis ».
 * Un bouton porte la classe socle-appel ; socle-appel--sinon-devis le transforme au lieu de l'effacer.
 */
add_filter(
	'render_block_core/button',
	static function ( $html, $block ) {
		$classes = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';
		if ( ! str_contains( $classes, ' socle-appel ' ) || '' !== socle_info( 'telephone' ) ) {
			return $html;
		}
		if ( ! str_contains( $classes, ' socle-appel--sinon-devis ' ) ) {
			return '';
		}
		$devis = get_page_by_path( 'devis' );
		return sprintf(
			'<div class="wp-block-button socle-bouton-devis"><a class="wp-block-button__link wp-element-button" href="%s">%s</a></div>',
			esc_url( $devis ? get_permalink( $devis ) : home_url( '/devis/' ) ),
			esc_html__( 'Demander un devis', 'socle-fonctions' )
		);
	},
	10,
	2
);
