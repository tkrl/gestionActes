@extends('layouts.admin')

@section('title', 'Archives - MonActe.cm')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <span class="material-symbols-outlined me-2">archive</span>
                        Archives des Actes
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Numéro d'Acte</th>
                                    <th>Type</th>
                                    <th>Centre</th>
                                    <th>Utilisateur</th>
                                    <th>Date de création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($archives ?? [] as $acte)
                                <tr>
                                    <td>{{ $acte->id }}</td>
                                    <td>{{ $acte->numero_acte }}</td>
                                    <td>{{ $acte->type_acte }}</td>
                                    <td>{{ $acte->centre->nom ?? 'N/A' }}</td>
                                    <td>{{ $acte->user->name ?? 'N/A' }}</td>
                                    <td>{{ $acte->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary">Voir</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Aucune archive trouvée</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
