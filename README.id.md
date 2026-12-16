# Eloquent Kompact

[![Tests](https://github.com/jund-fauz/eloquent-kompact/actions/workflows/tests.yml/badge.svg)](https://github.com/jund-fauz/eloquent-kompact/actions/workflows/tests.yml)
[![Latest Version](https://img.shields.io/packagist/v/jund-fauz/eloquent-kompact)](https://packagist.org/packages/jund-fauz/eloquent-kompact)
[![PHP Version](https://img.shields.io/packagist/dependency-v/jund-fauz/eloquent-kompact/php)](https://packagist.org/packages/jund-fauz/eloquent-kompact)
[![License](https://img.shields.io/packagist/l/jund-fauz/eloquent-kompact)](LICENSE)

[English](README.md) | Bahasa Indonesia

Kumpulan alat otomatisasi & helper untuk meningkatkan pengalaman dan kenyamanan development saat membangun aplikasi dengan Eloquent ORM dari Laravel.

```bash
composer require jund-fauz/eloquent-kompact
```

Membutuhkan PHP 8.3+, extension `bcmath` dan `mbstring`, dan Laravel 12 atau 13. Service provider didaftarkan lewat package discovery.

## Kenapa

Beri nama kolom sesuai [konvensi](#konvensi-penamaan-kolom), dan model membaca sisanya dari tabel saat runtime: daftar fillable, cast, dan relasi. Tidak ada yang di-generate ke file model, jadi tidak ada yang perlu diselaraskan setelah migration.

Sebelumnya, dengan model Eloquent biasa:

```php
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = ['customer_user_id', 'status_enum', 'weight_gram', 'paid_is', 'note'];

    protected $casts = [
        'status_enum' => OrderStatus::class,
        'weight_gram' => 'decimal:7',
        'paid_is' => 'boolean',
    ];

    public function customerUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_user_id');
    }
}
```

Sesudahnya, dengan tabel `orders` yang sama:

```php
use JundFauz\EloquentKompact\Model\KompactModel;

class Order extends KompactModel
{
    protected static bool $useSoftDelete = false;
}

$order->customerUser;           // belongsTo(User::class, 'customer_user_id')
$order->status_enum;            // App\Enums\OrderStatus
Order::create($request->only('customer_user_id', 'status_enum', 'weight_gram', 'paid_is', 'note'));
```

Lihat [AutoFillable](#autofillable), [AutoCast](#autocast) dan [AutoRelation](#autorelation) untuk detailnya, dan [IDE helper](#ide-helper) untuk autocomplete relasi dinamis.

- [Latar belakang](#latar-belakang)
- [Versi](#versi)
- [Konfigurasi](#konfigurasi)
- [Konvensi penamaan kolom](#konvensi-penamaan-kolom)
- [KompactModel](#kompactmodel)
- [IDE helper](#ide-helper)
- [Helper migration](#helper-migration)
- [RawQuery](#rawquery)
- [Str](#str)
- [Math](#math)
- [Regex](#regex)
- [Fungsi helper](#fungsi-helper)
- [Helper lain](#helper-lain)
- [Pengembangan dengan bantuan AI](#pengembangan-dengan-bantuan-ai)

## Latar belakang

Eloquent Kompact berawal dari boilerplate yang terus saya tulis ulang saat membangun ERP berbasis Laravel + Filament: daftar `$fillable`, array `$casts`, dan method `belongsTo()` yang sama di setiap model, ditambah repotnya menyelaraskan semuanya setiap kali migration mengubah kolom. Daripada menyalin kode itu ke setiap model baru, aturannya saya pindahkan ke satu tempat: [konvensi penamaan kolom](#konvensi-penamaan-kolom) (`*_user_id`, `*_enum`, `*_is`, `*_gram`, ...) yang dibaca model saat runtime.

Setelah itu cakupannya meluas melewati definisi model. ERP yang sama terus butuh pola query dan perbandingan yang sama, jadi package ini juga menyediakan:

- **`AdditionalQueries` di `KompactModel`**: membaca relasi bertingkat tanpa cek null (`getVia()`), perbandingan ketat setelah casting (`sameWith()`, `match()`), assignment bersyarat (`assign()`, `assignFromIf()`), beberapa cek sekaligus (`isAllOf()`, `isAll()`), `copyRelationsTo()`, dan lainnya.
- **`Builder` query yang diperluas**: `whereSameWith()`, `whereMorphType()`, dan `whereInRelation()`.
- **[`RawQuery`](#rawquery)**: builder fluent dan immutable untuk ekspresi SQL mentah yang berjalan di MySQL, MariaDB, PostgreSQL, dan SQLite.
- **[Helper pengecekan](#pengecekan)**: `is_not()`, `is_all()`, `is_any()` beserta variannya, yang menerima nama pengecekan, misalnya `is_all('null', $a, $b)`.

Keputusan desain:

- **Baca skema, tidak men-generate apa pun.** Kode hasil generate akan tertinggal setiap kali ada migration. Membaca tabel saat runtime (dengan [cache kolom](#cache-kolom)) membuat model dan database selalu selaras.
- **Konvensi dulu, tetap ada jalan keluar.** Token kustom, delimiter, dan column builder membuat sebuah project bisa menyesuaikan konvensi, bukan melawannya.
- **Rilis yang bisa diprediksi.** Semantic versioning sejak `1.0.0`, [panduan upgrade](UPGRADE.id.md) untuk rilis major, dan test yang berjalan di GitHub Actions.

Dipakai di: lapisan model dan query ERP produksi tempat library ini diekstrak, dan fondasi [Filament Kompact](https://github.com/jund-fauz/filament-kompact).

Cakupan: package ini hanya berisi tooling generik. Tidak ada aturan bisnis, data, atau kredensial dari project mana pun yang memakainya.

Linimasa (dari riwayat git): repository dibuat 2026-10-22, `1.0.0` dirilis 2026-11-09, `2.0.0` pada 2026-11-14. Lihat [CHANGELOG.md](CHANGELOG.md) untuk semua rilis.

## Versi

Package ini mengikuti [Semantic Versioning](https://semver.org) dan stabil sejak `1.0.0`. Breaking change memerlukan rilis major (`4.0.0`), fitur baru memerlukan rilis minor (`4.x.0`), dan perbaikan memerlukan rilis patch (`4.x.y`). Pasang dengan `^4.0`.

Upgrade dari versi major sebelumnya? Lihat [UPGRADE.id.md](UPGRADE.id.md).

Class dan method yang ditandai `@internal` atau `@experimental` tidak termasuk dalam janji ini dan bisa berubah di rilis mana pun. Meng-extend class atau meng-override method yang ditandai `@final` juga tidak termasuk dalam janji ini.

## Konfigurasi

Package ini jalan tanpa perlu mem-publish config-nya. Untuk mengubah default, publish config-nya:

```bash
php artisan vendor:publish --tag=eloquent-kompact-config
```

| Key | Default | Dipakai untuk |
|---|---|---|
| `path.model` | `App\Models` | Namespace tempat relasi dinamis dan `StaticH::getModel()` mencari model |
| `path.database_enum` | `App\Enums` | Namespace tempat `AutoCast` mencari enum |
| `path.math` | `App\Logic` | Namespace default class yang dibuat [`make:math`](#math) |
| `column.custom_tokens` | `[]` | Token kolom milikmu sendiri, lihat [Token kustom](#token-kustom) |
| `fillable.exclude_column_by.exact` | `['id']` | Nama kolom yang dikeluarkan dari daftar fillable dinamis |
| `fillable.exclude_column_by.contain` | `[]` | Potongan nama kolom: kolom yang mengandung salah satunya dikeluarkan dari daftar fillable dinamis |
| `fillable.exclude_column_by.prefix` | `[]` | Awalan nama kolom: kolom yang diawali salah satunya dikeluarkan dari daftar fillable dinamis |
| `fillable.exclude_column_by.postfix` | `[]` | Akhiran nama kolom: kolom yang diakhiri salah satunya dikeluarkan dari daftar fillable dinamis |
| `fillable.exclude_column_by.token` | `[]` | Nama token (`'relation'`, `'enum'`, nama token kustom, …) yang kolomnya dikeluarkan dari daftar fillable dinamis |
| `fillable.exclude_column_by.regex` | `[]` | Regex kolom yang dikeluarkan dari daftar fillable dinamis |
| `fillable.include_explicitly` | `[]` | Kolom yang selalu masuk daftar fillable dinamis pada model yang tabelnya punya kolom itu, walaupun dikeluarkan oleh `exclude_column_by` |
| `morph_model_use` | `''` | `'table'` atau `'model'` untuk mendaftarkan morph map dari model-model di `path.model`, lihat [Morph map](#morph-map) |
| `ide-helper.auto_generate` | `env('KOMPACT_IDE_HELPER', false)` | Menjalankan `make:ide-helper` setelah `php artisan migrate` di environment local |
| `decimal.default-precision` | `3` | Jumlah desimal [`Math`](#math) kalau class-nya tidak punya precision |

Namespace boleh ditulis dengan atau tanpa backslash di akhir (`App\Models` atau `App\Models\`).

> **Catatan:** config yang kamu publish digabung dengan default package **hanya pada key level teratas** (`mergeConfigFrom()` dari Laravel). Kalau kamu menyimpan key level teratas seperti `path`, simpan **semua** key di dalamnya, karena default package untuk key itu tidak diisi. Misalnya, config yang di-publish hanya dengan `'path' => ['model' => ...]` membuat `path.database_enum` kosong.

### Cache kolom

Kolom model dibaca dari database sekali lalu di-cache (file cache, ditambah memori untuk proses yang sedang berjalan). Kolom ini dipakai oleh daftar fillable dinamis, auto cast, dan relasi dinamis.

Cache dibersihkan otomatis setelah `php artisan migrate` (termasuk `migrate:fresh` dan `migrate:rollback`). Untuk membersihkannya manual, misalnya setelah mengubah schema tanpa migration:

```php
\JundFauz\EloquentKompact\Column\ColumnListing::flush();
\JundFauz\EloquentKompact\Model\ModelCache::flush();
```

`KompactModel::flushKompactCache()`, `KompactPivot::flushKompactCache()` dan `KompactUser::flushKompactCache()` mendelegasikan pembersihan ke `ModelCache::flush()`, yang menghapus cache di memori untuk semua model (termasuk model yang memakai `Kompact` atau trait satuan di atas parent class sendiri).

Proses yang berjalan lama (queue worker, Octane) menyimpan salinan di memori sampai di-restart, jadi jalankan `php artisan queue:restart` / `php artisan octane:reload` setelah migrate di production.

## Konvensi penamaan kolom

Sebagian besar otomatisasi membaca **tipe kolom dari namanya**: sebuah token di akhir nama kolom, setelah delimiter (`_`). Token selalu berupa akhiran, jadi token di bagian lain nama (`user_identity`, `created_at_backup`) atau tanpa delimiter (`paid`) tidak dihitung.

| Token | Konstanta | Contoh | Auto cast |
|---|---|---|---|
| `id` | `ColumnCreator::Relation` | `author_user_id` | – (dipakai relasi dinamis) |
| `enum` | `ColumnCreator::Enum` | `status_enum` | Class enum, lihat [AutoCast](#autocast) |
| `array` | `ColumnCreator::Array` | `tags_array` | `array` |
| `is` | `ColumnCreator::Boolean` | `active_is` | `boolean` |
| `gram` | `ColumnCreator::Gram` | `weight_gram` | `decimal:7` |
| `percentage` | `ColumnCreator::Percentage` | `tax_percentage` | `decimal:2` |
| `pcs` | `ColumnCreator::Pcs` | `stock_pcs` | – |
| `at` | `ColumnCreator::Timestamp` | `paid_at` | `datetime` |
| `time` | `ColumnCreator::Time` | `start_time` | – |
| `dropdown` | `ColumnCreator::Dropdown` | `size_dropdown` | – |
| `type` | `ColumnCreator::Type` | `commentable_type` | – (kolom morph type) |

`JundFauz\EloquentKompact\Column\ColumnCreator` membuat dan membaca nama-nama ini, jadi migration tidak perlu menulis token secara manual:

```php
use JundFauz\EloquentKompact\Column\ColumnCreator;

ColumnCreator::relation('author_user');                 // author_user_id
ColumnCreator::enum('status');                          // status_enum
ColumnCreator::quantity();                              // ['quantity_gram', 'quantity_pcs']

ColumnCreator::getPlainColumnName('author_user_id');    // Str: author_user
ColumnCreator::getColumnType('author_user_id');         // id
ColumnCreator::getColumnType('author_user_id', true);   // _id, dengan delimiter
ColumnCreator::castOf(ColumnCreator::Gram);             // decimal:7
ColumnCreator::tokens();                                // Builder\Collection berisi semua token, yang terpanjang lebih dulu
```

### Token kustom

Tambahkan token milikmu di `column.custom_tokens`, sebagai `nama => token` atau `nama => [token, cast]`:

```php
'column' => [
    'custom_tokens' => [
        'kg' => 'kg',
        'per_unit' => ['pu', 'decimal:3'],
    ],
],
```

```php
ColumnCreator::kg('weight');              // weight_kg
ColumnCreator::perUnit('price');          // price_pu
ColumnCreator::getColumnType('price_pu'); // pu
ColumnCreator::castOf('pu');              // decimal:3, jadi AutoCast meng-cast price_pu
ColumnCheck::isPerUnit('price_pu');       // true
```

Nama ditulis dalam snake case dan dipanggil dalam camel case. Token kustom dicek sebelum token bawaan, jadi nama atau token kustom yang juga ada di bawaan akan menang. Cache `ColumnCreator` dibangun ulang saat config berubah; cast sebuah model di-cache oleh `AutoCast` sampai `flushKompactCache()`, lihat [Cache kolom](#cache-kolom).

### Delimiter

Delimiter antara nama kolom dan token adalah `_`. Ubah sekali saja, sebelum model mana pun dipakai, misalnya di `register()` sebuah service provider:

```php
ColumnCreator::configureDelimiter('-');

ColumnCreator::relation('user');         // user-id
ColumnCreator::getColumnType('user-id'); // id
ColumnCreator::getDelimiter();           // -
```

Hanya token yang mendapat delimiter: namanya sendiri, termasuk prefix, tetap snake case, misalnya `Convert::modelToColumn(User::class, 'author')` → `author_user-id`.

### Column builder

Column builder adalah class per token yang static method-nya memberikan nama kolom, jadi nama kolom ditulis sekali dan bisa ditemukan oleh IDE: `Gram::netWeight()` → `net_weight_gram`. Generate dari kolom-kolom database-mu:

```bash
php artisan make:column-builder -o "App\Constant\Column"
```

Tanpa `-o` (`--output`), command akan menanyakan namespace-nya, di dalam `app/`. Command ini menulis satu class untuk setiap token kecuali `id` (`ArrayC`, `Boolean`, `Enum`, `Gram`, `Pcs`, …, dan satu per token kustom, misalnya `PerUnit`), dengan `@method` untuk setiap kolom token itu di database, serta class `Morph` dengan konstanta untuk setiap morph (kolom `*_type` beserta `*_id`-nya):

```php
namespace App\Constant\Column;

use JundFauz\EloquentKompact\Column\Builder\Concerns\ColumnBuilder;

/**
 * Generated by `php artisan kompact:column-builder`, run it again after changing the database.
 *
 * @method static string netWeight()
 */
class Gram extends ColumnBuilder {}

Gram::netWeight();         // net_weight_gram
Morph::sourceableId();     // sourceable_id
Morph::sourceableModel();  // sourceable_type
```

Token yang merupakan keyword PHP mendapat `C` di akhir nama class-nya, seperti `ArrayC`, dan `ColumnBuilder` membuangnya lagi untuk menemukan token. Setelah command ini pernah dijalankan, command ini berjalan lagi sendiri setelah setiap `php artisan migrate` di environment `local`, untuk setiap namespace yang berisi class hasil generate-nya (dicari dari docblock-nya di dalam `app/`). Command ini juga bisa dijalankan ulang manual: class yang di-generate-nya diperbarui ke kolom terbaru, dan konstanta yang di-rename di `Morph` (`public const string source = 'sourceable';`, lalu `Morph::sourceId()`) tetap dipertahankan. Class dengan nama yang sama yang tidak di-generate oleh command ini akan dilewati, kecuali diberi `--force`.

Command ini tidak membuat class untuk token `id`. Tulis sendiri dengan `Column\Builder\Concerns\RelationBuilder`, dengan daftar relasi di `$relation`: item tanpa key dipanggil dengan namanya sendiri, dan item dengan key dipanggil dengan key-nya. `RelationBuilder` juga menyertakan `'categorical'` (`categorical()` → `'categorical_id'`) dan `'viewed'` (`viewed()` → `'viewed_id'`) di dalam daftar default `private static` miliknya sendiri, jadi keduanya langsung tersedia di `RelationBuilder` maupun seluruh subclass-nya tanpa tertimpa saat subclass mendefinisikan `protected static array $relation = [...]`:

```php
use JundFauz\EloquentKompact\Column\Builder\Concerns\RelationBuilder;

class Relation extends RelationBuilder
{
    protected static array $relation = ['customer_user', 'author' => 'author_user'];
}

Relation::customer_user(); // customer_user_id
Relation::author();        // author_user_id
Relation::categorical();   // categorical_id (bawaan)
Relation::viewed();        // viewed_id (bawaan)
```

Nama method-nya persis item atau key yang ditulis, dan nama lain akan melempar `BadMethodCallException`.

`ColumnCheck` memberi tahu apakah sebuah kolom (nama atau definisi kolom dengan `name`) diakhiri sebuah token. Hanya token terakhir yang dihitung:

```php
use JundFauz\EloquentKompact\Column\ColumnCheck;

ColumnCheck::isRelation('author_user_id'); // true
ColumnCheck::isEnum($table->string('status_enum')); // true
ColumnCheck::isRelation('user_identity'); // false
ColumnCheck::isRelation('user_id_enum'); // false, ini kolom enum
```

## KompactModel

Extend `JundFauz\EloquentKompact\Model\KompactModel` alih-alih `Model` milik Eloquent untuk mendapatkan semua trait di bawah sekaligus. `KompactUser` melakukan hal yang sama untuk model user, di atas `Illuminate\Foundation\Auth\User` milik Laravel. Keduanya hanya memakai trait `Kompact`, yang juga bisa dipakai model dengan parent class lain; model seperti itu harus mengisi `$collectionClass` dan `$builder` sendiri untuk mendapatkan [`Model\Collection`](#helper-lain) dan [`Model\Builder`](#builder). `KompactUser` bersifat abstract. `KompactPivot` melakukan hal yang sama untuk model pivot, dengan `AdditionalQueries`, `AutoFillable`, `AutoRelation`, `StaticH`, `Validation` dan soft delete.

```php
use JundFauz\EloquentKompact\Model\KompactModel;

class Post extends KompactModel
{
    // Soft delete aktif secara default
    protected static bool $useSoftDelete = false;
}

class User extends KompactUser
{
    //
}
```

Dengan `$useSoftDelete = false`, `delete()` menghapus baris, jadi tabel tidak butuh kolom `deleted_at`.

Setiap trait juga bisa dipakai sendiri-sendiri di model.

Hasil query model memakai [`Model\Collection`](#helper-lain), kecuali model punya `#[CollectedBy]` atau `$collectionClass` sendiri. Query memakai [`Model\Builder`](#builder), kecuali model punya `#[UseEloquentBuilder]` atau `$builder` sendiri.

### AutoFillable

`getFillable()` mengembalikan semua kolom tabel, digabung dengan `$fillable` milik model. Tidak perlu lagi menyelaraskan array `$fillable` dengan migration. Yang dikeluarkan adalah kolom timestamp (`ColumnCreator::Timestamp`, misalnya `paid_at`) dan kolom dari `fillable.exclude_column_by`:

```php
'fillable' => [
    'exclude_column_by' => [
        'exact' => ['id', 'remember_token'],
        'contain' => ['password'],                // password, password_hash, old_password, …
        'prefix' => ['internal_'],                // internal_note, internal_code, …
        'postfix' => ['_hash'],                   // password_hash, token_hash, …
        'token' => ['relation'],                  // semua kolom yang berakhiran _id
        'regex' => [Regex::create('secret_')->startsWith()],
    ],
],
```

`fillable.include_explicitly` berisi kolom yang fillable di setiap model yang tabelnya punya kolom itu, walaupun dikeluarkan oleh `exclude_column_by` atau aturan timestamp, misalnya `'prefix' => ['shrinkage']` dengan `'include_explicitly' => ['shrinkage_threshold_percentage']`. Kolom di daftar ini yang tidak ada di sebuah tabel tidak ditambahkan ke model itu.

Key `exclude_column_by` yang tidak ada berarti tidak ada yang dikeluarkan untuk key itu, jadi config yang di-publish sebelum `1.0.0`, dengan `excluded_columns_by_regex`, hanya mengeluarkan kolom timestamp: `id` menjadi fillable. Ganti nama key itu di sana.

Model yang juga harus mengisi kolom timestamp-nya cukup mengatur:

```php
protected static bool $includeTimestampColumn = true;
```

> **Catatan:** ini termasuk kolom seperti `password` dan `remember_token` di `KompactUser`. Tambahkan kolom yang tidak boleh di-mass assign ke `fillable.exclude_column_by`, dan jangan pernah memberikan input yang belum difilter ke `create()` atau `fill()`.

### Validasi

`Model::rules($record = null)` mengembalikan aturan validasi untuk setiap kolom fillable, jadi kolom tidak perlu dideklarasikan untuk mendapatkannya. Kolom dengan token mendapat aturan default:

| Token | Aturan default |
|---|---|
| `id` | `integer` |
| `gram` | `numeric`, `min:0.001`, `max:` `gramMaxRule()` (`99999.9999999`), `decimal:0,3` |
| `pcs` | `integer`, `min:0`, `max:` `pcsMaxRule()` (`4294967295`) |
| `percentage` | `numeric`, `min:0`, `max:100` |
| `is` | `boolean` |

Kolom dengan `string` dan tanpa `max` juga mendapat `max:255`.

Tambahkan aturan di `defineRules()`, sebuah instance method, di model dan di parent class mana pun. Semua `defineRules()` dalam hierarki digabung, tanpa memanggil `parent::`: model lebih dulu, lalu parent-nya, lalu default. Sebuah aturan hanya ditambahkan kalau layer yang lebih spesifik belum punya aturan dengan nama yang sama, jadi `max:15` dari model menang atas `max:255` dari default, sementara aturan lainnya saling menambah:

```php
use Illuminate\Database\Eloquent\Model;

abstract class BaseModel extends KompactModel
{
    protected function defineRules(?Model $record = null): array
    {
        return [
            'name' => ['string', 'min:3'],
            'phone' => ['nullable', 'string', static::uniqueRule('phone', $record)],
        ];
    }
}

class Customer extends BaseModel
{
    protected static function pcsMaxRule(): int
    {
        return 1_000;
    }

    protected function defineRules(?Model $record = null): array
    {
        return [
            'name' => 'required|string|max:50',
            'password' => ['required', 'confirmed'],
        ];
    }
}

Customer::rules($customer);
// ['name' => ['required', 'string', 'max:50', 'min:3'], 'phone' => [..., Unique], 'password' => [...], ...]
```

Aturan dari parent class hanya diterapkan ke kolom-kolom model, jadi `phone` dikeluarkan dari model yang tidak punya kolom `phone`. Aturan yang dideklarasikan oleh model itu sendiri selalu diterapkan, termasuk untuk field yang bukan kolom, seperti `password`. `uniqueRule($column, $record)` adalah `Rule::unique()` pada tabel model, dengan mengabaikan `$record`. Untuk mengubah default, override `defaultRules($column, $record)`, `gramMaxRule()` atau `pcsMaxRule()`.

Aturan sebuah kolom, di `defineRules()` atau `defaultRules()`, juga bisa dibangun dengan `JundFauz\EloquentKompact\Column\Validation`:

```php
use JundFauz\EloquentKompact\Column\Validation as Rules;

protected function defineRules(?Model $record = null): array
{
    return [
        'price' => Rules::init()->numeric()->min(0)->max(1_000)->decimal(0, 2), // ['numeric', 'min:0', 'max:1000', 'decimal:0,2']
        'code' => Rules::init()->regex(Regex::create('[A-Z]+')->exact()),       // ['regex:/^[A-Z]+$/']
        'email' => Rules::init()->required()->unique('email', Customer::class, $record), // ['required', Unique]
    ];
}
```

Isinya `required()`, `integer()`, `numeric()`, `boolean()`, `array()`, `min($number)`, `max($number)`, `digits($digits)`, `digitsBetween($from, $until)`, `decimal($min = null, $max = null)`, `regex($regex)` dan `unique($column = null, $model = null, $record = null)`, dan `build()` mengembalikan aturannya sebagai array. `unique()` dengan kolom dan model adalah `uniqueRule($column, $record)` dari model itu; tanpa salah satunya, yang ditambahkan adalah aturan `'unique'` polos. Setiap method mengembalikan instance baru, jadi satu base bisa dipakai ulang. `decimal()` butuh setidaknya satu argumen, atau akan melempar `BadMethodCallException`. `min()` dan `max()` menerima satu angka (string numerik juga), `digits()` satu `int` dan `digitsBetween()` dua `int`, misalnya `digitsBetween(4, 6)` → `'digits_between:4,6'`; `regex()` menerima satu string atau `Regex`. Argumen lain melempar `InvalidArgumentException`.

### AutoCast

`getCasts()` menambahkan cast untuk setiap kolom tabel dengan token yang punya cast (lihat [tabel di atas](#konvensi-penamaan-kolom)). Cast yang dideklarasikan di model menang atas cast otomatis.

Kolom `_enum` di-cast ke enum `{nama tabel tunggal dalam PascalCase}{kolom tanpa token dalam PascalCase}` di dalam `path.database_enum`, atau ke `string` kalau enum itu tidak ada:

```php
// orders.status_enum → App\Enums\OrderStatus
```

### AutoRelation

Relasi diselesaikan dari nama relasi dan kolom-kolomnya, tanpa mendeklarasikan method:

| Relasi | Diselesaikan sebagai | Syarat |
|---|---|---|
| `$post->authorUser` | `belongsTo(User::class, 'author_user_id')` | ada model `User`; nama dicoba sebagai `AuthorUser`, lalu `User` |
| `$user->profile` | `hasOne(Profile::class, 'user_id')` | `profiles.user_id` (dan tidak ada kolom `users.profile_id`) |
| `$user->posts` | `hasMany(Post::class, 'user_id')` | `posts.user_id` |
| `$user->authorPosts` | `hasMany(Post::class, 'author_user_id')` | `posts.author_user_id` |
| `$post->comments` | `morphMany(Comment::class, 'commentable')` | tidak ada `comments.post_id`, `Comment` punya satu public method yang mengembalikan `MorphTo` dan kolom `commentable_type` |
| `$post->tags` | `belongsToMany(Tag::class, 'post_tag', 'post_id', 'tag_id')` | tidak ada `tags.post_id` atau morph di `Tag`, dan tabel pivot `post_tag` ada dengan kolom `post_id` dan `tag_id` |
| `$post->tags` | `belongsToMany(Tag::class, PostTagConnector::class, 'post_id', 'tag_id')` | ada subclass `KompactPivot` di `path.model` dengan `protected static array $pivotBetween = [Post::class, Tag::class];` yang tabelnya punya kolom `post_id` dan `tag_id` |

Selain `[Post::class, Tag::class]`, `KompactPivot::$pivotBetween` juga menerima foreign key kustom (atau stem-nya) serta alias endpoint — yang diekspos lewat `KompactPivot::pivotEndpoints()` — dalam bentuk `[foreignKeyOrStem => Model::class]`, `[foreignKeyOrStem => [Model::class, 'alias']]`, atau `['alias' => [Model::class, foreignKeyOrStem]]`:

```php
class CastingConnector extends KompactPivot
{
    protected static array $pivotBetween = [
        'casting_id' => ParentLedger::class,
        'target_sub_id' => [ParentLedger::class, 'sub'],
    ];
}

$pivot->casting;                  // belongsTo(ParentLedger::class, 'casting_id') pada pivot
$pivot->sub;                      // belongsTo(ParentLedger::class, 'target_sub_id') lewat alias
$pivot->targetSub;                // belongsTo(ParentLedger::class, 'target_sub_id') lewat stem kolom
$ledger->castingConnectors;       // hasMany(CastingConnector::class, 'casting_id') (atau hasOne tunggal)
$ledger->subCastingConnectors;    // hasMany(CastingConnector::class, 'target_sub_id')
$ledger->subs;                    // belongsToMany(ParentLedger::class, CastingConnector::class, 'casting_id', 'target_sub_id')
```

Semua relasi pivot yang dipetakan ini juga didukung di `php artisan make:ide-helper`.

Nama tunggal atau jamak tanpa kolom atau morph yang cocok akan melempar `BadMethodCallException`. Relasi yang dideklarasikan sebagai method selalu menang. Relasi dinamis menghormati `Model::preventLazyLoading()` dan bisa di-eager load (`Post::with('authorUser')`).

Saat diatur pada model yang memakai soft delete, relasi dinamis yang menunjuk ke model tersebut (`belongsTo`, `hasOne`, `hasMany`, `morphMany` dan `belongsToMany`) otomatis menerapkan `withTrashed()`:

```php
protected static bool $includeSoftDeletedData = true;
```

Untuk mendapatkan autocomplete relasi-relasi ini, lihat [IDE helper](#ide-helper).

### Morph map

Atur `morph_model_use` untuk menyimpan alias pendek di kolom `*_type` relasi morph, alih-alih nama class lengkap. Package lalu mendaftarkan `Relation::enforceMorphMap()` milik Laravel dengan setiap model yang langsung berada di `path.model` (bukan di subdirektorinya), tanpa class abstract dan class yang bukan model:

| `morph_model_use` | Alias | Contoh |
|---|---|---|
| `'table'` | Tabel model | `blog_posts` → `App\Models\BlogPost` |
| `'model'` | Nama class tanpa namespace | `BlogPost` → `App\Models\BlogPost` |

Nilai lain akan melempar `Exception`, begitu juga `path.model` yang tidak punya direktori. Map ini di-enforce, jadi model di luar `path.model` yang dipakai di relasi morph akan melempar `ClassMorphViolationException` dari Laravel; tambahkan dengan `Relation::morphMap()` di service provider. Baris yang tersimpan sebelumnya tetap berisi nama class lengkap di kolom `*_type`: baris itu tetap bisa dimuat, tapi `whereMorphType()` dan `isMorphModelSame()` mencari alias-nya, jadi perbarui baris-baris itu saat mengaktifkan map.

### AdditionalQueries

```php
// Salin baris relasi ke model lain, hanya dengan kolom yang diberikan
$order->copyRelationsTo($newOrder, ['items' => ['product_id', 'qty_pcs']]);

// Apakah atribut morph type menunjuk ke class tersebut, memakai morph alias-nya kalau ada
$comment->isMorphModelSame('commentable', Post::class); // true

// Atribut pertama yang tidak null
$user->getOr('nickname', 'name');

// Sebuah atribut, atau default kalau null; dengan cast hanya untuk pembacaan ini, yang juga dipakai untuk meng-cast default
$order->grep('note', '-');
$order->grep('qty', 0, 'integer');

// Beberapa atribut, sesuai urutan yang diberikan (yang tidak ada bernilai null)
$user->getMany('name', 'email'); // ['Ana', 'ana@example.com']

// Atribut dari relasi bersarang tanpa cek null, dengan relasi diberikan sebagai class model
$comment->getVia('name', Post::class, User::class);                // $comment->post?->user?->name
$comment->getVia(['name', 'email'], Post::class, User::class);    // [$comment->post?->user?->name, $comment->post?->user?->email]
$comment->getVia('name', ['latest' => Post::class]);               // $comment->latestPost?->name

// Model terkait dari relasi bersarang, tanpa kolom
$comment->getRelVia(Post::class, User::class);                     // $comment->post?->user

// Nilai default untuk getOr(), getMany(), getVia() dan getRelVia() saat hasilnya (atau elemen getMany() / getVia()) null; mengembalikan clone
$user->withDefault('-')->getOr('nickname', 'name');
$user->withDefault('-')->getMany('name', 'nickname');
$comment->withDefault('-')->getVia('name', Post::class, User::class);
$comment->withDefault('-')->getVia(['name', 'email'], Post::class, User::class);
$comment->withDefault(new User)->getRelVia(Post::class, User::class);

// [kolom => nilai] untuk kolom yang diberikan, setelah casting (yang tidak ada bernilai null)
$user->compact('name', 'email'); // ['name' => 'Ana', 'email' => 'ana@example.com']
$user->compact('name', ['mail' => 'email']); // ['name' => 'Ana', 'mail' => 'ana@example.com'], juga compact('name', mail: 'email')
$user->compactId(); // ['user_id' => 1]
$user->compactId('author'); // ['author_id' => 1], atau langsung berikan kolom relasi seperti 'author_id'

// update() dengan beberapa array digabung, key yang belakangan menang
$order->updateMany($data, $order->compact('note'), ['status' => 'paid']);

// Menambah atau mengurangi kolom berdasarkan nilai truthy yang sesuai dari model lain atau array (array kolom bersarang diratakan)
$order->incrementFrom($delta, 'qty', ['price', 'bonus']);
$order->decrementFrom(['qty' => 2, 'bonus' => 1], 'qty', 'bonus');

// Mengisi atribut, tanpa menyimpan; berikan cek (atau array cek, lihat isAllOf()) untuk mengisi secara bersyarat
$order->assign('status', 'paid');
$order->assign(['status' => 'paid', 'note' => '-']);
$order->assign('note', '-', 'blank');
$order->assign(['note' => '-', 'status' => 'new'], 'blank');
$order->assign('status', 'paid', ['dirty', 'in' => 'draft,pending']);
$order->assignFrom($otherOrder, 'tenant_id', 'branch_id');
$order->assignFromIf('blank', $otherOrder, 'tenant_id', 'branch_id');

// Apakah atribut blank, filled atau null
$order->isBlank('note');
$order->isFilled('note');
$order->isNull('note');
$order->isNotNull('note');

// Perbandingan ketat atribut, setelah casting
$user->sameWith('role', 'admin');
$user->sameWith('role', ['admin', 'editor']);                      // cocok dengan salah satu item (kecuali kolomnya sendiri berupa array)
$user->not('same_with', 'role', 'admin');
$order->sameWith('qty', '5', 'integer');                           // dengan cast lain, hanya untuk perbandingan ini
$user->sameWithOther($otherUser, 'tenant_id', 'branch_id');        // semua kolom sama
$user->sameWithOther($otherUser, 'tenant_id', 'branch_id', 'or');  // setidaknya satu kolom sama
! $user->sameWithOther($otherUser, 'tenant_id', 'branch_id', 'or');// semua kolom berbeda
! $user->sameWithOther($otherUser, 'tenant_id', 'branch_id');      // setidaknya satu kolom berbeda
$user->match(['role' => ['admin', 'editor'], 'active_is' => true]);

// Beberapa cek pada satu kolom: method bool milik model ('blank' untuk isBlank(), 'dirty' untuk isDirty()),
// kalau tidak ada, fungsi bool yang dijalankan pada atributnya ('numeric', 'in', …). Parameter tambahan lewat named argument
$order->isAllOf('note', 'dirty', 'blank');      // semua cek bernilai true
$order->isAnyOf('note', 'null', 'numeric');     // setidaknya satu cek bernilai true
$order->isAnyOf('status', in: 'paid,sent');     // in($order->status, 'paid,sent')
$user->isAllOf(['role' => 'admin'], 'match');   // argumen pertama diteruskan ke method yang tidak menerima kolom
$order->matchAll(isDirty: 'status', filled: 'status'); // semua cek bernama bernilai true
$order->any(isClean: 'note', isDirty: 'status');       // setidaknya satu cek bernama bernilai true
$order->if('blank', 'note');                    // $order->isBlank('note')
$order->not('null', 'note');                    // ! $order->isNull('note')
$order->isAll('dirty', 'status', 'note');      // satu cek, true untuk semua kolom
$order->isAny('null', ['status', 'note']);     // satu cek, true untuk setidaknya satu kolom
$order->isAllNot('was_changed', 'status', 'note'); // satu cek, false untuk semua kolom
$order->isAnyNot('filled', 'status', 'note');   // satu cek, false untuk setidaknya satu kolom

// id dari baris acak, atau null kalau tidak ada
Order::randomId();
Order::randomId('status', 'paid'); // argumen untuk where()

// Array asosiatif [key => value] dari tabel (default key 'id')
Order::options('number');          // [1 => 'ORD-001', ...]
Order::options('number', 'code');  // ['A1' => 'ORD-001', ...]
```

`isBlank()` memakai `blank()` dari Laravel, jadi `null`, string kosong (juga `'   '`) dan array kosong dihitung blank, sedangkan `0`, `'0'` dan `false` tidak. `isFilled()` memakai `filled()`, kebalikannya.

`match()` dan `sameWithOther()` mengembalikan `false` kalau tidak ada kondisi atau kolom yang diberikan. Kolom terakhir `sameWithOther()` bisa diganti kata logika: `'and'` atau `'all'` (default) untuk semua kolom, `'or'` atau `'any'` untuk setidaknya satu, jadi kolom yang namanya sama dengan salah satunya tidak bisa jadi kolom terakhir. Object seperti tanggal Carbon dari kolom `datetime` dibandingkan berdasarkan identitas, jadi dua model tidak pernah punya tanggal yang sama. Nilai array cocok kalau atributnya sama dengan salah satu item-nya, kecuali atributnya sendiri berupa array.

`sameWith()` menerima cast Laravel sebagai argumen ketiga (`'integer'`, `'decimal:2'`, `'string'`, class enum, …), yang dipakai menggantikan cast kolom hanya untuk perbandingan itu, dan juga diterapkan ke nilainya dengan [`cast_as()`](#helper-lain); cast model tetap seperti semula. Tanpa cast, nilainya dibandingkan apa adanya. Accessor kolom tetap menang atasnya, dan cast tanggal tetap menghasilkan object yang dibandingkan berdasarkan identitas.

`isAll()` dan `isAny()` menjalankan satu cek pada beberapa kolom, array bersarang di-flatten, seperti [`is_all()`](#pengecekan); tanpa kolom `isAll()` bernilai `true` dan `isAny()` bernilai `false`. `isAllNot()` dan `isAnyNot()` adalah kebalikannya, seperti `is_all('not_…')` dan `is_any('not_…')`: tanpa kolom `isAllNot()` bernilai `true` dan `isAnyNot()` bernilai `false`.

`isAllOf()`, `isAnyOf()`, `if()` dan `not()` mencari method model lebih dulu (`$what`, lalu `is_$what`, dalam camel case) dan hanya memakainya kalau method itu mengembalikan `bool`; kalau tidak, dipakai fungsi bool, seperti [`is_not()`](#pengecekan). Method tanpa return type native tetap dihitung kalau docblock-nya menyebut `@return bool`, dan begitulah `isDirty()` dan `isClean()` dari Eloquent ditemukan. Catatan: kalau docblock dibuang (`opcache.save_comments=0`), method itu tidak ditemukan lagi dan cek-nya beralih ke fungsi, atau melempar `BadMethodCallException`. Parameter tambahan hanya lewat named argument, jadi satu cek tidak bisa dipakai dua kali dalam satu panggilan. Cek yang tidak dikenal melempar `BadMethodCallException` saat dijalankan.

`matchAll()` dan `any()` menjalankan beberapa cek pada model tanpa argumen kolom bersama. Named argument berisi nama cek dan parameternya, misalnya `matchAll(isDirty: 'status', filled: 'status')`; argumen posisional adalah cek tanpa parameter, misalnya `matchAll('isDirty')`. Tanpa cek, `matchAll()` bernilai `true` dan `any()` bernilai `false`.

`updateMany()` hanya menerima array dan mengabaikan yang kosong. Kalau salah satunya berupa list, method ini tidak mengubah apa pun dan mengembalikan `false` tanpa error, jadi cek hasilnya kalau datanya bisa berupa list. Seperti `update()`, method ini hanya mengisi kolom fillable dan mengembalikan `false` pada model yang belum disimpan.

`randomId()` membaca kolom `id`, jadi tidak bisa dipakai pada model dengan primary key lain.

### Builder

`KompactModel`, `KompactUser` dan `KompactPivot` memakai `JundFauz\EloquentKompact\Model\Builder`, yang meng-extend `Builder` milik Eloquent:

```php
// where() pada beberapa kolom, dengan nilai diambil dari model lain atau array
Order::whereSameWith($otherOrder, 'tenant_id', 'branch_id')->get();

// where() pada kolom morph type, memakai morph alias class-nya kalau ada
Comment::whereMorphType('commentable', Post::class)->get(); // where commentable_type = 'App\Models\Post'
Comment::whereMorphTypeNot('commentable', Post::class)->get(); // where not commentable_type = 'App\Models\Post'

// whereHas() dengan whereIn() pada kolom relasi
Order::whereInRelation('items', 'status', ['paid', 'sent'])->get();

// Builder\Collection alih-alih Collection milik Laravel
Order::pluck('status');

// Gabungkan array asosiatif tak kosong dan update record yang cocok (mengembalikan false jika kosong atau ada list)
Order::where('status', 'pending')->updateMany($data, ['status' => 'paid']);

// Array asosiatif [primaryKey => columnToShow] dari query
Order::where('status', 'paid')->options('number');          // [1 => 'ORD-001', ...]
Order::where('status', 'paid')->options('number', 'code');  // ['A1' => 'ORD-001', ...]
```

> **Catatan:** model yang hanya memakai trait harus mengisi `protected static string $builder = Builder::class;` sendiri, begitu juga model terkait saat method ini dipanggil pada relasi. Tanpa itu **tidak ada error**: Laravel membaca pemanggilannya sebagai dynamic where, jadi `whereSameWith($other, 'id')` menjadi `where same_with = ...`.

Seperti scope, method-method ini mengelompokkan kondisi sebelumnya kalau ada `or` di dalamnya, jadi `Order::where('a', 1)->orWhere('b', 1)->whereMorphType(...)` menghasilkan `where (a = ? or b = ?) and ...`. Kelompok itu berisi semua kondisi sebelumnya, dan `orWhere()` sesudahnya tidak dikelompokkan, jadi tetap pakai closure untuk mengelompokkan kondisi sendiri.

`whereInRelation()` memakai kolom apa adanya, jadi pada relasi `belongsToMany`, kolom yang juga ada di tabel pivot harus ditulis dengan tabelnya (`'tags.id'`), atau query gagal dengan error kolom ambigu. List nilai yang kosong tidak menemukan apa pun.

Method-method ini bukan scope, jadi scope dengan nama yang sama di model tidak pernah dipanggil, `hasNamedScope()` mengembalikan `false` untuknya, dan method ini tidak bisa diberikan ke `scopes()`.

`EloquentKompactServiceProvider` juga mendaftarkan tiga macro pada `Illuminate\Database\Eloquent\Builder` bawaan Eloquent, jadi ketiganya tersedia di semua model Eloquent (bukan hanya `KompactModel`) dan memproses baris satu model demi satu model agar model event dan observer tetap terpanggil:

Gunakan `safeCreate()` untuk menambahkan banyak baris sekaligus sambil tetap menjalankan event Eloquent dan observer untuk setiap model. Setiap baris dibuat lewat method `create()` Eloquent, bukan bulk insert langsung.

```php
// chunkById($chunkSize) + $model->update($attributes), mengembalikan jumlah model yang di-update
Order::where('status', 'draft')->safeUpdate(['status' => 'cancelled']);
Order::where('status', 'draft')->safeUpdate(['status' => 'cancelled'], chunkSize: 500);

// chunkById($chunkSize) + $model->delete(), mengembalikan jumlah model yang dihapus
Order::where('status', 'cancelled')->safeDelete();

// $builder->create($row) untuk setiap baris, mengembalikan array<int, Model>
Stock::safeCreate([
    ['name' => 'Emas', 'quantity_gram' => 0],
    ['name' => 'Perak', 'quantity_gram' => 0],
]);
```

`safeUpdate()` dan `safeDelete()` memecah query berdasarkan primary key (`chunkById()`, default `200`) dan hanya menambah hitungan yang dikembalikan saat `$model->update()` atau `$model->delete()` bernilai truthy (jadi baris yang dibatalkan oleh observer yang mengembalikan `false` tidak ikut dihitung). Karena `safeCreate()` berjalan sebagai macro di `Eloquent\Builder` dan bukan method `Relation`, memanggil `$post->comments()->safeCreate($rows)` tidak mengisi foreign key relasinya — tetap gunakan `$post->comments()->createMany($rows)` bawaan Eloquent pada relasi.

### StaticH

```php
Post::tableName();             // posts
Post::morphClass();            // App\Models\Post, atau alias-nya di Relation::morphMap(), tanpa membuat model
BlogPost::baseName();          // BlogPost

// Nama relasi model
BlogPost::singular();          // blogPost
BlogPost::plural();            // blogPosts
BlogPost::singular('latest');  // latestBlogPost
BlogPost::plural('latest');    // latestBlogPosts
BlogPost::pluralTo(User::class, 'roles'); // blogPosts.users.roles
BlogPost::pluralRelationTo(User::class); // blogPosts.user
BlogPost::singularFrom(User::class);     // users.blogPost
BlogPost::pluralFrom(User::class);       // user.blogPosts

// Kolom foreign key model
BlogPost::foreign();           // blog_post_id
BlogPost::foreign('from');     // from_blog_post_id

// Kolom beserta tabelnya, untuk join atau chain RawQuery
User::foreignFrom(BlogPost::class);           // "blog_posts"."user_id"
User::foreignFrom(BlogPost::class, 'author'); // "blog_posts"."author_user_id"
BlogPost::qualify('title');                   // "blog_posts"."title"
BlogPost::qualifyMany('id', ['title', 'qty']); // Satu RawQuery per kolom sesuai urutan
BlogPost::qualify('qty')->zeroIfNull()->sum()->as('total'); // SUM(COALESCE("blog_posts"."qty", 0)) AS total
Stock::qualifyTo('carat', Carat::class);      // "stocks"."carats"."carat"

User::leftJoin('blog_posts', 'users.id', '=', User::foreignFrom(BlogPost::class));

// Path yang diawali model ini, untuk dipakai di model lain yang punya relasi ke model ini
User::relationTo('roles');                // user.roles
User::relationTo(BlogPost::class);        // user.blogPost
User::columnTo('name', 'roles');          // user.roles.name
User::columnTo('title', BlogPost::class); // user.blogPost.title
User::relationTo(['latest' => BlogPost::class]); // user.latestBlogPost
User::pluralTo(BlogPost::class, 'comments'); // users.blogPosts.comments

Order::with(User::relationTo('roles'));   // order → user → roles
User::withColumns('id', 'name');          // user:id,name (eager load dibatasi ke kolom)
User::withColumnsTo(['id', 'title'], BlogPost::class); // user.blogPost:id,title

// Di migration: model dari tabel yang sedang dibuat, atau null
Post::getModel($table);        // App\Models\Post
```

`singular()`, `plural()`, `foreign()`, `relationTo()` dan `columnTo()` memakai nama class tempat method dipanggil, jadi subclass memberikan namanya sendiri, dan morph alias tidak dipakai. `pluralTo()` memulai path dengan model tempat method dipanggil, lalu membuat setiap class model yang diberikan menjadi jamak; string lainnya tetap apa adanya. Untuk kompatibilitas, class pemanggil yang diberikan sebagai argumen pertama tidak akan digandakan. `pluralFrom()` memakai nama tunggal untuk setiap model yang diberikan dan mengakhiri path dengan nama jamak model pemanggil. `pluralRelationTo()` hanya membuat model pemanggil menjadi jamak dan mempertahankan class model yang diberikan sebagai tunggal; `singularFrom()` membuat class model yang diberikan menjadi jamak dan mengakhiri path dengan nama tunggal model pemanggil. Method-method ini tidak membaca database, jadi aman dipakai di migration. `foreign()` selalu diakhiri `_id`, bahkan untuk model dengan primary key lain, berbeda dengan `getForeignKey()` milik Eloquent. Dalam path, class menjadi nama tunggal dan string lain dipakai apa adanya, jadi tulis relasi jamak sebagai string (`'roles'`). Relasi dengan prefix ditulis sebagai `[prefix => class model]`, lihat [`Convert`](#helper-migration).

`foreignFrom()`, `qualify()`, dan `qualifyTo()` mengembalikan [`RawQuery`](#rawquery) yang sudah di-quote oleh grammar koneksi model, beserta table prefix-nya, jadi tetap benar di join dan sepanjang chain. `qualify()` memakai `$table` model ini; `qualifyTo()` memulai dari tabel model ini lalu menambahkan tabel setiap model yang diberikan sebelum kolom. Method-method ini membuat model, tanpa membaca database. Kolom kosong menghasilkan SQL yang tidak valid. `pluck()` mencari property dengan tanda kutip di namanya dan gagal, jadi tulis kolomnya sebagai string di sana: `pluck('blog_posts.title')`.

### ViewedId

Disertakan di `Kompact` (`KompactModel` dan `KompactUser`). Mengatur bagaimana [`$table->viewedId()`](#helper-migration) membangun kolom generated ID tampilan untuk tabel model tersebut:

```php
class Order extends KompactModel
{
    public static function getPrefixId(): string|array|null
    {
        return 'ORD'; // atau ["'retail'" => "'RTL'", "'wholesale'" => "'WHL'"] untuk RawQuery::switchCase()
    }

    public static function getSourceColumnNameForViewedId(): string
    {
        return 'id';
    }
}
```

`getPrefixId()` mengembalikan `null` secara default (tanpa prefix), string (`'ORD'` → `'ORD-1'`), atau array yang memetakan nilai enum ke prefix (ekspresi `CASE` pada `$enumColumn`). `getSourceColumnNameForViewedId()` mengembalikan `'id'` secara default.

### Kolom real

Bagian dari `AdditionalQueries` (jadi tersedia di `Kompact`, `KompactModel` dan `KompactUser`). Helper untuk model yang memasangkan kolom nominal dengan kolom `real_*`:

```php
// [kolom => nilai] dari atribut real_*, menghapus prefix 'real_' dari key, atau memetakan [sourceColumn => targetKey]
$item->customCompact('real_qty_gram', ['real_weight_gram' => 'net_gram']);
// ['qty_gram' => $item->real_qty_gram, 'net_gram' => $item->real_weight_gram]

// Menyalin $item->{$col} ke $item->{"real_$col"} tanpa menyimpan
$item->assignSelfToReal('qty_gram', 'qty_pcs');

// Menyalin $item->{$col} ke $item->{"real_$col"} hanya saat $item->{$col} memenuhi condition (seperti assignFromIf()), tanpa menyimpan
$item->assignSelfToRealIf('filled', 'qty_gram', 'qty_pcs');
```

## IDE helper

Relasi dinamis bukan method, jadi IDE tidak bisa melihatnya. Generate file helper:

```bash
php artisan make:ide-helper
```

Command ini menulis `_ide_helper_kompact.php` (`@property-read` dan `@method` untuk setiap relasi dinamis dari model yang langsung berada di `path.model` dan memakai `AutoRelation`, beserta stub dan mixin untuk helper [`Schema\Blueprint`](#schemablueprint) dan macro safe bulk [`Builder`](#builder)). Mixin relasi dinamis didaftarkan di `ide.json` untuk Laravel Idea. Mixin blueprint dan builder langsung diekspos oleh stub yang dihasilkan agar tidak terdaftar dua kali. Setiap mixin adalah class berawalan `_EK_` di dalam `EloquentKompact\IdeHelper`, misalnya `EloquentKompact\IdeHelper\App\Models\_EK_User` untuk `App\Models\User`, jadi tidak pernah muncul sebagai class `User` kedua. Entri `classMixins` lain di `ide.json` tetap dipertahankan.

Untuk relasi plural, `@property-read` memakai collection yang dikembalikan oleh `newCollection()` pada model terkait. Misalnya, jika `Comment` mewarisi `KompactModel`, `$post->comments` menyediakan method `Model\Collection` seperti `firstAndCompact()` dan `$post->comments->first()` bertipe `Comment|null`.

Kalau model terkait memakai builder-nya sendiri, seperti [`Model\Builder`](#builder) pada `KompactModel`, `@method` relasinya juga mengembalikan builder itu, jadi method-method-nya disarankan setelah `$post->comments()`.

Atur `KOMPACT_IDE_HELPER=true` di `.env` untuk menjalankannya otomatis setelah setiap `php artisan migrate` di environment `local`. Kemungkinan besar kamu ingin menambahkan `_ide_helper_kompact.php` ke `.gitignore`.

## Helper migration

### Schema\Blueprint

`EloquentKompactServiceProvider` secara otomatis melakukan binding `Illuminate\Database\Schema\Blueprint` milik Laravel ke `JundFauz\EloquentKompact\Schema\Blueprint`, sehingga `Schema::create('orders', function (Blueprint $table) { ... })` langsung menerima `JundFauz\EloquentKompact\Schema\Blueprint` tanpa perlu mengubah import `Blueprint`. (Kalau aplikasimu melakukan binding subclass `Blueprint` kustom sendiri, buat subclass itu meng-extend `JundFauz\EloquentKompact\Schema\Blueprint`.)

Jalankan `php artisan make:ide-helper` untuk membuat autocomplete PhpStorm dan Laravel Idea bagi helper blueprint dan pemanggilan plural yang didukung di callback schema.

| Method | Membuat |
|---|---|
| `stringCastsEnum($column, $defaultValue = null)` | `string("{$column}_enum")`, menerapkan `default()` saat `$defaultValue !== null` (membuka `BackedEnum`) |
| `stringCastsArray($column)` | `string("{$column}_array")` |
| `gram($column, $total = 12, $places = 7)` | `decimal("{$column}_gram", $total, $places)` |
| `pcs($column, $big = false)` | `unsignedInteger("{$column}_pcs")`, atau `unsignedBigInteger()` saat `$big` bernilai `true` |
| `quantity($config = null, $gramTotalDigit = 12, $bigPcs = false)` | `[gram('quantity', $gramTotalDigit), pcs('quantity', $bigPcs)]`, menerapkan `Config::apply()` saat `$config` diberikan |
| `percentage($column, $canBeNegative = false, $total = 6, $places = 2)` | `decimal("{$column}_percentage", $total, $places)`, `unsigned()` kecuali `$canBeNegative` bernilai `true` |
| `createForeignId($model, $customName = null, $config = null)` | `foreignId(...)` (memakai `$customName` dengan akhiran `_id` dipastikan satu kali, atau `{singular_table}_id`), menerapkan `Config::applies()` saat `$config` diberikan, lalu `constrained($tableName)` |
| `completeTimestampColumns()` | `timestamps()` + `softDeletes()` |
| `createTimestamp($columnName, $config = null)` | `timestamp("{$columnName}_at")`, menerapkan callable atau payload `Config::applies()` saat `$config` diberikan |
| `booleanCol($columnName)` | `boolean("{$columnName}_is")` |
| `viewedId($minus = null, $columnName = null, $enumColumn = null)` | Kolom generated `string` (`viewed_id` secara default) dari model tabel tersebut ([`ViewedId::getPrefixId()` dan `getSourceColumnNameForViewedId()`](#viewedid)): `virtualAs` saat sumbernya `'id'`, `storedAs` selain itu; prefix string menambahkan awalan `"{$prefix}-"`, prefix array membangun `CASE` pada `$enumColumn` (`type_enum` secara default), `$minus` mengurangi nilai kolom sumber |

Setiap pemanggilan method jamak yang bentuk tunggalnya ada di `Blueprint` (atau sebagai macro) memanggil method tunggalnya untuk setiap item — meneruskan key string array sebagai argumen kedua — lalu menerapkan `$config` lewat `Config::apply()`, dan mengembalikan array berisi definisi yang dibuat (`booleans()` dipetakan ke `booleanCol()` → `*_is`, dan `times()` menambahkan akhiran `_time` → `*_time`):

```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->viewedId();
    $table->createForeignIds(['from_stock' => Stock::class, Stock::class], ['from_stock_id' => 'nullable']);
    $table->strings(['name', 'code'], ['code' => 'nullable']);
    $table->stringCastsEnum('status', OrderStatus::Draft);
    $table->grams(['initial', 'final']);
    $table->quantity(['all' => ['default' => 0]]);
    $table->booleans(['active']); // active_is
    $table->times(['shift']);     // shift_time
    $table->completeTimestampColumns();
});
```

### Config::apply()

`Config::apply()` menerapkan column modifier ke banyak kolom sekaligus. Key payload-nya, dengan urutan ini:

- `all`: semua kolom;
- nama kolom (nama persis atau nama polos tanpa token tipe kolomnya, misalnya `quantity` untuk `quantity_gram` dan `quantity_pcs`): semua kolom yang cocok (bila nama persis dan nama polos sama-sama diberikan, modifier-nya digabungkan);
- regex: semua kolom yang cocok;
- `rest`: semua kolom yang tidak cocok dengan nama kolom atau regex mana pun.

Payload adalah nama modifier, list modifier, atau `[modifier => argumen]`:

```php
use JundFauz\EloquentKompact\Column\Config;
use JundFauz\EloquentKompact\Column\ColumnCreator;
use function JundFauz\EloquentKompact\Array\merge;

Schema::create('posts', function (Blueprint $table) {
    $table->id();

    Config::apply([
        $table->string('title'),
        $table->string(ColumnCreator::enum('status')),
        $table->foreignId(ColumnCreator::relation('author_user')),
        $table->text('body'),
    ], merge(
        ['title' => ['unique', 'comment' => 'Shown in the list']],
        ['/_id$/' => ['index']],
        ['rest' => 'nullable'],
    ));
});
```

Konstanta `JundFauz\EloquentKompact\Column\ALL_NULLABLE` adalah `['all' => 'nullable']` yang siap pakai.

### Convert

`Convert` mengubah nama dan nilai dari satu bentuk ke bentuk lain:

```php
use JundFauz\EloquentKompact\Column\Convert;

Convert::modelToColumn(User::class);                  // user_id
Convert::modelToColumn(User::class, 'author');        // author_user_id
Convert::modelToRelation(User::class);                // user
Convert::modelToRelation(BlogPost::class, true, true); // blog_posts
Convert::modelToRelation(['latest' => BlogPost::class]); // latestBlogPost
Convert::modelToRelation(['latest' => BlogPost::class], true, true); // latest_blog_posts
Convert::booleanToString('active_is');                // ['Not active', 'Active'], diterjemahkan
Convert::dayToSecond(1);                              // 86400
Convert::hourToSecond(1);                             // 3600
Convert::numberToLetter(1);                           // 'A' (27 => 'AA'; melempar exception jika <= 0)
```

Prefix hanya ditulis sebagai array dengan satu key, yaitu prefix-nya, dan satu nilai, yaitu class model. Bentuk lain akan melempar `InvalidArgumentException`.

## RawQuery

`JundFauz\EloquentKompact\Query\RawQuery` membangun ekspresi SQL mentah (untuk `selectRaw`, `whereRaw`, `orderByRaw`, dll.) dengan chain fluent, kompatibel dengan MySQL, MariaDB, PostgreSQL & SQLite.

Mulai dengan `create()`, rangkai operasinya sesuai urutan baca, lalu panggil `build()` untuk mendapatkan string SQL-nya.

```php
use JundFauz\EloquentKompact\Query\RawQuery;

RawQuery::create('price')->zeroIfNull()->sum()->as('total_price')->build();
// SUM(COALESCE(price, 0)) AS total_price
```

### Pemakaian di Laravel

`build()` tidak wajib saat memberikan `RawQuery` ke method raw Laravel (`selectRaw`, `whereRaw`, `orWhereRaw`, `havingRaw`, `groupByRaw`, `orderByRaw`, `DB::raw`). `RawQuery` adalah query `Expression`, jadi Laravel mengubahnya menjadi SQL saat meng-compile query. `havingRaw()` memakainya sebagai string, yang menghasilkan SQL yang sama karena `RawQuery` juga `Stringable`:

```php
Order::selectRaw(RawQuery::create('price')->zeroIfNull()->sum()->as('total_price'))->first();
```

Method yang biasanya menerima nama kolom atau tabel (`select`, `orderBy`, `groupBy`, `DB::table`, `from`, …) juga memakainya sebagai SQL mentah, jadi tidak di-quote dan tidak mendapat table prefix koneksi:

```php
DB::table(RawQuery::create('(SELECT customer, SUM(price) AS total FROM orders GROUP BY customer) AS t'))->get();
// select * from (SELECT customer, SUM(price) AS total FROM orders GROUP BY customer) AS t
```

Panggil `build()` saat kamu butuh SQL-nya sebagai `string` sungguhan, misalnya untuk disimpan, dibandingkan, atau diberikan ke parameter bertipe `string` dari file dengan `declare(strict_types=1)`.

### Cara kerja chain

Ekspresi yang diberikan ke `create()` menjadi **subjek**. Setiap method dalam chain membungkus atau memperluas subjek saat ini, dan hasilnya menjadi subjek baru:

```php
use JundFauz\EloquentKompact\Query\Operator;

RawQuery::create('stock')             // stock
    ->compare('0', Operator::MoreThan) // stock > 0
    ->if(RawQuery::string('available'), RawQuery::string('empty'))
    ->as('status')
    ->build();
// CASE WHEN stock > 0 THEN 'available' ELSE 'empty' END AS status
```

Method dengan beberapa operand (`plus`, `minus`, `multiply`, `divide`, `concat`, `isZeroOrNull`) memakai subjek sebagai operand pertama. Kalau `create()` dipanggil tanpa ekspresi, operand-nya dipakai apa adanya:

```php
RawQuery::create('price')->plus('tax', 'shipping')->build(); // price + tax + shipping
RawQuery::create()->plus('tax', 'shipping')->build();        // tax + shipping
```

Gabungkan kondisi dengan `and()` dan `or()`. Argumen kedua opsional membungkus kedua sisi dengan tanda kurung saat prioritas SQL perlu dibuat eksplisit:

```php
RawQuery::create('a = 1')->and('b = 2')->or('c = 3')->build();
// a = 1 AND b = 2 OR c = 3

RawQuery::create('a = 1')->and('b = 2', true)->or('c = 3', true)->build();
// ((a = 1) AND (b = 2)) OR (c = 3)
```

Gunakan `alter()` dan `addConstraint()` untuk menyusun ekspresi `ALTER TABLE ... ADD CONSTRAINT ... CHECK (...)`:

```php
RawQuery::create('users')
    ->alter()
    ->addConstraint('users_age_check', RawQuery::create('age')->compare('18', Operator::MoreThanOrSame))
    ->build();
// ALTER TABLE users ADD CONSTRAINT users_age_check CHECK (age >= 18)
```

Method ini memasukkan nama tabel, nama constraint, dan kondisi string apa adanya. Hanya berikan SQL tepercaya, dan pastikan database mendukung sintaks DDL yang dihasilkan.

Setiap method dalam chain mengembalikan `RawQuery` **baru** dan tidak mengubah yang asli, jadi satu base bisa dipakai ulang:

```php
$price = RawQuery::create('price')->zeroIfNull();

$price->sum()->build(); // SUM(COALESCE(price, 0))
$price->max()->build(); // MAX(COALESCE(price, 0))
$price->build();        // COALESCE(price, 0)
```

### Nesting

Setiap argumen yang menerima ekspresi bisa diisi `string` atau `RawQuery` lain. `RawQuery` itu `Stringable`, jadi builder bersarang tidak perlu `build()`:

```php
RawQuery::create('price')
    ->multiply('qty')
    ->plus(RawQuery::create('shipping')->zeroIfNull())
    ->build();
// price * qty + COALESCE(shipping, 0)
```

Operator tidak menambahkan tanda kurung sendiri. Pakai `wrap()` kalau urutan operasi penting:

```php
RawQuery::create('price')->plus('tax')->wrap()->multiply('qty')->build();
// (price + tax) * qty
```

### Binding

`compare()` memakai `?` sebagai sisi kanan default-nya, jadi bisa dipakai dengan query binding:

```php
Order::whereRaw(
    RawQuery::create('total')->compare(operator: Operator::MoreThanOrSame),
    [100_000]
)->get();
// WHERE total >= ?
```

### Method chain

Di tabel ini, `x` adalah subjek saat ini.

| Method | Hasil |
| --- | --- |
| `zeroIfNull()` | `COALESCE(x, 0)` |
| `replaceIfNull(...$values)` | `COALESCE(x, value, ...)`; memakai nilai pertama yang tidak null |
| `nullIfSameWith($other)` | `NULLIF(x, other)`; menghasilkan `NULL` jika kedua ekspresi sama. Ini menggantikan perilaku lama `replaceIfNull()` yang memakai `NULLIF()`; sekarang `replaceIfNull()` memakai `COALESCE()` |
| `isNull()` | `x IS NULL` |
| `isNotNull()` | `x IS NOT NULL` |
| `isZeroOrNull(...$columns)` | `x = 0 OR x IS NULL OR a = 0 OR a IS NULL ...` |
| `and($condition)` | `x AND condition`; rangkai lagi untuk kondisi tambahan |
| `wrap()` | `(x)` |
| `sum()` / `max()` / `count()` | `SUM(x)` / `MAX(x)` / `COUNT(x)` |
| `plus(...$columns)` | `x + a + b` |
| `minus(...$columns)` | `x - a - b` |
| `multiply(...$columns)` | `x * a * b` |
| `divide(...$columns)` | `x * 1.0 / NULLIF(a, 0) / NULLIF(b, 0)` |
| `if($trueValue, $falseValue)` | `CASE WHEN x THEN trueValue ELSE falseValue END` |
| `switchCase([$when => $then], $default)` | `CASE x WHEN when THEN then ... ELSE default END` |
| `concat(...$values)` | `CONCAT_WS('', x, a, b)` |
| `cast($type)` | `CAST(x AS type)` |
| `as($alias)` | `x AS alias` |
| `dateAfter($count, $interval = Interval::Day)` | MySQL, PostgreSQL: `x + INTERVAL 'count' DAY`<br>SQLite: `datetime(x, 'count days')` |
| `diff($other, $interval = Interval::Day)` | MySQL: `TIMESTAMPDIFF(DAY, other, x)`<br>PostgreSQL: `EXTRACT(DAY FROM (x - other))`<br>SQLite: `(strftime('%s', x) - strftime('%s', other)) / 86400` |
| `compare($other = '?', $operator = Operator::SameWith)` | `x = other`; gunakan `Operator::In` untuk membuat `x IN (values)` |
| `where($column, $operator = Operator::SameWith, $other = '?')` | `x WHERE column = other`; gunakan `Operator::In` untuk membuat `x WHERE column IN (values)` |
| `in($values)` | `x IN (values)`, misalnya list atau subquery |
| `limit($count)` | `x LIMIT count` |
| `asStr()` | [`Str`](#str) yang diawali SQL-nya, misalnya untuk melanjutkan dengan method `Str` |
| `build()` | Mengembalikan string SQL |

`divide()` mengalikan dengan `1.0` untuk menghindari pembagian integer dan mengubah pembagi nol menjadi `NULL` alih-alih error. `diff()` saat ini hanya mendukung `Interval::Day`.

### Helper statis

`now()`, `string()` dan `queryConcat()` mengembalikan `string` biasa, untuk dipakai sebagai operand atau sebagai ekspresi awal `create()`. `rowNumber()`, `relations()`, `flexibleCase()`, `select()`, `recursive()` dan `recursiveUnion()` mengembalikan `RawQuery`, jadi chain bisa dilanjutkan (panggil `build()` untuk `string`).

| Helper | Hasil |
| --- | --- |
| `RawQuery::now()` | `NOW()`; SQLite: `CURRENT_TIMESTAMP` |
| `RawQuery::string($value)` | String literal yang di-escape, misalnya `'available'`. Tanpa argumen: `''` |
| `RawQuery::queryConcat(...$expressions)` | Ekspresi digabung dengan spasi |
| `RawQuery::rowNumber($overWhat = '')` | `ROW_NUMBER() OVER(...)`, dengan konten klausa window opsional seperti `ORDER BY created_at` |
| `RawQuery::relations($column, $model)` | Kolom dengan tabel yang dinamai dari satu model, misalnya `relations('name', BlogPost::class)` → `blog_posts.name`; `['latest' => Post::class]` menghasilkan `latest_posts`, dan kolom kosong hanya menghasilkan tabelnya. Tidak di-quote, tidak mendapat table prefix dan tidak membaca `$table` model; pakai [`qualify()`](#statich) untuk itu |
| `RawQuery::select($columns, $table)` | `SELECT a, b FROM table`; kolom dan tabel dapat berupa string atau array, dengan array asosiatif untuk memetakan nama ke alias |
| `$query->join($table)->on($condition)` | Menambahkan klausa `JOIN table ON condition` |
| `$query->innerJoin($table)->on($condition)` | Menambahkan klausa `INNER JOIN table ON condition` secara eksplisit |
| `$query->then($column)` | Menambahkan ekspresi kolom, dipisahkan dengan koma |
| `RawQuery::recursive($name, $table, $columns, $where, $joinOn, $select = '*', $isUnionAll = true)` | CTE rekursif pada tabel yang mereferensikan dirinya sendiri: `WITH RECURSIVE name AS (SELECT columns FROM table WHERE where UNION ALL SELECT table.columns FROM table JOIN name ON joinOn) SELECT select FROM name`, dalam beberapa baris |
| `RawQuery::recursiveUnion($name, $anchor, $recursive, $select = '*', $isUnionAll = true)` | `WITH RECURSIVE name AS (anchor UNION ALL recursive) SELECT select FROM name`, dalam beberapa baris, untuk dua query apa pun |
| `RawQuery::flexibleCase($conditions, $default)` | `CASE WHEN a THEN ? ... END` untuk list, atau `CASE WHEN a THEN value ... END` untuk `[$when => $then]` |

```php
RawQuery::flexibleCase(['paid_at IS NULL' => "'unpaid'"], "'paid'")->as('status')->build();
// CASE WHEN paid_at IS NULL THEN 'unpaid' ELSE 'paid' END AS status (dalam beberapa baris)

RawQuery::create('id')->in(RawQuery::select('user_id', 'posts')->where('published_is'))->build();
// id IN (SELECT user_id FROM posts WHERE published_is = ?)

RawQuery::select(['u.id' => 'user_id', 'u.name'], ['users' => 'u'])
    ->innerJoin('posts')
    ->on(RawQuery::create('u.id')->compare('posts.user_id'))
    ->build();
// SELECT u.id AS user_id, u.name FROM users AS u INNER JOIN posts ON u.id = posts.user_id

RawQuery::create('id')->then(RawQuery::create('name')->as('user_name'))->build();
// id, name AS user_name

RawQuery::recursive(
    'tree',
    'subs',
    columns: 'id',
    where: ['parent_type' => '?', RawQuery::create('parent_id')->in('?, ?')],
    joinOn: ['parent_type' => '?', 'parent_id' => 'tree.id'],
)->build();
// WITH RECURSIVE tree AS (
//   SELECT id FROM subs WHERE parent_type = ? AND parent_id IN (?, ?)
//   UNION ALL
//   SELECT subs.id FROM subs JOIN tree ON subs.parent_type = ? AND subs.parent_id = tree.id
// ) SELECT * FROM tree (dalam beberapa baris)

RawQuery::recursive('up', 'subs', ['parent_type', 'parent_id'], ['id' => '?'], ['id' => 'up.parent_id'], 'parent_id AS root')
    ->where('parent_type')
    ->limit(1)
    ->build();
// … SELECT parent_id AS root FROM up WHERE parent_type = ? LIMIT 1

RawQuery::recursiveUnion('n', 'SELECT 1 AS x', 'SELECT x + 1 FROM n WHERE x < 5', 'x')->build();
// WITH RECURSIVE n AS (SELECT 1 AS x UNION ALL SELECT x + 1 FROM n WHERE x < 5) SELECT x FROM n (dalam beberapa baris)
```

Di `$where` dan `$joinOn`, key string menghasilkan `key = value` dan item list dipakai apa adanya; semuanya digabung dengan `AND`. Nilainya adalah SQL, jadi berikan `'?'` dan isi nilainya lewat binding, dengan urutan anchor, join, query luar. `recursive()` memberi prefix tabel pada `$columns` dan key `$joinOn` di langkah rekursif, kecuali sudah ada `.`-nya. `$columns` dipakai di kedua langkah, jadi pakai `recursiveUnion()` kalau langkah-langkahnya butuh kolom berbeda (depth atau path) atau CTE-nya tidak punya tabel. Setiap kolom mengambil tipenya dari query anchor, jadi `CAST` di sana kalau query rekursif menghasilkan nilai yang lebih lebar. `WITH RECURSIVE` berjalan di MySQL 8+, MariaDB 10.2.2+, PostgreSQL dan SQLite 3.8.3+.

Konstanta: `RawQuery::CHAR` dan `RawQuery::NULL`, misalnya `->cast(RawQuery::CHAR)`.

Enum yang dipakai method di atas (namespace `JundFauz\EloquentKompact\Query`):

- `Operator`: `SameWith` (`=`), `NotSameWith` (`!=`), `MoreThan` (`>`), `LessThan` (`<`), `MoreThanOrSame` (`>=`), `LessThanOrSame` (`<=`)
- `Interval`: `Second`, `Minute`, `Hour`, `Day`, `Month`, `Year`

### Contoh lain

```php
use JundFauz\EloquentKompact\Query\Interval;

// Gunakan nilai pertama yang tidak null
RawQuery::create('nickname')->replaceIfNull(RawQuery::string('Guest'))->build();
// COALESCE(nickname, 'Guest')

// Sisa hari sampai jatuh tempo
RawQuery::create('due_date')->diff(RawQuery::now())->as('days_left')->build();
// MySQL:      TIMESTAMPDIFF(DAY, NOW(), due_date) AS days_left
// PostgreSQL: EXTRACT(DAY FROM (due_date - NOW())) AS days_left
// SQLite:     (strftime('%s', due_date) - strftime('%s', CURRENT_TIMESTAMP)) / 86400 AS days_left

// Tanggal kedaluwarsa 30 hari setelah dibuat
RawQuery::create('created_at')->dateAfter(30)->as('expired_at')->build();
// MySQL, PostgreSQL: created_at + INTERVAL '30' DAY AS expired_at
// SQLite:            datetime(created_at, '30 days') AS expired_at

// Rasio terbayar, aman dari pembagian dengan nol
RawQuery::create('paid')->sum()->divide(RawQuery::create('total')->sum())->as('paid_ratio')->build();
// SUM(paid) * 1.0 / NULLIF(SUM(total), 0) AS paid_ratio
```

### Catatan

- Argumen dimasukkan ke SQL apa adanya. Jangan pernah memberikan input user secara langsung: pakai binding (`?`) atau `RawQuery::string()`.
- `now()`, `dateAfter()` dan `diff()` menghasilkan SQL khusus driver untuk MySQL, MariaDB, PostgreSQL dan SQLite. Di driver lain, misalnya SQL Server, `now()` dan `dateAfter()` menghasilkan SQL MySQL (`NOW()`, `INTERVAL`), dan `diff()` melempar `RuntimeException`. Driver dibaca dari koneksi default, jadi method-method ini butuh app yang sudah di-boot (bukan di data provider PHPUnit), dan model di koneksi lain mendapat SQL dari koneksi default.
- Di SQLite, `diff()` membuang pecahan detik, `datetime()` selalu menghasilkan `YYYY-MM-DD HH:MM:SS`, juga untuk kolom date, dan `CURRENT_TIMESTAMP` dalam UTC, sedangkan `NOW()` di MySQL memakai zona waktu session.

## Str

`JundFauz\EloquentKompact\Builder\Str` meng-extend `Stringable` milik Laravel, jadi semua [fluent string method](https://laravel.com/docs/strings#fluent-strings) tersedia, ditambah:

| Method | Hasil |
|---|---|
| `Str::of($value = '', $isMutable = false)` | `Str` baru, lihat [mutable](#str-mutable) |
| `replaceByRegex($pattern, $replace)` | `preg_replace()` pada nilainya |
| `removeByRegex($pattern)` | `preg_replace()` dengan `''` |
| `removeStart($search)` / `removeEnd($search)` | `$search` dihapus hanya di awal / akhir |
| `join($delimiter, ...$strings)` | Nilai dan string-string digabung dengan `$delimiter` |
| `add(...$strings)` / `concat(...$strings)` | String-string ditambahkan di belakang tanpa delimiter |
| `addAtStart(...$strings)` | String-string ditambahkan di depan tanpa delimiter |
| `addWord(...$words)` / `addWordAtStart(...$words)` | Kata-kata ditambahkan di belakang / depan dengan spasi, yang kosong dilewati |
| `addIf($condition, $string)` / `addWordIf($condition, $word)` | `add()` / `addWord()` hanya kalau `$condition` bernilai `true` |
| `newLine($count = 1)` | `$count` baris baru (`"\n"`) ditambahkan di belakang |
| `newLineIfNotEmpty($count = 1)` | `newLine()`, kecuali nilainya kosong |
| `addAtNewLine($string, $lineCount = 1)` | `$string` ditambahkan setelah `$lineCount` baris baru |
| `addNamespace(...$namespaces)` | Namespace ditambahkan di belakang dengan `\`, backslash di tiap bagian di-trim |
| `addNamespaceAtStart(...$namespaces)` | Namespace ditambahkan di depan dengan `\`, backslash di tiap bagian di-trim |
| `addPath(...$paths)` / `addPathAtStart(...$paths)` | Path ditambahkan di belakang / depan dengan satu `/`, yang kosong dilewati; slash di awal dan akhir path keseluruhan dipertahankan |
| `appPath()` | `app_path()` Laravel dari nilainya, misalnya `Models` → `{app_path}/Models` |
| `emptyIfFalse($condition)` | Nilainya, atau `''` kalau `$condition` falsy |
| `relation()` | Nilainya dengan token relasi, misalnya `user_id` |
| `addConstant($constant)` / `addConstantAtStart($class)` | `Class::Constant`, dengan nilainya sebagai class / konstanta |
| `isDefined()` | `defined()` PHP dari nilainya, misalnya `Str::of('Relation')->addConstantAtStart(ColumnCreator::class)->isDefined()` |
| `isNumeric()` | `is_numeric()` PHP dari nilainya, misalnya `Str::of('123')->isNumeric()` |
| `asRawQuery()` | [`RawQuery`](#rawquery) yang diawali nilainya |
| `asRegex()` | [`Regex`](#regex) yang diawali nilainya, misalnya `Str::of('_id')->asRegex()->endsWith()` → `/_id$/` |
| `sameWith($value)` / `notSameWith($value)` | `===` / `!==` ketat, `Stringable` Laravel dibandingkan berdasarkan nilainya |
| `sameWithOneOf(...$values)` | `===` ketat dengan salah satu nilai, array bersarang diratakan, `Stringable` Laravel dibandingkan berdasarkan nilainya; `false` tanpa nilai |

Method yang menerima beberapa string, kata, namespace atau path juga menerima array-nya, yang akan diratakan: `Str::of('a')->add(['b', ['c']])` → `abc`.

`Str` bisa di-extend: `of()` dan semua method di atas, kecuali `asRawQuery()` dan `asRegex()`, mengembalikan instance subclass.

```php
use JundFauz\EloquentKompact\Builder\Str;

Str::of('App/blog_post/')->removeByRegex('/^app\//i')->trim('/')->plural()->pascal()->toString(); // BlogPosts
Str::of('User')->addNamespaceAtStart('App', 'Models')->toString(); // App\Models\User
Str::of('App')->addNamespace('Models', 'User')->toString();        // App\Models\User
Str::of('Models')->addPath('User.php')->appPath()->toString();     // {app_path}/Models/User.php
Str::of('app/Models/app')->removeStart('app/')->toString();       // Models/app
Str::of('a')->sameWith(Str::of('a'));                              // true
Str::of('draft')->sameWithOneOf('draft', 'published');             // true
```

Berbeda dengan `Stringable::replace()`, yang argumen ketiganya soal case sensitivity, regex selalu lewat `replaceByRegex()` / `removeByRegex()`.

### Str mutable

`Str` bersifat immutable: setiap method mengembalikan `Str` baru. `Str::of($value, true)` memberikan yang mutable, di mana method-method di atas dan method Laravel yang mengembalikan string (`upper()`, `trim()`, `append()`, `replace()`, `finish()`, …) mengubah `Str` itu sendiri lalu mengembalikannya:

```php
$sql = Str::of('SELECT *', true);

if ($table) {
    $sql->addWord('FROM', $table);   // tidak perlu meng-assign hasilnya
}
$sql->upper()->finish(';');

$sql->value(); // SELECT * FROM POSTS;
```

Method Laravel yang mengembalikan hal lain (`explode()`, `length()`, `contains()`, …) serta `when()` / `unless()` tidak berubah.

## Math

`JundFauz\EloquentKompact\Math\Math` menghitung dan membandingkan angka dengan bcmath, untuk `int`, `float` dan string numerik, misalnya cast decimal seperti `'2.50'`. Float, eksponen seperti `'1E5'` dan angka yang diapit spasi dibaca sebagai angka. Desimal setelah precision dipotong:

```php
use JundFauz\EloquentKompact\Math\Math;

Math::plus(0.1, 0.2);               // '0.300'
Math::divide('10', '3');            // '3.333'
Math::higherThan('2.50', '2.00');   // true
Math::equalTo('2.50', 2.5);         // true
Math::higherThan('0.0005', '0');    // false, dipotong di 3 desimal
Math::sum('1.9999', '1.9999', '1.9999'); // '5.999', dipotong hanya pada hasil akhirnya
Math::product('0.005', '0.5', '1000');   // '2.500'
```

| Method | Hasil |
|---|---|
| `plus($a, $b)` / `minus($a, $b)` / `multiply($a, $b)` / `divide($a, $b)` | `$a + $b` / `$a - $b` / `$a * $b` / `$a / $b` sebagai string numerik dengan jumlah desimal sebanyak precision |
| `higherThan($a, $b)` / `lowerThan($a, $b)` / `equalTo($a, $b)` | `$a > $b` / `$a < $b` / `$a == $b` sebagai angka |
| `higherThanOrEqualTo($a, $b)` / `lowerThanOrEqualTo($a, $b)` | `$a >= $b` / `$a <= $b` sebagai angka |
| `sum(...$numbers)` / `diff(...$numbers)` / `product(...$numbers)` / `quotient(...$numbers)` | Angka sebanyak apa pun (array bersarang diratakan) dijumlahkan / dikurangkan / dikalikan / dibagi dari angka pertama sebagai string numerik dengan jumlah desimal sebanyak precision, dipotong hanya pada hasil akhirnya; `'0'` tanpa angka |

Setiap method kecuali `sum()`, `diff()`, `product()` dan `quotient()` menerima tepat dua angka. Method melempar `InvalidArgumentException` untuk jumlah argumen lain, nilai yang bukan `float`, `int` atau string numerik, atau precision negatif, `DivisionByZeroError` untuk `divide()` atau `quotient()` dengan nol, dan `BadMethodCallException` untuk method lain.

Precision-nya adalah `$precision` milik class, atau config `decimal.default-precision` (`3`) kalau bernilai `null`. Untuk precision lain, extend `Math`:

```php
namespace App\Logic;

use JundFauz\EloquentKompact\Math\Math;

class Money extends Math
{
    protected static ?int $precision = 2;
}

Money::plus('1.555', '1');          // '2.55'
Money::higherThan('0.005', '0');    // false
```

`php artisan make:math` membuat class seperti itu beserta docblock `@method` untuk autocomplete:

```bash
php artisan make:math --class=Money --precision=2 --output=App\\Logic
```

| Opsi | Default |
|---|---|
| `--class` / `-c` | Ditanyakan kalau tidak diberikan |
| `--precision` / `-p` | Ditanyakan kalau tidak diberikan, lalu config `decimal.default-precision` |
| `--output` / `-o` | Ditanyakan kalau tidak diberikan, dengan config `path.math` (`App\Logic`) sebagai jawaban default |

File yang sudah ada dibiarkan dan command berhenti. Class bernama `Math` meng-extend `Math` milik package yang di-import sebagai `BaseMath`.

## Regex

`JundFauz\EloquentKompact\Regex\Regex` membangun pattern `preg_*`. Class ini `Stringable`, jadi bisa langsung diberikan ke `preg_match()`:

```php
use JundFauz\EloquentKompact\Regex\Quantifier;
use JundFauz\EloquentKompact\Regex\Regex;

Regex::create('id')->exact();         // /^id$/
Regex::create()->startsWith('app');   // /^app/
Regex::create()->endsWith('_at');     // /_at$/
Regex::create()->contain(Quantifier::oneOrMore, Regex::create()->range('a', 'z')); // /[a-z]+/
```

| Method | Menambahkan |
|---|---|
| `create($pattern = '')` | Diawali `$pattern` |
| `exact(...$parts)` | `^…$` |
| `startsWith(...$parts)` | `^…` |
| `endsWith(...$parts)` | `…$` |
| `group(...$parts)` | `(…)` di sekitar pattern dan bagian-bagiannya |
| `exceptWord($word)` | `(?!word)` |
| `contain($quantifier, ...$parts)` | `[…]` diikuti quantifier (`Quantifier::zeroOrMore`, `oneOrMore`, `zeroOrOne` atau string) |
| `range($from, $until)` | `from-until` |
| `before(...$parts)` | Bagian-bagian di depan pattern, misalnya `Regex::create('id')->group()->before('_')` → `/_(id)/` |
| `literal($letters)` | Menambahkan teks apa adanya ke pattern (tanpa escape), misalnya `Regex::create('a')->literal('b')` → `/ab/` |
| `match($sentence)` | `true` jika pattern cocok dengan `$sentence` |
| `build()` | Pattern beserta delimiter `/`-nya |
| `asStr()` | `build()` sebagai [`Str`](#str) |

## Fungsi helper

Helper-helper ini ada di empat namespace, jadi import dulu:

```php
use function JundFauz\EloquentKompact\is_all;
use function JundFauz\EloquentKompact\Compare\is;
use function JundFauz\EloquentKompact\Array\pull;
use function JundFauz\EloquentKompact\String\concat;
use const JundFauz\EloquentKompact\NEW_LINE;
```

Upgrade dari versi major sebelumnya? Lihat [UPGRADE.id.md](UPGRADE.id.md) untuk nama lama setiap helper.

### Pengecekan

Di `JundFauz\EloquentKompact` (beserta `is()` di `JundFauz\EloquentKompact\Compare`).

`is_not()`, `is_all()`, `is_any()`, `is_any_of()` dan `is_all_of()` menerima pengecekan lewat namanya. Pengecekannya adalah fungsi yang mengembalikan `bool`, dicari dengan urutan ini: namanya sendiri (`'defined'` → `defined()`), `is_` + namanya (`'null'` → `is_null()`), lalu `array_is_` + namanya (`'list'` → `array_is_list()`), lalu tiga hal yang sama di package ini (`'app_local_or_test'` → `is_app_local_or_test()`), lalu di helper `Compare` (`'is'` → `Compare\is()`), [string](#string) dan [array](#array)-nya (`'count_one'` → `Array\is_count_one()`, `'in'` → `Array\in()`). Nama yang mengandung kata `not` (dalam snake case) adalah pengecekan tanpa kata itu, dinegasikan: `'not_null'` → `! is_null()`, `'not_in'` → `! Array\in()`, `'is_not_null'` → `! is_null()`, jadi `is_all('not_null', $a, $b)` mengecek `! is_null()` pada setiap nilai. Fungsi yang mengembalikan hal lain dilewati, jadi `'file'` adalah `is_file()`, bukan `file()`. Nama yang tidak punya fungsi seperti itu melempar `BadMethodCallException`.

Helper ini, termasuk `all()` dan `any()`, memanggil setiap argumen `Closure` tanpa parameter saat menjalankan pengecekan terkait. Misalnya, `any(int: 1, string: fn () => loadName())` melewati `loadName()`. Jika beberapa pengecekan di `is_all_of()` atau `is_any_of()` memakai closure yang sama, tiap pengecekan yang dijalankan memanggilnya sekali. Gunakan `'callable'` atau `'not_callable'` untuk memeriksa closure itu sendiri.

Sejak 4.1, jika fungsi pengecekan punya dua atau lebih parameter wajib, `is_all()` dan `is_any()` menerima satu daftar argumen posisi per pemanggilan. Closure bisa menghasilkan seluruh daftar atau satu argumen saja. Array bersarang di dalam daftar tetap utuh. Saat mencapai suatu pengecekan, helper melempar `InvalidArgumentException` jika nilainya bukan daftar berindeks berurutan mulai dari nol atau jumlah argumennya kurang.

```php
use Illuminate\Support\Collection;
use function JundFauz\EloquentKompact\{is_all, is_any};

is_all('in', [$status, ['paid', 'sent']], [$role, ['admin', 'editor']]);

$invalid = is_any('not_a',
    [$records, Collection::class],
    fn () => [$records->first(), Ledger::class],
);
```

Di sini `not_a` menegasikan hasil `is_a()` bawaan PHP. Kalau `$records` bukan collection, `is_any()` langsung mengembalikan `true` tanpa memanggil `first()`. Untuk collection kosong, hasilnya juga `true` karena `first()` mengembalikan `null`.

| Fungsi | Hasil |
|---|---|
| `is_not($check, ...$arguments)` | Pengecekannya `false` untuk nilai itu: `is_not('array', $value)` → `! is_array($value)`, `is_not('defined', 'FOO')` → `! defined('FOO')`. Setiap argumen diteruskan ke pengecekannya, jadi `is_not('in', $needle, $haystack)` → `! in($needle, $haystack)` |
| `is_all($check, ...$values)` / `is_any($check, ...$values)` | Semua / minimal satu pengecekan bernilai `true`. Untuk fungsi dengan maksimal satu parameter wajib, helper meratakan array bersarang, misalnya `is_all('null', $a, [$b])`. Tanpa nilai, hasilnya `true` / `false`. |
| `is_any_of($value, ...$checks)` | Minimal satu pengecekan bernilai `true` untuk nilai itu, berhenti di yang pertama: `is_any_of($value, 'int', 'string')`. Parameter tambahan lewat named argument, nilainya duluan: `is_any_of($value, 'int', in: 'min,max')` → `is_int($value) \|\| in($value, 'min,max')` |
| `is_all_of($value, ...$checks)` | Semua pengecekan bernilai `true` untuk nilai itu, berhenti di `false` pertama; `true` tanpa pengecekan: `is_all_of($value, 'string', 'numeric')`. Named argument seperti `is_any_of()` |
| `all(...$checks)` / `any(...$checks)` | Semua / minimal satu pengecekan bernilai `true`, masing-masing berupa named argument beserta argumennya, berhenti lebih awal; `true` / `false` tanpa pengecekan: `all(method_exists: [$class, $method], same_with: [$a, $b])` |
| `is_all_type_of($type, ...$values)` / `is_any_not_type_of($type, ...$values)` | Semua nilai punya / minimal satu nilai tidak punya tipe itu, atau salah satu tipe itu, termasuk array bersarang: `is_all_type_of(['int', 'string'], 1, 'a')` → `true`. Tipenya dicek dengan fungsi `is_` bawaan PHP, misalnya `'int'` → `is_int()` |
| `is_not_null($value)` | `! is_null()` |
| `not($condition)` | `! $condition` |
| `same_with($a, $b, $cast = null)` / `not_same_with($a, $b, $cast = null)` | `$a === $b` / `$a !== $b`. Dengan cast, kedua nilai di-cast dulu dengannya: `same_with('5', 5, 'integer')` → `true` |
| `Compare\is($a, $b)` | `$a === $b` di `JundFauz\EloquentKompact\Compare`. Helper pengecekan menerima `'is'` / `'not_is'`. Pada model Eloquent, `'is'` memanggil `Model::is()`. |
| `same_with_one_of($value, ...$others)` | Apakah `$value` `===` dengan salah satu nilai lain; `false` tanpa nilai lain |
| `matches($comparison, $matchAll = true)` | Menjalankan `same_with(...$payload)` pada daftar payload perbandingan (atau `not_same_with()` bila elemen terakhir `'not'` ditambahkan), mengembalikan apakah semua (`$matchAll = true`) atau minimal satu (`$matchAll = false`) cocok; mengembalikan `$matchAll` saat `$comparison` kosong: `matches([[$a, 1], ['5', 5, 'integer'], [$b, 2, 'not']])` → `true` |
| `cast_as($value, $cast = null)` | Nilai yang di-cast dengan cast Laravel (baik dari nilai mentah database maupun array/object PHP), seperti atribut model: `cast_as('10.5', 'decimal:2')` → `'10.50'`, `cast_as('paid', Status::class)` → `Status::Paid`, `cast_as([1, 2], 'collection')` → `Collection`. Cast tanggal menghasilkan object Carbon (tanpa membutuhkan koneksi database). Tanpa cast, nilainya dikembalikan apa adanya |
| `null_if($condition, $value)` | Mengembalikan `null` kalau kondisi bernilai truthy dan `$value` jika sebaliknya, misalnya `null_if($order->isCancelled(), $order->total)` |
| `null_if_not($condition, $value)` | `null` kalau `$condition` bernilai falsy, atau `$value`: `null_if_not($order->isFinished(), $order->total)` |
| `if_not_null($value, $then)` | `$then` kalau `$value` tidak `null`, atau `null`: `if_not_null($paidAt, 'Lunas')`. `$then` dievaluasi sebelum fungsi dipanggil, juga saat `$value` bernilai `null`. `@experimental` |
| `is_app_local_or_test()` | Apakah app berjalan di environment `local` atau `testing` |
| `query($expression = '')` | Bentuk singkat `RawQuery::create($expression)`. Menerima string SQL atau objek [`RawQuery`](#rawquery). Tanpa argumen, ekspresi awalnya kosong. |

### String, path dan file

Di `JundFauz\EloquentKompact`.

| Fungsi | Hasil |
|---|---|
| `concat_by($delimiter, ...$values)` | Digabung dengan delimiter-nya, misalnya salah satu konstanta `path`, `word`, `schema`, `relation`, `snake` dan `strip`: `concat_by(relation, 'posts', 'user')` → `'posts.user'`, `concat_by('-', 'a', 'b')` → `'a-b'` |
| `concat_between($delimiter, ...$values)` | Nilai digabung dengan delimiter lalu diapit delimiter yang sama: `concat_between('-', 'a', 'b')` → `'-a-b-'` |
| `word_concat(...$values)` | Digabung dengan spasi |
| `snake_concat(...$values)` / `strip_concat(...$values)` | Digabung dengan `_` / `-` |
| `schema_concat(...$values)` | Digabung dengan `:` |
| `path_concat(...$values)` | Digabung dengan `/` |
| `relation_concat(...$values)` | Digabung dengan `.` |
| `namespace_concat(...$values)` | Digabung dengan `\`, backslash di tiap bagian di-trim |
| `namespace_trim($value)` | Nilainya tanpa `\` dan `/` di awal dan akhir |
| `write_line(...$lines)` | Digabung dengan baris baru |
| `comment($sentence)` / `comment_doc($sentence = '')` | `// sentence` / ` * sentence`, satu baris docblock |
| `add_tab($sentence, $count = 1)` | Kalimat diindentasi dengan `$count` tab berukuran 4 spasi |
| `syntax($statement)` | Statement-nya diakhiri `;` |
| `full_path_on_app($path)` | Path absolut di dalam `app/`, misalnya `App\Models` → `{app_path}/Models` |
| `add_extension($filename, $extension)` / `add_php_extension($filename)` | `filename.extension` / `filename.php` |
| `write_file($directory, $filename, $contents)` | Menulis file-nya, menimpa kalau sudah ada |
| `is_file_exist($directory, $filename)` | Apakah file-nya ada di direktori itu |
| `ensure_directory_exists($directory)` | Membuat direktori beserta parent-nya kalau belum ada |
| `create_php_content($namespace, $use, $class)` | Isi file PHP: open tag, namespace, import dan class-nya. `$use` adalah sebuah class atau list class; `[Class::class => 'Alias']` meng-import-nya dengan alias |
| `build_class($name, $content = '{}', $parent = '', $docblock = '')` | `class Name extends Parent {}`, dengan docblock di atasnya; spasi di akhir setiap baris di-trim |
| `build_class_docblock($methods, $returnType = 'mixed', $isStatic = false, $parameters = '', $prefix = '')` | Docblock class dengan baris `@method` untuk setiap method. `$methods` adalah list nama, atau `nama => return type` |
| `collect(...$values)` | [`Builder\Collection`](#helper-lain) dari satu nilai, seperti `collect()` Laravel, atau dari beberapa nilai sebagai item-nya: `collect(1, 2)` → `[1, 2]`. Tanpa nilai hasilnya kosong. Import untuk memakainya sebagai pengganti milik Laravel |
| `collects($array, ...$methods)` | `chain()` pada [`Builder\Collection`](#helper-lain) dari `$array`, mengembalikan `array` biasa kalau hasil terakhir berupa `Collection`, `string` biasa kalau berupa `Stringable`, atau hasil method terakhir apa adanya kalau bukan: `collects(['a', null, 'b'], 'filterFilled', values: '')` → `['a', 'b']` |
| `chain($object, ...$methods)` | Memanggil method-method pada `$object` secara berurutan, masing-masing pada hasil method sebelumnya, lalu mengembalikan hasil terakhir. String posisional memanggil method tanpa argumen (`'snake'`; array yang dikirim tanpa `...` tidak diratakan). Named argument (atau array `[method => parameter]` yang di-unpack dengan `...`) meneruskan parameternya lewat `wrap()`: satu nilai non-array menjadi satu argumen (`startsWith: 'is'`), list meneruskan beberapa argumen posisional (`replace: ['-', '_']`), array asosiatif meneruskan named parameter ke method itu (`replace: ['search' => '-', 'replace' => '_']`), dan parameter yang nilainya sendiri berupa array dibungkus satu lapis lagi (`diff: [['not']]`, `swap: [['a' => 'b']]`). Nilai `blank()` (`''`, `' '`, `[]`, `null`) memanggil method tanpa argumen (`lower: ''`, `trim: []`), sehingga method tanpa parameter tetap bisa ditaruh setelah named argument (di mana PHP melarang argumen posisional), dan argumen tunggal yang blank seperti `' '` harus dibungkus menjadi `[' ']`. Nama method yang sama tidak bisa dipakai dua kali sebagai named argument dalam satu pemanggilan |
| `object_compact($object, ...$properties)` | `[properti => nilai]` untuk properti yang diberikan dari object apa saja, misalnya kolom model setelah casting; properti yang tidak ada bernilai `null` dan relasi yang sudah dimuat menjadi array. Properti bisa diberikan dalam array, dan key string, di dalam array atau sebagai named argument, dipakai sebagai alias-nya: `object_compact($user, 'id', ['mail' => 'email'])` → `['id' => 1, 'mail' => '…']` |

Fungsi-fungsi penggabung juga menerima array, yang akan diratakan: `word_concat('a', ['b', ['c']])` → `a b c`.

### Array

Di `JundFauz\EloquentKompact\Array`.

| Fungsi | Hasil |
|---|---|
| `get(&$value, $default = null, $cast = null)` | `$value ?? $default` tanpa warning untuk key array yang tidak ada, juga bersarang atau pada `null`: `get($config['token'], [])`. Tanpa default hasilnya `null`. Dengan cast, hasilnya di-cast dengan `cast_as()`: `get($row['qty'], 0, 'integer')`. Nilainya diambil by reference, jadi harus berupa variabel atau item array, dan key yang tidak ada ditambahkan ke array sebagai `null` |
| `array_get_as_collection(&$value, $default = null)` | `get()` sebagai [`Builder\Collection`](#helper-lain) |
| `get_or($array, ...$keys)` | Nilai pertama yang tidak `null`, sesuai urutan key; dot notation didukung dan key yang tidak ada dilewati |
| `get_array_list($array)` | Item-item dengan key `int`, key dipertahankan: `get_array_list(['a', 'k' => 'b'])` → `[0 => 'a']` |
| `pull(&$array, ...$keys)` | Menghapus key-key itu dan mengembalikan nilai dari satu key, atau `[key => value]` untuk beberapa key; dot notation didukung |
| `pull_list(&$array, ...$keys)` | `pull()`, tapi beberapa key menghasilkan list sesuai urutan yang diberikan, misalnya untuk `[$name, $email] = pull_list($data, 'name', 'email')` |
| `compact($array, ...$keys)` | `[key => nilai]` untuk key-key array yang diberikan, `null` untuk yang tidak ada. Key bisa diberikan dalam array, dan key string, di dalam array atau sebagai named argument, dipakai sebagai alias-nya: `compact($data, 'a', ['x' => 'b'])` atau `compact($data, 'a', x: 'b')` → `['a' => …, 'x' => $data['b']]` |
| `compact_and_unset(&$array, ...$keys)` | `compact()` yang juga meng-unset key-key yang diberikan dari array. Array-nya diambil by reference, jadi harus berupa variabel |
| `unset_many(&$array, ...$keys)` | Meng-unset beberapa key dari array. Key juga bisa dikelompokkan dalam array bersarang, misalnya `unset_many($data, 'a', ['b', ['c']])`. |
| `assign_as($value, ...$keys)` | `[key => value]` dengan nilai yang sama untuk setiap key, misalnya `assign_as(1, 'a', 'b')` → `['a' => 1, 'b' => 1]`; `[]` tanpa key |
| `map($array, $callable)` | Berikan array lebih dulu, misalnya `map($array, fn ($value, $key) => "$key=$value")`. Hasilnya berupa list. Callback `null` menghasilkan list pasangan `[nilai, key]` |
| `flat(&$array)` | Meratakan array di tempat |
| `wrap($value)` | `Arr::wrap()` Laravel: nilainya sebagai array, `[]` untuk `null` |
| `simple_wrap($value)` | Nilainya sebagai array kalau bukan array, tetap `[null]` untuk `null` |
| `cast($value, $delimiter = null)` | Item-item sebuah collection, string atau `Stringable` yang dipecah dengan `$delimiter` kalau diberikan (`cast('a,b', ',')` → `['a', 'b']`), atau `wrap()` dari nilai lain |
| `filter($array, $callback = null)` | `array_filter()` yang juga memberikan key (`fn ($value, $key)`), key dipertahankan |
| `filter_filled($array)` | Nilai yang `filled()` menurut Laravel, key dipertahankan: `null`, string kosong dan array atau collection kosong dihapus; `0`, `'0'` dan `false` dipertahankan |
| `filled(&$data)` / `blank(&$data)` | Memeriksa nilai seperti `$array['key']` sesuai aturan Laravel. Jika key belum ada, `filled($array['key'])` menghasilkan `false` dan `blank($array['key'])` menghasilkan `true` tanpa peringatan. Karena argumen diteruskan lewat referensi, PHP membuat key tersebut dengan nilai `null`. Nilai `0` dan `false` tetap dianggap terisi |
| `key_change(&$array, $oldKeyOrKeyPairs, $newKey = null)` | Ganti satu key dengan `key_change($data, 'a', 'x')` atau beberapa sekaligus dengan `key_change($data, ['a' => 'x', 'b' => 'y'])`. Penggantian berjalan berurutan dan menimpa key tujuan yang sudah ada. Key asal yang tidak ada memicu peringatan `Undefined array key` dari PHP |
| `key_values($array)` | `[key, value]` dari array dengan satu item; dengan beberapa item, semua key lalu semua value dalam satu list datar |
| `normalize($list)` | Item dari list dengan satu item, atau list-nya apa adanya. List-nya butuh key numerik mulai dari `0` |
| `merge(...$arrays)` | `array_merge()` dari array-array itu |
| `merge_mixed($values)` | String dan array di `$values` digabung jadi satu array: string dengan key `int` menjadi item list, string dengan key string mempertahankan key itu, dan item-item array digabung dengan `array_merge()` |
| `merge_as_array(...$values)` | Array asosiatif, collection asosiatif dan named argument (`key: $value` sebagai `['key' => $value]`) digabung beserta key-nya, key yang belakangan menang dan nilai bersarang tetap apa adanya: `merge_as_array(['a' => 1], b: 2)` → `['a' => 1, 'b' => 2]`. Di sini `null`, string kosong dan array kosong yang dikirim secara posisional diabaikan. Kalau ada nilai lain di sampingnya, semua nilai masuk ke satu list datar, termasuk array dan collection bersarang; key dibuang dan `null` dipertahankan: `merge_as_array(['a' => 1], 'x')` → `[1, 'x']` |
| `is_associative($value)` | Apakah nilainya array yang bukan list, jadi `[5 => 'x']` juga termasuk; `[]` tidak |
| `is_array_or_collection($value)` | Apakah nilainya array atau `Collection` Laravel |
| `is_count($value, $howMany)` | Apakah array atau `Countable`-nya punya `$howMany` item |
| `is_count_zero($value)` / `is_count_one($value)` / `is_count_many($value)` | Apakah array atau `Countable`-nya tidak punya item / punya satu item / lebih dari satu item |
| `in($needle, $haystack, $strict = false, $delimiter = ',')` | `in_array()` untuk array, collection, atau string maupun `Stringable` yang dipecah dengan `$delimiter`: `in('max', 'min,max')` → `true` |
| `arrs($array, ...$methods)` | Merangkai method static `Arr` dari Laravel pada `$array`, meneruskan array saat ini sebagai argumen pertama di tiap pemanggilan, dengan named argument dan nilai `blank()` ditangani seperti [`chain()`](#string-path-dan-file): `arrs(['a' => 1, 'b' => null], only: [['a', 'b']], whereNotNull: '')` → `['a' => 1]` |

### String

Di `JundFauz\EloquentKompact\String`.

| Fungsi | Hasil |
|---|---|
| `concat(...$values)` | Digabung tanpa delimiter. Array dan collection diratakan: `concat('a', ['b', collect(['c'])])` → `abc` |
| `empty_if_false($condition, $value)` | `$value`, atau `''` kalau `$condition` falsy, seperti [`Str::emptyIfFalse()`](#str) |
| `constant($class, $constant)` | `Class::Constant`, misalnya untuk `defined()` atau `constant()` bawaan PHP |
| `stringify($array)` | Setiap nilai di-cast ke `string`, termasuk array bersarang, key dipertahankan; `null` dan `false` menjadi `''` |
| `rtrim_multiline($value, $characters = " \n\r\t\v\0")` | `rtrim()` pada setiap baris. `@experimental` |
| `str($method, ...$parameters)` | Method static dari `Str` Laravel lewat namanya, dalam camel case atau snake case: `str('replace_first', 'a', 'b', 'aa')` → `Str::replaceFirst('a', 'b', 'aa')` → `'ba'`. Method yang tidak dimiliki `Str` Laravel dipanggil pada [`Str`](#str) package ini dari parameter pertama, lalu string-nya dikembalikan: `str('add_at_start', 'b', 'a')` → `'ab'`. Nama plural menjalankan method singular-nya pada setiap parameter: `str('camels', 'a_b', 'c_d')` → `['aB', 'cD']`. Method yang tidak ada melempar `BadMethodCallException` |
| `strs($string, ...$methods)` | [`chain()`](#string-path-dan-file) pada [`Str`](#str) package ini dari `$string`, mengembalikan `string` biasa kalau hasil terakhir berupa `Stringable`, atau hasil method terakhir apa adanya kalau bukan: `strs('  a ', 'trim', 'upper')` → `'A'`, `strs('isDirty', 'snake', startsWith: 'is')` → `true`, `strs($name, removeStart: 'has', lower: '', singular: '', sameWith: 'scrap')` → `bool`, `strs('foo', ...['swap' => [['foo' => 'bar']]])` → `'bar'`. Nama method dipanggil langsung pada `Str` (camelCase, berbeda dari `str()`) |

### Konstanta

Di `JundFauz\EloquentKompact`: `NEW_LINE` (`"\n"`), `DISTANCE_LINE` (`"\n\n"`), `NAMESPACE_DELIMITER` (`\`), `PATH_DELIMITER` (`/`) dan `TAB` (4 spasi).

## Helper lain

- `Helper\Concat` menggabungkan string dan array bersarang dengan delimiter yang dipetakan di `Concat::$tokens` (`path` `/`, `word` `' '`, `schema` `:`, `relation` `.`, `snake` `_`, `strip` `-`; entri kustom bisa ditambahkan ke `Concat::$tokens`), serta melempar `BadMethodCallException` untuk method yang tidak dikenal:

  ```php
  use JundFauz\EloquentKompact\Helper\Concat;

  Concat::relation('posts', ['user', 'name']); // 'posts.user.name'
  Concat::strip('order', 'item');              // 'order-item'
  ```

- `Relation\Arrange::relation($column, ...$models)` / `relations(...)` membangun path relasi dari class model (tunggal / jamak), dan mengembalikan `string`:

  ```php
  Arrange::relations('name', User::class, Post::class); // users.posts.name
  Arrange::relation('', User::class, 'roles');          // user.roles
  Arrange::relation('name', ['latest' => Post::class]); // latestPost.name
  ```

- `Builder\Relation` membangun path yang sama dengan chain yang dibaca dari kiri ke kanan. Kolom yang diberikan ke `arrange()` selalu ada di akhir:

  ```php
  use JundFauz\EloquentKompact\Builder\Relation;

  Relation::arrange('name')->relations(Post::class)->relation(User::class)->build(); // posts.user.name
  Relation::arrange()->relations(Post::class)->relation('comments')->build();        // posts.comments
  Relation::arrange('name')->relation(['latest' => Post::class])->build();           // latestPost.name
  ```

  Setiap method mengembalikan `Relation` baru. Class ini query `Expression`, tapi `with()`, `load()` dan `loadMissing()` milik Eloquent hanya menerima string, jadi panggil `build()`, cast ke `string`, atau lewatkan list-nya ke [`String\stringify()`](#string) untuk method-method itu: `$user->loadMissing(stringify([$relation, $other]))`. Namanya sama dengan `Relation` milik Eloquent; import salah satunya dengan alias kalau sebuah file butuh keduanya.

- `Builder\Collection` meng-extend `Collection` milik Laravel dengan `filterFilled()`, `deleteNull()`, `sumAndCompact(...$columns)`, `getOr(...$keys)`, `getOrWithDefault($default, ...$keys)`, `getOrWithDefaultAsCollection($default, ...$keys)`, `normalFilter($callback)` dan `implodeAsStr($value = '', $glue)` (`implode()` Laravel sebagai [`Str`](#str)), dibangun di atas `Array\filter_filled()` dan `Array\get_or()`. Method-method ini, serta `get()`, `before()` dan `after()` milik Laravel, mengembalikan nilai atau default berupa string sebagai [`Str`](#str) dan array sebagai `Collection`; nilai lain dikembalikan apa adanya. Method Laravel mempertahankan class-nya sepanjang chain. Namanya sama dengan `Collection` milik Laravel; import salah satunya dengan alias kalau sebuah file butuh keduanya.

  ```php
  use function JundFauz\EloquentKompact\collect;

  $data = collect(['nickname' => null, 'name' => 'Ana', 'tags' => ['a', 'b']]);

  $data->filterFilled()->keys()->all();                      // ['name', 'tags']
  $data->deleteNull()->keys()->all();                        // ['name', 'tags']
  collect([['qty' => 2], ['qty' => 3]])->sumAndCompact('qty'); // ['qty' => 5]
  collect([['price' => '1.555'], ['price' => '1.555']])->sumUsing(Money::class, 'price'); // '3.11'
  collect([['qty' => 2], ['qty' => 3]])->whereSameWith(['qty' => 2], 'qty'); // Hanya baris pertama yang cocok
  $data->getOr('nickname', 'name')->upper()->toString();     // 'ANA'
  $data->getOr('tags');                                      // Collection ['a', 'b']
  $data->get('name');                                        // Str 'Ana'
  $data->getOrWithDefault('Guest', 'nickname');              // Str 'Guest'
  $data->getOrWithDefaultAsCollection('Guest', 'nickname');  // Collection ['Guest']
  collect(['a', 'b'])->implodeAsStr(', ')->upper();          // Str 'A, B'
  ```

  `normalFilter($callback)` adalah `array_filter()` dengan nilai saja, jadi fungsi PHP seperti `'is_string'` bisa dipakai sebagai callback; `filter()` milik Laravel juga memberikan key, yang ditolak fungsi PHP dengan `ArgumentCountError`.

  `sumUsing($math, $column)` meneruskan nilai kolom ke class [Math](#math) yang dipilih. Contoh di atas memakai `Money` dengan dua angka desimal. Pemotongan desimal hanya dilakukan pada hasil akhir. Collection kosong menghasilkan `'0'`.

  `deleteNull()` hanya menghapus `null`, key dipertahankan, sedangkan `filterFilled()` juga menghapus string kosong dan array atau collection kosong. Keduanya mengembalikan collection baru dan tidak mengubah yang asli.

  `Str` adalah object, jadi string kosong bernilai truthy: bandingkan dengan `->isEmpty()` atau `->toString()`, bukan `if ($value)`.

- `Model\Collection` meng-extend `Collection` milik Eloquent dengan method yang sama dan `firstAndCompact(...$columns)`, dan dipakai oleh hasil query `KompactModel`, `KompactUser` dan `KompactPivot` (`all()`, `get()`, relasi, `with()`, `load()`):

  ```php
  Post::all()->sumAndCompact('views');        // ['views' => 120]
  $posts->whereSameWith($post, 'tenant_id', ['author_id']); // Cocokkan kedua kolom di memori
  Post::all()->firstAndCompact('id', 'name'); // ['id' => 1, 'name' => 'First'] dari model pertama, atau nilai null kalau tidak ada
  Post::all()->find(1);                       // method Eloquent tetap ada
  Post::all()->get(99, 'none');               // Str 'none'
  ```

  Hasil yang bukan model menjadi `Builder\Collection`, karena banyak method collection Eloquent mengharapkan model: `pluck()`, `keys()`, `map()` ke nilai lain, dan `Post::pluck()`, yang lewat [`Model\Builder`](#builder). Jadi `Post::all()->pluck('name')->get(0)` adalah `Str`, sedangkan `first()` tetap `string`. `DB::table()->pluck()` tetap memberikan `Collection` milik Laravel.

- `Cast\UuidCast` meng-cast atribut dari dan ke `Ramsey\Uuid\UuidInterface`.
- Pesan error dan `Convert::booleanToString()` diterjemahkan dalam bahasa Inggris dan Indonesia.

## Pengembangan dengan bantuan AI

Package ini dikembangkan dengan bantuan AI, menggunakan Claude. Test suite dijalankan di CI untuk setiap push dan pull request, pada setiap versi PHP dan Laravel yang didukung.
