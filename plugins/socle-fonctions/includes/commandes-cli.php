<?php
/**
 * Commandes WP-CLI de l'atelier (non utilisées chez le client).
 * Dans Studio : studio wp socle remplir-demo
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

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
	$existants = get_posts(
		array(
			'post_type'      => 'wp_global_styles',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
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

	return is_wp_error( $id ) ? $id : true;
}

/**
 * Importe une image de démonstration (dossier demo/images) une seule fois.
 *
 * @param string $nom Nom du fichier sans extension.
 * @param string $alt Texte alternatif.
 * @return int Identifiant du fichier dans la médiathèque, 0 en cas d'échec.
 */
function socle_demo_image( $nom, $alt ) {
	$existant = get_posts(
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
	if ( $existant ) {
		return (int) $existant[0];
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$source = SOCLE_FONCTIONS_DIR . "/demo/images/$nom.webp";
	$tmp    = wp_tempnam( "$nom.webp" );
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
	return (int) $id;
}

/**
 * Crée ou met à jour une page de la démo, repérée par son adresse.
 *
 * @param array $page Titre, adresse, page parente, gabarit, extrait, contenu.
 * @return int
 */
function socle_demo_page( $page ) {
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
	if ( $trouvee ) {
		$donnees['ID'] = $trouvee->ID;
		return (int) wp_update_post( wp_slash( $donnees ) );
	}
	return (int) wp_insert_post( wp_slash( $donnees ) );
}

/**
 * Pages, réalisations, images et menu de la démo Cuivrance.
 */
function socle_demo_contenus() {
	kses_remove_filters();

	$images = array(
		'pac'       => 'Illustration : schéma d’une pompe à chaleur air-eau',
		'douche'    => 'Illustration : plan d’une salle de bains avec douche à l’italienne',
		'fuite'     => 'Illustration : détail d’un raccord sur canalisation en cuivre',
		'ballon'    => 'Illustration : schéma d’un chauffe-eau',
		'chauffage' => 'Illustration : schéma d’un circuit de chauffage',
		'plancher'  => 'Illustration : plan de pose d’un plancher chauffant',
	);
	$ids    = array();
	foreach ( $images as $nom => $alt ) {
		$ids[ $nom ] = socle_demo_image( $nom, $alt );
	}

	$remplacer = static function ( $html ) use ( $ids ) {
		$html = str_replace( '{{theme}}', get_template_directory_uri(), $html );
		return preg_replace_callback(
			'/\{\{(image|id):([a-z]+)\}\}/',
			static function ( $m ) use ( $ids ) {
				$id = $ids[ $m[2] ] ?? 0;
				return 'id' === $m[1] ? (string) $id : (string) wp_get_attachment_image_url( $id, 'large' );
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
			)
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
		)
	);

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $p['accueil'] );
	update_option( 'wp_page_for_privacy_policy', $p['confidentialite'] );
	update_option( 'socle_description_realisations', 'Chantiers de plomberie, chauffage et salles de bains autour de Brest (réalisations fictives de démonstration).' );

	// Réalisations fictives, de la plus récente à la plus ancienne.
	$realisations = array(
		array( 'Remplacement d’une chaudière fioul par une pompe à chaleur air-eau', 'Guipavas · Pompe à chaleur', 'pac', 'Maison de 110 m² des années 80. Dépose de la chaudière fioul et de la cuve, pose d’une pompe à chaleur air-eau sur les radiateurs existants, en trois jours.' ),
		array( 'Douche à l’italienne dans une maison des années 70', 'Plougastel-Daoulas · Salle de bains', 'douche', 'Remplacement d’une baignoire par une douche de plain-pied de 120 × 120 cm, avec barre d’appui et siège rabattable. Dix jours de chantier.' ),
		array( 'Fuite sous dalle localisée et réparée en une matinée', 'Brest · Dépannage', 'fuite', 'Compteur qui tourne sans consommation : recherche de fuite, ouverture limitée de la dalle et reprise du raccord en cuivre, sans casser toute la pièce.' ),
		array( 'Remplacement d’un chauffe-eau de 200 litres', 'Le Relecq-Kerhuon · Chauffe-eau', 'ballon', 'Chauffe-eau entartré qui fuyait par le groupe de sécurité. Remplacement par un modèle de même capacité, évacuation de l’ancien appareil, intervention le jour même.' ),
		array( 'Rénovation complète d’un circuit de radiateurs', 'Gouesnou · Chauffage', 'chauffage', 'Désembouage du circuit, remplacement de quatre radiateurs et pose de robinets thermostatiques pour mieux régler la température pièce par pièce.' ),
		array( 'Plancher chauffant basse température pour une extension', 'Plouzané · Plancher chauffant', 'plancher', 'Pose d’un plancher chauffant de 32 m² raccordé à la pompe à chaleur existante, avant la chape. Confort homogène et aucun radiateur visible.' ),
	);
	foreach ( $realisations as $i => $r ) {
		list( $titre, $extrait, $image, $texte ) = $r;
		$id_image                                = $ids[ $image ] ?? 0;
		$url                                     = (string) wp_get_attachment_image_url( $id_image, 'large' );
		$alt                                     = esc_attr( $images[ $image ] );
		$contenu                                 = "<!-- wp:paragraph {\"placeholder\":\"Commune, type de travaux, durée du chantier…\"} -->\n<p>" . esc_html( $texte ) . " <em>Réalisation fictive, illustration non contractuelle.</em></p>\n<!-- /wp:paragraph -->\n\n"
			. "<!-- wp:gallery {\"linkTo\":\"none\"} -->\n<figure class=\"wp-block-gallery has-nested-images columns-default is-cropped\"><!-- wp:image {\"id\":$id_image,\"sizeSlug\":\"large\",\"linkDestination\":\"none\"} -->\n<figure class=\"wp-block-image size-large\"><img src=\"" . esc_url( $url ) . "\" alt=\"$alt\" class=\"wp-image-$id_image\"/></figure>\n<!-- /wp:image --></figure>\n<!-- /wp:gallery -->";
		$existante                               = get_page_by_path( sanitize_title( $titre ), OBJECT, 'realisation' );
		$donnees                                 = array(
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
	if ( $nav ) {
		$donnees['ID'] = $nav->ID;
		wp_update_post( wp_slash( $donnees ) );
	} else {
		wp_insert_post( wp_slash( $donnees ) );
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

WP_CLI::add_command(
	'socle remplir-demo',
	/**
	 * Remplit la fiche avec l'entreprise fictive de démonstration, active le mode démo,
	 * applique l'identité choisie et crée les pages, réalisations et menu de la démo.
	 * Attention : les pages de démo existantes sont réécrites.
	 *
	 * ## OPTIONS
	 *
	 * [--sans-contenus]
	 * : Ne remplit que la fiche et l'identité, sans toucher aux pages.
	 *
	 * [--identite=<identite>]
	 * : Identité du thème à appliquer (fichier styles/<identite>.json).
	 * ---
	 * default: cuivre-encre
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

		$identite = $assoc_args['identite'] ?? 'cuivre-encre';
		$resultat = socle_appliquer_identite( $identite );
		if ( is_wp_error( $resultat ) ) {
			WP_CLI::warning( $resultat->get_error_message() );
		}

		$pages = 0;
		if ( empty( $assoc_args['sans-contenus'] ) ) {
			$pages = socle_demo_contenus();
		}

		$contenus = $pages ? ", $pages pages et 6 réalisations" : '';
		WP_CLI::success( "Fiche de démonstration remplie (Cuivrance, entreprise fictive), mode démo actif, identité « $identite »$contenus." );
	}
);
