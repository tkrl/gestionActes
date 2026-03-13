@extends('layouts.admin')

@section('title', 'Détails de la Demande - Admin')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Détails de la Demande #{{ $demande->id }}</h1>
                <p class="page-subtitle">Informations complètes sur la demande</p>
            </div>
            <a href="{{ route('admin.demands') }}" class="btn btn-secondary">
                <span class="material-symbols-outlined">arrow_back</span>
                Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3>Informations de la Demande</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Numéro de Demande</label>
                                <p class="info-value">#{{ $demande->id }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Type d'Acte</label>
                                <p class="info-value">
                                    <span class="badge bg-{{ $demande->type == 'naissance' ? 'primary' : ($demande->type == 'mariage' ? 'success' : 'secondary') }}">
                                        {{ ucfirst($demande->type) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Statut</label>
                                <p class="info-value">
                                    <span class="badge bg-{{ $demande->status == 'valide' ? 'success' : ($demande->status == 'en_cours' ? 'info' : ($demande->status == 'rejete' ? 'danger' : 'warning')) }}">
                                        {{ ucfirst($demande->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Date de Demande</label>
                                <p class="info-value">{{ $demande->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @if($demande->updated_at != $demande->created_at)
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Dernière Mise à Jour</label>
                                <p class="info-value">{{ $demande->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($demande->acte)
            <div class="card mt-4">
                <div class="card-header">
                    <h3>Acte Associé</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Numéro d'Acte</label>
                                <p class="info-value">{{ $demande->acte->numero_acte }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">Date d'Acte</label>
                                <p class="info-value">{{ $demande->acte->date_acte?->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="info-item">
                                <label class="info-label">Détails</label>
                                <p class="info-value">{{ $demande->acte->details['description'] ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3>Demandeur</h3>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <label class="info-label">Nom Complet</label>
                        <p class="info-value">{{ $demande->user->full_name }}</p>
                    </div>
                    <div class="info-item">
                        <label class="info-label">Email</label>
                        <p class="info-value">{{ $demande->user->email }}</p>
                    </div>
                    <div class="info-item">
                        <label class="info-label">Téléphone</label>
                        <p class="info-value">{{ $demande->user->phone ?? 'N/A' }}</p>
                    </div>
                    <div class="info-item">
                        <label class="info-label">Rôle</label>
                        <p class="info-value">{{ ucfirst($demande->user->role) }}</p>
                    </div>
                </div>
            </div>

            @if($demande->centre)
            <div class="card mt-4">
                <div class="card-header">
                    <h3>Centre</h3>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <label class="info-label">Nom du Centre</label>
                        <p class="info-value">{{ $demande->centre->townhall_name ?? $demande->centre->office_name }}</p>
                    </div>
                    <div class="info-item">
                        <label class="info-label">Ville</label>
                        <p class="info-value">{{ $demande->centre->city }}</p>
                    </div>
                    <div class="info-item">
                        <label class="info-label">Région</label>
                        <p class="info-value">{{ $demande->centre->region }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if($demande->status == 'en_attente')
            <div class="card mt-4">
                <div class="card-header">
                    <h3>Actions</h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <form method="POST" action="{{ route('admin.demands.accept', $demande) }}">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <span class="material-symbols-outlined">check</span>
                                Accepter la Demande
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.demands.reject', $demande) }}">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100">
                                <span class="material-symbols-outlined">close</span>
                                Rejeter la Demande
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
