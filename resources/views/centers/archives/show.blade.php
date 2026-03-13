@extends('layouts.app')

@section('title', 'Archive • ' . ($archive->act_number ?? 'Détail'))

@section('content')
<div class="container py-6">
    @vite(['resources/css/vendor.css','resources/css/centre/archives_actes.css','resources/js/vendor.js','resources/js/centre/archives_actes.js'])

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Archive: {{ $archive->act_number ?? '—' }}</h1>
        <a href="{{ route('centre.archives.index') }}" class="btn btn-outline-secondary">Retour</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Détails de l'acte</h5>
            <dl class="row">
                <dt class="col-sm-3">Référence</dt>
                <dd class="col-sm-9">{{ $archive->act_number ?? '—' }}</dd>

                <dt class="col-sm-3">Titulaire</dt>
                <dd class="col-sm-9">{{ $archive->child_full_name ?? '—' }}</dd>

                <dt class="col-sm-3">Date</dt>
                <dd class="col-sm-9">{{ optional($archive->created_at)->format('d/m/Y') }}</dd>

                <dt class="col-sm-3">Statut</dt>
                <dd class="col-sm-9">{{ ucfirst($archive->status ?? '—') }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
