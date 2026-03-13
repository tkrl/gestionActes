<?php $__env->startSection('title', 'Mes demandes — Citoyen'); ?>

<?php $__env->startSection('page-title', 'Mes demandes'); ?>
<?php $__env->startSection('page-description', 'Consultez l’état de vos demandes : en attente, validée, rejetée.'); ?>

<?php $__env->startSection('header-actions'); ?>
  <button id="openRequestTypeModal" class="btn-primary">
    <span class="material-symbols-outlined">add</span>
    Nouvelle demande
  </button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
  <!-- Main list -->
  <div class="col-lg-8">
    <div class="content-card">
      <div class="content-card-header">
        <h2>Liste des demandes</h2>
        <form method="GET" class="d-flex gap-2">
          <input type="text" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Rechercher..." style="width: 200px;">
          <button type="submit" class="btn-primary" style="padding: 8px 16px;">Rechercher</button>
        </form>
      </div>

      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Référence</th>
              <th>Type</th>
              <th>Date</th>
              <th>Centre</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $demandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $demande): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td><strong><?php echo e($demande->reference); ?></strong></td>
                <td><?php echo e($demande->type_label); ?></td>
                <td><?php echo e($demande->created_at?->format('d/m/Y')); ?></td>
                <td><?php echo e($demande->centre?->name ?? '—'); ?></td>
                <td>
                  <?php
                    $statusClass = match($demande->status) {
                      \App\Models\Demande::STATUS_VALIDEE, \App\Models\Demande::STATUS_DISPONIBLE => 'validated',
                      \App\Models\Demande::STATUS_REJETEE => 'rejected',
                      \App\Models\Demande::STATUS_PIECES_MANQUANTES => 'info',
                      default => 'pending',
                    };
                  ?>
                  <span class="status-badge <?php echo e($statusClass); ?>">
                    <?php echo e($demande->status_label); ?>

                  </span>
                </td>
                <td>
                  <a href="<?php echo e(route('citoyen.demandes.show', $demande)); ?>" class="action-btn">Détails</a>
                  <?php if($demande->isDownloadable()): ?>
                    <a href="<?php echo e(route('citoyen.demandes.pdf', $demande)); ?>" class="action-btn ms-2">PDF</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                  Aucune demande trouvée.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="mt-4">
        <?php echo e($demandes->links()); ?>

      </div>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="col-lg-4">
    <div class="content-card">
      <h2 class="h5 mb-4">Statistiques</h2>

      <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded mb-2">
          <span>Total</span>
          <span class="fw-bold"><?php echo e($stats['total'] ?? 0); ?></span>
        </div>
        <div class="d-flex justify-content-between align-items-center p-3 bg-warning bg-opacity-10 rounded mb-2">
          <span>En attente</span>
          <span class="fw-bold"><?php echo e($stats['en_attente'] ?? 0); ?></span>
        </div>
        <div class="d-flex justify-content-between align-items-center p-3 bg-success bg-opacity-10 rounded mb-2">
          <span>Validées</span>
          <span class="fw-bold"><?php echo e($stats['validee'] ?? 0); ?></span>
        </div>
        <div class="d-flex justify-content-between align-items-center p-3 bg-danger bg-opacity-10 rounded mb-2">
          <span>Rejetées</span>
          <span class="fw-bold"><?php echo e($stats['rejetee'] ?? 0); ?></span>
        </div>
      </div>

      <h2 class="h5 mb-3">Filtres rapides</h2>
      <div class="d-flex flex-column gap-2">
        <?php
          $statuses = [
            null => ['label' => 'Toutes les demandes', 'count' => $stats['total'] ?? 0],
            \App\Models\Demande::STATUS_EN_ATTENTE => ['label' => 'En attente', 'count' => $stats['en_attente'] ?? 0],
            \App\Models\Demande::STATUS_VALIDEE => ['label' => 'Validées', 'count' => $stats['validee'] ?? 0],
            \App\Models\Demande::STATUS_REJETEE => ['label' => 'Rejetées', 'count' => $stats['rejetee'] ?? 0],
          ];
        ?>
        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $isActive = ($status === $key) || ($status === null && $key === null);
            $url = $key
                ? route('citoyen.demandes.index', array_filter(['status' => $key, 'q' => $q]))
                : route('citoyen.demandes.index', array_filter(['q' => $q]));
          ?>
          <a href="<?php echo e($url); ?>"
             class="text-decoration-none p-2 rounded <?php echo e($isActive ? 'bg-primary text-white' : 'text-secondary hover-bg-light'); ?>">
            <?php echo e($meta['label']); ?> (<?php echo e($meta['count']); ?>)
          </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="requestTypeModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Effectuer une demande</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Sélectionnez le type de demande à effectuer.</p>
        <div class="d-grid gap-3">
          <a href="<?php echo e(route('citoyen.demandes.acte.create')); ?>" class="btn btn-primary">Demande à établir un acte</a>
          <a href="<?php echo e(route('citoyen.demandes.duplicata.create')); ?>" class="btn btn-outline-primary">Demander un duplicata</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('openRequestTypeModal').addEventListener('click', function() {
  var modal = new bootstrap.Modal(document.getElementById('requestTypeModal'));
  modal.show();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('citoyen.layouts.citoyen', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kali/Musique/Monacte/resources/views/citoyen/demandes/index.blade.php ENDPATH**/ ?>