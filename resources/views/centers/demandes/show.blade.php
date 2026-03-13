@extends('layouts.app')

@section('title', 'Demande • ' . ($demande->reference ?? 'Détail'))

@section('content')
<div class="container py-6">
    @vite(['resources/css/vendor.css','resources/css/centre/dashboard.css','resources/js/vendor.js','resources/js/centre/dashboard.js'])

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Demande: {{ $demande->reference ?? '—' }}</h1>
        <div>
            <form action="{{ route('centre.demandes.validate', $demande->id) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-success">Valider</button>
            </form>
            <form action="{{ route('centre.demandes.reject', $demande->id) }}" method="POST" class="d-inline ms-2">
                @csrf
                <button class="btn btn-danger">Rejeter</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Informations demande</h5>
            <dl class="row">
                <dt class="col-sm-3">Référence</dt>
                <dd class="col-sm-9">{{ $demande->reference ?? '—' }}</dd>

                <dt class="col-sm-3">Demandeur</dt>
                <dd class="col-sm-9">{{ $demande->requester_name ?? '—' }}</dd>

                <dt class="col-sm-3">Type</dt>
                <dd class="col-sm-9">{{ ucfirst($demande->type ?? '—') }}</dd>

                <dt class="col-sm-3">Statut</dt>
                <dd class="col-sm-9">{{ ucfirst($demande->status ?? '—') }}</dd>

                <dt class="col-sm-3">Pièces</dt>
                <dd class="col-sm-9">
                    @if(isset($demande->pieces) && count($demande->pieces))
                        <ul>
                            @foreach($demande->pieces as $piece)
                                <li>{{ $piece }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-muted">Aucune pièce listée.</span>
                    @endif
                </dd>
            </dl>
        </div>
    </div>
</div>
@endsection
