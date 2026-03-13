@extends('citoyen.layouts.citoyen')

@section('title', 'Détails demande — Citoyen')

@section('page-title', $demande->type_label)
@section('page-description', "Référence : {$demande->reference} — Suivi : {$demande->tracking_number}")

@section('header-actions')
  <a href="{{ route('citoyen.demandes.index') }}" class="btn-outline">
    <span class="material-symbols-outlined">arrow_back</span>
    Retour
  </a>
  @if($demande->isDownloadable())
    <a href="{{ route('citoyen.demandes.pdf', $demande) }}" class="btn-primary">
      <span class="material-symbols-outlined">download</span>
      Télécharger PDF
    </a>
  @endif
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <!-- Status Card -->
    <div class="content-card">
      <div class="d-flex justify-content-between align-items-center">
        @php
          $statusClass = match($demande->status) {
            \App\Models\Demande::STATUS_VALIDEE, \App\Models\Demande::STATUS_DISPONIBLE => 'validated',
            \App\Models\Demande::STATUS_REJETEE => 'rejected',
            \App\Models\Demande::STATUS_PIECES_MANQUANTES => 'info',
            default => 'pending',
          };
        @endphp
        <span class="status-badge {{ $statusClass }}">{{ $demande->status_label }}</span>
        <span class="text-muted">Créée le {{ $demande->created_at?->format('d/m/Y à H:i') }}</span>
      </div>

      @if($demande->status === \App\Models\Demande::STATUS_REJETEE && $demande->rejection_reason)
        <div class="alert alert-danger mt-4 mb-0">
          <strong>Motif de rejet :</strong> {{ $demande->rejection_reason }}
        </div>
      @endif

      @if($demande->status === \App\Models\Demande::STATUS_PIECES_MANQUANTES)
        <div class="alert alert-warning mt-4 mb-0">
          <strong>Pièces manquantes :</strong>
          @if(!empty($demande->missing_documents))
            <ul class="mt-2 mb-0">
              @foreach($demande->missing_documents as $doc)
                <li>{{ $doc }}</li>
              @endforeach
            </ul>
          @else
            <p class="mt-2 mb-0">Connectez-vous régulièrement pour voir la liste des pièces demandées.</p>
          @endif
          <div class="mt-3 d-flex gap-2">
            @if($demande->type === \App\Models\Demande::TYPE_ACTE)
            <a href="{{ route('citoyen.demandes.acte.create', ['demande_id' => $demande->id]) }}" class="btn btn-primary">
              Remplir/Compléter la demande d'acte
            </a>
            @elseif($demande->type === \App\Models\Demande::TYPE_DUPLICATA)
            <a href="{{ route('citoyen.demandes.duplicata.create', ['demande_id' => $demande->id]) }}" class="btn btn-primary">
              Remplir/Compléter la demande de duplicata
            </a>
            @endif
            <a href="{{ route('citoyen.demandes.missing.edit', $demande) }}" class="btn btn-warning">
              Ajouter des pièces complémentaires
            </a>
          </div>
        </div>
      @endif
    </div>

    <!-- Informations -->
    <div class="content-card">
      <div class="content-card-header">
        <h2>Informations de la demande</h2>
      </div>

      @php($p = $demande->payload ?? [])

      @if($demande->type === \App\Models\Demande::TYPE_DUPLICATA)
        <div class="row">
          <div class="col-md-6 mb-3">
            <strong>Numéro acte original :</strong><br>
            {{ $p['original_act_number'] ?? '—' }}
          </div>
          <div class="col-md-6 mb-3">
            <strong>Date délivrance :</strong><br>
            {{ $p['original_issue_date'] ?? '—' }}
          </div>
          <div class="col-md-6 mb-3">
            <strong>Motif :</strong><br>
            {{ $p['reason'] ?? '—' }} {{ isset($p['reason_other']) ? '— '.$p['reason_other'] : '' }}
          </div>
          <div class="col-md-6 mb-3">
            <strong>Mode de retrait :</strong><br>
            {{ $p['delivery_mode'] ?? '—' }}
          </div>
        </div>
      @else
        <div class="row">
          <div class="col-md-6 mb-3">
            <strong>Nom enfant :</strong><br>
            {{ $p['child_last_name'] ?? '—' }}
          </div>
          <div class="col-md-6 mb-3">
            <strong>Prénom enfant :</strong><br>
            {{ $p['child_first_name'] ?? '—' }}
          </div>
          <div class="col-md-6 mb-3">
            <strong>Sexe :</strong><br>
            {{ ($p['child_gender'] ?? '') === 'F' ? 'Féminin' : (($p['child_gender'] ?? '') === 'M' ? 'Masculin' : '—') }}
          </div>
          <div class="col-md-6 mb-3">
            <strong>Date naissance :</strong><br>
            {{ $p['child_birth_date'] ?? '—' }}
          </div>
          <div class="col-12 mb-3">
            <strong>Lieu naissance :</strong><br>
            {{ $p['child_birth_place'] ?? '—' }}
          </div>
          <div class="col-12 mb-3">
            <strong>Parents :</strong><br>
            Mère : {{ $p['mother_last_name'] ?? '—' }} {{ $p['mother_first_name'] ?? '' }}<br>
            Père : {{ $p['father_last_name'] ?? '—' }} {{ $p['father_first_name'] ?? '' }}
          </div>
          <div class="col-12">
            <strong>Localisation :</strong><br>
            {{ $p['birth_region'] ?? '—' }} / {{ $p['birth_department'] ?? '—' }} /
            {{ $p['birth_commune'] ?? '—' }} / {{ $p['birth_locality'] ?? '—' }}
          </div>
        </div>
      @endif
    </div>

    <!-- Pièces -->
    <div class="content-card">
      <div class="content-card-header">
        <h2>Pièces justificatives</h2>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <strong>Pièces attendues :</strong>
          @if(!empty($demande->required_documents))
            <ul class="mt-2">
              @foreach($demande->required_documents as $doc)
                <li>{{ $doc }}</li>
              @endforeach
            </ul>
          @else
            <p class="text-muted mt-2">—</p>
          @endif
        </div>

        <div class="col-md-6 mb-3">
          <strong>Fichiers transmis :</strong>
          <div class="mt-2">
            <div>Pièces principales : {{ $demande->uploaded_documents_path ? '✅' : '❌' }}</div>
            <div>Pièces complémentaires : {{ $demande->extra_documents_path ? '✅' : '❌' }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Historique -->
    @if(!$demande->statusHistories->isEmpty())
      <div class="content-card">
        <div class="content-card-header">
          <h2>Historique</h2>
        </div>

        <div class="timeline">
          @foreach($demande->statusHistories as $h)
            <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
              <div class="flex-shrink-0">
                <span class="badge bg-secondary">{{ $h->created_at?->format('d/m/Y H:i') }}</span>
              </div>
              <div>
                <strong>{{ $h->status }}</strong>
                @if($h->comment)
                  <p class="mb-0 text-muted">{{ $h->comment }}</p>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</div>
@endsection
