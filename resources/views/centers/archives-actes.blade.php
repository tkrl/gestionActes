<!DOCTYPE html>

<html class="dark" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>{{ $title ?? 'Archives des Actes' }}</title>

<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>



<meta name="csrf-token" content="{{ csrf_token() }}">
@vite(['resources/css/vendor.css','resources/css/centre/archives_actes.css','resources/js/vendor.js','resources/js/centre/archives_actes.js'])
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-white selection:bg-primary/30">
<div class="flex h-screen overflow-hidden">
<!-- Side Navigation Bar -->
<aside class="w-72 flex flex-col bg-[#111722] border-r border-[#232f48] h-full shrink-0">
<div class="p-6">
<div class="flex items-center gap-3 mb-10">
<div class="size-10 rounded-lg bg-primary flex items-center justify-center shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-white">fingerprint</span>
</div>
<div class="flex flex-col">
<h1 class="text-white text-base font-bold leading-tight tracking-tight uppercase">DÉMAT-CIVIL</h1>
<p class="text-[#92a4c9] text-[10px] font-medium leading-normal tracking-widest uppercase">République du Cameroun</p>
</div>
</div>
<nav class="flex flex-col gap-1.5">
<a class="flex items-center gap-3 px-4 py-3 text-[#92a4c9] hover:text-white hover:bg-white/5 rounded-lg transition-all" href="#">
<span class="material-symbols-outlined">dashboard</span>
<span class="text-sm font-medium">Tableau de bord</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 bg-primary/10 text-primary border border-primary/20 rounded-lg transition-all" href="#">
<span class="material-symbols-outlined fill-1">inventory_2</span>
<span class="text-sm font-semibold">Archives des Actes</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-[#92a4c9] hover:text-white hover:bg-white/5 rounded-lg transition-all" href="#">
<span class="material-symbols-outlined">add_circle</span>
<span class="text-sm font-medium">Génération d'actes</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-[#92a4c9] hover:text-white hover:bg-white/5 rounded-lg transition-all" href="#">
<span class="material-symbols-outlined">bar_chart</span>
<span class="text-sm font-medium">Statistiques</span>
</a>
<div class="my-4 border-t border-[#232f48]"></div>
<a class="flex items-center gap-3 px-4 py-3 text-[#92a4c9] hover:text-white hover:bg-white/5 rounded-lg transition-all" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="text-sm font-medium">Paramètres</span>
</a>
</nav>
</div>
<div class="mt-auto p-6">
<button class="w-full flex items-center justify-center gap-2 bg-primary hover:bg-primary/90 text-white font-bold py-3 rounded-lg shadow-lg shadow-primary/20 transition-all">
<span class="material-symbols-outlined text-[20px]">post_add</span>
<span class="text-sm">Nouvel Acte</span>
</button>
</div>
</aside>
<!-- Main Content -->
<main class="flex-1 flex flex-col min-w-0 overflow-hidden">
<!-- Top Navbar -->
<header class="flex items-center justify-between px-8 py-4 border-b border-[#232f48] bg-[#111722]/80 backdrop-blur-md sticky top-0 z-10">
<div class="flex flex-col">
<h2 class="text-xl font-bold text-white tracking-tight">Archives des Actes de Naissance</h2>
<p class="text-[#92a4c9] text-xs">Gestion centralisée des registres dématérialisés</p>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-2 bg-[#232f48] px-3 py-1.5 rounded-full">
<div class="size-2 rounded-full bg-green-500 animate-pulse"></div>
<span class="text-xs font-medium text-[#92a4c9]">Système Connecté: Yaoundé VI</span>
</div>
<div class="flex items-center gap-2">
<button class="p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:text-white transition-colors">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:text-white transition-colors">
<span class="material-symbols-outlined">account_circle</span>
</button>
</div>
</div>
</header>
<div class="flex-1 overflow-y-auto bg-background-dark">
<!-- Stats Strip -->
<div class="grid grid-cols-3 gap-6 p-8">
<div class="glass-panel p-5 rounded-xl">
<div class="flex justify-between items-start">
<div>
<p class="text-[#92a4c9] text-sm font-medium mb-1">Total Archives</p>
<h3 class="text-2xl font-bold text-white">128,450</h3>
</div>
<div class="p-2 bg-primary/20 rounded-lg">
<span class="material-symbols-outlined text-primary">storage</span>
</div>
</div>
<p class="text-green-400 text-xs font-medium mt-3 flex items-center gap-1">
<span class="material-symbols-outlined text-xs">trending_up</span> +12% ce mois
                        </p>
</div>
<div class="glass-panel p-5 rounded-xl">
<div class="flex justify-between items-start">
<div>
<p class="text-[#92a4c9] text-sm font-medium mb-1">Générés Aujourd'hui</p>
<h3 class="text-2xl font-bold text-white">42</h3>
</div>
<div class="p-2 bg-primary/20 rounded-lg">
<span class="material-symbols-outlined text-primary">description</span>
</div>
</div>
<p class="text-green-400 text-xs font-medium mt-3 flex items-center gap-1">
<span class="material-symbols-outlined text-xs">trending_up</span> +5% vs hier
                        </p>
</div>
<div class="glass-panel p-5 rounded-xl">
<div class="flex justify-between items-start">
<div>
<p class="text-[#92a4c9] text-sm font-medium mb-1">Vérifications QR</p>
<h3 class="text-2xl font-bold text-white">1,205</h3>
</div>
<div class="p-2 bg-primary/20 rounded-lg">
<span class="material-symbols-outlined text-primary">qr_code_scanner</span>
</div>
</div>
<p class="text-red-400 text-xs font-medium mt-3 flex items-center gap-1">
<span class="material-symbols-outlined text-xs">trending_down</span> -2% vs hier
                        </p>
</div>
</div>
<!-- Search and Filters Bar -->
<div class="px-8 pb-4">
<div class="glass-panel p-4 rounded-xl flex flex-wrap items-center gap-4">
<div class="flex-1 min-w-[300px]">
<div class="relative">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[#92a4c9]">search</span>
<input class="w-full bg-[#111722] border-none focus:ring-1 focus:ring-primary text-white pl-12 pr-4 py-3 rounded-lg placeholder:text-[#92a4c9] text-sm" placeholder="Rechercher par nom, numéro d'acte ou date..." type="text"/>
</div>
</div>
<div class="flex gap-2">
<button class="flex items-center gap-2 px-4 py-2 bg-[#232f48] hover:bg-[#324467] rounded-lg text-sm font-medium transition-colors">
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                Aujourd'hui
                            </button>
<button class="flex items-center gap-2 px-4 py-2 bg-[#232f48] hover:bg-[#324467] rounded-lg text-sm font-medium transition-colors">
<span class="material-symbols-outlined text-[18px]">filter_list</span>
                                Filtres avancés
                            </button>
</div>
</div>
</div>
<!-- Main Grid Section -->
<div class="flex gap-8 p-8 pt-2">
<!-- Archive Grid -->
<div class="flex-1">
<div class="flex items-center justify-between mb-6">
<div class="flex items-center gap-3">
<span class="text-lg font-semibold">Répertoire des actes</span>
<span class="px-2 py-0.5 bg-primary/20 text-primary text-[10px] font-bold rounded-full uppercase">Résultats: 12</span>
</div>
<div class="flex bg-[#232f48] p-1 rounded-lg">
<button class="p-1.5 bg-[#1152d4] rounded-md shadow-inner text-white">
<span class="material-symbols-outlined text-[20px]">grid_view</span>
</button>
<button class="p-1.5 text-[#92a4c9] hover:text-white transition-colors">
<span class="material-symbols-outlined text-[20px]">view_list</span>
</button>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
<!-- Card 1 -->
<div class="glass-panel rounded-xl overflow-hidden group hover:border-primary/50 transition-all duration-300 flex">
<div class="w-32 certificate-preview relative shrink-0">
<div class="absolute inset-0 flex items-center justify-center opacity-20 group-hover:opacity-40 transition-opacity">
<span class="material-symbols-outlined text-4xl">article</span>
</div>
<div class="absolute inset-0 bg-gradient-to-t from-[#111722] to-transparent"></div>
<div class="absolute bottom-2 left-2 px-1.5 py-0.5 bg-green-500/80 rounded text-[8px] font-bold uppercase">Original</div>
</div>
<div class="p-4 flex flex-col flex-1">
<div class="mb-3">
<p class="text-[10px] text-[#92a4c9] font-medium mb-0.5">Acte N° 00342/RC/2023</p>
<h4 class="font-bold text-white text-sm line-clamp-1">EKANI MVONDO Jean-Paul</h4>
</div>
<div class="space-y-2 mb-4">
<div class="flex items-center gap-2 text-[#92a4c9]">
<span class="material-symbols-outlined text-[14px]">event</span>
<span class="text-[11px]">12 Oct. 2023</span>
</div>
<div class="flex items-center gap-2 text-[#92a4c9]">
<span class="material-symbols-outlined text-[14px]">location_on</span>
<span class="text-[11px] line-clamp-1">Centre d'état civil de Douala V</span>
</div>
</div>
<div class="mt-auto grid grid-cols-4 gap-2 border-t border-[#232f48] pt-3">
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Visualiser le PDF">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Imprimer">
<span class="material-symbols-outlined text-[18px]">print</span>
</button>
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Partager">
<span class="material-symbols-outlined text-[18px]">share</span>
</button>
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Vérifier QR">
<span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
</button>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="glass-panel rounded-xl overflow-hidden group hover:border-primary/50 transition-all duration-300 flex">
<div class="w-32 certificate-preview relative shrink-0">
<div class="absolute inset-0 flex items-center justify-center opacity-20 group-hover:opacity-40 transition-opacity">
<span class="material-symbols-outlined text-4xl">article</span>
</div>
<div class="absolute inset-0 bg-gradient-to-t from-[#111722] to-transparent"></div>
<div class="absolute bottom-2 left-2 px-1.5 py-0.5 bg-primary/80 rounded text-[8px] font-bold uppercase">Duplicata</div>
</div>
<div class="p-4 flex flex-col flex-1">
<div class="mb-3">
<p class="text-[10px] text-[#92a4c9] font-medium mb-0.5">Acte N° 00451/RC/2023</p>
<h4 class="font-bold text-white text-sm line-clamp-1">NGO BINDJEME Marie-Claire</h4>
</div>
<div class="space-y-2 mb-4">
<div class="flex items-center gap-2 text-[#92a4c9]">
<span class="material-symbols-outlined text-[14px]">event</span>
<span class="text-[11px]">15 Oct. 2023</span>
</div>
<div class="flex items-center gap-2 text-[#92a4c9]">
<span class="material-symbols-outlined text-[14px]">location_on</span>
<span class="text-[11px] line-clamp-1">Centre d'état civil de Yaoundé II</span>
</div>
</div>
<div class="mt-auto grid grid-cols-4 gap-2 border-t border-[#232f48] pt-3">
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Visualiser le PDF">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Imprimer">
<span class="material-symbols-outlined text-[18px]">print</span>
</button>
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Partager">
<span class="material-symbols-outlined text-[18px]">share</span>
</button>
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Vérifier QR">
<span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
</button>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="glass-panel rounded-xl overflow-hidden group hover:border-primary/50 transition-all duration-300 flex">
<div class="w-32 certificate-preview relative shrink-0">
<div class="absolute inset-0 flex items-center justify-center opacity-20 group-hover:opacity-40 transition-opacity">
<span class="material-symbols-outlined text-4xl">article</span>
</div>
<div class="absolute inset-0 bg-gradient-to-t from-[#111722] to-transparent"></div>
<div class="absolute bottom-2 left-2 px-1.5 py-0.5 bg-green-500/80 rounded text-[8px] font-bold uppercase">Original</div>
</div>
<div class="p-4 flex flex-col flex-1">
<div class="mb-3">
<p class="text-[10px] text-[#92a4c9] font-medium mb-0.5">Acte N° 00512/RC/2023</p>
<h4 class="font-bold text-white text-sm line-clamp-1">ABENA Noah Samuel</h4>
</div>
<div class="space-y-2 mb-4">
<div class="flex items-center gap-2 text-[#92a4c9]">
<span class="material-symbols-outlined text-[14px]">event</span>
<span class="text-[11px]">16 Oct. 2023</span>
</div>
<div class="flex items-center gap-2 text-[#92a4c9]">
<span class="material-symbols-outlined text-[14px]">location_on</span>
<span class="text-[11px] line-clamp-1">Centre d'état civil de Bafoussam</span>
</div>
</div>
<div class="mt-auto grid grid-cols-4 gap-2 border-t border-[#232f48] pt-3">
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Visualiser le PDF">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Imprimer">
<span class="material-symbols-outlined text-[18px]">print</span>
</button>
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Partager">
<span class="material-symbols-outlined text-[18px]">share</span>
</button>
<button class="flex items-center justify-center p-2 rounded-lg bg-[#232f48] text-[#92a4c9] hover:bg-primary hover:text-white transition-all" title="Vérifier QR">
<span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
</button>
</div>
</div>
</div>
</div>
<!-- More results hint -->
<div class="mt-10 flex justify-center">
<button class="px-6 py-2 bg-[#232f48] hover:bg-[#324467] text-white text-sm font-semibold rounded-lg transition-colors flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">expand_more</span>
                                Charger plus d'archives
                            </button>
</div>
</div>
<!-- Right Sidebar Filters -->
<aside class="w-80 shrink-0">
<div class="glass-panel rounded-xl p-6 sticky top-24">
<h4 class="text-white font-bold mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">tune</span>
                                Filtres Avancés
                            </h4>
<div class="space-y-6">
<div>
<label class="block text-[#92a4c9] text-xs font-bold uppercase mb-3">Période</label>
<div class="space-y-2">
<select class="w-full bg-[#111722] border-none focus:ring-1 focus:ring-primary text-white text-sm rounded-lg py-2.5">
<option>Mois en cours</option>
<option>Derniers 3 mois</option>
<option>Année 2023</option>
<option>Plage personnalisée</option>
</select>
</div>
</div>
<div>
<label class="block text-[#92a4c9] text-xs font-bold uppercase mb-3">Région</label>
<div class="space-y-2">
<select class="w-full bg-[#111722] border-none focus:ring-1 focus:ring-primary text-white text-sm rounded-lg py-2.5">
<option>Toutes les régions</option>
<option>Centre</option>
<option>Littoral</option>
<option>Ouest</option>
<option>Nord</option>
</select>
</div>
</div>
<div>
<label class="block text-[#92a4c9] text-xs font-bold uppercase mb-3">Type d'acte</label>
<div class="flex flex-col gap-2">
<label class="flex items-center gap-3 cursor-pointer group">
<input checked="" class="rounded border-none bg-[#232f48] text-primary focus:ring-0" type="checkbox"/>
<span class="text-sm text-white group-hover:text-primary transition-colors">Original</span>
</label>
<label class="flex items-center gap-3 cursor-pointer group">
<input checked="" class="rounded border-none bg-[#232f48] text-primary focus:ring-0" type="checkbox"/>
<span class="text-sm text-white group-hover:text-primary transition-colors">Duplicata / Souche</span>
</label>
</div>
</div>
<div class="pt-6 border-t border-[#232f48]">
<button class="w-full bg-primary/20 hover:bg-primary text-primary hover:text-white font-bold py-3 rounded-lg transition-all text-sm mb-3">
                                        Appliquer les filtres
                                    </button>
<button class="w-full text-[#92a4c9] hover:text-white text-xs font-medium text-center">
                                        Réinitialiser tous les filtres
                                    </button>
</div>
</div>
<!-- Help Box -->
<div class="mt-8 p-4 bg-primary/10 rounded-lg border border-primary/20">
<div class="flex gap-3">
<span class="material-symbols-outlined text-primary text-[20px]">info</span>
<div>
<p class="text-white text-[11px] font-bold mb-1">Authenticité QR</p>
<p class="text-[#92a4c9] text-[10px] leading-relaxed">Chaque acte généré possède un QR code unique scannable par les autorités pour vérifier l'authenticité sur nos serveurs.</p>
</div>
</div>
</div>
</div>
</aside>
</div>
</div>
</main>
</div>
<!-- Floating Security Tag -->
<div class="fixed bottom-6 right-6 flex items-center gap-2 bg-[#111722] border border-[#232f48] px-4 py-2 rounded-full shadow-2xl z-50">
<span class="material-symbols-outlined text-green-500 text-[18px]">verified_user</span>
<span class="text-[10px] font-bold text-white uppercase tracking-wider">Session Sécurisée AES-256</span>
</div>
</body></html>