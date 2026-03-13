<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MonActe.cm - Confirmation d'Enregistrement</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    @vite(['resources/css/auth-citoyen.css', 'resources/js/auth-citoyen.js'])
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-slate-900 dark:text-white min-h-screen flex flex-col">

<div class="w-full border-b border-solid border-b-[#e7ebf3] dark:border-slate-700 bg-white dark:bg-slate-900">
    <div class="flex items-center justify-between px-6 py-3 max-w-7xl mx-auto w-full">
        <div class="flex items-center gap-4 text-[#0d121b] dark:text-white">
            <div class="size-8 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-3xl">policy</span>
            </div>
            <a href="{{ route('home') }}" class="text-lg font-bold leading-tight tracking-[-0.015em]">MonActe.cm</a>
        </div>
        <div class="flex gap-3">
            <button class="flex items-center justify-center rounded-lg h-9 px-4 bg-slate-100 dark:bg-slate-800 text-sm font-bold">Aide</button>
            <button class="flex items-center justify-center rounded-lg h-9 px-4 bg-slate-100 dark:bg-slate-800 text-sm font-bold">FR / EN</button>
        </div>
    </div>
</div>

<div class="flex-grow flex flex-col items-center justify-center py-10 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-lg">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 mb-4 animate-pulse">
                <span class="material-symbols-outlined text-4xl">check_circle</span>
            </div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Enregistrement Réussi!</h1>
            <p class="mt-2 text-base text-slate-600 dark:text-slate-400">Votre demande a été reçue avec succès.</p>
        </div>

        <div class="bg-white dark:bg-slate-800 shadow-xl rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="h-1.5 w-full bg-gradient-to-r from-green-500 via-red-500 to-yellow-400"></div>
            <div class="p-8">

                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                        <div class="flex gap-3">
                            <span class="material-symbols-outlined text-green-600">check_circle</span>
                            <div>
                                <p class="font-semibold text-green-900 dark:text-green-100">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="space-y-6">
                    <!-- Code du Centre -->
                    <div class="bg-slate-50 dark:bg-slate-700/50 rounded-lg p-4 border border-slate-200 dark:border-slate-600">
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">Code de Votre Centre</p>
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">key</span>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white tracking-wider">
                                {{ session('centre_code') ?? 'N/A' }}
                            </p>
                            <button onclick="copierCode()" class="ml-auto text-primary hover:text-blue-700 transition-colors">
                                <span class="material-symbols-outlined">content_copy</span>
                            </button>
                        </div>
                    </div>

                    <!-- Informations d'Étapes -->
                    <div class="space-y-4">
                        <h3 class="font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">info</span>
                            Prochaines Étapes
                        </h3>

                        <div class="grid gap-3">
                            <!-- Étape 1 -->
                            <div class="flex gap-3 pb-3 border-b border-slate-200 dark:border-slate-700">
                                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-primary text-white text-sm font-bold flex-shrink-0">
                                    1
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">Vérification Administrateur</p>
                                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Votre demande sera examinée dans les 2 à 3 jours ouvrables.</p>
                                </div>
                            </div>

                            <!-- Étape 2 -->
                            <div class="flex gap-3 pb-3 border-b border-slate-200 dark:border-slate-700">
                                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-slate-300 dark:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-bold flex-shrink-0">
                                    2
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">Réception de Confirmation</p>
                                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Vous recevrez un email avec les identifiants de connexion.</p>
                                </div>
                            </div>

                            <!-- Étape 3 -->
                            <div class="flex gap-3">
                                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-slate-300 dark:bg-slate-600 text-slate-700 dark:text-slate-200 text-sm font-bold flex-shrink-0">
                                    3
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900 dark:text-white">Accès au Portail</p>
                                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Connectez-vous et gérez vos actes d'état civil.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Importante -->
                    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
                        <div class="flex gap-3">
                            <span class="material-symbols-outlined text-amber-600 flex-shrink-0">warning</span>
                            <div>
                                <p class="font-semibold text-amber-900 dark:text-amber-100 text-sm">Conservez votre Code</p>
                                <p class="text-sm text-amber-800 dark:text-amber-200 mt-1">Votre code de centre est unique et ne peut pas être changé. Gardez-le précieusement.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'Action -->
                <div class="flex gap-3 mt-8">
                    <a href="{{ route('home') }}" class="flex-1 flex justify-center items-center gap-2 rounded-lg border border-slate-300 dark:border-slate-600 px-4 py-3 text-sm font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        <span class="material-symbols-outlined text-lg">home</span>
                        Accueil
                    </a>
                    <a href="{{ route('centre-etat-civil.login') }}" class="flex-1 flex justify-center items-center gap-2 rounded-lg bg-primary px-4 py-3 text-sm font-bold text-white hover:bg-blue-700 transition-colors">
                        <span class="material-symbols-outlined text-lg">login</span>
                        Se Connecter
                    </a>
                </div>

                <div class="relative mt-8 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <p class="text-center text-sm text-slate-600 dark:text-slate-400">
                        Besoin d'aide ? <a href="#" class="font-semibold text-primary hover:text-blue-700">Contactez le support</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copierCode() {
    const code = document.querySelector('[data-code]')?.textContent || '{{ session("centre_code") }}';

    if (code && code !== 'N/A') {
        navigator.clipboard.writeText(code).then(() => {
            // Afficher une notification
            const btn = event.target.closest('button');
            const originalIcon = btn.innerHTML;
            btn.innerHTML = '<span class="material-symbols-outlined">done</span>';
            setTimeout(() => {
                btn.innerHTML = originalIcon;
            }, 2000);
        });
    }
}
</script>
</body>
</html>
