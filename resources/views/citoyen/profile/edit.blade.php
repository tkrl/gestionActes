<!DOCTYPE html>
<html lang="fr" class="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Mon profil — Citoyen</title>

  <!-- Fonts / Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800;900&family=Noto+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 (demandé) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Assets (Vite) -->
  @vite([ 'resources/css/citoyen/profile.css', 'resources/js/citoyen/profile.js'])
</head>

<body class="bg-background-light dark:bg-background-dark text-text-main dark:text-white font-display min-h-screen overflow-x-hidden">
  <!-- Spinner global -->
  <div id="loadingSpinner" class="fixed inset-0 bg-primary/90 backdrop-blur-sm z-[999] flex items-center justify-center hidden">
    <div class="animate-spin rounded-full h-24 w-24 border-b-4 border-yellow-500"></div>
  </div>

  <header class="sticky top-0 z-50 w-full bg-gradient-to-r from-primary to-primary-dark text-white shadow-xl backdrop-blur-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 md:py-5 flex items-center justify-between gap-4">
      <a href="{{ route('dashboard-citoyen') }}" class="flex items-center gap-3 no-underline text-white">
        <div class="size-10 flex items-center justify-center rounded-xl bg-white/10 text-white">
          <span class="material-symbols-outlined">history_edu</span>
        </div>
        <div class="leading-tight">
          <div class="text-lg font-black text-white">MonActe.cm</div>
          <div class="text-xs text-white/90">Tableau de bord citoyen</div>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-6 text-sm font-semibold">
        <a class="text-white/90 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-white/30 rounded-md px-2" href="{{ route('dashboard-citoyen') }}">Dashboard</a>
        <a class="text-white/90 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-white/30 rounded-md px-2" href="{{ route('citoyen.demandes.index') }}">Mes demandes</a>
        <a class="text-white/90 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-white/30 rounded-md px-2" href="{{ route('citoyen.publications.index') }}">Publications</a>
        <a class="text-white/90 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-white/30 rounded-md px-2" href="{{ route('citoyen.guides.judiciaire') }}">Procédure judiciaire</a>
        <a class="text-white/90 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-white/30 rounded-md px-2" href="{{ route('citoyen.profile.edit') }}">Profil</a>
      </nav>

      <div class="flex items-center gap-2 sm:gap-3">
        <div class="hidden sm:flex flex-col items-end leading-tight">
          <div class="text-sm font-bold text-white truncate max-w-[220px]">
            {{ auth()->user()->prenom ?? auth()->user()->name ?? 'Citoyen' }}
          </div>
          <div class="text-xs text-white/90 truncate max-w-[220px]">
            {{ auth()->user()->email ?? '' }}
          </div>
        </div>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-12 mb-12">
    @if (session('success'))
      <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">
        <div class="flex items-start gap-2">
          <span class="material-symbols-outlined text-green-700">check_circle</span>
          <div class="font-semibold">{{ session('success') }}</div>
        </div>
      </div>
    @endif

    @if (session('error'))
      <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800">
        <div class="flex items-start gap-2">
          <span class="material-symbols-outlined text-red-700">error</span>
          <div class="font-semibold">{{ session('error') }}</div>
        </div>
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800">
        <div class="flex items-start gap-2">
          <span class="material-symbols-outlined text-red-700">error</span>
          <div>
            <div class="font-black mb-2">Veuillez corriger les erreurs :</div>
            <ul class="list-disc pl-6 space-y-1">
              @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    @endif

    <div class="space-y-8">
      <!-- SIMPLE HEADER -->
      <div class="bg-white dark:bg-card-dark border-2 border-border-light dark:border-border-dark rounded-3xl p-8 md:p-12 shadow-lg">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-8">
          <div class="flex-shrink-0 w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center">
            <span class="material-symbols-outlined text-5xl text-primary">account_circle</span>
          </div>
          <div class="flex-1 text-center sm:text-left">
            <h1 class="text-4xl md:text-5xl font-black text-text-main dark:text-white mb-2">Paramètres du Compte</h1>
            <p class="text-lg text-text-secondary dark:text-gray-300 font-medium">Gérez vos informations personnelles, votre photo et vos préférences de sécurité</p>
          </div>
        </div>
      </div>

      <!-- FORM CONTAINER -->
      <div class="bg-white dark:bg-card-dark border-2 border-border-light dark:border-border-dark rounded-3xl p-8 md:p-12 shadow-lg">
        <form method="POST" action="{{ route('citoyen.profile.update') }}" enctype="multipart/form-data" class="space-y-10">
          @csrf
          @method('PUT')

          <!-- AVATAR SECTION -->
          <div class="pb-10 border-b-2 border-border-light dark:border-border-dark">
            <h2 class="text-2xl font-black text-text-main dark:text-white mb-2 flex items-center gap-3">
              <span class="material-symbols-outlined text-primary text-3xl">image</span>
              Photo de profil
            </h2>
            <p class="text-base text-text-secondary dark:text-gray-400 mb-8 font-medium">
              Téléchargez une photo de profil (optionnel)
            </p>

            <div class="flex flex-col sm:flex-row items-center gap-8">
              <div id="avatarPreview" class="w-32 h-32 rounded-2xl bg-gradient-to-br from-primary to-primary/70 text-white flex items-center justify-center font-black text-5xl overflow-hidden shadow-lg border-4 border-primary/20 flex-shrink-0">
                @if($user->avatar_path)
                  <img src="{{ \Illuminate\Support\Facades\Storage::url($user->avatar_path) }}" alt="Avatar" class="w-full h-full object-cover">
                @else
                  {{ strtoupper(mb_substr($user->prenom ?? 'C', 0, 1)) }}
                @endif
              </div>

              <div class="flex-1">
                <label class="block cursor-pointer">
                  <input id="avatarInput" type="file" name="avatar" accept="image/*" class="hidden" onchange="previewAvatar(this)">
                  <div class="px-8 py-4 rounded-2xl font-bold bg-primary text-white hover:bg-primary-dark transition-all inline-flex items-center justify-center gap-3 text-lg shadow-lg">
                    <span class="material-symbols-outlined text-2xl">photo_camera</span>
                    Changer la photo
                  </div>
                </label>
                <p class="text-sm text-text-secondary dark:text-gray-400 mt-3 font-medium">PNG/JPG — max 2MB</p>
              </div>
            </div>
          </div>

          <!-- PERSONAL INFO SECTION -->
          <div class="pb-10 border-b-2 border-border-light dark:border-border-dark">
            <h2 class="text-2xl font-black text-text-main dark:text-white mb-2 flex items-center gap-3">
              <span class="material-symbols-outlined text-primary text-3xl">info</span>
              Informations personnelles
            </h2>
            <p class="text-base text-text-secondary dark:text-gray-400 mb-8 font-medium">
              Mettez à jour vos informations de contact
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
              <div>
                <label class="block text-base font-bold text-text-main dark:text-white mb-3">Nom</label>
                <input name="nom" value="{{ old('nom', $user->nom) }}" class="w-full px-5 py-4 rounded-xl text-base border-2 border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" type="text" required>
              </div>
              <div>
                <label class="block text-base font-bold text-text-main dark:text-white mb-3">Prénom</label>
                <input name="prenom" value="{{ old('prenom', $user->prenom) }}" class="w-full px-5 py-4 rounded-xl text-base border-2 border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" type="text" required>
              </div>
              <div>
                <label class="block text-base font-bold text-text-main dark:text-white mb-3">Email</label>
                <input name="email" value="{{ old('email', $user->email) }}" class="w-full px-5 py-4 rounded-xl text-base border-2 border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" type="email" required>
              </div>
              <div>
                <label class="block text-base font-bold text-text-main dark:text-white mb-3">Téléphone</label>
                <input name="telephone" value="{{ old('telephone', $user->telephone) }}" class="w-full px-5 py-4 rounded-xl text-base border-2 border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" type="text" placeholder="Ex: 6 99 00 00 00">
              </div>
              <div class="md:col-span-2">
                <label class="block text-base font-bold text-text-main dark:text-white mb-3">Adresse</label>
                <input name="adresse" value="{{ old('adresse', $user->adresse) }}" class="w-full px-5 py-4 rounded-xl text-base border-2 border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" type="text" placeholder="Votre adresse complète">
              </div>
            </div>
          </div>

          <!-- SECURITY SECTION -->
          <div class="pb-10">
            <h2 class="text-2xl font-black text-text-main dark:text-white mb-2 flex items-center gap-3">
              <span class="material-symbols-outlined text-primary text-3xl">lock</span>
              Sécurité
            </h2>
            <p class="text-base text-text-secondary dark:text-gray-400 mb-8 font-medium">
              Laissez vide si vous ne souhaitez pas modifier votre mot de passe
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
              <div>
                <label class="block text-base font-bold text-text-main dark:text-white mb-3">Nouveau mot de passe</label>
                <input name="password" class="w-full px-5 py-4 rounded-xl text-base border-2 border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" type="password" autocomplete="new-password">
              </div>
              <div>
                <label class="block text-base font-bold text-text-main dark:text-white mb-3">Confirmer le mot de passe</label>
                <input name="password_confirmation" class="w-full px-5 py-4 rounded-xl text-base border-2 border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-main dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all" type="password" autocomplete="new-password">
              </div>
            </div>
          </div>

          <!-- ACTION BUTTONS -->
          <div class="flex flex-col sm:flex-row gap-4 pt-6">
            <button type="submit" class="flex-1 px-8 py-4 rounded-xl font-bold text-base bg-primary text-white hover:bg-primary-dark transition-all inline-flex items-center justify-center gap-3 shadow-lg">
              <span class="material-symbols-outlined text-2xl">save</span>
              Enregistrer
            </button>
            <a href="{{ route('dashboard-citoyen') }}" class="flex-1 px-8 py-4 rounded-xl font-bold text-base bg-gray-100 dark:bg-white/10 text-text-main dark:text-white hover:bg-gray-200 dark:hover:bg-white/15 transition-all inline-flex items-center justify-center gap-3 shadow-md">
              <span class="material-symbols-outlined text-2xl">arrow_back</span>
              Retour
            </a>
          </div>
        </form>
      </div>

    </div>
  </main>

  <footer class="border-t border-border-light dark:border-border-dark mt-10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 text-center text-sm text-text-secondary dark:text-gray-400">
    © {{ date('Y') }} MonActe.cm — État Civil Numérique.
  </div>
</footer>


</body>
</html>
