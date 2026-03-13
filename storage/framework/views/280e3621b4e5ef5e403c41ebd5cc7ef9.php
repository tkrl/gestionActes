<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>Procédure judiciaire — Citoyen</title>

  <!-- Fonts / Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            'sans': ['Inter', 'system-ui', 'sans-serif'],
          }
        }
      }
    }
  </script>

  <style>
    .timeline-item {
      position: relative;
    }
    .timeline-item:not(:last-child)::before {
      content: '';
      position: absolute;
      left: 24px;
      top: 48px;
      bottom: -24px;
      width: 2px;
      background: linear-gradient(to bottom, #3b82f6, #10b981, #f59e0b, #8b5cf6);
    }
    .step-card {
      transition: all 0.3s ease;
    }
    .step-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .flag-cameroon {
      background: linear-gradient(to bottom, #007a33 33%, #ce1126 33%, #fcd116 66%);
      border-radius: 4px;
    }
  </style>
</head>

<body class="bg-gray-50 font-sans">
  <!-- Loading Spinner -->
  <div id="loadingSpinner" class="fixed inset-0 bg-blue-600/90 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="animate-spin rounded-full h-16 w-16 border-4 border-white border-t-transparent"></div>
  </div>

  <!-- Header -->
  <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center gap-4">
          <a href="<?php echo e(route('dashboard-citoyen')); ?>" class="flex items-center gap-3 text-decoration-none">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
              <span class="material-symbols-outlined text-blue-600">history_edu</span>
            </div>
            <div>
              <div class="text-lg font-bold text-gray-900">MonActe.cm</div>
              <div class="text-xs text-gray-500">État Civil Numérique</div>
            </div>
          </a>
        </div>

        <nav class="hidden md:flex items-center gap-8">
          <a href="<?php echo e(route('dashboard-citoyen')); ?>" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Dashboard</a>
          <a href="<?php echo e(route('citoyen.demandes.index')); ?>" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Mes demandes</a>
          <a href="<?php echo e(route('citoyen.guides.judiciaire')); ?>" class="text-blue-600 font-semibold">Procédure judiciaire</a>
          <a href="<?php echo e(route('citoyen.profile.edit')); ?>" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Profil</a>
        </nav>

        <div class="flex items-center gap-3">
          <div class="hidden sm:block text-right">
            <div class="text-sm font-semibold text-gray-900">
              <?php echo e(auth()->user()->prenom ?? auth()->user()->name ?? 'Citoyen'); ?>

            </div>
            <div class="text-xs text-gray-500">
              <?php echo e(auth()->user()->email ?? ''); ?>

            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Alert Messages -->
    <?php if(session('success')): ?>
    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined text-green-600">check_circle</span>
        <div class="text-green-800 font-medium"><?php echo e(session('success')); ?></div>
      </div>
    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined text-red-600">error</span>
        <div class="text-red-800 font-medium"><?php echo e(session('error')); ?></div>
      </div>
    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined text-red-600">error</span>
        <div>
          <div class="font-semibold text-red-800 mb-2">Veuillez corriger les erreurs suivantes :</div>
          <ul class="text-red-700 text-sm space-y-1">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li>• <?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 rounded-2xl p-8 mb-8 text-white shadow-xl">
      <div class="flex flex-col lg:flex-row items-center gap-8">
        <div class="flex-shrink-0">
          <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
            <span class="material-symbols-outlined text-4xl">gavel</span>
          </div>
        </div>
        <div class="flex-1 text-center lg:text-left">
          <div class="flex items-center justify-center lg:justify-start gap-3 mb-4">
            <div class="flag-cameroon w-8 h-6 flex items-center justify-center text-xs font-bold text-white">
              🇨🇲
            </div>
            <span class="text-sm font-medium text-blue-100">
              République du Cameroun - État Civil
            </span>
          </div>
          <h1 class="text-3xl md:text-4xl lg:text-5xl font-black mb-4 leading-tight">
            Guide de la procédure judiciaire
          </h1>
          <p class="text-xl text-blue-100 leading-relaxed max-w-2xl">
            Reconstitution d'actes d'état civil par voie judiciaire.
            Suivez ce guide étape par étape pour mener à bien votre démarche.
          </p>
        </div>
      </div>

      <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
        <a href="<?php echo e(route('citoyen.guides.judiciaire.pdf')); ?>"
           class="px-8 py-4 bg-white text-blue-600 font-bold rounded-xl hover:bg-gray-50 transition-all duration-200 inline-flex items-center justify-center gap-3 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
          <span class="material-symbols-outlined">download</span>
          Télécharger le guide PDF
        </a>
        <a href="<?php echo e(route('dashboard-citoyen')); ?>"
           class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-bold rounded-xl hover:bg-white/20 transition-all duration-200 inline-flex items-center justify-center gap-3 border border-white/20">
          <span class="material-symbols-outlined">arrow_back</span>
          Retour au tableau de bord
        </a>
      </div>
    </div>

    <!-- Timeline Section -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
      <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-6 border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
          <span class="material-symbols-outlined text-blue-600">timeline</span>
          Étapes de la procédure
        </h2>
        <p class="text-gray-600 mt-2">Suivez ces 4 étapes pour reconstituer votre acte par voie judiciaire</p>
      </div>

      <div class="p-8">
        <div class="space-y-8">
          <!-- Étape 1 -->
          <div class="timeline-item flex gap-6">
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center shadow-lg">
                <span class="text-white font-bold text-lg">1</span>
              </div>
            </div>
            <div class="flex-1 step-card bg-blue-50 border border-blue-200 rounded-xl p-6">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                  <span class="material-symbols-outlined text-blue-600">folder_open</span>
                </div>
                <div class="flex-1">
                  <h3 class="text-xl font-bold text-blue-900 mb-3">Constitution du dossier</h3>
                  <p class="text-blue-800 mb-4">Rassemblez tous les documents nécessaires avant de déposer votre requête.</p>
                  <div class="grid md:grid-cols-2 gap-3">
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-blue-600 mt-0.5">check_circle</span>
                      <span class="text-blue-800">Pièces d'identité du demandeur et des parents</span>
                    </div>
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-blue-600 mt-0.5">check_circle</span>
                      <span class="text-blue-800">Documents prouvant l'existence de la naissance</span>
                    </div>
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-blue-600 mt-0.5">check_circle</span>
                      <span class="text-blue-800">Attestations et déclarations de témoins</span>
                    </div>
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-blue-600 mt-0.5">check_circle</span>
                      <span class="text-blue-800">Documents demandés par le centre d'état civil</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Étape 2 -->
          <div class="timeline-item flex gap-6">
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center shadow-lg">
                <span class="text-white font-bold text-lg">2</span>
              </div>
            </div>
            <div class="flex-1 step-card bg-green-50 border border-green-200 rounded-xl p-6">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                  <span class="material-symbols-outlined text-green-600">account_balance</span>
                </div>
                <div class="flex-1">
                  <h3 class="text-xl font-bold text-green-900 mb-3">Dépôt de la requête au tribunal</h3>
                  <p class="text-green-800 mb-4">Déposez votre demande auprès de la juridiction territorialement compétente.</p>
                  <div class="grid md:grid-cols-1 gap-3">
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-green-600 mt-0.5">check_circle</span>
                      <span class="text-green-800">Déposer une requête auprès du tribunal compétent</span>
                    </div>
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-green-600 mt-0.5">check_circle</span>
                      <span class="text-green-800">Joindre le dossier complet avec tous les justificatifs</span>
                    </div>
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-green-600 mt-0.5">check_circle</span>
                      <span class="text-green-800">Conserver le récépissé et le numéro de dossier attribué</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Étape 3 -->
          <div class="timeline-item flex gap-6">
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center shadow-lg">
                <span class="text-white font-bold text-lg">3</span>
              </div>
            </div>
            <div class="flex-1 step-card bg-yellow-50 border border-yellow-200 rounded-xl p-6">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                  <span class="material-symbols-outlined text-yellow-600">schedule</span>
                </div>
                <div class="flex-1">
                  <h3 class="text-xl font-bold text-yellow-900 mb-3">Audience et décision judiciaire</h3>
                  <p class="text-yellow-800 mb-4">Participez à l'audience et obtenez la décision du tribunal.</p>
                  <div class="grid md:grid-cols-1 gap-3">
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-yellow-600 mt-0.5">check_circle</span>
                      <span class="text-yellow-800">Vous présenter à l'audience si vous êtes convoqué</span>
                    </div>
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-yellow-600 mt-0.5">check_circle</span>
                      <span class="text-yellow-800">Présenter les témoignages et justificatifs demandés</span>
                    </div>
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-yellow-600 mt-0.5">check_circle</span>
                      <span class="text-yellow-800">Obtenir le jugement ou l'ordonnance du tribunal</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Étape 4 -->
          <div class="timeline-item flex gap-6">
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center shadow-lg">
                <span class="text-white font-bold text-lg">4</span>
              </div>
            </div>
            <div class="flex-1 step-card bg-purple-50 border border-purple-200 rounded-xl p-6">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                  <span class="material-symbols-outlined text-purple-600">how_to_reg</span>
                </div>
                <div class="flex-1">
                  <h3 class="text-xl font-bold text-purple-900 mb-3">Transcription au centre d'état civil</h3>
                  <p class="text-purple-800 mb-4">Finalisez la procédure auprès du centre d'état civil avec la décision judiciaire.</p>
                  <div class="grid md:grid-cols-1 gap-3">
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-purple-600 mt-0.5">check_circle</span>
                      <span class="text-purple-800">Vous rendre au centre d'état civil avec la décision de justice</span>
                    </div>
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-purple-600 mt-0.5">check_circle</span>
                      <span class="text-purple-800">Demander la transcription ou reconstitution de l'acte</span>
                    </div>
                    <div class="flex items-start gap-3">
                      <span class="material-symbols-outlined text-purple-600 mt-0.5">check_circle</span>
                      <span class="text-purple-800">Suivre l'émission et procéder au retrait du nouvel acte</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Important Information -->
    <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-2xl p-8 mb-8">
      <div class="flex items-start gap-4">
        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
          <span class="material-symbols-outlined text-amber-600 text-2xl">warning</span>
        </div>
        <div class="flex-1">
          <h3 class="text-xl font-bold text-amber-900 mb-4">Informations importantes</h3>
          <div class="space-y-4 text-amber-800">
            <div class="flex items-start gap-3">
              <span class="material-symbols-outlined text-amber-600 mt-0.5">info</span>
              <div>
                <strong>Adaptation locale :</strong> Les exigences exactes peuvent varier selon la juridiction
                et le centre d'état civil concerné. Vérifiez toujours auprès des autorités compétentes.
              </div>
            </div>
            <div class="flex items-start gap-3">
              <span class="material-symbols-outlined text-amber-600 mt-0.5">schedule</span>
              <div>
                <strong>Délais :</strong> Les procédures judiciaires peuvent prendre plusieurs semaines à plusieurs mois.
                Soyez patient et suivez régulièrement l'évolution de votre dossier.
              </div>
            </div>
            <div class="flex items-start gap-3">
              <span class="material-symbols-outlined text-amber-600 mt-0.5">support</span>
              <div>
                <strong>Assistance :</strong> En cas de difficulté, contactez le centre d'état civil de votre région
                ou consultez un professionnel du droit pour vous accompagner.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Section -->
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
      <div class="max-w-2xl mx-auto">
        <h3 class="text-2xl font-bold text-gray-900 mb-4">Besoin d'aide supplémentaire ?</h3>
        <p class="text-gray-600 mb-8">
          Notre équipe est là pour vous accompagner dans vos démarches administratives.
          N'hésitez pas à nous contacter pour toute question.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <a href="<?php echo e(route('citoyen.demandes.index')); ?>"
             class="px-8 py-4 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-all duration-200 inline-flex items-center justify-center gap-3 shadow-lg hover:shadow-xl">
            <span class="material-symbols-outlined">description</span>
            Voir mes demandes
          </a>
          <a href="<?php echo e(route('citoyen.profile.edit')); ?>"
             class="px-8 py-4 bg-gray-100 text-gray-900 font-bold rounded-xl hover:bg-gray-200 transition-all duration-200 inline-flex items-center justify-center gap-3">
            <span class="material-symbols-outlined">person</span>
            Mon profil
          </a>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="text-center">
        <div class="flex items-center justify-center gap-3 mb-4">
          <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
            <span class="material-symbols-outlined text-sm">history_edu</span>
          </div>
          <span class="font-bold text-lg">MonActe.cm</span>
        </div>
        <p class="text-gray-400 text-sm">
          © <?php echo e(date('Y')); ?> État Civil Numérique du Cameroun - Tous droits réservés
        </p>
      </div>
    </div>
  </footer>

</body>
</html>
<?php /**PATH /home/kali/Musique/Monacte/resources/views/citoyen/guides/judiciaire.blade.php ENDPATH**/ ?>