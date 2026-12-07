 @extends('layouts.app')

@section('title', 'Paramètres de l\'Établissement & FNE - Hotel Manager')

@section('content')
<!-- En-tête de la page -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h2 fw-bold text-dark mb-0">
            <i class="bi bi-gear-fill text-primary me-2"></i>Paramètres de l'Établissement & FNE
        </h1>
        <p class="text-muted small mb-0 mt-1">Configurez l'identité de l'hôtel, les mentions légales (DGI Côte d'Ivoire) et la Facture Normalisée Électronique</p>
    </div>
    <a href="{{ route('billing.index') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Retour Facturation
    </a>
</div>

{{-- Notifications --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i><strong>{{ session('success') }}</strong>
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
    <div class="card shadow border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header text-white fw-bold py-3 px-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
            <i class="bi bi-building-fill text-warning me-2 fs-5"></i>1. Identité & Coordonnées de l'Hôtel
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="hotel_name" class="form-label fw-bold small text-uppercase">Nom de l'établissement *</label>
                    <input type="text" name="hotel_name" id="hotel_name" class="form-control"
                           value="{{ old('hotel_name', $setting->hotel_name) }}" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-bold small text-uppercase">Adresse E-mail</label>
                    <input type="email" name="email" id="email" class="form-control"
                           value="{{ old('email', $setting->email) }}" placeholder="contact@hotel.ci">
                </div>

                <div class="col-md-6">
                    <label for="website" class="form-label fw-bold small text-uppercase">Site Web</label>
                    <input type="url" name="website" id="website" class="form-control"
                           value="{{ old('website', $setting->website) }}" placeholder="https://hotel.ci">
                </div>

                <div class="col-md-6">
                    <label for="logo" class="form-label fw-bold small text-uppercase">Logo de l'hôtel (Factures PDF)</label>
                    <div class="d-flex align-items-center gap-3">
                        @if($setting->logo_url)
                            <img src="{{ $setting->logo_url }}" alt="Logo" class="rounded border p-1 bg-light" style="height: 45px; width: 45px; object-fit: contain;">
                        @endif
                        <input type="file" name="logo" id="logo" class="form-control" accept="image/png,image/jpeg,image/webp">
                    </div>
                </div>

                <div class="col-12">
                    <label for="address" class="form-label fw-bold small text-uppercase">Adresse géographique</label>
                    <textarea name="address" id="address" rows="2" class="form-control"
                              placeholder="Cocody Riviera, Abidjan, Côte d'Ivoire">{{ old('address', $setting->address) }}</textarea>
                </div>

                {{-- Téléphones dynamiques --}}
                <div class="col-12 mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold small text-uppercase mb-0">Numéros de téléphone</label>
                        <button type="button" id="addPhoneBtn" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3">
                            <i class="bi bi-plus-lg me-1"></i> Ajouter un numéro
                        </button>
                    </div>
                    <div id="phonesContainer" class="row g-2">
                        @php
                            $phones = old('phones', !empty($setting->phones) ? $setting->phones : ['']);
                        @endphp
                        @foreach($phones as $phone)
                            <div class="col-md-6 phone-row">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-telephone-fill text-primary"></i></span>
                                    <input type="text" name="phones[]" class="form-control" value="{{ $phone }}" placeholder="+225 07 00 00 00 00">
                                    <button type="button" class="btn btn-outline-danger remove-phone-btn" title="Supprimer">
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
    <!-- 2. IDENTIFIANTS FISCAUX ET BANCAIRES (CÔTE D'IVOIRE)                  -->
    <!-- ===================================================================== -->
    <div class="card shadow border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header text-white fw-bold py-3 px-4" style="background: linear-gradient(135deg, #065f46 0%, #059669 100%);">
            <i class="bi bi-bank2 text-warning me-2 fs-5"></i>2. Mentions Légales, Fiscales & Comptes Bancaires (RIB)
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="ncc" class="form-label fw-bold small text-uppercase">Numéro de Compte Contribuable (NCC)</label>
                    <input type="text" name="ncc" id="ncc" class="form-control fw-bold"
                           value="{{ old('ncc', $setting->ncc) }}" placeholder="Ex: 1845920 K">
                </div>

                <div class="col-md-6">
                    <label for="rccm" class="form-label fw-bold small text-uppercase">Registre du Commerce (RCCM)</label>
                    <input type="text" name="rccm" id="rccm" class="form-control fw-bold"
                           value="{{ old('rccm', $setting->rccm) }}" placeholder="Ex: CI-ABJ-2023-B-45890">
                </div>

                <div class="col-md-6">
                    <label for="vat_rate" class="form-label fw-bold small text-uppercase">Taux de TVA applicable (%) *</label>
                    <div class="input-group">
                        <input type="number" step="0.01" min="0" max="100" name="vat_rate" id="vat_rate" class="form-control fw-bold"
                               value="{{ old('vat_rate', $setting->vat_rate ?? 18) }}" required>
                        <span class="input-group-text fw-bold">%</span>
                    </div>
                    <div class="form-text small">Taux normal en Côte d'Ivoire : 18 % (mettre 0 si établissement exonéré).</div>
                </div>

                <div class="col-md-6">
                    <label for="tourist_tax_per_night" class="form-label fw-bold small text-uppercase">Taxe Touristique / Séjour par nuit (FCFA) *</label>
                    <div class="input-group">
                        <input type="number" step="1" min="0" name="tourist_tax_per_night" id="tourist_tax_per_night" class="form-control fw-bold"
                               value="{{ old('tourist_tax_per_night', $setting->tourist_tax_per_night ?? 0) }}" required>
                        <span class="input-group-text fw-bold">FCFA / nuit</span>
                    </div>
                    <div class="form-text small">Montant fixe par nuitée (exonéré de TVA) selon le classement de l'hôtel.</div>
                </div>

                {{-- Comptes bancaires dynamiques --}}
                <div class="col-12 mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold small text-uppercase mb-0">Comptes bancaires affichés en pied de facture (RIB / IBAN)</label>
                        <button type="button" id="addBankBtn" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                            <i class="bi bi-plus-lg me-1"></i> Ajouter un compte bancaire
                        </button>
                    </div>
                    <div id="banksContainer" class="vstack gap-2">
                        @php
                            $banks = old('bank_accounts', !empty($setting->bank_accounts) ? $setting->bank_accounts : [['bank' => '', 'iban' => '']]);
                        @endphp
                        @foreach($banks as $index => $account)
                            <div class="row g-2 align-items-center bank-row bg-light p-2 rounded-3 border">
                                <div class="col-md-4">
                                    <input type="text" name="bank_accounts[{{ $index }}][bank]" class="form-control form-control-sm"
                                           value="{{ $account['bank'] ?? '' }}" placeholder="Banque (ex: NSIA Banque, SGBCI)">
                                </div>
                                <div class="col-md-7">
                                    <input type="text" name="bank_accounts[{{ $index }}][iban]" class="form-control form-control-sm font-monospace"
                                           value="{{ $account['iban'] ?? '' }}" placeholder="RIB / IBAN (ex: CI93 CI04 2012 ...)">
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-bank-btn" title="Retirer">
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
    <div class="card shadow border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center"
             style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%);">
            <span><i class="bi bi-qr-code-scan text-warning me-2 fs-5"></i>3. Configuration Facture Normalisée Électronique (API FNE - DGI)</span>
            <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" role="switch" id="fne_enabled" name="fne_enabled" value="1"
                       {{ old('fne_enabled', $setting->fne_enabled) ? 'checked' : '' }} style="width: 2.8em; height: 1.4em; cursor: pointer;">
                <label class="form-check-label text-white fw-bold ms-2" for="fne_enabled">Activer FNE</label>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="fne_mode" class="form-label fw-bold small text-uppercase">Environnement d'exécution *</label>
                    <select name="fne_mode" id="fne_mode" class="form-select fw-bold" required>
                        <option value="mock" {{ old('fne_mode', $setting->fne_mode) === 'mock' ? 'selected' : '' }}>🧪 Simulation locale (Mock - Tests internes)</option>
                        <option value="sandbox" {{ old('fne_mode', $setting->fne_mode) === 'sandbox' ? 'selected' : '' }}>🛠️ Homologation DGI (Sandbox)</option>
                        <option value="production" {{ old('fne_mode', $setting->fne_mode) === 'production' ? 'selected' : '' }}>🚀 Production officielle (DGI Réel)</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="fne_point_of_sale" class="form-label fw-bold small text-uppercase">Point de vente / Identifiant Caisse *</label>
                    <input type="text" name="fne_point_of_sale" id="fne_point_of_sale" class="form-control fw-bold"
                           value="{{ old('fne_point_of_sale', $setting->fne_point_of_sale) }}" required placeholder="CAISSE-01">
                </div>

                <div class="col-md-6">
                    <label for="fne_api_url" class="form-label fw-bold small text-uppercase">URL de l'API FNE (DGI)</label>
                    <input type="url" name="fne_api_url" id="fne_api_url" class="form-control"
                           value="{{ old('fne_api_url', $setting->fne_api_url) }}" placeholder="https://dgi.gouv.ci">
                </div>

                <div class="col-md-6">
                    <label for="fne_api_key" class="form-label fw-bold small text-uppercase">Clé API / Token Bearer DGI</label>
                    <input type="password" name="fne_api_key" id="fne_api_key" class="form-control" autocomplete="new-password"
                           placeholder="{{ $setting->fne_api_key ? '•••••••••••••••• (Clé enregistrée)' : 'Collez votre clé API DGI' }}">
                    <div class="form-text small">Chiffrée en base de données. Laissez vide pour conserver la clé actuelle.</div>
                </div>
            </div>

            {{-- Zone de test de connexion FNE --}}
            <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="testFneBtn" class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-wifi me-1 text-primary"></i> Tester la connexion FNE
                    </button>
                    <span class="text-muted small">Enregistrez vos modifications avant de tester.</span>
                </div>
                <div id="testFneResult"></div>
            </div>
        </div>
    </div>

    {{-- Bouton final d'enregistrement --}}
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
        row.className = 'row g-2 align-items-center bank-row bg-light p-2 rounded-3 border';
        row.innerHTML = `
            <div class="col-md-4">
                <input type="text" name="bank_accounts[${bankIndex}][bank]" class="form-control form-control-sm"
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
