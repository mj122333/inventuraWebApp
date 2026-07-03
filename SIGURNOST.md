# Sigurnosna analiza — Inventura

Pregled potencijalnih sigurnosnih propusta u aplikaciji. Poredano po **ozbiljnosti**. Za svaki nalaz: lokacija, opis, rizik i preporuka.

> Napomena: aplikacija je školski projekt na lokalnom XAMPP-u, ali kod je **javno objavljen na GitHubu** (`github.com/mj122333/inventuraWebApp`), pa se dio problema (npr. kredencijali) tiče i samog repozitorija.

---

## 🔴 KRITIČNO

### 1. Endpointi bez ikakve autentikacije/autorizacije
`js_upload.php`, `api.php`, `upload.php`, `importdb.php` učitavaju se u `index.php` **prije** provjere prijave i **ne provjeravaju** je li korisnik prijavljen ni je li admin.

- **`js_upload.php` → `change_role`**: bilo tko (neautenticiran) može poslati POST JSON i **postati admin** ili nekome oduzeti/dati ulogu:
  ```json
  POST /inventura2/js_upload
  {"action":"change_role","data":{"id":1,"role":"admin"}}
  ```
  → **Privilege escalation / potpuno preuzimanje aplikacije.**
- **`js_upload.php` → `delete_evidencija` / `promjena_stanja`**: neautenticirano brisanje evidencije i mijenjanje stanja/količina.
- **`api.php` → `obracun`**: neautenticirano pokretanje obračuna (masovni `UPDATE` nad `vl_proizvodi`).
- **`upload.php`**: prima `user`, `ucionica`, `value` iz POST-a i upisuje evidenciju kao **bilo koji korisnik** (spoofing).

**Rizik:** vertikalna eskalacija privilegija, manipulacija podataka, DoS nad podacima.
**Preporuka:** na svakom od ovih endpointa provjeriti sesiju (`check_login_cookie()`), a za `change_role`/obračun/admin akcije zahtijevati `checkRole("admin")`. Idealno centralizirati auth u routeru umjesto per-fajl.

---

### 2. Nedostatak CSRF zaštite
Nijedan POST (promjena uloge, brisanje evidencije, dodavanje proizvoda, promjena stanja, obračun, uređivanje profila) nema CSRF token. `change_role` se čak šalje kao običan `fetch` bez provjere podrijetla.

**Rizik:** napadač može natjerati prijavljenog admina da nesvjesno izvrši radnju (u kombinaciji s propustom #1 ni prijava nije potrebna).
**Preporuka:** uvesti CSRF token (per-sesija, skriveno polje / header), validirati ga na svakom mutirajućem zahtjevu; postaviti `SameSite` na session cookie.

---

### 3. Slabo heširanje lozinki — MD5 bez soli
`logincontroller.php`, `registercontroller.php`: `md5($password)`.

**Rizik:** MD5 je brz i probijen; rainbow tablice / brute-force trivijalno otkrivaju lozinke iz baze. Nema soli → jednake lozinke = jednak hash.
**Preporuka:** `password_hash($pw, PASSWORD_DEFAULT)` + `password_verify()`. Migrirati postojeće hasheve pri sljedećoj prijavi.

---

### 4. Plaintext lozinke u logu
`logincontroller.php:64`:
```php
$db->mysql_error("LOGIN FAIL", $username . " => " . $password);
```
Svaki **neuspješan** pokušaj prijave zapisuje **korisničko ime i lozinku u čistom tekstu** u tablicu `vl_mysql_errors`.

**Rizik:** curenje lozinki (uključujući tipfelere pravih lozinki) u bazu/log; tko god vidi log, vidi lozinke.
**Preporuka:** nikad ne logirati lozinke. Ukloniti ovaj zapis (ili logirati samo username + timestamp).

---

### 5. Kredencijali baze u repozitoriju
`config/config.php` je commitan i sadrži i **produkcijske** kredencijale:
```php
define('DB_USERNAME', 'studentadmin');
define('DB_PASSWORD', 'dmKKXIm{r^v,');
```
Repo je javan na GitHubu → lozinka je javno dostupna u povijesti commitova.

**Rizik:** izravan pristup produkcijskoj bazi ako je dostupna izvana.
**Preporuka:** maknuti `config.php` iz gita (`.gitignore`), koristiti `.env`/env varijable, **promijeniti kompromitiranu lozinku**, po potrebi očistiti git povijest (`git filter-repo`).

---

## 🟠 VISOKO

### 6. Izloženi `phpinfo()`
`index.php:42` — ruta `/info` poziva `phpinfo()` bez provjere.
**Rizik:** otkriva verzije PHP-a, module, putanje, konfiguraciju → olakšava ciljane napade.
**Preporuka:** ukloniti rutu ili zaštititi (admin only / makni na produkciji).

### 7. SQL injection u pomoćnim skriptama
- `importdb.php` (`get_all`, `get_rows`, `print_tables`): imena tablica i upiti se **konkateniraju** (`"SELECT * FROM $table"`, `SHOW COLUMNS FROM $tableName`). Trenutno se poziva samo `show_barcodes()`, ali funkcije postoje i zakomentiran je `?q=` obrazac koji je izvorno slao proizvoljni SQL.
- `public/delete_item.php`: `DELETE FROM test WHERE id = '$id'` — id je propušten kroz `mysqli_real_escape_string` (djelomična zaštita), ali upit se i dalje gradi interpolacijom i endpoint je bez autentikacije.

**Rizik:** curenje/izmjena podataka ako se ove funkcije aktiviraju ili prošire.
**Preporuka:** ukloniti `importdb.php`, `public/delete_item.php` i sličan alat s produkcije; ako su potrebni — prepared statements + whitelist imena tablica + auth.

### 8. Open redirect + oslon na `HTTP_REFERER`
`public/delete_item.php:12`:
```php
$referer = explode(".", $_SERVER['HTTP_REFERER'])[0];
header("Location: $referer");
```
Redirect se gradi iz zaglavlja koje kontrolira klijent.
**Rizik:** open redirect / header injection.
**Preporuka:** ne redirektati na temelju `HTTP_REFERER`; koristiti fiksne interne putanje.

### 9. Upload slike — moguć opasan nastavak datoteke
`admincontroller.php` (`dodaj_proizvod`): novo ime = `proizvod_{id}.{extenzija_iz_korisnickog_imena}`. Provjeravaju se `getimagesize()` i `mime_content_type()`, ali **nastavak** dolazi iz originalnog imena i ne uspoređuje se s whitelistom. Uz polyglot datoteku (npr. valjani GIF + PHP) i nastavak `.php`, datoteka bi mogla završiti izvršiva u `images/`.
**Rizik:** potencijalni RCE (zahtijeva admina, ali uz #1 uloga se lako dobije).
**Preporuka:** nastavak birati iz whitelist mape prema stvarnom MIME-u (`jpg`/`png`), a ne iz korisničkog imena; zabraniti izvršavanje PHP-a u `images/` (`.htaccess`).

---

## 🟡 SREDNJE

### 10. Stored / reflected XSS
Vrijednosti iz baze i sesije ispisuju se bez `htmlspecialchars()`:
- `homeview.php:83` — `$_SESSION['login_message']` i `username` (username je korisnički unos pri registraciji → **stored XSS**).
- `views/admin/profesori.php` — `ime`, `prezime`, `username`, `role` ispisani direktno (`<?= ?>`).
- `bf.php`/`importdb.php` — razni `echo` bez enkodiranja.
- `scan.php` — `<?php echo $_SESSION["id"]; ?>` ubačen u JS (ovdje je int, ali obrazac je rizičan).

**Rizik:** izvršavanje JS-a u pregledniku admina (krađa sesije, CSRF pojačanje).
**Preporuka:** enkodirati sve dinamičke ispise `htmlspecialchars($v, ENT_QUOTES)`; za JS kontekst koristiti `json_encode`.

### 11. Cookie/sesija — nedostatak sigurnosnih atributa
`logincontroller.php:44`: `setcookie('sessionid', $token, $expiry, '/');` — bez `HttpOnly`, `Secure`, `SameSite`. Nema `session_regenerate_id()` nakon prijave.
**Rizik:** krađa tokena preko JS-a (XSS), prijenos preko HTTP-a, session fixation.
**Preporuka:** `setcookie` s opcijama `['httponly'=>true,'secure'=>true,'samesite'=>'Lax']`; `session_regenerate_id(true)` pri loginu; koristiti HTTPS.

### 12. Nema rate-limitinga / zaštite od brute-forcea na prijavi
`logincontroller.php` — neograničen broj pokušaja.
**Rizik:** brute-force lozinki (dodatno olakšan MD5-om).
**Preporuka:** ograničiti broj pokušaja (po IP/username), uvesti kašnjenje/CAPTCHA nakon N neuspjeha.

### 13. `call_user_func($sub_route)` u `api.php`
`api.php:55` poziva funkciju prema `sub_route`-u; postoji whitelist (`$allowed`), što je dobro — ali endpoint je i dalje **bez autentikacije** (vidi #1) i whitelist se mora održavati pažljivo.
**Preporuka:** zadržati whitelist + dodati auth provjeru.

### 14. Nedosljedna/nepotpuna kontrola pristupa
`checkRole()` štiti samo admin **view-ove** kroz `admincontroller.php`, dok mutirajuće akcije idu kroz nezaštićeni `js_upload.php`/`api.php`. Pojedine admin rute nemaju provjeru vlasništva (npr. bilo koji prijavljeni može čitati tuđe podatke ako pogodi rutu).
**Preporuka:** centralizirana autorizacija; provjera i autentikacije i uloge na svim osjetljivim akcijama.

---

## 🟢 NISKO / higijena

### 15. `shell_exec` u `public/run_py.php`
`shell_exec(escapeshellcmd('py .\barcode_generator.py'))` — naredba je fiksna i escapirana, ali endpoint je javan i pokreće proces bez autentikacije.
**Preporuka:** maknuti s produkcije ili zaštititi; izbjegavati izvršavanje shell naredbi iz weba.

### 16. Test/debug artefakti na produkciji
`public/test.php`, `public/fill_db.php`, zakomentirani `dd()`, `phpinfo`, opširni `console.log`, mrtvi kod. Otkrivaju strukturu i logiku.
**Preporuka:** ukloniti test skripte i debug ispise iz produkcijskog builda.

### 17. Prikaz DB grešaka
`MySQLDB::mysql_error()` i `importdb.php` (`die($conn->connect_error)`) mogu otkriti detalje baze/upita u odgovoru.
**Preporuka:** generičke poruke korisniku, detalji samo u internom logu (bez osjetljivih podataka).

### 18. Slaba pravila za lozinke i validaciju
Nema minimalne duljine/složenosti lozinke; email regex je labav.
**Preporuka:** uvesti minimalne zahtjeve za lozinku i strožu validaciju ulaza.

### 19. Vanjski resursi bez potpune kontrole integriteta
Učitavanje s `unpkg.com`, `code.jquery.com`, `cdn.jsdelivr.net`, Google Fonts — dio bez SRI (`integrity`).
**Preporuka:** dodati `integrity`/SRI ili hostati lokalno.

---

## Sažetak prioriteta

| # | Problem | Ozbiljnost |
|---|---------|-----------|
| 1 | Endpointi bez auth (`change_role` = eskalacija) | 🔴 Kritično |
| 2 | Nema CSRF zaštite | 🔴 Kritično |
| 3 | MD5 lozinke bez soli | 🔴 Kritično |
| 4 | Plaintext lozinke u logu | 🔴 Kritično |
| 5 | DB kredencijali u javnom repou | 🔴 Kritično |
| 6 | Izloženi `phpinfo()` | 🟠 Visoko |
| 7 | SQLi u pomoćnim skriptama | 🟠 Visoko |
| 8 | Open redirect (`HTTP_REFERER`) | 🟠 Visoko |
| 9 | Upload — opasan nastavak datoteke | 🟠 Visoko |
| 10 | Stored/Reflected XSS | 🟡 Srednje |
| 11 | Cookie bez HttpOnly/Secure/SameSite | 🟡 Srednje |
| 12 | Nema rate-limita na prijavi | 🟡 Srednje |
| 13–14 | Kontrola pristupa (nedosljedna) | 🟡 Srednje |
| 15–19 | Higijena (shell_exec, test fajlovi, greške, validacija, SRI) | 🟢 Nisko |

### Prve 3 stvari koje bih odmah popravio
1. Dodati auth/`checkRole` na `js_upload.php`, `api.php`, `upload.php` i ukloniti/zaštititi `importdb.php`, `public/delete_item.php`, `run_py.php`, `phpinfo`.
2. Ukloniti logiranje lozinki i prebaciti na `password_hash`/`password_verify`.
3. Maknuti kredencijale iz repozitorija, promijeniti kompromitiranu DB lozinku i dodati CSRF + sigurne atribute cookieja.
