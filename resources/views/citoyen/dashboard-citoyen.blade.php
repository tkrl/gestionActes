@extends('citoyen.layouts.citoyen')

@section('title', 'Tableau de bord — Citoyen')

@section('header-actions')
  <button id="openRequestTypeModal" class="btn-primary">
    <span class="material-symbols-outlined">add</span>
    Nouvelle demande
  </button>
@endsection

@section('content')
  <!-- Stats Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-header">
        <div class="stat-icon primary">
          <span class="material-symbols-outlined">description</span>
        </div>
        <span class="stat-number">{{ $stats['total'] ?? 0 }}</span>
      </div>
      <div class="stat-label">Demandes totales</div>
      <div class="stat-desc">Historique complet</div>
    </div>

    <div class="stat-card">
      <div class="stat-header">
        <div class="stat-icon warning">
          <span class="material-symbols-outlined">schedule</span>
        </div>
        <span class="stat-number">{{ $stats['en_attente'] ?? 0 }}</span>
      </div>
      <div class="stat-label">En attente</div>
      <div class="stat-desc">En attente de traitement</div>
    </div>

    <div class="stat-card">
      <div class="stat-header">
        <div class="stat-icon success">
          <span class="material-symbols-outlined">check_circle</span>
        </div>
        <span class="stat-number">{{ $stats['validee'] ?? 0 }}</span>
      </div>
      <div class="stat-label">Validées</div>
      <div class="stat-desc">Prêtes / disponibles</div>
    </div>

    <div class="stat-card">
      <div class="stat-header">
        <div class="stat-icon danger">
          <span class="material-symbols-outlined">cancel</span>
        </div>
        <span class="stat-number">{{ $stats['rejetee'] ?? 0 }}</span>
      </div>
      <div class="stat-label">Rejetées</div>
      <div class="stat-desc">À corriger / réintroduire</div>
    </div>
  </div>

  <!-- Recent Requests -->
  <div class="recent-requests content-card">
    <div class="recent-header">
      <h3>Demandes récentes</h3>
      <a href="{{ route('citoyen.demandes.index') }}">Voir toutes →</a>
    </div>

    <table class="requests-table">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Type d'acte</th>
          <th>Date de dépôt</th>
          <th>Mairie concernée</th>
          <th>Statut</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentDemandes as $demande)
          <tr>
            <td><strong>{{ $demande->reference }}</strong></td>
            <td>{{ $demande->type_label }}</td>
            <td>{{ $demande->created_at?->format('d M Y') }}</td>
            <td>{{ $demande->centre?->name ?? '—' }}</td>
            <td>
              @php
                $statusClass = match($demande->status) {
                  \App\Models\Demande::STATUS_VALIDEE, \App\Models\Demande::STATUS_DISPONIBLE => 'validated',
                  \App\Models\Demande::STATUS_REJETEE => 'rejected',
                  default => 'pending',
                };
              @endphp
              <span class="status-badge {{ $statusClass }}">
                {{ $demande->status_label }}
              </span>
            </td>
            <td>
              <a href="{{ route('citoyen.demandes.show', $demande) }}" class="action-btn">
                Détails →
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align: center; padding: 40px; color: var(--gray-500);">
              Aucune demande pour le moment.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    @if($recentDemandes->count() > 0)
      <div style="padding: 16px 20px; border-top: 1px solid var(--gray-200); color: var(--gray-500); font-size: 0.85rem;">
        Affichage de {{ $recentDemandes->count() }} sur {{ $stats['total'] ?? 0 }} demandes
      </div>
    @endif
  </div>

  <!-- Modal Bootstrap: choix type de demande -->
  <div class="modal fade" id="requestTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Effectuer une demande</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <p class="text-sm text-secondary">Sélectionnez le type de demande à effectuer.</p>
          <div class="d-grid gap-3 mt-3">
            <a href="{{ route('citoyen.demandes.acte.create') }}" class="btn btn-primary btn-lg">
              Demande à établir un acte
            </a>
            <a href="{{ route('citoyen.demandes.duplicata.create') }}" class="btn btn-outline-primary btn-lg">
              Demander un duplicata
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.getElementById('openRequestTypeModal').addEventListener('click', function() {
    var modal = new bootstrap.Modal(document.getElementById('requestTypeModal'));
    modal.show();
  });
</script>
@endpush
