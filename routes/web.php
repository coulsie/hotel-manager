<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\EventInquiryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminSecurityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ConferenceSpaceController;
use App\Http\Controllers\CrmController;
use App\Http\Controllers\CustomerCommunicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectronicPaymentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExtraServiceController;
use App\Http\Controllers\GuestPortalController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PublicBookingController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TicketScanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Generator;
use App\Http\Controllers\DocumentShareController;
use App\Http\Controllers\PasswordSecurityController;
use App\Http\Controllers\PayrollController;

// ==========================================================================
// 0. AUTHENTIFICATION (Accès public)
// ==========================================================================
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.process');
    Route::post('/logout', 'logout')->name('logout');
});

// 2. Mot de passe oublié (accessible sans être connecté, juste après le groupe AuthController)
Route::get('/mot-de-passe-oublie', [PasswordSecurityController::class, 'showForgotForm'])->name('password.forgot.form');
Route::post('/mot-de-passe-oublie', [PasswordSecurityController::class, 'resetForgottenPassword'])->name('password.forgot.update');

// ==========================================================================
// 1. SECTEUR SÉCURISÉ (Authentification requise + Changement 1er mot de passe)
// ==========================================================================
Route::middleware(['auth', 'force.password'])->group(function () {

    // Modification du mot de passe (1ère connexion ou profil agent)
    Route::get('/mon-mot-de-passe', [PasswordSecurityController::class, 'showChangeForm'])->name('password.change.form');
    Route::post('/mon-mot-de-passe', [PasswordSecurityController::class, 'updateOwnPassword'])->name('password.change.update');

    // Paramètres de l'établissement, FNE (DGI) & Sauvegardes
    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::match(['post', 'put'], '/settings/sync-rates', [\App\Http\Controllers\SettingController::class, 'syncRates'])
    ->name('settings.sync_rates');


    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-fne', [SettingController::class, 'testFne'])->name('settings.test-fne');
    Route::get('/settings/backup/download', [SettingController::class, 'downloadBackup'])->name('settings.backup.download');
    Route::get('/settings/wifi-assistant', [SettingController::class, 'downloadWifiAssistant'])->name('settings.wifi-assistant');

    // Accueil / Tableau de bord
    // ... (tout le reste de vos routes existantes reste intact jusqu'au }); final)

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Réception : Arrivées, Chambres & IoT
    Route::controller(RoomController::class)->group(function () {
        Route::middleware('permission:gerer_checkin')->prefix('checkin')->name('checkin.')->group(function () {
            Route::get('/', 'showCheckinForm')->name('form');
            Route::post('/', 'processCheckin')->name('save');
        });

        Route::middleware('permission:voir_chambres')->prefix('rooms')->name('rooms.')->group(function () {
            Route::get('/status', 'statusGrid')->name('status');
            Route::post('/{room}/checkout', 'earlyCheckout')->name('checkout');
            Route::post('/{room}/extend', 'extendStay')->name('extend');
            Route::post('/{room}/move', 'moveRoom')->name('move');
        });

        Route::middleware('permission:voir_iot')->get('/iot/access-logs', 'accessLogsIndex')->name('iot.logs.index');
    });

    // Restauration & Commandes
    Route::middleware('permission:gerer_restauration')->prefix('orders')->name('orders.')->controller(OrderController::class)->group(function () {
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{order}/receipt', 'showReceipt')->name('receipt');
    });

    // Services Annexes : Pressing & Lavage Auto
    Route::middleware('permission:gerer_services')->prefix('services')->name('services.')->controller(ExtraServiceController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');

        Route::prefix('catalog')->name('catalog.')->group(function () {
            Route::post('/', 'storeCatalog')->name('store');
            Route::put('/{catalog}', 'updateCatalog')->name('update');
            Route::delete('/{catalog}', 'destroyCatalog')->name('destroy');
        });

        Route::post('/{service}/ready', 'markReady')->name('ready');
        Route::post('/{service}/pay', 'payExternal')->name('pay');
    });

    // Billetterie Comptoir (Front-Desk)
    Route::middleware('permission:gerer_billetterie')->prefix('bookings/shows')->name('bookings.shows.')->controller(ShowController::class)->group(function () {
        Route::get('/', 'showBookingForm')->name('form');
        Route::post('/', 'processShowBooking')->name('save');
    });

    // Contrôle d'accès / Scan des billets
    Route::get('/tickets/scanner', [TicketScanController::class, 'index'])->name('tickets.scanner');
    Route::post('/tickets/verify', [TicketScanController::class, 'verify'])->name('tickets.verify');

    // Comptabilité, Facturation, FNE & Grand Livre
    Route::prefix('billing')->name('billing.')->controller(BillingController::class)->group(function () {
        // Encours & règlements
        Route::middleware('permission:gerer_encours')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/room/{room}', 'showRoomInvoice')->name('room');
            Route::post('/room/{room}', 'storeRoomPayment')->name('room.pay');
            Route::post('/room/{room}/checkout', 'checkoutRoom')->name('room.checkout');
            Route::post('/restaurant/{order}', 'storeRestaurantPayment')->name('restaurant.pay');
            Route::post('/activity/{id}/pay', 'payActivity')->name('activity.pay');
            Route::post('/show-booking/{id}/pay', 'payShowBooking')->name('show_booking.pay');

            // Actions FNE (Certification, Avoir, Génération à la demande depuis un reçu)
            Route::post('/{invoice}/certify', 'certify')->name('certify');
            Route::post('/{invoice}/credit-note', 'createCreditNote')->name('credit-note');
            Route::post('/receipt/{billingId}/fne', 'generateFneFromBilling')->name('receipt.fne');
        });

        // Grand Livre & Export
        Route::middleware('permission:voir_grand_livre')->group(function () {
            Route::get('/payments', 'paymentsHistory')->name('payments');
            Route::get('/payments/export', 'exportPaymentsCsv')->name('payments.export');
        });

        // Suppression de reçu réservée à l'administrateur
        Route::middleware('role:admin')->delete('/payments/{id}', 'destroyPayment')->name('payments.destroy');

        // Rapport Z (Clôture de caisse) & Déclaration Fiscale Mensuelle DGI
        Route::middleware('permission:voir_rapport_z')->group(function () {
            Route::get('/daily-close', 'dailyCloseReport')->name('daily.close');
            Route::get('/tax-report', 'taxReport')->name('tax.report');
            Route::get('/tax-report/export', 'exportTaxReportCsv')->name('tax.report.export');
        });


        // Impression de reçu & PDF Facture Normalisée FNE
        Route::get('/{id}/print', 'printReceipt')->name('print');
        Route::get('/{invoice}/pdf', 'downloadPdf')->name('pdf');
    });

    // Paiement électronique temps réel (Staff caisse)
    Route::post('/ebanking/initiate', [ElectronicPaymentController::class, 'initiate'])->name('ebanking.initiate');
    Route::get('/ebanking/status/{transactionId}', [ElectronicPaymentController::class, 'checkStatus'])->name('ebanking.status');

    // Administration Centralisée (Sécurisée par permission configurer_salles)
    Route::middleware('permission:configurer_salles')->prefix('admin')->name('admin.')->group(function () {
        // Gestion des Chambres
        Route::prefix('rooms')->name('rooms.')->controller(RoomController::class)->group(function () {
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::put('/{room}', 'update')->name('update');
            Route::delete('/{room}', 'destroy')->name('destroy');
        });

        // Gestion de la Carte / Menu Restauration & Fiches Techniques
        Route::prefix('menu')->name('menu.')->controller(OrderController::class)->group(function () {
            Route::get('/create', 'createMenuItem')->name('create');
            Route::post('/', 'storeMenuItem')->name('store');
            Route::put('/{menuItem}', 'updateMenuItem')->name('update');
            Route::post('/{menuItem}/recipe', 'syncRecipe')->name('recipe');
            Route::delete('/{menuItem}', 'destroyMenuItem')->name('destroy');
        });


        // Infrastructures des Salles
        Route::prefix('shows')->name('shows.')->controller(ShowController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
        });

        // Programmation des Spectacles & Rapports des ventes
        Route::prefix('events')->name('events.')->controller(EventController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::get('/{id}/sales', 'salesDashboard')->name('sales');
        });

        // Purge & archivage manuel des concerts passés et tickets expirés
        Route::post('/events/cleanup', [\App\Http\Controllers\ShowController::class, 'cleanupExpired'])
            ->name('events.cleanup');

        // Gestion des Utilisateurs & Habilitations
        Route::prefix('users')->name('users.')->controller(UserController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::post('/{id}/reset-password', 'resetPassword')->name('reset.password');
            Route::post('/roles/{role}/permissions', 'updateRolePermissions')->name('roles.permissions');
        });

               // Sauvegarde de la base de données (Admin uniquement)
        Route::middleware('role:admin')->get('/backup/download', [BackupController::class, 'downloadSql'])->name('backup.download');

        // Sécurité, Audit & Rôles avancés
        Route::get('/security', [AdminSecurityController::class, 'index'])->name('security.index');
        Route::post('/security/users', [AdminSecurityController::class, 'storeUser'])->name('security.user.store');
        Route::post('/security/users/{user}/role', [AdminSecurityController::class, 'updateUserRole'])->name('security.user.role');
        Route::post('/security/roles/{role}/permissions', [AdminSecurityController::class, 'updateRolePermissions'])->name('security.role.permissions');
        Route::get('/audit-logs', [AdminSecurityController::class, 'auditLogs'])->name('audit.logs');

        // Rappels & Communications Clients
        Route::get('/reminders', [CustomerCommunicationController::class, 'reminders'])->name('reminders.index');
        Route::post('/reminders/{id}/sent', [CustomerCommunicationController::class, 'markReminderSent'])->name('reminders.sent');
    });

    // 8. Réservations Futures, Rack Hôtelier & Fichier Clients
    Route::prefix('reservations')->name('reservations.')->controller(ReservationController::class)->group(function () {
        Route::middleware('permission:voir_rack')->get('/rack', 'rack')->name('rack');

        Route::middleware('permission:gerer_checkin')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{reservation}', 'update')->name('update');
            Route::delete('/{reservation}', 'destroy')->name('destroy');
            Route::post('/{reservation}/checkin', 'convertToCheckin')->name('checkin');
            Route::post('/{reservation}/cancel', 'cancel')->name('cancel');
            Route::get('/{reservation}/police-form', 'policeForm')->name('police');
        });
    });

    // 9. Gouvernance, Planning Hebdomadaire & Audit Ménage
    Route::middleware('permission:gerer_menage')->prefix('housekeeping')->name('housekeeping.')->controller(HousekeepingController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/report', 'report')->name('report');
        Route::post('/agents', 'storeAgent')->name('agents.store');
        Route::post('/assign', 'assignRoom')->name('assign');
        Route::post('/assign-week', 'assignWeek')->name('assign.week');
        Route::post('/{room}/clean', 'markAsClean')->name('clean');
        Route::post('/{room}/daily-clean', 'markDailyClean')->name('daily.clean');
        Route::post('/{room}/undo-daily-clean', 'undoDailyClean')->name('undo.daily.clean');
        Route::post('/{room}/incident', 'reportIncident')->name('incident');
        Route::post('/{room}/resolve-maintenance', 'resolveMaintenance')->name('resolve.maintenance');
    });

    // 10. Activités & Services Annexes (Piscine, Spa, Navette, Boutique)
    Route::middleware('permission:gerer_activites')->prefix('activities')->name('activities.')->controller(ActivityController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/catalog', 'storeCatalog')->name('catalog.store');
        Route::put('/catalog/{id}', 'updateCatalog')->name('catalog.update');
        Route::delete('/catalog/{id}', 'destroyCatalog')->name('catalog.destroy');
        Route::post('/book', 'storeBooking')->name('book');
        Route::post('/{id}/pay', 'markAsPaid')->name('pay');
    });

    // 11. Dépenses & Petite Caisse (Sorties de fonds)
    Route::middleware('permission:gerer_depenses')->prefix('expenses')->name('expenses.')->controller(ExpenseController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });

    // 12. Gestion des Stocks & Économat
    Route::middleware('permission:gerer_stock')->prefix('stock')->name('stock.')->controller(StockController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/items', 'storeItem')->name('items.store');
        Route::post('/movements', 'storeMovement')->name('movements.store');
    });

    // 13. Gestion des QR Codes & Demandes Clients en Chambre
    Route::middleware('permission:voir_chambres')->prefix('room-directory')->name('room.directory.')->controller(GuestPortalController::class)->group(function () {
        Route::get('/qrcodes', 'qrCodesIndex')->name('qrcodes');
        Route::post('/requests/{id}/complete', 'completeRequest')->name('complete');
    });

    // 14. Fichier Clients CRM, Fidélité VIP & Comptes Entreprises
    Route::middleware('permission:gerer_crm')->prefix('crm')->name('crm.')->controller(CrmController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/companies', 'storeCompany')->name('companies.store');
        Route::put('/customers/{id}', 'updateCustomer')->name('customers.update');
        Route::get('/companies/{id}/statement', 'companyStatement')->name('companies.statement');
    });

    // 14b. Gestion des Commissions & Apporteurs d'Affaires (Agences, Guides, Chauffeurs, Rabatteurs)
    // 14b. Gestion des Commissions & Apporteurs d'Affaires (Agences, Guides, Rabatteurs)
    Route::prefix('referrals')->name('referrals.')->controller(\App\Http\Controllers\ReferralController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/referrers', 'storeReferrer')->name('referrers.store');
        Route::post('/commissions', 'storeCommission')->name('commissions.store');
        Route::post('/commissions/{id}/pay', 'payCommission')->name('commissions.pay');
        Route::post('/referrers/{id}/pay-monthly', 'payMonthlyBatch')->name('referrers.pay_monthly');
        Route::post('/commissions/{id}/cancel', 'cancelCommission')->name('commissions.cancel');
    });

    // 14c. Facturation Mensuelle Entreprises / Corporates (B2B)
    Route::prefix('companies')->name('companies.')->controller(\App\Http\Controllers\CompanyController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::post('/{id}/settle-monthly', 'settleMonthlyStatement')->name('settle_monthly');
        Route::get('/{id}/statement', 'printStatement')->name('statement');
    });

    // 14d. Gestion RH, Annuaire Personnel, Avances & Bulletins de Paie
    Route::prefix('hr/payroll')->name('hr.payroll.')->controller(\App\Http\Controllers\PayrollController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/employees', 'storeEmployee')->name('employees.store');
        Route::post('/tax-settings', 'updateTaxSettings')->name('tax_settings.update');
        Route::put('/employees/{id}', 'updateEmployee')->name('employees.update');
        Route::post('/advances', 'storeAdvance')->name('advances.store');
        Route::post('/pay/{employeeId}', 'paySalary')->name('pay');
        Route::get('/payslip/{id}', 'printPayslip')->name('payslip');
    });

        // 14e. Livre de Police Réglementaire & Fiches Voyageurs
    Route::get('/police-register', [\App\Http\Controllers\PoliceRegisterController::class, 'index'])
        ->name('police.register');

    // 14f. Tarification Dynamique (Yield Management)
       // Tarification Dynamique & Yield Management
    Route::prefix('pricing/yield')->name('pricing.yield.')->controller(\App\Http\Controllers\YieldPricingController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::patch('/{id}/toggle', 'toggle')->name('toggle');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });

    // 14g Objets Trouvés & Consigne Bagages
    Route::prefix('concierge/lost-found')->name('concierge.lost_found.')->controller(\App\Http\Controllers\LostAndFoundController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::post('/{id}/return', 'markReturned')->name('return');
        Route::get('/{id}/ticket', 'printTicket')->name('ticket');
    });

    // 14h Portail Public de Pré-Check-in Digital & Scan OCR CNI/Passeport
    Route::get('/reservations/{id}/send-pre-checkin', [\App\Http\Controllers\PreCheckinController::class, 'sendWhatsAppLink'])
        ->name('reservations.send_pre_checkin');



    // 14i Gestion Énergétique Intelligente (IoT Climatisation & Éclairage)
    Route::prefix('iot/energy')->name('iot.energy.')->controller(\App\Http\Controllers\EnergyIotController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/rooms/{roomId}', 'updateRoomState')->name('update');
    });

    // 14j Espace Super-Admin (Gestion des Hôtels Cloud, Abonnements Mensuels & Licences Locales Wi-Fi)
    Route::match(['get', 'post'], '/superadmin/leave-impersonate', [\App\Http\Controllers\SuperAdminController::class, 'leaveImpersonate'])
        ->name('superadmin.leave_impersonate');

    Route::get('/superadmin/payments/{payment}/receipt', [\App\Http\Controllers\SuperAdminController::class, 'paymentReceipt'])
        ->name('superadmin.payments.receipt');

     Route::get('/superadmin/payments/{payment}/fne-invoice', [\App\Http\Controllers\SuperAdminController::class, 'fneInvoice'])
    ->name('superadmin.payments.fne_invoice');

    Route::post('/superadmin/fiscal-config', [\App\Http\Controllers\SuperAdminController::class, 'saveFiscalConfig'])
        ->name('superadmin.fiscal.save');
    Route::get('/superadmin/fiscal-export', [\App\Http\Controllers\SuperAdminController::class, 'exportFiscalCsv'])
        ->name('superadmin.fiscal.export');



    Route::prefix('superadmin/hotels')->name('superadmin.hotels.')->controller(\App\Http\Controllers\SuperAdminController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{hotel}', 'show')->name('show');
        Route::put('/{hotel}', 'update')->name('update');
        Route::delete('/{hotel}', 'destroy')->name('destroy');
        Route::post('/{hotel}/toggle', 'toggleStatus')->name('toggle');
        Route::post('/{hotel}/renew', 'renewMonth')->name('renew');
        Route::post('/{hotel}/reset-password', 'resetAdminPassword')->name('reset_password');
        Route::post('/{hotel}/impersonate', 'impersonate')->name('impersonate');
        Route::get('/{hotel}/impersonate', fn (\App\Models\Hotel $hotel) => redirect()->route('superadmin.hotels.show', $hotel));
    });




    // 15. Ressources Humaines : Planning des Quarts, Pointage & Avances
    Route::middleware('permission:gerer_rh')->prefix('hr')->name('hr.')->controller(HrController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/shifts', 'storeShift')->name('shifts.store');
        Route::post('/attendance', 'storeAttendance')->name('attendance.store');
        Route::post('/advances', 'storeAdvance')->name('advances.store');
    });

    // 16. Espaces de Conférence, Séminaires & Coworking
    Route::get('conferences/planning', [ConferenceSpaceController::class, 'planning'])->name('conferences.planning');
    Route::resource('conferences', ConferenceSpaceController::class);
    Route::post('conferences/bookings', [ConferenceSpaceController::class, 'storeBooking'])->name('conferences.bookings.store');
    Route::patch('conferences/bookings/{booking}/status', [ConferenceSpaceController::class, 'updateBookingStatus'])->name('conferences.bookings.status');

    // 17. Générateur de QR Code interne (SVG)
    Route::get('/qr-code', function (\Illuminate\Http\Request $request) {
        $text = (string) $request->query('text', 'https://wave.com');
        $generator = new \SimpleSoftwareIO\QrCode\Generator();
        $svg = $generator->format('svg')->size(160)->margin(1)->generate($text);

        return response($svg, 200, ['Content-Type' => 'image/svg+xml']);
    })->name('qr.generate');

    // 18. Administration de la Galerie Album Hôtel
    Route::prefix('admin/gallery')->name('admin.gallery.')->group(function () {
        Route::get('/', [GalleryController::class, 'index'])->name('index');
        Route::post('/', [GalleryController::class, 'store'])->name('store');
        Route::put('/{id}', [GalleryController::class, 'update'])->name('update');
        Route::delete('/{id}', [GalleryController::class, 'destroy'])->name('destroy');
    });

    // 19. Administration des Demandes de Devis Salles & Événements
    Route::prefix('admin/event-inquiries')->name('admin.inquiries.')->group(function () {
        Route::get('/', [EventInquiryController::class, 'index'])->name('index');
        Route::post('/{id}/quote', [EventInquiryController::class, 'saveQuote'])->name('quote');
        Route::get('/{id}/print', [EventInquiryController::class, 'printQuote'])->name('print');
        Route::post('/{id}/convert', [EventInquiryController::class, 'convertToSpaceBooking'])->name('convert');
        Route::patch('/{id}/status', [EventInquiryController::class, 'updateStatus'])->name('status');
        Route::delete('/{id}', [EventInquiryController::class, 'destroy'])->name('destroy');
    });

    // 20. Contrôle d'accès Billetterie (Scanner QR)
    Route::get('/tickets/scanner', [TicketScanController::class, 'index'])->name('tickets.scanner');
    Route::post('/tickets/verify', [TicketScanController::class, 'verify'])->name('tickets.verify');

    // 21. Paiements Électroniques Automatiques (Initiation & Vérification temps réel)
    Route::post('/ebanking/initiate', [ElectronicPaymentController::class, 'initiate'])->name('ebanking.initiate');
    Route::get('/ebanking/status/{transactionId}', [ElectronicPaymentController::class, 'checkStatus'])->name('ebanking.status');


    // Envoi direct par Email (PDF Facture FNE & Reçu)
    Route::post('/documents/send-email', [\App\Http\Controllers\DocumentShareController::class, 'sendBillingEmail'])
        ->name('documents.send_email');
});


// ==========================================================================
// SECTEUR PUBLIC : PORTAIL CLIENT EN CHAMBRE, VITRINE & WEBHOOKS
// ==========================================================================

// Portail Client en Chambre (Accès public via QR Code)
Route::prefix('room-service')->name('guest.')->controller(GuestPortalController::class)->group(function () {
    Route::get('/chambre/{room}', 'showRoomPortal')->name('portal');
    Route::post('/chambre/{room}/order', 'storeRoomOrder')->name('order');
    Route::post('/chambre/{room}/request', 'storeRoomRequest')->name('request');
});

// Vitrine Publique & Réservation en ligne (sans connexion)
Route::get('/reserver', [PublicBookingController::class, 'index'])->name('public.booking.index');
Route::post('/reserver', [PublicBookingController::class, 'store'])->name('public.booking.store');
Route::get('/reserver/recu/{billing}', [PublicBookingController::class, 'printTicketReceipt'])->name('public.ticket.receipt');

// Suivi & Annulation de réservation par le client
Route::match(['get', 'post'], '/ma-reservation', [PublicBookingController::class, 'manageBooking'])->name('public.booking.manage');
Route::post('/ma-reservation/{id}/annuler', [PublicBookingController::class, 'cancelBooking'])->name('public.booking.cancel');

// Demande de devis Salles Pro & Achat direct de billets en ligne
Route::post('/devis-evenement', [PublicBookingController::class, 'storeEventInquiry'])->name('public.event.store');
Route::post('/reserver-spectacle', [PublicBookingController::class, 'storeEventTicketBooking'])->name('public.event.ticket.store');

// Webhook public appelé par CinetPay / Wave / PayDunya
Route::post('/api/webhooks/payment', [ElectronicPaymentController::class, 'webhook'])
    ->name('ebanking.webhook');

// Simulateur client Sandbox (pour tester le retour temps réel sans clés réelles)
Route::get('/ebanking/demo/{transactionId}', [ElectronicPaymentController::class, 'demoCheckout'])
    ->name('ebanking.demo.checkout');
Route::post('/ebanking/demo/{transactionId}/confirm', [ElectronicPaymentController::class, 'confirmDemoCheckout'])
    ->name('ebanking.demo.confirm');

// Portail Public de Pré-Check-in Digital & Scan OCR CNI/Passeport
Route::get('/pre-checkin/{token}', [\App\Http\Controllers\PreCheckinController::class, 'show'])->name('pre_checkin.show');
Route::post('/pre-checkin/{token}', [\App\Http\Controllers\PreCheckinController::class, 'submit'])->name('pre_checkin.submit');


// API Serveur de Licences (appelée par les serveurs locaux des clients)
Route::post('/api/license/verify', [\App\Http\Controllers\LicenseController::class, 'verifyApi'])
    ->name('api.license.verify');

// Interface Client d'Activation & Synchronisation de Licence
Route::middleware(['auth'])->group(function () {
    Route::get('/licence/activer', [\App\Http\Controllers\LicenseController::class, 'showActivateForm'])
        ->name('license.activate.form');
    Route::post('/licence/activer', [\App\Http\Controllers\LicenseController::class, 'activate'])
        ->name('license.activate.submit');
});


// =========================================================================
// PORTAIL PUBLIC DE SOUSCRIPTION, LICENCES & TÉLÉCHARGEMENT EN LIGNE
// =========================================================================
Route::get('/souscrire', [\App\Http\Controllers\PublicSaasCheckoutController::class, 'showForm'])
    ->name('public.subscribe.form');
Route::post('/souscrire', [\App\Http\Controllers\PublicSaasCheckoutController::class, 'initiate'])
    ->name('public.subscribe.initiate');
Route::get('/souscrire/paiement', [\App\Http\Controllers\PublicSaasCheckoutController::class, 'showSandbox'])
    ->name('public.subscribe.sandbox');
Route::post('/souscrire/valider', [\App\Http\Controllers\PublicSaasCheckoutController::class, 'completePayment'])
    ->name('public.subscribe.complete');
Route::match(['get', 'post'], '/souscrire/callback', [\App\Http\Controllers\PublicSaasCheckoutController::class, 'completePayment'])
    ->name('public.subscribe.callback');

// Téléchargement protégé du package (URL signée temporaire)
Route::get('/download/installer/{hotel}', [\App\Http\Controllers\LicenseDownloadController::class, 'download'])
    ->middleware('signed')
    ->name('license.download.package');

