# Eloquent Kompact

[![Tests](https://github.com/jund-fauz/eloquent-kompact/actions/workflows/tests.yml/badge.svg)](https://github.com/jund-fauz/eloquent-kompact/actions/workflows/tests.yml)
[![Latest Version](https://img.shields.io/packagist/v/jund-fauz/eloquent-kompact)](https://packagist.org/packages/jund-fauz/eloquent-kompact)
[![PHP Version](https://img.shields.io/packagist/dependency-v/jund-fauz/eloquent-kompact/php)](https://packagist.org/packages/jund-fauz/eloquent-kompact)
[![License](https://img.shields.io/packagist/l/jund-fauz/eloquent-kompact)](LICENSE)

English | [Bahasa Indonesia](README.id.md)

A set of automation & helper tools to improve development experience and convenience in building app using Eloquent ORM by Laravel.

```bash
composer require jund-fauz/eloquent-kompact
```

Requires PHP 8.3+, the `bcmath` and `mbstring` extensions and Laravel 12 or 13. The service provider is registered through package discovery.

## Why

Name your columns by a [convention](#column-naming-convention) and the model reads the rest from the table at runtime: the fillable list, the casts and the relations. Nothing is generated into your model files, so there is nothing to keep in sync after a migration.

Before, with a plain Eloquent model:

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

After, with the same `orders` table:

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

See [AutoFillable](#autofillable), [AutoCast](#autocast) and [AutoRelation](#autorelation) for the details, and [IDE helper](#ide-helper) for autocomplete of the dynamic relations.

- [Background](#background)
- [Versioning](#versioning)
- [Configuration](#configuration)
- [Column naming convention](#column-naming-convention)
- [KompactModel](#kompactmodel)
- [IDE helper](#ide-helper)
- [Migration helpers](#migration-helpers)
- [RawQuery](#rawquery)
- [Str](#str)
- [Math](#math)
- [Regex](#regex)
- [Helper functions](#helper-functions)
- [Other helpers](#other-helpers)
- [AI-assisted development](#ai-assisted-development)

## Background

Eloquent Kompact started as boilerplate I kept rewriting while building a Laravel + Filament ERP: the same `$fillable` lists, `$casts` arrays and `belongsTo()` methods in every model, and the chore of keeping them in sync whenever a migration changed a column. Instead of copying that code into each new model, I moved the rules into one place: a [column naming convention](#column-naming-convention) (`*_user_id`, `*_enum`, `*_is`, `*_gram`, ...) that the model reads at runtime.

It then grew past the model definition. The same ERP kept needing the same query and comparison patterns, so the package also ships:

- **`AdditionalQueries` on `KompactModel`**: read nested relations without null checks (`getVia()`), strict comparisons after casting (`sameWith()`, `match()`), conditional assignment (`assign()`, `assignFromIf()`), several checks at once (`isAllOf()`, `isAll()`), `copyRelationsTo()` and more.
- **An extended query `Builder`**: `whereSameWith()`, `whereMorphType()` and `whereInRelation()`.
- **[`RawQuery`](#rawquery)**: a fluent, immutable builder for raw SQL expressions that works on MySQL, MariaDB, PostgreSQL and SQLite.
- **[Check helpers](#checks)**: `is_not()`, `is_all()`, `is_any()` and their variants, which take a check by name, e.g. `is_all('null', $a, $b)`.

Design decisions:

- **Read the schema, generate nothing.** Generated code drifts after every migration. Reading the table at runtime (with a [column cache](#column-cache)) keeps the model and the database in step by construction.
- **Convention first, with escape hatches.** Custom tokens, delimiters and column builders let a project adapt the convention instead of fighting it.
- **Predictable releases.** Semantic versioning since `1.0.0`, an [upgrade guide](UPGRADE.md) for major releases, and tests running in GitHub Actions.

Where it is used: it is the model and query layer of the production ERP it was extracted from, and the base of [Filament Kompact](https://github.com/jund-fauz/filament-kompact).

Scope: this package contains generic tooling only. It holds no business rules, data or credentials from any project that uses it.

Timeline (from the git history): repository created on 2026-10-22, `1.0.0` released on 2026-11-09, `2.0.0` on 2026-11-14. See [CHANGELOG.md](CHANGELOG.md) for every release.

## Versioning

This package follows [Semantic Versioning](https://semver.org) and has been stable since `1.0.0`. Breaking changes require a major release (`4.0.0`), new features a minor release (`4.x.0`) and fixes a patch release (`4.x.y`). Require it as `^4.0`.

Upgrading from an older major version? See [UPGRADE.md](UPGRADE.md).

Classes and methods marked `@internal` or `@experimental` are not covered by this promise and may change in any release. Extending classes or overriding methods marked `@final` is also not covered by this promise.

## Configuration

The package works without publishing its config. To change the defaults, publish it:

```bash
php artisan vendor:publish --tag=eloquent-kompact-config
```

| Key | Default | Used for |
|---|---|---|
| `path.model` | `App\Models` | Namespace where dynamic relations and `StaticH::getModel()` look for models |
| `path.database_enum` | `App\Enums` | Namespace where `AutoCast` looks for enums |
| `path.math` | `App\Logic` | Default namespace of the classes generated by [`make:math`](#math) |
| `column.custom_tokens` | `[]` | Your own column tokens, see [Custom tokens](#custom-tokens) |
| `fillable.exclude_column_by.exact` | `['id']` | Column names left out of the dynamic fillable list |
| `fillable.exclude_column_by.contain` | `[]` | Parts of column names: a column containing one of them is left out of the dynamic fillable list |
| `fillable.exclude_column_by.prefix` | `[]` | Starts of column names: a column starting with one of them is left out of the dynamic fillable list |
| `fillable.exclude_column_by.postfix` | `[]` | Ends of column names: a column ending with one of them is left out of the dynamic fillable list |
| `fillable.exclude_column_by.token` | `[]` | Token names (`'relation'`, `'enum'`, a custom token name, …) whose columns are left out of the dynamic fillable list |
| `fillable.exclude_column_by.regex` | `[]` | Regexes of columns left out of the dynamic fillable list |
| `fillable.include_explicitly` | `[]` | Columns always in the dynamic fillable list of a model whose table has them, even when `exclude_column_by` leaves them out |
| `morph_model_use` | `''` | `'table'` or `'model'` to register a morph map of the models in `path.model`, see [Morph map](#morph-map) |
| `ide-helper.auto_generate` | `env('KOMPACT_IDE_HELPER', false)` | Run `make:ide-helper` after `php artisan migrate` in the local environment |
| `decimal.default-precision` | `3` | Number of decimals of [`Math`](#math) when its class has no precision |

A namespace may be written with or without a trailing backslash (`App\Models` or `App\Models\`).

> **Note:** your published config is merged with the package defaults on the **top-level keys only** (Laravel's `mergeConfigFrom()`). If you keep a top-level key such as `path`, keep **every** key inside it, because the package defaults for that key are not filled in. For example, a published config with only `'path' => ['model' => ...]` leaves `path.database_enum` empty.

### Column cache

Model columns are read from the database once and cached (file cache, plus memory for the running process). They feed the dynamic fillable list, auto casts, and dynamic relations.

The cache is cleared automatically after `php artisan migrate` (including `migrate:fresh` and `migrate:rollback`). To clear it by hand, e.g. after changing the schema without migrations:

```php
\JundFauz\EloquentKompact\Column\ColumnListing::flush();
\JundFauz\EloquentKompact\Model\ModelCache::flush();
```

`KompactModel::flushKompactCache()`, `KompactPivot::flushKompactCache()` and `KompactUser::flushKompactCache()` delegate to `ModelCache::flush()`, which clears the in-memory caches for every model (including models using `Kompact` or individual traits on their own parent class).

Long-running processes (queue workers, Octane) keep their in-memory copy until they restart, so run `php artisan queue:restart` / `php artisan octane:reload` after migrating in production.

## Column naming convention

Most automation reads the **type of a column from its name**: a token at the end of the column name, after the delimiter (`_`). A token is always a suffix, so a token elsewhere in the name (`user_identity`, `created_at_backup`) or without the delimiter (`paid`) does not count.

| Token | Constant | Example | Auto cast |
|---|---|---|---|
| `id` | `ColumnCreator::Relation` | `author_user_id` | – (used by dynamic relations) |
| `enum` | `ColumnCreator::Enum` | `status_enum` | Enum class, see [AutoCast](#autocast) |
| `array` | `ColumnCreator::Array` | `tags_array` | `array` |
| `is` | `ColumnCreator::Boolean` | `active_is` | `boolean` |
| `gram` | `ColumnCreator::Gram` | `weight_gram` | `decimal:7` |
| `percentage` | `ColumnCreator::Percentage` | `tax_percentage` | `decimal:2` |
| `pcs` | `ColumnCreator::Pcs` | `stock_pcs` | – |
| `at` | `ColumnCreator::Timestamp` | `paid_at` | `datetime` |
| `time` | `ColumnCreator::Time` | `start_time` | – |
| `dropdown` | `ColumnCreator::Dropdown` | `size_dropdown` | – |
| `type` | `ColumnCreator::Type` | `commentable_type` | – (morph type column) |

`JundFauz\EloquentKompact\Column\ColumnCreator` builds and reads these names, so a migration never has to spell a token by hand:

```php
use JundFauz\EloquentKompact\Column\ColumnCreator;

ColumnCreator::relation('author_user');                 // author_user_id
ColumnCreator::enum('status');                          // status_enum
ColumnCreator::quantity();                              // ['quantity_gram', 'quantity_pcs']

ColumnCreator::getPlainColumnName('author_user_id');    // Str: author_user
ColumnCreator::getColumnType('author_user_id');         // id
ColumnCreator::getColumnType('author_user_id', true);   // _id, with the delimiter
ColumnCreator::castOf(ColumnCreator::Gram);                   // decimal:7
ColumnCreator::tokens();                                // Builder\Collection of every token, longest first
```

### Custom tokens

Add your own tokens in `column.custom_tokens`, as `name => token` or `name => [token, cast]`:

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
ColumnCreator::castOf('pu');              // decimal:3, so AutoCast casts price_pu
ColumnCheck::isPerUnit('price_pu');     // true
```

The name is written in snake case and called in camel case. A custom token is checked before a built-in one, so a custom name or token that is also built in wins. The caches of `ColumnCreator` are rebuilt when the config changes; the casts of a model are cached by `AutoCast` until `flushKompactCache()`, see [Column cache](#column-cache).

### Delimiter

The delimiter between the column name and the token is `_`. Change it once, before any model is used, e.g. in the `register()` of a service provider:

```php
ColumnCreator::configureDelimiter('-');

ColumnCreator::relation('user');         // user-id
ColumnCreator::getColumnType('user-id'); // id
ColumnCreator::getDelimiter();           // -
```

Only the token gets the delimiter: the name itself, with a prefix, stays snake case, e.g. `Convert::modelToColumn(User::class, 'author')` → `author_user-id`.

### Column builders

A column builder is a class per token whose static methods give the column names, so they are written once and found by the IDE: `Gram::netWeight()` → `net_weight_gram`. Generate them from the columns of your database:

```bash
php artisan make:column-builder -o "App\Constant\Column"
```

Without `-o` (`--output`), the command asks for the namespace, inside `app/`. It writes one class for every token but `id` (`ArrayC`, `Boolean`, `Enum`, `Gram`, `Pcs`, …, and one per custom token, e.g. `PerUnit`), with an `@method` for every column of that token in the database, and a `Morph` class with a constant for every morph (a `*_type` column with its `*_id`):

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

A token that is a PHP keyword gets a `C` at the end of its class, like `ArrayC`, and `ColumnBuilder` drops it again to find the token. Once the command has run, it runs again by itself after every `php artisan migrate` in the `local` environment, for every namespace that has classes it generated (found by their docblock inside `app/`). It can also be run again by hand: the classes it generated are updated to the latest columns, and a constant renamed in `Morph` (`public const string source = 'sourceable';`, then `Morph::sourceId()`) is kept. A class with the same name that the command did not generate is skipped, unless `--force` is given.

The command makes no class for the `id` token. Write one yourself with `Column\Builder\Concerns\RelationBuilder`, listing the relations in `$relation`: an item without a key is called by its own name, and an item with a key by that key. `RelationBuilder` also includes `'categorical'` (`categorical()` → `'categorical_id'`) and `'viewed'` (`viewed()` → `'viewed_id'`) in its own `private static` default list, so they are available out of the box on `RelationBuilder` and all subclasses without being overwritten when a subclass defines `protected static array $relation = [...]`:

```php
use JundFauz\EloquentKompact\Column\Builder\Concerns\RelationBuilder;

class Relation extends RelationBuilder
{
    protected static array $relation = ['customer_user', 'author' => 'author_user'];
}

Relation::customer_user(); // customer_user_id
Relation::author();        // author_user_id
Relation::categorical();   // categorical_id (built in)
Relation::viewed();        // viewed_id (built in)
```

The method name is the item or the key exactly as written, and another name throws a `BadMethodCallException`.

`ColumnCheck` tells whether a column (a name or a column definition with a `name`) ends with a token. Only the last token counts:

```php
use JundFauz\EloquentKompact\Column\ColumnCheck;

ColumnCheck::isRelation('author_user_id'); // true
ColumnCheck::isEnum($table->string('status_enum')); // true
ColumnCheck::isRelation('user_identity'); // false
ColumnCheck::isRelation('user_id_enum'); // false, it is an enum column
```

## KompactModel

Extend `JundFauz\EloquentKompact\Model\KompactModel` instead of Eloquent's `Model` to get every trait below at once. `KompactUser` does the same for the user model, on top of Laravel's `Illuminate\Foundation\Auth\User`. Both only use the `Kompact` trait, which a model with another parent class can use too; such a model has to set `$collectionClass` and `$builder` itself to get [`Model\Collection`](#other-helpers) and [`Model\Builder`](#builder). `KompactUser` is abstract. `KompactPivot` does the same for pivot models, with `AdditionalQueries`, `AutoFillable`, `AutoRelation`, `StaticH`, `Validation` and soft deletes.

```php
use JundFauz\EloquentKompact\Model\KompactModel;

class Post extends KompactModel
{
    // Soft deletes are on by default
    protected static bool $useSoftDelete = false;
}

class User extends KompactUser
{
    //
}
```

With `$useSoftDelete = false`, `delete()` removes the row, so the table does not need a `deleted_at` column.

Every trait can also be used on its own model.

Model results use [`Model\Collection`](#other-helpers), unless the model has `#[CollectedBy]` or its own `$collectionClass`. Queries use [`Model\Builder`](#builder), unless the model has `#[UseEloquentBuilder]` or its own `$builder`.

### AutoFillable

`getFillable()` returns every column of the table, merged with the model's own `$fillable`. No more `$fillable` arrays to keep in sync with the migrations. Left out are the timestamp columns (`ColumnCreator::Timestamp`, e.g. `paid_at`) and the columns of `fillable.exclude_column_by`:

```php
'fillable' => [
    'exclude_column_by' => [
        'exact' => ['id', 'remember_token'],
        'contain' => ['password'],                // password, password_hash, old_password, …
        'prefix' => ['internal_'],                // internal_note, internal_code, …
        'postfix' => ['_hash'],                   // password_hash, token_hash, …
        'token' => ['relation'],                  // every column ending in _id
        'regex' => [Regex::create('secret_')->startsWith()],
    ],
],
```

`fillable.include_explicitly` lists columns that are fillable on every model whose table has them, even when `exclude_column_by` or the timestamp rule leaves them out, e.g. `'prefix' => ['shrinkage']` with `'include_explicitly' => ['shrinkage_threshold_percentage']`. A listed column that a table does not have is not added to that model.

A missing key of `exclude_column_by` leaves nothing out for it, so a config published before `1.0.0`, with `excluded_columns_by_regex`, only leaves out the timestamp columns: `id` becomes fillable. Rename the key there.

A model that should fill its timestamp columns too sets:

```php
protected static bool $includeTimestampColumn = true;
```

> **Note:** this includes columns such as `password` and `remember_token` on a `KompactUser`. Add the columns that should not be mass assigned to `fillable.exclude_column_by`, and never pass unfiltered input to `create()` or `fill()`.

### Validation

`Model::rules($record = null)` returns the validation rules of every fillable column, so a column does not have to be declared to get them. Columns with a token get default rules:

| Token | Default rules |
|---|---|
| `id` | `integer` |
| `gram` | `numeric`, `min:0.001`, `max:` `gramMaxRule()` (`99999.9999999`), `decimal:0,3` |
| `pcs` | `integer`, `min:0`, `max:` `pcsMaxRule()` (`4294967295`) |
| `percentage` | `numeric`, `min:0`, `max:100` |
| `is` | `boolean` |

A column with `string` and no `max` also gets `max:255`.

Add rules in `defineRules()`, an instance method, on the model and on any of its parent classes. Every `defineRules()` in the hierarchy is merged, without calling `parent::`: the model first, then its parents, then the defaults. A rule is only added when a more specific layer has no rule with the same name, so a `max:15` of the model wins over the `max:255` of the defaults, while the other rules add up:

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

The rules of a parent class are only applied to the columns of the model, so `phone` is left out of a model without a `phone` column. The rules declared by the model itself are always applied, also for a field that is not a column, such as `password`. `uniqueRule($column, $record)` is `Rule::unique()` on the table of the model, ignoring `$record`. To change the defaults, override `defaultRules($column, $record)`, `gramMaxRule()` or `pcsMaxRule()`.

The rules of a column, in `defineRules()` or `defaultRules()`, can also be built with `JundFauz\EloquentKompact\Column\Validation`:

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

It has `required()`, `integer()`, `numeric()`, `boolean()`, `array()`, `min($number)`, `max($number)`, `digits($digits)`, `digitsBetween($from, $until)`, `decimal($min = null, $max = null)`, `regex($regex)` and `unique($column = null, $model = null, $record = null)`, and `build()` returns the rules as an array. `unique()` with a column and a model is the `uniqueRule($column, $record)` of that model; without either of them it adds the plain `'unique'` rule. Every method returns a new instance, so one base can be reused. `decimal()` needs at least one of its arguments, or it throws a `BadMethodCallException`. `min()` and `max()` take one number (a numeric string too), `digits()` one `int` and `digitsBetween()` two `int`s, e.g. `digitsBetween(4, 6)` → `'digits_between:4,6'`; `regex()` takes one string or `Regex`. Other arguments throw an `InvalidArgumentException`.

### AutoCast

`getCasts()` adds a cast for every column of the table with a token that has one (see [the table above](#column-naming-convention)). Casts declared on the model win over the automatic ones.

An `_enum` column is cast to the enum `{singular table in PascalCase}{column without token in PascalCase}` inside `path.database_enum`, or to `string` if that enum does not exist:

```php
// orders.status_enum → App\Enums\OrderStatus
```

### AutoRelation

Relations are resolved from the relation name and the columns, without declaring a method:

| Relation | Resolved as | Requires |
|---|---|---|
| `$post->authorUser` | `belongsTo(User::class, 'author_user_id')` | a `User` model; the name is tried as `AuthorUser`, then `User` |
| `$user->profile` | `hasOne(Profile::class, 'user_id')` | `profiles.user_id` (and no `users.profile_id` column) |
| `$user->posts` | `hasMany(Post::class, 'user_id')` | `posts.user_id` |
| `$user->authorPosts` | `hasMany(Post::class, 'author_user_id')` | `posts.author_user_id` |
| `$post->comments` | `morphMany(Comment::class, 'commentable')` | no `comments.post_id`, `Comment` has a single public method returning `MorphTo` and a `commentable_type` column |
| `$post->tags` | `belongsToMany(Tag::class, 'post_tag', 'post_id', 'tag_id')` | no `tags.post_id` or morph on `Tag`, and the pivot table `post_tag` exists with `post_id` and `tag_id` |
| `$post->tags` | `belongsToMany(Tag::class, PostTagConnector::class, 'post_id', 'tag_id')` | a `KompactPivot` subclass in `path.model` with `protected static array $pivotBetween = [Post::class, Tag::class];` whose table has `post_id` and `tag_id` |

Alongside `[Post::class, Tag::class]`, `KompactPivot::$pivotBetween` also accepts custom foreign keys (or stems) and endpoint aliases — exposed via `KompactPivot::pivotEndpoints()` — as `[foreignKeyOrStem => Model::class]`, `[foreignKeyOrStem => [Model::class, 'alias']]` or `['alias' => [Model::class, foreignKeyOrStem]]`:

```php
class CastingConnector extends KompactPivot
{
    protected static array $pivotBetween = [
        'casting_id' => ParentLedger::class,
        'target_sub_id' => [ParentLedger::class, 'sub'],
    ];
}

$pivot->casting;                  // belongsTo(ParentLedger::class, 'casting_id') on the pivot
$pivot->sub;                      // belongsTo(ParentLedger::class, 'target_sub_id') via the alias
$pivot->targetSub;                // belongsTo(ParentLedger::class, 'target_sub_id') via the column stem
$ledger->castingConnectors;       // hasMany(CastingConnector::class, 'casting_id') (or hasOne singular)
$ledger->subCastingConnectors;    // hasMany(CastingConnector::class, 'target_sub_id')
$ledger->subs;                    // belongsToMany(ParentLedger::class, CastingConnector::class, 'casting_id', 'target_sub_id')
```

All of these mapped pivot relations are also supported in `php artisan make:ide-helper`.

A singular or plural name without a matching column or morph throws a `BadMethodCallException`. Relations declared as methods always win. Dynamic relations respect `Model::preventLazyLoading()` and can be eager loaded (`Post::with('authorUser')`).

When set on a model that uses soft deletes, dynamic relations pointing to that model (`belongsTo`, `hasOne`, `hasMany`, `morphMany` and `belongsToMany`) automatically apply `withTrashed()`:

```php
protected static bool $includeSoftDeletedData = true;
```

To get autocomplete for these relations, see [IDE helper](#ide-helper).

### Morph map

Set `morph_model_use` to store a short alias in the `*_type` columns of morph relations instead of the full class name. The package then registers Laravel's `Relation::enforceMorphMap()` with every model directly in `path.model` (not in its subdirectories), leaving out abstract classes and classes that are not models:

| `morph_model_use` | Alias | Example |
|---|---|---|
| `'table'` | The table of the model | `blog_posts` → `App\Models\BlogPost` |
| `'model'` | The class name without its namespace | `BlogPost` → `App\Models\BlogPost` |

Another value throws an `Exception`, and so does a `path.model` without a directory. The map is enforced, so a model outside `path.model` used in a morph relation throws Laravel's `ClassMorphViolationException`; add it with `Relation::morphMap()` in a service provider. Rows saved before keep the full class name in their `*_type` column: they still load, but `whereMorphType()` and `isMorphModelSame()` look for the alias, so update these rows when you turn the map on.

### AdditionalQueries

```php
// Copy related rows to another model, keeping only the given columns
$order->copyRelationsTo($newOrder, ['items' => ['product_id', 'qty_pcs']]);

// Whether a morph type attribute points to the class, using its morph alias if there is one
$comment->isMorphModelSame('commentable', Post::class); // true

// The first non-null attribute
$user->getOr('nickname', 'name');

// An attribute, or the default if it is null; with a cast for this read only, which the default is cast with too
$order->grep('note', '-');
$order->grep('qty', 0, 'integer');

// Several attributes, in the given order (a missing one is null)
$user->getMany('name', 'email'); // ['Ana', 'ana@example.com']

// Attributes of nested relations without null checks, with the relations given as model classes
$comment->getVia('name', Post::class, User::class);                // $comment->post?->user?->name
$comment->getVia(['name', 'email'], Post::class, User::class);    // [$comment->post?->user?->name, $comment->post?->user?->email]
$comment->getVia('name', ['latest' => Post::class]);               // $comment->latestPost?->name

// The related model of nested relations, without a column
$comment->getRelVia(Post::class, User::class);                     // $comment->post?->user

// Default value for getOr(), getMany(), getVia() and getRelVia() when the result (or an item of getMany() / getVia()) is null; returns a clone
$user->withDefault('-')->getOr('nickname', 'name');
$user->withDefault('-')->getMany('name', 'nickname');
$comment->withDefault('-')->getVia('name', Post::class, User::class);
$comment->withDefault('-')->getVia(['name', 'email'], Post::class, User::class);
$comment->withDefault(new User)->getRelVia(Post::class, User::class);

// [column => value] for the given columns, after casting (a missing one is null)
$user->compact('name', 'email'); // ['name' => 'Ana', 'email' => 'ana@example.com']
$user->compact('name', ['mail' => 'email']); // ['name' => 'Ana', 'mail' => 'ana@example.com'], also compact('name', mail: 'email')
$user->compactId(); // ['user_id' => 1]
$user->compactId('author'); // ['author_id' => 1], or pass a relation column like 'author_id' directly

// update() with several arrays merged, where a later key wins
$order->updateMany($data, $order->compact('note'), ['status' => 'paid']);

// Increment or decrement columns by the matching truthy values from another model or array (nested column arrays are flattened)
$order->incrementFrom($delta, 'qty', ['price', 'bonus']);
$order->decrementFrom(['qty' => 2, 'bonus' => 1], 'qty', 'bonus');

// Set attributes, without saving; pass a check (or array of checks, see isAllOf()) to assign conditionally
$order->assign('status', 'paid');
$order->assign(['status' => 'paid', 'note' => '-']);
$order->assign('note', '-', 'blank');
$order->assign(['note' => '-', 'status' => 'new'], 'blank');
$order->assign('status', 'paid', ['dirty', 'in' => 'draft,pending']);
$order->assignFrom($otherOrder, 'tenant_id', 'branch_id');
$order->assignFromIf('blank', $otherOrder, 'tenant_id', 'branch_id');

// Whether an attribute is blank, filled or null
$order->isBlank('note');
$order->isFilled('note');
$order->isNull('note');
$order->isNotNull('note');

// Strict comparison of attributes, after casting
$user->sameWith('role', 'admin');
$user->sameWith('role', ['admin', 'editor']);                      // matches one of the items (unless the column itself is an array)
$user->not('same_with', 'role', 'admin');
$order->sameWith('qty', '5', 'integer');                           // with another cast, for this comparison only
$user->sameWithOther($otherUser, 'tenant_id', 'branch_id');        // every column is the same
$user->sameWithOther($otherUser, 'tenant_id', 'branch_id', 'or');  // at least one column is the same
! $user->sameWithOther($otherUser, 'tenant_id', 'branch_id', 'or');// every column is different
! $user->sameWithOther($otherUser, 'tenant_id', 'branch_id');      // at least one column is different
$user->match(['role' => ['admin', 'editor'], 'active_is' => true]);

// Several checks on one column: a bool method of the model ('blank' for isBlank(), 'dirty' for isDirty()),
// otherwise a bool function run on the attribute ('numeric', 'in', …). Extra parameters go in a named argument
$order->isAllOf('note', 'dirty', 'blank');      // every check is true
$order->isAnyOf('note', 'null', 'numeric');     // at least one check is true
$order->isAnyOf('status', in: 'paid,sent');     // in($order->status, 'paid,sent')
$user->isAllOf(['role' => 'admin'], 'match');   // the first argument goes to a method that takes no column
$order->matchAll(isDirty: 'status', filled: 'status'); // every named check is true
$order->any(isClean: 'note', isDirty: 'status');       // at least one named check is true
$order->if('blank', 'note');                    // $order->isBlank('note')
$order->not('null', 'note');                    // ! $order->isNull('note')
$order->isAll('dirty', 'status', 'note');      // one check, true for every column
$order->isAny('null', ['status', 'note']);     // one check, true for at least one column
$order->isAllNot('was_changed', 'status', 'note'); // one check, false for every column
$order->isAnyNot('filled', 'status', 'note');   // one check, false for at least one column

// The id of a random row, or null if there is none
Order::randomId();
Order::randomId('status', 'paid'); // the arguments of where()

// Associative array of [key => value] from the table (defaults to 'id' as key)
Order::options('number');          // [1 => 'ORD-001', ...]
Order::options('number', 'code');  // ['A1' => 'ORD-001', ...]
```

`isBlank()` uses Laravel's `blank()`, so `null`, blank strings (also `'   '`) and empty arrays count as blank, while `0`, `'0'` and `false` do not. `isFilled()` uses `filled()`, its opposite.

`match()` and `sameWithOther()` return `false` when no condition or column is given. The last column of `sameWithOther()` can be a logic word instead: `'and'` or `'all'` (the default) for every column, `'or'` or `'any'` for at least one, so a column named like one of them cannot be the last one. Objects such as the Carbon dates of `datetime` columns are compared by identity, so two models never have the same date. An array value matches if the attribute equals one of its items, unless the attribute itself is an array.

`sameWith()` takes a cast of Laravel as its third argument (`'integer'`, `'decimal:2'`, `'string'`, an enum class, …), used instead of the cast of the column for that comparison only, and also applied to the value with [`cast_as()`](#other-helpers); the casts of the model stay as they are. Without a cast the value is compared as it is. An accessor of the column still wins over it, and a date cast still gives an object, compared by identity.

`isAll()` and `isAny()` run one check on several columns, nested arrays flattened, like [`is_all()`](#checks); without a column `isAll()` is `true` and `isAny()` is `false`. `isAllNot()` and `isAnyNot()` are their opposites, like `is_all('not_…')` and `is_any('not_…')`: `isAllNot()` is `true` and `isAnyNot()` is `false` without a column.

`isAllOf()`, `isAnyOf()`, `if()` and `not()` look for a method of the model first (`$what`, then `is_$what`, in camel case) and only use it when it returns a `bool`; otherwise they use a bool function, like [`is_not()`](#checks). A method without a native return type counts when its docblock says `@return bool`, which is how Eloquent's `isDirty()` and `isClean()` are found. Note: when the docblocks are stripped (`opcache.save_comments=0`), those methods are not found anymore and the check falls back to a function, or throws a `BadMethodCallException`. Extra parameters only go in named arguments, so a check cannot be given twice in one call. An unknown check throws a `BadMethodCallException` when it is reached.

`matchAll()` and `any()` run several checks on the model without a shared column argument. A named argument is a check and its parameter(s), such as `matchAll(isDirty: 'status', filled: 'status')`; a positional argument is a zero-parameter check, such as `matchAll('isDirty')`. `matchAll()` is `true` and `any()` is `false` without checks.

`updateMany()` only takes arrays and ignores the empty ones. If one of them is a list, it changes nothing and returns `false` without an error, so check the result when the data can be a list. Like `update()`, it only fills the fillable columns and returns `false` on a model that is not saved.

`randomId()` reads the `id` column, so it does not work on a model with another primary key.

### Builder

`KompactModel`, `KompactUser` and `KompactPivot` use `JundFauz\EloquentKompact\Model\Builder`, which extends Eloquent's `Builder`:

```php
// where() on several columns, with the values taken from another model or an array
Order::whereSameWith($otherOrder, 'tenant_id', 'branch_id')->get();

// where() on a morph type column, using the morph alias of the class if there is one
Comment::whereMorphType('commentable', Post::class)->get(); // where commentable_type = 'App\Models\Post'
Comment::whereMorphTypeNot('commentable', Post::class)->get(); // where not commentable_type = 'App\Models\Post'

// whereHas() with whereIn() on a column of the relation
Order::whereInRelation('items', 'status', ['paid', 'sent'])->get();

// A Builder\Collection instead of Laravel's Collection
Order::pluck('status');

// Merge non-empty associative arrays and update matching records (returns false if empty or any entry is a list)
Order::where('status', 'pending')->updateMany($data, ['status' => 'paid']);

// Associative array of [primaryKey => columnToShow] from the query
Order::where('status', 'paid')->options('number');          // [1 => 'ORD-001', ...]
Order::where('status', 'paid')->options('number', 'code');  // ['A1' => 'ORD-001', ...]
```

> **Note:** a model that only uses a trait has to set `protected static string $builder = Builder::class;` itself, and so does the related model when these methods are called on a relation. Without it there is **no error**: Laravel reads the call as a dynamic where, so `whereSameWith($other, 'id')` becomes `where same_with = ...`.

Like a scope, these methods put the earlier conditions in a group if they contain an `or`, so `Order::where('a', 1)->orWhere('b', 1)->whereMorphType(...)` gives `where (a = ? or b = ?) and ...`. That group holds every earlier condition, and a later `orWhere()` is not grouped, so still use a closure to group the conditions yourself.

`whereInRelation()` uses the column as given, so on a `belongsToMany` relation, a column that is also on the pivot table has to be written with its table (`'tags.id'`), or the query fails with an ambiguous column error. An empty list of values finds nothing.

These methods are not scopes, so a scope of the same name on a model is never called, `hasNamedScope()` returns `false` for them, and they cannot be passed to `scopes()`.

`EloquentKompactServiceProvider` also registers three macros on Eloquent's base `Illuminate\Database\Eloquent\Builder`, so they are available on every Eloquent model (not only `KompactModel`) and process records one model at a time so model events and observers still fire:

Use `safeCreate()` when you need to insert many rows while still running each model's Eloquent events and observers. It creates each row through Eloquent's `create()` method instead of a raw bulk insert.

```php
// chunkById($chunkSize) + $model->update($attributes), returning the count of updated models
Order::where('status', 'draft')->safeUpdate(['status' => 'cancelled']);
Order::where('status', 'draft')->safeUpdate(['status' => 'cancelled'], chunkSize: 500);

// chunkById($chunkSize) + $model->delete(), returning the count of deleted models
Order::where('status', 'cancelled')->safeDelete();

// $builder->create($row) for each row, returning array<int, Model>
Stock::safeCreate([
    ['name' => 'Gold', 'quantity_gram' => 0],
    ['name' => 'Silver', 'quantity_gram' => 0],
]);
```

`safeUpdate()` and `safeDelete()` chunk by primary key (`chunkById()`, default `200`) and only increment the returned count when `$model->update()` or `$model->delete()` returns truthy (so rows vetoed by an observer returning `false` are not counted). Because `safeCreate()` runs as an `Eloquent\Builder` macro rather than a `Relation` method, calling `$post->comments()->safeCreate($rows)` does not set the relation's foreign key — keep using Eloquent's built-in `$post->comments()->createMany($rows)` on relations.

### StaticH

```php
Post::tableName();             // posts
Post::morphClass();            // App\Models\Post, or its alias in Relation::morphMap(), without making a model
BlogPost::baseName();          // BlogPost

// The relation name of the model
BlogPost::singular();          // blogPost
BlogPost::plural();            // blogPosts
BlogPost::singular('latest');  // latestBlogPost
BlogPost::plural('latest');    // latestBlogPosts
BlogPost::pluralTo(User::class, 'roles'); // blogPosts.users.roles
BlogPost::pluralRelationTo(User::class); // blogPosts.user
BlogPost::singularFrom(User::class);     // users.blogPost
BlogPost::pluralFrom(User::class);       // user.blogPosts

// The foreign key column of the model
BlogPost::foreign();           // blog_post_id
BlogPost::foreign('from');     // from_blog_post_id

// A column with its table, for a join or a RawQuery chain
User::foreignFrom(BlogPost::class);           // "blog_posts"."user_id"
User::foreignFrom(BlogPost::class, 'author'); // "blog_posts"."author_user_id"
BlogPost::qualify('title');                   // "blog_posts"."title"
BlogPost::qualifyMany('id', ['title', 'qty']); // One RawQuery per column, in order
BlogPost::qualify('qty')->zeroIfNull()->sum()->as('total'); // SUM(COALESCE("blog_posts"."qty", 0)) AS total
Stock::qualifyTo('carat', Carat::class);      // "stocks"."carats"."carat"

User::leftJoin('blog_posts', 'users.id', '=', User::foreignFrom(BlogPost::class));

// A path that starts with the model, for use on another model that has a relation to it
User::relationTo('roles');                // user.roles
User::relationTo(BlogPost::class);        // user.blogPost
User::columnTo('name', 'roles');          // user.roles.name
User::columnTo('title', BlogPost::class); // user.blogPost.title
User::relationTo(['latest' => BlogPost::class]); // user.latestBlogPost
User::pluralTo(BlogPost::class, 'comments'); // users.blogPosts.comments

Order::with(User::relationTo('roles'));   // order → user → roles
User::withColumns('id', 'name');          // user:id,name (eager load limited to columns)
User::withColumnsTo(['id', 'title'], BlogPost::class); // user.blogPost:id,title

// In a migration: the model of the table being built, or null
Post::getModel($table);        // App\Models\Post
```

`singular()`, `plural()`, `foreign()`, `relationTo()` and `columnTo()` use the name of the class they are called on, so a subclass gives its own name, and a morph alias is not used. `pluralTo()` starts the path with the calling model, then makes each model class passed to it plural; other strings stay unchanged. For compatibility, passing the calling class as the first argument does not duplicate it. `pluralFrom()` keeps the given model classes singular and ends the path with the calling model's plural name. `pluralRelationTo()` pluralizes only the calling model and keeps passed model classes singular; `singularFrom()` pluralizes the given model classes and ends the path with the calling model's singular name. These methods do not read the database, so they are safe in a migration. `foreign()` always ends with `_id`, even for a model with another primary key, unlike Eloquent's `getForeignKey()`. In a path, a class becomes a singular name and any other string is kept as it is, so write a plural relation as a string (`'roles'`). A prefixed relation is written as `[prefix => model class]`, see [`Convert`](#migration-helpers).

`foreignFrom()`, `qualify()` and `qualifyTo()` return a [`RawQuery`](#rawquery) that is already quoted by the grammar of the connection of the model, with its table prefix, so it stays right in a join and through a chain. `qualify()` uses this model's `$table`; `qualifyTo()` starts with this model's table and appends each passed model's table before the column. They create the model, without reading the database. An empty column gives invalid SQL. `pluck()` looks for a property with the quotes in its name and fails, so write the column as a string there: `pluck('blog_posts.title')`.

### ViewedId

Included in `Kompact` (`KompactModel` and `KompactUser`). Configures how [`$table->viewedId()`](#migration-helpers) builds a generated display ID column for the model's table:

```php
class Order extends KompactModel
{
    public static function getPrefixId(): string|array|null
    {
        return 'ORD'; // or ["'retail'" => "'RTL'", "'wholesale'" => "'WHL'"] for RawQuery::switchCase()
    }

    public static function getSourceColumnNameForViewedId(): string
    {
        return 'id';
    }
}
```

`getPrefixId()` returns `null` by default (no prefix), a string (`'ORD'` → `'ORD-1'`), or an array mapping enum values to prefixes (`CASE` expression on `$enumColumn`). `getSourceColumnNameForViewedId()` returns `'id'` by default.

### Real columns

Part of `AdditionalQueries` (so included in `Kompact`, `KompactModel` and `KompactUser`). Helpers for models that pair nominal columns with `real_*` columns:

```php
// [column => value] from real_* attributes, stripping the 'real_' prefix from keys, or mapping [sourceColumn => targetKey]
$item->customCompact('real_qty_gram', ['real_weight_gram' => 'net_gram']);
// ['qty_gram' => $item->real_qty_gram, 'net_gram' => $item->real_weight_gram]

// Copy $item->{$col} into $item->{"real_$col"} without saving
$item->assignSelfToReal('qty_gram', 'qty_pcs');

// Copy $item->{$col} into $item->{"real_$col"} only when $item->{$col} satisfies the condition (like assignFromIf()), without saving
$item->assignSelfToRealIf('filled', 'qty_gram', 'qty_pcs');
```

## IDE helper

Dynamic relations are not methods, so IDEs cannot see them. Generate a helper file:

```bash
php artisan make:ide-helper
```

It writes `_ide_helper_kompact.php` (`@property-read` and `@method` for every dynamic relation of the models directly in `path.model` that use `AutoRelation`, plus stubs and mixins for the [`Schema\Blueprint`](#schemablueprint) helpers and safe bulk [`Builder`](#builder) macros). Dynamic relation mixins are registered in `ide.json` for Laravel Idea. Blueprint and builder mixins are exposed directly by the generated stubs, avoiding duplicate registrations. Each mixin is a `_EK_`-prefixed class inside `EloquentKompact\IdeHelper`, e.g. `EloquentKompact\IdeHelper\App\Models\_EK_User` for `App\Models\User`, so it never shows up as a second `User` class. Other `classMixins` entries in `ide.json` are kept.

For plural relations, `@property-read` uses the collection returned by the related model's `newCollection()`. For example, if `Comment` extends `KompactModel`, `$post->comments` exposes `Model\Collection` methods such as `firstAndCompact()` and `$post->comments->first()` is typed as `Comment|null`.

When the related model uses its own builder, such as [`Model\Builder`](#builder) on a `KompactModel`, the `@method` of the relation also returns that builder, so its methods are suggested after `$post->comments()`.

Set `KOMPACT_IDE_HELPER=true` in `.env` to run it automatically after every `php artisan migrate` in the `local` environment. You will probably want to add `_ide_helper_kompact.php` to `.gitignore`.

## Migration helpers

### Schema\Blueprint

`EloquentKompactServiceProvider` automatically binds Laravel's `Illuminate\Database\Schema\Blueprint` to `JundFauz\EloquentKompact\Schema\Blueprint`, so `Schema::create('orders', function (Blueprint $table) { ... })` receives `JundFauz\EloquentKompact\Schema\Blueprint` without changing the `Blueprint` import. (If your application binds its own custom `Blueprint` subclass, have it extend `JundFauz\EloquentKompact\Schema\Blueprint`.)

Run `php artisan make:ide-helper` to generate PhpStorm and Laravel Idea autocomplete for the blueprint helpers and their supported plural calls in schema callbacks.

| Method | Creates |
|---|---|
| `stringCastsEnum($column, $defaultValue = null)` | `string("{$column}_enum")`, applying `default()` when `$defaultValue !== null` (unwrapping `BackedEnum`) |
| `stringCastsArray($column)` | `string("{$column}_array")` |
| `gram($column, $total = 12, $places = 7)` | `decimal("{$column}_gram", $total, $places)` |
| `pcs($column, $big = false)` | `unsignedInteger("{$column}_pcs")`, or `unsignedBigInteger()` when `$big` is `true` |
| `quantity($config = null, $gramTotalDigit = 12, $bigPcs = false)` | `[gram('quantity', $gramTotalDigit), pcs('quantity', $bigPcs)]`, applying `Config::apply()` when `$config` is given |
| `percentage($column, $canBeNegative = false, $total = 6, $places = 2)` | `decimal("{$column}_percentage", $total, $places)`, `unsigned()` unless `$canBeNegative` is `true` |
| `createForeignId($model, $customName = null, $config = null)` | `foreignId(...)` (using `$customName` with `_id` ensured once, or `{singular_table}_id`), applying `Config::applies()` when `$config` is given, then `constrained($tableName)` |
| `completeTimestampColumns()` | `timestamps()` + `softDeletes()` |
| `createTimestamp($columnName, $config = null)` | `timestamp("{$columnName}_at")`, applying a callable or `Config::applies()` payload when `$config` is given |
| `booleanCol($columnName)` | `boolean("{$columnName}_is")` |
| `viewedId($minus = null, $columnName = null, $enumColumn = null)` | Generated `string` column (`viewed_id` by default) from the table's model ([`ViewedId::getPrefixId()` and `getSourceColumnNameForViewedId()`](#viewedid)): `virtualAs` when source is `'id'`, `storedAs` otherwise; string prefix prepends `"{$prefix}-"`, array prefix builds a `CASE` on `$enumColumn` (`type_enum` by default), `$minus` subtracts from the source column |

Any plural method whose singular exists on `Blueprint` (or as a macro) calls the singular method for each item — passing a string array key as the second argument — and applies `$config` via `Config::apply()`, returning the array of created definitions (`booleans()` maps to `booleanCol()` → `*_is`, and `times()` appends `_time` → `*_time`):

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

`Config::apply()` applies column modifiers to many columns at once. The payload keys are, in this order:

- `all`: every column;
- a column name (exact or plain name without its column-type token, e.g. `quantity` for `quantity_gram` and `quantity_pcs`): every matching column (when both exact and plain names are given, their modifiers are merged);
- a regex: every matching column;
- `rest`: every column that no column name or regex matched.

A payload is a modifier name, a list of them, or `[modifier => arguments]`:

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

The constant `JundFauz\EloquentKompact\Column\ALL_NULLABLE` is a ready-made `['all' => 'nullable']`.

### Convert

`Convert` turns names and values into each other:

```php
use JundFauz\EloquentKompact\Column\Convert;

Convert::modelToColumn(User::class);                  // user_id
Convert::modelToColumn(User::class, 'author');        // author_user_id
Convert::modelToRelation(User::class);                // user
Convert::modelToRelation(BlogPost::class, true, true); // blog_posts
Convert::modelToRelation(['latest' => BlogPost::class]); // latestBlogPost
Convert::modelToRelation(['latest' => BlogPost::class], true, true); // latest_blog_posts
Convert::booleanToString('active_is');                // ['Not active', 'Active'], translated
Convert::dayToSecond(1);                              // 86400
Convert::hourToSecond(1);                             // 3600
Convert::numberToLetter(1);                           // 'A' (27 => 'AA'; throws on <= 0)
```

A prefix is only written as an array with one key, the prefix, and one value, the model class. Anything else throws an `InvalidArgumentException`.

## RawQuery

`JundFauz\EloquentKompact\Query\RawQuery` builds raw SQL expressions (for `selectRaw`, `whereRaw`, `orderByRaw`, etc.) with a fluent chain, compatible with MySQL, MariaDB, PostgreSQL & SQLite.

Start with `create()`, chain the operations in reading order, then call `build()` to get the SQL string.

```php
use JundFauz\EloquentKompact\Query\RawQuery;

RawQuery::create('price')->zeroIfNull()->sum()->as('total_price')->build();
// SUM(COALESCE(price, 0)) AS total_price
```

### Using it with Laravel

`build()` is optional when passing a `RawQuery` to Laravel's raw methods (`selectRaw`, `whereRaw`, `orWhereRaw`, `havingRaw`, `groupByRaw`, `orderByRaw`, `DB::raw`). A `RawQuery` is a query `Expression`, so Laravel turns it into SQL when compiling the query. `havingRaw()` uses it as a string instead, which gives the same SQL because a `RawQuery` is also `Stringable`:

```php
Order::selectRaw(RawQuery::create('price')->zeroIfNull()->sum()->as('total_price'))->first();
```

Methods that normally take a column or table name (`select`, `orderBy`, `groupBy`, `DB::table`, `from`, …) use it as raw SQL too, so it is not quoted and does not get the table prefix of the connection:

```php
DB::table(RawQuery::create('(SELECT customer, SUM(price) AS total FROM orders GROUP BY customer) AS t'))->get();
// select * from (SELECT customer, SUM(price) AS total FROM orders GROUP BY customer) AS t
```

Call `build()` when you need the SQL as a real `string`, e.g. to store it, compare it, or pass it to a parameter typed as `string` from a file with `declare(strict_types=1)`.

### How the chain works

The expression passed to `create()` becomes the **subject**. Every chained method wraps or extends the current subject, and the result becomes the new subject:

```php
use JundFauz\EloquentKompact\Query\Operator;

RawQuery::create('stock')             // stock
    ->compare('0', Operator::MoreThan) // stock > 0
    ->if(RawQuery::string('available'), RawQuery::string('empty'))
    ->as('status')
    ->build();
// CASE WHEN stock > 0 THEN 'available' ELSE 'empty' END AS status
```

Methods with several operands (`plus`, `minus`, `multiply`, `divide`, `concat`, `isZeroOrNull`) use the subject as the first operand. When `create()` is called without an expression, the operands are used as they are:

```php
RawQuery::create('price')->plus('tax', 'shipping')->build(); // price + tax + shipping
RawQuery::create()->plus('tax', 'shipping')->build();        // tax + shipping
```

Combine conditions with `and()` and `or()`. The optional second argument wraps both sides in parentheses when SQL precedence needs to be explicit:

```php
RawQuery::create('a = 1')->and('b = 2')->or('c = 3')->build();
// a = 1 AND b = 2 OR c = 3

RawQuery::create('a = 1')->and('b = 2', true)->or('c = 3', true)->build();
// ((a = 1) AND (b = 2)) OR (c = 3)
```

Use `alter()` and `addConstraint()` to build an `ALTER TABLE ... ADD CONSTRAINT ... CHECK (...)` expression:

```php
RawQuery::create('users')
    ->alter()
    ->addConstraint('users_age_check', RawQuery::create('age')->compare('18', Operator::MoreThanOrSame))
    ->build();
// ALTER TABLE users ADD CONSTRAINT users_age_check CHECK (age >= 18)
```

These methods insert table names, constraint names and string conditions as written. Pass trusted SQL only, and check that your database supports the generated DDL syntax.

Every chained method returns a **new** `RawQuery` and leaves the original unchanged, so one base can be reused:

```php
$price = RawQuery::create('price')->zeroIfNull();

$price->sum()->build(); // SUM(COALESCE(price, 0))
$price->max()->build(); // MAX(COALESCE(price, 0))
$price->build();        // COALESCE(price, 0)
```

### Nesting

Every argument that takes an expression accepts either a `string` or another `RawQuery`. A `RawQuery` is `Stringable`, so nested builders don't need `build()`:

```php
RawQuery::create('price')
    ->multiply('qty')
    ->plus(RawQuery::create('shipping')->zeroIfNull())
    ->build();
// price * qty + COALESCE(shipping, 0)
```

Operators don't add parentheses on their own. Use `wrap()` when precedence matters:

```php
RawQuery::create('price')->plus('tax')->wrap()->multiply('qty')->build();
// (price + tax) * qty
```

### Bindings

`compare()` uses `?` as its default right-hand side, so it works with query bindings:

```php
Order::whereRaw(
    RawQuery::create('total')->compare(operator: Operator::MoreThanOrSame),
    [100_000]
)->get();
// WHERE total >= ?
```

### Chain methods

In the table, `x` is the current subject.

| Method | Result |
| --- | --- |
| `zeroIfNull()` | `COALESCE(x, 0)` |
| `replaceIfNull(...$values)` | `COALESCE(x, value, ...)`; uses the first non-null value |
| `nullIfSameWith($other)` | `NULLIF(x, other)`; returns `NULL` when both expressions are equal. This replaces the former `NULLIF()` behavior of `replaceIfNull()`; `replaceIfNull()` now uses `COALESCE()` |
| `isNull()` | `x IS NULL` |
| `isNotNull()` | `x IS NOT NULL` |
| `isZeroOrNull(...$columns)` | `x = 0 OR x IS NULL OR a = 0 OR a IS NULL ...` |
| `and($condition)` | `x AND condition`; chain it for more conditions |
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
| `compare($other = '?', $operator = Operator::SameWith)` | `x = other`; pass `Operator::In` to build `x IN (values)` |
| `where($column, $operator = Operator::SameWith, $other = '?')` | `x WHERE column = other`; pass `Operator::In` to build `x WHERE column IN (values)` |
| `in($values)` | `x IN (values)`, e.g. a list or a subquery |
| `limit($count)` | `x LIMIT count` |
| `asStr()` | A [`Str`](#str) started with the SQL, e.g. to keep building it with `Str` methods |
| `build()` | Returns the SQL string |

`divide()` multiplies by `1.0` to avoid integer division and turns zero divisors into `NULL` instead of an error. `diff()` currently only supports `Interval::Day`.

### Static helpers

`now()`, `string()` and `queryConcat()` return a plain `string`, to be used as an operand or as the starting expression of `create()`. `rowNumber()`, `relations()`, `flexibleCase()`, `select()`, `recursive()` and `recursiveUnion()` return a `RawQuery`, so the chain can go on (call `build()` for a `string`).

| Helper | Result |
| --- | --- |
| `RawQuery::now()` | `NOW()`; SQLite: `CURRENT_TIMESTAMP` |
| `RawQuery::string($value)` | Escaped string literal, e.g. `'available'`. Without an argument: `''` |
| `RawQuery::queryConcat(...$expressions)` | Expressions joined with a space |
| `RawQuery::rowNumber($overWhat = '')` | `ROW_NUMBER() OVER(...)`, with optional window clause content such as `ORDER BY created_at` |
| `RawQuery::relations($column, $model)` | Column with the table named after one model, e.g. `relations('name', BlogPost::class)` → `blog_posts.name`; `['latest' => Post::class]` gives `latest_posts`, and an empty column gives only the table. It is not quoted, does not get the table prefix and does not read the `$table` of the model; use [`qualify()`](#statich) for that |
| `RawQuery::select($columns, $table)` | `SELECT a, b FROM table`; columns and table can be strings or arrays, with associative arrays mapping names to aliases |
| `$query->join($table)->on($condition)` | Appends a `JOIN table ON condition` clause |
| `$query->innerJoin($table)->on($condition)` | Appends an explicit `INNER JOIN table ON condition` clause |
| `$query->then($column)` | Appends a column expression, separated by a comma |
| `RawQuery::recursive($name, $table, $columns, $where, $joinOn, $select = '*', $isUnionAll = true)` | Recursive CTE over a self-referencing table: `WITH RECURSIVE name AS (SELECT columns FROM table WHERE where UNION ALL SELECT table.columns FROM table JOIN name ON joinOn) SELECT select FROM name`, on several lines |
| `RawQuery::recursiveUnion($name, $anchor, $recursive, $select = '*', $isUnionAll = true)` | `WITH RECURSIVE name AS (anchor UNION ALL recursive) SELECT select FROM name`, on several lines, for any two queries |
| `RawQuery::flexibleCase($conditions, $default)` | `CASE WHEN a THEN ? ... END` for a list, or `CASE WHEN a THEN value ... END` for `[$when => $then]` |

```php
RawQuery::flexibleCase(['paid_at IS NULL' => "'unpaid'"], "'paid'")->as('status')->build();
// CASE WHEN paid_at IS NULL THEN 'unpaid' ELSE 'paid' END AS status (on several lines)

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
// ) SELECT * FROM tree (on several lines)

RawQuery::recursive('up', 'subs', ['parent_type', 'parent_id'], ['id' => '?'], ['id' => 'up.parent_id'], 'parent_id AS root')
    ->where('parent_type')
    ->limit(1)
    ->build();
// … SELECT parent_id AS root FROM up WHERE parent_type = ? LIMIT 1

RawQuery::recursiveUnion('n', 'SELECT 1 AS x', 'SELECT x + 1 FROM n WHERE x < 5', 'x')->build();
// WITH RECURSIVE n AS (SELECT 1 AS x UNION ALL SELECT x + 1 FROM n WHERE x < 5) SELECT x FROM n (on several lines)
```

In `$where` and `$joinOn`, a string key gives `key = value` and a list item is kept as it is; they are joined with `AND`. The values are SQL, so pass `'?'` and give the values as bindings, in the order anchor, join, outer query. `recursive()` prefixes `$columns` and the `$joinOn` keys with the table in the recursive step, unless they already have a `.`. `$columns` are used in both steps, so use `recursiveUnion()` when the steps need different columns (a depth or a path) or the CTE has no table. Each column takes its type from the anchor query, so `CAST` it there when the recursive query makes a wider value. `WITH RECURSIVE` works on MySQL 8+, MariaDB 10.2.2+, PostgreSQL and SQLite 3.8.3+.

Constants: `RawQuery::CHAR` and `RawQuery::NULL`, e.g. `->cast(RawQuery::CHAR)`.

Enums used by the methods above (namespace `JundFauz\EloquentKompact\Query`):

- `Operator`: `SameWith` (`=`), `NotSameWith` (`!=`), `MoreThan` (`>`), `LessThan` (`<`), `MoreThanOrSame` (`>=`), `LessThanOrSame` (`<=`)
- `Interval`: `Second`, `Minute`, `Hour`, `Day`, `Month`, `Year`

### More examples

```php
use JundFauz\EloquentKompact\Query\Interval;

// Use the first non-null value
RawQuery::create('nickname')->replaceIfNull(RawQuery::string('Guest'))->build();
// COALESCE(nickname, 'Guest')

// Days left until due date
RawQuery::create('due_date')->diff(RawQuery::now())->as('days_left')->build();
// MySQL:      TIMESTAMPDIFF(DAY, NOW(), due_date) AS days_left
// PostgreSQL: EXTRACT(DAY FROM (due_date - NOW())) AS days_left
// SQLite:     (strftime('%s', due_date) - strftime('%s', CURRENT_TIMESTAMP)) / 86400 AS days_left

// Expiry date 30 days after creation
RawQuery::create('created_at')->dateAfter(30)->as('expired_at')->build();
// MySQL, PostgreSQL: created_at + INTERVAL '30' DAY AS expired_at
// SQLite:            datetime(created_at, '30 days') AS expired_at

// Paid ratio, safe from division by zero
RawQuery::create('paid')->sum()->divide(RawQuery::create('total')->sum())->as('paid_ratio')->build();
// SUM(paid) * 1.0 / NULLIF(SUM(total), 0) AS paid_ratio
```

### Notes

- Arguments are inserted into the SQL as they are. Never pass user input directly: use bindings (`?`) or `RawQuery::string()`.
- `now()`, `dateAfter()` and `diff()` generate driver-specific SQL for MySQL, MariaDB, PostgreSQL and SQLite. On another driver, e.g. SQL Server, `now()` and `dateAfter()` give the SQL of MySQL (`NOW()`, `INTERVAL`), and `diff()` throws a `RuntimeException`. The driver is read from the default connection, so these methods need a booted app (not in a PHPUnit data provider), and a model on another connection gets the SQL of the default one.
- On SQLite, `diff()` drops fractions of a second, `datetime()` always gives `YYYY-MM-DD HH:MM:SS`, also for a date column, and `CURRENT_TIMESTAMP` is in UTC, while MySQL's `NOW()` uses the time zone of the session.

## Str

`JundFauz\EloquentKompact\Builder\Str` extends Laravel's `Stringable`, so every [fluent string method](https://laravel.com/docs/strings#fluent-strings) is available, plus:

| Method | Result |
|---|---|
| `Str::of($value = '', $isMutable = false)` | A new `Str`, see [mutable](#mutable-str) |
| `replaceByRegex($pattern, $replace)` | `preg_replace()` on the value |
| `removeByRegex($pattern)` | `preg_replace()` with `''` |
| `removeStart($search)` / `removeEnd($search)` | `$search` removed only at the start / end |
| `join($delimiter, ...$strings)` | The value and the strings joined with `$delimiter` |
| `add(...$strings)` / `concat(...$strings)` | The strings appended without a delimiter |
| `addAtStart(...$strings)` | The strings prepended without a delimiter |
| `addWord(...$words)` / `addWordAtStart(...$words)` | The words appended / prepended with a space, skipping empty ones |
| `addIf($condition, $string)` / `addWordIf($condition, $word)` | `add()` / `addWord()` only if `$condition` is `true` |
| `newLine($count = 1)` | `$count` new lines (`"\n"`) appended |
| `newLineIfNotEmpty($count = 1)` | `newLine()`, unless the value is empty |
| `addAtNewLine($string, $lineCount = 1)` | `$string` appended after `$lineCount` new lines |
| `addNamespace(...$namespaces)` | The namespaces appended with `\`, trimming the backslashes of each part |
| `addNamespaceAtStart(...$namespaces)` | The namespaces prepended with `\`, trimming the backslashes of each part |
| `addPath(...$paths)` / `addPathAtStart(...$paths)` | The paths appended / prepended with a single `/`, skipping empty ones; the slashes at the start and end of the whole path are kept |
| `appPath()` | Laravel's `app_path()` of the value, e.g. `Models` → `{app_path}/Models` |
| `emptyIfFalse($condition)` | The value, or `''` if `$condition` is falsy |
| `relation()` | The value with the relation token, e.g. `user_id` |
| `addConstant($constant)` / `addConstantAtStart($class)` | `Class::Constant`, with the value as the class / the constant |
| `isDefined()` | PHP's `defined()` of the value, e.g. `Str::of('Relation')->addConstantAtStart(ColumnCreator::class)->isDefined()` |
| `isNumeric()` | PHP's `is_numeric()` of the value, e.g. `Str::of('123')->isNumeric()` |
| `asRawQuery()` | A [`RawQuery`](#rawquery) started with the value |
| `asRegex()` | A [`Regex`](#regex) started with the value, e.g. `Str::of('_id')->asRegex()->endsWith()` → `/_id$/` |
| `sameWith($value)` / `notSameWith($value)` | Strict `===` / `!==`, a Laravel `Stringable` is compared by its value |
| `sameWithOneOf(...$values)` | Strict `===` to one of the values, nested arrays flattened, a Laravel `Stringable` compared by its value; `false` without a value |

The methods that take several strings, words, namespaces or paths also take arrays of them, which are flattened: `Str::of('a')->add(['b', ['c']])` → `abc`.

`Str` can be extended: `of()` and every method above, except `asRawQuery()` and `asRegex()`, return an instance of the subclass.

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

Unlike `Stringable::replace()`, whose third argument is about case sensitivity, regexes always go through `replaceByRegex()` / `removeByRegex()`.

### Mutable Str

A `Str` is immutable: every method returns a new `Str`. `Str::of($value, true)` gives a mutable one instead, where the methods above and Laravel's methods that return a string (`upper()`, `trim()`, `append()`, `replace()`, `finish()`, …) change the `Str` itself and return it:

```php
$sql = Str::of('SELECT *', true);

if ($table) {
    $sql->addWord('FROM', $table);   // no need to assign the result
}
$sql->upper()->finish(';');

$sql->value(); // SELECT * FROM POSTS;
```

Laravel's methods that return something else (`explode()`, `length()`, `contains()`, …) and `when()` / `unless()` are not changed.

## Math

`JundFauz\EloquentKompact\Math\Math` calculates and compares numbers with bcmath, for `int`, `float` and numeric strings, e.g. decimal casts like `'2.50'`. Floats, exponents such as `'1E5'` and numbers with surrounding spaces are read as numbers. Decimals after the precision are cut off:

```php
use JundFauz\EloquentKompact\Math\Math;

Math::plus(0.1, 0.2);               // '0.300'
Math::divide('10', '3');            // '3.333'
Math::higherThan('2.50', '2.00');   // true
Math::equalTo('2.50', 2.5);         // true
Math::higherThan('0.0005', '0');    // false, cut off at 3 decimals
Math::sum('1.9999', '1.9999', '1.9999'); // '5.999', cut off only on the final result
Math::product('0.005', '0.5', '1000');   // '2.500'
```

| Method | Result |
|---|---|
| `plus($a, $b)` / `minus($a, $b)` / `multiply($a, $b)` / `divide($a, $b)` | `$a + $b` / `$a - $b` / `$a * $b` / `$a / $b` as a numeric string with the precision as its number of decimals |
| `higherThan($a, $b)` / `lowerThan($a, $b)` / `equalTo($a, $b)` | `$a > $b` / `$a < $b` / `$a == $b` as numbers |
| `higherThanOrEqualTo($a, $b)` / `lowerThanOrEqualTo($a, $b)` | `$a >= $b` / `$a <= $b` as numbers |
| `sum(...$numbers)` / `diff(...$numbers)` / `product(...$numbers)` / `quotient(...$numbers)` | Any amount of numbers (nested arrays flattened) added / subtracted / multiplied / divided from the first as a numeric string with the precision as its number of decimals, cut off only on the final result; `'0'` without a number |

Every method except `sum()`, `diff()`, `product()` and `quotient()` takes exactly two numbers. It throws an `InvalidArgumentException` for another number of arguments, a value that is not a `float`, an `int` or a numeric string, or a negative precision, a `DivisionByZeroError` for `divide()` or `quotient()` by zero and a `BadMethodCallException` for another method.

The precision is the `$precision` of the class, or the config `decimal.default-precision` (`3`) when it is `null`. For another precision, extend `Math`:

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

`php artisan make:math` generates such a class with the `@method` docblock for autocomplete:

```bash
php artisan make:math --class=Money --precision=2 --output=App\\Logic
```

| Option | Default |
|---|---|
| `--class` / `-c` | Asked when not given |
| `--precision` / `-p` | Asked when not given, then the config `decimal.default-precision` |
| `--output` / `-o` | Asked when not given, with the config `path.math` (`App\Logic`) as the default answer |

An existing file is kept and the command stops. A class named `Math` extends the package `Math` imported as `BaseMath`.

## Regex

`JundFauz\EloquentKompact\Regex\Regex` builds `preg_*` patterns. It is `Stringable`, so it can be passed to `preg_match()` directly:

```php
use JundFauz\EloquentKompact\Regex\Quantifier;
use JundFauz\EloquentKompact\Regex\Regex;

Regex::create('id')->exact();         // /^id$/
Regex::create()->startsWith('app');   // /^app/
Regex::create()->endsWith('_at');     // /_at$/
Regex::create()->contain(Quantifier::oneOrMore, Regex::create()->range('a', 'z')); // /[a-z]+/
```

| Method | Adds |
|---|---|
| `create($pattern = '')` | Starts with `$pattern` |
| `exact(...$parts)` | `^…$` |
| `startsWith(...$parts)` | `^…` |
| `endsWith(...$parts)` | `…$` |
| `group(...$parts)` | `(…)` around the pattern and the parts |
| `exceptWord($word)` | `(?!word)` |
| `contain($quantifier, ...$parts)` | `[…]` followed by the quantifier (`Quantifier::zeroOrMore`, `oneOrMore`, `zeroOrOne` or a string) |
| `range($from, $until)` | `from-until` |
| `before(...$parts)` | The parts in front of the pattern, e.g. `Regex::create('id')->group()->before('_')` → `/_(id)/` |
| `literal($letters)` | Appends the text as-is (not escaped), e.g. `Regex::create('a')->literal('b')` → `/ab/` |
| `match($sentence)` | `true` when the pattern matches `$sentence` |
| `build()` | The pattern with its `/` delimiters |
| `asStr()` | `build()` as a [`Str`](#str) |

## Helper functions

The helpers live in four namespaces, so import them first:

```php
use function JundFauz\EloquentKompact\is_all;
use function JundFauz\EloquentKompact\Compare\is;
use function JundFauz\EloquentKompact\Array\pull;
use function JundFauz\EloquentKompact\String\concat;
use const JundFauz\EloquentKompact\NEW_LINE;
```

Upgrading from an older major version? See [UPGRADE.md](UPGRADE.md) for the old name of every helper.

### Checks

In `JundFauz\EloquentKompact` (plus `is()` in `JundFauz\EloquentKompact\Compare`).

`is_not()`, `is_all()`, `is_any()`, `is_any_of()` and `is_all_of()` take a check by its name. The check is a function that returns a `bool`, found in this order: the name itself (`'defined'` → `defined()`), `is_` + the name (`'null'` → `is_null()`), then `array_is_` + the name (`'list'` → `array_is_list()`), then the same three in this package (`'app_local_or_test'` → `is_app_local_or_test()`), then in its `Compare` (`'is'` → `Compare\is()`), [string](#strings) and [array](#arrays) helpers (`'count_one'` → `Array\is_count_one()`, `'in'` → `Array\in()`). A name with the word `not` (in snake case) is the check without it, negated: `'not_null'` → `! is_null()`, `'not_in'` → `! Array\in()`, `'is_not_null'` → `! is_null()`, so `is_all('not_null', $a, $b)` checks `! is_null()` on every value. A function that returns something else is skipped, so `'file'` is `is_file()`, not `file()`. A name without such a function throws a `BadMethodCallException`.

These helpers, including `all()` and `any()`, call each `Closure` argument without parameters when they reach its check. For example, `any(int: 1, string: fn () => loadName())` skips `loadName()`. A shared closure in `is_all_of()` or `is_any_of()` runs once per check reached. Use `'callable'` or `'not_callable'` to check the closure itself.

Since 4.1, `is_all()` and `is_any()` accept one positional argument list per call when the check requires two or more arguments. A closure can supply the whole list or an individual argument. Nested arrays within a list stay intact. Each group is validated only when reached. A group that isn't a zero-based list or has too few arguments triggers `InvalidArgumentException`.

```php
use Illuminate\Support\Collection;
use function JundFauz\EloquentKompact\{is_all, is_any};

is_all('in', [$status, ['paid', 'sent']], [$role, ['admin', 'editor']]);

$invalid = is_any('not_a',
    [$records, Collection::class],
    fn () => [$records->first(), Ledger::class],
);
```

Here `not_a` negates PHP's `is_a()`. If `$records` is not a collection, `is_any()` returns `true` immediately and skips `first()`. An empty collection also returns `true` because its first item is `null`.

| Function | Result |
|---|---|
| `is_not($check, ...$arguments)` | The check is `false` for the value: `is_not('array', $value)` → `! is_array($value)`, `is_not('defined', 'FOO')` → `! defined('FOO')`. Every argument goes to the check, so `is_not('in', $needle, $haystack)` → `! in($needle, $haystack)` |
| `is_all($check, ...$values)` / `is_any($check, ...$values)` | Every call / at least one call passes. Checks with at most one required parameter flatten nested arrays, e.g. `is_all('null', $a, [$b])`. With no values the results are `true` / `false`. |
| `is_any_of($value, ...$checks)` | At least one of the checks is `true` for the value, stopping at the first one: `is_any_of($value, 'int', 'string')`. Extra parameters go in a named argument, the value first: `is_any_of($value, 'int', in: 'min,max')` → `is_int($value) \|\| in($value, 'min,max')` |
| `is_all_of($value, ...$checks)` | Every check is `true` for the value, stopping at the first `false` one; `true` without a check: `is_all_of($value, 'string', 'numeric')`. Named arguments like `is_any_of()` |
| `all(...$checks)` / `any(...$checks)` | Every check / at least one check is `true`, each one a named argument with its arguments, stopping early; `true` / `false` without a check: `all(method_exists: [$class, $method], same_with: [$a, $b])` |
| `is_all_type_of($type, ...$values)` / `is_any_not_type_of($type, ...$values)` | Every value has / at least one value has not the type, or one of the types, nested arrays included: `is_all_type_of(['int', 'string'], 1, 'a')` → `true`. The type is checked by PHP's own `is_` function, e.g. `'int'` → `is_int()` |
| `is_not_null($value)` | `! is_null()` |
| `not($condition)` | `! $condition` |
| `same_with($a, $b, $cast = null)` / `not_same_with($a, $b, $cast = null)` | `$a === $b` / `$a !== $b`. With a cast, both values are cast with it first: `same_with('5', 5, 'integer')` → `true` |
| `Compare\is($a, $b)` | `$a === $b` in `JundFauz\EloquentKompact\Compare`. The check helpers accept `'is'` / `'not_is'`. On Eloquent models, `'is'` calls `Model::is()`. |
| `same_with_one_of($value, ...$others)` | Whether `$value` is `===` to one of the others; `false` without others |
| `matches($comparison, $matchAll = true)` | Runs `same_with(...$payload)` across a list of comparison payloads (or `not_same_with()` when a trailing `'not'` element is appended), returning whether every (`$matchAll = true`) or at least one (`$matchAll = false`) matches; returns `$matchAll` when `$comparison` is empty: `matches([[$a, 1], ['5', 5, 'integer'], [$b, 2, 'not']])` → `true` |
| `cast_as($value, $cast = null)` | The value cast with a cast of Laravel (from a raw database value or a PHP array/object), like an attribute of a model: `cast_as('10.5', 'decimal:2')` → `'10.50'`, `cast_as('paid', Status::class)` → `Status::Paid`, `cast_as([1, 2], 'collection')` → `Collection`. A date cast gives a Carbon object (without needing a database connection). Without a cast the value is returned as it is |
| `null_if($condition, $value)` | Returns `null` if the condition is truthy and `$value` otherwise, e.g. `null_if($order->isCancelled(), $order->total)` |
| `null_if_not($condition, $value)` | `null` if `$condition` is falsy, or `$value`: `null_if_not($order->isFinished(), $order->total)` |
| `if_not_null($value, $then)` | `$then` if `$value` is not `null`, or `null`: `if_not_null($paidAt, 'Paid')`. `$then` is evaluated before the call, also when `$value` is `null`. `@experimental` |
| `is_app_local_or_test()` | Whether the app runs in the `local` or `testing` environment |
| `query($expression = '')` | Shorthand for `RawQuery::create($expression)`. Accepts a SQL string or an existing [`RawQuery`](#rawquery). Omit the argument to start with an empty expression. |

### Strings, paths and files

In `JundFauz\EloquentKompact`.

| Function | Result |
|---|---|
| `concat_by($delimiter, ...$values)` | Joined with the delimiter, e.g. one of the constants `path`, `word`, `schema`, `relation`, `snake` and `strip`: `concat_by(relation, 'posts', 'user')` → `'posts.user'`, `concat_by('-', 'a', 'b')` → `'a-b'` |
| `concat_between($delimiter, ...$values)` | Joins values with the delimiter and surrounds the result with it: `concat_between('-', 'a', 'b')` → `'-a-b-'` |
| `word_concat(...$values)` | Joined with a space |
| `snake_concat(...$values)` / `strip_concat(...$values)` | Joined with `_` / `-` |
| `schema_concat(...$values)` | Joined with `:` |
| `path_concat(...$values)` | Joined with `/` |
| `relation_concat(...$values)` | Joined with `.` |
| `namespace_concat(...$values)` | Joined with `\`, trimming the backslashes of each part |
| `namespace_trim($value)` | The value without `\` and `/` at the start and the end |
| `write_line(...$lines)` | Joined with a new line |
| `comment($sentence)` / `comment_doc($sentence = '')` | `// sentence` / ` * sentence`, a line of a docblock |
| `add_tab($sentence, $count = 1)` | The sentence indented with `$count` tabs of 4 spaces |
| `syntax($statement)` | The statement ended with `;` |
| `full_path_on_app($path)` | Absolute path inside `app/`, e.g. `App\Models` → `{app_path}/Models` |
| `add_extension($filename, $extension)` / `add_php_extension($filename)` | `filename.extension` / `filename.php` |
| `write_file($directory, $filename, $contents)` | Writes the file, replacing it when it exists |
| `is_file_exist($directory, $filename)` | Whether the file exists in the directory |
| `ensure_directory_exists($directory)` | Creates the directory and its parents when they do not exist |
| `create_php_content($namespace, $use, $class)` | The content of a PHP file: the open tag, the namespace, the imports and the class. `$use` is a class or a list of classes; `[Class::class => 'Alias']` imports it with an alias |
| `build_class($name, $content = '{}', $parent = '', $docblock = '')` | `class Name extends Parent {}`, with the docblock above it; the spaces at the end of every line are trimmed |
| `build_class_docblock($methods, $returnType = 'mixed', $isStatic = false, $parameters = '', $prefix = '')` | A class docblock with a `@method` line for every method. `$methods` is a list of names, or `name => return type` |
| `collect(...$values)` | A [`Builder\Collection`](#other-helpers) of one value, like Laravel's `collect()`, or of several values as its items: `collect(1, 2)` → `[1, 2]`. Without a value it is empty. Import it to use it instead of Laravel's |
| `collects($array, ...$methods)` | `chain()` on a [`Builder\Collection`](#other-helpers) of `$array`, returning a plain `array` when the last result is a `Collection`, a plain `string` when it is a `Stringable`, or what the last method returns otherwise: `collects(['a', null, 'b'], 'filterFilled', values: '')` → `['a', 'b']` |
| `chain($object, ...$methods)` | Calls the methods on `$object` one after another, each on what the previous one returned, and returns the last result. A positional string calls the method without arguments (`'snake'`; arrays passed without `...` are not flattened). A named argument (or an unpacked `[method => parameters]` array) passes its parameters through `wrap()`: one non-array value is one argument (`startsWith: 'is'`), a list passes several positional arguments (`replace: ['-', '_']`), an associative array passes named parameters to that method (`replace: ['search' => '-', 'replace' => '_']`), and a parameter that is itself an array is wrapped once more (`diff: [['not']]`, `swap: [['a' => 'b']]`). A `blank()` value (`''`, `' '`, `[]`, `null`) calls the method without arguments (`lower: ''`, `trim: []`), so parameterless methods can follow named arguments (where PHP forbids positional ones), and a single blank argument like `' '` must be wrapped as `[' ']`. A method name cannot appear twice as a named argument in one call |
| `object_compact($object, ...$properties)` | `[property => value]` for the given properties of any object, e.g. the columns of a model after casting; missing properties are `null` and loaded relations become arrays. A property can be given in an array, and a string key, in an array or as a named argument, is used as its alias: `object_compact($user, 'id', ['mail' => 'email'])` → `['id' => 1, 'mail' => '…']` |

The joining functions accept arrays too, which are flattened: `word_concat('a', ['b', ['c']])` → `a b c`.

### Arrays

In `JundFauz\EloquentKompact\Array`.

| Function | Result |
|---|---|
| `get(&$value, $default = null, $cast = null)` | `$value ?? $default` without a warning for a missing array key, also nested or on `null`: `get($config['token'], [])`. Without a default it gives `null`. With a cast the result is cast with `cast_as()`: `get($row['qty'], 0, 'integer')`. The value is taken by reference, so it has to be a variable or an array item, and a missing key is added to the array as `null` |
| `array_get_as_collection(&$value, $default = null)` | `get()` as a [`Builder\Collection`](#other-helpers) |
| `get_or($array, ...$keys)` | The first value that is not `null`, in the order of the keys; dot notation is supported and missing keys are skipped |
| `get_array_list($array)` | The items with an `int` key, keeping the keys: `get_array_list(['a', 'k' => 'b'])` → `[0 => 'a']` |
| `pull(&$array, ...$keys)` | Removes the keys and returns the value of one key, or `[key => value]` for several; dot notation is supported |
| `pull_list(&$array, ...$keys)` | `pull()`, but several keys give a list in the given order, e.g. for `[$name, $email] = pull_list($data, 'name', 'email')` |
| `compact($array, ...$keys)` | `[key => value]` for the given keys of the array, `null` for a missing one. Keys can be given in an array, and a string key, in an array or as a named argument, is used as its alias: `compact($data, 'a', ['x' => 'b'])` or `compact($data, 'a', x: 'b')` → `['a' => …, 'x' => $data['b']]` |
| `compact_and_unset(&$array, ...$keys)` | `compact()` that also unsets the given keys from the array. The array is taken by reference, so it has to be a variable |
| `unset_many(&$array, ...$keys)` | Unsets multiple keys from an array. Keys can also be grouped in nested arrays, e.g. `unset_many($data, 'a', ['b', ['c']])`. |
| `assign_as($value, ...$keys)` | `[key => value]` with the same value for every key, e.g. `assign_as(1, 'a', 'b')` → `['a' => 1, 'b' => 1]`; `[]` without keys |
| `map($array, $callable)` | Pass the array first, e.g. `map($array, fn ($value, $key) => "$key=$value")`. Returns a list. A `null` callback gives a list of `[value, key]` pairs |
| `flat(&$array)` | Flattens the array in place |
| `wrap($value)` | Laravel's `Arr::wrap()`: the value as an array, `[]` for `null` |
| `simple_wrap($value)` | The value as an array when it is not one, keeping `[null]` for `null` |
| `cast($value, $delimiter = null)` | The items of a collection, a string or a `Stringable` split by `$delimiter` when it is given (`cast('a,b', ',')` → `['a', 'b']`), or `wrap()` of any other value |
| `filter($array, $callback = null)` | `array_filter()` that also passes the key (`fn ($value, $key)`), keeping the keys |
| `filter_filled($array)` | The values that are Laravel's `filled()`, keeping the keys: `null`, blank strings and empty arrays or collections are removed; `0`, `'0'` and `false` are kept |
| `filled(&$data)` / `blank(&$data)` | Apply Laravel's rules to a value such as `$array['key']`. For a missing key, `filled($array['key'])` returns `false` and `blank($array['key'])` returns `true` without a warning. Passing the element by reference creates the missing key with value `null`. Both `0` and `false` count as filled |
| `key_change(&$array, $oldKeyOrKeyPairs, $newKey = null)` | Rename one key with `key_change($data, 'a', 'x')` or several with `key_change($data, ['a' => 'x', 'b' => 'y'])`. Renames run in order and overwrite existing destinations. A missing source triggers PHP's `Undefined array key` warning |
| `key_values($array)` | `[key, value]` of an array with one item; with several items, every key and then every value in one flat list |
| `normalize($list)` | The item of a list with one item, or the list as it is. The list needs numeric keys from `0` |
| `merge(...$arrays)` | `array_merge()` of the arrays |
| `merge_mixed($values)` | The strings and arrays of `$values` merged into one array: a string with an `int` key becomes a list item, a string with a string key keeps that key, and the items of an array are merged with `array_merge()` |
| `merge_as_array(...$values)` | Associative arrays, associative collections and named arguments (`key: $value` as `['key' => $value]`) merged with their keys, where a later key wins and nested values stay as they are: `merge_as_array(['a' => 1], b: 2)` → `['a' => 1, 'b' => 2]`. `null`, blank strings and empty arrays passed positionally are ignored there. With any other value next to them, every value goes in one flat list, nested arrays and collections included; keys are dropped and `null` is kept: `merge_as_array(['a' => 1], 'x')` → `[1, 'x']` |
| `is_associative($value)` | Whether the value is an array that is not a list, so also `[5 => 'x']`; `[]` is not |
| `is_array_or_collection($value)` | Whether the value is an array or a Laravel `Collection` |
| `is_count($value, $howMany)` | Whether the array or `Countable` has `$howMany` items |
| `is_count_zero($value)` / `is_count_one($value)` / `is_count_many($value)` | Whether the array or `Countable` has no item / one item / more than one item |
| `in($needle, $haystack, $strict = false, $delimiter = ',')` | `in_array()` for an array, a collection, or a string or `Stringable` split by `$delimiter`: `in('max', 'min,max')` → `true` |
| `arrs($array, ...$methods)` | Chains static methods of Laravel's `Arr` on `$array`, passing the current array as the first argument of each call, with named and `blank()` arguments handled like [`chain()`](#strings-paths-and-files): `arrs(['a' => 1, 'b' => null], only: [['a', 'b']], whereNotNull: '')` → `['a' => 1]` |

### Strings

In `JundFauz\EloquentKompact\String`.

| Function | Result |
|---|---|
| `concat(...$values)` | Joined without a delimiter. Arrays and collections are flattened: `concat('a', ['b', collect(['c'])])` → `abc` |
| `empty_if_false($condition, $value)` | `$value`, or `''` if `$condition` is falsy, like [`Str::emptyIfFalse()`](#str) |
| `constant($class, $constant)` | `Class::Constant`, e.g. for `defined()` or PHP's `constant()` |
| `stringify($array)` | Every value cast to a `string`, nested arrays included, keeping the keys; `null` and `false` become `''` |
| `rtrim_multiline($value, $characters = " \n\r\t\v\0")` | `rtrim()` on every line. `@experimental` |
| `str($method, ...$parameters)` | A static method of Laravel's `Str` by its name, in camel or snake case: `str('replace_first', 'a', 'b', 'aa')` → `Str::replaceFirst('a', 'b', 'aa')` → `'ba'`. A method that Laravel's `Str` does not have is called on this package's [`Str`](#str) of the first parameter, and the string comes back: `str('add_at_start', 'b', 'a')` → `'ab'`. A plural name runs the singular method on every parameter: `str('camels', 'a_b', 'c_d')` → `['aB', 'cD']`. An unknown method throws a `BadMethodCallException` |
| `strs($string, ...$methods)` | [`chain()`](#strings-paths-and-files) on this package's [`Str`](#str) of `$string`, returning the plain `string` when the last result is a `Stringable`, or what the last method returns otherwise: `strs('  a ', 'trim', 'upper')` → `'A'`, `strs('isDirty', 'snake', startsWith: 'is')` → `true`, `strs($name, removeStart: 'has', lower: '', singular: '', sameWith: 'scrap')` → `bool`, `strs('foo', ...['swap' => [['foo' => 'bar']]])` → `'bar'`. Method names are called directly on `Str` (camelCase, unlike `str()`) |

### Constants

In `JundFauz\EloquentKompact`: `NEW_LINE` (`"\n"`), `DISTANCE_LINE` (`"\n\n"`), `NAMESPACE_DELIMITER` (`\`), `PATH_DELIMITER` (`/`) and `TAB` (4 spaces).

## Other helpers

- `Helper\Concat` joins strings and nested arrays with the delimiter mapped in `Concat::$tokens` (`path` `/`, `word` `' '`, `schema` `:`, `relation` `.`, `snake` `_`, `strip` `-`; custom entries can be added to `Concat::$tokens`), throwing a `BadMethodCallException` for an unknown method:

  ```php
  use JundFauz\EloquentKompact\Helper\Concat;

  Concat::relation('posts', ['user', 'name']); // 'posts.user.name'
  Concat::strip('order', 'item');              // 'order-item'
  ```

- `Relation\Arrange::relation($column, ...$models)` / `relations(...)` build a relation path from model classes (singular / plural), returning a `string`:

  ```php
  Arrange::relations('name', User::class, Post::class); // users.posts.name
  Arrange::relation('', User::class, 'roles');          // user.roles
  Arrange::relation('name', ['latest' => Post::class]); // latestPost.name
  ```

- `Builder\Relation` builds the same paths with a chain read from left to right. The column given to `arrange()` always comes last:

  ```php
  use JundFauz\EloquentKompact\Builder\Relation;

  Relation::arrange('name')->relations(Post::class)->relation(User::class)->build(); // posts.user.name
  Relation::arrange()->relations(Post::class)->relation('comments')->build();        // posts.comments
  Relation::arrange('name')->relation(['latest' => Post::class])->build();           // latestPost.name
  ```

  Every method returns a new `Relation`. It is a query `Expression`, but Eloquent's `with()`, `load()` and `loadMissing()` only take strings, so call `build()`, cast it to a `string`, or pass the list through [`String\stringify()`](#strings) for them: `$user->loadMissing(stringify([$relation, $other]))`. Its name is the same as Eloquent's `Relation`; import one of them with an alias if a file needs both.

- `Builder\Collection` extends Laravel's `Collection` with `filterFilled()`, `deleteNull()`, `sumAndCompact(...$columns)`, `getOr(...$keys)`, `getOrWithDefault($default, ...$keys)`, `getOrWithDefaultAsCollection($default, ...$keys)`, `normalFilter($callback)` and `implodeAsStr($value = '', $glue)` (Laravel's `implode()` as a [`Str`](#str)), built on `Array\filter_filled()` and `Array\get_or()`. These methods, and Laravel's `get()`, `before()` and `after()`, return a string value or default as a [`Str`](#str) and an array as a `Collection`; other values are returned as they are. Laravel's methods keep the class through the chain. Its name is the same as Laravel's `Collection`; import one of them with an alias if a file needs both.

  ```php
  use function JundFauz\EloquentKompact\collect;

  $data = collect(['nickname' => null, 'name' => 'Ana', 'tags' => ['a', 'b']]);

  $data->filterFilled()->keys()->all();                      // ['name', 'tags']
  $data->deleteNull()->keys()->all();                        // ['name', 'tags']
  collect([['qty' => 2], ['qty' => 3]])->sumAndCompact('qty'); // ['qty' => 5]
  collect([['price' => '1.555'], ['price' => '1.555']])->sumUsing(Money::class, 'price'); // '3.11'
  collect([['qty' => 2], ['qty' => 3]])->whereSameWith(['qty' => 2], 'qty'); // Keeps the first row
  $data->getOr('nickname', 'name')->upper()->toString();     // 'ANA'
  $data->getOr('tags');                                      // Collection ['a', 'b']
  $data->get('name');                                        // Str 'Ana'
  $data->getOrWithDefault('Guest', 'nickname');              // Str 'Guest'
  $data->getOrWithDefaultAsCollection('Guest', 'nickname');  // Collection ['Guest']
  collect(['a', 'b'])->implodeAsStr(', ')->upper();          // Str 'A, B'
  ```

  `normalFilter($callback)` is `array_filter()` with the value only, so a PHP function such as `'is_string'` can be the callback; Laravel's `filter()` also passes the key, which a PHP function rejects with an `ArgumentCountError`.

  `sumUsing($math, $column)` passes the column values to the selected [Math](#math) class. The example uses `Money` with two decimal places. Only the final total is truncated. An empty collection returns `'0'`.

  `deleteNull()` only removes `null`, keeping the keys, while `filterFilled()` also removes blank strings and empty arrays or collections. Both return a new collection and leave the original as it is.

  A `Str` is an object, so an empty string is truthy: compare with `->isEmpty()` or `->toString()` rather than `if ($value)`.

- `Model\Collection` extends Eloquent's `Collection` with the same methods and `firstAndCompact(...$columns)`, and is what `KompactModel`, `KompactUser` and `KompactPivot` results use (`all()`, `get()`, relations, `with()`, `load()`):

  ```php
  Post::all()->sumAndCompact('views');        // ['views' => 120]
  $posts->whereSameWith($post, 'tenant_id', ['author_id']); // Match both columns in memory
  Post::all()->firstAndCompact('id', 'name'); // ['id' => 1, 'name' => 'First'] of the first model, or null values if there is none
  Post::all()->find(1);                       // Eloquent's methods are still there
  Post::all()->get(99, 'none');               // Str 'none'
  ```

  Results that are not models become a `Builder\Collection`, since many methods of Eloquent's collection expect models: `pluck()`, `keys()`, `map()` to other values, and `Post::pluck()`, which goes through [`Model\Builder`](#builder). So `Post::all()->pluck('name')->get(0)` is a `Str`, while `first()` stays a `string`. `DB::table()->pluck()` still gives Laravel's `Collection`.

- `Cast\UuidCast` casts an attribute to and from a `Ramsey\Uuid\UuidInterface`.
- Error messages and `Convert::booleanToString()` are translated in English and Indonesian.

## AI-assisted development

This package is developed with AI assistance, using Claude. The test suite runs on CI for every push and pull request, against each supported PHP and Laravel version.
