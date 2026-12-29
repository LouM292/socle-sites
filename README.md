# Socle des sites vitrines

Socle commun des sites vitrines pour TPE : un thème parent « bloc », une extension maison et des tests automatiques.
Nom commercial de l'atelier : ATENUMIS. « Socle » reste le nom de code du dépôt.

## Contenu

| Dossier | Rôle |
|---|---|
| `themes/socle` | Tout ce qui se voit : charte (`theme.json`), identités (`styles/`), sections (`patterns/`), gabarits, en-tête et pied de page |
| `plugins/socle-fonctions` | Tout ce qui fonctionne : fiche « Infos entreprise », réalisations, mode démo, données structurées, sécurité |
| `tests/e2e` | Tests Playwright : accueil, téléphone, mode démo, données structurées, page 404 |
| `scripts` | Outils d'atelier (jamais installés chez le client) |

## Démarrer (Windows)

1. Créer un site « demo-plombier » dans WordPress Studio.
2. Dans PowerShell, depuis ce dossier : `.\scripts\installer-site-demo.ps1`
3. `npm install` puis `npx playwright install chromium` (une seule fois).
4. `$env:SOCLE_URL="http://localhost:8881"; npm test` (adapter le port à celui affiché par Studio).

Puis `studio wp --path "$env:USERPROFILE\Studio\demo-plombier" socle remplir-demo` pour les contenus de la démo, et `npm install` si `@axe-core/playwright` manque.

## Ce qui existe (version 0.5.3)

- Fiche « Infos entreprise » (Réglages > Infos entreprise), modifiable par un compte Éditeur, affichée partout grâce aux liaisons de blocs (`socle/infos`).
- Formulaire de devis qualifiant (bloc « Formulaire de devis ») : types de demande et précisions réglables, aide sous la description adaptable au métier (réglage « Aide »), contrôles côté serveur, messages d'erreur accessibles, anti-spam sans service tiers (champ piège, délai minimal, 5 envois par heure), demandes gardées dans le site (menu « Demandes ») et envoyées par e-mail, suppression automatique après 3 ans. Sortie vers un outil externe prévue mais désactivée (option `socle_devis_webhook`, action `socle_demande_enregistree`).
- Carte de zone d'intervention (bloc « Carte de zone ») : dessin SVG calculé à partir des coordonnées des communes, sans Google Maps.
- Avant / après (bloc « Avant / après », 3e et dernier bloc sur mesure) : deux photos comparées avec un curseur natif, utilisable à la souris, au doigt et au clavier ; sans JavaScript, les photos s'affichent côte à côte. Aussi disponible dans le gabarit des réalisations (rien ne s'affiche tant que les deux photos ne sont pas choisies).
- 32 sections (Apparence > Éditeur > Compositions > « Sections du socle ») : accroche, titre de page, prestations, engagements, chiffres clés, réalisations récentes, chantier à la une (avant / après), avis, zone, bandeau devis, étapes, questions fréquentes, présentation, histoire avec photo à badges, marques posées, texte et liste, coordonnées, devis et contact ; et 13 sections « éditoriales » ajoutées pour la démo paysagiste : photo plein cadre, index des savoir-faire, réalisations qui défilent à l'horizontale, méthode en étapes, grande citation, en-tête géant, éléments numérotés, mosaïque de photos, repères de prix, formules, calendrier des saisons, chiffres géants, grand appel final (coordonnées tirées de la fiche) ; et le « Composeur de salle de bains » (le visiteur choisit des matières, l'image change, son choix part avec la demande de devis).
- Styles de sections (bloc Groupe) : « Section claire », « Section sombre », « Bandeau d’accent ».
- Styles de blocs : « Titre avec filet » (titre souligné d'un trait d'accent), « Pastilles » (liste), pictogrammes maison, équipe, zone, garantie, horloge et clé (classe `socle-icone-<nom>` sur un groupe, une colonne ou un paragraphe).
- Gabarits : page, page sans titre, réalisations (liste et fiche), page 404 utile ; barre « Appeler / Devis » fixe sur mobile.
- Type de contenu « Réalisation » avec gabarit verrouillé.
- SEO de base sans extension : description de page tirée de l'extrait, aperçu de partage (Open Graph : titre, description et photo quand on envoie l'adresse par SMS ou messagerie), plan du site nettoyé, données structurées (type réglable, `Plumber` pour la démo).
- Mode démo : bandeau avec lien vers atenumis.fr (filtre `socle_demo_lien_atelier`), exclusion des moteurs de recherche, avertissement sur le formulaire.
- Sécurité : édition de fichiers désactivée, XML-RPC coupé, mises à jour automatiques forcées.
- Huit identités : « Atelier bleu » (charte de Cuivrance depuis le 29/12, voir plus bas), « Ciel et encre » (sa charte précédente : bleu ciel #C5D5EE, bleu encre, blanc, touches de cuivre, coins arrondis), « Cuivre et encre » (ancienne charte sombre), « Clair et net » (couleurs seulement), « Prisme » (charte du site ATENUMIS depuis le 23/12, voir plus bas), « Bleu de travail » (première charte d'ATENUMIS, gardée) « Bocage » (charte de Feuillance depuis le 28/12, voir plus bas) et « Minéral » (ancienne charte de Feuillance : fond pierre claire #F3F1EB, cartes blanches à coins arrondis, texte graphite #141613, vert lichen #C8D96F pour les boutons en pastille et les surlignages, Space Grotesk seule, pied de page et une section sombres). `socle remplir-demo --identite=cuivre-encre` remet l'ancienne. Une identité peut ajouter sa propre feuille de style dans `themes/socle/assets/identites/<identité>.css`.

## Démo Cuivrance

`studio wp --path "$env:USERPROFILE\Studio\demo-plombier" socle remplir-demo` crée ou réécrit : la fiche, les 9 pages (accueil, nos métiers, salle de bains, pompe à chaleur, l'entreprise, zone, devis, mentions légales, confidentialité), 9 réalisations illustrées (dont deux avec avant / après), le menu et la page d'accueil. Option `--sans-contenus` pour ne toucher qu'à la fiche et à l'identité. Ce qui a été modifié dans WordPress depuis le dernier remplissage est gardé (avertissement dans le terminal) ; `--ecraser` force la réécriture.
Les textes viennent de `plugins/socle-fonctions/demo/pages/*.html`, les photos de `plugins/socle-fonctions/demo/images/` (dossier à retirer des copies livrées aux clients).

Les 9 photos sont des photos libres Pexels (usage commercial autorisé), marquées « Photo d'illustration » avec le nom de l'auteur ; la liste des crédits est dans `demo/images/credits.json` et s'affiche dans les mentions légales. Pour changer une photo : `python scripts/photos-demo.py pexels <nom> <numéro Pexels> "description" "Auteur" <adresse de la page>` (recadre, allège en WebP et met à jour les crédits), puis relancer `socle remplir-demo`, qui remplace l'image dans la médiathèque.

Les salles de bains (deux avant / après, détails, pièce à survoler) sont des images de synthèse faites pour la démo avec Blender : elles sont toujours signalées comme telles et portent `"source": "Illustration"` dans `credits.json`.

Identité « Atelier bleu » (`styles/atelier-bleu.json`, `assets/identites/atelier-bleu.css`) : blanc, bleu très pâle #EEF4FA, bleu outil #0F6CBD, bleu marine #1C2B4A, une petite étiquette rouge #E5484D sur la photo d'accueil, une seule police (Sofia Sans, libre, servie par le site). Grandes sections arrondies, cartes blanches, boutons en pastille. L'ancienne charte reste disponible : `socle remplir-demo --demo=cuivrance --identite=ciel-encre`.

Pièce à survoler (composition `socle/salle-de-bains-illustree`, script `assets/piece.js`) : un groupe `socle-piece` qui contient la composition et une liste numérotée `socle-piece__liste` de six éléments (titre en gras, une phrase, puis en italique ce qui ne se voit pas). Survoler, toucher ou atteindre au clavier un élément l'éclaire sur l'image et dessine ce qui est caché derrière (tuyaux, réservoir, étanchéité). L'image est `assets/illustrations/salle-de-bains.webp`, le calque dessiné par-dessus `salle-de-bains.svg` : les deux vont ensemble. Sans JavaScript, l'image et la liste complète restent visibles.

## Démo Feuillance (paysagiste)

Deuxième démo, multipage, sur un site Studio séparé nommé `demo-paysagiste` (le créer dans Studio, puis `.\scripts\installer-site-demo.ps1 -Demo feuillance`). La commande de remplissage prend l'option `--demo` : `studio wp --path "$env:USERPROFILE\Studio\demo-paysagiste" socle remplir-demo --demo=feuillance`. Sans l'option, elle garde la démo déjà installée sur le site.

Elle crée : la fiche (Feuillance, entreprise fictive, Brest et 25 km autour), 7 pages (accueil, créer un jardin, entretenir, l'atelier, votre projet, mentions légales, confidentialité), 8 réalisations, le menu, l'identité « Bocage » et la carte `brest-25`. Textes dans `plugins/socle-fonctions/demo/feuillance/pages/`, photos et crédits dans `demo/feuillance/images/` (14 photos libres Pexels). Pour changer une photo : `python scripts/photos-demo.py --demo=feuillance pexels <nom> …`. Tarifs, chiffres, avis et réalisations sont marqués comme fictifs.

Identité « Bocage » (`styles/bocage.json`, `assets/identites/bocage.css`) : fond vert très pâle #F2F7EE, vert feuillage #20693F, bleu hortensia #C9CEF6, titres Familjen Grotesk et texte Figtree (polices libres, servies par le site). Sa signature est la forme en feuille (deux coins opposés très arrondis), reprise par les photos, les cartes et les boutons. L'accueil présente les savoir-faire sur un plan de jardin dessiné (composition `socle/plan-jardin`, dans un groupe `socle-plan` à côté d'une liste de six liens). L'ancienne charte reste disponible : `socle remplir-demo --demo=feuillance --identite=mineral`.

## Site de l'atelier ATENUMIS

Le propre site de l'atelier, construit avec le socle comme un site client, sur un site Studio séparé nommé `atenumis` (le créer dans Studio, puis `.\scripts\installer-site-demo.ps1 -Demo atenumis`). Remplissage : `studio wp --path "$env:USERPROFILE\Studio\atenumis" socle remplir-demo --demo=atenumis` ; tests : `.\scripts\tester-demo.ps1 -Demo atenumis`. Pour tout faire d'un coup après une modification (git pull, démarrage du site, remplir-demo, ouverture dans le navigateur) : double-cliquer sur `Mettre a jour ATENUMIS.cmd`, ou `.\scripts\mettre-a-jour.ps1` (options `-Demo feuillance`, `-Tests`, `-Ecraser`).

C'est une vraie entreprise, pas une démo : pas de bandeau ni d'exclusion des moteurs de recherche, et la fiche « Infos entreprise » saisie dans WordPress est gardée (seuls les champs vides sont remplis). Discrétion : ni téléphone, ni adresse, ni nom de personne affichés. Sans téléphone dans la fiche, les boutons « Appeler » disparaissent partout et celui de l'en-tête devient « Demander un devis ». Le nom et le prénom de l'exploitant (champ ajouté à la fiche, suivi de « EI ») et le SIRET n'apparaissent que dans les mentions légales ; tant qu'ils sont vides, la page affiche « [À COMPLÉTER dans Réglages > Infos entreprise] ».

Elle crée : 9 pages (accueil, sites internet, automatisation, maintenance, intégration et sur-mesure, méthode, demander un devis, mentions légales, confidentialité), 2 réalisations (les démos Cuivrance et Feuillance, chacune avec trois captures d'écran légendées « Capture d'écran » et la mention « Site de démonstration »), le menu et l'identité « Prisme » : fond gris clair #F4F5F9, cartes blanches très arrondies, boutons en pastille encre #101828, une couleur pastel par métier (A violet #ECE8FF, TE·NU bleu #E1EDFF, M vert #DBF5E8, IS pêche #FFE8D6 ; classes `socle-pr--violet`, `--bleu`, `--vert`, `--peche`, posées sur l'en-tête d'une page pour la colorer entière), titres Sora, texte Inter (polices libres, servies par le site). L'ancienne identité reste disponible : `socle remplir-demo --demo=atenumis --identite=bleu-travail`. Textes dans `plugins/socle-fonctions/demo/atenumis/pages/`, captures dans `demo/atenumis/images/`. Le formulaire de devis y est en mode « Prestataire de services » (nouvelle option du bloc : « Votre commune » au lieu de « Commune du chantier », sans la question sur le type de lieu). Restent à compléter avant la mise en ligne : nom de l'exploitant et SIRET dans la fiche, adresse (ou domiciliation), et médiateur dans les mentions légales (hébergeur : o2switch, rempli).

## Mise en ligne chez l'hébergeur (o2switch)

Pas de WP-CLI ni de copie du site Studio : on installe un WordPress neuf par site (ATENUMIS sur `atenumis.fr`, démos sur `plombier.atenumis.fr` et `paysagiste.atenumis.fr`), puis :

1. double-clic sur `Preparer la mise en ligne.cmd` (ou `.\scripts\preparer-mise-en-ligne.ps1`) : fabrique dans `mise-en-ligne\` le thème `socle.zip` et l'extension, en deux versions (`socle-fonctions-atenumis.zip` avec les vidéos, `socle-fonctions-demos.zip` plus légère) ;
2. dans chaque WordPress : téléverser et activer le thème et l'extension, puis **Outils > Remplir le site** (même effet que `socle remplir-demo`, sans ligne de commande). Ce menu n'apparaît que sur un site vide ou déjà rempli par l'atelier ;
3. ATENUMIS : remplir Réglages > Infos entreprise (exploitant, SIRET, mentions).

Les captures d'ATENUMIS mènent aux démos en ligne : adresses dans `liens_demos` de `includes/demos.php`.

Discrétion : la liste des comptes (`/wp-json/wp/v2/users`), les pages auteur, les flux et les aperçus intégrés ne montrent aucun nom de compte ; les e-mails partent au nom du site, depuis l'adresse de la fiche quand elle est sur le domaine du site.

## Alterner modifications dans WordPress et dans le code

Vous pouvez modifier la démo directement dans WordPress (pages, couleurs et polices dans Apparence > Éditeur > Styles, en-tête, pied de page), puis Claude reprend dans le code, et ainsi de suite. Une seule commande, depuis le dossier du dépôt, sur la branche `main` :

```powershell
.\scripts\synchroniser-demo.ps1 -Message "Accueil : nouveau titre"
```

Elle enchaîne quatre étapes :

1. `socle exporter-demo` réécrit dans le dépôt ce qui a changé dans WordPress : `demo/pages/*.html`, `styles/<identité>.json`, `parts/*.html` et `templates/*.html` (la copie de l'en-tête ou du modèle gardée par WordPress est ensuite effacée, le fichier du thème ayant le même contenu). Les photos de démo redeviennent des repères `{{image:…}}`, `{{id:…}}`, etc.
2. Un commit avec vos modifications.
3. `git pull` (les modifications de Claude) puis `git push` (les vôtres).
4. `socle remplir-demo` recharge le site avec le résultat.

Limites : les réalisations et le menu ne s'exportent pas (la commande le signale, demandez à Claude de reporter le changement) ; une page ajoutée dans WordPress non plus (demandez à Claude de l'ajouter à la démo). Une image ajoutée dans la médiathèque est copiée dans `demo/images/a-integrer` pour que Claude l'intègre (WebP, crédits). Si vous et Claude avez modifié la même ligne, le script met vos modifications à l'abri sur une branche `lou/modifs-…` et vous dit quoi demander à Claude.

Avant de demander une modification à Claude, lancez le script : Claude part toujours de ce qui est sur GitHub.

## Règles à respecter (avant / après, chiffres, marques)

- **Avant / après** : uniquement des photos des propres chantiers du client, sans retouche du résultat (sinon pratique commerciale trompeuse, Code de la consommation, art. L121-2). Accord écrit du propriétaire pour photographier et publier son logement ; pas de visage, de plaque ni d'adresse reconnaissable. Dans la démo, les deux photos viennent de deux salles de bains différentes : la légende le dit.
- **Chiffres clés** (ancienneté, nombre de chantiers, effectif) : vrais et vérifiables, pour la même raison. Dans la démo, ils sont marqués « Chiffres fictifs ».
- **Marques** : en texte seulement. Pas de logo sans accord écrit de la marque (droit des marques), et le mot « partenaire » seulement s'il existe un vrai contrat. Labels (RGE, Qualibat…) : seulement si l'entreprise les détient, avec un justificatif.
- **Photo ancienne ou d'archives** : citer la source et vérifier les droits (archives municipales : demander l'autorisation de réutilisation).

## Carte de zone avec un vrai fond

Le bloc « Carte de zone » peut afficher les vrais contours des communes (attribut `fond`). Le fond est un SVG statique, propre à chaque site, rangé dans `wp-content/uploads/socle-cartes/<nom>.svg` : aucun service externe.

Pour le fabriquer, télécharger le fichier GeoJSON des communes du département (données IGN Admin Express, licence ouverte Etalab, par exemple depuis le dépôt `gregoiredavid/france-geojson`), puis :

```
studio wp --path "$env:USERPROFILE\Studio\<site>" socle carte communes-29-finistere.geojson --nom=brest --centre="48.3904;-4.4861" --rayon=20 --libelles="Rade de Brest;48.318;-4.50"
```

La démo embarque déjà le fond `brest` (`plugins/socle-fonctions/demo/cartes/`), copié par `socle remplir-demo`. La source est citée sous la carte.

## Tests

Tests Playwright : le plus simple est `.\scripts\tester-demo.ps1 -Demo feuillance` (ou `-Demo cuivrance`), qui lit l'adresse du site Studio, vérifie qu'il répond, puis lance `npm test` dessus. `npm test` seul vise `SOCLE_URL`, sinon `http://localhost:8881` (le site plombier). Avant tout, une vérification unique arrête la série en 20 secondes au plus, avec un message clair, si le site ne répond pas. Elle repère aussi la démo installée et ne lance que ses tests (les autres sont « skipped »). Cuivrance : 72 tests (36 par format, mobile et ordinateur) : pages, titres, accessibilité automatique (axe, niveau AA), liens, descriptions, carte, réalisations, photos créditées, avant / après (souris, clavier, sans JavaScript), chiffres et marques signalés, barre mobile, formulaire (erreurs, anti-spam, envoi). Feuillance : 65 tests (pages, plan de jardin, accessibilité AA, liens, menu, polices locales, photos créditées, mentions fictives, carte à 25 km, grand appel, formulaire). ATENUMIS : 57 tests (pages, quatre métiers en couleur, accessibilité AA, liens, menu, polices locales sans requête externe, aucun téléphone, pas de mode démo, mentions légales, captures légendées, formulaire en mode services). Chaque passage enregistre 2 demandes « Test automatique » dans le site (à supprimer de temps en temps dans « Demandes »).

## Ce qui reste à faire

Test d'autonomie, mise en ligne de la démo (préproduction protégée), e-mails vérifiés hors spam chez l'hébergeur.
