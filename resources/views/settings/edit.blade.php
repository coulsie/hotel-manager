@extends('layouts.app')

@section('title', ($isSuperAdmin ?? false ? 'Configuration Société SaaS & FNE' : 'Paramètres de l\'Établissement & FNE') . ' - ' . ($setting->hotel_name ?? 'Hotel Manager'))

@section('content')
@php
    $isSuperAdmin = auth()->check() && is_null(auth()->user()->hotel_id);
@endphp

<!-- En-tête de la page -->
<div class="p-4 mb-4 rounded-4 text-white shadow-sm d-flex justify-content-between flex-wrap align-items-center gap-3"
     style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 55%, #1d4ed8 100%);">
    <div>
        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2 text-uppercase" style="font-size: 0.7rem;">
            <i class="bi bi-sliders me-1"></i>
            {{ $isSuperAdmin ? 'Configuration Société Éditrice SaaS & Conformité DGI' : 'Configuration Globale & Conformité DGI' }}
        </span>
        <h1 class="h3 fw-bold mb-1">
            <i class="bi bi-gear-fill text-warning me-2"></i>
            {{ $isSuperAdmin ? 'Paramètres de ma Société SaaS & Facturation FNE' : "Paramètres de l'Établissement & FNE" }}
        </h1>
        <p class="text-white-50 small mb-0">
            {{ $isSuperAdmin
                ? 'Configurez la raison sociale, le logo, le NCC/RCCM et la liaison FNE DGI pour vos reçus d\'abonnements SaaS.'
                : 'Personnalisez l\'identité visuelle de votre hôtel, vos paramètres fiscaux (TVA, taxe de séjour) et la liaison API DGI Côte d\'Ivoire.' }}
        </p>
    </div>
    <a href="{{ $isSuperAdmin ? route('superadmin.hotels.index') : route('billing.index') }}" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm">
        <i class="bi bi-arrow-left me-1 text-primary"></i>
        {{ $isSuperAdmin ? 'Retour Tour de Contrôle' : 'Retour Facturation' }}
    </a>
</div>

{{-- Notifications --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i><strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="bi bi-exclamation-octagon-fill me-2 fs-5"></i><strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Veuillez corriger les erreurs suivantes :</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- ===================================================================== -->
    <!-- 1. IDENTITÉ ET COORDONNÉES GÉNÉRALES                                  -->
    <!-- ===================================================================== -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header text-white fw-bold py-3 px-4 d-flex align-items-center justify-content-between"
             style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
            <span>
                <i class="bi bi-building-fill text-warning me-2 fs-5"></i>
                {{ $isSuperAdmin ? '1. Identité & Coordonnées de votre Société Éditrice' : "1. Identité & Coordonnées de l'Établissement" }}
            </span>
            <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3">En-têtes & PDF</span>
        </div>
        <div class="card-body p-4 bg-white">
            <div class="row g-4">
                <!-- Colonne gauche : champs texte -->
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="hotel_name" class="form-label fw-bold small text-uppercase text-primary">
                                {{ $isSuperAdmin ? 'Raison Sociale / Nom de votre Société *' : "Nom de l'établissement *" }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary-subtle text-primary border-primary-subtle"><i class="bi bi-building"></i></span>
                                <input type="text" name="hotel_name" id="hotel_name" class="form-control fw-bold border-primary-subtle"
                                       value="{{ old('hotel_name', $setting->hotel_name) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-bold small text-uppercase text-secondary">Adresse E-mail officielle</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope-fill text-primary"></i></span>
                                <input type="email" name="email" id="email" class="form-control"
                                       value="{{ old('email', $setting->email) }}" placeholder="contact@hotel.ci">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="website" class="form-label fw-bold small text-uppercase text-secondary">Site Web</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-globe2 text-primary"></i></span>
                                <input type="url" name="website" id="website" class="form-control"
                                       value="{{ old('website', $setting->website) }}" placeholder="https://hotel.ci">
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label fw-bold small text-uppercase text-secondary">Adresse géographique</label>
                            <textarea name="address" id="address" rows="2" class="form-control"
                                      placeholder="Plateau, Abidjan, Côte d'Ivoire">{{ old('address', $setting->address) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite : Aperçu en direct du Logo -->
                <div class="col-lg-4">
                    <div class="h-100 p-3 rounded-4 border border-primary-subtle d-flex flex-column align-items-center justify-content-center text-center"
                         style="background-color: #f8fafc;">
                        <label for="logo" class="form-label fw-bold small text-uppercase text-primary mb-2">
                            <i class="bi bi-image me-1"></i>
                            {{ $isSuperAdmin ? 'Logo de votre Société' : "Logo Officiel de l'Hôtel" }}
                        </label>

                        <div class="position-relative mb-3 d-flex align-items-center justify-content-center bg-white rounded-4 border shadow-sm p-2"
                             style="width: 140px; height: 140px;">
                            <img id="logoPreviewImg"
                                 src="{{ $setting->logo_url ?? '' }}"
                                 alt="Aperçu du logo"
                                 class="img-fluid rounded-3 {{ $setting->logo_url ? '' : 'd-none' }}"
                                 style="max-height: 120px; max-width: 120px; object-fit: contain;">

                            <div id="logoPlaceholder" class="text-muted {{ $setting->logo_url ? 'd-none' : '' }}">
                                <i class="bi bi-building-add fs-1 text-primary opacity-50 d-block mb-1"></i>
                                <span class="small">Aucun logo</span>
                            </div>

                            <span id="logoNewBadge" class="badge bg-warning text-dark position-absolute top-0 start-50 translate-middle rounded-pill shadow-sm d-none">
                                Nouvel aperçu
                            </span>
                        </div>

                        <input type="file" name="logo" id="logo" class="form-control form-control-sm mb-2"
                               accept="image/png,image/jpeg,image/webp">

                             {{-- Téléphones dynamiques --}}
                        <div class="col-12 pt-2 border-top">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold small text-uppercase text-secondary mb-0">Numéros de téléphone affichés sur les reçus</label>
                                <button type="button" id="addPhoneBtn" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3">
                                    <i class="bi bi-plus-lg me-1"></i> Ajouter un numéro
                                </button>
                            </div>

                            <div id="phonesContainer" class="vstack gap-2">
                                @php
                                    $phones = old('phones', !empty($setting->phones) ? array_values((array) $setting->phones) : ['']);
                                    if (count($phones) === 0) {
                                        $phones = [''];
                                    }
                                @endphp
                                @foreach($phones as $phone)
                                    <div class="phone-row">
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-telephone-fill text-primary"></i></span>
                                            <input type="text" name="phones[]" class="form-control fw-semibold"
                                                value="{{ $phone }}" placeholder="Ex : +225 07 00 00 00 00 / +225 27 22 00 00 00">
                                            <button type="button" class="btn btn-outline-danger remove-phone-btn" title="Supprimer ce numéro">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const addBtn    = document.getElementById('addPhoneBtn');
                                const container = document.getElementById('phonesContainer');

                                if (addBtn && container) {
                                    addBtn.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        const row = document.createElement('div');
                                        row.className = 'phone-row';
                                        row.innerHTML = `
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="bi bi-telephone-fill text-primary"></i></span>
                                                <input type="text" name="phones[]" class="form-control fw-semibold"
                                                    placeholder="Ex : +225 05 00 00 00 00">
                                                <button type="button" class="btn btn-outline-danger remove-phone-btn" title="Supprimer ce numéro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        `;
                                        container.appendChild(row);
                                        row.querySelector('input')?.focus();
                                    });

                                    container.addEventListener('click', function (e) {
                                        const removeBtn = e.target.closest('.remove-phone-btn');
                                        if (!removeBtn) return;

                                        const rows = container.querySelectorAll('.phone-row');
                                        if (rows.length > 1) {
                                            removeBtn.closest('.phone-row').remove();
                                        } else {
                                            const input = rows[0].querySelector('input');
                                            if (input) input.value = '';
                                        }
                                    });
                                }
                            });
                            </script>

                        </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 2. IDENTIFIANTS FISCAUX, FISCALITÉ & BANQUES (CÔTE D'IVOIRE)          -->
    <!-- ===================================================================== -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header text-white fw-bold py-3 px-4 d-flex align-items-center justify-content-between"
             style="background: linear-gradient(135deg, #065f46 0%, #059669 100%);">
            <span>
                <i class="bi bi-bank2 text-warning me-2 fs-5"></i>
                {{ $isSuperAdmin ? '2. Mentions Légales, TVA & Comptes Bancaires (RIB)' : '2. Mentions Légales, Fiscalité Hôtelière & Comptes Bancaires (RIB)' }}
            </span>
            <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3">DGI & Taxes</span>
        </div>
        <div class="card-body p-4 bg-white">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="ncc" class="form-label fw-bold small text-uppercase text-success">Numéro de Compte Contribuable (NCC)</label>
                    <input type="text" name="ncc" id="ncc" class="form-control fw-bold border-success-subtle"
                           value="{{ old('ncc', $setting->ncc) }}" placeholder="Ex: 1845920 K">
                </div>

                <div class="col-md-6">
                    <label for="rccm" class="form-label fw-bold small text-uppercase text-success">Registre du Commerce (RCCM)</label>
                    <input type="text" name="rccm" id="rccm" class="form-control fw-bold border-success-subtle"
                           value="{{ old('rccm', $setting->rccm) }}" placeholder="Ex: CI-ABJ-2023-B-45890">
                </div>

                <div class="col-md-6">
                    <label for="vat_rate" class="form-label fw-bold small text-uppercase text-secondary">Taux de TVA applicable (%) *</label>
                    <div class="input-group">
                        <input type="number" step="0.01" min="0" max="100" name="vat_rate" id="vat_rate" class="form-control fw-bold"
                               value="{{ old('vat_rate', $setting->vat_rate ?? 18) }}" required>
                        <span class="input-group-text fw-bold bg-success-subtle text-success">%</span>
                    </div>
                    <div class="form-text small">Taux normal en Côte d'Ivoire : 18 % (mettre 0 si exonéré).</div>
                </div>

                <div class="col-12 pt-2 border-top">
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-bold small text-uppercase text-primary">
                            <i class="bi bi-currency-exchange me-1"></i>Taux de Change Guichet (Conversion vers Franc CFA - XOF)
                        </div>
                        <button type="submit" formaction="{{ route('settings.sync_rates') }}" formnovalidate
                                class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3">
                            <i class="bi bi-arrow-repeat me-1"></i> Actualiser taux du marché
                        </button>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="eur_rate" class="form-label fw-bold small text-secondary">1 Euro (€) = F CFA *</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text fw-bold bg-primary-subtle text-primary">EUR €</span>
                                <input type="number" step="0.001" min="1" name="eur_rate" id="eur_rate" class="form-control fw-bold"
                                       value="{{ old('eur_rate', $setting->eur_rate ?? 655.957) }}" required>
                                <span class="input-group-text">F CFA</span>
                            </div>
                            <div class="form-text small">Parité fixe UEMOA : 655,957 F</div>
                        </div>

                        <div class="col-md-4">
                            <label for="usd_rate" class="form-label fw-bold small text-secondary">1 Dollar US ($) = F CFA *</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text fw-bold bg-success-subtle text-success">USD $</span>
                                <input type="number" step="0.001" min="1" name="usd_rate" id="usd_rate" class="form-control fw-bold"
                                       value="{{ old('usd_rate', $setting->usd_rate ?? 610) }}" required>
                                <span class="input-group-text">F CFA</span>
                            </div>
                            <div class="form-text small">Taux indicatif guichet / banque</div>
                        </div>

                        <div class="col-md-4">
                            <label for="gbp_rate" class="form-label fw-bold small text-secondary">1 Livre Sterling (£) = F CFA *</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text fw-bold bg-warning-subtle text-warning-emphasis">GBP £</span>
                                <input type="number" step="0.001" min="1" name="gbp_rate" id="gbp_rate" class="form-control fw-bold"
                                       value="{{ old('gbp_rate', $setting->gbp_rate ?? 770) }}" required>
                                <span class="input-group-text">F CFA</span>
                            </div>
                            <div class="form-text small">Taux indicatif guichet / banque</div>
                        </div>
                    </div>
                </div>



                @unless($isSuperAdmin)
                    <div class="col-md-6">
                        <label for="tourist_tax_per_night" class="form-label fw-bold small text-uppercase text-secondary">Taxe Touristique / Séjour par nuit (FCFA) *</label>
                        <div class="input-group">
                            <input type="number" step="1" min="0" name="tourist_tax_per_night" id="tourist_tax_per_night" class="form-control fw-bold"
                                   value="{{ old('tourist_tax_per_night', $setting->tourist_tax_per_night ?? 0) }}" required>
                            <span class="input-group-text fw-bold bg-success-subtle text-success">FCFA / nuit</span>
                        </div>
                        <div class="form-text small">Montant fixe par nuitée (exonéré de TVA) selon le classement de l'hôtel.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="ticket_retention_days" class="form-label fw-bold small text-uppercase">Archivage & Purge des billets après concert *</label>
                        <select name="ticket_retention_days" id="ticket_retention_days" class="form-select fw-bold">
                            <option value="0" {{ old('ticket_retention_days', $setting->ticket_retention_days ?? 2) == 0 ? 'selected' : '' }}>⚡ Immédiatement (Dès la fin du concert)</option>
                            <option value="2" {{ old('ticket_retention_days', $setting->ticket_retention_days ?? 2) == 2 ? 'selected' : '' }}>🕒 2 jours après le concert (Recommandé)</option>
                            <option value="14" {{ old('ticket_retention_days', $setting->ticket_retention_days ?? 2) == 14 ? 'selected' : '' }}>📅 2 semaines (14 jours) après le concert</option>
                            <option value="30" {{ old('ticket_retention_days', $setting->ticket_retention_days ?? 2) == 30 ? 'selected' : '' }}>🗓️ 1 mois (30 jours) après le concert</option>
                        </select>
                        <div class="form-text small">Archive les concerts passés et libère les tickets expirés tout en conservant les reçus financiers.</div>
                    </div>
                @endunless

                {{-- Comptes bancaires dynamiques --}}
                <div class="col-12 mt-3 pt-2 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold small text-uppercase text-secondary mb-0">Comptes bancaires affichés en pied de facture (RIB / IBAN)</label>
                        <button type="button" id="addBankBtn" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                            <i class="bi bi-plus-lg me-1"></i> Ajouter un compte bancaire
                        </button>
                    </div>
                    <div id="banksContainer" class="vstack gap-2">
                        @php
                            $banks = old('bank_accounts', !empty($setting->bank_accounts) ? $setting->bank_accounts : [['bank' => '', 'iban' => '']]);
                        @endphp
                        @foreach($banks as $index => $account)
                            <div class="row g-2 align-items-center bank-row p-2 rounded-3 border" style="background-color: #f0fdf4;">
                                <div class="col-md-4">
                                    <input type="text" name="bank_accounts[{{ $index }}][bank]" class="form-control form-control-sm fw-semibold"
                                           value="{{ $account['bank'] ?? '' }}" placeholder="Banque (ex: NSIA Banque, SGBCI)">
                                </div>
                                <div class="col-md-7">
                                    <input type="text" name="bank_accounts[{{ $index }}][iban]" class="form-control form-control-sm font-monospace"
                                           value="{{ $account['iban'] ?? '' }}" placeholder="RIB / IBAN (ex: CI93 CI04 2012 ...)">
                                </div>
                                <div class="col-md-1 text-end">
                                                                       <button type="button" class="btn btn-sm btn-outline-danger remove-bank-btn" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
 

    <!-- ===================================================================== -->
    <!-- 3. PARAMÈTRES API FNE (DGI CÔTE D'IVOIRE)                             -->
    <!-- ===================================================================== -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center"
             style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%);">
            <span><i class="bi bi-qr-code-scan text-warning me-2 fs-5"></i>3. Configuration Facture Normalisée Électronique (API FNE - DGI)</span>
            <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" role="switch" id="fne_enabled" name="fne_enabled" value="1"
                       {{ old('fne_enabled', $setting->fne_enabled) ? 'checked' : '' }} style="width: 2.8em; height: 1.4em; cursor: pointer;">
                <label class="form-check-label text-white fw-bold ms-2" for="fne_enabled">Activer FNE</label>
            </div>
        </div>
        <div class="card-body p-4 bg-white">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="fne_mode" class="form-label fw-bold small text-uppercase text-secondary">Environnement d'exécution *</label>
                    <select name="fne_mode" id="fne_mode" class="form-select fw-bold" required>
                        <option value="mock" {{ old('fne_mode', $setting->fne_mode) === 'mock' ? 'selected' : '' }}>🧪 Simulation locale (Mock - Tests internes)</option>
                        <option value="sandbox" {{ old('fne_mode', $setting->fne_mode) === 'sandbox' ? 'selected' : '' }}>🛠️ Homologation DGI (Sandbox)</option>
                        <option value="production" {{ old('fne_mode', $setting->fne_mode) === 'production' ? 'selected' : '' }}>🚀 Production officielle (DGI Réel)</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="fne_point_of_sale" class="form-label fw-bold small text-uppercase text-secondary">Point de vente / Identifiant Caisse *</label>
                    <input type="text" name="fne_point_of_sale" id="fne_point_of_sale" class="form-control fw-bold"
                           value="{{ old('fne_point_of_sale', $setting->fne_point_of_sale) }}" required placeholder="CAISSE-01">
                </div>

                <div class="col-md-6">
                    <label for="fne_api_url" class="form-label fw-bold small text-uppercase text-secondary">URL de l'API FNE (DGI)</label>
                    <input type="url" name="fne_api_url" id="fne_api_url" class="form-control"
                           value="{{ old('fne_api_url', $setting->fne_api_url) }}" placeholder="http://54.247.95.218">
                </div>

                <div class="col-md-6">
                    <label for="fne_api_key" class="form-label fw-bold small text-uppercase text-secondary">
                        Clé API DGI (Bearer Token)
                        @if($setting->fne_api_key)
                            <span class="badge bg-success-subtle text-success border border-success ms-1">Clé enregistrée</span>
                        @endif
                    </label>
                    <input type="password" name="fne_api_key" id="fne_api_key" class="form-control font-monospace"
                           placeholder="{{ $setting->fne_api_key ? '•••••••••••••••••••••••• (laisser vide pour conserver)' : 'Collez votre clé API fournie par la DGI' }}">
                </div>

                <div class="col-12 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div id="testFneResult" class="small">
                        <span class="text-muted"><i class="bi bi-info-circle me-1"></i>Enregistrez vos paramètres avant de lancer un test de liaison DGI.</span>
                    </div>
                    <button type="button" id="testFneBtn" class="btn btn-outline-primary rounded-pill fw-bold px-4">
                        <i class="bi bi-plug-fill me-1"></i> Tester la connexion FNE
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- 4. PASSERELLE DE PAIEMENT ÉLECTRONIQUE (MOBILE MONEY & CARTES)        -->
    <!-- ===================================================================== -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center"
             style="background: linear-gradient(135deg, #0369a1 0%, #0284c7 100%);">
            <span>
                <i class="bi bi-credit-card-2-front-fill text-warning me-2 fs-5"></i>
                4. Paiements Électroniques Automatiques (Mobile Money & Cartes Bancaires)
            </span>
            <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" role="switch" id="payment_gateway_enabled"
                       name="payment_gateway_enabled" value="1"
                       {{ old('payment_gateway_enabled', $setting->payment_gateway_enabled) ? 'checked' : '' }}
                       style="width: 2.8em; height: 1.4em; cursor: pointer;">
                <label class="form-check-label text-white fw-bold ms-2" for="payment_gateway_enabled">Activer E-Banking</label>
            </div>
        </div>

        <div class="card-body p-4 bg-white">
            <div class="alert alert-info border-0 rounded-3 small mb-4 d-flex align-items-start gap-2">
                <i class="bi bi-info-circle-fill fs-5 text-primary mt-1"></i>
                <div>
                    <strong>Détection automatique des règlements :</strong> Une fois votre compte marchand configuré, l'application détecte automatiquement à l'écran lorsqu'un client valide un paiement par <strong>Wave, Orange Money, MTN MoMo, Moov Money ou Carte Visa/Mastercard</strong>.
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="payment_gateway_provider" class="form-label fw-bold small text-uppercase text-primary">Agrégateur de Paiement *</label>
                    <select name="payment_gateway_provider" id="payment_gateway_provider" class="form-select fw-bold" required>
                        <option value="cinetpay" {{ old('payment_gateway_provider', $setting->payment_gateway_provider) === 'cinetpay' ? 'selected' : '' }}>
                            🇨🇮 CinetPay (Wave, Orange, MTN, Moov + Visa/Mastercard)
                        </option>
                        <option value="paydunya" {{ old('payment_gateway_provider', $setting->payment_gateway_provider) === 'paydunya' ? 'selected' : '' }}>
                            💳 PayDunya (Mobile Money + Cartes Bancaires)
                        </option>
                        <option value="wave" {{ old('payment_gateway_provider', $setting->payment_gateway_provider) === 'wave' ? 'selected' : '' }}>
                            🐧 Wave Business API (Wave Direct)
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="payment_gateway_mode" class="form-label fw-bold small text-uppercase text-secondary">Environnement *</label>
                    <select name="payment_gateway_mode" id="payment_gateway_mode" class="form-select fw-bold" required>
                        <option value="sandbox" {{ old('payment_gateway_mode', $setting->payment_gateway_mode) === 'sandbox' ? 'selected' : '' }}>
                            🧪 Mode Test / Sandbox (Simulations sans débit réel)
                        </option>
                        <option value="production" {{ old('payment_gateway_mode', $setting->payment_gateway_mode) === 'production' ? 'selected' : '' }}>
                            🚀 Production Réelle (Encaissements clients)
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="payment_site_id" class="form-label fw-bold small text-uppercase text-secondary">Identifiant Marchand / Site ID</label>
                    <input type="text" name="payment_site_id" id="payment_site_id" class="form-control font-monospace fw-bold"
                           value="{{ old('payment_site_id', $setting->payment_site_id) }}" placeholder="Ex: 5874129">
                </div>

                <div class="col-md-4">
                    <label for="payment_api_key" class="form-label fw-bold small text-uppercase text-secondary">
                        Clé API (API Key)
                        @if($setting->payment_api_key)
                            <span class="badge bg-success-subtle text-success border border-success ms-1">Enregistrée</span>
                        @endif
                    </label>
                    <input type="password" name="payment_api_key" id="payment_api_key" class="form-control font-monospace"
                           placeholder="{{ $setting->payment_api_key ? '•••••••••••••••• (laisser vide pour conserver)' : 'Collez votre API Key' }}">
                </div>

                <div class="col-md-4">
                    <label for="payment_secret_key" class="form-label fw-bold small text-uppercase text-secondary">
                        Clé Secrète / Webhook Secret
                        @if($setting->payment_secret_key)
                            <span class="badge bg-success-subtle text-success border border-success ms-1">Enregistrée</span>
                        @endif
                    </label>
                    <input type="password" name="payment_secret_key" id="payment_secret_key" class="form-control font-monospace"
                           placeholder="{{ $setting->payment_secret_key ? '•••••••••••••••• (laisser vide pour conserver)' : 'Collez votre Secret Key' }}">
                </div>

                              {{-- URL Webhook à copier dans le portail marchand --}}
                <div class="col-12 mt-3 pt-3 border-top">
                    <label class="form-label fw-bold small text-uppercase text-dark mb-1">
                        <i class="bi bi-link-45deg text-primary me-1"></i>URL de Notification (Webhook) à renseigner sur votre compte marchand :
                    </label>
                    <div class="input-group input-group-sm">
                        <input type="text" id="webhookUrlInput" class="form-control font-monospace bg-light text-dark fw-bold"
                               value="{{ url('/api/webhooks/payment') }}" readonly>
                        <button type="button" class="btn btn-outline-primary fw-bold px-3"
                                onclick="navigator.clipboard.writeText(document.getElementById('webhookUrlInput').value); this.innerHTML='<i class=\'bi bi-check-lg\'></i> Copié !';">
                            <i class="bi bi-clipboard me-1"></i> Copier l'URL
                        </button>
                    </div>
                    <div class="form-text small">
                        Copiez cette adresse et collez-la dans la rubrique <strong>URL de notification / Webhook</strong> de votre tableau de bord CinetPay, PayDunya ou Wave Business.
                    </div>
                </div>
            </div>
        </div>
    </div>

    @unless($isSuperAdmin)
        <!-- 5. Accès Smartphones & Tablettes (Wi-Fi de l'Hôtel) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
            <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-wifi me-2"></i>5. Accès Smartphones & Tablettes (Wi-Fi de l'Hôtel)
                </h6>
                <span class="badge bg-white text-primary rounded-pill px-3 fw-bold">
                    IP Serveur : {{ $localIp }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <p class="small text-muted mb-3">
                            Permet aux réceptionnistes, serveurs, gouvernantes et contrôleurs de billets d'accéder à <strong>{{ $setting->hotel_name }}</strong> depuis leur smartphone ou tablette connecté au même Wi-Fi.
                            <br><span class="text-dark fw-semibold"><i class="bi bi-shield-lock text-success me-1"></i>Chaque appareil devra saisir son identifiant et son mot de passe.</span>
                        </p>

                        <div class="mb-2">
                            <label class="form-label small fw-bold mb-1">1. Lien Général (Réception, Restaurant, Ménage)</label>
                            <div class="input-group input-group-sm">
                                <input type="text" id="wifiMobileUrl" class="form-control font-monospace bg-light" value="{{ $mobileUrl }}" readonly>
                                <button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('wifiMobileUrl').value); alert('Lien général copié !');">
                                    <i class="bi bi-clipboard"></i> Copier
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold mb-1">2. Lien Direct Contrôle des Billets (Spectacles)</label>
                            <div class="input-group input-group-sm">
                                <input type="text" id="wifiScannerUrl" class="form-control font-monospace bg-light" value="{{ $scannerUrl }}" readonly>
                                <button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('wifiScannerUrl').value); alert('Lien scanner copié !');">
                                    <i class="bi bi-clipboard"></i> Copier
                                </button>
                            </div>
                        </div>

                        <div class="p-2 px-3 rounded-3 bg-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="small text-muted">
                                <i class="bi bi-info-circle text-primary me-1"></i> Première installation sur ce PC Windows ?
                            </div>
                            <a href="{{ route('settings.wifi-assistant') }}" class="btn btn-sm btn-dark rounded-pill fw-semibold">
                                <i class="bi bi-download text-warning me-1"></i> Télécharger l'assistant Wi-Fi (.bat)
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="row g-2 text-center">
                            <div class="col-6">
                                <div class="p-2 border rounded-3 bg-white shadow-sm">
                                    <img src="{{ route('qr.generate', ['text' => $mobileUrl]) }}" alt="QR Connexion Générale" class="img-fluid mb-1" style="max-height: 120px;">
                                    <div class="fw-bold small">Application Complète</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">Tous services</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 border rounded-3 bg-white shadow-sm">
                                    <img src="{{ route('qr.generate', ['text' => $scannerUrl]) }}" alt="QR Scanner Billets" class="img-fluid mb-1" style="max-height: 120px;">
                                    <div class="fw-bold small">Scanner Billets</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">Entrée spectacle</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Raccourci vers le Paramétrage Fiscal & Social de la Paie (CI) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h6 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-sliders text-primary me-2"></i>Paramètres Fiscaux & Sociaux de la Paie (Côte d'Ivoire)
                    </h6>
                    <p class="small text-muted mb-0">
                        Taux CNPS ({{ $setting->cnps_employee_rate ?? 6.3 }}%), Plafond Retraite ({{ number_format($setting->cnps_ceiling ?? 3375000, 0, ',', ' ') }} F), FDFP ({{ $setting->fdfp_rate ?? 1.2 }}%) et barème progressif ITS.
                    </p>
                </div>
                <a href="{{ route('hr.payroll.index') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                    Configurer les Taux de Paie
                </a>
            </div>
        </div>
    @endunless

    {{-- Section Archivage & Sauvegarde + Enregistrement --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-5">
        @role('admin')
        <a href="{{ route('settings.backup.download') }}" class="btn btn-outline-success btn-lg rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-cloud-arrow-down-fill me-2"></i> Générer & Télécharger Sauvegarde (.ZIP)
        </a>
        @endrole

        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow ms-auto">
            <i class="bi bi-check2-circle me-2"></i> Enregistrer tous les paramètres
        </button>
    </div>
</form>


<script>
document.addEventListener('DOMContentLoaded', function () {
    // 0. Aperçu en direct du logo sélectionné
    const logoInput       = document.getElementById('logo');
    const logoPreviewImg  = document.getElementById('logoPreviewImg');
    const logoPlaceholder = document.getElementById('logoPlaceholder');
    const logoNewBadge    = document.getElementById('logoNewBadge');
    const resetLogoBtn    = document.getElementById('resetLogoBtn');
    const originalLogoSrc = logoPreviewImg ? logoPreviewImg.getAttribute('src') : '';

    if (logoInput) {
        logoInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    logoPreviewImg.src = e.target.result;
                    logoPreviewImg.classList.remove('d-none');
                    logoPlaceholder.classList.add('d-none');
                    logoNewBadge.classList.remove('d-none');
                    resetLogoBtn.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });

        resetLogoBtn.addEventListener('click', function () {
            logoInput.value = '';
            logoNewBadge.classList.add('d-none');
            resetLogoBtn.classList.add('d-none');
            if (originalLogoSrc) {
                logoPreviewImg.src = originalLogoSrc;
            } else {
                logoPreviewImg.src = '';
                logoPreviewImg.classList.add('d-none');
                logoPlaceholder.classList.remove('d-none');
            }
        });
    }

    // 1. Gestion dynamique des numéros de téléphone
    const phonesContainer = document.getElementById('phonesContainer');
    document.getElementById('addPhoneBtn').addEventListener('click', function () {
        const col = document.createElement('div');
        col.className = 'col-md-6 phone-row';
        col.innerHTML = `
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-telephone-fill text-primary"></i></span>
                <input type="text" name="phones[]" class="form-control" placeholder="+225 07 00 00 00 00">
                <button type="button" class="btn btn-outline-danger remove-phone-btn" title="Supprimer">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        phonesContainer.appendChild(col);
    });

    phonesContainer.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-phone-btn');
        if (btn && phonesContainer.querySelectorAll('.phone-row').length > 1) {
            btn.closest('.phone-row').remove();
        }
    });

    // 2. Gestion dynamique des comptes bancaires
    const banksContainer = document.getElementById('banksContainer');
    let bankIndex = banksContainer.querySelectorAll('.bank-row').length;

    document.getElementById('addBankBtn').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center bank-row p-2 rounded-3 border';
        row.style.backgroundColor = '#f0fdf4';
        row.innerHTML = `
            <div class="col-md-4">
                <input type="text" name="bank_accounts[${bankIndex}][bank]" class="form-control form-control-sm fw-semibold"
                       placeholder="Banque (ex: NSIA Banque, SGBCI)">
            </div>
            <div class="col-md-7">
                <input type="text" name="bank_accounts[${bankIndex}][iban]" class="form-control form-control-sm font-monospace"
                       placeholder="RIB / IBAN (ex: CI93 CI04 2012 ...)">
            </div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-bank-btn" title="Retirer">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        banksContainer.appendChild(row);
        bankIndex++;
    });

    banksContainer.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-bank-btn');
        if (btn && banksContainer.querySelectorAll('.bank-row').length > 1) {
            btn.closest('.bank-row').remove();
        }
    });

    // 3. Test AJAX de la connexion FNE
    const testBtn = document.getElementById('testFneBtn');
    const testResult = document.getElementById('testFneResult');

    testBtn.addEventListener('click', function () {
        testBtn.disabled = true;
        testResult.innerHTML = '<span class="badge bg-secondary-subtle text-dark px-3 py-2 rounded-pill"><i class="bi bi-hourglass-split me-1"></i> Test de connexion en cours...</span>';

        fetch('{{ route('settings.test-fne') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                testResult.innerHTML = `<span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> ${data.message}</span>`;
            } else {
                testResult.innerHTML = `<span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i> ${data.message}</span>`;
            }
        })
        .catch(() => {
            testResult.innerHTML = '<span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill">Erreur réseau lors du test.</span>';
        })
        .finally(() => {
            testBtn.disabled = false;
        });
    });
});
</script>
@endsection
