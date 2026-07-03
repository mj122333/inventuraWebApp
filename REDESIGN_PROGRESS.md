# Redesign — progress state

Branch: `redesign`. Cilj: moderni MVC rewrite + sigurnost + migracijski sustav + moderni UI (narančaste boje). Čuvati postojeće podatke u bazi (migracije nedestruktivne). Push čeka odobrenje. CSRF preskočen za sada.

## ✅ Napravljeno
- **Cleanup** (commit `bd90d40`): maknuti MJ zavrsni index page, bf.php, stylebf.css, public/test|delete_item|fill_db.php + bf rute.
- **MVC core** (`app/Core/`): Database (PDO singleton), Model, Controller, View, Request, Router, Auth. + `bootstrap.php` (PSR-4 autoloader, sigurna sesija), `app/helpers.php` (url/asset/e/redirect/flash/ean13_check_digit), `routes.php`, novi `index.php` front controller. `config/config.php` refaktoriran (tajne u gitignoranom `config/config.local.php`, + `config.example.php`).
- **Modeli** (`app/Models/`): User (bcrypt + transparentna MD5 migracija, session tokeni), Proizvod, Ucionica, TipProizvoda, Barkod, Inventura, Evidencija, Stanje, InviteCode, Scan.
- **Servisi** (`app/Services/`): BarcodeService (EAN-13 PNG/SVG), UsporedbaService (promjene evidencija vs stanje).
- **Kontroleri** (`app/Controllers/`): Home, Auth (password_hash, sigurni cookie, bez logiranja lozinki), Profile, Scan (user_id iz sesije, ne POST-a), Admin (svi guardovi + siguran upload slike po MIME-u), Api (svi endpointi zaštićeni role=admin).
- **UI**: `css/app.css` (dizajn sustav, narančasti brend, dark mode). Layouti: main/auth/blank. Partials: head, sidebar. View-ovi: auth/login, auth/register, errors/403, errors/404, home/index, profile/index, scan/index, admin/dashboard, **admin/proizvodi**.

## ✅ Dovršeno (nastavak)
- Svi admin view-ovi napisani (ucionice, profesori, evidencija, stanje, usporedba).
- Stari fajlovi obrisani (controllers/, views/, functions.php, mysqldb.class.php, api.php, upload.php, importdb.php, js_upload.php, generate_barcodes.php, admin.php, public/, config/db_config.php, stari js/ i css/style.css). Commit `62ca131`.
- `.gitignore`: dodan config/config.local.php.
- **Migracijski sustav** GOTOV: `database/schema.php`, `database/Migrator.php`, `migrations.php` (migrate/status/fresh/seed, nedestruktivno).
- Testirano: `php -l` sve OK; `php -S` smoke test (login 200, home 302, 404); `migrations.php status` = shema odgovara postojećoj bazi; modeli end-to-end na stvarnim podacima (214 proizvoda, 2371 evidencija, usporedba 210 promjena).

## Stanje: sve glavne zadaće gotove. Push odobren.

## Napomene o promijenjenoj logici (za završni summary)
- `scan/upload`: `user_id` se uzima iz sesije (`Auth::id()`), ne iz POST-a (prije spoofabilno).
- Inventura toggle: čisti start/stop (start ako nema aktivne, stop ako je aktivna).
- Evidencija filter: default na zadnju inventuru.
- Obračun: `GREATEST(0, vrij_knjig - pocetna_vrij*koef)`.
- Lozinke: MD5 → bcrypt (transparentno pri prijavi), nova registracija odmah bcrypt.
- Login više ne logira lozinke u `vl_mysql_errors`.
