

@section('title', 'Demandes - Admin')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <div>
            <h1 class="page-title">Demandes</h1>
            <p class="page-subtitle">Gestion des demandes d'actes</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <span class="material-symbols-outlined">list_alt</span>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total</p>
                    <h3 class="stat-value">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <span class="material-symbols-outlined">schedule</span>
                </div>
                <div class="stat-content">
                    <p class="stat-label">En attente</p>
                    <h3 class="stat-value">{{ $stats['en_attente'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <span class="material-symbols-outlined">pending_actions</span>
                </div>
                <div class="stat-content">
                    <p class="stat-label">En cours</p>
                    <h3 class="stat-value">{{ $stats['en_cours'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <span class="material-symbols-outlined">check_circle</span>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Validées</p>
                    <h3 class="stat-value">{{ $stats['valide'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des demandes -->
    <div class="card">
        <div class="card-header">
            <h3>Liste des demandes</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>N° Demande</th>
                            <th>Type</th>
                            <th>Citoyen</th>
                            <th>Date demande</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($demands as $demand)
                        <tr>
                            <td>
                                <strong>#{{ $demand->id }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-{{ $demand->type == 'naissance' ? 'primary' : ($demand->type == 'mariage' ? 'success' : 'secondary') }}">
                                    {{ ucfirst($demand->type) }}
                                </span>
                            </td>
                            <td>{{ $demand->user->full_name ?? 'N/A' }}</td>
                            <td>{{ $demand->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-{{ $demand->status == 'valide' ? 'success' : ($demand->status == 'en_cours' ? 'info' : ($demand->status == 'rejete' ? 'danger' : 'warning')) }}">
                                    {{ ucfirst($demand->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.demands.show', $demand) }}" class="btn btn-outline-info" title="Voir les détails">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </a>
                                    @if($demand->status == 'en_attente')
                                    <form method="POST" action="{{ route('admin.demands.accept', $demand) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success" title="Accepter">
                                            <span class="material-symbols-outlined">check</span>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.demands.reject', $demand) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger" title="Rejeter">
                                            <span class="material-symbols-outlined">close</span>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <p class="text-muted">Aucune demande</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $demands->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
