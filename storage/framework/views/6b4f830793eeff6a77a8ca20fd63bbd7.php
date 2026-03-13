<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>MonActe.cm - Inscription Citoyen</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/auth-citoyen.css', 'resources/js/auth-citoyen.js']); ?>
</head>
<body class="font-display bg-gradient-to-b from-slate-50 to-sky-50 dark:from-slate-900 dark:to-slate-800 text-slate-900 dark:text-white min-h-screen flex flex-col">

<!-- Header -->
<header class="w-full border-b border-sky-200 dark:border-slate-700 bg-white dark:bg-slate-900 backdrop-blur-sm sticky top-0 z-50">
    <div class="flex items-center justify-between px-6 py-3 max-w-7xl mx-auto w-full">
        <div class="flex items-center gap-3">
            <div class="size-10 flex items-center justify-center bg-gradient-to-br from-sky-400 to-cyan-500 rounded-lg shadow-md">
                <span class="material-symbols-outlined text-white text-5xl">policy</span>
            </div>
            <div>
                <a href="<?php echo e(route('home')); ?>" class="text-lg font-bold leading-tight tracking-tight text-sky-600 dark:text-sky-400">MonActe.cm</a>
                <p class="text-xs text-slate-500 dark:text-slate-400">Inscription Citoyen</p>
            </div>
        </div>
        <div class="flex gap-2">
            <button class="flex items-center justify-center rounded-lg h-10 px-4 bg-slate-100 dark:bg-slate-800 text-sm font-medium hover:bg-slate-200 transition-colors">Aide</button>
            <button class="flex items-center justify-center rounded-lg h-10 px-4 bg-slate-100 dark:bg-slate-800 text-sm font-medium hover:bg-slate-200 transition-colors">FR / EN</button>
        </div>
    </div>
</header>

<!-- Main Content -->
<div class="flex-grow flex flex-col items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-2xl">
        <!-- Hero Section -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-sky-100 to-cyan-100 dark:from-sky-900/30 dark:to-cyan-900/30 text-sky-600 dark:text-sky-400 mb-6 shadow-lg">
                <span class="material-symbols-outlined text-5xl">person_add</span>
            </div>
            <h1 class="text-4xl font-bold tracking-tight text-slate-900 dark:text-white mb-3">Créer votre compte citoyen</h1>
            <p class="text-lg text-slate-600 dark:text-slate-300">Accédez à vos documents d'état civil en toute sécurité et simplicité.</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white dark:bg-slate-800/80 shadow-2xl rounded-2xl border border-sky-200 dark:border-slate-700 overflow-hidden backdrop-blur-sm">
            <!-- Gradient Header -->
            <div class="h-1.5 w-full bg-gradient-to-r from-sky-400 via-cyan-500 to-blue-500"></div>

            <!-- Form Section -->
            <div class="p-8 sm:p-10">

                <?php if(session('error')): ?>
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl flex gap-3">
                        <span class="material-symbols-outlined text-red-600 flex-shrink-0">error</span>
                        <p class="text-sm text-red-700 dark:text-red-200"><?php echo e(session('error')); ?></p>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('citoyen-registration')); ?>" method="POST" id="registerForm" class="space-y-6">
                    <?php echo csrf_field(); ?>

                    <!-- Section Identité -->
                    <div class="space-y-5">
                        <h3 class="text-sm font-bold uppercase tracking-wide text-slate-700 dark:text-slate-300 flex items-center gap-2">
                            <span class="material-symbols-outlined text-sky-600 text-lg">badge</span>
                            Informations Personnelles
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Nom -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Nom *</label>
                                <div class="relative group">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 group-focus-within:text-sky-600 transition-colors">badge</span>
                                    <input class="block w-full rounded-xl border border-slate-300 dark:border-slate-600 dark:bg-slate-900 pl-12 pr-4 py-3 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 focus:ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="nom" name="nom" value="<?php echo e(old('nom')); ?>" placeholder="Votre nom" required type="text"/>
                                </div>
                                <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><span class="material-symbols-outlined text-sm">info</span><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Prénom -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Prénom *</label>
                                <div class="relative group">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 group-focus-within:text-sky-600 transition-colors">person</span>
                                    <input class="block w-full rounded-xl border border-slate-300 dark:border-slate-600 dark:bg-slate-900 pl-12 pr-4 py-3 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all <?php $__errorArgs = ['prenom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 focus:ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="prenom" name="prenom" value="<?php echo e(old('prenom')); ?>" placeholder="Votre prénom" required type="text"/>
                                </div>
                                <?php $__errorArgs = ['prenom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><span class="material-symbols-outlined text-sm">info</span><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Section Contact -->
                    <div class="space-y-5">
                        <h3 class="text-sm font-bold uppercase tracking-wide text-slate-700 dark:text-slate-300 flex items-center gap-2">
                            <span class="material-symbols-outlined text-sky-600 text-lg">phone</span>
                            Coordonnées
                        </h3>

                        <!-- Téléphone -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Téléphone *</label>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 text-slate-500 text-sm font-medium">
                                    +237
                                </span>
                                <input class="flex-1 rounded-r-xl border border-slate-300 dark:border-slate-600 dark:bg-slate-900 py-3 px-4 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 focus:ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="phone" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="6XX XXX XXX" required type="tel"/>
                            </div>
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><span class="material-symbols-outlined text-sm">info</span><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Email</label>
                            <div class="relative group">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 group-focus-within:text-sky-600 transition-colors">mail</span>
                                <input class="block w-full rounded-xl border border-slate-300 dark:border-slate-600 dark:bg-slate-900 pl-12 pr-4 py-3 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 focus:ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="exemple@email.com" type="email"/>
                            </div>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-2 flex items-center gap-1"><span class="material-symbols-outlined text-sm">info</span><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <!-- Section Sécurité -->
                    <div class="space-y-5">
                        <h3 class="text-sm font-bold uppercase tracking-wide text-slate-700 dark:text-slate-300 flex items-center gap-2">
                            <span class="material-symbols-outlined text-sky-600 text-lg">lock</span>
                            Sécurité
                        </h3>

                        <!-- Mot de passe -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Mot de passe *</label>
                            <div class="relative group">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 group-focus-within:text-sky-600 transition-colors">lock</span>
                                <input class="block w-full rounded-xl border border-slate-300 dark:border-slate-600 dark:bg-slate-900 pl-12 pr-12 py-3 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 focus:ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="password" name="password" placeholder="••••••••" required type="password"/>
                                <button type="button" class="toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                                    <span class="material-symbols-outlined text-lg">visibility</span>
                                </button>
                            </div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">Minimum 8 caractères, avec majuscules et chiffres.</p>
                        </div>

                        <!-- Confirmation du mot de passe -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Confirmer le mot de passe *</label>
                            <div class="relative group">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 group-focus-within:text-sky-600 transition-colors">lock_reset</span>
                                <input class="block w-full rounded-xl border border-slate-300 dark:border-slate-600 dark:bg-slate-900 pl-12 pr-4 py-3 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 focus:ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="password_confirmation" name="password_confirmation" placeholder="••••••••" required type="password"/>
                            </div>
                            <p id="passwordError" class="mt-2 hidden text-xs text-red-600 flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">error</span> Les mots de passe ne correspondent pas.
                            </p>
                        </div>
                    </div>

                    <!-- Checkbox CGU -->
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-sky-50 dark:bg-sky-900/20 border border-sky-200 dark:border-sky-800">
                        <input class="h-5 w-5 rounded border-slate-300 dark:border-slate-600 text-sky-600 focus:ring-sky-500 mt-1" id="terms" name="terms" type="checkbox" required/>
                        <label class="text-sm text-slate-700 dark:text-slate-300" for="terms">
                            J'accepte les <span class="font-semibold text-sky-600 dark:text-sky-400">conditions d'utilisation</span> et la <span class="font-semibold text-sky-600 dark:text-sky-400">politique de confidentialité</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-sky-500 to-cyan-500 hover:from-sky-600 hover:to-cyan-600 px-4 py-4 text-sm font-bold text-white shadow-lg shadow-sky-500/30 hover:shadow-lg hover:shadow-sky-600/40 transition-all duration-200 active:scale-95">
                        <span class="material-symbols-outlined text-lg">check_circle</span>
                        Créer mon compte
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-8 flex items-center">
                    <div class="flex-grow border-t border-slate-300 dark:border-slate-600"></div>
                    <span class="px-4 text-xs font-medium text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">OU</span>
                    <div class="flex-grow border-t border-slate-300 dark:border-slate-600"></div>
                </div>

                <!-- Login Link -->
                <p class="text-center text-sm text-slate-600 dark:text-slate-400">
                    Déjà inscrit ? <a class="font-bold text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 transition-colors" href="<?php echo e(route('citoyen-login')); ?>">Se connecter</a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Footer Links -->
<div class="mt-8 flex justify-center gap-6 text-xs font-medium text-slate-500 dark:text-slate-400 pb-6">
    <button class="hover:text-sky-600 transition-colors">Français</button>
    <button class="hover:text-sky-600 transition-colors">English</button>
    <a class="hover:text-sky-600 transition-colors" href="<?php echo e(route('home')); ?>">Accueil</a>
</div>

<script>
// Script inline pour toggle password - simple et direct
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOMContentLoaded - début du script');

    // Trouver tous les boutons toggle-password
    const toggleButtons = document.querySelectorAll('.toggle-password');
    console.log('Boutons trouvés:', toggleButtons.length);

    toggleButtons.forEach((button, idx) => {
        console.log(`Bouton ${idx}:`, button);

        button.addEventListener('click', function(e) {
            console.log('🔐 Click sur toggle-password');
            e.preventDefault();
            e.stopPropagation();

            // Trouver l'input - c'est le frère du bouton
            const parent = this.closest('.relative');
            console.log('Parent trouvé:', parent);

            if (!parent) {
                console.error('Parent avec .relative non trouvé');
                return;
            }

            const input = parent.querySelector('input[type="password"], input[type="text"]');
            console.log('Input trouvé:', input);
            console.log('Type actuel:', input?.type);

            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    console.log('✅ Changé en TEXT');
                } else {
                    input.type = 'password';
                    console.log('✅ Changé en PASSWORD');
                }
                console.log('Nouveau type:', input.type);
            } else {
                console.error('Input non trouvé!');
            }
        });
    });
});
</script>
</body>
</html>
<?php /**PATH /home/kali/Musique/Monacte/resources/views/auth/citoyen-register.blade.php ENDPATH**/ ?>