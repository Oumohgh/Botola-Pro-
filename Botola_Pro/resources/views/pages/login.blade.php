<!DOCTYPE html>
<html class="light" lang="fr">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Connexion - Botola Pro</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&family=Lexend:wght@600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "primary-fixed": "#f4d9ff", "surface-variant": "#e0e3e6", "on-primary-fixed": "#2f004b",
            "outline-variant": "#d0c2d3", "on-primary": "#ffffff", "secondary-container": "#a0f399",
            "primary": "#4e0078", "on-primary-fixed-variant": "#6a1b9a", "on-background": "#191c1e",
            "secondary-fixed": "#a3f69c", "on-surface": "#191c1e", "on-secondary": "#ffffff",
            "secondary": "#1b6d24", "surface-container-low": "#f2f4f7", "outline": "#7f7383",
            "surface-container-high": "#e6e8eb", "on-error": "#ffffff", "surface-container": "#eceef1",
            "on-secondary-container": "#217128", "on-primary-container": "#da9cff",
            "primary-container": "#6a1b9a", "on-surface-variant": "#4d4351",
            "surface-container-lowest": "#ffffff", "error": "#ba1a1a",
            "background": "#f7f9fc", "primary-fixed-dim": "#e4b5ff",
            "surface": "#f7f9fc", "error-container": "#ffdad6",
            "inverse-primary": "#e4b5ff", "on-error-container": "#93000a"
          },
          "borderRadius": {"DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","full": "9999px"},
          "spacing": {"container-max": "1280px","gutter": "24px","xl": "64px","base": "8px","md": "24px","sm": "12px","xs": "4px","lg": "40px"},
          "fontFamily": {"display-xl": ["Inter"],"body-md": ["Inter"],"headline-lg": ["Inter"],"body-lg": ["Inter"],"headline-md": ["Inter"],"label-caps": ["Lexend"],"stats-num": ["Lexend"]},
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
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }
    .auth-bg { background: radial-gradient(circle at top left, #4e0078 0%, #2f004b 100%); }
    .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.2); }
</style>
</head>
<body class="bg-surface font-body-md text-on-surface min-h-screen flex flex-col">
<main class="flex-grow flex items-center justify-center p-md auth-bg relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <div class="absolute top-[-10%] right-[-10%] w-[600px] h-[600px] bg-primary-fixed rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[400px] h-[400px] bg-secondary-container rounded-full blur-[100px]"></div>
    </div>
    <div class="relative z-10 w-full max-w-[1000px] grid md:grid-cols-2 gap-0 overflow-hidden rounded-[2rem] shadow-2xl">

        {{-- Left Branding Panel --}}
        <div class="bg-primary p-lg flex flex-col justify-between text-on-primary">
            <div>
                <a href="{{ route('home') }}" class="inline-block mb-xl">
                    <img src="{{ asset('logos/logo.png') }}" alt="Botola Pro" class="h-10 w-auto max-w-[180px] object-contain brightness-0 invert"/>
                </a>
                <h1 class="font-display-xl text-display-xl mb-md">Bienvenue sur le terrain.</h1>
                <p class="font-body-lg text-body-lg text-primary-fixed/80">Vive le football marocain : fantasy, stats et communaute des fans.</p>
            </div>
            <div class="mt-xl">
                <div class="flex items-center gap-sm mb-md">
                    <span class="font-label-caps text-label-caps text-primary-fixed">Rejoins la communaute</span>
                </div>
                <div class="p-md rounded-xl bg-primary-container/30 border border-white/10">
                    <div class="flex items-center gap-xs mb-xs">
                        <span class="material-symbols-outlined text-secondary-container" style="font-variation-settings: 'FILL' 1;">stars</span>
                        <span class="font-label-caps text-label-caps uppercase tracking-widest text-secondary-container">En direct</span>
                    </div>
                    <p class="font-body-md text-body-md">Kawkab AC vs RCA Zemamra — {{ now()->format('d/m/Y') }} a 22:00</p>
                </div>
            </div>
        </div>

        {{-- Right Auth Panel --}}
        <div class="bg-white p-lg md:p-xl flex flex-col justify-center">

            @if($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- LOGIN FORM --}}
            <div class="space-y-lg" id="login-section">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary">Connexion</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Accede a ton espace Botola Pro</p>
                </div>
                <form class="space-y-md" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="space-y-xs">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Email</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">mail</span>
                            <input class="w-full h-[56px] pl-12 pr-4 rounded-xl border border-surface-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary transition-all" name="email" placeholder="nom@exemple.com" type="email" value="{{ old('email') }}" required/>
                        </div>
                    </div>
                    <div class="space-y-xs">
                        <div class="flex justify-between items-center">
                            <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Mot de passe</label>
                        </div>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">lock</span>
                            <input class="w-full h-[56px] pl-12 pr-4 rounded-xl border border-surface-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary transition-all" name="password" placeholder="********" type="password" required/>
                        </div>
                    </div>
                    <div class="flex items-center gap-sm">
                        <input class="w-5 h-5 rounded border-outline text-primary focus:ring-primary" id="remember" name="remember" type="checkbox"/>
                        <label class="font-body-md text-body-md text-on-surface-variant cursor-pointer" for="remember">Se souvenir de moi</label>
                    </div>
                    <button class="w-full h-[56px] bg-primary text-on-primary font-headline-md text-stats-num rounded-xl shadow-lg hover:shadow-primary/20 active:scale-[0.98] transition-all flex items-center justify-center gap-sm" type="submit">
                        Connexion
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>
                <div class="text-center">
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Pas encore de compte ?
                        <button type="button" class="text-primary font-bold hover:underline" onclick="document.getElementById('login-section').classList.add('hidden'); document.getElementById('register-section').classList.remove('hidden');">Inscription</button>
                    </p>
                </div>
            </div>

            {{-- REGISTER FORM --}}
            <div class="hidden space-y-lg" id="register-section">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary">Inscription</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Cree ton compte pour jouer</p>
                </div>
                <form class="grid grid-cols-1 gap-md" method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="space-y-xs">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Nom complet</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">person</span>
                            <input class="w-full h-[56px] pl-12 pr-4 rounded-xl border border-surface-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary transition-all" name="name" placeholder="Hamza Al Amrani" type="text" value="{{ old('name') }}" required/>
                        </div>
                    </div>
                    <div class="space-y-xs">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Email</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">mail</span>
                            <input class="w-full h-[56px] pl-12 pr-4 rounded-xl border border-surface-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary transition-all" name="email" placeholder="nom@exemple.com" type="email" value="{{ old('email') }}" required/>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-sm">
                        <div class="space-y-xs">
                            <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Mot de passe</label>
                            <input class="w-full h-[56px] px-4 rounded-xl border border-surface-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary transition-all" name="password" placeholder="********" type="password" required/>
                        </div>
                        <div class="space-y-xs">
                            <label class="font-label-caps text-label-caps text-on-surface-variant uppercase">Confirmation</label>
                            <input class="w-full h-[56px] px-4 rounded-xl border border-surface-variant bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary transition-all" name="password_confirmation" placeholder="********" type="password" required/>
                        </div>
                    </div>
                    <button class="w-full h-[56px] bg-primary text-on-primary font-headline-md text-stats-num rounded-xl shadow-lg hover:shadow-primary/20 active:scale-[0.98] transition-all flex items-center justify-center gap-sm" type="submit">
                        Creer mon compte
                        <span class="material-symbols-outlined">person_add</span>
                    </button>
                </form>
                <div class="text-center">
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Deja un compte ?
                        <button type="button" class="text-primary font-bold hover:underline" onclick="document.getElementById('register-section').classList.add('hidden'); document.getElementById('login-section').classList.remove('hidden');">Connexion</button>
                    </p>
                </div>
            </div>

        </div>
    </div>
</main>
<footer class="bg-slate-50 w-full py-8 border-t border-slate-200">
    <div class="max-w-[1280px] mx-auto px-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <img src="{{ asset('logos/logo.png') }}" alt="Botola Pro" class="h-8 w-auto object-contain"/>
        <p class="text-sm text-slate-500">© Botola Pro · Saison {{ $seasonLabel }} · Tous droits reserves.</p>
    </div>
</footer>
</body>
</html>
