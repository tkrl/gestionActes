<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Connexion Citoyen | MonActe.cm</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/auth-citoyen.css', 'resources/js/auth-citoyen.js']); ?>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-[#0d121b] antialiased">

<div class="flex min-h-screen w-full flex-col lg:flex-row overflow-hidden">
    <div class="relative hidden lg:flex lg:w-1/2 flex-col justify-between bg-primary p-12 overflow-hidden">
        <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative z-10 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white shadow-lg">
                <span class="material-symbols-outlined text-primary text-3xl">policy</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-white">MonActe.cm</h1>
        </div>

        <div class="relative z-10 flex flex-col items-start gap-6 max-w-md">
            <div class="rounded-full bg-white/20 px-4 py-1 text-sm font-medium text-white backdrop-blur-md">
                Plateforme Officielle - République du Cameroun
            </div>
            <h2 class="text-4xl font-extrabold leading-tight text-white">Simplifiez vos démarches administratives.</h2>
            <p class="text-lg text-white/80">Accédez, téléchargez et vérifiez vos actes de naissance en quelques clics.</p>
        </div>

        <div class="relative z-10 flex items-center gap-2 text-white/60 text-sm">
            <span class="material-symbols-outlined text-sm">verified_user</span>
            <span>Système hautement sécurisé par cryptage d'État</span>
        </div>
    </div>

    <div class="flex flex-1 flex-col items-center justify-center bg-background-light px-6 py-12 dark:bg-background-dark">
        <div class="mb-8 flex items-center gap-2 lg:hidden">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-white">
                <span class="material-symbols-outlined">policy</span>
            </div>
            <span class="text-xl font-bold dark:text-white">MonActe.cm</span>
        </div>

        <div class="w-full max-w-[440px] rounded-2xl bg-white p-8 shadow-[0_20px_50px_rgba(19,91,236,0.08)] dark:bg-[#1c2433] dark:shadow-none">
            <div class="mb-10 text-center">
                <h3 class="text-2xl font-bold text-[#0d121b] dark:text-white">Bon retour parmi nous</h3>
                <p class="mt-2 text-sm text-[#4c669a] dark:text-gray-400">Connectez-vous à votre espace citoyen</p>
            </div>

            <?php if(session('success')): ?>
                <div class="mb-4 p-3 bg-green-100 border-l-4 border-green-500 text-green-700 text-sm rounded">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 text-sm rounded">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('citoyen-login')); ?>" method="POST" class="space-y-5">
                <?php echo csrf_field(); ?>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-semibold text-[#0d121b] dark:text-gray-200">Email ou Numéro de téléphone</label>
                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400 group-focus-within:text-primary transition-colors">person</span>
                        <input class="w-full rounded-xl border border-[#cfd7e7] bg-white py-3.5 pl-12 pr-4 text-base transition-all focus:border-primary focus:ring-4 focus:ring-primary/10 dark:border-[#2d3a54] dark:bg-[#101622] dark:text-white outline-none"
                               name="login" value="<?php echo e(old('login')); ?>" placeholder="Ex: 677000000 ou citoyen@mail.cm" required type="text"/>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <label class="text-sm font-semibold text-[#0d121b] dark:text-gray-200">Mot de passe</label>
                        <a class="text-xs font-semibold text-primary hover:underline" href="#">Mot de passe oublié ?</a>
                    </div>
                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400 group-focus-within:text-primary transition-colors">lock</span>
                        <input id="password" class="w-full rounded-xl border border-[#cfd7e7] bg-white py-3.5 pl-12 pr-12 text-base transition-all focus:border-primary focus:ring-4 focus:ring-primary/10 dark:border-[#2d3a54] dark:bg-[#101622] dark:text-white outline-none"
                               name="password" placeholder="Saisissez votre mot de passe" required type="password"/>
                        <button type="button" class="toggle-password">
                            <span class="material-symbols-outlined text-[22px]">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2 py-1">
                    <input class="h-4 w-4 rounded border-[#cfd7e7] text-primary focus:ring-primary dark:bg-[#101622] dark:border-[#2d3a54]" id="remember" name="remember" type="checkbox"/>
                    <label class="text-sm text-[#4c669a] dark:text-gray-400" for="remember">Rester connecté</label>
                </div>

                <button class="btn-active-scale mt-2 w-full rounded-xl bg-primary py-4 text-center text-base font-bold text-white shadow-lg shadow-primary/20 transition-all hover:bg-primary/90 hover:shadow-xl" type="submit">
                    Se connecter
                </button>
            </form>

            <div class="relative my-10 flex items-center justify-center">
                <div class="h-px w-full bg-gray-200 dark:bg-gray-800"></div>
                <span class="absolute bg-white px-4 text-xs font-medium uppercase tracking-wider text-gray-400 dark:bg-[#1c2433]">ou</span>
            </div>

            <p class="text-center text-sm text-[#4c669a] dark:text-gray-400">
                Nouveau sur la plateforme ?
                <a class="font-bold text-primary hover:underline" href="<?php echo e(route('citoyen-register')); ?>">Créer un compte</a>
            </p>
        </div>

        <div class="mt-8 flex gap-6 text-xs font-medium text-gray-400">
            <button class="hover:text-primary">Français</button>
            <button class="hover:text-primary">English</button>
            <a class="hover:text-primary" href="<?php echo e(route('home')); ?>">Accueil</a>
        </div>
    </div>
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
            const parent = this.closest('.relative, [role="group"]');
            console.log('Parent trouvé:', parent);
            
            if (!parent) {
                // Chercher dans toute la hiérarchie
                const allParents = [];
                let current = this;
                while (current) {
                    allParents.push(current);
                    current = current.parentElement;
                }
                console.log('Hiérarchie:', allParents);
                
                // Chercher juste le précédent frère
                const input = this.previousElementSibling;
                console.log('Input (previousElementSibling):', input);
                
                if (input && input.tagName === 'INPUT') {
                    if (input.type === 'password') {
                        input.type = 'text';
                        console.log('✅ Changé en TEXT');
                    } else {
                        input.type = 'password';
                        console.log('✅ Changé en PASSWORD');
                    }
                }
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
<?php /**PATH /home/kali/Musique/Monacte/resources/views/auth/citoyen-login.blade.php ENDPATH**/ ?>