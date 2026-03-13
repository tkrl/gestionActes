<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - MonActe.cm Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: #f5f6f8; font-family: 'Public Sans', sans-serif; }
        .container-main { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .page-header { margin-bottom: 30px; }
        .page-title { font-size: 28px; font-weight: 700; color: #1a1d29; margin-bottom: 5px; }
        .page-subtitle { font-size: 14px; color: #6c757d; }
        .card { border: 1px solid #e9ecef; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .card-header { background-color: #f8f9fa; border-bottom: 1px solid #e9ecef; padding: 20px; }
        .card-body { padding: 20px; }
        .table { margin-bottom: 0; }
        .table thead th { border-bottom: 2px solid #dee2e6; font-weight: 600; color: #495057; text-transform: uppercase; font-size: 12px; background-color: #f8f9fa; }
        .badge { padding: 6px 10px; font-size: 12px; }
        .btn-sm { padding: 4px 8px; font-size: 12px; }
        .material-symbols-outlined { font-size: 18px; vertical-align: middle; }
        .header-top { background: #fff; padding: 15px 20px; border-bottom: 1px solid #e9ecef; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; border-radius: 0; }
    </style>
</head>
<body>
    <div class="header-top">
        <h5 style="margin: 0;">MonActe.cm</h5>
        <form method="POST" action="{{ url('/admin/logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <span class="material-symbols-outlined">logout</span> Déconnexion
            </button>
        </form>
    </div>

    <div class="container-main">
        <div class="page-header">
            <h1 class="page-title">Gestion des utilisateurs</h1>
            <p class="page-subtitle">Gestion de tous les utilisateurs du système</p>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 style="margin: 0;">Liste des utilisateurs</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom complet</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Date d'inscription</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->prenom ?? '' }} {{ $user->nom ?? '' }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'centre' ? 'info' : 'primary') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $user->is_blocked ? 'danger' : 'success' }}">
                                        {{ $user->is_blocked ? 'Bloqué' : 'Actif' }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</td>
                                <td>
                                    <button class="btn btn-outline-info btn-sm" title="Consulter">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                    @if($user->role !== 'admin')
                                    <button class="btn btn-outline-{{ $user->is_blocked ? 'success' : 'danger' }} btn-sm" title="{{ $user->is_blocked ? 'Débloquer' : 'Bloquer' }}">
                                        <span class="material-symbols-outlined">{{ $user->is_blocked ? 'lock_open' : 'lock' }}</span>
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <p class="text-muted">Aucun utilisateur trouvé</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $users->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
