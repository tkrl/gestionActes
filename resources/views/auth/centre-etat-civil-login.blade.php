<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion Centre d'État Civil | MonActe.cm</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    @vite(['resources/css/auth-citoyen.css', 'resources/js/auth-citoyen.js'])
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-[#0d121b] antialiased">

<div class="flex min-h-screen w-full flex-col lg:flex-row overflow-hidden">
    <!-- Panneau gauche - Bleu Ciel -->
    <div class="relative hidden lg:flex lg:w-1/2 flex-col justify-between bg-sky-600 p-12 overflow-hidden">
        <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative z-10 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white shadow-lg">
                <span class="material-symbols-outlined text-sky-600 text-3xl">policy</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-white">MonActe.cm</h1>
        </div>

        <div class="relative z-10 flex flex-col items-start gap-6 max-w-md">
            <div class="rounded-full bg-white/20 px-4 py-1 text-sm font-medium text-white backdrop-blur-md">
                Plateforme Officielle - République du Cameroun
            </div>
            <h2 class="text-4xl font-extrabold leading-tight text-white">Connectez-vous à votre centre d'état civil.</h2>
            <p class="text-lg text-white/80">Gérez vos actes de naissance et délivrez les documents en toute sécurité.</p>
        </div>

        <div class="relative z-10 flex items-center gap-2 text-white/60 text-sm">
            <span class="material-symbols-outlined text-sm">verified_user</span>
            <span>Système hautement sécurisé par authentification d'État</span>
        </div>
    </div>

    <!-- Panneau droit -->
    <div class="flex flex-1 flex-col items-center justify-center bg-background-light px-6 py-12 dark:bg-background-dark">
        <div class="mb-8 flex items-center gap-2 lg:hidden">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-600 text-white">
                <span class="material-symbols-outlined">policy</span>
            </div>
            <span class="text-xl font-bold dark:text-white">MonActe.cm</span>
        </div>

        <div class="w-full max-w-[440px] rounded-2xl bg-white p-8 shadow-[0_20px_50px_rgba(2,132,199,0.08)] dark:bg-[#1c2433] dark:shadow-none">
            <div class="mb-10 text-center">
                <h3 class="text-2xl font-bold text-[#0d121b] dark:text-white">Accès Centre d'État Civil</h3>
                <p class="mt-2 text-sm text-[#4c669a] dark:text-gray-400">Connectez-vous avec les informations de votre centre</p>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 border-l-4 border-green-500 text-green-700 text-sm rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 text-sm rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 text-sm rounded">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('centre-etat-civil.login.attempt') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Code du Centre -->
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold text-[#0d121b] dark:text-gray-200">Code du Centre *</label>
                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400 group-focus-within:text-sky-600 transition-colors">key</span>
                        <input class="w-full rounded-xl border border-[#cfd7e7] bg-white py-3.5 pl-12 pr-4 text-base transition-all focus:border-sky-600 focus:ring-4 focus:ring-sky-600/10 dark:border-[#2d3a54] dark:bg-[#101622] dark:text-white outline-none uppercase"
                               name="code_centre" value="{{ old('code_centre') }}" placeholder="Ex: YD3001 ou TEST0001" required type="text"
                               maxlength="50"/>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Code comme indiqué par votre administrateur</p>
                </div>

                <!-- Nom du Centre d'État Civil -->
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold text-[#0d121b] dark:text-gray-200">Nom du Centre d'État Civil *</label>
                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400 group-focus-within:text-sky-600 transition-colors">business</span>
                        <input class="w-full rounded-xl border border-[#cfd7e7] bg-white py-3.5 pl-12 pr-4 text-base transition-all focus:border-sky-600 focus:ring-4 focus:ring-sky-600/10 dark:border-[#2d3a54] dark:bg-[#101622] dark:text-white outline-none"
                               name="nom_centre" value="{{ old('nom_centre') }}" placeholder="Ex: Centre d'État Civil Yaoundé 3" required type="text"/>
                    </div>
                    @error('nom_centre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Commune retirée : authentification via code + nom du centre uniquement -->

                <button class="btn-active-scale mt-2 w-full rounded-xl bg-sky-600 py-4 text-center text-base font-bold text-white shadow-lg shadow-sky-600/20 transition-all hover:bg-sky-700 hover:shadow-xl" type="submit">
                    Se connecter
                </button>
            </form>

            <div class="relative my-10 flex items-center justify-center">
                <div class="h-px w-full bg-gray-200 dark:bg-gray-800"></div>
                <span class="absolute bg-white px-4 text-xs font-medium uppercase tracking-wider text-gray-400 dark:bg-[#1c2433]">info</span>
            </div>

            <p class="text-center text-sm text-[#4c669a] dark:text-gray-400">
                Votre centre n'est pas encore enregistré ?
                <br>
                <span class="text-xs">Contactez l'administrateur pour que votre centre soit enregistré dans le système.</span>
            </p>
        </div>

        <div class="mt-8 flex gap-6 text-xs font-medium text-gray-400">
            <button class="hover:text-sky-600">Français</button>
            <button class="hover:text-sky-600">English</button>
            <a class="hover:text-sky-600" href="{{ route('home') }}">Accueil</a>
        </div>
    </div>
</div>

</body>
</html>
