@extends('layouts.app')
@section('title', 'Classement - Botola Pro')

@push('head')
<style>
    .league-table tr:last-child td { border-bottom: none; }
</style>
@endpush

@section('content')
<main class="flex-grow w-full max-w-[1280px] mx-auto px-8 py-lg">

    <!-- Page Header -->
    <div class="mb-lg flex flex-col md:flex-row md:items-end justify-between gap-md">
        <div>
            <span class="font-label-caps text-on-primary-fixed-variant mb-base inline-block uppercase tracking-widest">Saison {{ $seasonLabel }}</span>
            <h1 class="font-display-xl text-display-xl text-on-surface">Classement</h1>
        </div>
        <div class="flex gap-sm">
            <div class="flex items-center gap-xs px-md py-sm glass-card rounded-xl">
                <span class="material-symbols-outlined text-primary">filter_list</span>
                <span class="font-label-caps text-on-surface-variant">Toutes les journees</span>
            </div>
        </div>
    </div>

    <!-- Standings Table -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-md">
        <div class="lg:col-span-12 glass-card rounded-xl overflow-hidden shadow-2xl shadow-primary/5">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse league-table">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant">
                            <th class="px-md py-md font-label-caps text-on-surface-variant">#</th>
                            <th class="px-md py-md font-label-caps text-on-surface-variant">Club</th>
                            <th class="px-sm py-md font-label-caps text-on-surface-variant text-center">J</th>
                            <th class="px-sm py-md font-label-caps text-on-surface-variant text-center">V</th>
                            <th class="px-sm py-md font-label-caps text-on-surface-variant text-center">N</th>
                            <th class="px-sm py-md font-label-caps text-on-surface-variant text-center">D</th>
                            <th class="px-sm py-md font-label-caps text-on-surface-variant text-center">BP</th>
                            <th class="px-sm py-md font-label-caps text-on-surface-variant text-center">BC</th>
                            <th class="px-sm py-md font-label-caps text-on-surface-variant text-center">Diff</th>
                            <th class="px-md py-md font-label-caps text-primary font-bold text-center">Pts</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/30">
                        @forelse($teams as $i => $team)
                        @php
                            $pos = $i + 1;
                            $club = $team->club;
                            $gd = ($club->gf ?? 0) - ($club->ga ?? 0);
                            $played = ($club->wins ?? 0) + ($club->draws ?? 0) + ($club->losses ?? 0);
                            $rowClass = match(true) {
                                $pos <= 2  => 'bg-secondary-container/10 hover:bg-secondary-container/20',
                                $pos === 3  => 'bg-primary-fixed/5 hover:bg-primary-fixed/10',
                                $pos >= 15  => 'bg-error-container/5 hover:bg-error-container/10',
                                default    => 'hover:bg-surface-container',
                            };
                            $badgeClass = match(true) {
                                $pos <= 2  => 'bg-secondary-container text-on-secondary-container',
                                $pos === 3  => 'bg-primary-fixed text-on-primary-fixed',
                                $pos >= 15  => 'bg-error-container text-on-error-container',
                                default    => 'bg-transparent text-on-surface',
                            };
                            $logoFile = $club->logo;
                            $logoPath = $logoFile ? public_path('logos/' . $logoFile) : public_path('logos/' . $club->name . '.png');
                        @endphp
                        <tr class="{{ $rowClass }} transition-colors">
                            <td class="px-md py-md">
                                <div class="w-8 h-8 flex items-center justify-center rounded-full {{ $badgeClass }} font-stats-num text-stats-num">{{ $pos }}</div>
                            </td>
                            <td class="px-md py-md">
                                <div class="flex items-center gap-md">
                                    <div class="w-10 h-10 rounded-lg bg-white p-1.5 shadow-sm border border-outline-variant/20">
                                        @if($logoFile && file_exists($logoPath))
                                            <img alt="{{ $club->name }}" class="w-full h-full object-contain" src="{{ asset('logos/' . $logoFile) }}"/>
                                        @elseif(file_exists(public_path('logos/' . $club->name . '.png')))
                                            <img alt="{{ $club->name }}" class="w-full h-full object-contain" src="{{ asset('logos/' . $club->name . '.png') }}"/>
                                        @else
                                            <div class="w-full h-full flex items-center justify-center font-black text-primary text-[10px]">{{ Str::upper(Str::limit($club->name, 3, '')) }}</div>
                                        @endif
                                    </div>
                                    <span class="font-headline-md text-body-lg font-bold">{{ $club->name }}</span>
                                </div>
                            </td>
                            <td class="px-sm py-md text-center font-stats-num text-on-surface">{{ $played }}</td>
                            <td class="px-sm py-md text-center font-stats-num text-on-surface">{{ $club->wins ?? 0 }}</td>
                            <td class="px-sm py-md text-center font-stats-num text-on-surface">{{ $club->draws ?? 0 }}</td>
                            <td class="px-sm py-md text-center font-stats-num text-on-surface">{{ $club->losses ?? 0 }}</td>
                            <td class="px-sm py-md text-center font-stats-num text-on-surface">{{ $club->gf ?? 0 }}</td>
                            <td class="px-sm py-md text-center font-stats-num text-on-surface">{{ $club->ga ?? 0 }}</td>
                            <td class="px-sm py-md text-center font-stats-num text-on-surface {{ $gd >= 0 ? 'text-secondary' : 'text-error' }}">{{ $gd >= 0 ? '+' . $gd : $gd }}</td>
                            <td class="px-md py-md text-center font-stats-num text-stats-num text-primary font-black">{{ $club->points ?? 0 }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="px-md py-lg text-center text-on-surface-variant font-body-md">
                                Aucun classement. Lance le seeder des clubs.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Legend -->
        <div class="lg:col-span-4 glass-card rounded-xl p-md flex flex-col gap-sm">
            <h3 class="font-headline-md text-headline-md text-on-surface mb-sm">Qualifications</h3>
            <div class="space-y-sm">
                <div class="flex items-center gap-md">
                    <div class="w-3 h-3 rounded-full bg-secondary-container"></div>
                    <span class="text-body-md text-on-surface-variant">Ligue des champions CAF</span>
                </div>
                <div class="flex items-center gap-md">
                    <div class="w-3 h-3 rounded-full bg-primary-fixed"></div>
                    <span class="text-body-md text-on-surface-variant">Coupe de la CAF</span>
                </div>
                <div class="flex items-center gap-md">
                    <div class="w-3 h-3 rounded-full bg-error"></div>
                    <span class="text-body-md text-on-surface-variant">Relegation Botola 2</span>
                </div>
            </div>
        </div>
    </div>

</main>
@endsection
