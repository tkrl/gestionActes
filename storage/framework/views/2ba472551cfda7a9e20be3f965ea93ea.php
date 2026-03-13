<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Connexion Centre d'État Civil | MonActe.cm</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            font-family: inherit;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .select-centre {
            display: grid;
            gap: 10px;
            margin-bottom: 20px;
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 10px;
        }
        .centre-option {
            padding: 12px;
            border: 2px solid #eee;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            background: white;
        }
        .centre-option:hover {
            border-color: #667eea;
            background: #f5f7ff;
        }
        .centre-option.selected {
            border-color: #667eea;
            background: #eef2ff;
            font-weight: 600;
        }
        .centre-code {
            color: #667eea;
            font-weight: 600;
            font-size: 16px;
        }
        .centre-name {
            color: #666;
            font-size: 14px;
            margin-top: 4px;
        }
        .centre-status {
            font-size: 12px;
            color: #999;
            margin-top: 4px;
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
        }
        .success {
            background: #efe;
            color: #3c3;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #3c3;
        }
        .info {
            background: #eef;
            color: #36c;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #36c;
            font-size: 13px;
        }
        .no-centres {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🏛️ Connexion Centre</h1>
    <p class="subtitle">Accédez à votre dashboard</p>

    <?php if(session('success')): ?>
        <div class="success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="error"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="error">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($error); ?><br>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('centre-etat-civil.login.attempt')); ?>" method="POST" id="loginForm" class="space-y-5">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="code_centre">Code du centre</label>
            <input id="code_centre" name="code_centre" type="text" value="<?php echo e(old('code_centre')); ?>" required maxlength="50" />
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" required />
        </div>
        <button type="submit">Se connecter</button>
    </form>

    <div style="text-align: center; margin-top: 30px; color: #999; font-size: 13px;">
        <p>Mot de passe oublié ? <a href="<?php echo e(route('centre.set_password.form',['user'=>0])); ?>" style="color:#667eea;">Réinitialiser</a></p>
        <p><a href="<?php echo e(route('home')); ?>" style="color: #667eea; text-decoration: none;">← Retour à l'accueil</a></p>
    </div>
</div>

<script>
    let selectedCentre = null;

    function selectCentre(code, name) {
        // Déselectionner le centre précédent
        document.querySelectorAll('.centre-option').forEach(el => {
            el.classList.remove('selected');
        });

        // Sélectionner le nouveau centre
        event.currentTarget.classList.add('selected');

        // Remplir le formulaire caché
        document.getElementById('code_centre').value = code;
        document.getElementById('nom_centre').value = name;

        // Activer le bouton Soumettre
        document.getElementById('submitBtn').disabled = false;

        selectedCentre = { code, name };

        console.log('Centre sélectionné:', code, '-', name);
    }

    // Optionnel : souvenir le dernier choix si le formulaire n'a pas fonctionné
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        if (!selectedCentre) {
            e.preventDefault();
            alert('Veuillez sélectionner un centre!');
        }
    });
</script>

</body>
</html>
<?php /**PATH /home/kali/Musique/Monacte/resources/views/auth/centre-etat-civil-login-simple.blade.php ENDPATH**/ ?>