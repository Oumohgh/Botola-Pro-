@extends('layouts.app')
@section('title', 'Fantasy - Botola Pro')

@push('head')
<style>
    .pitch-gradient {
        background: radial-gradient(circle at center, #2e7d32 0%, #1b5e20 100%);
    }
    .fantasy-player-card[data-hidden="1"] { display: none !important; }
</style>
@endpush

@section('content')
<main class="max-w-[1280px] mx-auto px-8 py-10">

    {{-- Dashboard Header / Budget Tracker --}}
    <div class="grid grid-cols-1 gap-6 mb-10">
        <div class="glass-card rounded-2xl p-8 flex flex-col md:flex-row justify-between items-center gap-8">
            <div>
                <span class="font-label-caps text-on-primary-fixed-variant uppercase tracking-widest text-xs">Saison {{ $seasonLabel }}</span>
                <h1 class="font-display-xl text-display-xl text-primary mb-2 mt-1">Equipe Fantasy</h1>
                <p class="text-on-surface-variant font-body-lg">Compose ton equipe avec les joueurs de la Botola Pro</p>
            </div>
            <div class="flex gap-4 flex-wrap justify-center">
                <div class="bg-white rounded-xl p-4 shadow-sm border border-outline-variant flex flex-col items-center min-w-[120px]">
                    <span class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-1">Budget</span>
                    <span class="font-stats-num text-stats-num text-primary">{{ number_format(\App\Services\FantasyPricingService::TOTAL_BUDGET / 1000000, 0) }}M MAD</span>
                </div>
                @if($fantasyTeam)
                <div class="bg-primary-container rounded-xl p-4 shadow-lg shadow-purple-900/20 flex flex-col items-center min-w-[120px]">
                    <span class="font-label-caps text-label-caps text-white/70 uppercase mb-1">Reste</span>
                    <span class="font-stats-num text-stats-num text-white">{{ number_format($fantasyTeam->budget_remaining / 1000000, 1) }}M</span>
                </div>
                <div class="bg-secondary-container rounded-xl p-4 shadow-sm flex flex-col items-center min-w-[120px]">
                    <span class="font-label-caps text-label-caps text-on-secondary-container uppercase mb-1">Joueurs</span>
                    <span class="font-stats-num text-stats-num text-secondary">{{ $fantasyTeam->selections->count() }} / 15</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Terrain (11) + Marche des transferts --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10">
        <div class="lg:col-span-7">
            <div class="flex items-center justify-between mb-3 px-1">
                <h2 class="font-headline-md text-headline-md text-on-surface">Onze de depart (4-3-3)</h2>
                <span class="text-xs font-label-caps text-on-surface-variant uppercase tracking-wide">Les premiers titulaires par poste</span>
            </div>
            <div class="relative rounded-3xl overflow-hidden shadow-2xl pitch-gradient aspect-[4/5] md:aspect-[3/4] p-6 md:p-8 flex flex-col justify-between">
                <img alt="" class="absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-overlay pointer-events-none" src="{{ asset('images/terrainhome.jpg') }}" width="800" height="1000"/>

                @php
                    $slotCircle = function ($slot, $large = false) {
                        $w = $large ? 'w-16 h-16 md:w-20 md:h-20' : 'w-14 h-14 md:w-16 md:h-16';
                        $b = $large ? 'border-4' : 'border-2';
                        if ($slot) {
                            $img = $slot['image'] ?? null;
                            $ok = $img && ! str_contains((string) $img, 'placeholder');
                            return ['filled' => true, 'slot' => $slot, 'w' => $w, 'b' => $b, 'img_ok' => $ok];
                        }
                        return ['filled' => false, 'slot' => null, 'w' => $w, 'b' => $b, 'img_ok' => false];
                    };
                @endphp

                {{-- Attaquants --}}
                <div class="flex justify-around items-end relative z-10 pt-6 gap-2">
                    @foreach($startingEleven['att'] as $slot)
                    @php $s = $slotCircle($slot, true); @endphp
                    <div class="flex flex-col items-center min-w-0 max-w-[33%]">
                        @if($s['filled'])
                        <div class="relative">
                            <div class="{{ $s['w'] }} rounded-full {{ $s['b'] }} border-white overflow-hidden bg-white/20 backdrop-blur-sm">
                                @if($s['img_ok'])
                                    <img src="{{ $s['slot']['image'] }}" alt="" class="w-full h-full object-cover" loading="lazy"/>
                                @else
                                    <div class="w-full h-full bg-[#4e0078]/80 flex items-center justify-center text-white font-black text-sm">{{ $s['slot']['position_short'] }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="mt-2 bg-white px-2 py-1 rounded shadow text-center min-w-0 w-full max-w-[100px]">
                            <div class="font-bold text-[10px] text-on-surface truncate">{{ $s['slot']['name'] }}</div>
                            <div class="font-label-caps text-[10px] text-primary">{{ number_format($s['slot']['price_paid_m'], 2) }}M</div>
                        </div>
                        @else
                        <div class="{{ $s['w'] }} rounded-full border-4 border-dashed border-white/50 flex items-center justify-center bg-white/5">
                            <span class="material-symbols-outlined text-white/80 text-xl">add</span>
                        </div>
                        <div class="mt-2 bg-black/35 text-white px-2 py-0.5 rounded text-center min-w-[70px] text-[10px]">ATT</div>
                        @endif
                    </div>
                    @endforeach
                </div>

                {{-- Milieux --}}
                <div class="flex justify-around items-center relative z-10 gap-2">
                    @foreach($startingEleven['mid'] as $slot)
                    @php $s = $slotCircle($slot, false); @endphp
                    <div class="flex flex-col items-center min-w-0 max-w-[33%]">
                        @if($s['filled'])
                        <div class="{{ $s['w'] }} rounded-full {{ $s['b'] }} border-white overflow-hidden bg-white/20 backdrop-blur-sm">
                            @if($s['img_ok'])
                                <img src="{{ $s['slot']['image'] }}" alt="" class="w-full h-full object-cover" loading="lazy"/>
                            @else
                                <div class="w-full h-full bg-[#4e0078]/80 flex items-center justify-center text-white font-bold text-xs">{{ $s['slot']['position_short'] }}</div>
                            @endif
                        </div>
                        <div class="mt-2 bg-white px-2 py-0.5 rounded shadow text-center min-w-0 w-full max-w-[88px]">
                            <div class="font-bold text-[10px] text-on-surface truncate">{{ $s['slot']['name'] }}</div>
                            <div class="text-[9px] text-slate-500">{{ number_format($s['slot']['price_paid_m'], 2) }}M</div>
                        </div>
                        @else
                        <div class="{{ $s['w'] }} rounded-full border-2 border-dashed border-white/45 flex items-center justify-center bg-white/5">
                            <span class="material-symbols-outlined text-white/70 text-lg">add</span>
                        </div>
                        <div class="mt-2 bg-black/30 text-white px-2 py-0.5 rounded text-[9px] text-center">MIL</div>
                        @endif
                    </div>
                    @endforeach
                </div>

                {{-- Defenseurs --}}
                <div class="flex justify-around items-center relative z-10 gap-1 flex-wrap">
                    @foreach($startingEleven['def'] as $slot)
                    @php $s = $slotCircle($slot, false); @endphp
                    <div class="flex flex-col items-center min-w-0 w-[22%]">
                        @if($s['filled'])
                        <div class="{{ $s['w'] }} rounded-full {{ $s['b'] }} border-white overflow-hidden bg-white/20">
                            @if($s['img_ok'])
                                <img src="{{ $s['slot']['image'] }}" alt="" class="w-full h-full object-cover" loading="lazy"/>
                            @else
                                <div class="w-full h-full bg-[#4e0078]/80 flex items-center justify-center text-white font-bold text-[10px]">{{ $s['slot']['position_short'] }}</div>
                            @endif
                        </div>
                        <div class="mt-2 bg-white px-1.5 py-0.5 rounded shadow text-center w-full">
                            <div class="font-bold text-[9px] text-on-surface truncate">{{ $s['slot']['name'] }}</div>
                            <div class="text-[8px] text-slate-500">{{ number_format($s['slot']['price_paid_m'], 2) }}M</div>
                        </div>
                        @else
                        <div class="{{ $s['w'] }} rounded-full border-2 border-dashed border-white/45 flex items-center justify-center bg-white/5">
                            <span class="material-symbols-outlined text-white/70 text-base">add</span>
                        </div>
                        <div class="mt-2 bg-black/30 text-white px-1 py-0.5 rounded text-[8px]">DEF</div>
                        @endif
                    </div>
                    @endforeach
                </div>

                {{-- Gardien --}}
                <div class="flex justify-center items-start relative z-10 pb-4">
                    @php $gk = $startingEleven['gk'][0] ?? null; $s = $slotCircle($gk, true); @endphp
                    <div class="flex flex-col items-center">
                        @if($s['filled'])
                        <div class="{{ $s['w'] }} rounded-full {{ $s['b'] }} border-white overflow-hidden bg-white/20 backdrop-blur-sm">
                            @if($s['img_ok'])
                                <img src="{{ $s['slot']['image'] }}" alt="" class="w-full h-full object-cover" loading="lazy"/>
                            @else
                                <div class="w-full h-full bg-amber-700/90 flex items-center justify-center text-white font-bold">GAR</div>
                            @endif
                        </div>
                        <div class="mt-2 bg-white px-3 py-1 rounded shadow text-center min-w-[80px]">
                            <div class="font-bold text-xs text-on-surface truncate max-w-[120px]">{{ $s['slot']['name'] }}</div>
                            <div class="font-label-caps text-[10px] text-primary">{{ number_format($s['slot']['price_paid_m'], 2) }}M</div>
                        </div>
                        @else
                        <div class="{{ $s['w'] }} rounded-full border-4 border-dashed border-white/50 flex items-center justify-center bg-white/5">
                            <span class="material-symbols-outlined text-white/80 text-xl">add</span>
                        </div>
                        <div class="mt-2 bg-black/40 text-white px-3 py-1 rounded text-center min-w-[80px] text-xs">GAR</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Marche : filtres + liste API --}}
        <div class="lg:col-span-5 flex flex-col gap-6" id="fantasy-market">
            <div class="glass-card rounded-2xl p-6">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-4">
                    <h2 class="font-headline-md text-headline-md text-primary">Marche des transferts</h2>
                    <div class="flex items-center gap-2 bg-surface-container-low px-3 py-2 rounded-lg border border-outline-variant/40">
                        <span class="material-symbols-outlined text-on-surface-variant text-sm">search</span>
                        <input type="search" id="fantasy-player-search" class="bg-transparent border-none focus:ring-0 text-sm w-full sm:w-40 font-body-md placeholder:text-on-surface-variant" placeholder="Rechercher..." autocomplete="off"/>
                    </div>
                </div>
                <div class="flex gap-2 mb-4 overflow-x-auto pb-1" id="fantasy-filters" role="tablist">
                    <button type="button" data-fantasy-filter="all" class="fantasy-filter-btn bg-primary text-white text-xs font-bold px-4 py-2 rounded-full whitespace-nowrap">TOUS</button>
                    <button type="button" data-fantasy-filter="gk" class="fantasy-filter-btn bg-surface-container text-on-surface-variant hover:bg-primary/10 text-xs font-bold px-4 py-2 rounded-full whitespace-nowrap transition-colors">GAR</button>
                    <button type="button" data-fantasy-filter="def" class="fantasy-filter-btn bg-surface-container text-on-surface-variant hover:bg-primary/10 text-xs font-bold px-4 py-2 rounded-full whitespace-nowrap transition-colors">DEF</button>
                    <button type="button" data-fantasy-filter="mid" class="fantasy-filter-btn bg-surface-container text-on-surface-variant hover:bg-primary/10 text-xs font-bold px-4 py-2 rounded-full whitespace-nowrap transition-colors">MIL</button>
                    <button type="button" data-fantasy-filter="att" class="fantasy-filter-btn bg-surface-container text-on-surface-variant hover:bg-primary/10 text-xs font-bold px-4 py-2 rounded-full whitespace-nowrap transition-colors">ATT</button>
                </div>

                @if(count($players) > 0 && count($marketPlayers) > 0)
                <div class="space-y-3 max-h-[min(70vh,640px)] overflow-y-auto pr-1" id="fantasy-player-list">
                    @foreach($marketPlayers as $squadEntry)
                    @php
                        $player = $squadEntry['player'] ?? null;
                        $position = $squadEntry['position'] ?? null;
                        $detailedPos = $squadEntry['detailedPosition'] ?? ($squadEntry['detailedposition'] ?? null);
                        $playerName = $player['display_name'] ?? $player['name'] ?? 'Joueur inconnu';
                        $playerNumber = $squadEntry['jersey_number'] ?? '?';
                        $positionName = $position['name'] ?? 'N/A';
                        $detailedPosName = is_array($detailedPos) ? ($detailedPos['name'] ?? $positionName) : $positionName;
                        $playerImage = $player['image_path'] ?? null;
                        $playerId = $player['id'] ?? ($squadEntry['player_id'] ?? 0);
                        $unitPrice = $playerPrices[$playerId] ?? 0;
                        $filterCode = \App\Services\FantasyPitchService::positionCode($squadEntry);

                        $posBadge = match(true) {
                            str_contains(strtolower($positionName), 'goalkeeper') => 'bg-yellow-100 text-yellow-800',
                            str_contains(strtolower($positionName), 'defender')   => 'bg-blue-100 text-blue-800',
                            str_contains(strtolower($positionName), 'midfielder') => 'bg-green-100 text-green-800',
                            str_contains(strtolower($positionName), 'attacker') || str_contains(strtolower($positionName), 'forward') => 'bg-red-100 text-red-800',
                            default => 'bg-surface-container text-on-surface-variant',
                        };
                        $posShort = match(true) {
                            str_contains(strtolower($positionName), 'goalkeeper') => 'GAR',
                            str_contains(strtolower($positionName), 'defender')   => 'DEF',
                            str_contains(strtolower($positionName), 'midfielder') => 'MIL',
                            str_contains(strtolower($positionName), 'attacker') || str_contains(strtolower($positionName), 'forward') => 'ATT',
                            default => strtoupper(substr($filterCode, 0, 3)),
                        };
                    @endphp
                    <div class="fantasy-player-card flex items-center justify-between p-4 bg-white rounded-xl border border-outline-variant hover:border-[#4e0078] transition-all shadow-sm gap-3"
                         data-pos="{{ $filterCode }}"
                         data-name="{{ strtolower($playerName) }}"
                         data-hidden="0">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-12 h-12 shrink-0 rounded-full overflow-hidden bg-surface-container-high border-2 border-outline-variant/30">
                                @if($playerImage && !str_contains($playerImage, 'placeholder'))
                                    <img src="{{ $playerImage }}" alt="" class="w-full h-full object-cover" loading="lazy"/>
                                @else
                                    <div class="w-full h-full bg-[#4e0078] flex items-center justify-center text-white font-black text-lg">{{ $playerNumber }}</div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-bold text-sm text-on-surface truncate">{{ $playerName }}</h4>
                                <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                    <span class="text-[10px] font-bold {{ $posBadge }} px-1.5 py-0.5 rounded uppercase">{{ $posShort }}</span>
                                    <span class="text-[10px] text-slate-500 truncate">{{ $detailedPosName }} · #{{ $playerNumber }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <div class="text-right hidden xs:block">
                                <div class="font-stats-num text-sm text-primary">@if($unitPrice > 0){{ number_format($unitPrice / 1000000, 2) }}M@else—@endif</div>
                                <div class="text-[9px] text-on-surface-variant">MAD</div>
                            </div>
                            @auth
                            <form method="POST" action="{{ route('fantasy.select') }}" class="shrink-0">
                                @csrf
                                <input type="hidden" name="player_id" value="{{ $playerId }}">
                                <button type="submit" class="w-10 h-10 rounded-full bg-[#6a1b9a] text-white flex items-center justify-center hover:scale-110 active:scale-95 transition-transform shadow-md" title="Ajouter">
                                    <span class="material-symbols-outlined text-sm">person_add</span>
                                </button>
                            </form>
                            @else
                            <a href="{{ route('login') }}" class="w-10 h-10 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-xs font-bold" title="Connexion">→</a>
                            @endauth
                        </div>
                    </div>
                    @endforeach
                </div>
                @elseif(count($players) > 0)
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-4xl text-outline mb-4 block">check_circle</span>
                    <p class="text-on-surface-variant font-body-md">Tous les joueurs disponibles sont dans ton effectif. Retire un joueur pour le voir a nouveau sur le marche.</p>
                </div>
                @else
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-4xl text-outline mb-4 block">sports_soccer</span>
                    <p class="text-on-surface-variant font-body-md">Impossible de charger les joueurs (API). Merci de reessayer plus tard.</p>
                </div>
                @endif
            </div>

            @if($fantasyTeam && count($squadRoster) > 0)
            <div class="bg-[#4e0078] rounded-2xl p-6 text-white">
                <h3 class="font-headline-md text-headline-md mb-3">Effectif ({{ count($squadRoster) }} / 15)</h3>
                <ul class="space-y-2 max-h-56 overflow-y-auto text-sm">
                    @foreach($squadRoster as $row)
                    <li class="flex items-center gap-3 bg-white/10 rounded-lg px-3 py-2">
                        <div class="w-8 h-8 rounded-full overflow-hidden bg-white/20 shrink-0">
                            @if(!empty($row['image']) && !str_contains($row['image'], 'placeholder'))
                                <img src="{{ $row['image'] }}" alt="" class="w-full h-full object-cover"/>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[10px] font-bold">{{ strtoupper(substr($row['name'],0,1)) }}</div>
                            @endif
                        </div>
                        <span class="font-medium truncate flex-1">{{ $row['name'] }}</span>
                        <span class="text-white/80 text-xs">{{ number_format($row['price_paid_m'], 2) }}M</span>
                        <form method="POST" action="{{ route('fantasy.remove') }}" class="shrink-0">
                            @csrf
                            <input type="hidden" name="player_id" value="{{ $row['player_id'] }}">
                            <button type="submit" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center text-sm font-bold leading-none" title="Retirer">×</button>
                        </form>
                    </li>
                    @endforeach
                </ul>
                <div class="mt-4 pt-4 border-t border-white/10 flex justify-between items-center">
                    <span class="font-label-caps text-white/60 uppercase text-xs">Total depense</span>
                    <span class="font-stats-num text-white font-black">{{ number_format(($fantasyTeam->budget - $fantasyTeam->budget_remaining) / 1000000, 1) }}M MAD</span>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Leaders --}}
    @if(count($goalLeaders) > 0)
    <section class="mb-10">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-4">
            <div>
                <span class="font-label-caps text-on-primary-fixed-variant uppercase tracking-widest">Fantasy club · meilleurs joueurs</span>
                <h2 class="font-headline-md text-headline-md text-on-surface mt-1">Tournament leaders</h2>
            </div>
        </div>
        <div class="glass-card rounded-2xl overflow-hidden shadow-lg shadow-primary/5">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant">
                            <th class="px-md py-md font-label-caps text-on-surface-variant w-14">#</th>
                            <th class="px-md py-md font-label-caps text-on-surface-variant">Player</th>
                            <th class="px-sm py-md font-label-caps text-on-surface-variant text-center">Goals</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/30">
                        @foreach($goalLeaders as $row)
                        <tr class="hover:bg-surface-container transition-colors">
                            <td class="px-md py-md font-stats-num text-on-surface font-bold">{{ $row['rank'] }}</td>
                            <td class="px-md py-md">
                                <div class="font-bold text-on-surface">{{ $row['player'] }}</div>
                            </td>
                            <td class="px-sm py-md text-center font-stats-num text-primary font-black">{{ $row['goals'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    @endif

    {{-- Points fantasy --}}
    <section class="mb-10">
        <h2 class="font-headline-md text-headline-md text-on-surface mb-2">{{ $scoringTitleFr }}</h2>
        <p class="text-sm text-on-surface-variant mb-4 max-w-3xl">{{ $scoringIntroFr }}</p>
        @if($scoringRules->isNotEmpty())
        <div class="glass-card rounded-2xl overflow-hidden shadow-lg shadow-primary/5">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant">
                            <th class="px-md py-md font-label-caps text-on-surface-variant">{{ $scoringColActionFr }}</th>
                            <th class="px-md py-md font-label-caps text-on-surface-variant text-right w-28">{{ $scoringColPointsFr }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/30">
                        @foreach($scoringRules as $rule)
                        <tr class="hover:bg-surface-container transition-colors">
                            <td class="px-md py-md text-body-md text-on-surface">{{ $rule->description_fr }}</td>
                            <td class="px-md py-md text-right font-stats-num font-bold {{ str_starts_with($rule->points_display, '-') ? 'text-error' : 'text-primary' }}">{{ $rule->points_display }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <p class="text-on-surface-variant text-sm">Aucune regle en base. Lance <code class="text-xs bg-surface-container px-1 rounded">php artisan db:seed --class=FantasyScoringRuleSeeder</code>.</p>
        @endif
    </section>

    <div class="bg-purple-900 rounded-2xl p-6 text-white relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 opacity-10">
            <span class="material-symbols-outlined text-[160px]">rule</span>
        </div>
        <h3 class="font-headline-md text-headline-md mb-4 relative z-10">Regles du jeu</h3>
        <p class="text-sm opacity-90 leading-relaxed mb-4 relative z-10">Pour participer, selectionne une equipe fantasy de <strong>15 joueurs</strong>, composee de :</p>
        <ul class="text-sm opacity-90 leading-relaxed space-y-2 relative z-10 list-disc list-inside">
            <li>2 gardiens de but</li>
            <li>5 defenseurs</li>
            <li>5 milieux de terrain</li>
            <li>3 attaquants</li>
        </ul>
        <p class="text-xs opacity-70 mt-4 relative z-10">Onze type en 4-3-3 sur le terrain. Les prix en MAD varient par poste et par joueur (valeur).</p>
    </div>

</main>

<script>
(function () {
    var list = document.getElementById('fantasy-player-list');
    if (!list) return;
    var search = document.getElementById('fantasy-player-search');
    var activeFilter = 'all';

    function apply() {
        var q = (search && search.value) ? search.value.trim().toLowerCase() : '';
        list.querySelectorAll('.fantasy-player-card').forEach(function (card) {
            var pos = card.getAttribute('data-pos') || '';
            var name = card.getAttribute('data-name') || '';
            var okPos = (activeFilter === 'all') || (pos === activeFilter);
            var okSearch = !q || name.indexOf(q) !== -1;
            card.setAttribute('data-hidden', (okPos && okSearch) ? '0' : '1');
        });
    }

    document.querySelectorAll('.fantasy-filter-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            activeFilter = btn.getAttribute('data-fantasy-filter') || 'all';
            document.querySelectorAll('.fantasy-filter-btn').forEach(function (b) {
                var on = b.getAttribute('data-fantasy-filter') === activeFilter;
                b.classList.toggle('bg-primary', on);
                b.classList.toggle('text-white', on);
                b.classList.toggle('bg-surface-container', !on);
                b.classList.toggle('text-on-surface-variant', !on);
            });
            apply();
        });
    });
    if (search) search.addEventListener('input', apply);
})();
</script>
@endsection
