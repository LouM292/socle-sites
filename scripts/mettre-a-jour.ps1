# Met a jour un site Studio avec la derniere version du depot, en une seule commande :
#   1. recupere les nouveautes de GitHub (git pull) ;
#   2. demarre le site dans Studio (s'il ne tourne pas deja) ;
#   3. applique l'identite et les textes (socle remplir-demo) ;
#   4. ouvre le site dans le navigateur ;
#   5. lance les tests, si on le demande avec -Tests.
#
# Utilisation (PowerShell) :
#   .\scripts\mettre-a-jour.ps1                       # site de l'atelier ATENUMIS
#   .\scripts\mettre-a-jour.ps1 -Demo feuillance      # demo paysagiste
#   .\scripts\mettre-a-jour.ps1 -Demo cuivrance       # demo plombier
#   .\scripts\mettre-a-jour.ps1 -Tests                # ... et lance les tests a la fin
#   .\scripts\mettre-a-jour.ps1 -Ecraser              # remet aussi les pages modifiees dans l'editeur (modifications perdues)
#
# Ou double-cliquez sur "Mettre a jour ATENUMIS.cmd", a la racine du depot.

param(
    [ValidateSet('cuivrance', 'feuillance', 'atenumis')]
    [string]$Demo = 'atenumis',
    [switch]$Tests,
    [switch]$Ecraser
)

$Depot = Split-Path -Parent $PSScriptRoot
Set-Location $Depot

$Dossier = switch ($Demo) { 'feuillance' { 'demo-paysagiste' } 'atenumis' { 'atenumis' } default { 'demo-plombier' } }
$Site = "$env:USERPROFILE\Studio\$Dossier"

function Etape($texte) { Write-Host "`n== $texte" -ForegroundColor Cyan }
function Echec($texte) { Write-Host "`n$texte" -ForegroundColor Red; exit 1 }

if (-not (Test-Path "$Site\wp-content")) {
    Echec "Site Studio introuvable : $Site. Creez-le dans Studio, puis lancez .\scripts\installer-site-demo.ps1 -Demo $Demo."
}

# 1. Nouveautes de GitHub.
Etape "1/4 Recuperation des nouveautes (git pull)"
git pull
if ($LASTEXITCODE -ne 0) {
    Echec "git pull a echoue. Si vous avez modifie des fichiers du depot, lancez plutot .\scripts\synchroniser-demo.ps1, ou envoyez une capture a Claude."
}

# 2. Site demarre ? Sinon, on le demarre.
Etape "2/4 Demarrage du site $Dossier"
$Adresse = (studio wp --path $Site option get home 2>$null | Where-Object { $_ -match '^https?://' } | Select-Object -Last 1)
$Repond = $false
if ($Adresse) {
    try { Invoke-WebRequest -Uri "$($Adresse.Trim())/" -UseBasicParsing -TimeoutSec 5 | Out-Null; $Repond = $true } catch { }
}
if ($Repond) {
    Write-Host "Le site tourne deja."
} else {
    studio start --path $Site
    $Adresse = (studio wp --path $Site option get home 2>$null | Where-Object { $_ -match '^https?://' } | Select-Object -Last 1)
}
if (-not $Adresse) {
    Echec "Impossible de demarrer le site. Ouvrez Studio, demarrez $Dossier a la main, puis relancez ce script."
}
$Adresse = $Adresse.Trim().TrimEnd('/')

# 3. Identite et textes.
Etape "3/4 Application de l'identite et des textes (remplir-demo)"
$Options = @('socle', 'remplir-demo', "--demo=$Demo")
if ($Ecraser) { $Options += '--ecraser' }
studio wp --path $Site @Options
if ($LASTEXITCODE -ne 0) {
    Echec "remplir-demo a echoue : envoyez une capture de ce message a Claude."
}

# 4. Ouverture dans le navigateur.
Etape "4/4 Ouverture de $Adresse"
Start-Process $Adresse

# 5. Tests, si demandes.
if ($Tests) {
    Etape "Tests automatiques"
    & "$PSScriptRoot\tester-demo.ps1" -Demo $Demo
}

Write-Host "`nTermine : le site $Dossier est a jour." -ForegroundColor Green
