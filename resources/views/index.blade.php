<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registre des déclarations</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-0">Registre des déclarations</h1>
            <div class="text-muted small">Toutes vos déclarations (recherche &amp; pagination).</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('centre-sante.hospital-dashboard') }}" class="btn btn-outline-secondary">Retour dashboard</a>
            <a href="{{ route('centre-sante.declarations.create') }}" class="btn btn-primary">Nouvelle déclaration</a>
        </div>
    </div>

    <form class="mb-3" method="GET" action="{{ route('centre-sante.declarations.index') }}">
        <div class="input-group">
            <input class="form-control" type="text" name="q" value="{{ $q ?? request('q') }}" placeholder="Rechercher (nom mère, CNI, dossier)">
            <button class="btn btn-outline-primary" type="submit">Rechercher</button>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Dossier</th>
                        <th>Mère</th>
                        <th>Date naissance</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($declarations as $dec)
                    <tr>
                        <td class="font-monospace">#{{ $dec->dossier_number ?? '—' }}</td>
                        <td class="fw-semibold">{{ $dec->mother_full_name }}</td>
                        <td>{{ $dec->birth_datetime_human }}</td>
                        <td>
                            <span class="badge {{ $dec->status_badge_class }}">{{ $dec->status_label }}</span>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('centre-sante.declarations.show', $dec) }}">Détails</a>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('centre-sante.declarations.edit', $dec) }}">Modifier</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Aucune déclaration.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $declarations->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
