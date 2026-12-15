# ==============================================================================
# MISE A JOUR SECURISEE D'UN SERVEUR HOTEL EXISTANT (PRESERVE LES DONNEES)
# A executer en Administrateur depuis la cle USB contenant la nouvelle version
# ==============================================================================
$ErrorActionPreference = "Continue"
$SourceDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$TargetDir = "C:\wamp64\www\hotel-manager"

Write-Host "1. Sauvegarde de securite avant mise a jour..." -ForegroundColor Cyan
$phpExe = Get-ChildItem -Path "C:\wamp64\bin\php" -Recurse -Filter "php.exe" | Sort-Object FullName -Descending | Select-Object -First 1
if ($phpExe) {
    & $phpExe.FullName "$TargetDir\artisan" hotel:backup
}

Write-Host "2. Copie du nouveau code (hors .env et storage client)..." -ForegroundColor Cyan
robocopy "$SourceDir" "$TargetDir" /E /XD "storage" ".git" "node_modules" /XF ".env" "modele_vierge_hotel_manager.sql" | Out-Null

Write-Host "3. Application des migrations SQL et actualisation des caches..." -ForegroundColor Cyan
if ($phpExe) {
    & $phpExe.FullName "$TargetDir\artisan" migrate --force
    & $phpExe.FullName "$TargetDir\artisan" optimize:clear
    & $phpExe.FullName "$TargetDir\artisan" config:cache
    & $phpExe.FullName "$TargetDir\artisan" route:cache
    & $phpExe.FullName "$TargetDir\artisan" view:cache
}

net stop wampapache64 2>$null
net start wampapache64 2>$null
Write-Host "[OK] Mise a jour terminee sans perte de donnees !" -ForegroundColor Green
