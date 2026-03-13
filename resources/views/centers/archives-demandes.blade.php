<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>{{ $title ?? 'Archives des Demandes Traitées' }}</title>

<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>



<meta name="csrf-token" content="{{ csrf_token() }}">
@vite(['resources/css/vendor.css','resources/css/centre/archive_demandes.css','resources/js/vendor.js','resources/js/centre/archive_demandes.js'])
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 min-h-screen">
<div class="flex min-h-screen">
<!-- Sidebar Navigation -->
<aside class="w-72 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col fixed h-full z-50">
<div class="p-6">
<div class="flex items-center gap-3">
<div class="bg-primary/10 rounded-lg p-2">
<span class="material-symbols-outlined text-primary font-bold">account_balance</span>
</div>
<div class="flex flex-col">
<h1 class="text-slate-900 dark:text-white text-base font-bold leading-tight">État Civil Cameroun</h1>
<p class="text-slate-500 dark:text-slate-400 text-xs font-medium">Bureau de Yaoundé I</p>
</div>
</div>
</div>
<nav class="flex-1 px-4 flex flex-col gap-2">
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" href="#">
<span class="material-symbols-outlined">dashboard</span>
<span class="text-sm font-medium">Tableau de bord</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" href="#">
<span class="material-symbols-outlined">pending_actions</span>
<span class="text-sm font-medium">Demandes en cours</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary transition-colors" href="#">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1">archive</span>
<span class="text-sm font-bold">Archives Numériques</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" href="#">
<span class="material-symbols-outlined">monitoring</span>
<span class="text-sm font-medium">Statistiques</span>
</a>
<div class="mt-8 mb-2 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">Système</div>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="text-sm font-medium">Paramètres</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" href="#">
<span class="material-symbols-outlined">help</span>
<span class="text-sm font-medium">Aide</span>
</a>
</nav>
<div class="p-4 border-t border-slate-200 dark:border-slate-800">
<div class="flex items-center gap-3 px-3 py-2 bg-slate-50 dark:bg-slate-800/50 rounded-xl mb-4">
<div class="size-8 rounded-full bg-slate-300 dark:bg-slate-700 overflow-hidden" data-alt="Avatar de l'agent d'état civil" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDMb3hGBcdpfbAJeDWH6dLW1B8wZaqc753qQBPAmUDxS0QcnVbizYSKG90iiHi1AbomjApJpndb0S1PLfFhqMmX6WYTEbY1ZTcbZ9t7g82OQ8KqNGClz9kAS3MnA3cL4GO_SChL2cGvs2MCzWHrS5S65_LyO8sU5C-8LPJK1lBBiNwWKdSdnvvi9uuvkCexI9cYLexDrbmBZ9_oOn8a3pTEiYNvzECNCwRinC2bQwZFdC0lCUiATErAftamuYpVAnl5VT6D_oMtXg')"></div>
<div class="flex flex-col overflow-hidden">
<span class="text-xs font-bold truncate">M. Atangana Jean</span>
<span class="text-[10px] text-slate-500 dark:text-slate-400 truncate">Agent Matricule #882</span>
</div>
</div>
<button class="flex w-full items-center gap-3 px-3 py-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/10 rounded-lg transition-colors">
<span class="material-symbols-outlined">logout</span>
<span class="text-sm font-medium">Déconnexion</span>
</button>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-72 flex-1 p-8">
<!-- Breadcrumbs & Header -->
<div class="max-w-6xl mx-auto">
<div class="flex items-center gap-2 mb-2 text-sm font-medium text-slate-500 dark:text-slate-400">
<a class="hover:text-primary transition-colors" href="#">Accueil</a>
<span class="material-symbols-outlined text-xs">chevron_right</span>
<span class="text-slate-900 dark:text-slate-200">Archives Numériques</span>
</div>
<div class="flex flex-wrap items-end justify-between gap-6 mb-8">
<div class="flex-1 min-w-[300px]">
<h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight mb-2">Archives des Demandes Traitées</h2>
<p class="text-slate-500 dark:text-slate-400 text-lg">Consultez et téléchargez les actes de naissance et duplicatas finalisés et sécurisés.</p>
</div>
<div class="flex gap-3">
<button class="flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-slate-700 dark:text-slate-200 font-bold text-sm shadow-sm hover:bg-slate-50 transition-all">
<span class="material-symbols-outlined text-xl">file_upload</span>
<span>Importer Dossier</span>
</button>
<button class="flex items-center gap-2 px-5 py-2.5 bg-primary text-white rounded-lg font-bold text-sm shadow-lg shadow-primary/25 hover:brightness-110 transition-all">
<span class="material-symbols-outlined text-xl">download</span>
<span>Exporter Rapport PDF</span>
</button>
</div>
</div>
<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
<div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 rounded-xl shadow-sm">
<div class="flex items-center justify-between mb-2">
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Total Archivé</p>
<span class="text-green-600 bg-green-100 dark:bg-green-900/30 text-[10px] px-2 py-0.5 rounded-full font-bold">+12.4%</span>
</div>
<p class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">24,580</p>
<p class="text-[10px] text-slate-400 mt-2 uppercase tracking-wider font-bold">Dossiers numériques</p>
</div>
<div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 rounded-xl shadow-sm">
<div class="flex items-center justify-between mb-2">
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Traités ce mois</p>
<span class="text-green-600 bg-green-100 dark:bg-green-900/30 text-[10px] px-2 py-0.5 rounded-full font-bold">+5.2%</span>
</div>
<p class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">1,250</p>
<p class="text-[10px] text-slate-400 mt-2 uppercase tracking-wider font-bold">Moy. 42 dossiers/jour</p>
</div>
<div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 rounded-xl shadow-sm">
<div class="flex items-center justify-between mb-2">
<p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Taux de précision</p>
<span class="text-red-500 bg-red-100 dark:bg-red-900/30 text-[10px] px-2 py-0.5 rounded-full font-bold">-0.2%</span>
</div>
<p class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">98.5%</p>
<p class="text-[10px] text-slate-400 mt-2 uppercase tracking-wider font-bold">Sans erreurs signalées</p>
</div>
</div>
<!-- Filters & Search Bar -->
<div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 mb-6 shadow-sm">
<div class="flex flex-col gap-4">
<!-- Main Search -->
<div class="relative group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">search</span>
<input class="w-full pl-12 pr-4 py-3.5 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" placeholder="Rechercher par numéro d'acte ou nom du titulaire (ex: 123/2023)..." type="text"/>
</div>
<!-- Secondary Filters -->
<div class="flex flex-wrap items-center gap-3">
<div class="flex-1 min-w-[200px]">
<select class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-700 dark:text-slate-200 focus:ring-primary focus:border-primary">
<option>Type: Tous les documents</option>
<option>Acte de Naissance</option>
<option>Duplicata</option>
</select>
</div>
<div class="flex-1 min-w-[200px]">
<select class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-700 dark:text-slate-200 focus:ring-primary focus:border-primary">
<option>Période: Toutes les dates</option>
<option>Aujourd'hui</option>
<option>Ce mois-ci</option>
<option>Année 2023</option>
<option>Année 2022</option>
</select>
</div>
<div class="flex-1 min-w-[200px]">
<select class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-lg px-3 py-2 text-sm text-slate-700 dark:text-slate-200 focus:ring-primary focus:border-primary">
<option>Statut: Archivé</option>
<option>En attente d'archivage</option>
</select>
</div>
<button class="px-5 py-2 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-sm font-bold rounded-lg hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                Réinitialiser
                            </button>
</div>
</div>
</div>
<!-- Records Table -->
<div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden shadow-sm">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Référence / Acte</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Titulaire</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Type</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Date d'Archive</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Statut</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800">
<!-- Row 1 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="font-bold text-slate-900 dark:text-white">1024/CE/YI/2023</div>
<div class="text-[10px] text-slate-400 font-medium">SÉRIE A - VOLUME 14</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-semibold text-slate-800 dark:text-slate-200">NDONGO Marie-Louise</div>
<div class="text-xs text-slate-500">Née le 14/02/1995</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-800">ACTE ORIGINAL</span>
</td>
<td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">12 Oct. 2023</td>
<td class="px-6 py-4">
<div class="flex items-center gap-1.5 text-green-600 font-bold text-xs">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Archivé</span>
</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex justify-end gap-2">
<button class="p-2 text-slate-400 hover:text-primary transition-colors" title="Aperçu">
<span class="material-symbols-outlined">visibility</span>
</button>
<button class="p-2 text-slate-400 hover:text-primary transition-colors" title="Télécharger PDF">
<span class="material-symbols-outlined">picture_as_pdf</span>
</button>
</div>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="font-bold text-slate-900 dark:text-white">0855/CE/YI/2023</div>
<div class="text-[10px] text-slate-400 font-medium">SÉRIE B - VOLUME 03</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-semibold text-slate-800 dark:text-slate-200">EBANDA Pierre Claver</div>
<div class="text-xs text-slate-500">Né le 05/11/1988</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-800">DUPLICATA</span>
</td>
<td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">11 Oct. 2023</td>
<td class="px-6 py-4">
<div class="flex items-center gap-1.5 text-green-600 font-bold text-xs">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Archivé</span>
</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex justify-end gap-2">
<button class="p-2 text-slate-400 hover:text-primary transition-colors" title="Aperçu">
<span class="material-symbols-outlined">visibility</span>
</button>
<button class="p-2 text-slate-400 hover:text-primary transition-colors" title="Télécharger PDF">
<span class="material-symbols-outlined">picture_as_pdf</span>
</button>
</div>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="font-bold text-slate-900 dark:text-white">0942/CE/YI/2023</div>
<div class="text-[10px] text-slate-400 font-medium">SÉRIE A - VOLUME 14</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-semibold text-slate-800 dark:text-slate-200">ABENA Solange</div>
<div class="text-xs text-slate-500">Née le 22/07/2001</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-800">ACTE ORIGINAL</span>
</td>
<td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">10 Oct. 2023</td>
<td class="px-6 py-4">
<div class="flex items-center gap-1.5 text-green-600 font-bold text-xs">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Archivé</span>
</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex justify-end gap-2">
<button class="p-2 text-slate-400 hover:text-primary transition-colors" title="Aperçu">
<span class="material-symbols-outlined">visibility</span>
</button>
<button class="p-2 text-slate-400 hover:text-primary transition-colors" title="Télécharger PDF">
<span class="material-symbols-outlined">picture_as_pdf</span>
</button>
</div>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="font-bold text-slate-900 dark:text-white">0112/CE/YI/2023</div>
<div class="text-[10px] text-slate-400 font-medium">SÉRIE C - VOLUME 01</div>
</td>
<td class="px-6 py-4">
<div class="text-sm font-semibold text-slate-800 dark:text-slate-200">KAMGA Thierry</div>
<div class="text-xs text-slate-500">Né le 30/12/1975</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-800">DUPLICATA</span>
</td>
<td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">09 Oct. 2023</td>
<td class="px-6 py-4">
<div class="flex items-center gap-1.5 text-green-600 font-bold text-xs">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Archivé</span>
</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex justify-end gap-2">
<button class="p-2 text-slate-400 hover:text-primary transition-colors" title="Aperçu">
<span class="material-symbols-outlined">visibility</span>
</button>
<button class="p-2 text-slate-400 hover:text-primary transition-colors" title="Télécharger PDF">
<span class="material-symbols-outlined">picture_as_pdf</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
<!-- Pagination -->
<div class="flex items-center justify-between px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/30">
<div class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                            Affichage de <span class="text-slate-900 dark:text-white font-bold">1 - 4</span> sur <span class="text-slate-900 dark:text-white font-bold">24,580</span> résultats
                        </div>
<div class="flex items-center gap-1">
<button class="p-2 text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors" disabled="">
<span class="material-symbols-outlined">first_page</span>
</button>
<button class="p-2 text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors" disabled="">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<div class="flex items-center px-2">
<button class="size-8 rounded-lg bg-primary text-white text-xs font-bold shadow-md shadow-primary/20">1</button>
<button class="size-8 rounded-lg text-slate-600 dark:text-slate-400 text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800">2</button>
<button class="size-8 rounded-lg text-slate-600 dark:text-slate-400 text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800">3</button>
<span class="px-2 text-slate-400">...</span>
<button class="size-8 rounded-lg text-slate-600 dark:text-slate-400 text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800">6,145</button>
</div>
<button class="p-2 text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
<span class="material-symbols-outlined">chevron_right</span>
</button>
<button class="p-2 text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
<span class="material-symbols-outlined">last_page</span>
</button>
</div>
</div>
</div>
<!-- Footer Security -->
<div class="mt-8 flex items-center justify-center gap-4 py-4 border-t border-slate-200 dark:border-slate-800">
<div class="flex items-center gap-2 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
<span class="material-symbols-outlined text-sm">lock</span>
<span>Accès Sécurisé 256-bit</span>
</div>
<div class="size-1 rounded-full bg-slate-300"></div>
<div class="flex items-center gap-2 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
<span class="material-symbols-outlined text-sm">shield</span>
<span>Plateforme Certifiée ANTIC</span>
</div>
</div>
</div>
</main>
</div>
</body></html>