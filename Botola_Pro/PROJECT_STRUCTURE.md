# Botola Pro — project structure (MVP)

## MVC flow

- **Routes** (`routes/web.php`): HTTP entry points. Public pages (`/`, `/standings`, `/boutique`, `/login`, `/register`) and authenticated fantasy routes (`GET/POST /fantasy`, `/fantasy/select`).
- **Controllers**: thin HTTP layer; delegate to **services** for external APIs and domain rules.
  - `HomeController@index` — upcoming Raja matches + top clubs for the home view.
  - `TeamController@index` — league table ordered by `clubs.points` DESC.
  - `FantasyController` — Raja squad from Sportmonks, dynamic pricing, starting-11 selections persisted in the database.
- **Models**: Eloquent relations — `Club` hasOne `Team`; `User` hasOne `FantasyTeam`; `FantasyTeam` hasMany `FantasySelection`.
- **Views**: Blade only under `resources/views/` (`layouts/app.blade.php`, `pages/*`). The HTML structure and Tailwind-style classes are treated as fixed; only data is injected via `@extends`, `@section`, `@foreach`, `{{ }}`, etc.

## API usage (Sportmonks)

- **Config**: `config/services.php` → `sportmonks.token`, `sportmonks.team_id`.
- **Environment**: `SPORTMONKS_API_TOKEN`, `SPORTMONKS_RAJA_TEAM_ID` (default `306`) in `.env`.
- **Service**: `App\Services\RajaApiService`
  - `getPlayers()` — `GET /v3/football/squads/teams/{teamId}` with `include=player;position;detailedPosition`.
  - `getMatches()` — `GET /v3/football/teams/{teamId}` with `include=upcoming.participants;upcoming.league`; returns the `upcoming` array for Blade.

Responses are passed to Blade as plain PHP arrays; the home and fantasy pages map keys such as `participants`, `league`, `starting_at`, and nested `player` / `position`.

## Fantasy logic

- **Budget**: `FantasyPricingService::TOTAL_BUDGET` = 100,000,000 (MAD).
- **Pricing**: The same total is split across four buckets (forwards, midfielders, defenders, goalkeepers) with fixed shares (38% / 32% / 22% / 8%). If a bucket has no players, its share is redistributed only across buckets that have players. Each player in a bucket gets an equal share of that bucket’s portion (forwards end up most expensive per player, goalkeepers the least).
- **Selection**: Authenticated users POST to `fantasy.select` with `player_id`. The controller resolves the price from the same pricing map, enforces **maximum 11** selections, prevents duplicates, deducts `budget_remaining` on `fantasy_teams`, and stores `price_paid` on `fantasy_selections`.

## Authentication

- **Session login**: `AuthenticatedSessionController` handles `POST /login`; after success, redirect is **`/fantasy`** (`intended` URL respected).
- **Registration**: `RegisteredUserController@store` creates the user, logs them in, redirects to **`/fantasy`**.
- **Laravel Sanctum** is installed and configured (`config/sanctum.php`). The `User` model uses `HasApiTokens` for future token-based APIs; this Blade MVP uses the **`web` guard** and session cookies for pages. `GET /sanctum/csrf-cookie` remains available for SPA/token clients.

## How Blade is used

- **Layout** (`layouts/app.blade.php`): shared chrome (nav with `asset('logos/logo.png')`, flash messages, footer with Instagram link).
- **Pages** (`pages/home.blade.php`, `standings.blade.php`, `fantasy.blade.php`, `boutique.blade.php`, `login.blade.php`): extend the layout, pass variables from controllers (`$matches`, `$teams`, `$players`, `$playerPrices`, etc.), loop with `@foreach` / `@forelse`, and use `asset()` for `/public/images` and `/public/logos`.
- **No Vue / axios** in this MVP path: forms use `method="POST"` + `@csrf`; optional Vite inputs remain for CSS/JS build only, not for SPA data fetching.

## Assets

- Images: `public/images/terrain.png`, `public/images/standingTable.png` (referenced from the home page).
- Logos: `public/logos/logo.png` (navbar), club files under `public/logos/`; optional `clubs.logo` in the database maps a club row to a filename.
