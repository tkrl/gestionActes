<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Centre - MonActe.cm</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Auth Styles -->
    @vite(['resources/css/auth.css', 'resources/js/auth.js', 'resources/js/cameroun-data.js', 'resources/js/center-form.js'])
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass-card shadow-lg" id="centre-card">
                    <div class="header d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-2">Retour au Dashboard</a>
                            <h3 class="mb-0">Ajouter un Nouveau Centre</h3>
                            <p class="muted mb-0">Remplissez les informations du centre.</p>
                        </div>
                        <div class="text-end muted small">MonActe.cm</div>
                    </div>

                    <!-- Messages d'erreur et de succès -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Erreurs de validation:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            ✓ {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form id="centreForm" method="POST" action="{{ route('admin.centers.store') }}">
                        @csrf

                                            <!-- Champs dans l'ordre demandé -->
                                            <div class="mb-3">
                                                <label for="nom" class="form-label">Nom du Centre *</label>
                                                <input type="text" id="nom" name="nom" class="form-control" placeholder="Ex: Centre d'État Civil Yaoundé 3" value="{{ old('nom') }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="type" class="form-label">Type de Centre *</label>
                                                <select id="type" name="type" class="form-select" required>
                                                    <option value="">Sélectionnez...</option>
                                                    <option value="primary" @if(old('type')=='primary') selected @endif>Centre Primaire (Mairie)</option>
                                                    <option value="secondary" @if(old('type')=='secondary') selected @endif>Centre Secondaire (Antenne / Bureau d'état civil)</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="region" class="form-label">Région *</label>
                                                <select id="region" name="region" class="form-select">
                                                    <option value="">Sélectionnez...</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="departement" class="form-label">Département *</label>
                                                <select id="departement" name="departement" class="form-select">
                                                    <option value="">Sélectionnez...</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="commune" class="form-label">Commune *</label>
                                                <select id="commune" name="commune" class="form-select @error('commune') is-invalid @enderror">
                                                    <option value="">Sélectionnez...</option>
                                                </select>
                                                @error('commune')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="city" class="form-label">Ville</label>
                                                <input type="text" id="city" name="city" class="form-control" placeholder="Ex: Yaoundé 3e" value="{{ old('city') }}">
                                            </div>

                                            <!-- Quartier (visible uniquement pour centres secondaires) -->

                                            <div class="mb-3">
                                                <label for="code" class="form-label">Code du Centre (clé primaire) *</label>
                                                <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror" pattern="[A-Z]{2}[0-9]{4}" placeholder="Ex: YD3001" value="{{ old('code') }}" required>
                                                <div class="form-text">Format: 2 lettres + 4 chiffres (ex: YD3001).</div>
                                                @error('code')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="approval_number" class="form-label">Numéro d'agrément</label>
                                                <input type="text" id="approval_number" name="approval_number" class="form-control" placeholder="Numéro d'agrément (si applicable)" value="{{ old('approval_number') }}">
                                            </div>

                        <!-- Champs pour Centre Primaire -->
                        <div id="primary-fields" style="display:none;">
                          <h5 class="mt-4 mb-3">Informations Centre Primaire</h5>

                            <div class="mb-3">
                                <label for="townhall_name" class="form-label">Nom de la Mairie</label>
                                <input type="text" id="townhall_name" name="townhall_name" class="form-control" placeholder="Ex: Mairie de Yaoundé 3ème" value="{{ old('townhall_name') }}">
                            </div>

                            <div class="mb-3">
                                <label for="municipality" class="form-label">Municipalité *</label>
                                <input type="text" id="municipality" name="municipality" class="form-control" placeholder="Ex: Yaoundé 3" value="{{ old('municipality') }}">
                            </div>
                        </div>

                        <!-- Champs pour Centre Secondaire -->
                        <div id="secondary-fields" style="display:none;">
                            <h5 class="mt-4 mb-3">Informations Centre Secondaire</h5>


                            <div class="mb-3">
                                <label for="office_name" class="form-label">Nom du Bureau *</label>
                                <input type="text" id="office_name" name="office_name" class="form-control" placeholder="Ex: Bureau État Civil Nlongkak">
                            </div>

                            <div class="mb-3">
                                <label for="neighborhood" class="form-label">Quartier/Localité *</label>
                                <input type="text" id="neighborhood" name="neighborhood" class="form-control" placeholder="Ex: Nlongkak">
                            </div>
                            <div class="mb-3">
                                <label for="primary_center_id" class="form-label">Centre Primaire Rattaché *</label>
                                <select id="primary_center_id" name="primary_center_id" class="form-select @error('primary_center_id') is-invalid @enderror">
                                    <option value="">-- Sélectionner un centre primaire --</option>
                                    @forelse($primaryCentres as $primaryCentre)
                                        <option value="{{ $primaryCentre->id }}" @if(old('primary_center_id') == $primaryCentre->id) selected @endif>
                                            {{ $primaryCentre->townhall_name ?? $primaryCentre->nom }} ({{ $primaryCentre->center_code }})
                                        </option>
                                    @empty
                                        <option value="" disabled>Aucun centre primaire disponible</option>
                                    @endforelse
                                </select>
                                @error('primary_center_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>                        </div>

                        <div class="d-grid">
                            <button id="submitBtn" type="submit" class="btn btn-primary-custom btn-lg">Ajouter le Centre</button>
                        </div>
                    </form>

                    <div id="formAlert" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initAuth();
        });
    </script>
</body>
</html>
