<!DOCTYPE html>
<html class="light" lang="fr">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>@yield('title', 'Botola Pro')</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&family=Lexend:wght@600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "primary-fixed": "#f4d9ff",
            "surface-variant": "#e0e3e6",
            "on-primary-fixed": "#2f004b",
            "secondary-fixed-dim": "#88d982",
            "outline-variant": "#d0c2d3",
            "surface-tint": "#843ab4",
            "on-primary": "#ffffff",
            "secondary-container": "#a0f399",
            "primary": "#4e0078",
            "on-primary-fixed-variant": "#6a1b9a",
            "on-background": "#191c1e",
            "secondary-fixed": "#a3f69c",
            "surface-dim": "#d8dadd",
            "on-surface": "#191c1e",
            "on-secondary": "#ffffff",
            "inverse-surface": "#2d3133",
            "tertiary": "#680000",
            "secondary": "#1b6d24",
            "surface-container-low": "#f2f4f7",
            "outline": "#7f7383",
            "surface-container-high": "#e6e8eb",
            "on-error": "#ffffff",
            "surface-container": "#eceef1",
            "on-secondary-container": "#217128",
            "surface-container-highest": "#e0e3e6",
            "on-secondary-fixed-variant": "#005312",
            "on-primary-container": "#da9cff",
            "primary-container": "#6a1b9a",
            "on-surface-variant": "#4d4351",
            "surface-container-lowest": "#ffffff",
            "inverse-on-surface": "#eff1f4",
            "on-tertiary": "#ffffff",
            "tertiary-container": "#930000",
            "error": "#ba1a1a",
            "on-tertiary-fixed": "#410000",
            "background": "#f7f9fc",
            "primary-fixed-dim": "#e4b5ff",
            "on-secondary-fixed": "#002204",
            "surface": "#f7f9fc",
            "surface-bright": "#f7f9fc",
            "error-container": "#ffdad6",
            "tertiary-fixed": "#ffdad4",
            "inverse-primary": "#e4b5ff",
            "on-error-container": "#93000a"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "container-max": "1280px",
            "gutter": "24px",
            "xl": "64px",
            "base": "8px",
            "md": "24px",
            "sm": "12px",
            "xs": "4px",
            "lg": "40px"
          },
          "fontFamily": {
            "display-xl": ["Inter"],
            "body-md": ["Inter"],
            "headline-lg": ["Inter"],
            "body-lg": ["Inter"],
            "headline-md": ["Inter"],
            "label-caps": ["Lexend"],
            "stats-num": ["Lexend"]
          },
          "fontSize": {
            "display-xl": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800"}],
            "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
            "headline-lg": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
            "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
            "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "700"}],
            "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
            "stats-num": ["20px", {"lineHeight": "1", "fontWeight": "700"}]
          }
        },
      },
    }
</script>
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    @yield('styles')
</style>
@stack('head')
</head>
<body class="bg-background text-on-surface font-body-md min-h-screen flex flex-col">

<!-- TopNavBar -->
<header class="sticky top-0 w-full z-50 bg-white/70 dark:bg-purple-950/70 backdrop-blur-xl border-b border-white/10 dark:border-purple-800/30 shadow-xl shadow-purple-900/5 transition-all duration-300 ease-in-out">
<nav class="flex justify-between items-center h-[72px] px-8 max-w-[1280px] mx-auto">
    <div class="flex items-center gap-8">
        <a class="flex items-center shrink-0" href="{{ route('home') }}" title="Accueil">
            <img src="{{ asset('logos/logo.png') }}" alt="Botola Pro" class="h-10 md:h-11 w-auto max-w-[200px] object-contain object-left"/>
        </a>
        <div class="hidden md:flex gap-6">
            <a class="font-inter tracking-tight font-medium {{ request()->routeIs('home') ? 'text-purple-600 border-b-2 border-purple-600 pb-1' : 'text-slate-600 hover:text-purple-600' }} transition-colors" href="{{ route('home') }}">Accueil</a>
            <a class="font-inter tracking-tight font-medium {{ request()->routeIs('fantasy') ? 'text-purple-600 border-b-2 border-purple-600 pb-1' : 'text-slate-600 hover:text-purple-600' }} transition-colors" href="{{ route('fantasy') }}">Fantasy</a>
            <a class="font-inter tracking-tight font-medium {{ request()->routeIs('standings') ? 'text-purple-600 border-b-2 border-purple-600 pb-1' : 'text-slate-600 hover:text-purple-600' }} transition-colors" href="{{ route('standings') }}">Classement</a>
            <a class="font-inter tracking-tight font-medium {{ request()->routeIs('boutique') ? 'text-purple-600 border-b-2 border-purple-600 pb-1' : 'text-slate-600 hover:text-purple-600' }} transition-colors" href="{{ route('boutique') }}">Boutique</a>
        </div>
    </div>
    <div class="flex items-center gap-4">
        @auth
            <span class="font-inter font-medium text-slate-600">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-lg font-label-caps text-purple-700 hover:bg-purple-50/50 transition-all active:scale-95">Deconnexion</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg font-label-caps text-purple-700 hover:bg-purple-50/50 transition-all active:scale-95">Connexion</a>
            <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-[#4e0078] to-[#6a1b9a] text-white font-label-caps shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">Inscription</a>
        @endauth
    </div>
</nav>
</header>

@if(session('success'))
<div class="max-w-[1280px] mx-auto px-8 pt-4">
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">{{ session('success') }}</div>
</div>
@endif
@if(session('error'))
<div class="max-w-[1280px] mx-auto px-8 pt-4">
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl">{{ session('error') }}</div>
</div>
@endif

@yield('content')

<!-- Footer -->
<footer class="w-full py-12 border-t mt-auto bg-slate-50 dark:bg-slate-950 border-slate-200 dark:border-slate-800">
    <div class="max-w-[1280px] mx-auto px-8 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex flex-col items-center md:items-start gap-2">
            <span class="text-lg font-bold text-slate-900 dark:text-white font-display-xl">Botola Pro</span>
            <p class="text-sm font-inter text-slate-500 dark:text-slate-400">© Botola Pro · Saison {{ $seasonLabel }}</p>
        </div>
        <div class="flex flex-wrap gap-8 justify-center md:justify-end">
            <a class="text-sm font-inter text-slate-500 hover:text-purple-500 hover:underline transition-colors" href="#">Confidentialite</a>
            <a class="text-sm font-inter text-slate-500 hover:text-purple-500 hover:underline transition-colors" href="#">Conditions</a>
            <a class="text-sm font-inter text-slate-500 hover:text-purple-500 hover:underline transition-colors" href="#">Contact</a>
            <a class="text-sm font-inter text-slate-500 hover:text-purple-500 hover:underline transition-colors" href="https://www.instagram.com/thebotolapro/" target="_blank" rel="noopener noreferrer">Instagram</a>
        </div>
    </div>
</footer>

</body>
</html>
