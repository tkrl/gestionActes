@extends('layouts.admin')

@section('title', 'Sécurité - Admin')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <div>
            <h1 class="page-title">Sécurité</h1>
            <p class="page-subtitle">Surveillance et gestion de la sécurité</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <span class="material-symbols-outlined">security</span>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Alertes actives</p>
                    <h3 class="stat-value">{{ $alerts->total() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <span class="material-symbols-outlined">block</span>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Utilisateurs bloqués</p>
                    <h3 class="stat-value">{{ $blockedUsers }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <span class="material-symbols-outlined">location_off</span>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Centres bloqués</p>
                    <h3 class="stat-value">{{ $blockedCenters }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <span class="material-symbols-outlined">login</span>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Tentatives échouées (7j)</p>
                    <h3 class="stat-value">{{ $failedLogins }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des alertes -->
    <div class="card">
        <div class="card-header">
            <h3>Alertes de sécurité</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Sévérité</th>
                            <th>Utilisateur</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alerts as $alert)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ ucfirst($alert->type) }}</span>
                            </td>
                            <td>{{ $alert->message ?? $alert->description }}</td>
                            <td>
                                <span class="badge bg-{{ $alert->severity == 'high' ? 'danger' : ($alert->severity == 'medium' ? 'warning' : 'info') }}">
                                    {{ ucfirst($alert->severity) }}
                                </span>
                            </td>
                            <td>{{ $alert->user->full_name ?? 'Système' }}</td>
                            <td>{{ $alert->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($alert->resolved_at)
                                    <span class="badge bg-success">Résolue</span>
                                @else
                                    <span class="badge bg-warning">Active</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <p class="text-muted">Aucune alerte de sécurité</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $alerts->links() }}
            </div>
        </div>
    </div>
</div>
@endsection