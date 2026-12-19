# Lance les tests automatiques sur le bon site Studio, sans avoir a chercher son adresse.
#
# Utilisation (PowerShell, depuis le dossier du depot) :
#   .\scripts\tester-demo.ps1                     # demo plombier (Cuivrance), site "demo-plombier"
#   .\scripts\tester-demo.ps1 -Demo feuillance    # demo paysagiste, site "demo-paysagiste"
#   .\scripts\tester-demo.ps1 -Demo atenumis      # site de l'atelier, site "atenumis"
#   .\scripts\tester-demo.ps1 -Site "$env:USERPROFILE\Studio\autre-site"
#
# Prerequis : le site est demarre dans Studio (bouton "Start" / "Demarrer").

param(
    [ValidateSet('cuivrance', 'feuillance', 'atenumis')]
    [string]$Demo = 'cuivrance',
    [string]$Site = ''
)

$Depot = Split-Path -Parent $PSScriptRoot
Set-Location $Depot

if (-not $Site) {
    $Dossier = switch ($Demo) { 'feuillance' { 'demo-paysagiste' } 'atenumis' { 'atenumis' } default { 'demo-plombier' } }
    $Site = "$env:USERPROFILE\Studio\$Dossier"
}
if (-not (Test-Path "$Site\wp-content")) {
    Write-Host "Site Studio introuvable : $Site" -ForegroundColor Red
    exit 1
}

# 1. Adresse du site, lue dans WordPress (chaque site Studio a son propre port).
$Adresse = (studio wp --path $Site option get home 2>$null | Where-Object { $_ -match '^https?://' } | Select-Object -Last 1)
if (-not $Adresse) {
    Write-Host "Impossible de lire l'adresse du site. Demarrez-le dans Studio, puis relancez." -ForegroundColor Red
    exit 1
}
$Adresse = $Adresse.Trim().TrimEnd('/')
Write-Host "Site teste : $Adresse"

# 2. Le site repond-il ? (20 secondes maximum)
try {
    Invoke-WebRequest -Uri "$Adresse/" -UseBasicParsing -TimeoutSec 20 | Out-Null
} catch {
    Write-Host "Le site $Adresse ne repond pas. Demarrez-le dans Studio, puis relancez." -ForegroundColor Red
    exit 1
}

# 3. Tests.
$env:SOCLE_URL = $Adresse
npm test
