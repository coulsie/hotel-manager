# ==============================================================================
# INSTALLATEUR AUTOMATIQUE SERVEUR LOCAL WI-FI - HOTEL MANAGER
# A executer en tant qu'Administrateur sur le PC Serveur de l'hotel
# ==============================================================================
$ErrorActionPreference = "Continue"
$ProjectPath = "C:\wamp64\www\hotel-manager"
$PublicPath  = "c:/wamp64/www/hotel-manager/public"

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "  INSTALLATION SERVEUR LOCAL WI-FI - HOTEL MANAGER" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

# 1. Detection automatique d'Apache et configuration du VirtualHost
$vhostsFile = Get-ChildItem -Path "C:\wamp64\bin\apache" -Recurse -Filter "httpd-vhosts.conf" | Select-Object -First 1
if ($vhostsFile) {
    $vhostContent = Get-Content $vhostsFile.FullName -Raw
    if ($vhostContent -notmatch "hotel-manager/public") {
        $block = @"

<VirtualHost *:80>
    ServerName hotel-manager.local
    ServerAlias *
    DocumentRoot "$PublicPath"
    <Directory "$PublicPath/">
        Options +Indexes +Includes +FollowSymLinks +MultiViews
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
"@
        Add-Content -Path $vhostsFile.FullName -Value $block -Encoding UTF8
        Write-Host "[1/4] VirtualHost Apache configure dans $($vhostsFile.FullName)" -ForegroundColor Green
    } else {
        Write-Host "[1/4] VirtualHost Apache deja present." -ForegroundColor Yellow
    }
} else {
    Write-Host "[!] Dossier WampServer Apache introuvable." -ForegroundColor Red
}

# 2. Ouverture du Pare-feu Windows pour le reseau Wi-Fi de l'hotel
netsh advfirewall firewall add rule name="HotelManager HTTP 80" dir=in action=allow protocol=TCP localport=80 | Out-Null
netsh advfirewall firewall add rule name="HotelManager HTTPS 443" dir=in action=allow protocol=TCP localport=443 | Out-Null
Write-Host "[2/4] Pare-feu Windows ouvert sur le reseau local (Ports 80 & 443)." -ForegroundColor Green

# 3. Planification de la sauvegarde quotidienne MySQL a 23h30
$phpExe = Get-ChildItem -Path "C:\wamp64\bin\php" -Recurse -Filter "php.exe" | Sort-Object FullName -Descending | Select-Object -First 1
if ($phpExe) {
    $action  = New-ScheduledTaskAction -Execute $phpExe.FullName -Argument "$ProjectPath\artisan hotel:backup"
    $trigger = New-ScheduledTaskTrigger -Daily -At 23:30
    Register-ScheduledTask -TaskName "HotelManager_Backup_Quotidien" -Action $action -Trigger $trigger -Description "Sauvegarde quotidienne MySQL et fichiers Hotel Manager" -Force | Out-Null
    Write-Host "[3/4] Sauvegarde automatique quotidienne planifiee a 23h30 ($($phpExe.FullName))." -ForegroundColor Green
}

# 4. Optimisation du cache Laravel et redemarrage Apache
if ($phpExe) {
    & $phpExe.FullName "$ProjectPath\artisan" storage:link --force *>$null
    & $phpExe.FullName "$ProjectPath\artisan" config:cache
    & $phpExe.FullName "$ProjectPath\artisan" route:cache
    & $phpExe.FullName "$ProjectPath\artisan" view:cache
}
net stop wampapache64 2>$null
net start wampapache64 2>$null
Write-Host "[4/4] Apache redemarre et caches optimises." -ForegroundColor Green

$ip = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.InterfaceAlias -notmatch "Loopback" -and $_.IPAddress -notlike "169.254.*" } | Select-Object -First 1).IPAddress
Write-Host "`n==========================================================" -ForegroundColor Green
Write-Host "  INSTALLATION TERMINEE AVEC SUCCES !" -ForegroundColor Green
Write-Host "  Adresse Wi-Fi pour les postes/mobiles : http://$ip" -ForegroundColor White
Write-Host "==========================================================" -ForegroundColor Green
