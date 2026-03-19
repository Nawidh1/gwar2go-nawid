# Gear2Go – Supabase & local setup

## 1. Database (Supabase)

1. Create a project at [supabase.com](https://supabase.com).
2. **SQL Editor** → run scripts in order:
   - `sql/001_init.sql` (schema)
   - `sql/002_seed.sql` (optional demo data)
   - If you already had seed data with old (Moscow) locations: run `sql/003_update_locations_nl.sql` to update existing listings to Netherlands locations.
3. **Project Settings → Database** → copy host, database name, user, password.
4. Copy `.env.example` to `.env` and set:

   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
   - If your DNS returns only IPv6 and you get “Unknown host”, set `DB_HOSTADDR` to the IP address from `nslookup` and keep `DB_HOST` as the hostname.
   - `DB_SSLMODE=require` (Supabase)
   - `APP_URL` = your public base URL (e.g. `http://localhost:8000` or your XAMPP vhost)

## 2. Admin moderation

Set `ADMIN_EMAILS` in `.env` to the **same email** you use to register (after email confirm). That user can open `/admin` to approve listings and reviews.

Quick test: after `002_seed.sql`, add `ADMIN_EMAILS=demo@gear2go.local` and log in as the seed user (`demo@gear2go.local` / `password`).

## Apache (XAMPP): subfolder + no more 404

- **`mod_rewrite`** must be enabled; in `httpd.conf` set **`AllowOverride All`** for your `htdocs` folder so `public/.htaccess` is applied.
- Then `/public/login`, `/public/search`, etc. are handled by `index.php`.

## 3. Which URL?

- **Live app (database, login, listings):**  
  `http://localhost/developmen/gear2go/public/`  
  (adjust path to match your folder.)
- **Root `index.html`:** static Stitch demo only. Opening the project folder should redirect to `public/` via root `index.php` + `.htaccess`.

## 4. Run the app

Point the web server document root to the `public/` folder (e.g. PHP built-in server from repo root):

```bash
php -S localhost:8000 -t public
```

Or configure Apache so `gear2go/public` is the site root.

## 5. Email in development

PHP `mail()` often fails locally. Confirmation and notifications are still written to `storage/mail.log` when send fails.

## Seed demo account & POC placeholders

After `002_seed.sql` you get:

- **Demo users** (all use password: `password`):
  - `demo@gear2go.local` – Demo Host
  - `anna@gear2go.local` – Anna K.
  - `boris@gear2go.local` – Boris M.
  - `maria@gear2go.local` – Maria S.
  - `ivan@gear2go.local` – Ivan P.
  - `lisa@gear2go.local` – Lisa V.

- **Placeholder data** for the proof of concept (locations in the Netherlands):
  - **Listings (ads)** – Home, Browse, and Map show multiple items (surfboard, skis, bikes, tennis, kayak, yoga, backpacks, etc.) from different users, with locations like Amsterdam, Rotterdam, Utrecht, Den Haag, Haarlem, Leiden, Eindhoven, Groningen, Maastricht, Nijmegen.
  - **Messages** – Log in as `demo@gear2go.local` to see an inbox with messages from Anna, Boris, Maria, and Ivan about demo’s listings. Other users have messages too (e.g. demo wrote to Anna about her paddle board).
  - **Reviews** – Profile pages show approved reviews (e.g. Demo’s profile has reviews from Anna, Boris, Maria; Anna/Boris/Maria have reviews from other demo users).

(Change or remove seed data in production.)
