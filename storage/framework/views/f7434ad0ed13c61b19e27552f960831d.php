<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Centre d'État Civil</title>

<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>


<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="<?php echo e(asset('css/centre-dashboard.css')); ?>" rel="stylesheet">
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-[#0d121b] dark:text-gray-100 min-h-screen flex flex-col overflow-x-hidden">
<!-- Top Navigation Bar -->
<header class="sticky top-0 z-50 flex items-center justify-between whitespace-nowrap border-b border-solid border-border-light bg-white dark:bg-[#1a202c] dark:border-gray-700 px-6 py-3 shadow-sm">
<div class="flex items-center gap-4 text-[#0d121b] dark:text-white">
<div class="size-8 text-primary">
<svg class="w-full h-full" fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_6_319)">
<path d="M8.57829 8.57829C5.52816 11.6284 3.451 15.5145 2.60947 19.7452C1.76794 23.9758 2.19984 28.361 3.85056 32.3462C5.50128 36.3314 8.29667 39.7376 11.8832 42.134C15.4698 44.5305 19.6865 45.8096 24 45.8096C28.3135 45.8096 32.5302 44.5305 36.1168 42.134C39.7033 39.7375 42.4987 36.3314 44.1494 32.3462C45.8002 28.361 46.2321 23.9758 45.3905 19.7452C44.549 15.5145 42.4718 11.6284 39.4217 8.57829L24 24L8.57829 8.57829Z" fill="currentColor"></path>
</g>
<defs>
<clippath id="clip0_6_319"><rect fill="white" height="48" width="48"></rect></clippath>
</defs>
</svg>
</div>
<div class="flex flex-col">
<h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">MonActe.cm</h2>
<span class="text-xs text-gray-500 dark:text-gray-400 font-medium">Centre d’État Civil - Mairie de Yaoundé I</span>
</div>
</div>
<div class="flex items-center gap-4 sm:gap-6">
<div class="hidden sm:flex gap-2">
<button class="flex items-center justify-center rounded-lg h-10 w-10 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 transition-colors">
<span class="material-symbols-outlined text-[24px]">notifications</span>
</button>
<button class="flex items-center justify-center rounded-lg h-10 w-10 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300 transition-colors">
<span class="material-symbols-outlined text-[24px]">help</span>
</button>
</div>
<div class="flex items-center gap-3 pl-4 border-l border-border-light dark:border-gray-700">
<div class="hidden md:flex flex-col items-end">
<span class="text-sm font-semibold">Jean Paul N.</span>
<span class="text-xs text-gray-500 dark:text-gray-400">Agent Administratif</span>
</div>
<div class="bg-center bg-no-repeat bg-cover rounded-full size-10 ring-2 ring-white dark:ring-gray-800 shadow-sm" data-alt="Portrait of an administrative agent" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDCKecZPZfLHllXqE7ByzU1kYgwni9Uj6mKXH8FSX17bPH9mq0hs_XHd8IB2H_HDPZmurh8FGhDxhQXdIh2gKqgdJUm_9g5m2X3aeTIyxvbtEWxeaajYA5A8QqXSgQ17GJuleG7kGv8xuZU6pRYIjYN1i9ROhxi77kRSBDw9pmyWtKCrMBs-vyaN5Ic5BOd1BJBYJP0jTPGv463pABHBcYopLzgwKCaAm3vfxh_rLtHWQqrs4J81qRKMBv01pc8ZMeaBjcjGdnhqA");'></div>
</div>
</div>
</header>
<!-- Main Content Layout -->
<main class="flex-1 w-full max-w-[1440px] mx-auto p-4 sm:p-6 lg:p-8">
<!-- Page Heading -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
<div class="flex flex-col gap-1">
<h1 class="text-[#0d121b] dark:text-white text-3xl font-black leading-tight tracking-[-0.033em]">Tableau de bord</h1>
<p class="text-[#4c669a] dark:text-gray-400 text-base font-normal">Aperçu de l'activité du Centre d'État Civil de Yaoundé I</p>
</div>
<div class="flex items-center gap-3">
<button class="flex items-center justify-center rounded-lg h-10 bg-white dark:bg-gray-800 border border-border-light dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 text-[#0d121b] dark:text-white gap-2 text-sm font-bold px-4 transition-colors">
<span class="material-symbols-outlined text-[20px]">refresh</span>
<span>Actualiser</span>
</button>
<button class="flex items-center justify-center rounded-lg h-10 bg-primary hover:bg-primary/90 text-white gap-2 text-sm font-bold px-4 shadow-lg shadow-primary/20 transition-colors">
<span class="material-symbols-outlined text-[20px]">add</span>
<span class="hidden sm:inline">Nouvelle saisie</span>
</button>
</div>
</div>
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
<!-- Stat 1 -->
<div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-border-light dark:border-gray-700 shadow-sm flex flex-col gap-4 relative overflow-hidden group">
<div class="absolute right-0 top-0 p-6 opacity-5 group-hover:opacity-10 transition-opacity">
<span class="material-symbols-outlined text-[100px] text-primary">inbox</span>
</div>
<div class="flex items-center gap-3 z-10">
<div class="p-2 bg-primary/10 rounded-lg text-primary">
<span class="material-symbols-outlined text-[24px]">inbox</span>
</div>
<p class="text-gray-600 dark:text-gray-400 text-sm font-semibold uppercase tracking-wider">Demandes reçues</p>
</div>
<div class="flex items-end gap-3 z-10">
<p class="text-[#0d121b] dark:text-white text-4xl font-bold leading-none">142</p>
<div class="flex items-center text-[#07883b] bg-[#07883b]/10 px-2 py-0.5 rounded text-sm font-medium">
<span class="material-symbols-outlined text-[16px] mr-1">trending_up</span>
<span>+5%</span>
</div>
</div>
<p class="text-sm text-gray-500 z-10">En attente de traitement ce mois</p>
</div>
<!-- Stat 2 -->
<div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-border-light dark:border-gray-700 shadow-sm flex flex-col gap-4 relative overflow-hidden group">
<div class="absolute right-0 top-0 p-6 opacity-5 group-hover:opacity-10 transition-opacity">
<span class="material-symbols-outlined text-[100px] text-[#07883b]">check_circle</span>
</div>
<div class="flex items-center gap-3 z-10">
<div class="p-2 bg-[#07883b]/10 rounded-lg text-[#07883b]">
<span class="material-symbols-outlined text-[24px]">check_circle</span>
</div>
<p class="text-gray-600 dark:text-gray-400 text-sm font-semibold uppercase tracking-wider">Demandes validées</p>
</div>
<div class="flex items-end gap-3 z-10">
<p class="text-[#0d121b] dark:text-white text-4xl font-bold leading-none">89</p>
<div class="flex items-center text-[#07883b] bg-[#07883b]/10 px-2 py-0.5 rounded text-sm font-medium">
<span class="material-symbols-outlined text-[16px] mr-1">trending_up</span>
<span>+12%</span>
</div>
</div>
<p class="text-sm text-gray-500 z-10">Actes délivrés avec succès</p>
</div>
<!-- Stat 3 -->
<div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-border-light dark:border-gray-700 shadow-sm flex flex-col gap-4 relative overflow-hidden group">
<div class="absolute right-0 top-0 p-6 opacity-5 group-hover:opacity-10 transition-opacity">
<span class="material-symbols-outlined text-[100px] text-[#e73908]">cancel</span>
</div>
<div class="flex items-center gap-3 z-10">
<div class="p-2 bg-[#e73908]/10 rounded-lg text-[#e73908]">
<span class="material-symbols-outlined text-[24px]">cancel</span>
</div>
<p class="text-gray-600 dark:text-gray-400 text-sm font-semibold uppercase tracking-wider">Demandes rejetées</p>
</div>
<div class="flex items-end gap-3 z-10">
<p class="text-[#0d121b] dark:text-white text-4xl font-bold leading-none">12</p>
<div class="flex items-center text-[#e73908] bg-[#e73908]/10 px-2 py-0.5 rounded text-sm font-medium">
<span class="material-symbols-outlined text-[16px] mr-1">trending_down</span>
<span>-2%</span>
</div>
</div>
<p class="text-sm text-gray-500 z-10">Dossiers incomplets ou invalides</p>
</div>
</div>
<!-- Table Section -->
<div class="bg-white dark:bg-gray-800 border border-border-light dark:border-gray-700 rounded-xl shadow-sm flex flex-col overflow-hidden">
<!-- Table Toolbar -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 p-5 border-b border-border-light dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
<h2 class="text-[#0d121b] dark:text-white text-xl font-bold leading-tight">Liste des demandes</h2>
<div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
<!-- Search -->
<div class="relative flex-grow md:flex-grow-0">
<div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
<span class="material-symbols-outlined text-gray-400 text-[20px]">search</span>
</div>
<input class="block w-full md:w-64 p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-primary focus:border-primary dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Rechercher (Nom, N° Dossier)" type="text"/>
</div>
<!-- Filter Button -->
<button class="flex items-center justify-center p-2 text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600">
<span class="material-symbols-outlined text-[20px]">filter_list</span>
</button>
<!-- Export Button -->
<button class="flex items-center justify-center rounded-lg h-[38px] bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600 gap-2 text-sm font-semibold px-4">
<span class="material-symbols-outlined text-[20px]">download</span>
<span class="hidden sm:inline">Exporter</span>
</button>
</div>
</div>
<!-- Table -->
<div class="overflow-x-auto">
<table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
<thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b border-border-light dark:border-gray-600">
<tr>
<th class="px-6 py-4 font-bold" scope="col">N° Dossier</th>
<th class="px-6 py-4 font-bold" scope="col">Demandeur</th>
<th class="px-6 py-4 font-bold" scope="col">Date de Demande</th>
<th class="px-6 py-4 font-bold" scope="col">Type d'Acte</th>
<th class="px-6 py-4 font-bold" scope="col">Statut</th>
<th class="px-6 py-4 font-bold text-right" scope="col">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-border-light dark:divide-gray-700">
<!-- Row 1 -->
<tr class="bg-white hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700 transition-colors">
<td class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                                #REQ-2023-8490
                            </td>
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-semibold text-[#0d121b] dark:text-white">Amadou Bella</span>
<span class="text-xs text-gray-500">Né le 12/04/1990 à Yaoundé</span>
</div>
</td>
<td class="px-6 py-4">
                                24 Oct 2023
                            </td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">Naissance</span>
</td>
<td class="px-6 py-4">
<div class="flex items-center">
<div class="h-2.5 w-2.5 rounded-full bg-yellow-400 mr-2"></div>
<span class="font-medium text-yellow-600 dark:text-yellow-400">En attente</span>
</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex items-center justify-end gap-2">
<button class="p-2 text-green-600 hover:bg-green-50 rounded-full dark:hover:bg-green-900/20 transition-colors" title="Valider">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<button class="p-2 text-red-600 hover:bg-red-50 rounded-full dark:hover:bg-red-900/20 transition-colors" title="Rejeter">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
<button class="p-2 text-gray-500 hover:bg-gray-100 rounded-full dark:text-gray-400 dark:hover:bg-gray-700 transition-colors" title="Voir détails">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</td>
</tr>
<!-- Row 2 -->
<tr class="bg-white hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700 transition-colors">
<td class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                                #REQ-2023-8491
                            </td>
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-semibold text-[#0d121b] dark:text-white">Marie Thérèse Onguene</span>
<span class="text-xs text-gray-500">Née le 05/09/1985 à Douala</span>
</div>
</td>
<td class="px-6 py-4">
                                23 Oct 2023
                            </td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300">Mariage</span>
</td>
<td class="px-6 py-4">
<div class="flex items-center">
<div class="h-2.5 w-2.5 rounded-full bg-green-500 mr-2"></div>
<span class="font-medium text-green-600 dark:text-green-400">Validé</span>
</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex items-center justify-end gap-2">
<button class="p-2 text-gray-300 cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<button class="p-2 text-gray-300 cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
<button class="p-2 text-gray-500 hover:bg-gray-100 rounded-full dark:text-gray-400 dark:hover:bg-gray-700 transition-colors" title="Voir détails">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</td>
</tr>
<!-- Row 3 -->
<tr class="bg-white hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700 transition-colors">
<td class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                                #REQ-2023-8492
                            </td>
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-semibold text-[#0d121b] dark:text-white">Patrick Mbarga</span>
<span class="text-xs text-gray-500">Né le 30/01/1995 à Edéa</span>
</div>
</td>
<td class="px-6 py-4">
                                22 Oct 2023
                            </td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">Naissance</span>
</td>
<td class="px-6 py-4">
<div class="flex items-center">
<div class="h-2.5 w-2.5 rounded-full bg-red-500 mr-2"></div>
<span class="font-medium text-red-600 dark:text-red-400">Rejeté</span>
</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex items-center justify-end gap-2">
<button class="p-2 text-gray-300 cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<button class="p-2 text-gray-300 cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
<button class="p-2 text-gray-500 hover:bg-gray-100 rounded-full dark:text-gray-400 dark:hover:bg-gray-700 transition-colors" title="Voir détails">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</td>
</tr>
<!-- Row 4 -->
<tr class="bg-white hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700 transition-colors">
<td class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                                #REQ-2023-8493
                            </td>
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-semibold text-[#0d121b] dark:text-white">Esther Fouda</span>
<span class="text-xs text-gray-500">Née le 15/07/2000 à Mbalmayo</span>
</div>
</td>
<td class="px-6 py-4">
                                21 Oct 2023
                            </td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">Naissance</span>
</td>
<td class="px-6 py-4">
<div class="flex items-center">
<div class="h-2.5 w-2.5 rounded-full bg-yellow-400 mr-2"></div>
<span class="font-medium text-yellow-600 dark:text-yellow-400">En attente</span>
</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex items-center justify-end gap-2">
<button class="p-2 text-green-600 hover:bg-green-50 rounded-full dark:hover:bg-green-900/20 transition-colors" title="Valider">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<button class="p-2 text-red-600 hover:bg-red-50 rounded-full dark:hover:bg-red-900/20 transition-colors" title="Rejeter">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
<button class="p-2 text-gray-500 hover:bg-gray-100 rounded-full dark:text-gray-400 dark:hover:bg-gray-700 transition-colors" title="Voir détails">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</td>
</tr>
<!-- Row 5 -->
<tr class="bg-white hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700 transition-colors">
<td class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                                #REQ-2023-8494
                            </td>
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-semibold text-[#0d121b] dark:text-white">Pierre Kamga</span>
<span class="text-xs text-gray-500">Né le 02/03/1988 à Bafoussam</span>
</div>
</td>
<td class="px-6 py-4">
                                21 Oct 2023
                            </td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded text-xs font-medium bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300">Décès</span>
</td>
<td class="px-6 py-4">
<div class="flex items-center">
<div class="h-2.5 w-2.5 rounded-full bg-yellow-400 mr-2"></div>
<span class="font-medium text-yellow-600 dark:text-yellow-400">En attente</span>
</div>
</td>
<td class="px-6 py-4 text-right">
<div class="flex items-center justify-end gap-2">
<button class="p-2 text-green-600 hover:bg-green-50 rounded-full dark:hover:bg-green-900/20 transition-colors" title="Valider">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<button class="p-2 text-red-600 hover:bg-red-50 rounded-full dark:hover:bg-red-900/20 transition-colors" title="Rejeter">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
<button class="p-2 text-gray-500 hover:bg-gray-100 rounded-full dark:text-gray-400 dark:hover:bg-gray-700 transition-colors" title="Voir détails">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="flex items-center justify-between p-4 border-t border-border-light dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
<span class="text-sm text-gray-500 dark:text-gray-400">
                    Affichage de <span class="font-semibold text-gray-900 dark:text-white">1-5</span> sur <span class="font-semibold text-gray-900 dark:text-white">142</span>
</span>
<div class="inline-flex items-center -space-x-px">
<button class="px-3 py-2 ml-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-l-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
<span class="material-symbols-outlined text-[16px]">chevron_left</span>
</button>
<button class="px-3 py-2 leading-tight text-primary bg-primary/10 border border-primary hover:bg-primary/20 hover:text-primary dark:bg-gray-700 dark:border-gray-600 dark:text-white">1</button>
<button class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">2</button>
<button class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">3</button>
<button class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 rounded-r-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</div>
</div>
</div>
</main>
</body></html><?php /**PATH /home/kali/Musique/Monacte/resources/views/centers/dashboard.blade.php ENDPATH**/ ?>