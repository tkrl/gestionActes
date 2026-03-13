@extends('layouts.app')

@section('title', 'Acte • ' . ($acte->act_number ?? 'Détail'))

@section('content')
<div class="container py-6">
    @vite(['resources/css/vendor.css','resources/css/centre/archives_actes.css','resources/js/vendor.js','resources/js/centre/archives_actes.js'])

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Acte: {{ $acte->act_number ?? '—' }}</h1>
        <div>
            <a href="{{ route('centre.generation.print', $acte->id) }}" class="btn btn-primary me-2">Imprimer</a>
            <a href="{{ route('centre.actes.index') }}" class="btn btn-outline-secondary">Retour</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Informations</h5>
            <dl class="row">
                <dt class="col-sm-3">Titulaire</dt>
                <dd class="col-sm-9">{{ $acte->child_full_name ?? '—' }}</dd>

                <dt class="col-sm-3">Sexe</dt>
                <dd class="col-sm-9">{{ $acte->child_gender ?? '—' }}</dd>

                <dt class="col-sm-3">Né(e) le</dt>
                <dd class="col-sm-9">{{ optional($acte->child_birth_date)->format('d/m/Y') ?? '—' }}</dd>

                <dt class="col-sm-3">Lieu</dt>
                <dd class="col-sm-9">{{ $acte->child_birth_place ?? '—' }}</dd>

                <dt class="col-sm-3">Mère</dt>
                <dd class="col-sm-9">{{ $acte->mother_full_name ?? '—' }}</dd>

                <dt class="col-sm-3">Père</dt>
                <dd class="col-sm-9">{{ $acte->father_full_name ?? '—' }}</dd>

                <dt class="col-sm-3">Émis par</dt>
                <dd class="col-sm-9">{{ $centre->display_name ?? '—' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
