@extends('layouts.app')
@section('title', 'Accueil - Botola Pro')

@section('content')
<main class="flex-grow">

    {{-- Hero --}}
    <section class="relative bg-[#4e0078] text-white py-24 overflow-hidden">
        <div class="absolute inset-0 z-0 bg-cover bg-center opacity-35" style="background-image: url('{{ asset('images/terrain.png') }}')"></div>
        <div class="absolute inset-0 opacity-10 z-[1]">
            <div class="absolute top-0 left-0 w-[700px] h-[700px] bg-[#f4d9ff] rounded-full blur-[150px] -translate-x-1/2 -translate-y-1/2"></div>
        </div>
        <div class="max-w-[1280px] mx-auto px-8 relative z-10 text-center">
            <span class="inline-block font-label-caps text-[#a0f399] uppercase tracking-widest mb-4">Saison {{ $seasonLabel }}</span>
            <h1 class="font-display-xl text-display-xl mb-6">Bienvenue sur <span class="italic">Botola Pro</span></h1>
            <p class="font-body-lg text-body-lg text-[#f4d9ff]/80 max-w-2xl mx-auto mb-10">Fantasy League, stats et le hub football marocain. Compose ton equipe, suis le classement.</p>
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="{{ route('fantasy') }}" class="px-8 py-3 bg-[#1b6d24] text-white rounded-xl font-bold hover:scale-105 transition-transform shadow-lg">Rejoindre la Fantasy</a>
                <a href="{{ route('standings') }}" class="px-8 py-3 bg-white/10 border border-white/20 text-white rounded-xl font-bold hover:bg-white/20 transition-colors">Voir le classement</a>
            </div>
        </div>
    </section>

    {{-- Upcoming Matches from API --}}
    <section class="max-w-[1280px] mx-auto px-8 py-16">
        <div class="flex items-center justify-between mb-8">
            <div>
                <span class="font-label-caps text-on-primary-fixed-variant uppercase tracking-widest">Botola Pro</span>
                <h2 class="font-display-xl text-3xl text-on-surface mt-1">Prochains matchs</h2>
            </div>
            <span class="px-3 py-1.5 bg-error text-white text-xs font-bold rounded-full uppercase animate-pulse">Donnees live</span>
        </div>

        @if(count($matches) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($matches as $match)
            @php
                $participants = $match['participants'] ?? [];
                $home = $participants[0] ?? null;
                $away = $participants[1] ?? null;
                $league = $match['league'] ?? null;
                $startDate = isset($match['starting_at']) ? \Carbon\Carbon::parse($match['starting_at'])->format('d/m/Y H:i') : 'A confirmer';
            @endphp
            <div class="glass-card rounded-2xl p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold text-on-surface-variant bg-surface-container-low px-3 py-1 rounded-full">
                        {{ $league['name'] ?? 'Botola Pro' }}
                    </span>
                    <span class="text-xs text-outline font-bold">{{ $startDate }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <div class="flex flex-col items-center flex-1 text-center">
                        <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center mb-2 p-1 shadow-sm border border-outline-variant/20 overflow-hidden">
                            @if(!empty($home['image_path']))
                                <img src="{{ $home['image_path'] }}" alt="{{ $home['name'] ?? '' }}" class="w-full h-full object-contain"/>
                            @else
                                <span class="font-bold text-primary text-xs">{{ Str::limit($home['name'] ?? '?', 3, '') }}</span>
                            @endif
                        </div>
                        <span class="font-bold text-sm text-on-surface">{{ $home['name'] ?? 'N/A' }}</span>
                        <span class="text-[10px] text-on-surface-variant uppercase font-bold mt-0.5">{{ $home['meta']['location'] ?? '' }}</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="font-stats-num text-2xl text-primary font-black">VS</span>
                    </div>
                    <div class="flex flex-col items-center flex-1 text-center">
                        <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center mb-2 p-1 shadow-sm border border-outline-variant/20 overflow-hidden">
                            @if(!empty($away['image_path']))
                                <img src="{{ $away['image_path'] }}" alt="{{ $away['name'] ?? '' }}" class="w-full h-full object-contain"/>
                            @else
                                <span class="font-bold text-primary text-xs">{{ Str::limit($away['name'] ?? '?', 3, '') }}</span>
                            @endif
                        </div>
                        <span class="font-bold text-sm text-on-surface">{{ $away['name'] ?? 'N/A' }}</span>
                        <span class="text-[10px] text-on-surface-variant uppercase font-bold mt-0.5">{{ $away['meta']['location'] ?? '' }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="glass-card rounded-2xl p-12 text-center">
            <span class="material-symbols-outlined text-4xl text-outline mb-4 block">sports_soccer</span>
            <p class="text-on-surface-variant font-body-md">Aucun match a venir pour le moment.</p>
        </div>
        @endif
    </section>

    <section class="max-w-[1280px] mx-auto px-8 py-10">
        <div class="rounded-2xl shadow-lg overflow-hidden bg-surface-container-low border border-outline-variant/30">
            <img src="{{ asset('images/standingTable.png') }}" alt="Classement Botola Pro" class="block w-full h-auto object-contain object-center"/>
        </div>
    </section>

    {{-- Top 3 Clubs from DB --}}
    @if($topTeams->count() > 0)
    <section class="bg-surface-container-low py-16">
        <div class="max-w-[1280px] mx-auto px-8">
            <div class="text-center mb-10">
                <span class="font-label-caps text-on-primary-fixed-variant uppercase tracking-widest">Saison {{ $seasonLabel }}</span>
                <h2 class="font-display-xl text-3xl text-on-surface mt-1">Tete du classement</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($topTeams as $i => $team)
                <div class="glass-card rounded-2xl p-6 text-center {{ $i === 0 ? 'ring-2 ring-[#4e0078]' : '' }} hover:shadow-xl transition-shadow">
                    @if($i === 0)
                        <div class="w-8 h-8 bg-[#4e0078] text-white rounded-full flex items-center justify-center font-bold text-sm mx-auto mb-3">#1</div>
                    @else
                        <div class="w-8 h-8 bg-surface-container text-on-surface-variant rounded-full flex items-center justify-center font-bold text-sm mx-auto mb-3">#{{ $i + 1 }}</div>
                    @endif
                    <div class="w-16 h-16 mx-auto mb-4 bg-surface-container rounded-full flex items-center justify-center overflow-hidden">
                        @php
                            $club = $team->club;
                            $logoFile = $club->logo;
                            $logoPath = $logoFile ? public_path('logos/' . $logoFile) : public_path('logos/' . $club->name . '.png');
                        @endphp
                        @if($logoFile && file_exists($logoPath))
                            <img src="{{ asset('logos/' . $logoFile) }}" alt="{{ $club->name }}" class="w-full h-full object-contain p-1">
                        @elseif(file_exists(public_path('logos/' . $club->name . '.png')))
                            <img src="{{ asset('logos/' . $club->name . '.png') }}" alt="{{ $club->name }}" class="w-full h-full object-contain p-1">
                        @else
                            <span class="font-black text-primary text-lg">{{ Str::upper(Str::limit($team->club->name, 3, '')) }}</span>
                        @endif
                    </div>
                    <h3 class="font-bold text-lg text-on-surface mb-1">{{ $team->club->name }}</h3>
                    <div class="flex items-center justify-center gap-4 mt-3">
                        <div class="text-center">
                            <div class="font-stats-num text-2xl text-primary font-black">{{ $team->club->points }}</div>
                            <div class="font-label-caps text-xs text-on-surface-variant uppercase">Points</div>
                        </div>
                        <div class="text-center">
                            <div class="font-stats-num text-lg text-secondary font-bold">{{ $team->club->wins }}V</div>
                            <div class="font-label-caps text-xs text-on-surface-variant uppercase">Victoires</div>
                        </div>
                        <div class="text-center">
                            <div class="font-stats-num text-lg text-on-surface-variant font-bold">{{ $team->club->draws }}N</div>
                            <div class="font-label-caps text-xs text-on-surface-variant uppercase">Nuls</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('standings') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-[#4e0078] text-white rounded-xl font-bold hover:scale-105 transition-transform">
                    Classement complet <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
    @endif

</main>
@endsection
