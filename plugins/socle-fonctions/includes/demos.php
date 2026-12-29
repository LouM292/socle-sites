<?php
/**
 * Démos de l'atelier : Cuivrance (plombier) et Feuillance (paysagiste), deux entreprises fictives,
 * et le propre site de l'atelier, ATENUMIS, qui les présente en réalisations.
 * Chaque démo a sa fiche, son identité, ses pages, ses réalisations et son menu.
 * Commande : wp socle remplir-demo --demo=<nom> (outil d'atelier, jamais utilisé chez le client).
 *
 * @package Socle
 */

defined( 'ABSPATH' ) || exit;

/**
 * Noms des démos disponibles.
 *
 * @return string[]
 */
function socle_demos() {
	return array( 'cuivrance', 'feuillance', 'atenumis' );
}

/**
 * Démo installée sur ce site (option socle_demo_nom, Cuivrance par défaut).
 *
 * @return string
 */
function socle_demo_nom() {
	$nom = (string) get_option( 'socle_demo_nom', 'cuivrance' );
	return in_array( $nom, socle_demos(), true ) ? $nom : 'cuivrance';
}

/**
 * Dossier des contenus d'une démo : demo/ pour Cuivrance (historique), demo/<nom>/ pour les autres.
 *
 * @param string|null $demo Nom de la démo (démo du site par défaut).
 * @return string
 */
function socle_demo_dossier( $demo = null ) {
	$demo = $demo ?? socle_demo_nom();
	return SOCLE_FONCTIONS_DIR . ( 'cuivrance' === $demo ? '/demo' : "/demo/$demo" );
}

/**
 * Réglages d'une démo.
 *
 * - infos : fiche « Infos entreprise » ; site : nom et slogan ; schema : type schema.org ; identite : style par défaut.
 * - fictive : false pour une vraie entreprise (pas de mode démo, fiche saisie dans WordPress gardée).
 * - promesse_devis (facultatif) : titre du bandeau d’appel au devis (défaut « Un devis clair, sous 48 h. »).
 * - icone, image_partage (facultatifs) : fichiers PNG de images/ pour l’icône du site et l’aperçu des liens partagés (option socle_image_partage).
 * - mention_realisation : phrase ajoutée au texte de chaque réalisation.
 * - icone, image_partage : fichiers du dossier images (icône de l'onglet, aperçu de partage).
 * - pages : [ fichier, titre, gabarit, extrait, page parente (fichier) ] ; accueil et confidentialite : fichiers.
 * - realisations : [ titre, extrait (commune · type), photo, texte, photo avant (facultatif), autres photos (facultatif) ].
 * - menu : [ libellé, fichier de page | adresse commençant par / ].
 *
 * @param string|null $demo Nom de la démo (démo du site par défaut).
 * @return array
 */
function socle_demo_config( $demo = null ) {
	$demo = $demo ?? socle_demo_nom();

	if ( 'atenumis' === $demo ) {
		return array(
			'nom'                     => 'ATENUMIS',
			'fictive'                 => false,
			// Discrétion : ni téléphone, ni adresse, ni nom de personne affichés ; le nom de l'exploitant
			// (obligatoire) se saisit dans Réglages > Infos entreprise et n'apparaît que dans les mentions légales.
			'infos'                   => array(
				'nom'         => 'ATENUMIS',
				'activite'    => 'Sites internet, automatisation et maintenance informatique',
				'telephone'   => '',
				'email'       => 'contact@atenumis.fr',
				'adresse'     => '',
				'code_postal' => '',
				'ville'       => '',
				'horaires'    => 'Sur rendez-vous, en visio',
				'zone'        => 'Toute la France',
				'siret'       => '',
				'exploitant'  => '',
			),
			'site'                    => array( 'ATENUMIS', 'Sites internet · Automatisation · Maintenance' ),
			'schema'                  => 'ProfessionalService',
			'identite'                => 'prisme',
			'icone'                   => 'icone',
			'image_partage'           => 'partage',
			'promesse_devis'          => 'Une réponse sous 48 h ouvrées.',
			// Adresses des démos en ligne : captures et réalisations y mènent ({{lien:cuivrance}}).
			'liens_demos'             => array(
				'cuivrance'  => 'https://plombier.atenumis.fr/',
				'feuillance' => 'https://paysagiste.atenumis.fr/',
			),
			'description_realisation' => 'Sites internet réalisés par l’atelier ATENUMIS : démonstrations pour des artisans fictifs, avec captures d’écran.',
			'mention_realisation'     => 'Site de démonstration : l’entreprise, ses avis et ses réalisations sont fictifs.',
			'accueil'                 => 'accueil',
			'confidentialite'         => 'confidentialite',
			'pages'                   => array(
				array( 'accueil', 'Accueil', 'page-sans-titre', 'ATENUMIS, atelier numérique des petites entreprises : sites internet clairs et rapides, puis accompagnement selon vos besoins : maintenance, automatisation, outils sur-mesure.' ),
				array( 'sites-internet', 'Sites internet', 'page-sans-titre', 'Sites vitrines multipages pour les petites entreprises : rapides, lisibles sur téléphone, formulaire de devis intégré, modifiables par vous. Le site reste à votre nom.' ),
				array( 'automatisation', 'Automatisation', 'page-sans-titre', 'E-mails triés, factures contrôlées, clients à contacter, plannings : trois exemples en vidéo des assistants sur mesure qu’ATENUMIS construit pour les petites entreprises.' ),
				array( 'maintenance', 'Maintenance', 'page-sans-titre', 'Mises à jour, sauvegardes, surveillance et petites retouches de votre site internet, chaque mois, avec un seul interlocuteur.' ),
				array( 'sur-mesure', 'Intégration et sur-mesure', 'page-sans-titre', 'Relier vos outils entre eux, reprendre un fichier Excel devenu ingérable, créer le logiciel qui vous manque : solutions sur-mesure pour TPE.' ),
				array( 'methode', 'Méthode', 'page-sans-titre', 'Comment ATENUMIS travaille : échange, maquette, construction, mise en ligne. Vous restez propriétaire de votre site, sans service tiers imposé.' ),
				array( 'devis', 'Demander un devis', 'page-sans-titre', 'Décrivez votre projet de site internet ou d’automatisation en deux minutes : ATENUMIS vous répond par e-mail avec une proposition.' ),
				array( 'mentions-legales', 'Mentions légales', '', 'Mentions légales du site ATENUMIS : éditeur, hébergeur et propriété intellectuelle.' ),
				array( 'confidentialite', 'Politique de confidentialité', '', 'Ce que deviennent les informations envoyées à ATENUMIS par le formulaire : usage, durée de conservation et droits. Aucun cookie publicitaire.' ),
			),
			'realisations'            => array(
				array( 'Cuivrance, plombier-chauffagiste', 'Démo · Plombier-chauffagiste · 9 pages', 'cuivrance-accueil', 'Un site qui donne envie de lancer ses travaux : deux salles de bains en avant / après à faire glisser, une pièce à survoler qui montre ce qu’on installe et ce qui se cache derrière, une page par grand métier, la carte des communes et le numéro toujours à portée de main.', '', array( 'cuivrance-mobile', 'cuivrance-devis' ), null, 'cuivrance' ),
				array( 'Feuillance, paysagiste', 'Démo · Paysagiste · 7 pages', 'feuillance-accueil', 'Un site qui montre les jardins avant d’en parler : grandes photos, plan de jardin dessiné qui présente les six savoir-faire, réalisations récentes, calendrier des saisons pour l’entretien et formulaire de projet.', '', array( 'feuillance-mobile', 'feuillance-jardin' ), null, 'feuillance' ),
			),
			'menu'                    => array(
				array( 'Sites internet', 'sites-internet' ),
				array( 'Automatisation', 'automatisation' ),
				array( 'Maintenance', 'maintenance' ),
				array( 'Sur-mesure', 'sur-mesure' ),
				array( 'Réalisations', '/realisations/' ),
				array( 'Méthode', 'methode' ),
			),
		);
	}

	if ( 'feuillance' === $demo ) {
		return array(
			'nom'                     => 'Feuillance',
			'infos'                   => array(
				'nom'         => 'Feuillance',
				// « Paysagiste concepteur » est un titre réservé aux diplômés (loi du 8 août 2016) : on ne l'emploie pas.
				'activite'    => 'Paysagiste, création et entretien de jardins',
				// Plage 02 61 91 xx xx réservée par l'Arcep aux œuvres de fiction : n'appartient à personne.
				'telephone'   => '02 61 91 56 78',
				'email'       => 'bonjour@feuillance.example',
				'adresse'     => 'Adresse fictive',
				'code_postal' => '29200',
				'ville'       => 'Brest',
				'horaires'    => "Lundi au vendredi : 8 h – 18 h\nVisites le samedi sur rendez-vous",
				'zone'        => 'Brest et 25 km autour',
				'siret'       => '000 000 000 00000',
			),
			'site'                    => array( 'Feuillance', 'Paysagiste · Brest et 25 km autour' ),
			'schema'                  => 'HomeAndConstructionBusiness',
			'icone'                   => 'icone',
			'image_partage'           => 'partage',
			// Titre du bandeau « devis » des fiches réalisation, en accord avec la méthode en quatre étapes.
			'promesse_devis'          => 'Une visite gratuite, puis un prix ferme.',
			'identite'                => 'bocage',
			'description_realisation' => 'Jardins, terrasses, allées et murets construits autour de Brest (réalisations fictives de démonstration).',
			'accueil'                 => 'accueil',
			'confidentialite'         => 'confidentialite',
			'pages'                   => array(
				array( 'accueil', 'Accueil', 'page-sans-titre', 'Feuillance, paysagiste fictif autour de Brest : création de jardins, terrasses, murets et entretien à l’année. Site de démonstration.' ),
				array( 'creer-un-jardin', 'Créer un jardin', 'page-sans-titre', 'Terrasses, allées, murets, bassins, plantations et lumière : Feuillance (entreprise fictive) dessine et construit votre jardin autour de Brest.' ),
				array( 'entretenir', 'Entretenir', 'page-sans-titre', 'Contrats d’entretien de jardin autour de Brest : taille, tonte, saisons, un jardinier attitré. Démonstration, entreprise fictive.' ),
				array( 'l-atelier', 'L’atelier', 'page-sans-titre', 'Feuillance, atelier de paysage du pays de Brest (entreprise fictive) : méthode, engagements, zone d’intervention à 25 km.' ),
				array( 'devis', 'Votre projet', 'page-sans-titre', 'Décrivez votre projet de jardin en deux minutes : création, terrasse, entretien. Réponse sous 48 h, visite gratuite autour de Brest.' ),
				array( 'mentions-legales', 'Mentions légales', '', '' ),
				array( 'confidentialite', 'Politique de confidentialité', '', '' ),
			),
			'realisations'            => array(
				array( 'Allée de dalles entre les hortensias', 'Plouzané · Allée', 'allee', 'Une allée de vingt mètres entre le portail et la maison : dalles irrégulières posées sur lit de sable, joints enherbés et hortensias bleus sur toute la longueur. Quatre jours de chantier.' ),
				array( 'Bassin naturel et cascade', 'Guipavas · Bassin', 'bassin', 'Un bassin de 6 m² alimenté par l’eau de pluie du toit, avec une cascade en pierres du pays et des plantes de berge qui filtrent l’eau.' ),
				array( 'Terrasse en bois face au jardin', 'Le Relecq-Kerhuon · Terrasse', 'terrasse', 'Une terrasse de 28 m² en bois, abritée sous l’avancée du toit, avec une haie basse pour garder la vue et couper le vent.' ),
				array( 'Passage d’ombre en dalles et hostas', 'Brest · Jardin de ville', 'cour', 'Un passage étroit où rien ne poussait : dalles de pierre posées dans la mousse, hostas et feuillages pourpres le long du mur.' ),
				array( 'Hortensias au pied d’un porche', 'Landerneau · Plantations', 'hortensias', 'Un massif d’hortensias et une vigne vierge pour accompagner l’entrée d’une maison en pierre, avec un arrosage goutte-à-goutte enterré.' ),
				array( 'Escalier de granit dans un talus', 'Plougastel-Daoulas · Escalier', 'escalier', 'Un talus impossible à tondre transformé en escalier de granit de réemploi, bordé d’arbustes persistants et de lavandes. Une semaine de chantier.' ),
				array( 'Maison de pierre, muret et agapanthes', 'Gouesnou · Jardin complet', 'heros', 'Un jardin de façade entièrement repris : muret de pierre remonté à la main, terre renouvelée, agapanthes et hortensias qui fleurissent tout l’été. Trois semaines de chantier.' ),
				array( 'Éclairage d’un jardin de ville', 'Brest · Lumière', 'eclairage', 'Spots encastrés, guirlande lumineuse et balisage des bordures : le jardin devient une pièce de plus le soir.' ),
			),
			'menu'                    => array(
				array( 'Créer', 'creer-un-jardin' ),
				array( 'Entretenir', 'entretenir' ),
				array( 'Réalisations', '/realisations/' ),
				array( 'L’atelier', 'l-atelier' ),
				array( 'Votre projet', 'devis' ),
			),
		);
	}

	return array(
		'nom'                     => 'Cuivrance',
		'infos'                   => array(
			'nom'         => 'Cuivrance',
			'activite'    => 'Plombier chauffagiste',
			// Plage 02 61 91 xx xx réservée par l'Arcep aux œuvres de fiction : n'appartient à personne.
			'telephone'   => '02 61 91 12 34',
			'email'       => 'contact@cuivrance.example',
			'adresse'     => 'Adresse fictive',
			'code_postal' => '29200',
			'ville'       => 'Brest',
			'horaires'    => 'Lundi au vendredi : 8 h – 18 h',
			'zone'        => 'Brest et 20 km autour',
			'siret'       => '000 000 000 00000',
		),
		'site'                    => array( 'Cuivrance', 'Plombier chauffagiste · Pays de Brest' ),
		'schema'                  => 'Plumber',
		'icone'                   => 'icone',
		'image_partage'           => 'partage',
		'identite'                => 'atelier-bleu',
		'promesse_devis'          => 'Parlons de vos travaux',
		'description_realisation' => 'Chantiers de plomberie, chauffage et salles de bains autour de Brest (réalisations fictives de démonstration).',
		'accueil'                 => 'accueil',
		'confidentialite'         => 'confidentialite',
		'pages'                   => array(
			array( 'accueil', 'Accueil', 'page-sans-titre', 'Cuivrance, plombier chauffagiste fictif à Brest et 20 km autour : salles de bains, chauffage, eau chaude, installation neuve et entretien. Site de démonstration.' ),
			array( 'prestations', 'Nos métiers', 'page-sans-titre', 'Salle de bains, chauffage, eau chaude, installation neuve, robinetterie, entretien : les métiers de Cuivrance (entreprise fictive) autour de Brest.' ),
			array( 'salle-de-bains', 'Salle de bains', 'page-sans-titre', 'Douche, vasque, WC suspendu, carrelage : ce qu’on peut faire dans votre salle de bains, et deux rénovations avant / après autour de Brest (démonstration, entreprise fictive).' ),
			array( 'l-entreprise', 'L’entreprise', 'page-sans-titre', 'Cuivrance, artisan plombier chauffagiste du pays de Brest (entreprise fictive) : histoire, équipe, engagements.' ),
			array( 'zone-d-intervention', 'Zone d’intervention', 'page-sans-titre', 'Plombier chauffagiste à Brest et dans un rayon de 20 km : Guipavas, Gouesnou, Plougastel-Daoulas, Plouzané, Landerneau…' ),
			array( 'devis', 'Devis et contact', 'page-sans-titre', 'Demandez un devis en deux minutes : salle de bains, chauffage, eau chaude, installation neuve ou entretien, autour de Brest.' ),
			array( 'mentions-legales', 'Mentions légales', '', '' ),
			array( 'confidentialite', 'Politique de confidentialité', '', '' ),
			array( 'pompe-a-chaleur', 'Installation de pompe à chaleur', 'page-sans-titre', 'Installation de pompe à chaleur air-eau autour de Brest : visite, devis détaillé, pose et mise en service par le même artisan (démonstration).', 'prestations' ),
		),
		// Titre, extrait, photo, texte, photo avant, autres photos, mention.
		'realisations'            => array(
			array( 'De la baignoire à la douche à l’italienne', 'Plouzané · Salle de bains', 'plouzane-apres', 'Une salle de bains de 8 m² d’époque, avec des tuyaux qui couraient sur le mur. Ils sont passés dans la cloison, la baignoire a laissé la place à une douche de plain-pied et le vieux radiateur à un sèche-serviettes. Douze jours de chantier.', 'plouzane-avant', array( 'plouzane-douche', 'plouzane-vasque' ), 'Réalisation fictive, images de synthèse.' ),
			array( 'Une petite salle de bains remise à neuf', 'Landerneau · Salle de bains', 'landerneau-apres', 'La baignoire est restée à sa place, tout le reste a changé : arrivées d’eau, évacuations, WC suspendu, meuble vasque et sol facile à nettoyer. 6 m² refaits en dix jours.', 'landerneau-avant', array( 'landerneau-vasque', 'landerneau-bain' ), 'Réalisation fictive, images de synthèse.' ),
			array( 'Une pompe à chaleur à la place du fioul', 'Guipavas · Chauffage', 'pac', 'Maison de 110 m² des années 80. Dépose de la chaudière fioul et de la cuve, pose d’une pompe à chaleur air-eau sur les radiateurs existants, en trois jours.' ),
			array( 'Des radiateurs en fonte gardés et rééquilibrés', 'Gouesnou · Chauffage', 'chauffage', 'Désembouage du circuit, robinets thermostatiques neufs et réglage pièce par pièce. Les radiateurs d’origine sont restés, la chaleur est enfin la même partout.' ),
			array( 'Plancher chauffant pour une extension', 'Saint-Renan · Chauffage', 'plancher', 'Pose d’un plancher chauffant de 32 m² raccordé à la pompe à chaleur existante, avant la chape. Aucun radiateur visible dans la pièce.' ),
			array( 'Un chauffe-eau mural bien dimensionné', 'Le Relecq-Kerhuon · Eau chaude', 'ballon', 'L’ancien chauffe-eau, entartré, ne suivait plus. Remplacé par un modèle mural mieux isolé, avec un groupe de sécurité neuf. Dépose, raccordement et mise en eau dans la matinée.' ),
			array( 'Toute la plomberie d’une maison neuve', 'Plabennec · Installation neuve', 'cintrage', 'Réseaux d’eau chaude et froide, évacuations et attentes pour deux salles d’eau et une cuisine. Trois passages, calés sur les autres corps de métier.' ),
			array( 'Une chaudière gaz remise en état', 'Brest · Entretien', 'chaudiere', 'Nettoyage du corps de chauffe, circulateur remplacé, combustion réglée. La chaudière a repris du service sans être changée.' ),
			array( 'Une douche de plain-pied à l’étage', 'Plougastel-Daoulas · Salle de bains', 'douche', 'Une baignoire peu utilisée remplacée par une grande douche sans marche, avec une évacuation reprise dans l’épaisseur du plancher. Dix jours de chantier.' ),
		),
		'menu'                    => array(
			array( 'Nos métiers', 'prestations' ),
			array( 'Salle de bains', 'salle-de-bains' ),
			array( 'Réalisations', '/realisations/' ),
			array( 'L’entreprise', 'l-entreprise' ),
			array( 'Devis et contact', 'devis' ),
		),
	);
}

/**
 * Pages d'une démo : adresse dans WordPress => fichier dans <dossier de la démo>/pages.
 *
 * @param string|null $demo Nom de la démo (démo du site par défaut).
 * @return array<string, string>
 */
function socle_demo_pages( $demo = null ) {
	$pages = array();
	foreach ( socle_demo_config( $demo )['pages'] as $page ) {
		$chemin           = empty( $page[4] ) ? $page[0] : $page[4] . '/' . $page[0];
		$pages[ $chemin ] = $page[0];
	}
	return $pages;
}
