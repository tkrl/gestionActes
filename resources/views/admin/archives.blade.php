<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Archives - Administration</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top navbar-glass">
        <div class="container">
            <!-- Logo Container -->
            <div class="header-logo-container">
                <!-- Emblème État Civil -->
                <div class="emblem-container">
                    <svg viewBox="0 0 80 95" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="shieldGreen" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#2d8f4e"/>
                                <stop offset="100%" style="stop-color:#1a6b35"/>
                            </linearGradient>
                        </defs>

                        <!-- Laurier gauche -->
                        <g fill="#4db06a" opacity="0.9">
                            <path d="M15 85 Q8 65 12 45 Q16 52 19 48 Q13 62 17 78 Z"/>
                            <ellipse cx="10" cy="55" rx="5" ry="3" transform="rotate(-30 10 55)"/>
                            <ellipse cx="9" cy="62" rx="5" ry="3" transform="rotate(-25 9 62)"/>
                            <ellipse cx="8" cy="69" rx="5" ry="3" transform="rotate(-20 8 69)"/>
                            <ellipse cx="10" cy="76" rx="5" ry="3" transform="rotate(-10 10 76)"/>
                            <ellipse cx="12" cy="48" rx="4" ry="2.5" transform="rotate(-35 12 48)"/>
                        </g>

                        <!-- Laurier droit -->
                        <g fill="#4db06a" opacity="0.9">
                            <path d="M65 85 Q72 65 68 45 Q64 52 61 48 Q67 62 63 78 Z"/>
                            <ellipse cx="70" cy="55" rx="5" ry="3" transform="rotate(30 70 55)"/>
                            <ellipse cx="71" cy="62" rx="5" ry="3" transform="rotate(25 71 62)"/>
                            <ellipse cx="72" cy="69" rx="5" ry="3" transform="rotate(20 72 69)"/>
                            <ellipse cx="70" cy="76" rx="5" ry="3" transform="rotate(10 70 76)"/>
                            <ellipse cx="68" cy="48" rx="4" ry="2.5" transform="rotate(35 68 48)"/>
                        </g>

                        <!-- Écusson principal -->
                        <path d="M40 5 L70 15 L70 52 Q70 72 40 88 Q10 72 10 52 L10 15 Z"
                              fill="url(#shieldGreen)" stroke="#ffc107" stroke-width="2"/>

                        <!-- Bande bleu marine centrale -->
                        <path d="M32 5 L32 88 Q36 90 40 91 Q44 90 48 88 L48 5 Z" fill="#1a2744" opacity="0.9"/>

                        <!-- Étoile jaune -->
                        <polygon points="40,22 42,28 48,28 43,32 45,39 40,35 35,39 37,32 32,28 38,28"
                                 fill="#ffc107"/>

                        <!-- Icône document -->
                        <rect x="32" y="45" width="16" height="20" rx="1.5" fill="white" opacity="0.9"/>
                        <line x1="35" y1="50" x2="45" y2="50" stroke="#1a6b35" stroke-width="1"/>
                        <line x1="35" y1="54" x2="45" y2="54" stroke="#1a6b35" stroke-width="1"/>
                        <line x1="35" y1="58" x2="45" y2="58" stroke="#1a6b35" stroke-width="1"/>
                        <line x1="35" y1="62" x2="41" y2="62" stroke="#1a6b35" stroke-width="1"/>

                        <!-- Textes -->
                        <text x="40" y="16" text-anchor="middle" fill="#ffc107" font-size="5" font-weight="bold" font-family="Arial">ÉTAT CIVIL</text>
                        <text x="40" y="78" text-anchor="middle" fill="#ffc107" font-size="4" font-weight="bold" font-family="Arial">CAMEROUN</text>
                    </svg>
                </div>

                <!-- Groupe Pattern + Texte -->
                <div class="pattern-text-group">
                    <div class="circular-pattern-nav">
                        <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="ovalGradNav" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#7eb8ff"/>
                                    <stop offset="100%" style="stop-color:#4a9fff"/>
                                </linearGradient>
                            </defs>

                            <!-- Centre - Grands ovales -->
                            <g fill="none" stroke="url(#ovalGradNav)" stroke-width="2.5" opacity="0.9">
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(0 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(60 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(120 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(180 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(240 50 50)"/>
                                <ellipse cx="50" cy="30" rx="12" ry="7" transform="rotate(300 50 50)"/>
                            </g>

                            <!-- Anneau moyen -->
                            <g fill="none" stroke="url(#ovalGradNav)" stroke-width="2" opacity="0.7">
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(30 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(90 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(150 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(210 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(270 50 50)"/>
                                <ellipse cx="50" cy="18" rx="9" ry="5" transform="rotate(330 50 50)"/>
                            </g>
                        </svg>
                    </div>

                    <!-- Texte du logo -->
                    <div class="logo-text-container">
                        <h1 class="logo-main-text">MON-ACTE.CM</h1>
                        <p class="logo-sub-text">Administration</p>
                    </div>
                </div>
            </div>
        </div>
    </nav>

<div class="container py-5">
    <h1 class="mb-4">Archives</h1>

    <p class="text-muted">Liste des archives disponibles. Ajoutez ici les composants pour afficher, filtrer et télécharger les archives.</p>

    <!-- Exemple de tableau d'archives (à remplacer par des données réelles) -->
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Archive exemple.pdf</td>
                        <td>{{ now()->toDateString() }}</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-primary">Télécharger</a>
                            <a href="#" class="btn btn-sm btn-secondary">Voir</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


</body>
</html>
