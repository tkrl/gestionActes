<!DOCTYPE html>

<html class="light" lang="fr"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>{{ $title ?? 'Génération et Archivage' }}</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800&amp;family=Caveat:wght@400;700&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->

<!-- Theme Configuration -->



<meta name="csrf-token" content="{{ csrf_token() }}">
@vite(['resources/css/vendor.css','resources/css/centre/generation_archivage.css','resources/js/vendor.js','resources/js/centre/generation_archivage.js'])
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-slate-900 dark:text-white h-screen overflow-hidden flex">
<!-- Sidebar -->
<aside class="w-64 bg-white dark:bg-[#1a202c] border-r border-slate-200 dark:border-slate-800 flex flex-col justify-between h-full shrink-0 z-20 hidden lg:flex">
<div class="flex flex-col h-full p-4">
<div class="flex flex-col mb-8 px-2">
<div class="flex items-center gap-2 mb-1">
<svg aria-label="Drapeau du Cameroun" class="w-8 h-8 rounded-sm" role="img" viewbox="0 0 3 2" xmlns="http://www.w3.org/2000/svg">
<rect fill="#007A5E" height="2" width="1" x="0" y="0"></rect>
<rect fill="#CE1126" height="2" width="1" x="1" y="0"></rect>
<rect fill="#FCD116" height="2" width="1" x="2" y="0"></rect>
<path d="M1.5 0.35 L1.62 0.72 L2.01 0.72 L1.69 0.94 L1.81 1.31 L1.5 1.09 L1.19 1.31 L1.31 0.94 L0.99 0.72 L1.38 0.72 Z" fill="#FCD116"></path>
</svg>
<h1 class="text-slate-900 dark:text-white text-base font-bold leading-normal">État Civil Numérique</h1>
</div>
<p class="text-primary text-xs font-semibold uppercase tracking-wider pl-10">République du Cameroun</p>
</div>
<div class="flex flex-col gap-1 flex-1">
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary transition-colors group" href="#">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary">dashboard</span>
<p class="text-sm font-medium">Tableau de bord</p>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary/10 text-primary" href="#">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">description</span>
<p class="text-sm font-medium">Actes d'état civil</p>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary transition-colors group" href="#">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary">book</span>
<p class="text-sm font-medium">Registres</p>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary transition-colors group" href="#">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary">folder</span>
<p class="text-sm font-medium">Archives</p>
</a>
</div>
<div class="mt-auto border-t border-slate-100 dark:border-slate-800 pt-4">
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary transition-colors group" href="#">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary">settings</span>
<p class="text-sm font-medium">Paramètres</p>
</a>
</div>
</div>
</aside>
<!-- Main Content -->
<main class="flex-1 flex flex-col h-full overflow-hidden relative">
<!-- Top Navigation (Breadcrumbs & User) -->
<header class="h-16 bg-white dark:bg-[#1a202c] border-b border-slate-200 dark:border-slate-800 flex items-center justify-between px-6 shrink-0 z-10">
<div class="flex items-center gap-2">
<!-- Mobile Menu Button -->
<button class="lg:hidden text-slate-500 hover:text-primary mr-2">
<span class="material-symbols-outlined">menu</span>
</button>
<!-- Breadcrumbs -->
<div class="flex items-center text-sm">
<a class="text-slate-500 hover:text-primary font-medium" href="#">Accueil</a>
<span class="text-slate-400 mx-2">/</span>
<a class="text-slate-500 hover:text-primary font-medium" href="#">Actes de naissance</a>
<span class="text-slate-400 mx-2">/</span>
<span class="text-primary font-medium">Génération</span>
</div>
</div>
<div class="flex items-center gap-4">
<button class="relative p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white dark:border-[#1a202c]"></span>
</button>
<div class="flex items-center gap-3 pl-4 border-l border-slate-200 dark:border-slate-700">
<div class="text-right hidden md:block">
<p class="text-sm font-medium text-slate-900 dark:text-white">{{ $user->name ?? 'Agent' }}</p>
<p class="text-xs text-slate-500">{{ $center->commune ?? '—' }}</p>
</div>
<div class="w-9 h-9 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                        AM
                    </div>
</div>
</div>
</header>
<!-- Scrollable Content Area -->
<div class="flex-1 overflow-y-auto p-4 lg:p-8 scroll-smooth">
<div class="max-w-[1600px] mx-auto">
<!-- Page Heading -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
<div>
<h2 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Génération et Archivage</h2>
<p class="text-slate-500 mt-1">Dossier N° {{ $birthRequest->id ?? '—' }} • Mairie de {{ $center->commune ?? '—' }}</p>
</div>
<div class="flex items-center gap-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
<span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                            Prêt à générer
                        </span>
</div>
</div>
<!-- Main Grid Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
<!-- Left Column: Controls & Data -->
<div class="lg:col-span-5 flex flex-col gap-6">
<!-- Data Summary Card -->
<div class="bg-white dark:bg-[#1a202c] rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
<div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
<h3 class="font-semibold text-slate-800 dark:text-slate-200">Vérification des données</h3>
<button class="text-primary text-sm font-medium hover:underline">Modifier</button>
</div>
<div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6">
<div class="flex flex-col gap-1">
<p class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Nom de l'enfant</p>
<p class="text-slate-900 dark:text-white font-medium">{{ $birthRequest->certificate->child_full_name ?? '—' }}</p>
</div>
<div class="flex flex-col gap-1">
<p class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Date de naissance</p>
<p class="text-slate-900 dark:text-white font-medium">{{ optional($birthRequest->certificate->birth_date)->translatedFormat('d F Y') ?? '—' }}</p>
</div>
<div class="flex flex-col gap-1">
<p class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Lieu de naissance</p>
<p class="text-slate-900 dark:text-white font-medium">{{ $birthRequest->certificate->birth_place ?? '—' }}</p>
</div>
<div class="flex flex-col gap-1">
<p class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Sexe</p>
<p class="text-slate-900 dark:text-white font-medium">Masculin</p>
</div>
<div class="flex flex-col gap-1 border-t border-slate-100 dark:border-slate-700 pt-4 sm:col-span-2">
<p class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Filiation</p>
<p class="text-slate-900 dark:text-white font-medium">Fils de <span class="font-bold">Paul Biya</span> et de <span class="font-bold">Marie Atangana</span></p>
</div>
</div>
</div>
<!-- Signatory & Action Card -->
<div class="bg-white dark:bg-[#1a202c] rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden p-6 flex flex-col gap-6">
<label class="flex flex-col gap-2">
<span class="text-slate-700 dark:text-slate-300 font-medium text-sm">Autorité émettrice</span>
<div class="relative">
<select class="w-full appearance-none rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-3 text-slate-900 dark:text-white focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm font-medium">
<option selected="" value="maire">Le Maire - M. Luc MESSI ATANGANA</option>
<option value="adjoint1">1er Adjoint - Mme. Jeanne DUPONT</option>
<option value="officier">Officier d'État Civil - M. Pierre KAMGA</option>
</select>
<span class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-500">
<span class="material-symbols-outlined text-[20px]">expand_more</span>
</span>
</div>
</label>
<div class="h-px bg-slate-100 dark:bg-slate-700 w-full"></div>
<div class="flex flex-col gap-3">
<button class="w-full flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-white rounded-lg py-3.5 px-4 font-semibold transition-all shadow-md hover:shadow-lg active:scale-[0.98]">
<span class="material-symbols-outlined">print</span>
                                    Générer l'Acte (PDF)
                                </button>
<div class="grid grid-cols-2 gap-3">
<button class="flex items-center justify-center gap-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg py-3 px-4 font-medium transition-colors">
<span class="material-symbols-outlined text-[20px]">archive</span>
                                        Archiver
                                    </button>
<button class="flex items-center justify-center gap-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg py-3 px-4 font-medium transition-colors">
<span class="material-symbols-outlined text-[20px]">visibility</span>
                                        Aperçu
                                    </button>
</div>
</div>
</div>
</div>
<!-- Right Column: PDF Preview -->
<div class="lg:col-span-7 flex flex-col items-center">
<!-- Toolbar -->
<div class="w-full flex justify-between items-center mb-4 px-2">
<p class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Aperçu du document</p>
<div class="flex items-center gap-2 bg-white dark:bg-[#1a202c] rounded-lg border border-slate-200 dark:border-slate-700 p-1 shadow-sm">
<button class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800 rounded text-slate-500" title="Zoom Out">
<span class="material-symbols-outlined text-[20px]">remove</span>
</button>
<span class="text-xs font-medium text-slate-600 dark:text-slate-400 px-1">100%</span>
<button class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800 rounded text-slate-500" title="Zoom In">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
<div class="w-px h-4 bg-slate-300 dark:bg-slate-600 mx-1"></div>
<button class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800 rounded text-slate-500" title="Full Screen">
<span class="material-symbols-outlined text-[20px]">fullscreen</span>
</button>
</div>
</div>
<!-- Aperçu (Copie d'acte - EXACT, via iframe) -->
<div class="w-full max-w-[1100px] mx-auto bg-white text-black shadow-paper rounded-sm border border-slate-200 overflow-hidden p-2">
<iframe class="w-full rounded-sm" id="acteFrame" loading="lazy" scrolling="no" style="height: 1000px; border: 0; background: white; overflow: hidden; display:block;" title="Aperçu copie d'acte"></iframe>
</div>

</div>
</div>
</div>
</div>
</main>
</body></html>