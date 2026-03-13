<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo $__env->yieldContent('title', 'MonActe.cm'); ?></title>

  <!-- Fonts / Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Vite Assets -->
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/citoyen/citoyen.css', 'resources/js/citoyen/citoyen.js']); ?>

  <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <h1>MonActe.cm</h1>
      <p>Citoyen vérifié</p>
    </div>

    <div class="sidebar-user">
      <div class="sidebar-user-name"><?php echo e(auth()->user()->prenom ?? auth()->user()->name ?? 'Jean'); ?> <?php echo e(auth()->user()->nom ?? 'Dupont'); ?></div>
      <span class="sidebar-user-badge">Citoyen vérifié</span>
    </div>

    <div class="sidebar-menu">
      <div class="sidebar-menu-title">MENU PRINCIPAL</div>

      <a href="<?php echo e(route('dashboard-citoyen')); ?>" class="sidebar-menu-item <?php if(Route::currentRouteName() == 'dashboard-citoyen'): ?> active <?php endif; ?>">
        <span class="material-symbols-outlined">dashboard</span>
        Tableau de bord
      </a>

      <a href="<?php echo e(route('citoyen.demandes.index')); ?>" class="sidebar-menu-item <?php if(str_contains(Route::currentRouteName(), 'demandes')): ?> active <?php endif; ?>">
        <span class="material-symbols-outlined">description</span>
        Mes demandes
      </a>


      <a href="<?php echo e(route('citoyen.guides.judiciaire')); ?>" class="sidebar-menu-item <?php if(str_contains(Route::currentRouteName(), 'guides')): ?> active <?php endif; ?>">
        <span class="material-symbols-outlined">gavel</span>
        Procédure judiciaire
      </a>

      <a href="<?php echo e(route('citoyen.profile.edit')); ?>" class="sidebar-menu-item <?php if(str_contains(Route::currentRouteName(), 'profile')): ?> active <?php endif; ?>">
        <span class="material-symbols-outlined">person</span>
        Profil & Documents
      </a>

      <div class="sidebar-support">
        <div class="sidebar-support-title">SUPPORT</div>
        <div class="sidebar-support-text">
          Besoin d'aide ? Notre équipe est là pour vous accompagner.
        </div>
        <a href="#" class="sidebar-menu-item">
          <span class="material-symbols-outlined">help</span>
          Centre d'aide
        </a>
        <a href="#" class="sidebar-menu-item">
          <span class="material-symbols-outlined">settings</span>
          Paramètres
        </a>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Header -->
    <div class="main-header">
      <div class="greeting">
        <h2><?php echo $__env->yieldContent('page-title', 'Bonjour, ' . (auth()->user()->prenom ?? 'Jean')); ?></h2>
        <p><?php echo $__env->yieldContent('page-description', 'Voici ce qui se passe avec vos actes d\'état civil aujourd\'hui.'); ?></p>
      </div>

      <div class="header-actions">
        <?php echo $__env->yieldContent('header-actions'); ?>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
          <?php echo csrf_field(); ?>
          <button type="submit" class="btn-outline">
            <span class="material-symbols-outlined" style="font-size: 18px;">logout</span>
            Déconnexion
          </button>
        </form>
      </div>
    </div>

    <!-- Alerts -->
    <?php if(session('success')): ?>
      <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
      <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($err); ?></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- Content -->
    <?php echo $__env->yieldContent('content'); ?>

    <!-- Footer -->
    <div class="footer">
      © <?php echo e(date('Y')); ?> MonActe.cm - Plateforme Nationale de l'État Civil au Cameroun. Tous droits réservés.
    </div>
  </div>

  <!-- Mobile menu toggle button -->
  <button id="sidebarToggle" class="btn-outline" style="position: fixed; bottom: 20px; right: 20px; display: none; z-index: 1001;">
    <span class="material-symbols-outlined">menu</span>
  </button>

  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\PRINCESSE\Monacte\resources\views/citoyen/layouts/citoyen.blade.php ENDPATH**/ ?>