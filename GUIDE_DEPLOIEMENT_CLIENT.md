# GUIDE DE DEPLOIEMENT CLIENT - HOTEL MANAGER (CLOUD SAAS & LOCAL WI-FI)

## MODE A : Deploiement Cloud SaaS (Abonnement Mensuel / Annuel)
1. Se connecter sur /superadmin/hotels et deployer le nouvel hotel en mode Cloud SaaS.
2. Transmettre au Directeur l'URL, son Email et son Matricule (mot de passe provisoire).
3. Le Directeur configure son logo, NCC/RCCM et TVA dans /settings, puis ses chambres et sa carte.
4. Vitrine publique dediee : https://votre-domaine.ci[ID_HOTEL]
5. Encaisser chaque mois via le bouton "Encaisser" ou bloquer via "Suspendre".

## MODE B : Installation Serveur Local Wi-Fi (Sans Internet)
1. Installer WampServer 64 bits (icone verte) et fixer une IP locale statique sur le PC serveur (ex: 192.168.1.100).
2. Copier le dossier hotel-manager dans C:\wamp64\www\hotel-manager et importer la base SQL vierge dans phpMyAdmin.
3. Ouvrir PowerShell en Administrateur et executer :
   cd C:\wamp64\www\hotel-manager
   Set-ExecutionPolicy Bypass -Scope Process -Force
   .\INSTALLER_SERVEUR_HOTEL.ps1
4. Relever l'Empreinte Serveur affichee sur http://localhost et generer la cle de licence depuis /superadmin/hotels.
5. Scanner les QR Codes dans /settings pour connecter la Reception, le Bar, la Gouvernante et les Scanners en Wi-Fi.

## Commandes de maintenance
- Vider les caches : php artisan optimize:clear
- Sauvegarde manuelle : php artisan hotel:backup
