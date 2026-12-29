# Prepare les fichiers a envoyer chez l'hebergeur pour mettre les sites en ligne :
#   mise-en-ligne\socle.zip                      le theme (le meme pour les trois sites)
#   mise-en-ligne\socle-fonctions-atenumis.zip   l'extension pour le site ATENUMIS (avec ses videos)
#   mise-en-ligne\socle-fonctions-demos.zip      l'extension pour les demos Cuivrance et Feuillance (plus legere)
# Chaque zip s'installe dans WordPress : Extensions (ou Apparence > Themes) > Ajouter > Televerser.
#
# Utilisation (PowerShell) : .\scripts\preparer-mise-en-ligne.ps1
# Ou double-cliquez sur "Preparer la mise en ligne.cmd", a la racine du depot.

$Depot = Split-Path -Parent $PSScriptRoot
Set-Location $Depot

function Etape($texte) { Write-Host "`n== $texte" -ForegroundColor Cyan }
function Echec($texte) { Write-Host "`n$texte" -ForegroundColor Red; exit 1 }

Etape "1/3 Recuperation des nouveautes (git pull)"
git pull
if ($LASTEXITCODE -ne 0) {
    Echec "git pull a echoue : verifiez votre connexion, ou demandez a Claude."
}

$Sortie = Join-Path $Depot 'mise-en-ligne'
$Travail = Join-Path $env:TEMP "socle-mise-en-ligne"
Remove-Item $Sortie, $Travail -Recurse -Force -ErrorAction SilentlyContinue
New-Item -ItemType Directory -Path $Sortie, $Travail | Out-Null

# Copie un dossier dans $Travail\<nom>, sans les sous-dossiers donnes, puis le zippe.
function Zipper($source, $nom, $zip, $exclus) {
    $copie = Join-Path $Travail $nom
    Remove-Item $copie -Recurse -Force -ErrorAction SilentlyContinue
    $options = @($source, $copie, '/E', '/NFL', '/NDL', '/NJH', '/NJS', '/NP')
    if ($exclus) { $options += '/XD'; $options += $exclus }
    robocopy @options | Out-Null
    if ($LASTEXITCODE -ge 8) { Echec "Copie impossible : $source" }
    # Zip fait a la main : chemins avec des barres "/", lus correctement par l'hebergeur (Linux).
    Add-Type -AssemblyName System.IO.Compression, System.IO.Compression.FileSystem
    $archive = [System.IO.Compression.ZipFile]::Open((Join-Path $Sortie $zip), 'Create')
    try {
        Get-ChildItem $copie -Recurse -File | ForEach-Object {
            $relatif = $nom + '/' + $_.FullName.Substring($copie.Length + 1).Replace('\', '/')
            [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($archive, $_.FullName, $relatif, 'Optimal') | Out-Null
        }
    } finally {
        $archive.Dispose()
    }
    Remove-Item $copie -Recurse -Force
    $taille = [math]::Round((Get-Item (Join-Path $Sortie $zip)).Length / 1MB, 1)
    Write-Host "   $zip ($taille Mo)"
}

Etape "2/3 Fabrication des fichiers zip"
$Extension = Join-Path $Depot 'plugins\socle-fonctions'
Zipper (Join-Path $Depot 'themes\socle') 'socle' 'socle.zip' $null
Zipper $Extension 'socle-fonctions' 'socle-fonctions-atenumis.zip' @((Join-Path $Extension 'demo\feuillance'))
Zipper $Extension 'socle-fonctions' 'socle-fonctions-demos.zip' @((Join-Path $Extension 'demo\atenumis'))
Remove-Item $Travail -Recurse -Force -ErrorAction SilentlyContinue

Etape "3/3 Ouverture du dossier"
Write-Host "Les fichiers sont dans : $Sortie" -ForegroundColor Green
Start-Process explorer.exe $Sortie
