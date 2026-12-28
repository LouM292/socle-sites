<?php
/**
 * Commande WP-CLI « socle exporter-demo » : enregistre dans le dépôt ce qui a été
 * modifié dans WordPress sur le site de démo (pages, styles, en-tête, pied de page, modèles).
 * Elle fait l'inverse de « socle remplir-demo », pour alterner des modifications
 * dans l'éditeur et des modifications dans le code.
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages de démo exportées : adresse dans WordPress => fichier dans <dossier de la démo>/pages.
 *
 * @return array<string, string>
 */
function socle_export_pages() {
	return socle_demo_pages();
}

/**
 * Remet les repères {{…}} des fichiers de démo à la place des adresses et numéros propres au site,
 * pour que la page fonctionne sur n'importe quel site après « remplir-demo ».
 *
 * @param string $html     Contenu de la page dans WordPress.
 * @param array  $inconnus Images ajoutées dans WordPress, hors démo (rempli par la fonction).
 * @return string
 */
function socle_export_reperes( $html, &$inconnus ) {
	$credits = socle_demo_credits();
	$noms    = array(); // Identifiant de l'image => nom du fichier de démo.
	foreach ( array_keys( $credits ) as $nom ) {
		$ids = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key, WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- commande d'atelier.
				'meta_key'       => '_socle_demo_image',
				'meta_value'     => socle_demo_cle_image( $nom ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		if ( $ids ) {
			$noms[ (int) $ids[0] ] = $nom;
		}
	}

	// Bloc avant / après de la démo, avec sa légende d'origine.
	$html = preg_replace_callback(
		'/<!-- wp:socle\/avant-apres (\{.*?\}) \/-->/',
		static function ( $m ) use ( $noms, $credits ) {
			$attrs = json_decode( $m[1], true );
			$avant = $noms[ (int) ( $attrs['avantId'] ?? 0 ) ] ?? '';
			$apres = $noms[ (int) ( $attrs['apresId'] ?? 0 ) ] ?? '';
			if ( $avant && $apres && 3 === count( $attrs ) ) {
				$attendu = socle_demo_bloc_avant_apres( 1, 2, $credits[ $avant ], $credits[ $apres ] );
				$attendu = json_decode( substr( $attendu, strlen( '<!-- wp:socle/avant-apres ' ), -strlen( ' /-->' ) ), true );
				if ( ( $attendu['legende'] ?? '' ) === ( $attrs['legende'] ?? '' ) ) {
					return '{{avant-apres:' . $avant . ':' . $apres . '}}';
				}
			}
			return $m[0];
		},
		$html
	);

	$html = str_replace( socle_demo_liste_credits( $credits ), '{{credits}}', $html );
	foreach ( $credits as $nom => $credit ) {
		$html = str_replace( socle_demo_legende( $credit ), '{{legende:' . $nom . '}}', $html );
		$html = str_replace( esc_attr( socle_demo_alt( $credit ) ), '{{alt:' . $nom . '}}', $html );
	}

	// Adresses des images de démo, quelle que soit la taille choisie dans l'éditeur.
	foreach ( $noms as $id => $nom ) {
		$base = preg_replace( '/\.[a-z0-9]+$/i', '', (string) wp_get_attachment_url( $id ) );
		if ( $base ) {
			$html = preg_replace( '#' . preg_quote( $base, '#' ) . '(?:-\d+x\d+)?(?:-scaled)?\.(?:webp|jpe?g|png)#i', '{{image:' . $nom . '}}', $html );
		}
	}

	// Adresses des vidéos de démo et de leurs sous-titres.
	$videos = socle_demo_dossier() . '/videos/*.';
	foreach ( array_merge( (array) glob( $videos . 'mp4' ), (array) glob( $videos . 'vtt' ) ) as $chemin ) {
		$fichier = basename( $chemin );
		$id      = socle_demo_video_id( $fichier );
		if ( $id ) {
			$html = str_replace( (string) wp_get_attachment_url( $id ), '{{video:' . $fichier . '}}', $html );
		}
	}

	// Numéros des images dans les réglages des blocs et leurs classes.
	$html = preg_replace_callback(
		'/("(?:id|mediaId|avantId|apresId)":)(\d+)|(wp-image-)(\d+)/',
		static function ( $m ) use ( $noms, &$inconnus ) {
			$prefixe = '' !== $m[1] ? $m[1] : $m[3];
			$id      = (int) ( '' !== $m[1] ? $m[2] : $m[4] );
			if ( isset( $noms[ $id ] ) ) {
				return $prefixe . '{{id:' . $noms[ $id ] . '}}';
			}
			if ( 'attachment' === get_post_type( $id ) ) {
				$inconnus[ $id ] = $id;
			}
			return $m[0];
		},
		$html
	);

	$html = str_replace( get_template_directory_uri(), '{{theme}}', $html );
	// Liens internes : adresses relatives, valables sur tous les sites.
	return str_replace( 'href="' . untrailingslashit( home_url() ) . '/', 'href="/', $html );
}

/**
 * Copie les images ajoutées dans WordPress (hors photos de démo) dans images/a-integrer (dossier de la démo),
 * pour qu'elles ne restent pas seulement sur l'ordinateur.
 *
 * @param array $inconnus Identifiants des images.
 * @return int Nombre d'images copiées.
 */
function socle_export_images( $inconnus ) {
	$dossier = socle_demo_dossier() . '/images/a-integrer';
	$copiees = 0;
	foreach ( $inconnus as $id ) {
		$fichier = wp_get_original_image_path( $id );
		if ( ! $fichier || ! is_readable( $fichier ) ) {
			continue;
		}
		wp_mkdir_p( $dossier );
		$cible = $dossier . '/' . basename( $fichier );
		if ( ! is_readable( $cible ) || md5_file( $cible ) !== md5_file( $fichier ) ) {
			copy( $fichier, $cible );
			++$copiees;
		}
	}
	return $copiees;
}

/**
 * Écrit un fichier du dépôt seulement s'il change.
 *
 * @param string $fichier Chemin.
 * @param string $contenu Contenu.
 * @return bool Vrai si le fichier a changé.
 */
function socle_export_ecrire( $fichier, $contenu ) {
	if ( is_readable( $fichier ) && file_get_contents( $fichier ) === $contenu ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local.
		return false;
	}
	wp_mkdir_p( dirname( $fichier ) );
	file_put_contents( $fichier, $contenu ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- commande d'atelier.
	return true;
}

/**
 * Styles du site modifiés dans l'éditeur : réécrits dans le fichier de l'identité.
 *
 * @return string Fichier écrit, ou chaîne vide.
 */
function socle_export_styles() {
	$post     = socle_demo_styles_site();
	$identite = sanitize_file_name( (string) get_option( 'socle_demo_identite' ) );
	if ( ! socle_demo_modifie( $post ) || ! $identite ) {
		return '';
	}
	$fichier   = get_template_directory() . "/styles/$identite.json";
	$ancien    = is_readable( $fichier ) ? wp_json_file_decode( $fichier, array( 'associative' => true ) ) : array();
	$site      = json_decode( $post->post_content, true );
	$variation = array(
		'$schema'  => $ancien['$schema'] ?? 'https://schemas.wp.org/trunk/theme.json',
		'version'  => $ancien['version'] ?? WP_Theme_JSON::LATEST_SCHEMA,
		'title'    => $ancien['title'] ?? $identite,
		'settings' => $site['settings'] ?? array(),
		'styles'   => $site['styles'] ?? array(),
	);
	$json      = wp_json_encode( $variation, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	// Indentation de deux espaces, comme les autres fichiers du thème.
	$json = preg_replace_callback( '/^( {4})+/m', static fn( $m ) => str_repeat( '  ', strlen( $m[0] ) / 4 ), $json );
	socle_export_ecrire( $fichier, $json . "\n" );
	socle_demo_retenir( $post->ID );
	return "styles/$identite.json";
}

/**
 * En-tête, pied de page et modèles modifiés dans l'éditeur de site : réécrits dans le thème,
 * puis la version enregistrée dans WordPress est effacée (le fichier du thème a le même contenu).
 *
 * @return string[] Fichiers écrits.
 */
function socle_export_modeles() {
	$ecrits = array();
	foreach ( array(
		'wp_template'      => 'templates',
		'wp_template_part' => 'parts',
	) as $type => $dossier ) {
		foreach ( get_block_templates( array(), $type ) as $modele ) {
			if ( 'custom' !== $modele->source || get_stylesheet() !== $modele->theme || ! $modele->wp_id ) {
				continue;
			}
			$html = $modele->content;
			// Le menu est repéré par son numéro, propre à chaque site : on laisse le bloc prendre le menu publié.
			$html = preg_replace( '/(<!-- wp:navigation \{.*?)"ref":\d+,?/', '$1', $html );
			$html = str_replace( array( ',}', '{} ' ), array( '}', '' ), $html );
			$html = str_replace( '<!-- wp:navigation {} /-->', '<!-- wp:navigation /-->', $html );
			$html = str_replace( 'href="' . untrailingslashit( home_url() ) . '/', 'href="/', $html );
			socle_export_ecrire( get_template_directory() . "/$dossier/{$modele->slug}.html", rtrim( $html ) . "\n" );
			wp_delete_post( $modele->wp_id, true );
			$ecrits[] = "$dossier/{$modele->slug}.html";
		}
	}
	return $ecrits;
}

WP_CLI::add_command(
	'socle exporter-demo',
	/**
	 * Enregistre dans le dépôt les modifications faites dans WordPress sur le site de démo :
	 * pages (demo/pages/*.html, ou demo/<démo>/pages pour une autre démo que Cuivrance), styles du site (styles/<identité>.json), en-tête, pied de page
	 * et modèles (dossiers templates et parts du thème). Seuls les contenus modifiés depuis le
	 * dernier « remplir-demo » ou le dernier export sont écrits.
	 * Les réalisations et le menu ne sont pas exportés : la commande le signale.
	 *
	 * ## EXAMPLES
	 *
	 *     studio wp --path "$env:USERPROFILE\Studio\demo-plombier" socle exporter-demo
	 *
	 * @param array $args       Arguments positionnels (aucun).
	 * @param array $assoc_args Options (aucune).
	 */
	static function ( $args, $assoc_args ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter -- signature imposée par WP-CLI.
		$ecrits   = array();
		$inconnus = array();

		foreach ( socle_export_pages() as $chemin => $fichier ) {
			$page = get_page_by_path( $chemin );
			if ( ! socle_demo_modifie( $page ) ) {
				continue;
			}
			$html = socle_export_reperes( $page->post_content, $inconnus );
			socle_export_ecrire( socle_demo_dossier() . "/pages/$fichier.html", $html );
			socle_demo_retenir( $page->ID );
			$ecrits[] = substr( socle_demo_dossier(), strlen( SOCLE_FONCTIONS_DIR ) + 1 ) . "/pages/$fichier.html";
		}

		$styles = socle_export_styles();
		if ( $styles ) {
			$ecrits[] = $styles;
		}
		$ecrits = array_merge( $ecrits, socle_export_modeles() );

		$images = socle_export_images( $inconnus );
		if ( $images ) {
			WP_CLI::warning( "$images image(s) ajoutée(s) dans WordPress copiée(s) dans " . substr( socle_demo_dossier(), strlen( SOCLE_FONCTIONS_DIR ) + 1 ) . '/images/a-integrer : demandez à Claude de les intégrer à la démo (format, crédits).' );
		}

		foreach ( array( 'realisation', 'wp_navigation' ) as $type ) {
			foreach ( get_posts(
				array(
					'post_type'      => $type,
					'posts_per_page' => -1,
				)
			) as $post ) {
				if ( socle_demo_modifie( $post ) ) {
					WP_CLI::warning( "« {$post->post_title} » a été modifié mais ne s’exporte pas : demandez à Claude de reporter le changement dans le code." );
				}
			}
		}

		if ( ! $ecrits ) {
			WP_CLI::success( 'Rien à exporter : aucune page, aucun style ni modèle modifié depuis le dernier remplissage.' );
			return;
		}
		foreach ( $ecrits as $ecrit ) {
			WP_CLI::log( "  - $ecrit" );
		}
		WP_CLI::success( count( $ecrits ) . ' fichier(s) enregistré(s) dans le dépôt.' );
	}
);
