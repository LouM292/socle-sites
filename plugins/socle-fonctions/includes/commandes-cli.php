<?php
/**
 * Commandes WP-CLI de l'atelier (non utilisées chez le client).
 * Dans Studio : studio wp socle remplir-demo
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

/**
 * Styles du site (Apparence > Éditeur > Styles) rattachés au thème actif.
 *
 * @return WP_Post|null
 */
function socle_demo_styles_site() {
	$existants = get_posts(
		array(
			'post_type'      => 'wp_global_styles',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- commande d'atelier, une seule requête.
			'tax_query'      => array(
				array(
					'taxonomy' => 'wp_theme',
					'field'    => 'name',
					'terms'    => get_stylesheet(),
				),
			),
		)
	);
	return $existants ? $existants[0] : null;
}

/**
 * Applique une identité du thème (fichier styles/<identite>.json) comme styles du site.
 * Équivaut à choisir l'identité dans Apparence > Éditeur > Styles.
 *
 * @param string $identite Nom du fichier d'identité, sans .json.
 * @return true|WP_Error
 */
function socle_appliquer_identite( $identite ) {
	$identite = sanitize_file_name( $identite );
	$fichier  = '';
	foreach ( array( get_stylesheet_directory(), get_template_directory() ) as $dossier ) {
		if ( is_readable( "$dossier/styles/$identite.json" ) ) {
			$fichier = "$dossier/styles/$identite.json";
			break;
		}
	}
	if ( ! $fichier ) {
		return new WP_Error( 'socle_identite', "Identité introuvable : $identite" );
	}

	$variation = wp_json_file_decode( $fichier, array( 'associative' => true ) );
	if ( ! is_array( $variation ) ) {
		return new WP_Error( 'socle_identite', "Fichier illisible : $fichier" );
	}

	$styles_site = array(
		'version'                     => WP_Theme_JSON::LATEST_SCHEMA,
		'isGlobalStylesUserThemeJSON' => true,
		'title'                       => $variation['title'] ?? $identite,
		'settings'                    => $variation['settings'] ?? array(),
		'styles'                      => $variation['styles'] ?? array(),
	);

	// La commande tourne sans utilisateur connecté : WordPress ne rattacherait pas les styles
	// au thème et filtrerait le CSS de l'identité. On fait donc ce rattachement nous-mêmes.
	kses_remove_filters();
	$contenu   = wp_slash( wp_json_encode( $styles_site ) );
	$existant  = socle_demo_styles_site();
	$existants = $existant ? array( $existant->ID ) : array();

	if ( $existants ) {
		$id = wp_update_post(
			array(
				'ID'           => $existants[0],
				'post_content' => $contenu,
			),
			true
		);
	} else {
		$id = wp_insert_post(
			array(
				'post_type'    => 'wp_global_styles',
				'post_status'  => 'publish',
				'post_title'   => 'Custom Styles',
				'post_name'    => 'wp-global-styles-' . rawurlencode( get_stylesheet() ),
				'post_content' => $contenu,
			),
			true
		);
		if ( ! is_wp_error( $id ) ) {
			wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );
		}
	}
	WP_Theme_JSON_Resolver::clean_cached_data();
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	socle_demo_retenir( $id );
	update_option( 'socle_demo_identite', $identite );
	return true;
}

/**
 * Empreinte d'un contenu de démo, retenue à chaque remplissage ou export.
 * Si le contenu actuel ne correspond plus, c'est qu'il a été modifié dans WordPress.
 *
 * @param int $id Identifiant du contenu.
 * @return void
 */
function socle_demo_retenir( $id ) {
	$post = get_post( $id );
	if ( $post ) {
		update_post_meta( $post->ID, '_socle_demo_contenu', md5( $post->post_content ) );
	}
}

/**
 * Le contenu a-t-il été modifié dans WordPress depuis le dernier remplissage ou export ?
 * Sans empreinte (site rempli avant cette version), on le considère comme intact.
 *
 * @param WP_Post|null $post Contenu.
 * @return bool
 */
function socle_demo_modifie( $post ) {
	if ( ! $post ) {
		return false;
	}
	$empreinte = get_post_meta( $post->ID, '_socle_demo_contenu', true );
	return $empreinte && md5( $post->post_content ) !== $empreinte;
}

/**
 * Faut-il garder un contenu modifié au lieu de le réécrire ? Prévient dans le terminal.
 *
 * @param WP_Post|null $post    Contenu existant.
 * @param bool         $ecraser Option --ecraser.
 * @param string       $conseil Ce qu'il faut faire.
 * @return bool
 */
function socle_demo_garder( $post, $ecraser, $conseil = 'lancez d’abord « wp socle exporter-demo »' ) {
	if ( $ecraser || ! socle_demo_modifie( $post ) ) {
		return false;
	}
	WP_CLI::warning( sprintf( '« %s » a été modifié dans WordPress : gardé tel quel (%s, ou --ecraser pour le remplacer).', $post->post_title, $conseil ) );
	return true;
}

/**
 * Importe une image de démonstration (dossier demo/images) une seule fois.
 *
 * @param string $nom     Nom du fichier sans extension.
 * @param string $alt     Texte alternatif.
 * @param string $legende Légende (crédit de la photo).
 * @return int Identifiant du fichier dans la médiathèque, 0 en cas d'échec.
 */
function socle_demo_image( $nom, $alt, $legende = '' ) {
	$existant  = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key, WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- commande d'atelier.
			'meta_key'       => '_socle_demo_image',
			'meta_value'     => $nom, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	$source    = SOCLE_FONCTIONS_DIR . "/demo/images/$nom.webp";
	$empreinte = is_readable( $source ) ? md5_file( $source ) : '';
	if ( $existant ) {
		// Même fichier qu'à l'import précédent : on garde l'image, on met à jour ses textes.
		if ( get_post_meta( $existant[0], '_socle_demo_empreinte', true ) === $empreinte ) {
			update_post_meta( $existant[0], '_wp_attachment_image_alt', $alt );
			wp_update_post(
				array(
					'ID'           => $existant[0],
					'post_excerpt' => $legende,
				)
			);
			return (int) $existant[0];
		}
		// La photo a changé : on remplace l'ancienne.
		wp_delete_attachment( $existant[0], true );
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$tmp = wp_tempnam( "$nom.webp" );
	if ( ! is_readable( $source ) || ! copy( $source, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => "cuivrance-$nom.webp",
			'tmp_name' => $tmp,
		),
		0,
		$alt
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "Image $nom : " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_socle_demo_image', $nom );
	update_post_meta( $id, '_socle_demo_empreinte', $empreinte );
	wp_update_post(
		array(
			'ID'           => $id,
			'post_excerpt' => $legende,
		)
	);
	return (int) $id;
}

/**
 * Crédits des photos de démonstration (demo/images/credits.json).
 *
 * @return array<string, array> Par nom de fichier : description, auteur, lien_auteur, lien_photo, source.
 */
function socle_demo_credits() {
	$json = file_get_contents( SOCLE_FONCTIONS_DIR . '/demo/images/credits.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local.
	$data = json_decode( (string) $json, true );
	return is_array( $data ) ? $data : array();
}

/**
 * Légende courte d'une photo : mention d'illustration et crédit de l'auteur.
 *
 * @param array $credit Crédit de la photo.
 * @return string HTML.
 */
function socle_demo_legende( $credit ) {
	return sprintf(
		/* translators: 1: nom de l'auteur, 2: nom de la banque d'images. */
		esc_html__( 'Photo d’illustration : %1$s / %2$s', 'socle-fonctions' ),
		'<a href="' . esc_url( $credit['lien_photo'] ?? '' ) . '">' . esc_html( $credit['auteur'] ?? '' ) . '</a>',
		esc_html( $credit['source'] ?? 'Pexels' )
	);
}

/**
 * Liste des crédits photo, pour les mentions légales.
 *
 * @param array $credits Crédits des photos.
 * @return string Bloc liste.
 */
function socle_demo_liste_credits( $credits ) {
	$items = '';
	foreach ( $credits as $credit ) {
		$items .= '<!-- wp:list-item -->' . "\n" . '<li>' . esc_html( ucfirst( $credit['description'] ) ) . ' : <a href="' . esc_url( $credit['lien_photo'] ) . '">' . esc_html( $credit['auteur'] ) . '</a> sur ' . esc_html( $credit['source'] ?? 'Pexels' ) . '</li>' . "\n" . '<!-- /wp:list-item -->' . "\n";
	}
	return '<!-- wp:list -->' . "\n" . '<ul class="wp-block-list">' . "\n" . $items . '</ul>' . "\n" . '<!-- /wp:list -->';
}

/**
 * Bloc avant / après de la démo, avec la mention obligatoire : deux photos d'illustration, pas un vrai chantier.
 *
 * @param int   $avant        Photo avant (0 : bloc vide, rien ne s'affiche).
 * @param int   $apres        Photo après.
 * @param array $credit_avant Crédit de la photo avant.
 * @param array $credit_apres Crédit de la photo après.
 * @return string Bloc sérialisé.
 */
function socle_demo_bloc_avant_apres( $avant, $apres, $credit_avant = array(), $credit_apres = array() ) {
	if ( ! $avant || ! $apres ) {
		return '<!-- wp:socle/avant-apres /-->';
	}
	$legende = sprintf(
		'Montage d’illustration : deux salles de bains différentes, pas un chantier réel. Photos : <a href="%1$s">%2$s</a> et <a href="%3$s">%4$s</a> / Pexels.',
		esc_url( $credit_avant['lien_photo'] ?? '' ),
		esc_html( $credit_avant['auteur'] ?? '' ),
		esc_url( $credit_apres['lien_photo'] ?? '' ),
		esc_html( $credit_apres['auteur'] ?? '' )
	);
	return '<!-- wp:socle/avant-apres ' . wp_json_encode(
		array(
			'avantId' => (int) $avant,
			'apresId' => (int) $apres,
			'legende' => $legende,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
	) . ' /-->';
}

/**
 * Crée ou met à jour une page de la démo, repérée par son adresse.
 *
 * @param array $page    Titre, adresse, page parente, gabarit, extrait, contenu.
 * @param bool  $ecraser Réécrire même une page modifiée dans WordPress.
 * @return int
 */
function socle_demo_page( $page, $ecraser = false ) {
	$parent  = $page['parent'] ?? 0;
	$chemin  = $parent ? get_page_uri( $parent ) . '/' . $page['slug'] : $page['slug'];
	$trouvee = get_page_by_path( $chemin );
	$donnees = array(
		'post_type'     => 'page',
		'post_status'   => 'publish',
		'post_title'    => $page['titre'],
		'post_name'     => $page['slug'],
		'post_parent'   => $parent,
		'post_excerpt'  => $page['extrait'] ?? '',
		'post_content'  => $page['contenu'],
		'menu_order'    => $page['ordre'] ?? 0,
		'page_template' => $page['gabarit'] ?? '',
	);
	if ( $trouvee && socle_demo_garder( $trouvee, $ecraser ) ) {
		return (int) $trouvee->ID;
	}
	if ( $trouvee ) {
		$donnees['ID'] = $trouvee->ID;
	}
	$id = (int) ( $trouvee ? wp_update_post( wp_slash( $donnees ) ) : wp_insert_post( wp_slash( $donnees ) ) );
	socle_demo_retenir( $id );
	return $id;
}

/**
 * Copie les fonds de carte de démonstration (demo/cartes) dans le dossier des fonds du site.
 *
 * @return void
 */
function socle_demo_installer_cartes() {
	$dossier = socle_zone_dossier_fonds();
	wp_mkdir_p( $dossier );
	foreach ( (array) glob( SOCLE_FONCTIONS_DIR . '/demo/cartes/*.svg' ) as $fichier ) {
		copy( $fichier, $dossier . '/' . basename( $fichier ) );
	}
}

/**
 * Pages, réalisations, images et menu de la démo Cuivrance.
 * Les contenus modifiés dans WordPress depuis le dernier remplissage ou export sont gardés.
 *
 * @param bool $ecraser Réécrire aussi les contenus modifiés.
 * @return int Nombre de pages.
 */
function socle_demo_contenus( $ecraser = false ) {
	kses_remove_filters();

	$credits = socle_demo_credits();
	$images  = array();
	$ids     = array();
	foreach ( $credits as $nom => $credit ) {
		$images[ $nom ] = 'Photo d’illustration : ' . $credit['description'];
		$ids[ $nom ]    = socle_demo_image( $nom, $images[ $nom ], socle_demo_legende( $credit ) );
	}

	$remplacer = static function ( $html ) use ( $ids, $images, $credits ) {
		$html = str_replace( '{{theme}}', get_template_directory_uri(), $html );
		$html = str_replace( '{{credits}}', socle_demo_liste_credits( $credits ), $html );
		$html = preg_replace_callback(
			'/\{\{avant-apres:([a-z-]+):([a-z-]+)\}\}/',
			static function ( $m ) use ( $ids, $credits ) {
				return socle_demo_bloc_avant_apres( $ids[ $m[1] ] ?? 0, $ids[ $m[2] ] ?? 0, $credits[ $m[1] ] ?? array(), $credits[ $m[2] ] ?? array() );
			},
			$html
		);
		return preg_replace_callback(
			'/\{\{(image|id|alt|legende):([a-z-]+)\}\}/',
			static function ( $m ) use ( $ids, $images, $credits ) {
				$id = $ids[ $m[2] ] ?? 0;
				switch ( $m[1] ) {
					case 'id':
						return (string) $id;
					case 'alt':
						return esc_attr( $images[ $m[2] ] ?? '' );
					case 'legende':
						return isset( $credits[ $m[2] ] ) ? socle_demo_legende( $credits[ $m[2] ] ) : '';
				}
				return (string) wp_get_attachment_image_url( $id, 'large' );
			},
			$html
		);
	};
	$lire      = static function ( $nom ) use ( $remplacer ) {
		return $remplacer( (string) file_get_contents( SOCLE_FONCTIONS_DIR . "/demo/pages/$nom.html" ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local.
	};

	$p = array();
	foreach (
		array(
			array( 'accueil', 'Accueil', 'page-sans-titre', 'Cuivrance, plombier-chauffagiste fictif autour de Brest : dépannage sous 24 h, pompes à chaleur, salles de bains. Site de démonstration.' ),
			array( 'prestations', 'Prestations', 'page-sans-titre', 'Dépannage et fuites, chauffage et pompes à chaleur, salles de bains : les prestations de Cuivrance (entreprise fictive) autour de Brest.' ),
			array( 'l-entreprise', 'L’entreprise', 'page-sans-titre', 'Cuivrance, artisan plombier-chauffagiste du pays de Brest (entreprise fictive) : histoire, équipe, engagements.' ),
			array( 'zone-d-intervention', 'Zone d’intervention', 'page-sans-titre', 'Plombier-chauffagiste à Brest et dans un rayon de 20 km : Guipavas, Gouesnou, Plougastel-Daoulas, Plouzané, Landerneau…' ),
			array( 'devis', 'Devis et contact', 'page-sans-titre', 'Demandez un devis en deux minutes : dépannage, chauffage, pompe à chaleur ou salle de bains, autour de Brest.' ),
			array( 'mentions-legales', 'Mentions légales', '', '' ),
			array( 'confidentialite', 'Politique de confidentialité', '', '' ),
		) as $i => $page
	) {
		$p[ $page[0] ] = socle_demo_page(
			array(
				'slug'    => $page[0],
				'titre'   => $page[1],
				'gabarit' => $page[2],
				'extrait' => $page[3],
				'contenu' => $lire( $page[0] ),
				'ordre'   => $i,
			),
			$ecraser
		);
	}
	$p['pompe-a-chaleur'] = socle_demo_page(
		array(
			'slug'    => 'pompe-a-chaleur',
			'parent'  => $p['prestations'],
			'titre'   => 'Installation de pompe à chaleur',
			'gabarit' => 'page-sans-titre',
			'extrait' => 'Installation de pompe à chaleur air-eau autour de Brest : visite, devis détaillé, pose et mise en service par le même artisan (démonstration).',
			'contenu' => $lire( 'pompe-a-chaleur' ),
		),
		$ecraser
	);

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $p['accueil'] );
	update_option( 'wp_page_for_privacy_policy', $p['confidentialite'] );
	update_option( 'socle_description_realisations', 'Chantiers de plomberie, chauffage et salles de bains autour de Brest (réalisations fictives de démonstration).' );

	// Réalisations fictives, de la plus récente à la plus ancienne.
	$realisations = array(
		array( 'Salle de bains des années 70 rénovée de A à Z', 'Brest · Salle de bains', 'sdb-apres', 'Papier peint d’origine, lavabo sur colonne et carrelage fatigué. Reprise complète des arrivées d’eau et des évacuations, faïence grand format, meuble double vasque et éclairage neuf, en douze jours.', 'sdb-avant' ),
		array( 'Remplacement d’une chaudière fioul par une pompe à chaleur air-eau', 'Guipavas · Pompe à chaleur', 'pac', 'Maison de 110 m² des années 80. Dépose de la chaudière fioul et de la cuve, pose d’une pompe à chaleur air-eau sur les radiateurs existants, en trois jours.' ),
		array( 'Douche à l’italienne dans une maison des années 70', 'Plougastel-Daoulas · Salle de bains', 'douche', 'Remplacement d’une baignoire par une douche de plain-pied de 120 × 120 cm, avec barre d’appui et siège rabattable. Dix jours de chantier.' ),
		array( 'Fuite sous dalle localisée et réparée en une matinée', 'Brest · Dépannage', 'fuite', 'Compteur qui tourne sans consommation : recherche de fuite, ouverture limitée de la dalle et reprise du raccord en cuivre, sans casser toute la pièce.' ),
		array( 'Remplacement d’un chauffe-eau de 200 litres', 'Le Relecq-Kerhuon · Chauffe-eau', 'ballon', 'Chauffe-eau entartré qui fuyait par le groupe de sécurité. Remplacement par un modèle de même capacité, évacuation de l’ancien appareil, intervention le jour même.' ),
		array( 'Rénovation complète d’un circuit de radiateurs', 'Gouesnou · Chauffage', 'chauffage', 'Désembouage du circuit, remplacement de quatre radiateurs et pose de robinets thermostatiques pour mieux régler la température pièce par pièce.' ),
		array( 'Plancher chauffant basse température pour une extension', 'Plouzané · Plancher chauffant', 'plancher', 'Pose d’un plancher chauffant de 32 m² raccordé à la pompe à chaleur existante, avant la chape. Confort homogène et aucun radiateur visible.' ),
	);
	foreach ( $realisations as $i => $r ) {
		list( $titre, $extrait, $image, $texte ) = $r;
		$id_avant                                = isset( $r[4] ) ? ( $ids[ $r[4] ] ?? 0 ) : 0;
		$id_image                                = $ids[ $image ] ?? 0;
		$url                                     = (string) wp_get_attachment_image_url( $id_image, 'large' );
		$alt                                     = esc_attr( $images[ $image ] );
		$contenu                                 = "<!-- wp:paragraph {\"placeholder\":\"Commune, type de travaux, durée du chantier…\"} -->\n<p>" . esc_html( $texte ) . " <em>Réalisation fictive, photo d’illustration non contractuelle.</em></p>\n<!-- /wp:paragraph -->\n\n"
			. socle_demo_bloc_avant_apres( $id_avant, $id_image, $credits[ $r[4] ?? '' ] ?? array(), $credits[ $image ] ?? array() ) . "\n\n"
			. "<!-- wp:gallery {\"linkTo\":\"none\"} -->\n<figure class=\"wp-block-gallery has-nested-images columns-default is-cropped\"><!-- wp:image {\"id\":$id_image,\"sizeSlug\":\"large\",\"linkDestination\":\"none\"} -->\n<figure class=\"wp-block-image size-large\"><img src=\"" . esc_url( $url ) . "\" alt=\"$alt\" class=\"wp-image-$id_image\"/><figcaption class=\"wp-element-caption\">" . socle_demo_legende( $credits[ $image ] ) . "</figcaption></figure>\n<!-- /wp:image --></figure>\n<!-- /wp:gallery -->";
		$existante                               = get_page_by_path( sanitize_title( $titre ), OBJECT, 'realisation' );
		if ( $existante && socle_demo_garder( $existante, $ecraser, 'les réalisations ne s’exportent pas : demandez à Claude de reporter le changement' ) ) {
			continue;
		}
		$donnees = array(
			'post_type'    => 'realisation',
			'post_status'  => 'publish',
			'post_title'   => $titre,
			'post_name'    => sanitize_title( $titre ),
			'post_excerpt' => $extrait,
			'post_content' => $contenu,
			'post_date'    => wp_date( 'Y-m-d H:i:s', time() - ( $i + 1 ) * 9 * DAY_IN_SECONDS ),
		);
		if ( $existante ) {
			$donnees['ID'] = $existante->ID;
		}
		$id = $existante ? wp_update_post( wp_slash( $donnees ) ) : wp_insert_post( wp_slash( $donnees ) );
		if ( $id && $id_image ) {
			set_post_thumbnail( $id, $id_image );
		}
		socle_demo_retenir( $id );
	}

	// Menu principal (le bloc Navigation de l'en-tête prend le dernier menu publié).
	$liens = array(
		array( 'Prestations', $p['prestations'] ),
		array( 'Réalisations', 0, '/realisations/' ),
		array( 'L’entreprise', $p['l-entreprise'] ),
		array( 'Zone d’intervention', $p['zone-d-intervention'] ),
		array( 'Contact', $p['devis'] ),
	);
	$menu  = '';
	foreach ( $liens as $lien ) {
		$attrs = $lien[1]
			? array(
				'label' => $lien[0],
				'type'  => 'page',
				'id'    => $lien[1],
				'url'   => get_permalink( $lien[1] ),
				'kind'  => 'post-type',
			)
			: array(
				'label' => $lien[0],
				'url'   => home_url( $lien[2] ),
				'kind'  => 'custom',
			);
		$menu .= '<!-- wp:navigation-link ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " /-->\n";
	}
	$nav     = get_page_by_path( 'menu-principal', OBJECT, 'wp_navigation' );
	$donnees = array(
		'post_type'    => 'wp_navigation',
		'post_status'  => 'publish',
		'post_title'   => 'Menu principal',
		'post_name'    => 'menu-principal',
		'post_content' => $menu,
	);
	if ( ! $nav || ! socle_demo_garder( $nav, $ecraser, 'le menu ne s’exporte pas : demandez à Claude de reporter le changement' ) ) {
		if ( $nav ) {
			$donnees['ID'] = $nav->ID;
		}
		socle_demo_retenir( $nav ? wp_update_post( wp_slash( $donnees ) ) : wp_insert_post( wp_slash( $donnees ) ) );
	}

	// Contenus d'exemple de WordPress : passés en brouillon pour ne pas apparaître.
	foreach ( array( 'hello-world', 'bonjour-tout-le-monde' ) as $slug ) {
		$article = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $article ) {
			wp_update_post(
				array(
					'ID'          => $article->ID,
					'post_status' => 'draft',
				)
			);
		}
	}
	foreach ( array( 'sample-page', 'page-d-exemple' ) as $slug ) {
		$exemple = get_page_by_path( $slug );
		if ( $exemple ) {
			wp_update_post(
				array(
					'ID'          => $exemple->ID,
					'post_status' => 'draft',
				)
			);
		}
	}

	flush_rewrite_rules();
	return count( $p );
}

/**
 * Simplifie une ligne (algorithme de Douglas-Peucker).
 *
 * @param array $points    Points [x, y].
 * @param float $tolerance Écart toléré en pixels.
 * @return array
 */
function socle_carte_simplifier( $points, $tolerance ) {
	$n = count( $points );
	if ( $n < 3 ) {
		return $points;
	}
	list( $ax, $ay ) = $points[0];
	list( $bx, $by ) = $points[ $n - 1 ];
	$longueur        = hypot( $bx - $ax, $by - $ay );
	$max             = 0;
	$indice          = 0;
	for ( $i = 1; $i < $n - 1; $i++ ) {
		list( $px, $py ) = $points[ $i ];
		$d               = $longueur > 0 ? abs( ( $bx - $ax ) * ( $ay - $py ) - ( $ax - $px ) * ( $by - $ay ) ) / $longueur : hypot( $px - $ax, $py - $ay );
		if ( $d > $max ) {
			$max    = $d;
			$indice = $i;
		}
	}
	if ( $max <= $tolerance ) {
		return array( $points[0], $points[ $n - 1 ] );
	}
	$gauche = socle_carte_simplifier( array_slice( $points, 0, $indice + 1 ), $tolerance );
	$droite = socle_carte_simplifier( array_slice( $points, $indice ), $tolerance );
	return array_merge( array_slice( $gauche, 0, -1 ), $droite );
}

/**
 * Découpe un polygone au rectangle du dessin (algorithme de Sutherland-Hodgman).
 *
 * @param array $points Points [x, y] d'un anneau fermé.
 * @param array $cadre  [xmin, ymin, xmax, ymax].
 * @return array
 */
function socle_carte_decouper( $points, $cadre ) {
	$bords = array(
		static fn( $p ) => $p[0] >= $cadre[0],
		static fn( $p ) => $p[1] >= $cadre[1],
		static fn( $p ) => $p[0] <= $cadre[2],
		static fn( $p ) => $p[1] <= $cadre[3],
	);
	$coupe = array(
		static fn( $a, $b ) => array( $cadre[0], $a[1] + ( $b[1] - $a[1] ) * ( $cadre[0] - $a[0] ) / ( $b[0] - $a[0] ) ),
		static fn( $a, $b ) => array( $a[0] + ( $b[0] - $a[0] ) * ( $cadre[1] - $a[1] ) / ( $b[1] - $a[1] ), $cadre[1] ),
		static fn( $a, $b ) => array( $cadre[2], $a[1] + ( $b[1] - $a[1] ) * ( $cadre[2] - $a[0] ) / ( $b[0] - $a[0] ) ),
		static fn( $a, $b ) => array( $a[0] + ( $b[0] - $a[0] ) * ( $cadre[3] - $a[1] ) / ( $b[1] - $a[1] ), $cadre[3] ),
	);
	foreach ( $bords as $k => $dedans ) {
		$entree = $points;
		$points = array();
		$n      = count( $entree );
		for ( $i = 0; $i < $n; $i++ ) {
			$a = $entree[ ( $i + $n - 1 ) % $n ];
			$b = $entree[ $i ];
			if ( $dedans( $b ) ) {
				if ( ! $dedans( $a ) ) {
					$points[] = $coupe[ $k ]( $a, $b );
				}
				$points[] = $b;
			} elseif ( $dedans( $a ) ) {
				$points[] = $coupe[ $k ]( $a, $b );
			}
		}
		if ( ! $points ) {
			return array();
		}
	}
	return $points;
}

WP_CLI::add_command(
	'socle carte',
	/**
	 * Dessine le fond d'une carte de zone (terre, mer, limites des communes) à partir
	 * des contours officiels des communes au format GeoJSON (IGN Admin Express, licence ouverte ;
	 * par exemple github.com/gregoiredavid/france-geojson, fichier communes-XX-….geojson).
	 * Le fichier produit est rangé dans wp-content/uploads/socle-cartes/<nom>.svg ;
	 * choisissez-le ensuite dans les réglages du bloc « Carte de zone ».
	 *
	 * ## OPTIONS
	 *
	 * <geojson>
	 * : Fichier GeoJSON des communes.
	 *
	 * --nom=<nom>
	 * : Nom du fond de carte (ex. brest).
	 *
	 * --centre=<coordonnees>
	 * : Coordonnées « latitude;longitude » de la commune principale (la première de la liste du bloc).
	 *
	 * [--rayon=<km>]
	 * : Rayon d'intervention, identique à celui du bloc.
	 * ---
	 * default: 20
	 * ---
	 *
	 * [--libelles=<liste>]
	 * : Noms de lieux à écrire sur la carte : « Nom;lat;lon » séparés par « | » (ex. Rade de Brest;48.33;-4.42).
	 *
	 * @param array $args       Fichier GeoJSON.
	 * @param array $assoc_args Options.
	 */
	static function ( $args, $assoc_args ) {
		$donnees = json_decode( (string) file_get_contents( $args[0] ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local.
		if ( empty( $donnees['features'] ) ) {
			WP_CLI::error( 'GeoJSON illisible ou vide.' );
		}
		list( $clat, $clon ) = array_map( 'floatval', explode( ';', $assoc_args['centre'] ) );
		$rayon               = (float) ( $assoc_args['rayon'] ?? 20 );
		$marge               = 4;
		$cadre               = array( -$marge, -$marge, SOCLE_ZONE_LARGEUR + $marge, SOCLE_ZONE_HAUTEUR + $marge );
		$chemins             = array();

		foreach ( $donnees['features'] as $commune ) {
			$geometrie = $commune['geometry'] ?? array();
			$polygones = 'MultiPolygon' === ( $geometrie['type'] ?? '' ) ? $geometrie['coordinates'] : array( $geometrie['coordinates'] ?? array() );
			$d         = '';
			foreach ( $polygones as $polygone ) {
				foreach ( $polygone as $anneau ) {
					$points = array();
					foreach ( $anneau as $coord ) {
						list( $x, $y ) = socle_zone_projeter( $coord[1], $coord[0], $clat, $clon, $rayon );
						$points[]      = array( $x, $y );
					}
					$points = socle_carte_decouper( socle_carte_simplifier( $points, 0.7 ), $cadre );
					if ( count( $points ) < 3 ) {
						continue;
					}
					$d .= 'M' . implode( 'L', array_map( static fn( $p ) => round( $p[0], 1 ) . ' ' . round( $p[1], 1 ), $points ) ) . 'Z';
				}
			}
			if ( '' !== $d ) {
				$chemins[] = sprintf( '<path class="socle-zone__commune" data-nom="%s" d="%s"></path>', esc_attr( $commune['properties']['nom'] ?? '' ), $d );
			}
		}

		$textes = '';
		foreach ( array_filter( explode( '|', (string) ( $assoc_args['libelles'] ?? '' ) ) ) as $libelle ) {
			$parties = array_map( 'trim', explode( ';', $libelle ) );
			if ( 3 === count( $parties ) ) {
				list( $x, $y ) = socle_zone_projeter( (float) $parties[1], (float) $parties[2], $clat, $clon, $rayon );
				$textes       .= sprintf( '<text class="socle-zone__lieu" x="%s" y="%s" text-anchor="middle">%s</text>', round( $x, 1 ), round( $y, 1 ), esc_html( $parties[0] ) );
			}
		}

		$svg = sprintf(
			"<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 %d %d\">\n<!-- Contours : IGN Admin Express (licence ouverte Etalab). Généré par wp socle carte. -->\n<g class=\"socle-zone__terre\">%s</g>\n<g class=\"socle-zone__lieux\">%s</g>\n</svg>\n",
			SOCLE_ZONE_LARGEUR,
			SOCLE_ZONE_HAUTEUR,
			implode( "\n", $chemins ),
			$textes
		);

		wp_mkdir_p( socle_zone_dossier_fonds() );
		$nom     = sanitize_file_name( $assoc_args['nom'] );
		$fichier = socle_zone_dossier_fonds() . "/$nom.svg";
		file_put_contents( $fichier, $svg ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- commande d'atelier.
		WP_CLI::success( sprintf( 'Fond « %s » : %d communes, %d Ko (%s).', $nom, count( $chemins ), (int) ceil( strlen( $svg ) / 1024 ), $fichier ) );
	}
);

WP_CLI::add_command(
	'socle remplir-demo',
	/**
	 * Remplit la fiche avec l'entreprise fictive de démonstration, active le mode démo,
	 * applique l'identité choisie et crée les pages, réalisations et menu de la démo.
	 * Les pages, réalisations, menu et styles modifiés dans WordPress depuis le dernier
	 * remplissage ou export sont gardés (lancez « wp socle exporter-demo » pour les enregistrer
	 * dans le dépôt).
	 *
	 * ## OPTIONS
	 *
	 * [--ecraser]
	 * : Réécrit aussi les contenus modifiés dans WordPress (les modifications sont perdues).
	 *
	 * [--sans-contenus]
	 * : Ne remplit que la fiche et l'identité, sans toucher aux pages.
	 *
	 * [--identite=<identite>]
	 * : Identité du thème à appliquer (fichier styles/<identite>.json).
	 * ---
	 * default: ciel-encre
	 * ---
	 *
	 * @param array $args       Arguments positionnels (aucun).
	 * @param array $assoc_args Options.
	 */
	static function ( $args, $assoc_args ) {
		update_option(
			'socle_infos',
			array(
				'nom'         => 'Cuivrance',
				'activite'    => 'Plombier-chauffagiste',
				// Plage 02 61 91 xx xx réservée par l'Arcep aux œuvres de fiction : n'appartient à personne.
				'telephone'   => '02 61 91 12 34',
				'email'       => 'contact@cuivrance.example',
				'adresse'     => 'Adresse fictive',
				'code_postal' => '29200',
				'ville'       => 'Brest',
				'horaires'    => "Lundi au vendredi : 8 h – 18 h\nUrgences : 7 j/7",
				'zone'        => 'Brest et 20 km autour',
				'siret'       => '000 000 000 00000',
			)
		);
		update_option( 'socle_demo', 1 );
		update_option( 'blogname', 'Cuivrance' );
		update_option( 'blogdescription', 'Plomberie · Chauffage · Pays de Brest' );
		update_option( 'socle_type_schema', 'Plumber' );

		$ecraser  = ! empty( $assoc_args['ecraser'] );
		$identite = $assoc_args['identite'] ?? 'ciel-encre';
		// Styles modifiés dans l'éditeur : gardés, sauf si on demande une autre identité.
		if ( socle_demo_garder( socle_demo_styles_site(), $ecraser || get_option( 'socle_demo_identite' ) !== $identite ) ) {
			$identite .= ' (avec vos modifications)';
		} else {
			$resultat = socle_appliquer_identite( $identite );
			if ( is_wp_error( $resultat ) ) {
				WP_CLI::warning( $resultat->get_error_message() );
			}
		}

		$pages = 0;
		if ( empty( $assoc_args['sans-contenus'] ) ) {
			socle_demo_installer_cartes();
			$pages = socle_demo_contenus( $ecraser );
		}

		$contenus = $pages ? ", $pages pages et 7 réalisations" : '';
		WP_CLI::success( "Fiche de démonstration remplie (Cuivrance, entreprise fictive), mode démo actif, identité « $identite »$contenus." );
	}
);
