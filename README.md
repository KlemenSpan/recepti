# Spletni recepti

V WSL odpri mapo projekta. Za že pripravljeno namestitev zaženi `php artisan serve --port=8010` in odpri http://127.0.0.1:8010/recipes.

Za svežo namestitev s PHP 8.3 ali novejšim, razširitvijo pdo_sqlite in Composerjem uporabi

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve --port=8010
```

## Razlaga za zagovor

- Migraciji v database/migrations ustvarita categories in recipes. Primarni ključ categories.id je povezan s tujim ključem recipes.category_id. Več receptov lahko vsebuje isti category_id. Vsak recept mora imeti eno kategorijo.
- V app/Models ima Category metodo recipes() z zvezo hasMany, Recipe pa category() z zvezo belongsTo. Izraz $recipe->category->name vrne ime kategorije izbranega recepta.
- DatabaseSeeder s firstOrCreate poišče ali doda kategorijo in prek njene povezave doda recepte. Ponoven zagon ukaza php artisan db:seed na nespremenjenih podatkih ne podvoji primerov.
- V routes/web.php Route::resource za vsak kontroler določi sedem poti. Pregledaš jih z ukazom php artisan route:list.
- GET /recipes sproži index. Ta z with('category') vnaprej naloži kategorije in posreduje recepte pogledu resources/views/recipes/index.blade.php.
- GET /recipes/create prikaže obrazec. POST /recipes sproži preverjanje v RecipeRequest. Če npr. čas ni pozitivno celo število, se uporabnik vrne na obrazec s sporočilom. Sicer store shrani preverjene podatke in preusmeri na show.
- GET /recipes/1 prikaže recept z ID 1. Laravel na podlagi parametra poti sam poišče model. GET /recipes/1/edit odpre obrazec, PUT /recipes/1 sproži update, DELETE /recipes/1 pa destroy. Blade uporablja @csrf za zaščito obrazcev in @method za PUT in DELETE.
- CategoryController deluje podobno. Pred brisanjem z exists() preveri, ali ima kategorija recepte. Tudi baza s restrictOnDelete preprečuje brisanje uporabljene kategorije.

## Preizkus

Zaženi `php artisan test`. Testi uporabljajo ločeno pomnilniško bazo SQLite. Za prikaz dodaj kategorijo Zajtrki, vanjo shrani recept, ga uredi in poskusi izbrisati kategorijo. Nato recept premakni v drugo kategorijo in izbriši prazno kategorijo.
