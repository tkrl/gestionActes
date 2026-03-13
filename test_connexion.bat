@echo off
REM 🧪 TEST DE CONNEXION CENTRE D'ÉTAT CIVIL - Script Batch
REM Ce script crée les données de test pour le login

setlocal enabledelayedexpansion

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║     🧪 TEST DE CONNEXION - CRÉATION DES DONNÉES           ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

REM Chemin de la base de données
set DB_PATH=c:\Users\PRINCESSE\Monacte\database.sqlite

if not exist "%DB_PATH%" (
    echo ❌ Erreur: database.sqlite non trouvé
    echo    Chemin attendu: %DB_PATH%
    pause
    exit /b 1
)

echo ✅ Base de données trouvée
echo.

REM Créer un fichier SQL temporaire
set SQL_FILE=%temp%\test_centre_setup.sql

(
    echo -- Nettoyage des données de test existantes
    echo DELETE FROM centres WHERE center_code = 'TEST0001';
    echo DELETE FROM users WHERE username = 'TEST0001';
    echo.
    echo -- Création du centre de test
    echo INSERT INTO centres (center_code, center_name, center_type, status, region, departement, commune, created_at, updated_at)
    echo VALUES ('TEST0001', 'Centre Test Complet', 'primary', 'actif', 'Région Test', 'Département Test', 'Commune Test', datetime('now'), datetime('now'));
    echo.
    echo -- Création de l'utilisateur
    echo INSERT INTO users (username, password, role, prenom, email, is_blocked, created_at, updated_at)
    echo VALUES ('TEST0001', '$2y$10$YGWVh3rnZ0QQuDvxHgK6Ae6jn7eEOkXbhKR2M9iGKOLcnMHbL2q4W', 'centre-etat-civil', 'Centre Test Complet', 'test@monacte.cm', 0, datetime('now'), datetime('now'));
    echo.
    echo -- Lier le centre à l'utilisateur
    echo UPDATE centres SET user_id = (SELECT id FROM users WHERE username = 'TEST0001') WHERE center_code = 'TEST0001';
    echo.
    echo -- Afficher les données créées (pour vérification)
    echo SELECT 'Centre créé:' as info;
    echo SELECT center_code, center_name, status, user_id FROM centres WHERE center_code = 'TEST0001';
    echo.
    echo SELECT 'User créé:' as info;
    echo SELECT id, username, role, prenom FROM users WHERE username = 'TEST0001';
) > "%SQL_FILE%"

echo Exécution des requêtes SQL...
echo.

REM Exécuter les commandes SQL
sqlite3 "%DB_PATH%" < "%SQL_FILE%"

echo.
echo ═══════════════════════════════════════════════════════════
echo 📋 DONNÉES DE CONNEXION CRÉÉES:
echo ═══════════════════════════════════════════════════════════
echo.
echo 🔐 Pour tester la connexion:
echo    URL:   http://localhost:8000/centre-etat-civil/login
echo    Code:  TEST0001
echo    Nom:   Centre Test Complet
echo.
echo 📌 IMPORTANT:
echo    - Le centre a été créé avec status='actif'
echo    - L'utilisateur a le rôle 'centre-etat-civil' (CORRECT!)
echo    - Vous pouvez maintenant tester le login
echo.
echo ═══════════════════════════════════════════════════════════
echo ✅ TEST PRÊT - Accédez au URL ci-dessus pour tester!
echo.

REM Nettoyer le fichier temporaire
del "%SQL_FILE%"

REM Afficher les instructions finales
echo 🚀 ÉTAPES SUIVANTES:
echo    1. Assurez-vous que le serveur Laravel tourne:
echo       php artisan serve
echo    2. Ouvrez le navigateur et allez à:
echo       http://localhost:8000/centre-etat-civil/login
echo    3. Entrez les données ci-dessus
echo    4. Vous devriez être redirigé vers le dashboard!
echo.
pause
