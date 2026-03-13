<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Détails déclaration</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 fw-bold mb-0">Déclaration #{{ $birthDeclaration->dossier_number }}</h1>
            <div class="text-muted small">{{ $birthDeclaration->status_label }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('centre-sante.declarations.index') }}" class="btn btn-outline-secondary">Retour</a>
            <a href="{{ route('centre-sante.declarations.edit', $birthDeclaration) }}" class="btn btn-primary">Modifier</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="fw-bold mb-1">Mère</div>
                    <div>{{ $birthDeclaration->mother_full_name }}</div>
                    <div class="text-muted small">CNI : {{ $birthDeclaration->mother_cni_number }}</div>
                </div>

                <div class="col-md-6">
                    <div class="fw-bold mb-1">Enfant</div>
                    <div>Sexe : {{ $birthDeclaration->child_sex_label }}</div>
                    <div>Naissance : {{ $birthDeclaration->birth_datetime_human }}</div>
                    <div class="text-muted small">Poids : {{ $birthDeclaration->child_weight_kg ?? '—' }} kg</div>
                    <div class="text-muted small">Accouchement : {{ $birthDeclaration->delivery_type }}</div>
                </div>

                <div class="col-md-6">
                    <div class="fw-bold mb-1">Personnel médical</div>
                    <div>{{ $birthDeclaration->doctor_name }}</div>
                    <div class="text-muted small">Service : {{ $birthDeclaration->department ?? '—' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="fw-bold mb-1">Certificat</div>
                    @if($birthDeclaration->certificate_path)
                        <a href="{{ asset('storage/'.$birthDeclaration->certificate_path) }}" target="_blank" rel="noopener">Voir le fichier</a>
                    @else
                        <div class="text-muted">Aucun fichier</div>
                    @endif
                </div>

                @if($birthDeclaration->status === \App\Models\BirthDeclaration::STATUS_REJECTED && $birthDeclaration->rejection_reason)
                    <div class="col-12">
                        <div class="alert alert-danger mb-0">
                            <div class="fw-bold">Raison du rejet :</div>
                            <div>{{ $birthDeclaration->rejection_reason }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
