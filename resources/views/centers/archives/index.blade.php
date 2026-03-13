@extends('layouts.app')

@section('title', 'Archives - ' . ($centre->display_name ?? 'Centre'))

@section('content')
<div class="container py-6">
    @vite(['resources/css/vendor.css','resources/css/centre/archives_actes.css','resources/js/vendor.js','resources/js/centre/archives_actes.js'])

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Archives numériques • {{ $centre->display_name ?? '' }}</h1>
        <a href="{{ route('centre.actes.index') }}" class="btn btn-outline-secondary">Tous les actes</a>
    </div>

    @if($archives->count())
    <div class="row g-4">
        @foreach($archives as $archive)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $archive->child_full_name ?? '—' }}</h5>
                    <p class="card-text text-muted">Acte N° {{ $archive->act_number ?? '—' }} — {{ optional($archive->created_at)->format('d/m/Y') }}</p>
                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('centre.archives.show', $archive->id) }}" class="btn btn-outline-primary btn-sm">Voir</a>
                        <a href="{{ route('centre.generation.print', $archive->id) }}" class="btn btn-primary btn-sm">Télécharger</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $archives->links() }}</div>
    @else
        <div class="card p-4 text-center text-muted">Aucune archive trouvée.</div>
    @endif
</div>
@endsection
