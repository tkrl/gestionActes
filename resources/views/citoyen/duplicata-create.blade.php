@extends('citoyen.layouts.citoyen')

@section('title', 'Demande de duplicata - MonActe.cm')

@section('page-title', 'Formulaire de demande de duplicata')
@section('page-description', 'Remplissez ce formulaire pour obtenir un duplicata de votre acte de naissance')

@section('header-actions')
    <a href="{{ route('dashboard-citoyen') }}" class="btn btn-outline-secondary">
        <span class="material-symbols-outlined">arrow_back</span>
        Retour au dashboard
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        @if($relatedDemande)
        <!-- Alerte pièces manquantes liées -->
        <div class="alert alert-warning border-start border-warning border-4 mb-4">
            <div class="d-flex">
                <span class="material-symbols-outlined me-3 flex-shrink-0">warning</span>
                <div class="flex-grow-1">
                    <h5 class="alert-heading">Pièces manquantes en attente</h5>
                    <p class="mb-2">
                        Vous avez une demande en attente (Ref: <strong>{{ $relatedDemande->reference }}</strong>) 
                        dont les pièces suivantes sont demandées :
                    </p>
                    @if($relatedDemande->missing_documents && count($relatedDemande->missing_documents) > 0)
                    <ul class="mb-2 ps-3">
                        @foreach($relatedDemande->missing_documents as $doc)
                        <li>{{ $doc }}</li>
                        @endforeach
                    </ul>
                    @endif
                    <p class="mb-0">
                        <small>Complete ce formulaire en fournissant les informations et documents manquants. Vous pourrez ajouter les pièces complémentaires après la soumission.</small>
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Informations importantes -->
        <div class="alert alert-info mb-4">
            <div class="d-flex">
                <span class="material-symbols-outlined me-3">info</span>
                <div>
                    <h5 class="alert-heading">Informations importantes</h5>
                    <p class="mb-0">
                        Pour obtenir un duplicata, vous devez fournir les informations exactes de l'acte original
                        ainsi qu'un justificatif (pièce d'identité ou certificat de perte).
                    </p>
                </div>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('citoyen.demandes.duplicata.store') }}"
                      enctype="multipart/form-data" id="duplicataForm">
                    @csrf

                    @if($relatedDemande)
                    <!-- Lien avec la demande existante -->
                    <input type="hidden" name="related_demande_id" value="{{ $relatedDemande->id }}">
                    @endif

                    <!-- Informations sur l'acte original -->
                    <h5 class="mb-3">Informations sur l'acte original</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Numéro de l'acte original <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="original_act_number"
                                   class="form-control @error('original_act_number') is-invalid @enderror"
                                   value="{{ old('original_act_number') }}"
                                   placeholder="Ex: 2024-001234"
                                   required>
                            @error('original_act_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Date de délivrance <span class="text-danger">*</span></label>
                            <input type="date"
                                   name="original_issue_date"
                                   class="form-control @error('original_issue_date') is-invalid @enderror"
                                   value="{{ old('original_issue_date') }}"
                                   max="{{ now()->format('Y-m-d') }}"
                                   required>
                            @error('original_issue_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Centre d'état civil d'origine <span class="text-danger">*</span></label>
                            <select name="centre_id"
                                    class="form-select @error('centre_id') is-invalid @enderror"
                                    required>
                                <option value="">Sélectionnez un centre</option>
                                @foreach($centres as $centre)
                                    <option value="{{ $centre->id }}" @selected(old('centre_id') == $centre->id)>
                                        {{ $centre->name }} - {{ $centre->commune }} ({{ $centre->region }})
                                    </option>
                                @endforeach
                            </select>
                            @error('centre_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Motif de la demande -->
                    <h5 class="mb-3">Motif de la demande</h5>
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="radio"
                                           name="reason"
                                           id="reason_perte"
                                           value="perte"
                                           class="form-check-input @error('reason') is-invalid @enderror"
                                           {{ old('reason') == 'perte' ? 'checked' : '' }}
                                           required>
                                    <label for="reason_perte" class="form-check-label">
                                        <strong>Perte</strong>
                                        <small class="d-block text-muted">L'acte original a été perdu</small>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="radio"
                                           name="reason"
                                           id="reason_deterioration"
                                           value="deterioration"
                                           class="form-check-input @error('reason') is-invalid @enderror"
                                           {{ old('reason') == 'deterioration' ? 'checked' : '' }}
                                           required>
                                    <label for="reason_deterioration" class="form-check-label">
                                        <strong>Détérioration</strong>
                                        <small class="d-block text-muted">L'acte est endommagé ou illisible</small>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="radio"
                                           name="reason"
                                           id="reason_administratif"
                                           value="administratif"
                                           class="form-check-input @error('reason') is-invalid @enderror"
                                           {{ old('reason') == 'administratif' ? 'checked' : '' }}
                                           required>
                                    <label for="reason_administratif" class="form-check-label">
                                        <strong>Besoin administratif</strong>
                                        <small class="d-block text-muted">Pour un dossier administratif</small>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="radio"
                                           name="reason"
                                           id="reason_autre"
                                           value="autre"
                                           class="form-check-input @error('reason') is-invalid @enderror"
                                           {{ old('reason') == 'autre' ? 'checked' : '' }}
                                           required>
                                    <label for="reason_autre" class="form-check-label">
                                        <strong>Autre motif</strong>
                                        <small class="d-block text-muted">Précisez votre motif</small>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12" id="reasonOtherContainer" style="{{ old('reason') == 'autre' ? '' : 'display: none;' }}">
                                <label class="form-label">Précisez le motif <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="reason_other"
                                       id="reason_other"
                                       class="form-control @error('reason_other') is-invalid @enderror"
                                       value="{{ old('reason_other') }}"
                                       placeholder="Veuillez préciser votre motif">
                                @error('reason_other')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        @error('reason')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mode de retrait -->
                    <h5 class="mb-3">Mode de retrait</h5>
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="radio"
                                           name="delivery_mode"
                                           id="delivery_center"
                                           value="center"
                                           class="form-check-input @error('delivery_mode') is-invalid @enderror"
                                           {{ old('delivery_mode', 'center') == 'center' ? 'checked' : '' }}
                                           required>
                                    <label for="delivery_center" class="form-check-label">
                                        <strong>Retrait au centre</strong>
                                        <small class="d-block text-muted">Vous retirerez le document au centre d'état civil</small>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="radio"
                                           name="delivery_mode"
                                           id="delivery_courrier"
                                           value="courrier"
                                           class="form-check-input @error('delivery_mode') is-invalid @enderror"
                                           {{ old('delivery_mode') == 'courrier' ? 'checked' : '' }}
                                           required>
                                    <label for="delivery_courrier" class="form-check-label">
                                        <strong>Envoi par courrier</strong>
                                        <small class="d-block text-muted">Le document vous sera envoyé par courrier (frais supplémentaires)</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @error('delivery_mode')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Informations supplémentaires pour l'envoi par courrier -->
                    <div id="courrierInfo" style="{{ old('delivery_mode') == 'courrier' ? '' : 'display: none;' }}" class="mb-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="mb-3">Adresse d'envoi</h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Adresse complète <span class="text-danger">*</span></label>
                                        <textarea name="shipping_address"
                                                  class="form-control @error('shipping_address') is-invalid @enderror"
                                                  rows="3">{{ old('shipping_address', auth()->user()->adresse) }}</textarea>
                                        @error('shipping_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-2">
                                    <span class="material-symbols-outlined fs-7">info</span>
                                    Des frais d'envoi de 2000 FCFA seront appliqués
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Pièces justificatives -->
                    <h5 class="mb-3">Pièces justificatives</h5>
                    <div class="mb-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Justificatif <span class="text-danger">*</span></label>
                                    <input type="file"
                                           name="justificatif"
                                           id="justificatif"
                                           class="form-control @error('justificatif') is-invalid @enderror"
                                           accept=".pdf,.jpg,.jpeg,.png"
                                           required>
                                    <small class="text-muted">
                                        Formats acceptés : PDF, JPG, PNG (max 5 Mo)
                                    </small>
                                    @error('justificatif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div id="filePreview" class="mt-3" style="display: none;">
                                    <div class="d-flex align-items-center p-2 bg-white rounded">
                                        <span class="material-symbols-outlined text-success me-2">check_circle</span>
                                        <span id="fileName" class="flex-grow-1"></span>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile()">
                                            <span class="material-symbols-outlined">close</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="alert alert-warning mt-3 mb-0">
                                    <div class="d-flex">
                                        <span class="material-symbols-outlined me-2">warning</span>
                                        <div>
                                            <strong>Pièces acceptées :</strong>
                                            <ul class="mb-0 mt-1">
                                                <li>Photocopie de la CNI (recto-verso)</li>
                                                <li>Certificat de perte établi par les autorités</li>
                                                <li>Attestation de déclaration de perte</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Déclaration sur l'honneur -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox"
                                   name="accept_terms"
                                   id="accept_terms"
                                   class="form-check-input @error('accept_terms') is-invalid @enderror"
                                   {{ old('accept_terms') ? 'checked' : '' }}
                                   required>
                            <label for="accept_terms" class="form-check-label">
                                Je certifie sur l'honneur l'exactitude des informations fournies et m'engage à
                                fournir des pièces authentiques. Je reconnais que toute fausse déclaration peut
                                entraîner le rejet de ma demande et des poursuites judiciaires.
                            </label>
                            @error('accept_terms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary flex-grow-1" id="submitBtn">
                            <span class="material-symbols-outlined">send</span>
                            Soumettre la demande
                        </button>
                        <a href="{{ route('dashboard-citoyen') }}" class="btn btn-outline-secondary">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informations complémentaires -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <h6 class="mb-3">Informations complémentaires</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex">
                            <span class="material-symbols-outlined text-primary me-2">schedule</span>
                            <div>
                                <strong>Délai de traitement</strong>
                                <p class="small text-muted mb-0">5 à 10 jours ouvrés</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <span class="material-symbols-outlined text-primary me-2">payments</span>
                            <div>
                                <strong>Frais</strong>
                                <p class="small text-muted mb-0">2500 FCFA (à payer au retrait)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <span class="material-symbols-outlined text-primary me-2">contact_support</span>
                            <div>
                                <strong>Assistance</strong>
                                <p class="small text-muted mb-0">Contactez-nous au 677 77 77 77</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <span class="material-symbols-outlined text-primary me-2">description</span>
                            <div>
                                <strong>Suivi</strong>
                                <p class="small text-muted mb-0">Un numéro de suivi vous sera attribué</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Template pour l'aperçu du fichier -->
<template id="filePreviewTemplate">
    <div class="d-flex align-items-center p-2 bg-white rounded">
        <span class="material-symbols-outlined text-success me-2">check_circle</span>
        <span class="file-name flex-grow-1"></span>
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile()">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
</template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion du motif "Autre"
    const reasonRadios = document.querySelectorAll('input[name="reason"]');
    const reasonOtherContainer = document.getElementById('reasonOtherContainer');
    const reasonOtherInput = document.getElementById('reason_other');

    reasonRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'autre') {
                reasonOtherContainer.style.display = 'block';
                reasonOtherInput.required = true;
            } else {
                reasonOtherContainer.style.display = 'none';
                reasonOtherInput.required = false;
            }
        });
    });

    // Gestion du mode de retrait
    const deliveryRadios = document.querySelectorAll('input[name="delivery_mode"]');
    const courrierInfo = document.getElementById('courrierInfo');

    deliveryRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'courrier') {
                courrierInfo.style.display = 'block';
            } else {
                courrierInfo.style.display = 'none';
            }
        });
    });

    // Aperçu du fichier
    const fileInput = document.getElementById('justificatif');
    const filePreview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');

    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            fileName.textContent = this.files[0].name;
            filePreview.style.display = 'block';
        } else {
            filePreview.style.display = 'none';
        }
    });

    // Validation du formulaire
    const form = document.getElementById('duplicataForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        } else {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2"></span>
                Traitement en cours...
            `;
        }
        form.classList.add('was-validated');
    });
});

// Fonction pour effacer le fichier
function clearFile() {
    const fileInput = document.getElementById('justificatif');
    const filePreview = document.getElementById('filePreview');

    fileInput.value = '';
    filePreview.style.display = 'none';

    // Réinitialiser la validation
    fileInput.classList.remove('is-valid', 'is-invalid');
}
</script>
@endpush

@push('styles')
<style>
    .form-check {
        padding: 1rem;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        transition: all 0.2s;
    }

    .form-check:hover {
        border-color: var(--primary);
        background-color: #f8f9fa;
    }

    .form-check-input:checked + .form-check-label {
        color: var(--primary);
    }

    .form-check-input:checked ~ .form-check-label small {
        color: var(--primary) !important;
    }

    .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    .form-check + .form-check {
        margin-top: 0.5rem;
    }

    #courrierInfo {
        transition: all 0.3s;
    }

    .card.bg-light {
        background-color: #f8f9fa !important;
    }

    .material-symbols-outlined.fs-7 {
        font-size: 1rem;
    }
</style>
@endpush
