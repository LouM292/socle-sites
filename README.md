# Socle des sites vitrines

Socle commun des sites vitrines pour TPE : un thème parent « bloc », une extension maison et des tests automatiques.
Nom commercial pas encore choisi : « Socle » est un nom de code, il ne changera pas.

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

## Ce qui existe (version 0.3.0)

- Fiche « Infos entreprise » (Réglages > Infos entreprise), modifiable par un compte Éditeur, affichée partout grâce aux liaisons de blocs (`socle/infos`).
- Formulaire de devis qualifiant (bloc « Formulaire de devis ») : types de demande et précisions réglables, contrôles côté serveur, messages d'erreur accessibles, anti-spam sans service tiers (champ piège, délai minimal, 5 envois par heure), demandes gardées dans le site (menu « Demandes ») et envoyées par e-mail, suppression automatique après 3 ans. Sortie vers un outil externe prévue mais désactivée (option `socle_devis_webhook`, action `socle_demande_enregistree`).
- Carte de zone d'intervention (bloc « Carte de zone ») : dessin SVG calculé à partir des coordonnées des communes, sans Google Maps.
- Avant / après (bloc « Avant / après », 3e et dernier bloc sur mesure) : deux photos comparées avec un curseur natif, utilisable à la souris, au doigt et au clavier ; sans JavaScript, les photos s'affichent côte à côte. Aussi disponible dans le gabarit des réalisations (rien ne s'affiche tant que les deux photos ne sont pas choisies).
- 18 sections (Apparence > Éditeur > Compositions > « Sections du socle ») : accroche, titre de page, prestations, engagements, chiffres clés, réalisations récentes, chantier à la une (avant / après), avis, zone, bandeau devis, étapes, questions fréquentes, présentation, histoire avec photo à badges, marques posées, texte et liste, coordonnées, devis et contact.
- Styles de blocs : « Titre avec filet » (titre souligné d'un trait d'accent), « Pastilles » (liste), pictogrammes maison, équipe, zone, garantie, horloge et clé (classe `socle-icone-<nom>` sur un groupe, une colonne ou un paragraphe).
- Gabarits : page, page sans titre, réalisations (liste et fiche), page 404 utile ; barre « Appeler / Devis » fixe sur mobile.
- Type de contenu « Réalisation » avec gabarit verrouillé.
- SEO de base sans extension : description de page tirée de l'extrait, plan du site nettoyé, données structurées (type réglable, `Plumber` pour la démo).
- Mode démo : bandeau, exclusion des moteurs de recherche, avertissement sur le formulaire.
- Sécurité : édition de fichiers désactivée, XML-RPC coupé, mises à jour automatiques forcées.
- Trois identités : « Ciel et encre » (charte de la démo depuis le 19/12 : bleu ciel #AEC2E3, bleu encre, blanc, touches de cuivre, coins arrondis), « Cuivre et encre » (ancienne charte sombre) et « Clair et net » (couleurs seulement). `socle remplir-demo --identite=cuivre-encre` remet l'ancienne.

## Démo Cuivrance

`studio wp --path "$env:USERPROFILE\Studio\demo-plombier" socle remplir-demo` crée ou réécrit : la fiche, les 8 pages (accueil, prestations, pompe à chaleur, l'entreprise, zone, devis, mentions légales, confidentialité), 7 réalisations illustrées (dont une avec avant / après), le menu et la page d'accueil. Option `--sans-contenus` pour ne toucher qu'à la fiche et à l'identité. Ce qui a été modifié dans WordPress depuis le dernier remplissage est gardé (avertissement dans le terminal) ; `--ecraser` force la réécriture.
Les textes viennent de `plugins/socle-fonctions/demo/pages/*.html`, les photos de `plugins/socle-fonctions/demo/images/` (dossier à retirer des copies livrées aux clients).

Les 10 photos sont des photos libres Pexels (usage commercial autorisé), marquées « Photo d'illustration » avec le nom de l'auteur ; la liste des crédits est dans `demo/images/credits.json` et s'affiche dans les mentions légales. Pour changer une photo : `python scripts/photos-demo.py pexels <nom> <numéro Pexels> "description" "Auteur" <adresse de la page>` (recadre, allège en WebP et met à jour les crédits), puis relancer `socle remplir-demo`, qui remplace l'image dans la médiathèque.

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

68 tests Playwright (34 par format, mobile et ordinateur) : pages, titres, accessibilité automatique (axe, niveau AA), liens, descriptions, carte, réalisations, photos créditées, avant / après (souris, clavier, sans JavaScript), chiffres et marques signalés, barre mobile, formulaire (erreurs, anti-spam, envoi). Chaque passage enregistre 2 demandes « Test automatique » dans le site (à supprimer de temps en temps dans « Demandes »).

## Ce qui reste à faire

Test d'autonomie, mise en ligne de la démo (préproduction protégée), e-mails vérifiés hors spam chez l'hébergeur.
