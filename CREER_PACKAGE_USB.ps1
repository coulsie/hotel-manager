# ==============================================================================
# ASSEMBLEUR DU KIT DE LIVRAISON CLIENT (PRET A COPIER SUR CLE USB)
# ==============================================================================
$SourceDir = "C:\wamp64\www\hotel-manager"
$OutputRoot = "C:\Livraison_Hotel_Manager"
$DestDir = "$OutputRoot\hotel-manager"

Write-Host "1. Regeneration de la base SQL vierge..." -ForegroundColor Cyan
& "$SourceDir\EXPORT_MODELE_VIERGE.ps1"

Write-Host "2. Nettoyage du dossier de livraison precedent..." -ForegroundColor Cyan
if (Test-Path $DestDir) { Remove-Item -Path $DestDir -Recurse -Force }
New-Item -ItemType Directory -Force -Path $DestDir | Out-Null

Write-Host "3. Copie propre des fichiers applicatifs (hors logs, backups, .git, node_modules)..." -ForegroundColor Cyan
robocopy "$SourceDir" "$DestDir" /E /XD ".git" "node_modules" "storage\app\backups" "storage\app\public\logos" "storage\app\public\id-scans" "storage\app\public\archives" "storage\framework\cache\data" "storage\framework\sessions" "storage\framework\views" "storage\logs" /XF "*.log" "*.zip" | Out-Null

# Recreer l'arborescence storage vierge indispensable a Laravel
$storageDirs = @(
    "storage\app\public",
    "storage\app\backups",
    "storage\framework\cache\data",
    "storage\framework\sessions",
    "storage\framework\views",
    "storage\logs"
)
foreach ($d in $storageDirs) {
    New-Item -ItemType Directory -Force -Path "$DestDir\$d" | Out-Null
}

# Preparer un .env.example propre pour le client
Copy-Item "$SourceDir\.env" "$DestDir\.env" -Force

Write-Host "`n==========================================================" -ForegroundColor Green
Write-Host "  KIT DE LIVRAISON PRET !" -ForegroundColor Green
Write-Host "  Dossier a copier sur cle USB : $DestDir" -ForegroundColor White
Write-Host "==========================================================" -ForegroundColor Green
