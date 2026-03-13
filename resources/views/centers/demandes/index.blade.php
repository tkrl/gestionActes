@extends('layouts.app')

@section('title', 'Demandes - ' . ($centre->display_name ?? 'Centre'))

@section('content')
<div class="container py-6">
    @vite(['resources/css/vendor.css','resources/css/centre/dashboard.css','resources/js/vendor.js','resources/js/centre/dashboard.js'])

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Demandes • {{ $centre->display_name ?? '' }}</h1>
    </div>

    @if($demandes->count())
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table mb-0">
            <thead class="thead-light">
                <tr>
                    <th>N° Dossier</th>
                    <th>Demandeur</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($demandes as $demande)
                <tr>
                    <td>{{ $demande->reference ?? '—' }}</td>
                    <td>{{ $demande->requester_name ?? '—' }}</td>
                    <td>{{ optional($demande->created_at)->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($demande->type ?? 'acte') }}</td>
                    <td>{{ ucfirst($demande->status ?? '—') }}</td>
                    <td class="text-end">
                        <a href="{{ route('centre.demandes.show', $demande->id) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                        <form action="{{ route('centre.demandes.validate', $demande->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">Valider</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $demandes->links() }}</div>
    @else
        <div class="card p-4 text-center text-muted">Aucune demande trouvée.</div>
    @endif
</div>
@endsection
