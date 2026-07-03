# Inventura — dokumentacija projekta

Web aplikacija za **inventuru opreme u učionicama** (školski/zavr­šni projekt, TSČ Čakovec). Omogućuje skeniranje barkodova opreme i učionica kamerom mobitela, evidentiranje popisa, usporedbu popisanog stanja sa zadnjim poznatim stanjem te administraciju korisnika, proizvoda i učionica.

---

## 1. Tehnološki stack

| Sloj | Tehnologija |
|------|-------------|
| Jezik | PHP (proceduralno + poneka klasa) |
| Baza | MySQL / MariaDB (preko **PDO**, dijelom i `mysqli`) |
| Web server | Apache (XAMPP), `mod_rewrite` |
| Frontend | Bootstrap 5.3, jQuery 3.7, vlastiti CSS |
| Skeniranje barkoda | [`@zxing/library`](https://github.com/zxing-js/library) (kamera u pregledniku) |
| Generiranje barkoda | `picqer/php-barcode-generator` (Composer) — EAN-13, PNG/SVG |
| Pomoćne skripte | Python (`scripts/`) za punjenje baze i generiranje barkoda |
| Ovisnosti | Composer (`vendor/`), npm (`package.json`) |

---

## 2. Arhitektura i routing

Aplikacija koristi **jednu ulaznu točku** — `index.php` — i vlastiti mini-router (nema framework).

**Tok zahtjeva:**
1. `.htaccess` (`mod_rewrite`) preusmjerava sve što nije stvarni fajl na `index.php`.
2. `index.php` pokreće sesiju, učitava `config`, `MySQLDB`, `functions`.
3. URL se parsira (`short_url`, `split_url`) na `route` i `sub_route` (npr. `admin/profesori`).
4. Prema mapi `$routes` učitava se odgovarajući **controller** ili **view**.
5. Za većinu ruta traži se prijava preko cookieja `sessionid` (`check_login_cookie()`); ako je nema → login controller.

**Rute (`index.php`):**

| Ruta | Fajl | Auth |
|------|------|------|
| `home` | `controllers/homecontroller.php` | da |
| `profile` | `controllers/profilecontroller.php` | da |
| `admin`, `admin/*` | `controllers/admincontroller.php` | da + `checkRole("admin")` |
| `login` | `controllers/logincontroller.php` | ne |
| `register` | `controllers/registercontroller.php` | ne |
| `scan` | `views/scan.php` | da |
| `logout` | `views/logout.php` | da |
| `js_upload` / `admin/js_upload` | `js_upload.php` | ⚠️ **nema** |
| `api` / `api/*` | `api.php` | ⚠️ **nema** |
| `upload` | `upload.php` | ⚠️ **nema** |
| `importdb` | `importdb.php` | ⚠️ **nema** |
| `bf` | `bf.php` | ne (statična stranica) |
| `info` | `phpinfo()` | ⚠️ **nema** |
| `404` / `403` | error stranice | — |

---

## 3. Struktura direktorija

```
inventura2/
├── index.php                # ulazna točka + router
├── config/
│   ├── config.php           # konstante, DB kredencijali, dev/prod prekidač
│   └── db_config.php        # mysqli konekcija ($conn)
├── mysqldb.class.php        # PDO wrapper klasa (select/insert/update/delete)
├── functions.php            # pomoćne funkcije (login, routing, EAN-13 check digit…)
├── controllers/
│   ├── homecontroller.php
│   ├── logincontroller.php
│   ├── registercontroller.php
│   ├── profilecontroller.php
│   └── admincontroller.php  # najveći — logika za admin panel
├── views/
│   ├── header.php, sidebar.php, head_links.php, homeview.php…
│   ├── loginview.php, registerview.php, profileview.php
│   ├── scan.php             # skeniranje kamerom (ZXing)
│   ├── 403.php, 404.php
│   └── admin/               # adminview, evidencija, proizvodi, ucionice,
│                            #   profesori, stanje, usporedba
├── api.php                  # JSON endpointi (chartovi, obračun, barkodovi)
├── upload.php               # prima skeniranu vrijednost, upisuje evidenciju
├── js_upload.php            # JSON akcije: brisanje evidencije, promjena stanja, promjena uloge
├── generate_barcodes.php    # generira EAN-13 barkode (PNG/SVG) za proizvode i učionice
├── importdb.php             # prikaz barkodova / (zakomentiran) DB dump
├── bf.php                   # statična "izradili" stranica
├── public/                  # razne pomoćne/test skripte (test.php, run_py.php, delete_item.php…)
├── scripts/                 # Python skripte za punjenje baze i barkode
├── barcodes/                # generirani PNG/SVG barkodovi
├── images/                  # slike proizvoda
├── bootstrap/, css/, js/    # frontend assets
├── db/*.sql                 # SQL dumpovi baze
└── vendor/                  # Composer ovisnosti
```

---

## 4. Model podataka (glavne tablice, prefiks `vl_`)

| Tablica | Sadržaj |
|---------|---------|
| `vl_users` | korisnici (ime, prezime, username, email, **password (MD5)**, role, datum) |
| `vl_session_cookies` | session tokeni (`token`, `user_id`, `expiry`) |
| `vl_invite_codes` | pozivni kodovi za registraciju |
| `vl_pozvani` | tko je koga pozvao |
| `vl_proizvodi` | proizvodi (naziv, opis, tip, početna/knjigovodstvena vrijednost, koeficijent, slika) |
| `vl_tipovi_proizvoda` | tipovi (kamera, laptop, monitor…) |
| `vl_barkodovi` | barkod ↔ proizvod |
| `vl_ucionice` | učionice (oznaka, opis, barkod) |
| `vl_stanje` | trenutno stanje (proizvod × učionica × količina, `otpisano`) |
| `vl_evidencija` | zapisi skeniranja tijekom inventure (proizvod, učionica, korisnik, datum, `aktivno`) |
| `vl_inventura` | inventure (početak, kraj, `aktivno`) |
| `vl_scan` | sirovi zapisi skeniranja |
| `vl_mysql_errors` | log SQL grešaka / događaja (⚠️ i login pokušaji) |

---

## 5. Ključni tokovi (funkcionalnosti)

### Autentikacija
- **Registracija** (`registercontroller.php`): direktna ili preko pozivnog koda. Lozinka se hešira **MD5-om**. Provjera zauzetosti username/email, regex za email.
- **Prijava** (`logincontroller.php`): provjera `username + MD5(password)`, generira se token (`random_bytes(16)`), sprema u `vl_session_cookies` i u cookie `sessionid` (traje 12 h).
- **Sesija/cookie** (`functions.php`): `check_login_cookie()` provjerava token u bazi i puni `$_SESSION` iz `vl_users` (bez lozinke).
- **Uloge**: `checkRole("admin")` štiti admin panel.

### Inventura i skeniranje
- Admin **pokreće/zaustavlja inventuru** (`vl_inventura`).
- Korisnik na `scan` stranici kamerom (ZXing) čita barkodove:
  - barkod koji počinje s **`2`** = učionica (postavlja kontekst),
  - barkod koji počinje s **`1`** = proizvod → upis u `vl_evidencija` (`upload.php`).
- Barkodovi su **EAN-13** s vlastitom kontrolnom znamenkom (`calculateEAN13CheckDigit`).

### Admin panel (`admincontroller.php` + `views/admin/`)
- **proizvodi** — dodavanje proizvoda + upload slike, generiranje barkoda.
- **ucionice** — dodavanje/uređivanje učionica + barkod.
- **profesori** — popis korisnika, **promjena uloge** (user ↔ admin) preko `js_upload.php`.
- **evidencija** — pregled/filtriranje skeniranih zapisa (po učionici, korisniku, inventuri, pretraga).
- **stanje** — trenutno stanje opreme.
- **usporedba** — usporedba evidencije sa stanjem (`getPromjene`): novo / promjena količine / nestalo, uz mogućnost potvrde promjene stanja.
- **obračun** (`api.php` → `obracun()`) — amortizacija knjigovodstvene vrijednosti (`vrij_knjig - pocetna_vrij * koef`).
- **pozivni kodovi** (`?invite`) i **chartovi** (`tipoviChart`, `ucioniceChart`) za dashboard.

### Sloj baze — `MySQLDB` (PDO)
Metode `select`, `select_one`, `insert`, `update`, `delete` s **prepared statementima** (`ATTR_EMULATE_PREPARES=false`). `mysql_error()` upisuje događaje/greške u `vl_mysql_errors`.

---

## 6. Git

- Repozitorij je povezan s remoteom **`origin` → https://github.com/mj122333/inventuraWebApp.git** (fetch i push).
- Trenutna grana: `main`, prati `origin/main` (lokalno = zadnji push `0fceb27`).
- `.gitignore` ignorira samo `/.idea` — **`vendor/`, `node_modules/`, barkodovi, slike i (bitno) `config/config.php` su commitani u repo**.

---

## 7. Napomene o stanju koda

- Mješavina `PDO` (`MySQLDB`) i `mysqli` (`$conn`, `db_config.php`, `delete_item.php`, `importdb.php`).
- Mnogo zakomentiranog / mrtvog koda i `TODO` oznaka (vidi `TODO.md`).
- `public/` sadrži test/pomoćne skripte (`test.php`, `run_py.php`, `delete_item.php`, `fill_db.php`) koje ne bi trebale biti na produkciji.
- Dev/prod se prebacuje ručnom varijablom `$development` u `config.php`.

> Detaljan popis sigurnosnih problema nalazi se u **`SIGURNOST.md`**.
