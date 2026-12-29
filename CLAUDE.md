# Socle des sites vitrines

Dépôt du socle commun : un thème parent « bloc », une extension, des tests.
Chaque site client reçoit une copie figée de ce socle ; aucun site client ne dépend de l'atelier.

## Règles

- Réponds en français. L'utilisateur débute en développement : explique en une phrase ce que fait chaque commande avant de la lancer.
- Ordinateur sous Windows. Utilise PowerShell ou Git Bash ; les chemins des sites Studio sont dans `%USERPROFILE%\Studio\`.
- Le design va dans le thème (`themes/socle`), les fonctions dans l'extension (`plugins/socle-fonctions`). Jamais de logique métier dans le thème.
- Pas de constructeur de pages, pas de dépendance à un service tiers (Google Maps, polices Google, CAPTCHA Google, statistiques).
- Moins de 5 extensions tierces par site. N'en ajoute aucune sans le demander.
- Blocs natifs et compositions (patterns) d'abord. 3 blocs sur mesure au maximum dans tout le socle, rendus côté serveur.
- Préfixe PHP : `socle_`. Domaines de traduction : `socle` (thème) et `socle-fonctions` (extension).
- Les informations de l'entreprise viennent toujours de la fiche « Infos entreprise » via la source de liaison `socle/infos` ; jamais de téléphone ou d'adresse écrits en dur.
- Contenus fictifs : entreprise, avis et réalisations marqués comme fictifs.

## Vérifier avant de dire « c'est fait »

- `npm test` (tests Playwright) contre le site Studio : `$env:SOCLE_URL="http://localhost:8881"; npm test`
  ou, plus simple : `.\scripts\tester-demo.ps1 -Demo cuivrance` / `-Demo feuillance` (trouve l'adresse du site Studio).
- Le site testé doit afficher les erreurs PHP (`WP_DEBUG` et `WP_DEBUG_DISPLAY` à `true`) : sinon le test « aucun message d’erreur PHP » passe sans rien voir. Lire aussi `wp-content/debug.log`.
- `composer lint` (règles WordPress pour le PHP).
- Un commit par changement cohérent, message en français.

## Commandes utiles

- Lister les sites Studio : `studio list`
- WP-CLI sur un site : `studio wp --path "$env:USERPROFILE\Studio\demo-plombier" <commande>`
- Remplir la fiche de démo : `studio wp --path ... socle remplir-demo`
- Brancher le dépôt sur un site : `.\scripts\installer-site-demo.ps1`
- Mettre à jour un site après une PR fusionnée (pull + démarrage + remplir-demo) : `.\scripts\mettre-a-jour.ps1 -Demo atenumis`, ou double-clic sur `Mettre a jour ATENUMIS.cmd`. Donner cette commande à l'utilisateur plutôt que la suite de commandes.
- Mise en ligne : double-clic sur `Preparer la mise en ligne.cmd` (zips du thème et de l'extension), puis Outils > Remplir le site dans le WordPress de l'hébergeur (voir README).
