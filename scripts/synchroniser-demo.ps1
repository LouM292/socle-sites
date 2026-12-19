# Synchronise le site de demo et le depot GitHub, dans les deux sens.
#
# 1. Enregistre dans le depot ce que vous avez modifie dans WordPress
#    (pages, styles, en-tete, pied de page) : commande "socle exporter-demo".
# 2. Cree un commit avec ces modifications.
# 3. Recupere les modifications de Claude (git pull) et envoie les votres (git push).
# 4. Recharge le site de demo avec le resultat (commande "socle remplir-demo").
#
# Utilisation (PowerShell, depuis le dossier du depot) :
#   .\scripts\synchroniser-demo.ps1
#   .\scripts\synchroniser-demo.ps1 -Message "Accueil : nouveau titre"
#   .\scripts\synchroniser-demo.ps1 -Site "$env:USERPROFILE\Studio\demo-paysagiste"   # demo Feuillance
#
# En cas de conflit (vous et Claude avez modifie la meme ligne), rien n'est perdu :
# vos modifications partent sur une branche "lou/modifs-..." et le script vous dit quoi demander a Claude.

param(
    [string]$Site = "$env:USERPROFILE\Studio\demo-plombier",
    [string]$Message = ""
)

$ErrorActionPreference = 'Continue'
$Depot = Split-Path -Parent $PSScriptRoot
Set-Location $Depot

function Etape($texte) { Write-Host ""; Write-Host "== $texte" -ForegroundColor Cyan }
function Arret($texte) { Write-Host ""; Write-Host $texte -ForegroundColor Red; exit 1 }

if (-not (Test-Path "$Site\wp-content")) {
    Arret "Site Studio introuvable : $Site"
}
$branche = (git rev-parse --abbrev-ref HEAD).Trim()
if ($branche -ne 'main') {
    Arret "Le depot est sur la branche '$branche'. Revenez sur main avec : git switch main"
}

Etape "1/4 Export des modifications faites dans WordPress"
studio wp --path $Site socle exporter-demo
if ($LASTEXITCODE -ne 0) { Arret "L'export a echoue : copiez le message ci-dessus a Claude." }

Etape "2/4 Enregistrement (commit)"
git add -A
git diff --cached --quiet
if ($LASTEXITCODE -ne 0) {
    if (-not $Message) { $Message = "Demo : modifications faites dans WordPress" }
    git commit -q -m $Message
    if ($LASTEXITCODE -ne 0) { Arret "Le commit a echoue : copiez le message ci-dessus a Claude." }
    Write-Host "Commit cree : $Message"
} else {
    Write-Host "Aucune modification de votre cote."
}

Etape "3/4 Echange avec GitHub (pull puis push)"
git pull -q --no-rebase --no-edit origin main
if ($LASTEXITCODE -ne 0) {
    git merge --abort 2>$null
    $secours = "lou/modifs-" + (Get-Date -Format "yyyyMMdd-HHmm")
    git push -q origin "HEAD:$secours"
    git reset -q --hard origin/main
    studio wp --path $Site socle remplir-demo --ecraser
    Arret ("Conflit avec les modifications de Claude. Vos modifications sont en securite sur GitHub, " +
        "branche '$secours'. Dites a Claude : 'reporte la branche $secours sur main'. " +
        "Le site affiche pour l'instant la version de GitHub.")
}
git push -q origin main
if ($LASTEXITCODE -ne 0) { Arret "L'envoi vers GitHub a echoue : copiez le message ci-dessus a Claude." }

Etape "4/4 Mise a jour du site de demo"
studio wp --path $Site socle remplir-demo
if ($LASTEXITCODE -ne 0) { Arret "Le remplissage a echoue : copiez le message ci-dessus a Claude." }

Write-Host ""
Write-Host "Termine : le site, votre ordinateur et GitHub sont a jour." -ForegroundColor Green
Write-Host "Si Claude a ajoute des outils de test, lancez aussi : npm install"
