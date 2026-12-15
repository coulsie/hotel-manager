$phpExe = Get-ChildItem -Path "C:\wamp64\bin\php" -Recurse -Filter "php.exe" | Sort-Object FullName -Descending | Select-Object -First 1
& $phpExe.FullName "C:\wamp64\www\hotel-manager\export_vierge.php"
