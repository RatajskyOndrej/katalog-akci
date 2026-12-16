# Termín — katalog akcí

Školní PHP projekt: Laravel 12, Blade, SQLite a vlastní responzivní CSS.
Není potřeba MySQL, phpMyAdmin, Node.js ani Vite. PHP a Composer musí být na počítači nainstalované.

## Spuštění ve Windows / PhpStormu

1. Rozbal ZIP nebo naklonuj repozitář a otevři složku `katalog-akci` v PhpStormu.
2. V terminálu v této složce spusť příkazy níže. První příkaz instaluje knihovny z Composeru.
3. Pro první spuštění:

```powershell
composer install
Copy-Item .env.example .env
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Otevři http://127.0.0.1:8000. Katalog je na `/events`, správa na `/admin/events`.
Při spuštění podruhé již nemusíš vytvářet .env ani generovat klíč. Stačí `php artisan serve`.

Požadavky: PHP 8.2 nebo novější kompatibilní s Laravel 12, Composer, PHP rozšíření
pdo_sqlite, sqlite3, mbstring, openssl, tokenizer, XML, ctype, fileinfo, DOM a další
vyžadovaná Composerem. Ověřit lze přes `php -v`, `php -m` a `composer check-platform-reqs`.
Pokud chybí SQLite, v souboru php.ini konfigurace používaného terminálem povol
`extension=pdo_sqlite` a `extension=sqlite3`.

Linux/macOS: místo Copy-Item použij `cp .env.example .env` a případně `touch database/database.sqlite`.

## Testovací data

Seeder vloží několik budoucích akcí, nepublikovaný koncept, minulou akci, příklady registrací i plně obsazenou akci.
Termíny vycházejí z data spuštění seederu. Všechny osoby a e-maily jsou ukázkové.
Při opakovaném spuštění seederu se stejné ukázkové názvy a místa neduplikují.

## Automatické testy

V druhém terminálu (server může běžet):

```powershell
php artisan config:clear
php artisan test
```

Testy používají samostatnou SQLite databázi v paměti, takže nesmažou běžná data.
Pokrývají neveřejné a minulé akce, duplicitu e-mailu, plnou kapacitu, platnost e-mailu,
CRUD akcí, validaci polí, oba filtry, zmenšení kapacity a mazání souvisejících registrací.

## Splnění zadání

- Event: title, location, starts_at, capacity, published
- Registration: event_id, name, email, registered_at
- Dvě migrace, vztah Event 1:N Registration a EventFactory + RegistrationFactory + DatabaseSeeder
- Resource controller a resource routy pro CRUD
- Veřejný katalog pouze publikovaných budoucích akcí, filtrovaný měsícem a místem
- Registrace z detailu, zobrazení zbývající kapacity
- Kontrola kapacity a unikátní dvojice event_id + email na serveru i unikátní databázový index
- Responzivní komponenta karty: resources/views/components/event-card.blade.php
- Automatické testy: tests/Feature

## MVC

- Model: app/Models/Event.php, Registration.php
- View: resources/views/events, resources/views/admin/events a resources/views/components
- Controller: app/Http/Controllers/EventController.php, RegistrationController.php
- Routy: routes/web.php
- CSS: public/css/style.css

## Odevzdání na GitHub

Vytvoř nový prázdný repozitář na GitHubu, například katalog-akci, a v terminálu spusť:

```powershell
git init
git add .
git commit -m "Complete Laravel event catalog"
git branch -M main
git remote add origin https://github.com/TVUJ-UCET/katalog-akci.git
git push -u origin main
```

Adresu uprav podle skutečného repozitáře. Učitel musí mít přístup. Odevzdej pouze odkaz.
Do repozitáře nepatří .env, vendor, skutečná databáze ani osobní údaje. .gitignore je připravený.
Pokud po instalaci vznikne composer.lock, zahrň ho do commitu.

## Poznámka k provozu

Správa akcí je záměrně bez přihlášení, protože zadání uživatelské účty nepožaduje.
Projekt je určen pro lokální školní demonstraci. Na veřejném serveru by bylo nutné chránit správu
přihlášením a oprávněními, vypnout debug režim a nastavit ochranu osobních údajů.
Veřejný GitHub repozitář obsahuje pouze zdrojový kód, nikoli spuštěnou veřejnou aplikaci.

Zadání zmiňuje školní automatickou kontrolu, jejíž konkrétní pravidla nebyla dodána.
Přiložené testy kontrolují uvedené požadavky samostatně.
