<?php
/**
 * Demandes de devis : réception du formulaire, contrôles, anti-spam,
 * enregistrement dans le site, e-mail, et sortie optionnelle vers un outil externe.
 *
 * Le formulaire lui-même est le bloc « socle/devis » (dossier blocks/devis).
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

/**
 * Type de contenu privé qui garde chaque demande dans le site.
 */
function socle_enregistrer_demandes() {
	register_post_type(
		'socle_demande',
		array(
			'labels'          => array(
				'name'               => __( 'Demandes de devis', 'socle-fonctions' ),
				'singular_name'      => __( 'Demande de devis', 'socle-fonctions' ),
				'menu_name'          => __( 'Demandes', 'socle-fonctions' ),
				'all_items'          => __( 'Toutes les demandes', 'socle-fonctions' ),
				'edit_item'          => __( 'Demande de devis', 'socle-fonctions' ),
				'search_items'       => __( 'Rechercher une demande', 'socle-fonctions' ),
				'not_found'          => __( 'Aucune demande pour le moment.', 'socle-fonctions' ),
				'not_found_in_trash' => __( 'Aucune demande dans la corbeille.', 'socle-fonctions' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 21,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			// Les demandes arrivent par le site : pas de bouton « Ajouter ».
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		)
	);
}
add_action( 'init', 'socle_enregistrer_demandes' );

/**
 * Description des champs du formulaire : clé => libellé.
 *
 * @return array<string, string>
 */
function socle_devis_libelles() {
	return array(
		'type'      => __( 'Type de demande', 'socle-fonctions' ),
		'precision' => __( 'Précision', 'socle-fonctions' ),
		'delai'     => __( 'Délai souhaité', 'socle-fonctions' ),
		'commune'   => __( 'Commune', 'socle-fonctions' ),
		'logement'  => __( 'Type de lieu', 'socle-fonctions' ),
		'message'   => __( 'Description', 'socle-fonctions' ),
		'nom'       => __( 'Nom', 'socle-fonctions' ),
		'telephone' => __( 'Téléphone', 'socle-fonctions' ),
		'email'     => __( 'E-mail', 'socle-fonctions' ),
		'rappel'    => __( 'Moment de rappel préféré', 'socle-fonctions' ),
	);
}

/**
 * Choix fixes proposés par le formulaire.
 *
 * @param string $champ delai, logement ou rappel.
 * @return string[]
 */
function socle_devis_choix( $champ ) {
	$choix = array(
		'delai'    => array(
			__( 'Urgent (sous 48 h)', 'socle-fonctions' ),
			__( 'Dans le mois', 'socle-fonctions' ),
			__( 'Pas pressé, projet à planifier', 'socle-fonctions' ),
		),
		'logement' => array(
			__( 'Maison', 'socle-fonctions' ),
			__( 'Appartement', 'socle-fonctions' ),
			__( 'Local professionnel', 'socle-fonctions' ),
		),
		'rappel'   => array(
			__( 'Peu importe', 'socle-fonctions' ),
			__( 'Le matin', 'socle-fonctions' ),
			__( 'Entre midi et deux', 'socle-fonctions' ),
			__( 'En fin de journée', 'socle-fonctions' ),
		),
	);
	return apply_filters( 'socle_devis_choix', $choix[ $champ ] ?? array(), $champ );
}

/**
 * Lit la liste des types de demande saisie dans le bloc.
 * Une ligne par type ; des précisions facultatives après « : », séparées par des virgules.
 * Exemple : « Installation ou remplacement : Chaudière gaz, Pompe à chaleur, Chauffe-eau ».
 *
 * @param string $texte Texte de l'attribut « types » du bloc.
 * @return array<int, array{nom: string, precisions: string[]}>
 */
function socle_devis_lire_types( $texte ) {
	$types = array();
	foreach ( preg_split( '/\R/', (string) $texte ) as $ligne ) {
		$parties = array_map( 'trim', explode( ':', $ligne, 2 ) );
		if ( '' === $parties[0] ) {
			continue;
		}
		$precisions = array();
		if ( isset( $parties[1] ) && '' !== $parties[1] ) {
			$precisions = array_values( array_filter( array_map( 'trim', explode( ',', $parties[1] ) ) ) );
		}
		$types[] = array(
			'nom'        => $parties[0],
			'precisions' => $precisions,
		);
	}
	return $types;
}

/**
 * Jeton d'horodatage signé : permet de refuser les envois trop rapides (robots)
 * sans cookie et sans service tiers, même si la page est mise en cache.
 *
 * @return string
 */
function socle_devis_jeton() {
	$heure = (string) time();
	return $heure . '.' . substr( wp_hash( 'socle_devis|' . $heure, 'nonce' ), 0, 20 );
}

/**
 * Âge en secondes d'un jeton valide, ou -1 s'il est faux.
 *
 * @param string $jeton Jeton reçu.
 * @return int
 */
function socle_devis_age_jeton( $jeton ) {
	$parties = explode( '.', (string) $jeton );
	if ( 2 !== count( $parties ) || ! ctype_digit( $parties[0] ) ) {
		return -1;
	}
	$attendu = substr( wp_hash( 'socle_devis|' . $parties[0], 'nonce' ), 0, 20 );
	if ( ! hash_equals( $attendu, $parties[1] ) ) {
		return -1;
	}
	return time() - (int) $parties[0];
}

/**
 * État du formulaire pour la page en cours : erreurs et valeurs déjà saisies.
 *
 * @param array|null $nouvel_etat Nouvel état à mémoriser (usage interne).
 * @return array{erreurs: array<string, string>, valeurs: array<string, string>}
 */
function socle_devis_etat( $nouvel_etat = null ) {
	static $etat = array(
		'erreurs' => array(),
		'valeurs' => array(),
	);
	if ( null !== $nouvel_etat ) {
		$etat = $nouvel_etat;
	}
	return $etat;
}

/**
 * Normalise un numéro de téléphone français ; chaîne vide s'il est invalide.
 *
 * @param string $brut Saisie.
 * @return string
 */
function socle_devis_telephone_valide( $brut ) {
	$chiffres = preg_replace( '/[^0-9+]/', '', $brut );
	if ( preg_match( '/^(?:\+33|0033)([1-9]\d{8})$/', $chiffres, $m ) ) {
		$chiffres = '0' . $m[1];
	}
	if ( preg_match( '/^0[1-9]\d{8}$/', $chiffres ) ) {
		return trim( chunk_split( $chiffres, 2, ' ' ) );
	}
	// Numéro étranger : on accepte 8 à 15 chiffres précédés de « + ».
	if ( preg_match( '/^\+\d{8,15}$/', $chiffres ) ) {
		return $chiffres;
	}
	return '';
}

/**
 * Traite un envoi du formulaire, avant l'affichage de la page.
 */
function socle_devis_traiter() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- formulaire public : protégé par jeton signé, piège et limite d'envois.
	if ( 'POST' !== sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) || empty( $_POST['socle_devis'] ) ) {
		return;
	}

	$brut = wp_unslash( $_POST );
	// phpcs:enable WordPress.Security.NonceVerification.Missing
	$v = array();
	foreach ( array( 'type', 'precision', 'delai', 'commune', 'logement', 'nom', 'telephone', 'email', 'rappel' ) as $cle ) {
		$v[ $cle ] = sanitize_text_field( (string) ( $brut[ $cle ] ?? '' ) );
	}
	$v['message'] = sanitize_textarea_field( (string) ( $brut['message'] ?? '' ) );
	$v['email']   = trim( $v['email'] );

	$erreurs = array();
	$page_id = get_queried_object_id();

	// 1. Anti-spam : champ piège rempli, envoi trop rapide ou jeton falsifié.
	$age = socle_devis_age_jeton( (string) ( $brut['socle_jeton'] ?? '' ) );
	if ( '' !== (string) ( $brut['site_web'] ?? '' ) || $age < 0 || $age < (int) apply_filters( 'socle_devis_delai_minimal', 3 ) ) {
		$erreurs['envoi'] = __( 'L’envoi n’a pas pu être vérifié. Patientez quelques secondes puis renvoyez le formulaire, ou appelez-nous.', 'socle-fonctions' );
	}

	// 2. Limite : 5 demandes par heure depuis une même connexion (sauf depuis l'ordinateur lui-même, pour les tests).
	$ip         = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$cle_limite = 'socle_devis_' . substr( wp_hash( $ip ), 0, 16 );
	$compte     = (int) get_transient( $cle_limite );
	if ( ! in_array( $ip, array( '127.0.0.1', '::1' ), true ) && $compte >= (int) apply_filters( 'socle_devis_limite_par_heure', 5 ) ) {
		$erreurs['envoi'] = __( 'Trop de demandes envoyées depuis cette connexion. Réessayez dans une heure ou appelez-nous.', 'socle-fonctions' );
	}

	// 3. Champs.
	$types    = array();
	$services = false;
	foreach ( parse_blocks( (string) get_post_field( 'post_content', $page_id ) ) as $bloc ) {
		$types    = array_merge( $types, socle_devis_types_de_bloc( $bloc ) );
		$services = $services || socle_devis_mode_services( $bloc );
	}
	$noms_types = wp_list_pluck( $types, 'nom' );
	if ( '' === $v['type'] ) {
		$erreurs['type'] = __( 'Choisissez le type de demande.', 'socle-fonctions' );
	} elseif ( $noms_types && ! in_array( $v['type'], $noms_types, true ) ) {
		$erreurs['type'] = __( 'Ce type de demande n’existe pas. Choisissez dans la liste.', 'socle-fonctions' );
	}
	// La précision n'a de sens que pour le type choisi : on ignore les autres.
	$v['precision'] = sanitize_text_field( (string) ( $brut[ 'precision_' . md5( $v['type'] ) ] ?? '' ) );
	foreach ( $types as $type ) {
		if ( $type['nom'] === $v['type'] && '' !== $v['precision'] && ! in_array( $v['precision'], $type['precisions'], true ) ) {
			$v['precision'] = '';
		}
	}
	foreach ( array( 'delai', 'logement', 'rappel' ) as $cle ) {
		if ( '' !== $v[ $cle ] && ! in_array( $v[ $cle ], socle_devis_choix( $cle ), true ) ) {
			$v[ $cle ] = '';
		}
	}
	if ( mb_strlen( $v['commune'] ) < 2 ) {
		$erreurs['commune'] = __( 'Indiquez votre commune.', 'socle-fonctions' );
	}
	if ( mb_strlen( $v['message'] ) < 10 ) {
		$erreurs['message'] = __( 'Décrivez votre besoin en quelques mots (10 caractères au moins).', 'socle-fonctions' );
	} elseif ( mb_strlen( $v['message'] ) > 3000 ) {
		$erreurs['message'] = __( 'Votre description est trop longue (3 000 caractères au plus).', 'socle-fonctions' );
	}
	if ( mb_strlen( $v['nom'] ) < 2 ) {
		$erreurs['nom'] = __( 'Indiquez votre nom.', 'socle-fonctions' );
	}
	if ( $services ) {
		// Prestataire de services : réponse par e-mail, donc e-mail obligatoire et téléphone facultatif.
		$v['rappel'] = '';
		if ( '' === $v['telephone'] ) {
			$telephone = '';
		} else {
			$telephone = socle_devis_telephone_valide( $v['telephone'] );
			if ( '' === $telephone ) {
				$erreurs['telephone'] = __( 'Ce numéro de téléphone n’est pas valide. Vérifiez-le ou laissez le champ vide.', 'socle-fonctions' );
			}
		}
		if ( ! is_email( $v['email'] ) ) {
			$erreurs['email'] = __( 'Indiquez une adresse e-mail valide, par exemple nom@exemple.fr : la réponse vous sera envoyée par e-mail.', 'socle-fonctions' );
		}
	} else {
		$telephone = socle_devis_telephone_valide( $v['telephone'] );
		if ( '' === $telephone ) {
			$erreurs['telephone'] = __( 'Indiquez un numéro de téléphone valide, par exemple 06 12 34 56 78.', 'socle-fonctions' );
		}
		if ( '' !== $v['email'] && ! is_email( $v['email'] ) ) {
			$erreurs['email'] = __( 'Cette adresse e-mail n’est pas valide. Vérifiez-la ou laissez le champ vide.', 'socle-fonctions' );
		}
	}
	if ( '' !== $telephone ) {
		$v['telephone'] = $telephone;
	}
	if ( empty( $brut['consentement'] ) ) {
		$erreurs['consentement'] = __( 'Cochez la case pour accepter que nous utilisions ces informations pour vous répondre.', 'socle-fonctions' );
	}

	if ( $erreurs ) {
		socle_devis_etat(
			array(
				'erreurs' => $erreurs,
				'valeurs' => $v,
			)
		);
		return;
	}

	set_transient( $cle_limite, $compte + 1, HOUR_IN_SECONDS );
	$id = socle_devis_enregistrer( $v, $page_id );

	if ( is_wp_error( $id ) ) {
		socle_devis_etat(
			array(
				'erreurs' => array( 'envoi' => __( 'Votre demande n’a pas pu être enregistrée. Appelez-nous, nous vous répondrons tout de suite.', 'socle-fonctions' ) ),
				'valeurs' => $v,
			)
		);
		return;
	}

	// Redirection après envoi : un rechargement de page ne renvoie pas la demande.
	wp_safe_redirect( add_query_arg( 'devis', 'merci', get_permalink( $page_id ) ) . '#socle-devis', 303 );
	exit;
}
add_action( 'template_redirect', 'socle_devis_traiter', 1 );

/**
 * Types déclarés par les blocs « socle/devis » d'un bloc (et de ses blocs internes).
 *
 * @param array $bloc Bloc analysé par parse_blocks().
 * @return array
 */
function socle_devis_types_de_bloc( $bloc ) {
	$types = array();
	if ( 'socle/devis' === ( $bloc['blockName'] ?? '' ) ) {
		$types = socle_devis_lire_types( $bloc['attrs']['types'] ?? socle_devis_types_par_defaut() );
	}
	foreach ( $bloc['innerBlocks'] ?? array() as $interne ) {
		$types = array_merge( $types, socle_devis_types_de_bloc( $interne ) );
	}
	return $types;
}

/**
 * Le bloc (ou l'un de ses blocs internes) est-il un formulaire en mode « Prestataire de services » ?
 *
 * @param array $bloc Bloc analysé par parse_blocks().
 * @return bool
 */
function socle_devis_mode_services( $bloc ) {
	if ( 'socle/devis' === ( $bloc['blockName'] ?? '' ) && ! empty( $bloc['attrs']['services'] ) ) {
		return true;
	}
	foreach ( $bloc['innerBlocks'] ?? array() as $interne ) {
		if ( socle_devis_mode_services( $interne ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Types proposés quand le bloc n'en précise pas.
 *
 * @return string
 */
function socle_devis_types_par_defaut() {
	return __( "Dépannage\nInstallation ou remplacement\nEntretien\nAutre demande", 'socle-fonctions' );
}

/**
 * Enregistre la demande, prévient l'entreprise par e-mail et la transmet
 * à l'outil externe s'il est configuré.
 *
 * @param array<string, string> $v       Valeurs contrôlées.
 * @param int                   $page_id Page d'où vient la demande.
 * @return int|WP_Error
 */
function socle_devis_enregistrer( $v, $page_id ) {
	$titre = implode( ' – ', array_filter( array( $v['type'], $v['commune'], $v['nom'] ) ) );
	$id    = wp_insert_post(
		array(
			'post_type'    => 'socle_demande',
			'post_status'  => 'publish',
			'post_title'   => $titre,
			'post_content' => '',
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	foreach ( array_keys( socle_devis_libelles() ) as $cle ) {
		update_post_meta( $id, '_socle_' . $cle, $v[ $cle ] ?? '' );
	}
	update_post_meta( $id, '_socle_page', (int) $page_id );

	// E-mail à l'entreprise.
	$destinataire = sanitize_email( socle_info( 'email' ) );
	$destinataire = $destinataire ? $destinataire : get_option( 'admin_email' );
	$lignes       = array();
	foreach ( socle_devis_libelles() as $cle => $libelle ) {
		if ( '' !== ( $v[ $cle ] ?? '' ) ) {
			$lignes[] = $libelle . ' : ' . $v[ $cle ];
		}
	}
	$lignes[] = '';
	$lignes[] = __( 'Demande enregistrée dans le site :', 'socle-fonctions' ) . ' ' . admin_url( 'post.php?post=' . $id . '&action=edit' );
	$entetes  = array();
	if ( '' !== $v['email'] ) {
		$entetes[] = 'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $v['nom'] ) . ' <' . $v['email'] . '>';
	}
	$envoye = wp_mail(
		$destinataire,
		/* translators: 1: type de demande, 2: commune. */
		sprintf( __( 'Nouvelle demande de devis : %1$s – %2$s', 'socle-fonctions' ), $v['type'], $v['commune'] ),
		implode( "\n", $lignes ),
		$entetes
	);
	update_post_meta( $id, '_socle_mail_envoye', $envoye ? 1 : 0 );

	// Sortie vers un outil externe : prévue, désactivée tant que l'option est vide.
	$webhook = esc_url_raw( (string) get_option( 'socle_devis_webhook', '' ) );
	if ( $webhook && wp_http_validate_url( $webhook ) ) {
		wp_remote_post(
			$webhook,
			array(
				'timeout'  => 3,
				'blocking' => false,
				'headers'  => array( 'Content-Type' => 'application/json' ),
				'body'     => wp_json_encode( array_merge( array( 'id' => $id ), $v ) ),
			)
		);
	}

	/**
	 * Une demande vient d'être enregistrée.
	 *
	 * @param int   $id Identifiant de la demande.
	 * @param array $v  Valeurs du formulaire.
	 */
	do_action( 'socle_demande_enregistree', $id, $v );

	return $id;
}

/*
 * Administration : colonnes, détail, suivi « traitée », compteur dans le menu.
 */

add_filter(
	'manage_socle_demande_posts_columns',
	static function () {
		return array(
			'cb'        => '<input type="checkbox">',
			'title'     => __( 'Demande', 'socle-fonctions' ),
			'telephone' => __( 'Téléphone', 'socle-fonctions' ),
			'delai'     => __( 'Délai', 'socle-fonctions' ),
			'statut'    => __( 'Suivi', 'socle-fonctions' ),
			'date'      => __( 'Reçue le', 'socle-fonctions' ),
		);
	}
);

add_action(
	'manage_socle_demande_posts_custom_column',
	static function ( $colonne, $id ) {
		switch ( $colonne ) {
			case 'telephone':
				$tel = (string) get_post_meta( $id, '_socle_telephone', true );
				printf( '<a href="tel:%s">%s</a>', esc_attr( preg_replace( '/[^0-9+]/', '', $tel ) ), esc_html( $tel ) );
				break;
			case 'delai':
				echo esc_html( (string) get_post_meta( $id, '_socle_delai', true ) );
				break;
			case 'statut':
				echo get_post_meta( $id, '_socle_traitee', true )
					? esc_html__( 'Traitée', 'socle-fonctions' )
					: '<strong>' . esc_html__( 'À traiter', 'socle-fonctions' ) . '</strong>';
				break;
		}
	},
	10,
	2
);

add_action(
	'add_meta_boxes_socle_demande',
	static function () {
		add_meta_box( 'socle-demande-detail', __( 'Détail de la demande', 'socle-fonctions' ), 'socle_devis_boite_detail', 'socle_demande', 'normal', 'high' );
		add_meta_box( 'socle-demande-suivi', __( 'Suivi', 'socle-fonctions' ), 'socle_devis_boite_suivi', 'socle_demande', 'side', 'high' );
	}
);

/**
 * Affiche le détail d'une demande (lecture seule).
 *
 * @param WP_Post $demande Demande.
 */
function socle_devis_boite_detail( $demande ) {
	echo '<table class="widefat striped"><tbody>';
	foreach ( socle_devis_libelles() as $cle => $libelle ) {
		$valeur = (string) get_post_meta( $demande->ID, '_socle_' . $cle, true );
		if ( '' === $valeur ) {
			continue;
		}
		if ( 'telephone' === $cle ) {
			$valeur_html = sprintf( '<a href="tel:%s">%s</a>', esc_attr( preg_replace( '/[^0-9+]/', '', $valeur ) ), esc_html( $valeur ) );
		} elseif ( 'email' === $cle ) {
			$valeur_html = sprintf( '<a href="mailto:%1$s">%1$s</a>', esc_html( $valeur ) );
		} else {
			$valeur_html = nl2br( esc_html( $valeur ) );
		}
		printf( '<tr><th scope="row" style="width:12rem">%s</th><td>%s</td></tr>', esc_html( $libelle ), $valeur_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé ci-dessus.
	}
	echo '</tbody></table>';
	if ( ! get_post_meta( $demande->ID, '_socle_mail_envoye', true ) ) {
		echo '<p><strong>' . esc_html__( 'L’e-mail de notification n’a pas pu partir : vérifiez l’envoi des e-mails du site.', 'socle-fonctions' ) . '</strong></p>';
	}
}

/**
 * Case « demande traitée ».
 *
 * @param WP_Post $demande Demande.
 */
function socle_devis_boite_suivi( $demande ) {
	wp_nonce_field( 'socle_suivi', 'socle_suivi_nonce' );
	printf(
		'<label><input type="checkbox" name="socle_traitee" value="1" %s> %s</label>',
		checked( (bool) get_post_meta( $demande->ID, '_socle_traitee', true ), true, false ),
		esc_html__( 'Demande traitée (client rappelé, devis envoyé…)', 'socle-fonctions' )
	);
}

add_action(
	'save_post_socle_demande',
	static function ( $id ) {
		if ( ! isset( $_POST['socle_suivi_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['socle_suivi_nonce'] ), 'socle_suivi' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		update_post_meta( $id, '_socle_traitee', empty( $_POST['socle_traitee'] ) ? 0 : 1 );
	}
);

// Nombre de demandes à traiter, affiché dans le menu d'administration.
add_action(
	'admin_menu',
	static function () {
		global $menu;
		$a_traiter = get_posts(
			array(
				'post_type'      => 'socle_demande',
				'post_status'    => 'publish',
				'fields'         => 'ids',
				'posts_per_page' => 99,
				'no_found_rows'  => true,
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- quelques dizaines de demandes au plus.
				'meta_query'     => array(
					'relation' => 'OR',
					array(
						'key'     => '_socle_traitee',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'   => '_socle_traitee',
						'value' => '0',
					),
				),
			)
		);
		if ( ! $a_traiter ) {
			return;
		}
		foreach ( $menu as $i => $entree ) {
			if ( 'edit.php?post_type=socle_demande' === ( $entree[2] ?? '' ) ) {
				// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- ajout du compteur, usage standard.
				$menu[ $i ][0] .= ' <span class="awaiting-mod">' . count( $a_traiter ) . '</span>';
			}
		}
	},
	99
);

/*
 * Conservation limitée (RGPD) : les demandes de plus de 3 ans sont supprimées chaque jour.
 */

add_action(
	'init',
	static function () {
		if ( ! wp_next_scheduled( 'socle_purger_demandes' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'socle_purger_demandes' );
		}
	}
);

add_action(
	'socle_purger_demandes',
	static function () {
		$mois    = (int) apply_filters( 'socle_devis_duree_conservation', 36 );
		$anciens = get_posts(
			array(
				'post_type'      => 'socle_demande',
				'post_status'    => 'any',
				'fields'         => 'ids',
				'posts_per_page' => 100,
				'date_query'     => array( array( 'before' => "-$mois months" ) ),
			)
		);
		foreach ( $anciens as $id ) {
			wp_delete_post( $id, true );
		}
	}
);
