# Final fixes (Blade MVP)

## 1. Project cleaning

Removed legacy and duplicate assets that were not referenced by Laravel routes or Blade views:

- Entire `Botola_Pro/view/` folder (static HTML prototypes, duplicate images).
- Duplicate static HTML under `resources/views/` (`Home.html`, `matchs_results.html`, `standingtable.html`, `authentification.html`, `fanstasy_dash.html`).
- Unused root Blade copies (`home.blade.php`, default `welcome.blade.php`).
- Loose image files stored under `resources/views/` (same assets already live under `public/images/` and `public/logos/` where needed).
- `resources/views/pages/boutique.blade.php` after switching the `/boutique` route to an external redirect (see below).

JavaScript: the app uses Blade with Tailwind via CDN in `layouts/app.php`; `resources/js/app.js` / `bootstrap.js` remain standard Laravel scaffolding for optional Vite builds and were not removed.

## 2. Fantasy logic

- **Removed** the header card “Prix / joueur” (range display only; no layout/CSS redesign beyond dropping that block).
- **Copy**: intro text now refers to **Botola Pro** players instead of a single club.
- **Session**: on each fantasy `index` load and after add/remove, the server stores `fantasy.selected_player_ids` in the session (mirrors current squad from the database).
- **Transfer list**: the market list uses `marketPlayers` — players **not** already in the squad. Adding a player persists via existing DB logic and removes them from the list; removing a player refunds budget, deletes the selection, and they reappear on the market.
- **Remove control**: POST `fantasy.remove` with an **×** button on each row in “Effectif”.

Persistence remains in `fantasy_teams` / `fantasy_selections` as before; the session is used for the requested squad state tracking and stays aligned with the DB after mutations.

## 3. Boutique redirect

**Choice: Option 3 — Laravel route redirect** (`redirect()->away()`).

Reasons:

- One line in `routes/web.php`, no duplicate “shop” UI to maintain.
- Visiting **Boutique** in the nav sends users straight to [clubfootballshirts.com](https://www.clubfootballshirts.com/).
- No Blade/CSS changes on a shop page (the old boutique view was removed as unused).

Options 1 (wrap content in `<a target="_blank">`) and 2 (client `window.location`) were not used because the goal was a clean external handoff without keeping an intermediate page.
