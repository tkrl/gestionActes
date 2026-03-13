@extends('citoyen.layouts.citoyen')

@section('title', 'Pièces manquantes - MonActe.cm')

@section('page-title', 'Ajouter des pièces complémentaires')
@section('page-description', 'Complétez votre dossier en fournissant les documents demandés')

@section('header-actions')
    <a href="{{ route('citoyen.demandes.show', $demande) }}" class="btn btn-outline-secondary">
        <span class="material-symbols-outlined">arrow_back</span>
        Retour à la demande
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <!-- Alerte d'information -->
        <div class="alert alert-warning mb-4">
            <div class="d-flex">
                <span class="material-symbols-outlined me-3">warning</span>
                <div>
                    <h5 class="alert-heading">Documents requis</h5>
                    <p class="mb-0">
                        Votre demande a été mise en attente car des pièces complémentaires sont nécessaires.
                        Veuillez fournir les documents listés ci-dessous pour que nous puissions continuer le traitement.
                    </p>
                </div>
            </div>
        </div>

        <!-- Récapitulatif de la demande -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Récapitulatif de la demande</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong>Référence :</strong><br>
                            <span class="text-primary">{{ $demande->reference }}</span>
                        </p>
                        <p class="mb-2">
                            <strong>Numéro de suivi :</strong><br>
                            <span class="badge bg-info">{{ $demande->tracking_number }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong>Type de demande :</strong><br>
                            {{ $demande->type_label }}
                        </p>
                        <p class="mb-2">
                            <strong>Date de la demande :</strong><br>
                            {{ $demande->created_at?->format('d/m/Y à H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des pièces manquantes -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <span class="material-symbols-outlined text-warning me-2">pending</span>
                    Pièces manquantes
                </h5>
                <span class="badge bg-warning">{{ is_array($demande->missing_documents) ? count($demande->missing_documents) : 0 }} document(s) requis</span>
            </div>
            <div class="card-body">
                @if(!empty($demande->missing_documents) && is_array($demande->missing_documents))
                    <div class="list-group list-group-flush">
                        @foreach($demande->missing_documents as $index => $document)
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <span class="material-symbols-outlined text-danger me-3">error</span>
                                    <div class="flex-grow-1">
                                        <strong>{{ $document }}</strong>
                                        @php
                                            $suggestions = [
                                                'CNI' => 'Photocopie recto-verso lisible',
                                                'acte de mariage' => 'Copie intégrale ou extrait',
                                                'reconnaissance' => 'Document signé par les parents',
                                                'témoin' => 'Photocopie certifiée de la CNI du témoin',
                                                'jugement' => 'Copie certifiée conforme',
                                                'certificat' => 'Document original ou copie certifiée',
                                            ];

                                            $suggestion = null;
                                            foreach($suggestions as $key => $value) {
                                                if(str_contains(strtolower($document), $key)) {
                                                    $suggestion = $value;
                                                    break;
                                                }
                                            }
                                        @endphp
                                        @if($suggestion)
                                            <small class="d-block text-muted mt-1">
                                                <span class="material-symbols-outlined fs-7">info</span>
                                                {{ $suggestion }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="alert alert-info mt-3 mb-0">
                        <div class="d-flex">
                            <span class="material-symbols-outlined me-2">description</span>
                            <div>
                                <strong>Format accepté :</strong> PDF uniquement
                                <br>
                                <small>Taille maximale : 10 Mo par fichier</small>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4">
                        <span class="material-symbols-outlined text-muted" style="font-size: 48px;">check_circle</span>
                        <p class="text-muted mt-2">Aucune pièce manquante spécifiée</p>
                        <p class="small text-muted">Contactez le centre d'état civil pour plus d'informations</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Formulaire d'upload -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <span class="material-symbols-outlined text-primary me-2">upload_file</span>
                    Ajouter les documents
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('citoyen.demandes.missing.update', $demande) }}"
                      enctype="multipart/form-data" id="missingDocumentsForm">
                    @csrf

                    <!-- Zone d'upload multiple -->
                    <div class="mb-4">
                        <label class="form-label">Sélectionnez les documents à ajouter</label>

                        <!-- Zone de drop -->
                        <div class="upload-area border border-2 border-dashed rounded-3 p-4 text-center mb-3"
                             id="dropZone"
                             style="cursor: pointer; border-color: #dee2e6; background: #f8f9fa;">
                            <input type="file"
                                   name="extra_documents[]"
                                   id="fileInput"
                                   class="d-none"
                                   multiple
                                   accept=".pdf"
                                   required>

                            <span class="material-symbols-outlined text-primary" style="font-size: 48px;">
                                cloud_upload
                            </span>
                            <h6 class="mt-2">Glissez vos fichiers ici ou cliquez pour sélectionner</h6>
                            <p class="small text-muted mb-0">
                                Formats acceptés : PDF uniquement<br>
                                Taille max : 10 Mo par fichier
                            </p>
                        </div>

                        <!-- Liste des fichiers sélectionnés -->
                        <div id="fileList" class="mt-3">
                            <!-- Les fichiers apparaîtront ici dynamiquement -->
                        </div>

                        @error('extra_documents')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                        @error('extra_documents.*')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Instructions supplémentaires -->
                    <div class="alert alert-warning mb-4">
                        <h6 class="alert-heading mb-2">
                            <span class="material-symbols-outlined me-1">priority_high</span>
                            Instructions importantes
                        </h6>
                        <ul class="small mb-0">
                            <li>Assurez-vous que tous les documents sont lisibles et en couleurs si nécessaire</li>
                            <li>Les documents doivent être complets (recto-verso pour les CNI)</li>
                            <li>Un seul PDF peut contenir plusieurs documents si vous préférez</li>
                            <li>Après envoi, votre demande repassera en statut "En attente" pour vérification</li>
                        </ul>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary flex-grow-1" id="submitBtn">
                            <span class="material-symbols-outlined">send</span>
                            Envoyer les documents
                        </button>
                        <a href="{{ route('citoyen.demandes.show', $demande) }}" class="btn btn-outline-secondary">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informations de contact -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h6 class="mb-2">Besoin d'aide ?</h6>
                        <p class="small text-muted mb-md-0">
                            Si vous avez des questions sur les documents à fournir,
                            contactez le centre d'état civil concerné :
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        @if($demande->centre)
                            <a href="tel:{{ $demande->centre->phone }}" class="btn btn-sm btn-outline-primary me-2">
                                <span class="material-symbols-outlined">call</span>
                                {{ $demande->centre->phone ?? 'Appeler' }}
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-info"
                                    data-bs-toggle="tooltip"
                                    title="{{ $demande->centre->email ?? 'Email non disponible' }}">
                                <span class="material-symbols-outlined">email</span>
                            </button>
                        @else
                            <span class="text-muted small">Centre non spécifié</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Template pour les fichiers -->
<template id="fileItemTemplate">
    <div class="file-item d-flex align-items-center p-2 mb-2 bg-light rounded">
        <span class="material-symbols-outlined text-primary me-2">description</span>
        <div class="flex-grow-1">
            <div class="file-name fw-medium"></div>
            <small class="file-size text-muted"></small>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger remove-file">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
</template>
@endsection

@push('styles')
<style>
    .border-dashed {
        border-style: dashed !important;
    }

    .upload-area {
        transition: all 0.3s;
    }

    .upload-area:hover {
        border-color: var(--primary) !important;
        background: #e9ecef !important;
    }

    .upload-area.dragover {
        border-color: var(--primary) !important;
        background: #cfe2ff !important;
    }

    .file-item {
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .material-symbols-outlined.fs-7 {
        font-size: 1rem;
        vertical-align: middle;
    }

    .list-group-item {
        border-left: none;
        border-right: none;
    }

    .list-group-item:first-child {
        border-top: none;
    }

    .list-group-item:last-child {
        border-bottom: none;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');
    const fileTemplate = document.getElementById('fileItemTemplate');
    const form = document.getElementById('missingDocumentsForm');
    const submitBtn = document.getElementById('submitBtn');

    let files = [];

    // Gestionnaire pour ouvrir le sélecteur de fichiers
    dropZone.addEventListener('click', () => {
        fileInput.click();
    });

    // Gestionnaire pour la sélection de fichiers
    fileInput.addEventListener('change', function(e) {
        handleFiles(Array.from(this.files));
    });

    // Gestionnaire pour le drag & drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');

        const droppedFiles = Array.from(e.dataTransfer.files);
        handleFiles(droppedFiles);
    });

    // Fonction pour traiter les fichiers
    function handleFiles(newFiles) {
        // Filtrer uniquement les PDF
        const pdfFiles = newFiles.filter(file => file.type === 'application/pdf');

        if (pdfFiles.length !== newFiles.length) {
            alert('Seuls les fichiers PDF sont acceptés. Les fichiers non-PDF ont été ignorés.');
        }

        // Vérifier la taille des fichiers
        const validFiles = pdfFiles.filter(file => file.size <= 10 * 1024 * 1024); // 10 Mo

        if (validFiles.length !== pdfFiles.length) {
            alert('Certains fichiers dépassent la taille maximale de 10 Mo et ont été ignorés.');
        }

        // Ajouter les nouveaux fichiers à la liste
        files = [...files, ...validFiles];
        updateFileList();
        updateFileInput();
    }

    // Mettre à jour la liste des fichiers affichée
    function updateFileList() {
        fileList.innerHTML = '';

        files.forEach((file, index) => {
            const fileElement = document.importNode(fileTemplate.content, true);

            fileElement.querySelector('.file-name').textContent = file.name;
            fileElement.querySelector('.file-size').textContent = formatFileSize(file.size);

            const removeBtn = fileElement.querySelector('.remove-file');
            removeBtn.addEventListener('click', () => {
                files.splice(index, 1);
                updateFileList();
                updateFileInput();
            });

            fileList.appendChild(fileElement);
        });
    }

    // Mettre à jour l'input file avec les fichiers sélectionnés
    function updateFileInput() {
        // Créer un nouveau DataTransfer
        const dataTransfer = new DataTransfer();

        files.forEach(file => {
            dataTransfer.items.add(file);
        });

        fileInput.files = dataTransfer.files;
    }

    // Formater la taille des fichiers
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 o';

        const k = 1024;
        const sizes = ['o', 'Ko', 'Mo'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));

        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Validation du formulaire
    form.addEventListener('submit', function(e) {
        if (files.length === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner au moins un fichier.');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Envoi en cours...
        `;
    });

    // Initialiser les tooltips Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush
