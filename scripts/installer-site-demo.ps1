# Branche le theme et l'extension du depot sur un site WordPress Studio,
# puis remplit la fiche de demonstration.
#
# Utilisation (PowerShell, depuis le dossier du depot) :
#   .\scripts\installer-site-demo.ps1
#   .\scripts\installer-site-demo.ps1 -Site "$env:USERPROFILE\Studio\demo-plombier"
#   .\scripts\installer-site-demo.ps1 -Copie   # copie au lieu de lien, si le lien ne marche pas
#   .\scripts\installer-site-demo.ps1 -Demo feuillance   # demo paysagiste, site Studio "demo-paysagiste"
#   .\scripts\installer-site-demo.ps1 -Demo atenumis     # site de l'atelier, site Studio "atenumis"
#
# Prerequis : le site existe deja dans Studio, et la commande "studio" fonctionne.

param(
    [ValidateSet('cuivrance', 'feuillance', 'atenumis')]
    [string]$Demo = 'cuivrance',
    [string]$Site = '',
    [switch]$Copie
)

# Un site Studio par demo : demo-plombier (Cuivrance), demo-paysagiste (Feuillance), atenumis (site de l'atelier).
if (-not $Site) {
    $Dossier = switch ($Demo) { 'feuillance' { 'demo-paysagiste' } 'atenumis' { 'atenumis' } default { 'demo-plombier' } }
    $Site = "$env:USERPROFILE\Studio\$Dossier"
}

$ErrorActionPreference = 'Stop'
$Depot = Split-Path -Parent $PSScriptRoot

if (-not (Test-Path "$Site\wp-content")) {
    throw "Site Studio introuvable : $Site (creez-le d'abord dans Studio)."
}

$Liens = @(
    @{ Source = "$Depot\themes\socle";            Cible = "$Site\wp-content\themes\socle" },
    @{ Source = "$Depot\plugins\socle-fonctions"; Cible = "$Site\wp-content\plugins\socle-fonctions" }
)

foreach ($l in $Liens) {
    if (Test-Path $l.Cible) {
        $item = Get-Item $l.Cible -Force
        if ($item.LinkType) { $item.Delete() } else { Remove-Item $l.Cible -Recurse -Force }
    }
    if ($Copie) {
        robocopy $l.Source $l.Cible /MIR /NFL /NDL /NJH /NJS | Out-Null
        Write-Host "Copie : $($l.Cible)"
    } else {
        New-Item -ItemType Junction -Path $l.Cible -Target $l.Source | Out-Null
        Write-Host "Lien  : $($l.Cible) -> $($l.Source)"
    }
}

# Site en francais (Studio cree les sites en anglais) : les tests verifient lang="fr".
studio wp --path $Site language core install fr_FR --activate
studio wp --path $Site theme activate socle
studio wp --path $Site plugin activate socle-fonctions
# Site en francais (les tests verifient lang="fr-FR"). Sans effet si c'est deja fait.
studio wp --path $Site language core install fr_FR --activate
studio wp --path $Site socle remplir-demo --demo=$Demo
studio wp --path $Site rewrite structure '/%postname%/'

Write-Host ""
Write-Host "Termine. Verifiez le site dans Studio, puis lancez : .\scripts\tester-demo.ps1 -Demo $Demo"
