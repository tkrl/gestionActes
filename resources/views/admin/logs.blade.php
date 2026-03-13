@extends('layouts.admin')

@section('title', 'Journaux d\'activité - Admin')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <div>
            <h1 class="page-title">Journaux d'activité</h1>
            <p class="page-subtitle">Historique des actions et événements système</p>
        </div>
    </div>

    <!-- Liste des logs -->
    <div class="card">
        <div class="card-header">
            <h3>Activités récentes</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Description</th>
                            <th>Utilisateur</th>
                            <th>Adresse IP</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td>
                                <span class="badge bg-{{ $log->action == 'connexion_admin' ? 'success' : ($log->action == 'tentative_connexion_echouee' ? 'danger' : 'primary') }}">
                                    {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                </span>
                            </td>
                            <td>{{ $log->description }}</td>
                            <td>{{ $log->user->full_name ?? 'Système' }}</td>
                            <td>{{ $log->ip_address ?? 'N/A' }}</td>
                            <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <p class="text-muted">Aucun journal d'activité</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection