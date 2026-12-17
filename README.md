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

Jalon de l'étape 2 : le site s'affiche en local et les 10 tests passent.

## Ce qui existe déjà (version 0.1.0)

- Fiche « Infos entreprise » (Réglages > Infos entreprise), modifiable par un compte Éditeur, affichée dans l'en-tête et le pied de page grâce aux liaisons de blocs (`socle/infos`).
- Type de contenu « Réalisation » avec gabarit verrouillé.
- Mode démo : bandeau « Site de démonstration » et exclusion des moteurs de recherche.
- Données structurées « entreprise locale » (type ajustable par le filtre `socle_type_schema`).
- Sécurité : édition de fichiers désactivée, XML-RPC coupé, mises à jour automatiques forcées.
- Deux identités de départ : « Cuivre et encre » (charte complète de la démo : bleu nuit et cuivre, polices Archivo, Source Sans 3 et IBM Plex Mono hébergées dans le thème) et « Clair et net » (couleurs seulement).
- Une section : « Accroche ».

## Ce qui reste à faire (étapes suivantes)

15 à 20 sections, formulaire de devis maison, carte de zone en SVG, pages légales, contenus de démonstration.
