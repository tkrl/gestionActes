@extends('layouts.app')

@section('title', 'Actes - ' . ($centre->display_name ?? 'Centre'))

@section('content')
<div class="container py-6">
    @vite(['resources/css/vendor.css','resources/css/centre/archives_actes.css','resources/js/vendor.js','resources/js/centre/archives_actes.js'])

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Actes de naissance • {{ $centre->display_name ?? '' }}</h1>
        <a href="{{ route('centre.generation.index') }}" class="btn btn-primary">Nouvel acte</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($actes->count())
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Référence</th>
                    <th>Titulaire</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($actes as $acte)
                <tr>
                    <td>{{ $acte->act_number ?? '—' }}</td>
                    <td>{{ $acte->child_full_name ?? '—' }}</td>
                    <td>{{ ucfirst($acte->type ?? 'naissance') }}</td>
                    <td>{{ optional($acte->created_at)->format('d/m/Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('centre.actes.show', $acte->id) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                        <a href="{{ route('centre.generation.print', $acte->id) }}" class="btn btn-sm btn-primary">Imprimer</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $actes->links() }}</div>
    @else
        <div class="card p-4 text-center text-muted">Aucun acte trouvé pour ce centre.</div>
    @endif
</div>
@endsection
