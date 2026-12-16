# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [4.1.0] - 2026-12-16

### Added

- `is_all()` and `is_any()` now accept one argument list per call for checks with two or more required parameters, including `is_a`, `not_a`, `in` and `same_with`. Nested arrays stay intact within each list.
- A closure can supply a whole argument list or a single argument. Both helpers stop as soon as the result is known, skipping later closures and list validation.

### Documentation

- Updated both READMEs and PHPDoc with the argument list rules. The READMEs show how to check a collection before accessing its first item.

### Tests

- Covered type checks, negation, nested arrays, optional arguments, lazy evaluation, invalid lists and calls without values.

## [4.0.0] - 2026-12-16

### Added

- Added `Array\filled()` and `Array\blank()` to check values at array keys using Laravel's rules, treating missing keys as blank.
- Added support for multiple old-to-new key pairs in `Array\key_change()`.

### Changed

- Named checks evaluate closure arguments without parameters when each check runs. Functions ending in `_callable`, including `is_callable`, receive the original closure.
- Renamed the second parameter of `Array\key_change()` from `$oldKey` to `$oldKeyOrKeyPairs`. Update named arguments accordingly.

### Removed

- Removed the callback-first form of `Array\map()`. Pass the array first and the callback or `null` second.
- Removed the `nullIf()` alias. Use `null_if()` instead.

### Documentation

- Updated both READMEs with the new check behavior and array helper signatures.
- Added migration examples for 3.x users in [English](https://github.com/jund-fauz/eloquent-kompact/blob/v4.0.0/UPGRADE.md) and [Indonesian](https://github.com/jund-fauz/eloquent-kompact/blob/v4.0.0/UPGRADE.id.md).

### Tests

- Covered closure evaluation, short-circuiting, callable checks, array-first mapping, missing and present array keys, and batch key renaming.

## [3.30.0] - 2026-12-14

### Added

- Added `sumUsing($math, $column)` to Kompact collections to sum a column using the decimal precision of the selected `Math` class.

### Documentation

- Documented `sumUsing()` with a two-decimal example in both READMEs.

### Tests

- Covered final total precision, empty collections and Eloquent model attributes.

## [3.29.0] - 2026-12-14

### Added

- Added `StaticH::pluralFrom()` to build a relation path through singular model names ending with the calling model's plural name.

### Documentation

- Documented `pluralFrom()` in the English and Indonesian READMEs.

### Tests

- Covered `pluralFrom()` with model classes, literal relation names, prefixes and no arguments.

## [3.28.0] - 2026-12-14

### Added

- Added the `query()` helper as shorthand for `RawQuery::create()`.

### Documentation

- Documented `query()` in the English and Indonesian READMEs.

### Tests

- Covered `query()` with no arguments, a SQL string and an existing `RawQuery` expression.

## [3.27.0] - 2026-12-14

### Added

- Added `whereSameWith()` to Kompact collections to filter items by matching all selected columns against a model or array.
- Added `StaticH::qualifyMany()` to qualify multiple columns as an ordered list of `RawQuery` expressions.

### Documentation

- Added examples of both methods to the English and Indonesian READMEs.

### Tests

- Covered model and array comparisons, key preservation, nested column lists, aliases and empty column lists.

## [3.26.1] - 2026-12-14

### Fixed

- `make:ide-helper` now uses the related model's collection class for plural relation properties. Generic annotations on `Model\Collection` preserve the related model type for IDE autocomplete.

### Documentation

- Documented collection autocomplete in both READMEs.

### Tests

- Covered generated property types for Kompact, standard Eloquent and custom collections across `hasMany`, `belongsToMany` and `morphMany` relations.

## [3.26.0] - 2026-12-14

### Added

- Added `StaticH::pluralRelationTo()` to pluralize only the calling model in a relation path, and `StaticH::singularFrom()` to end a plural relation path with the calling model's singular name.

### Documentation

- Documented the new relation path helpers in `README.md` and `README.id.md`.

### Tests

- Added `StaticHTest` coverage for `pluralRelationTo()` and `singularFrom()`.

## [3.25.0] - 2026-12-14

### Added

- Added `Operator::In` support to `RawQuery::compare()` and `RawQuery::where()`, wrapping the right-hand values or subquery in parentheses.

### Documentation

- Documented `Operator::In` support in `README.md` and `README.id.md`.

### Tests

- Added `RawQueryTest` coverage for `Operator::In` with value lists and subqueries in `compare()` and `where()`.

## [3.24.0] - 2026-12-14

### Added

- Added `Array\unset_many()` to remove multiple keys from an array, including keys grouped in nested arrays.

### Documentation

- Documented `Array\unset_many()` in `README.md` and `README.id.md`.

### Tests

- Added `FunctionsTest` coverage for `unset_many()` with nested keys and no keys.

## [3.23.0] - 2026-12-12

### Added

- Added `RawQuery::rowNumber()` to build a `ROW_NUMBER() OVER(...)` window expression.

### Documentation

- Documented `rowNumber()` in `README.md` and `README.id.md`.
- Clarified that `nullIfSameWith()` replaces the former `NULLIF()` behavior of `replaceIfNull()`.

### Tests

- Added `RawQueryTest` coverage for `rowNumber()` with empty, string, and `RawQuery` window clauses.

## [3.22.0] - 2026-12-12

### Added

- Added `RawQuery::nullIfSameWith()` to return `NULLIF()` for the current expression and another column or expression.

### Documentation

- Documented `nullIfSameWith()` in `README.md` and `README.id.md`.

### Tests

- Added `RawQueryTest` coverage for `nullIfSameWith()` with string and `RawQuery` operands.

## [3.21.0] - 2026-12-12

### Added

- Added `StaticH::qualifyTo()` to build a grammar-wrapped column path through the tables of the calling model and additional models.

### Documentation

- Documented `qualifyTo()` in `README.md` and `README.id.md`.

### Tests

- Added `StaticHTest` coverage for a qualified column path through multiple model tables.

## [3.20.0] - 2026-12-12

### Added

- `StaticH::pluralTo()` now starts the relation path with the calling model, matching the documented examples while avoiding duplication when the calling class is explicitly passed first.

### Documentation

- Clarified how `pluralTo()` builds paths in `README.md` and `README.id.md`.

### Tests

- Added `StaticHTest` coverage for `pluralTo()` with an implicit starting model, no further models, and an explicitly repeated starting class.

## [3.19.0] - 2026-12-12

### Changed

- **Breaking:** Corrected `RawQuery::replaceIfNull()` to match its name: it now uses `COALESCE()` to return the first non-null value, rather than `NULLIF()`, which turns a matching value into `NULL`. It also accepts multiple fallback expressions.

### Documentation

- Updated `replaceIfNull()` documentation and examples in `README.md` and `README.id.md`.

### Tests

- Updated `RawQueryTest` to cover `replaceIfNull()` with one and multiple fallback values, including a nested expression.

## [3.18.0] - 2026-12-11

### Added

- `RawQuery::then()` appends a column expression to the current expression, separated by a comma.

### Documentation

- Documented `RawQuery::then()` in `README.md` and `README.id.md`.

### Tests

- Added `RawQueryTest` coverage for `then()` with string and `RawQuery` operands.

## [3.17.0] - 2026-12-11

### Added

- `RawQuery::select()` accepts arrays for columns and tables, with associative keys used as aliases.
- `RawQuery::join()` and `RawQuery::on()` append join clauses to a query expression.

### Documentation

- Documented array-based `select()` and the `join()->on()` chain in `README.md` and `README.id.md`.

### Tests

- Added `RawQueryTest` coverage for aliased columns and tables and `join()->on()`.

## [3.16.0] - 2026-12-11

### Added

- `StaticH::pluralTo()` builds a plural relation path from model classes and relation names.
- `StaticH::withColumnsTo()` builds an eager-load string for a relation path limited to selected columns.

### Documentation

- Documented `pluralTo()` and `withColumnsTo()` in `README.md` and `README.id.md`.

### Tests

- Added coverage for `pluralTo()` and `withColumnsTo()` in `StaticHTest`.

## [3.15.0] - 2026-12-11

### Added

- `StaticH::withColumns()` returns an eager-load string for the model's singular relation name limited to the given columns, e.g. `user:id,name`.

### Documentation

- Documented `withColumns()` in `README.md` and `README.id.md`.

### Tests

- Updated `StaticHTest` to cover `withColumns()`.

## [3.14.0] - 2026-12-10

### Added

- `Str::isNumeric()` checks whether the value is numeric using PHP's `is_numeric()`.

### Documentation

- Documented `Str::isNumeric()` in `README.md` and `README.id.md`.

### Tests

- Updated `StrTest` to cover `isNumeric()`.

## [3.13.0] - 2026-12-10

### Added

- `Regex::literal()` appends text to the pattern as-is (not escaped).
- `Regex::match()` returns whether the built pattern matches a sentence.

### Documentation

- Documented `Regex::literal()` and `Regex::match()` in `README.md` and `README.id.md`.

### Tests

- Updated `RegexTest` to cover `literal()` and `match()`.

## [3.12.0] - 2026-12-09

### Changed

- `ColumnCreator::Timestamp` (`_at`) now maps to Eloquent's `datetime` cast in `ColumnCreator::castOf()`.
- `AutoCast::resolveAutoCasts()` now inspects every column of the table via `ColumnListing::of()` instead of only `$this->getFillable()`, so non-fillable token columns (including custom `*_at` timestamps) are also auto-cast.
- Decoupled `AutoCast` from `AutoFillable`; `Kompact` now includes `AutoFillable` directly.

### Documentation

- Updated `Column naming convention` and `AutoCast` sections in `README.md` and `README.id.md` to reflect `datetime` auto-casting for `ColumnCreator::Timestamp` (`_at`) and table-wide column casting.

### Tests

- Updated `AutoCastTest` and `CreatorTest` to cover `datetime` casting for `*_at` columns (including non-fillable columns and `create`/`update` round-trips).

## [3.11.0] - 2026-12-09

### Changed

- `Column\Config::apply()` now also matches and merges payloads keyed by a column's plain name (without its column-type token, via `ColumnCreator::getPlainColumnName()`) alongside the exact column name.

### Documentation

- Updated `Config::apply()` documentation in `README.md` and `README.id.md` to cover plain column name matching.

### Tests

- Added coverage for `Config::apply()` matching plain column names and merging exact and plain modifier payloads in `ConfigTest`.

## [3.10.0] - 2026-12-07

### Added

- `Convert::numberToLetter()` to convert a 1-based positive integer into its spreadsheet-style uppercase letter representation (`1` → `'A'`, `27` → `'AA'`), throwing `InvalidArgumentException` for values `<= 0`.

### Documentation

- Documented `Convert::numberToLetter()` in `README.md` and `README.id.md`.

### Tests

- Added coverage for `Convert::numberToLetter()` (single/multi-letter outputs and non-positive input exception) in `ConvertTest`.

## [3.9.0] - 2026-12-03

### Added

- `AdditionalQueries::incrementFrom()` and `AdditionalQueries::decrementFrom()` to increment or decrement model columns from matching truthy values in an array or `Model` (flattening nested column arrays).

### Changed

- `AdditionalQueries::compactId()` now accepts an optional `?string $customRelation` parameter to override the resulting foreign-key name (used as-is when already a relation column, or converted via `Convert::modelToColumn()`).

### Documentation

- Documented `AdditionalQueries::compactId()` custom relation support, `incrementFrom()`, and `decrementFrom()` in `README.md` and `README.id.md`.

### Tests

- Added coverage for `AdditionalQueries::compactId()` custom relation arguments, `incrementFrom()`, and `decrementFrom()` in `AdditionalQueriesTest`.

## [3.8.0] - 2026-12-02

### Added

- `Model\Builder::updateMany()` to merge non-empty associative arrays and update matching query records (returns `false` when no data is given or any entry is a list).
- `Model\Builder::options()` to return a `[$primaryKeyColumn => $columnToShow]` associative array from a query or relation.

### Documentation

- Documented `Model\Builder::updateMany()` and `Model\Builder::options()` in `README.md` and `README.id.md`.

### Tests

- Added coverage for `Model\Builder::updateMany()` and `Model\Builder::options()` in `BuilderTest`.

## [3.7.0] - 2026-12-02

### Changed

- `Array\compact()` and `Array\compact_and_unset()` now accept arrays of keys (including associative `[alias => key]` arrays) in addition to strings and named arguments.

### Documentation

- Updated `Array\compact()` documentation in `README.md` and `README.id.md` to cover array and `[alias => key]` arguments.

### Tests

- Added coverage for `Array\compact()` and `Array\compact_and_unset()` with list arrays, associative alias arrays, and mixed arguments.

## [3.6.0] - 2026-12-02

### Changed

- `Array\map()` now accepts arguments in `($array, $callable)` order in addition to the legacy `($callable, $array)` order.
- `Model\Builder::whereSameWith()` now accepts an `array` in addition to a `Model` (missing keys resolve to `null`).

### Documentation

- Updated `Array\map()` parameter order and `Model\Builder::whereSameWith()` array support documentation in `README.md` and `README.id.md`.

### Tests

- Added coverage for `Array\map()` with `($array, $callable)` order, `null` callbacks, and array callables.
- Added coverage for `Model\Builder::whereSameWith()` with arrays and missing array keys.

## [3.5.0] - 2026-11-30

### Added

- `AdditionalQueries::options()` static helper returning a `[$primaryKeyColumn => $columnToShow]` associative array (keyed by `'id'` by default).

### Documentation

- Documented `options()` in `README.md` and `README.id.md`.

### Tests

- Added coverage for `AdditionalQueries::options()` with default `'id'` key, custom key column, and empty tables.

## [3.4.0] - 2026-11-30

### Added

- `RawQuery::and()` and `or()` combine SQL conditions, with an optional argument to wrap both conditions in parentheses.

### Documentation

- Documented the logical condition methods in `README.md` and `README.id.md`.

### Tests

- Added coverage for `and()`, `or()` and explicit condition grouping.

## [3.3.0] - 2026-11-30

### Added

- `RawQuery::alter()` and `addConstraint()` for building `ALTER TABLE ... ADD CONSTRAINT ... CHECK (...)` expressions.

### Fixed

- Prevent duplicate Blueprint and Builder autocomplete entries by registering their generated stubs only once; `ide.json` now contains only dynamic relation mixins.

### Documentation

- Documented the new `RawQuery` DDL methods in `README.md` and `README.id.md`.

### Tests

- Added `RawQuery` DDL expression coverage and updated IDE helper expectations to use the current Artisan command name.

## [3.2.0] - 2026-11-29

### Added

- `safeUpdate()`, `safeDelete()` and `safeCreate()` Eloquent builder macros, registered automatically by the service provider so bulk operations fire model events and observers. Use `safeCreate()` to insert many rows through Eloquent while retaining per-model events and observers; PhpStorm and Laravel Idea autocomplete is available via `make:ide-helper`.
- `matches()` helper for evaluating multiple `same_with()` / `not_same_with()` comparison payloads at once.
- `Compare\is()` strict identity helper in `JundFauz\EloquentKompact\Compare`, also resolvable by name (`'is'` / `'not_is'`) in dynamic check helpers.
- `Array\is_count()` helper for checking whether an array or `Countable` has an exact item count.

### Documentation

- Documented `safeUpdate()`, `safeDelete()`, `safeCreate()`, `matches()`, `Compare\is()` and `Array\is_count()` in `README.md` and `README.id.md`.

### Tests

- Added coverage for `safeUpdate()`, `safeDelete()`, `safeCreate()`, their generated IDE helper entries, `matches()`, `Compare\is()` and `Array\is_count()`.

## [3.1.2] - 2026-11-28

### Fixed

- `make:ide-helper` now emits plural autocomplete for `pcs` (`pcss`), `string` (`strings`) and `morphs` (`morphss`), and for methods with a union return type such as `createForeignIds`.
- `Blueprint::createForeignId()` now returns `ForeignIdColumnDefinition|ColumnDefinition` and applies `constrained()` before returning the column.

### Tests

- Added coverage for `strings`, `pcss` and `morphss` in generated helper output, and updated the `createForeignId` return type assertion.

## [3.1.1] - 2026-11-28

### Fixed

- `make:ide-helper` now emits a PhpStorm-visible `Blueprint` stub so `Ctrl+Space` suggests helper methods and plural calls inside schema callbacks.

### Documentation

- Clarified that generated autocomplete supports PhpStorm and Laravel Idea.

### Tests

- Added coverage for the PhpStorm `Blueprint` stub in generated helper output.

## [3.1.0] - 2026-11-27

### Added

- `make:ide-helper` generates IDE autocomplete for the public helper methods on `Schema\Blueprint` and their supported plural calls, and registers the mixin for Laravel's schema `Blueprint`.
- `concat_between($delimiter, ...$values)` joins values with the delimiter and surrounds the joined result with it.

### Documentation

- Documented generated `Schema\Blueprint` autocomplete and `concat_between()` in both READMEs.

### Tests

- Added coverage for generated blueprint method and plural-call autocomplete, mixin registration, and `concat_between()`.

## [3.0.0] - 2026-11-27

A major release: all helpers and `AdditionalQueries` methods deprecated in `2.x` are removed, the generating Artisan commands move to `make:*`, and `EloquentKompactServiceProvider` binds `Schema\Blueprint` for migration helpers and plural column calls. See [UPGRADE.md](UPGRADE.md) for every removed helper/method and its replacement.

### Added

- `Schema\Blueprint`: extends Laravel's `Blueprint` (automatically bound to `Illuminate\Database\Schema\Blueprint` in `EloquentKompactServiceProvider`) with direct column helpers (`stringCastsEnum()`, `stringCastsArray()`, `gram()`, `pcs()`, `quantity()`, `percentage()`, `createForeignId()`, `completeTimestampColumns()`, `createTimestamp()`, `booleanCol()`, `viewedId()`) and dynamic plural calls (`strings()`, `grams()`, `quantities()`, `createForeignIds()`, `booleans()`, `times()`, …) backed by `Config::apply()`.
- `Model\Traits\ViewedId` (included in `Kompact` / `KompactModel` / `KompactUser`): `getPrefixId()` (`null` by default) and `getSourceColumnNameForViewedId()` (`'id'` by default), read by `Schema\Blueprint::viewedId()`.
- `customCompact()`, `assignSelfToReal()` and `assignSelfToRealIf()` on `AdditionalQueries` for `real_*` columns.
- Custom foreign keys and endpoint aliases in `KompactPivot::$pivotBetween` (`[foreignKeyOrStem => Model::class]`, `[foreignKeyOrStem => [Model::class, 'alias']]` and `['alias' => [Model::class, foreignKeyOrStem]]`, exposed via `KompactPivot::pivotEndpoints()`), resolving `belongsTo` on the pivot, `hasMany` / `hasOne` from parent models to the pivot, `belongsToMany` across custom foreign keys and aliases, and `make:ide-helper` mixins.
- Built-in `'categorical'` (`categorical()` → `'categorical_id'`) and `'viewed'` (`viewed()` → `'viewed_id'`) entries in `Column\Builder\Concerns\RelationBuilder`'s own `private static` default list, preserved when subclasses define `protected static array $relation = [...]`.
- `protected static bool $includeSoftDeletedData = false` (and `includesSoftDeletedData()`) on `AutoRelation`: when `true` on a soft-deletable model, dynamic relations pointing to that model (`belongsTo`, `hasOne`, `hasMany`, `morphMany` and `belongsToMany`) apply `withTrashed()`.
- `Model\ModelCache::flush()`: clears the centralized in-memory caches for `AutoFillable`, `AutoCast`, `AutoRelation` and `KompactPivot`, and runs automatically on `MigrationsEnded`. `flushKompactCache()` delegates to it.
- `if($condition, $column)` on `AdditionalQueries`: runs a single check by name on one column, e.g. `$order->if('blank', 'note')`.
- `collects($array, ...$methods)`: chains methods on a `Builder\Collection` of `$array` via `chain()`, returning a plain `array` for a `Collection`, a plain `string` for a `Stringable`, or the last result as is.
- `Array\arrs($array, ...$methods)`: chains static methods of Laravel's `Arr` on `$array`, passing the current array as the first argument of each call.
- `Array\simple_wrap($data)`: wraps a non-array value in `[...]`, keeping `[null]` for `null` instead of `[]`.
- `snake_concat(...$values)`, `strip_concat(...$values)` and the `strip` (`'-'`) delimiter constant: join strings and nested arrays with `'_'` and `'-'`.
- `Helper\Concat`: static delimiter-based string joiner (`path()`, `word()`, `schema()`, `relation()`, `snake()`, `strip()`) backed by `Concat::$tokens`.

### Changed

- **Breaking:** renamed the generating Artisan commands to `make:*`: `kompact:column-builder` → `make:column-builder`, `kompact:ide-helper` → `make:ide-helper` and `make:kompact-math` → `make:math`.
- **Breaking:** `EloquentKompactServiceProvider` binds `Illuminate\Database\Schema\Blueprint` to `JundFauz\EloquentKompact\Schema\Blueprint` (custom application `Blueprint` subclasses should extend `JundFauz\EloquentKompact\Schema\Blueprint`).
- `sameWith()` on `AdditionalQueries` accepts an array of allowed values, matching when the attribute equals one of its items (with `$cast` applied to each), unless the attribute itself is an array.
- `chain()` (and `String\strs()`, `collects()`, `Array\arrs()`) calls a named method without extra arguments when its value is `blank()` (`''`, `' '`, `[]`, `null`), so parameterless methods can follow named arguments.
- `object_compact()` builds the result array directly in a loop instead of instantiating a `Collection`, while still converting `Arrayable` values to arrays.
- Named checks in `all()`, `any()`, `is_any_of()` and `is_all_of()` unwrap parameters with `Array\simple_wrap()` so a `null` argument is preserved as `[null]`, and `execute_what_function()` caches negation parsing per check name alongside function resolution.

### Removed

- **Breaking:** deprecated helper functions `model_compact()`, `String\before_last()`, `String\lower()`, `String\upper()`, `not_in()`, `not_in_array()`, `is_all_not()` and `is_any_not()`.
- **Breaking:** deprecated `AdditionalQueries` methods `matchAndDirty()`, `sameWithAndDirty()`, `notSameWithAndDirty()`, `sameWithOtherAndDirty()`, `sameWithOtherOrAndDirty()`, `notSameWithOtherAndDirty()`, `notSameWithOtherOrAndDirty()`, `isMorphModelSameAndDirty()`, `isBlankAndDirty()`, `isFilledAndDirty()`, `isNullAndDirty()`, `isNotNullAndDirty()`, `wereChanged()`, `wereNotChanged()`, `sameWithOtherOr()`, `notSameWithOther()`, `notSameWithOtherOr()`, `notSameWith()`, `getManyVia()`, `assignIfBlank()`, `assignIfNull()`, `assignIfBlankFrom()` and `assignIfNullFrom()`.

### Fixed

- Centralized the in-memory caches of `AutoFillable`, `AutoCast`, `AutoRelation` and `KompactPivot` into `ModelCache`, so models using `Kompact` or individual traits on custom parent classes are also flushed after migrations.
- `cast_as()` handles PHP arrays, objects (`Carbon`, `Collection`, `UuidInterface`, `Stringable`, `BackedEnum`), inbound casts (`CastsInboundAttributes`, `'hashed'`), and date casts without requiring an active database connection.

### Documentation

- Added the `From 2.x to 3.0` migration guide in `UPGRADE.md` and `UPGRADE.id.md`, and removed all deprecated `2.x` helpers and methods from `README.md` and `README.id.md`.
- Documented `Schema\Blueprint` (direct helpers and plural calls), `ViewedId`, `RealColumns`, custom foreign keys and aliases in `KompactPivot::$pivotBetween` (`pivotEndpoints()`), built-in `categorical()` / `viewed()` on `RelationBuilder`, and the `make:*` Artisan commands in both READMEs.
- Added complete PHPDoc docblocks across all methods in `src/`, and marked non-extension utility classes and methods as `@final`.
- Documented `@final` in the versioning policy, `ModelCache::flush()` in the column cache section, `$includeSoftDeletedData` on `AutoRelation`, `if()`, array values in `sameWith()`, `collects()`, `Array\arrs()`, `Array\simple_wrap()`, `snake_concat()`, `strip_concat()`, `strip`, `Helper\Concat`, and `blank()` arguments in `chain()` / `String\strs()` in both READMEs.

### Tests

- Added tests for `Schema\Blueprint` (direct helpers, `viewedId()`, plural calls and container binding), `ViewedId`, `RealColumns`, mapped `KompactPivot::$pivotBetween` (`pivotEndpoints()`, `AutoRelation` and `make:ide-helper`), built-in `categorical()` and `viewed()` on `RelationBuilder`, and removed the tests of the removed `2.x` helpers and methods.
- Added tests for `$includeSoftDeletedData` across dynamic relations in `AutoRelation`, `ModelCache::flush()` on standalone traits and custom `Kompact` models after migrations, `if()`, array values in `sameWith()`, `collects()`, `Array\arrs()`, `Array\simple_wrap()`, `snake_concat()`, `strip_concat()`, `Helper\Concat`, and `blank()` named arguments in `chain()`.

## [2.17.1] - 2026-11-27

### Changed

- `Array\filter()` passes both value and key (`ARRAY_FILTER_USE_BOTH`, `fn ($value, $key)`) to the callback, consistent with `Array\map()`.
- `assign()` and `assignFromIf()` on `AdditionalQueries` ignore positional `null` items in `$condition` (e.g. `[null_if($skip, 'dirty')]`) while keeping keyed checks with `null` values (e.g. `['same_with' => null]`), and `assignFromIf()` accepts a nullable `$condition`.

### Documentation

- Updated `Array\filter()` callback signature in both READMEs.

### Tests

- Added tests for `$key` in `Array\filter()` and positional `null` items in the conditions of `assign()` and `assignFromIf()`.

## [2.17.0] - 2026-11-27

### Added

- `assignFromIf($condition, $other, ...$columns)` on `AdditionalQueries`: copies each column from `$other` that satisfies `isAllOf($column, ...$condition)`, without saving.
- `Array\filter($array, $callable = null)`: shorthand for `array_filter()`, keeping the keys.

### Changed

- `assign()` on `AdditionalQueries` accepts a condition (as the third argument for a single column, or as the second argument / `condition:` for an array of `[column => value]`), assigning only columns that satisfy `isAllOf($column, ...$condition)`.
- `getMany()` on `AdditionalQueries` falls back to the default set by `withDefault()` instead of `null`.

### Deprecated

- `assignIfBlank()`, `assignIfBlankFrom()`, `assignIfNull()` and `assignIfNullFrom()` on `AdditionalQueries`, to be removed in 3.0. Use `assign()` with `'blank'` or `'null'` as the condition (e.g. `$order->assign('note', '-', 'blank')` or `$order->assign(['note' => '-'], 'blank')`) and `assignFromIf()` (e.g. `$order->assignFromIf('blank', $other, 'tenant_id', 'branch_id')`).

### Documentation

- Documented conditional `assign()`, `assignFromIf()`, `withDefault()` on `getMany()` and `Array\filter()`, and marked `assignIfBlank()`, `assignIfBlankFrom()`, `assignIfNull()` and `assignIfNullFrom()` as deprecated in both READMEs.

### Tests

- Added tests for conditional `assign()` (including keyed checks with `null` values and named `condition:`), `assignFromIf()`, equivalence with the deprecated `assignIf*` methods, `withDefault()` on `getMany()` and `Array\filter()`.

## [2.16.0] - 2026-11-27

### Added

- `$pivotBetween` on `KompactPivot` (with `pivotBetween()`, `connects()` and cached `pivots()`): declares the connected models so `AutoRelation` resolves `belongsToMany` via the custom pivot model (`using($pivotClass)`, including prefixed foreign keys and self-pivots) and `kompact:ide-helper` (`IdeHelperCommand`) generates `BelongsToMany<TRelated, TParent, TPivot>` mixins.

### Documentation

- Documented custom `KompactPivot::$pivotBetween` resolution in `AutoRelation` in both READMEs.

### Tests

- Added tests for custom `KompactPivot::$pivotBetween` resolution in `AutoRelation` and `BelongsToMany` 3-generic mixin generation in `kompact:ide-helper`.

## [2.15.0] - 2026-11-26

### Added

- `belongsToMany` support in `AutoRelation` (including prefixed pivot foreign keys) and `kompact:ide-helper` (`IdeHelperCommand`) when the Laravel joining pivot table exists with both foreign keys.

### Changed

- `Array\merge_as_array()` treats named arguments as `[name => value]` associative entries instead of dropping their names.

### Documentation

- Documented named arguments in `Array\merge_as_array()` and `belongsToMany` in `AutoRelation` in both READMEs.

### Tests

- Updated and expanded tests for named arguments in `Array\merge_as_array()`.
- Added tests for `belongsToMany` resolution (including prefixed keys, inverse, and eager loading) in `AutoRelation` and `BelongsToMany` mixin generation in `kompact:ide-helper`.

## [2.14.0] - 2026-11-26

### Added

- `diff(...$numbers)`, `product(...$numbers)` and `quotient(...$numbers)` on `Math`: subtract, multiply or divide any amount of numbers from the first with bcmath, cutting off decimals after the precision only on the final result, and returning `'0'` without a number. `make:kompact-math` includes `sum()`, `diff()`, `product()` and `quotient()` in the generated `@method` docblock.
- `sum()`, `diff()`, `product()` and `quotient()` on `Math` accept nested arrays, which are flattened.
- `Validation::array()`: adds the `'array'` validation rule.

### Fixed

- Two-argument methods of `Math` throw an `InvalidArgumentException` when passed an array instead of failing with an array-to-string conversion error.

### Documentation

- Documented `Math::diff()`, `product()`, `quotient()` and nested arrays, and `Validation::array()` in both READMEs.

### Tests

- Added tests for `Math::diff()`, `product()`, `quotient()`, nested arrays in batch methods, array rejection in two-argument methods, `make:kompact-math` batch `@method` generation, and `Validation::array()`.

## [2.13.0] - 2026-11-26

### Added

- `isNotNull()` on `RawQuery`: appends `IS NOT NULL` to the current expression.

### Documentation

- Documented `RawQuery::isNotNull()` in both READMEs.

### Tests

- Added tests for `RawQuery::isNotNull()`.

## [2.12.0] - 2026-11-26

### Added

- `withDefault($value)` on `AdditionalQueries`: returns a clone whose `getOr()`, `getVia()` (including per column when given an array) and `getRelVia()` fall back to `$value` instead of `null`.

### Changed

- `getOr()`, `getVia()` and `getRelVia()` on `AdditionalQueries` declare their `mixed` return type.

### Documentation

- Documented `withDefault()` in both READMEs.

### Tests

- Added tests for `getOr()` and `withDefault()` across `getOr()`, `getVia()`, `getRelVia()` and `getManyVia()`.

## [2.11.0] - 2026-11-25

### Added

- `hasOne` support in `AutoRelation` (including prefixed foreign keys) and `kompact:ide-helper` (`IdeHelperCommand`).
- `getCustomFillable()` on `AutoFillable` to supply extra fillable columns alongside `$fillable` and auto-detected columns.

### Changed

- `AutoRelation` now throws a `BadMethodCallException` when a singular relation name matches a model class but no matching `belongsTo` or `hasOne` column exists.

### Documentation

- Documented `hasOne` resolution in `AutoRelation` in both READMEs.

### Tests

- Added tests for `hasOne` resolution and unresolvable singular relations in `AutoRelation`, `hasOne` generation in `kompact:ide-helper`, and `getCustomFillable()` on `AutoFillable`.

## [2.10.0] - 2026-11-25

### Added

- `compactId()` on `AdditionalQueries`: returns `[static::foreign() => $this->getKey()]`.
- `@experimental` `process($what, $toColumns, $conditions)` on `AdditionalQueries`: runs a model method on each column that satisfies all conditions.

### Documentation

- Documented `compactId()` in both READMEs.

### Tests

- Added tests for `compactId()` and `process()`.

## [2.9.0] - 2026-11-23

### Added

- `matchAll(...$checks)` and `any(...$checks)` on `AdditionalQueries`: check several model methods or bool functions, with parameters supplied by named arguments.

### Documentation

- Documented `matchAll()` and `any()` in both READMEs.

### Tests

- Added tests for `matchAll()` and `any()`, including named checks, positional checks, and empty input.

## [2.8.0] - 2026-11-23

### Added

- `null_if($condition, $value)` and `null_if_not($condition, $value)`: return `null` when the condition is truthy or falsy, respectively.

### Changed

- `nullIf()` is now an alias for `null_if()`.

### Documentation

- Documented `null_if()`, `null_if_not()` and the `nullIf()` alias in both READMEs.

### Tests

- Added tests for `null_if()`, `null_if_not()` and the `nullIf()` alias.

## [2.7.0] - 2026-11-21

### Added

- `concat_by($delimiter, ...$values)`: the values joined with any delimiter, nested arrays flattened, e.g. `concat_by(relation, 'posts', 'user')` → `'posts.user'`. `word_concat()`, `schema_concat()`, `relation_concat()` and `path_concat()` use it.
- The delimiter constants `path` (`'/'`), `word` (`' '`), `schema` (`':'`), `relation` (`'.'`) and `snake` (`'_'`).
- `nullIf($condition, $value)`: `null` if the condition is truthy, otherwise the value.

### Changed

- `StaticH::morphClass()` reads the alias from `Relation::getMorphAlias()` instead of making a model for `getMorphClass()`. It no longer throws a `ClassMorphViolationException` for a model missing from a required morph map, and it does not see a `getMorphClass()` overridden on the model.

### Documentation

- Documented `concat_by()`, the delimiter constants and `nullIf()`, and that `morphClass()` makes no model.

### Tests

- Added tests for `concat_by()`, `nullIf()` and `morphClass()` with a required morph map.

## [2.6.0] - 2026-11-20

### Added

- `object_compact($object, ...$properties)`: `model_compact()` for any object, e.g. `object_compact($dto, 'id', mail: 'email')`. A property that is not set is `null`.

### Deprecated

- `model_compact()`, to be removed in 3.0. Use `object_compact()`.
- `getManyVia()` on `AdditionalQueries`, to be removed in 3.0. Use `getVia()` with an array of columns, e.g. `$comment->getVia(['name', 'email'], Post::class, User::class)`; it keeps the keys of the array.

### Documentation

- Marked `getManyVia()` and `model_compact()` as deprecated, documented `getVia()` with an array of columns and `object_compact()`.

### Tests

- Added tests that `getVia()` with an array of columns gives the same results as `getManyVia()` and keeps the keys.
- Added tests for `object_compact()` on any object, and that it gives the same results as `model_compact()`.

## [2.5.1] - 2026-11-20

### Fixed

- `is_any_of()` and `is_all_of()` checked no value when the value was the string `'THIS_IS_AN_EMPTY_VALUE_TAG'`, the internal `EMPTY_VALUE` tag, and threw an `ArgumentCountError`. A missing value is now told by the number of arguments, and the tag is removed.

### Tests

- Added a test for any string value in `is_any_of()` and `is_all_of()`.

## [2.5.0] - 2026-11-20

### Added

- `is_all_of($value, ...$checks)`: every check is true for the value, like `is_any_of()`, e.g. `is_all_of($value, 'string', 'numeric')`.
- `is_any_of()` and `is_all_of()` take the extra parameters of a check in a named argument, the value first, e.g. `is_any_of($value, 'int', in: 'min,max')`.
- `all(...$checks)` and `any(...$checks)`: every check, or at least one, is true, each one a named argument with its arguments, e.g. `all(method_exists: [$class, $method], same_with: [$a, $b])`.
- `chain($object, ...$methods)`: calls the methods one after another, a named argument being a method with its parameters, e.g. `chain($collection, diff: [['not']], implode: '_')`.
- `String\strs($string, ...$methods)`: `chain()` on this package's `Str` of the string, giving back the string, e.g. `strs('  a ', 'trim', 'upper')` → `'A'`.
- `String\str()` with a plural method name runs the singular method on every parameter, e.g. `str('camels', 'a_b', 'c_d')` → `['aB', 'cD']`.

### Changed

- A check by name is negated when it has the word `not` anywhere (in snake case), not only at the start, e.g. `'is_not_null'` → `! is_null()`. The checks of `isAllOf()`, `isAnyOf()`, `isAll()`, `isAny()` and `not()` are negated the same way, so `isAll('not_dirty', ...)` is `isAllNot('dirty', ...)`.
- `is()` converts the name to snake case first, and keeps a name already starting with `is_`.
- `isAllOf()` and `isAnyOf()` take any value in a named argument (`mixed ...$what`).

### Deprecated

- `is_all_not()` and `is_any_not()`, to be removed in 3.0. Use `is_all("not_$what", ...)` and `is_any("not_$what", ...)`, e.g. `is_all('not_null', $a, $b)`.
- `notSameWith()` on `AdditionalQueries`, to be removed in 3.0. Use `not('same_with', $column, $value, $cast)`, or the check `not_same_with` in `isAllOf()`, e.g. `isAllOf($column, 'dirty', not_same_with: [$value, $cast])`.

### Documentation

- Marked `is_all_not()`, `is_any_not()` and `notSameWith()` as deprecated.
- Documented `all()`, `any()`, `is_all_of()` and the named arguments of `is_any_of()`, `strs()` and the plural method names of `str()`.

### Tests

- Added tests for `is_all_of()`, the named arguments of `is_any_of()` and `is_all_of()`, and an array value.
- Added tests for `chain()`, `strs()` and the plural method names of `str()`.
- Added tests for `all()`, `any()` and a `null` value in `is_any_of()` and `is_all_of()`.
- Added tests for the word `not` anywhere in a check by name, and that `is_all('not_…')` and `is_any('not_…')` give the same results as `is_all_not()` and `is_any_not()`.
- Added a test that `not('same_with', …)` and the check `not_same_with` give the same results as `notSameWith()`.

## [2.4.0] - 2026-11-20

### Added

- `isAllOf($column, ...$what)` and `isAnyOf($column, ...$what)` on `AdditionalQueries`: several checks on one column, e.g. `$order->isAllOf('note', 'dirty', 'blank')`. A check is a bool method of the model (`$what` or `is_$what`, in camel case), otherwise a bool function run on the attribute, like `is_not()`. Extra parameters go in a named argument, e.g. `$order->isAnyOf('status', in: 'paid,sent')`, and the first argument can be the argument of a method that takes no column, e.g. `$user->isAllOf(['role' => 'admin'], 'match')`.
- `isAll($what, ...$columns)` and `isAny($what, ...$columns)` on `AdditionalQueries`: one check on several columns, nested arrays flattened, like `is_all()` and `is_any()`, e.g. `$order->isAll('dirty', 'status', 'note')`. `isAll()` is `true` and `isAny()` is `false` without a column.
- `isAllNot($what, ...$columns)` and `isAnyNot($what, ...$columns)` on `AdditionalQueries`: one check that is false on every column, or on at least one, like `is_all_not()` and `is_any_not()`, e.g. `$order->isAllNot('was_changed', 'status', 'note')`.
- `not($what, ...$parameters)` on `AdditionalQueries`: the opposite of one check, e.g. `$order->not('null', 'note')`.
- `String\str()` also calls a method of this package's `Str` that Laravel's `Str` does not have, on the first parameter, and gives back the string, e.g. `str('add_at_start', 'b', 'a')` → `'ab'`.
- A check by name can already start with `is`, e.g. `is_not('is_list', $value)` like `is_not('list', $value)`.
- `sameWithOther()` takes a logic word as its last column: `'and'` or `'all'` (the default) for every column, `'or'` or `'any'` for at least one, e.g. `$user->sameWithOther($other, 'tenant_id', 'branch_id', 'or')`.
- The checks by name (`is_not()`, `is_all()`, …) also find `array_is_` + the name (`'list'` → `array_is_list()`), and a name starting with `not_` is the check without it, negated (`'not_in'` → `! Array\in()`).

**Note:** a method without a native return type counts as a bool method when its docblock says `@return bool`, which is how Eloquent's `isDirty()` and `isClean()` are found. With `opcache.save_comments=0` the docblocks are stripped and those methods are not found anymore. A whitelist of the Eloquent methods may come later.

### Changed

- The checks by name (`is_not()`, `is_all()`, …) cache the function they find for each name, so the reflection runs once per name. A name that is not found is not cached and still throws.
- The package uses `str()` and the mutable `Str` internally, e.g. in `ColumnCreator` and `Convert`.

### Deprecated

- Every `AndDirty` method, to be removed in 3.0: `sameWithAndDirty()`, `notSameWithAndDirty()`, `sameWithOtherAndDirty()`, `sameWithOtherOrAndDirty()`, `notSameWithOtherAndDirty()`, `notSameWithOtherOrAndDirty()`, `matchAndDirty()`, `isMorphModelSameAndDirty()`, `isBlankAndDirty()`, `isFilledAndDirty()`, `isNullAndDirty()` and `isNotNullAndDirty()`. Use `isAllOf()` for one column, e.g. `$order->isAllOf('note', 'dirty', 'blank')` or `isAllOf('a', 'dirty', sameWith: [5])`, and `isAll('dirty', ...)` with the comparison for several columns, e.g. `isAll('dirty', 'a', 'b') && sameWithOther($other, 'a', 'b')`. The docblock of each method gives its replacement.
- `wereChanged()` and `wereNotChanged()`, to be removed in 3.0. Use `isAll('was_changed', ...$columns)` and `isAllNot('was_changed', ...$columns)`, or `wasChanged()` and `! wasChanged()` without a column.
- `sameWithOtherOr()`, `notSameWithOther()` and `notSameWithOtherOr()`, to be removed in 3.0. Use `sameWithOther($other, ...$columns, ...['or'])`, `! sameWithOther($other, ...$columns, ...['or'])` and `! sameWithOther($other, ...$columns)` (the last two with at least one column).
- `not_in()` and `not_in_array()`, to be removed in 3.0. Use `is_not('in', ...)` and `is_not('in_array', ...)`.
- The `String` helpers `before_last()`, `lower()` and `upper()`, to be removed in 3.0. Use `str()` instead, e.g. `str('lower', $value)`; the package itself now uses `str()`.

### Documentation

- Documented the logic word of `sameWithOther()`, and `array_is_` and `not_` in the checks by name.
- Marked `sameWithOtherOr()`, `notSameWithOther()`, `notSameWithOtherOr()`, `not_in()`, `not_in_array()`, `wereChanged()`, `wereNotChanged()`, the `AndDirty` methods and the `String` helpers `before_last()`, `lower()` and `upper()` as deprecated.
- Documented `isAllOf()`, `isAnyOf()`, `isAll()`, `isAny()`, `isAllNot()`, `isAnyNot()` and `not()`, with a note on the docblocks they read.

### Tests

- Added tests for the cache of the checks by name, `array_is_` and `not_` in the checks by name, and that `is_not()` gives the same results as `not_in()` and `not_in_array()`.
- Added tests for the methods of this package's `Str` in `str()` and for a check by name that starts with `is`.
- Added tests for the logic word of `sameWithOther()` and that it gives the same results as `sameWithOtherOr()`, `notSameWithOther()` and `notSameWithOtherOr()`.
- Added `IsAllOfTest` for `isAllOf()`, `isAnyOf()`, `isAll()`, `isAny()`, `isAllNot()`, `isAnyNot()` and `not()`, and checks that the replacements of the `AndDirty` methods, `wereChanged()` and `wereNotChanged()` give the same results.

## [2.3.0] - 2026-11-19

### Added

- `Validation::digits($digits)` and `Validation::digitsBetween($from, $until)`, e.g. `Validation::init()->digitsBetween(4, 6)` → `['digits_between:4,6']`. Both take only `int`s.
- `String\str($method, ...$parameters)`: calls a static method of Laravel's `Str` by its name, in camel or snake case, e.g. `str('replace_first', 'a', 'b', 'aa')` → `'ba'`.
- `Array\in()` also takes a string or a `Stringable` as the haystack, split by the new `$delimiter` argument (`','` by default): `in('max', 'min,max')` → `true`.
- `Array\cast()` takes a `$delimiter`: with it, a string or a `Stringable` is split by it, e.g. `cast('a,b', ',')` → `['a', 'b']`. Without it, a string is wrapped as before.
- The checks by name (`is_not()`, `is_all()`, …) also find the bool functions of the `String` and `Array` helpers, e.g. `is_not('count_one', $value)` and `is_not('in', $needle, $haystack)`.

### Changed

- `is_not($what, ...$arguments)` passes every argument to the check, so a check with several arguments works, e.g. `is_not('in', $needle, $haystack)`. A check that takes one argument now throws on extra arguments instead of ignoring them.
- `Validation::min()`, `max()` and `regex()` are handled by `__call()`, like `digits()` and `digitsBetween()`, and check their argument: `min()` and `max()` need one number (a numeric string too) and `regex()` one string or `Regex`, otherwise they throw an `InvalidArgumentException`. Named arguments keep working.

### Documentation

- Documented `Validation::digits()`, `digitsBetween()` and the argument checks, `String\str()`, the string haystack of `Array\in()`, the delimiter of `Array\cast()` and `is_not()` with several arguments.

### Tests

- Added tests for `Validation::digits()`, `digitsBetween()`, `regex()` with a string, named arguments and the rejected arguments; `Array\cast()` and `Array\in()` with strings, `Stringable`s and delimiters; `String\str()`; and `is_not()` with several arguments.

## [2.2.0] - 2026-11-18

### Added

- `Str::sameWithOneOf(...$values)`: whether the value is identical (`===`) to one of the values, e.g. `Str::of('draft')->sameWithOneOf('draft', 'published')`. Nested arrays are flattened and a Laravel `Stringable` is compared by its value, like `sameWith()`; it is `false` without a value.

### Documentation

- Documented `Str::sameWithOneOf()`.

### Tests

- Added tests for `Str::sameWithOneOf()`: strict comparison, nested arrays, Laravel `Stringable` values, other `Stringable` objects and no value.

## [2.1.0] - 2026-11-16

### Added

- `Math::sum(...$numbers)`: adds any amount of numbers with bcmath, e.g. `Math::sum('1.9999', '1.9999', '1.9999')` → `'5.999'`. The numbers are added in full and the decimals after the precision of the class (or the config `decimal.default-precision`) are cut off only on the total. Without a number it returns `'0'`. It throws an `InvalidArgumentException` for a value that is not numeric or a negative precision.

### Changed

- `is_not()`, `is_all()`, `is_any()`, `is_all_not()` and `is_any_not()` type the check name `$what` as a `string`.
- The internal number helpers of `Math` moved from `src/Helper/Logic/Math.php` to `src/Math/Math.php`, in the `JundFauz\EloquentKompact\Math` namespace.

### Documentation

- Documented `Math::sum()`.
- Added the background section to the README: the origin, design decisions, scope and timeline of the package, with the query helpers, `Builder`, `RawQuery` and the check helpers.
- The migration guide replaces `is_zero($value)` with `same_with($value, 0.0, 'float')`.

### Tests

- Added tests for `Math::sum()`: totals with the default precision, the precision of a child class and of the config, cutting off only on the total, and the rejected arguments.

## [2.0.0] - 2026-11-14

A major release: the helpers moved to namespaces, the number helpers became the `Math` class, and the deprecated classes are removed. See [UPGRADE.md](UPGRADE.md) for the old name of every helper and what replaces the removed ones.

### Added

- `Math\Math`: `plus()`, `minus()`, `multiply()`, `divide()`, `higherThan()`, `lowerThan()`, `equalTo()`, `higherThanOrEqualTo()` and `lowerThanOrEqualTo()` with bcmath, called statically with exactly two numbers. The precision is the `$precision` of the class, or the config `decimal.default-precision` when it is `null`, so a child class with its own precision replaces the precision argument of the old helpers. They throw an `InvalidArgumentException` for another number of arguments, a value that is not a `float`, an `int` or a numeric string, or a negative precision, a `DivisionByZeroError` for `divide()` by zero and a `BadMethodCallException` for another method.
- Command `make:kompact-math` (`--class`, `--precision`, `--output`): generates a child class of `Math` with its precision and the `@method` docblock. Missing options are asked; the precision defaults to `decimal.default-precision` and the namespace to `path.math`. An existing file is kept, and a class named `Math` imports the package class as `BaseMath`.
- Config `path.math` (`App\Logic`): the default namespace of `make:kompact-math`.
- Helpers `is_not()`, `is_all()`, `is_any()`, `is_all_not()`, `is_any_not()` and `is_any_of()`, which take a check by its name, e.g. `is_all('null', $a, $b)`, `is_not('dir', $path)` or `is_any_of($value, 'int', 'string')`. The check is a function that returns a `bool`: the name itself, `is_` + the name, or the same in this package. Nested arrays are flattened, and a name without such a function throws a `BadMethodCallException`.
- Helpers `is_all_type_of()` and `is_any_not_type_of()`: whether every value has / at least one value has not the type, or one of the types, checked by PHP's own `is_` functions, e.g. `is_all_type_of(['int', 'string'], 1, 'a')`.
- Helper `Array\map()`: `array_map()` that also passes the key to the callback.
- Helpers `namespace_trim()`, `add_extension()`, `add_php_extension()`, `syntax()` and `comment_doc()`, and `String\rtrim_multiline()` (`@experimental`).
- File helpers `write_file()`, `is_file_exist()`, `ensure_directory_exists()`, `create_php_content()`, `build_class()` and `build_class_docblock()`, used by the generating commands.
- `Str::join()`, `concat()`, `add()`, `addWord()`, `addAtStart()`, `addWordAtStart()`, `addNamespace()`, `addNamespaceAtStart()`, `addPath()` and `addPathAtStart()` accept arrays, which are flattened: `Str::of('a')->add(['b', ['c']])` → `abc`.

### Changed

- **Breaking:** the array helpers moved to the `JundFauz\EloquentKompact\Array` namespace and the string helpers to `JundFauz\EloquentKompact\String`, most of them without their `array_` or `str_` prefix, e.g. `array_pull()` → `Array\pull()`, `str_concat()` → `String\concat()`, `is_associative_array()` → `Array\is_associative()` and `merge_mixed_array()` → `Array\merge_mixed()`. `merge()`, `merge_as_array()`, `assign_as()`, `get_array_list()`, `in()`, `is_array_or_collection()`, `is_count_zero()`, `is_count_one()`, `is_count_many()` and `stringify()` keep their name in the new namespace.
- **Breaking:** `Math` replaces the number helpers, and its comparisons throw an `InvalidArgumentException` for a value that is not numeric or `null`, where `higher_than()` and the other comparisons returned `false`.
- The checks that replace `is_one_of_them_null()`, `is_all_numeric()` and the other separate checks flatten nested arrays, also where the old helper did not: `is_any('null', [null])` is `true`, where `is_one_of_them_null([null])` was `false`.
- The package now requires the `mbstring` extension.
- `kompact:column-builder` no longer ends the files it generates with a new line.
- `Helper\Path`, an internal class, moved to `Internal\Path\Path`.

### Removed

- **Breaking:** helpers `is_all_null()`, `is_all_not_null()`, `is_one_of_them_null()` and `is_one_of_them_not_null()`; use `is_all('null', …)`, `is_all_not('null', …)`, `is_any('null', …)` and `is_any_not('null', …)`.
- **Breaking:** helpers `is_all_numeric()`, `is_any_numeric()`, `is_not_numeric()`, `is_all_not_numeric()` and `is_any_not_numeric()`; use `is_all('numeric', …)` and the like.
- **Breaking:** helpers `is_not_array()`, `is_not_dir()` and `not_defined()`; use `is_not('array', …)`, `is_not('dir', …)` and `is_not('defined', …)`.
- **Breaking:** helpers `plus()`, `minus()`, `multiply()`, `divide()`, `higher_than()`, `lower_than()`, `higher_than_or_same_with()`, `lower_than_or_same_with()` and `num_same_with()`; use `Math`.
- **Breaking:** helpers `ternary()`, `elvis()` and `null_coalescing()`, deprecated in favor of the PHP operators.
- **Breaking:** helpers `is_positive_number()`, `is_negative_number()`, `is_natural_number()`, `is_whole_number()` and `is_zero()`.
- **Breaking:** `Builder\BoolB` and its internal `Compare` class, deprecated since `1.21.0`.
- **Breaking:** `Helper\Arr` with `pullMany()` and `isKeysDontExist()`; use `Array\pull()`.
- **Breaking:** the `Column\Payload` class with `allNullable` and `build()`, deprecated since `1.19.0`; use the `ALL_NULLABLE` constant, which stays, and `Array\merge()`.

### Documentation

- Added the migration guide `UPGRADE.md` (and `UPGRADE.id.md`) from `1.x` to `2.0`.
- Documented `Math` and `make:kompact-math` in place of `BoolB`, the helpers by namespace with the new checks, the config `path.math`, the `mbstring` requirement, the arrays taken by the `Str` methods, and the `^2.0` constraint.
- Added the PHPDoc of the helper functions and of `Math`.

### Tests

- Added tests for `Math` with the default precision, the precision of a child class and of the config, exponents and the rejected arguments, and for `make:kompact-math`.
- Added tests for the checks by name, `is_all_type_of()`, `Array\map()`, `String\rtrim_multiline()` and the file and class helpers.
- Moved the helper tests to the new namespaces, and removed the tests of the removed helpers and classes.

## [1.21.0] - 2026-11-13

### Added

- Helpers `plus()`, `minus()`, `multiply()` and `divide()`: bcmath arithmetic that returns a numeric string with `$precision` decimals. They throw an `InvalidArgumentException` for a value that is not numeric or a negative precision, and `divide()` throws a `DivisionByZeroError` on zero.
- Helper `num_same_with($a, $b, $precision = null)`: whether two numbers are the same with bcmath, e.g. `num_same_with('2.50', 2.5)`.
- Helpers `is_all_numeric()`, `is_any_numeric()`, `is_not_numeric()`, `is_all_not_numeric()` and `is_any_not_numeric()`.
- Helpers `is_positive_number()` and `is_negative_number()`.
- Config `decimal.default-precision` (`3`): the number of decimals of the number helpers when no precision is given.

### Changed

- `higher_than()`, `lower_than()`, `higher_than_or_same_with()` and `lower_than_or_same_with()` compare with bcmath and take a precision as their third argument. Decimals after the precision (by default `3`) are cut off, so `higher_than('0.0005', '0')` is now `false`. A value that is not numeric now gives `false` instead of a PHP comparison, e.g. `higher_than('abc', '1')`. Floats, exponents such as `'1E5'` and numbers with surrounding spaces are read as numbers.
- The package now requires the `bcmath` extension.

### Deprecated

- `BoolB` and its internal `Compare` class, which are removed in the next major release. Use the helper functions instead.

### Documentation

- Documented the number helpers, the `decimal.default-precision` config, the `bcmath` requirement and the deprecation of `BoolB`.

### Tests

- Added tests for the bcmath arithmetic and comparisons with a precision, for floats, exponents and padded numbers, for values that are not numeric, and for the new numeric checks.

## [1.20.0] - 2026-11-13

### Added

- `cast_as()` takes `null` as its cast, which is now optional, and then returns the value as it is.

### Changed

- With a cast, `sameWith()`, `notSameWith()`, `sameWithAndDirty()` and `notSameWithAndDirty()` also cast the value with `cast_as()`, e.g. `sameWith('qty', '5', 'integer')` is now `true`. Without a cast the value is compared as it is.
- `grep()` declares its `mixed` return type.

### Documentation

- Documented the cast of the value in `sameWith()` and the optional cast of `cast_as()`.

### Tests

- Added tests for casting the value in `sameWith()` and `notSameWith()`, and for `cast_as()` without a cast.

## [1.19.0] - 2026-11-13

### Added

- `grep($column, $default, $cast = null)` on `AdditionalQueries`: the attribute, or the default if it is `null`. With a cast, the attribute is read with it instead of the cast of the column, for this read only, and the default is cast with it by `cast_as()`.
- Constant `JundFauz\EloquentKompact\Column\ALL_NULLABLE`: `['all' => 'nullable']`.

### Changed

- `if_not_null()` is marked `@experimental` and declares its `mixed` return type.

### Deprecated

- `Payload::allNullable`, use `ALL_NULLABLE` instead.
- `Payload::build()`, use `merge()` instead.

### Tests

- Added tests for `grep()` and `ALL_NULLABLE`.

## [1.18.0] - 2026-11-12

### Added

- Helper `array_compact_and_unset(&$array, ...$keys)`: `array_compact()` that also unsets the given keys from the array.

### Tests

- Added tests for `array_compact_and_unset()`.

## [1.17.0] - 2026-11-12

### Added

- `array_get()` takes a cast as its third argument, which the value or the default is cast with by `cast_as()`, e.g. `array_get($row['qty'], 0, 'integer')`.

### Tests

- Added tests for `array_get()` with a cast.

## [1.16.1] - 2026-11-12

### Fixed

- `if_not_null()` takes its second argument by value instead of by reference, so it also takes a literal or the result of a call, and no longer adds a missing array key or property to the array or object it reads.

### Tests

- Updated the tests of `if_not_null()`.

## [1.16.0] - 2026-11-12

### Added

- Helper `if_not_null($value, &$then)`: `$then` if `$value` is not `null`, or `null`.

### Tests

- Added tests for `if_not_null()`.

## [1.15.0] - 2026-11-12

### Added

- `same_with()` and `not_same_with()` take a cast as their third argument, which both values are cast with before comparing, e.g. `same_with('5', 5, 'integer')`.
- Helper `cast_as($value, $cast)`: the value cast with a cast of Laravel, like an attribute of a model.

### Tests

- Added tests for `cast_as()` and comparing values with a cast.

## [1.14.0] - 2026-11-12

### Added

- `sameWith()`, `notSameWith()`, `sameWithAndDirty()` and `notSameWithAndDirty()` take a cast as their third argument, used instead of the cast of the column for that comparison only, e.g. `$order->sameWith('qty', 5, 'integer')`. The casts of the model stay as they are.

### Tests

- Added tests for comparing a column with another cast.

## [1.13.0] - 2026-11-12

### Added

- `compact()` of a model and `model_compact()` take the columns in arrays too, and use a string key, in an array or as a named argument, as the alias of the column: `$user->compact('id', ['mail' => 'email'])` → `['id' => 1, 'mail' => '…']`.
- Helpers `array_compact()` (`[key => value]` for the given keys of an array, with named arguments as aliases) and `merge_mixed_array()` (strings and arrays merged into one array, keeping the string keys).

### Tests

- Added tests for the aliases of `compact()` and `model_compact()`, `array_compact()` and `merge_mixed_array()`.

## [1.12.0] - 2026-11-12

### Added

- `Column\Builder\Concerns\RelationBuilder`: a column builder for the relation columns, listed in `$relation` by name (`'customer_user'` → `customer_user()`) or by alias (`'author' => 'author_user'` → `author()`), e.g. `author_user_id`.
- Helpers `get_array_list()` (the items with an `int` key) and `merge()` (`array_merge()`).
- The default of `array_get_as_collection()` is optional and is `null` when left out.

### Tests

- Added tests for `RelationBuilder`, `get_array_list()`, `merge()` and `array_get_as_collection()` without a default.

## [1.11.0] - 2026-11-12

### Added

- The default of `array_get()` is optional and is `null` when left out.

### Tests

- Added tests for `array_get()` without a default.

## [1.10.0] - 2026-11-11

### Added

- `kompact:column-builder` runs again by itself after every `php artisan migrate` in the `local` environment, for every namespace inside `app/` that has classes it generated, so the column builders follow the latest columns.
- `ColumnBuilderCommand::generatedNamespaces()`: the namespaces of the classes the command generated before.

### Tests

- Added tests for regenerating the column builders after migrating and for `generatedNamespaces()`.

## [1.9.2] - 2026-11-11

### Fixed

- The IDE now suggests `Column\Validation::integer()`, `numeric()`, `boolean()` and `required()` after `->`: their `@method` tags return `$this` instead of declaring static methods.

## [1.9.1] - 2026-11-11

### Fixed

- `Column\Validation::unique()` threw an `Error` in 1.9.0, because the helper `is_one_of_them_null()` it uses was not released.

### Added

- Helper `is_one_of_them_null()`.

### Tests

- Added tests for `is_one_of_them_null()`.

## [1.9.0] - 2026-11-11

### Added

- `Column\Validation::required()`.
- `Column\Validation::unique($column = null, $model = null, $record = null)`: the `uniqueRule($column, $record)` of the given model, or the plain `'unique'` rule when the column or the model is left out.

### Changed

- `Column\Validation::integer()`, `numeric()`, `boolean()` and `required()` are handled by `__call()`; any other unknown method throws a `BadMethodCallException`.

### Tests

- Added tests for `required()`, `unique()` and the unknown rule methods.

## [1.8.0] - 2026-11-11

### Added

- Column builders: `Column\Builder\Concerns\ColumnBuilder` (a class per token whose static methods give the column names, e.g. `Gram::netWeight()` → `net_weight_gram`) and `Column\Builder\Concerns\Morph` (`{constant or morph name}Id()` / `Model()`, e.g. `Morph::sourceableId()` → `sourceable_id`).
- `php artisan kompact:column-builder`: generates the column builder classes with the columns of the database as their `@method`s, into the namespace given with `-o` / `--output` or asked for. Running it again updates the classes it generated to the latest columns, keeping the constants renamed in `Morph`; other classes are only overwritten with `--force`.

### Tests

- Added tests for the column builders and `kompact:column-builder`.

## [1.7.0] - 2026-11-11

### Added

- `fillable.include_explicitly`: columns that are always fillable on a model whose table has them, even when `fillable.exclude_column_by` or the timestamp rule leaves them out.
- `morph_model_use` (`'table'` or `'model'`): registers `Relation::enforceMorphMap()` with the models directly in `path.model`, aliased by their table or class name. Off by default.
- Helpers `array_get_as_collection()` and `is_not_dir()`.

### Tests

- Added tests for `fillable.include_explicitly`, the morph map and the new helpers.

### Changed

- The README starts with badges (tests, latest version, PHP version, license) and a "Why" section with a before/after model.
- `composer.json` has `keywords`, `homepage` and `support` links, so the package is easier to find on Packagist.
- The test workflow uses `actions/checkout@v7`.
- The README has an "AI-assisted development" section.

## [1.6.0] - 2026-11-11

### Added

- `fillable.exclude_column_by.prefix` and `fillable.exclude_column_by.postfix`: a column whose name starts or ends with one of the given values is left out of the dynamic fillable list, e.g. `'prefix' => ['internal_']`, `'postfix' => ['_hash']`.

### Tests

- Added tests for `fillable.exclude_column_by.prefix` and `fillable.exclude_column_by.postfix`.

## [1.5.0] - 2026-11-11

### Added

- Mutable `Str`: `Str::of($value, true)` (or `new Str($value, true)`) changes the `Str` itself in its own methods and in Laravel's methods that return a string, such as `upper()`, `trim()`, `append()` and `replace()`. `Str::of($value)` stays immutable.

### Changed

- `Column\Validation::decimal()` builds its rule with a mutable `Str`; the result is the same.

### Fixed

- The README lists the default rules of a `gram` column in their order since `1.4.0`: `numeric`, `min`, `max`, `decimal`.

### Tests

- Added tests for an immutable and a mutable `Str`, also on a subclass.

## [1.4.0] - 2026-11-11

### Added

- `Column\Validation`: an immutable builder of validation rules (`integer()`, `numeric()`, `boolean()`, `min()`, `max()`, `decimal()`, `regex()`, `build()`), accepted by `defineRules()` and `defaultRules()`.
- Helpers `is_all_not_null()`, `is_one_of_them_not_null()` and `is_array_or_collection()`.

### Changed

- `defaultRules()` may return a `Column\Validation` too (`array|Validation`), so an override returning an array keeps working.
- The default rules of a `gram` column are in the order `numeric`, `min`, `max`, `decimal`.
- `is_zero()` accepts any value: a numeric string such as the decimal cast `'0.00'` is zero, while `null` and a non-numeric string are not.

### Tests

- Added tests for `Column\Validation` and the new helpers.

## [1.3.0] - 2026-11-10

### Added

- `fillable.exclude_column_by.contain`: a column whose name contains one of the given values is left out of the dynamic fillable list, e.g. `'contain' => ['password']`.

### Tests

- Added a test for `fillable.exclude_column_by.contain`.

## [1.2.0] - 2026-11-10

### Added

- `Validation` trait, used by `KompactModel`, `KompactUser` and `KompactPivot`: `Model::rules($record = null)` gives the rules of every fillable column, with default rules for the `id`, `gram`, `pcs`, `percentage` and `is` tokens. `defineRules()` of the model and of each parent class are merged without overriding each other, and `uniqueRule()`, `defaultRules()`, `gramMaxRule()` and `pcsMaxRule()` can be overridden.
- `KompactPivot` uses `AutoFillable`.

### Changed

- `KompactPivot` gets a dynamic fillable list, so `id`, the timestamp columns and the columns of `fillable.exclude_column_by` are no longer mass assignable on a pivot. `attach()` is not affected.

### Tests

- Added tests for `Validation` and the fillable list of `KompactPivot`.

## [1.1.0] - 2026-11-09

### Added

- Helper `array_get(&$value, $default)`: `$value ?? $default` without a warning for a missing array key, e.g. `array_get($config['token'], [])`.

### Fixed

- `AutoFillable` works when a key of `fillable.exclude_column_by` is missing, or the whole key is (a config published before `1.0.0`). Before, `getFillable()` threw an `ErrorException`. A missing key leaves nothing out for it, so with an old config `id` becomes fillable.

### Changed

- The package archive leaves out `tests/`, `.github/`, `phpunit.xml`, `.gitattributes` and `.gitignore`, so they are no longer installed in `vendor/`.

### Tests

- Added tests for `array_get()` and `AutoFillable` with an incomplete or older config.

## [1.0.0] - 2026-11-09

The first stable release: from now on, breaking changes only come in a major release.

### Added

- Custom column tokens in `column.custom_tokens`, as `name => token` or `name => [token, cast]`. They get a `ColumnCreator` method (`ColumnCreator::kg()`), a `ColumnCheck` method (`ColumnCheck::isKg()`), are read by `getColumnType()` and `getPlainColumnName()`, and their cast is used by `castOf()` and `AutoCast`. A custom token is checked before a built-in one. The caches of `ColumnCreator` are rebuilt when the config changes.
- `ColumnCreator::configureDelimiter()` and `ColumnCreator::getDelimiter()`: the delimiter between the column name and the token, `_` by default.
- `ColumnCreator::getCustomToken()`: the token of a custom token name.
- `fillable.exclude_column_by` with `exact`, `token` and `regex`, and `protected static bool $includeTimestampColumn` on a model to fill its timestamp columns.
- `Regex::before()`: puts the given parts in front of the pattern. `Regex::asStr()`: `build()` as a `Str`.
- `Str::addConstant()`, `Str::addConstantAtStart()` and `Str::isDefined()`.
- Helper `in()`: `in_array()` for an array or a collection.

### Changed

- **Breaking:** `Column\Creator` is renamed to `Column\ColumnCreator`, and `Column\Checker` to `Column\ColumnCheck`.
- **Breaking:** the `ColumnCreator` token constants no longer start with `_`: `ColumnCreator::Relation` is `'id'`, `ColumnCreator::Timestamp` is `'at'`, and so on. `ColumnCreator::tokens()` and `ColumnCreator::castOf()` use these tokens, so `castOf('_gram')` becomes `castOf('gram')`.
- **Breaking:** `ColumnCreator::getColumnType()` returns the token without the delimiter (`'id'`). Its second parameter is now `$withDelimiter`: `getColumnType('user_id', true)` gives `'_id'`. Before, it gave `'_id'` by default and `'id'` with `true`.
- **Breaking:** `fillable.excluded_columns_by_regex` is replaced by `fillable.exclude_column_by` (`exact`, `token`, `regex`). Timestamp columns are left out of the fillable list by their token instead of a regex. Republish the config, or rename the key in a published config: since the config is merged on the top-level keys only, an old `fillable` key leaves `exclude_column_by` empty and `getFillable()` fails.
- A token only counts after the delimiter, so `paid` is no longer read as a column with the `id` token.
- `collect()` without a value returns an empty collection instead of throwing a `BadMethodCallException`.
- The `$value` of `implodeAsStr()` is optional (`''`).
- `assignIfBlankFrom()`, `isBlank()` and `isBlankAndDirty()` are marked `@experimental`.

### Tests

- Added tests for the custom tokens, the delimiter, `AutoFillable`, `Regex::before()`, `Regex::asStr()`, the `Str` constant methods, `in()` and `implodeAsStr()` without a value.

## [0.101.0] - 2026-11-09

### Added

- `Str::asRegex()`: a `Regex` started with the value.
- `Builder\Collection::implodeAsStr()` and `Model\Collection::implodeAsStr()`: Laravel's `implode()` as a `Str`.

### Changed

- The `BadMethodCallException` of a dynamic relation that cannot be resolved is translated (`relation_not_resolvable`) in English and Indonesian. Before, it was always in Indonesian.
- `Creator` builds its token matcher with `implodeAsStr()` and `asRegex()`; the matcher is the same.

### Tests

- Added tests for `AutoRelation` (belongsTo, hasMany, morphMany, prefixes, eager loading, the translated error), `AutoCast`, `UuidCast`, `Str::asRegex()`, `implodeAsStr()` and `Regex::__set_state()`.
- Added tests that run `kompact:ide-helper`: the helper file, `ide.json`, the warnings and the morph map.

## [0.100.0] - 2026-11-09

### Added

- `Regex::group()`: wraps the pattern and the given parts in `(…)`.
- `Builder\Collection::normalFilter()` and `Model\Collection::normalFilter()`: `array_filter()` with the value only, so a PHP function such as `'is_string'` can be the callback.
- `str_concat()` accepts collections, which are flattened like arrays.
- Helpers `not_in_array()`, `not_in()` (also for a collection), `not_defined()`, `str_constant()`, `array_cast()`, `ternary()`, `elvis()` and `null_coalescing()`.
- `Checker` docblock lists `isTime()` and `isType()`.

### Changed

- **Breaking:** column tokens are always suffixes. `Checker::is*()` only matches the last token of the name, so `isRelation('user_identity')`, `isTimestamp('created_at_backup')` and `isRelation('user_id_enum')` are `false`. Before, a token anywhere in the name matched.
- **Breaking:** `Creator::tokens()` returns a `Builder\Collection` instead of an `array`.
- `Creator::getColumnType($column, true)` only removes the `_` at the start of the token.
- `Creator` appends the token to the column name directly, without a regex.

### Removed

- **Breaking:** the `Filterable` trait and `getCountForFilter()`. Use `RawQuery::create($column)->replaceIfNull(RawQuery::string())->count()` in a `selectRaw()` instead.

### Tests

- Added tests for `Checker`, `Regex::group()`, `normalFilter()`, Laravel's `filter()` and `reject()` with the key, the new helpers, and the suffix-only tokens.
- Added tests for `Config`, `Payload`, `Arr`, `Convert` and `copyRelationsTo()`.

## [0.99.0] - 2026-11-07

### Added

- `collect()` takes several values, which become the items of the collection: `collect(1, 2)` gives `[1, 2]`. One value is collected as before.
- `is_count_zero()`, `is_count_one()` and `is_count_many()`: whether an array or `Countable` has no item, one item or more than one item.
- `higher_than_or_same_with()` and `lower_than_or_same_with()`: `>=` and `<=`.
- `is_zero()`: whether an `int` or `float` is `0`.

### Changed

- **Breaking:** `collect()` without a value throws a `BadMethodCallException`. Before, it failed with an `ArgumentCountError`.
- **Breaking:** the parameter of `stringify()` is renamed from `$datas` to `$data`, so a call with the named argument `datas:` fails.

### Tests

- Added tests for `collect()` with several values and without a value, and for the new helpers.

## [0.98.0] - 2026-11-06

### Changed

- **Breaking:** `is_local_or_test()` is renamed to `is_app_local_or_test()`.

### Tests

- Updated the tests for the new name.

## [0.97.0] - 2026-11-06

### Added

- `is_local_or_test()`: whether the app runs in the `local` or `testing` environment.

### Tests

- Added tests for `is_local_or_test()` in the `testing`, `local`, `production` and `staging` environments.

## [0.96.0] - 2026-11-06

### Changed

- On a driver other than MySQL, MariaDB, PostgreSQL and SQLite, e.g. SQL Server, `RawQuery::now()` and `dateAfter()` give `NOW()` and `INTERVAL` again, like before 0.95.0, instead of throwing a `RuntimeException`. `diff()` still throws there.

### Tests

- Split the test for an unsupported driver: `diff()` throws, while `now()` and `dateAfter()` fall back to `NOW()` and `INTERVAL`.

## [0.95.0] - 2026-11-06

### Added

- SQLite support in `RawQuery::now()`, `dateAfter()` and `diff()`:

  ```php
  RawQuery::now();                                     // CURRENT_TIMESTAMP
  RawQuery::create('created_at')->dateAfter(30);       // datetime(created_at, '30 days')
  RawQuery::create('due_date')->diff('created_at');    // (strftime('%s', due_date) - strftime('%s', created_at)) / 86400
  ```

  `diff()` still only supports `Interval::Day`.
- `is_natural_number($number)` and `is_whole_number($number)`: whether an `int` is `> 0` / `>= 0`.

### Changed

- **Breaking:** `RawQuery::now()` and `dateAfter()` read the driver of the default connection, like `diff()`. They need a booted app, and throw a `RuntimeException` on a driver other than MySQL, MariaDB, PostgreSQL and SQLite, e.g. SQL Server, instead of giving `NOW()` and `INTERVAL`.

### Tests

- Added tests for `now()`, `dateAfter()` and `diff()` on every supported driver, run on SQLite too, and for an unsupported driver. The `dateAfter()` cases left the data provider, which runs before the app boots.
- Added tests for `is_natural_number()` and `is_whole_number()`.

## [0.94.0] - 2026-11-06

### Added

- `str_empty_if_false($condition, $value)`: `$value`, or `''` if `$condition` is falsy.

### Changed

- `kompact:ide-helper` adds the builder of the related model to the `@method` of a relation when it is not Eloquent's own one, e.g. `HasMany<\App\Models\Comment, \App\Models\Post>|\JundFauz\EloquentKompact\Model\Builder comments()`, so the methods of [`Model\Builder`](README.md#builder) are suggested on the relation.

### Fixed

- `ColumnListing` imports the `Cache` and `Schema` facades by their full name, so it no longer needs Laravel's global aliases.

### Tests

- Added tests for `str_empty_if_false()`, the builder in the `@method` of the IDE helper, and the builder found for a `KompactModel`, a model with its own builder and a plain model.

## [0.93.0] - 2026-11-05

### Added

- `updateMany(...$data)`: `update()` with several arrays merged, where a later key wins. Empty arrays are ignored, and a list changes nothing and returns `false`.

  ```php
  $order->updateMany($data, $order->compact('note'), ['status' => 'paid']);
  ```

### Tests

- Added tests for `updateMany()`, including a later key, empty arrays, a list, a value that is not an array, named arguments, columns that are not fillable and a model that is not saved.

## [0.92.0] - 2026-11-05

### Added

- `is_associative_array($value)`: whether the value is an array that is not a list.

### Changed

- **Breaking:** `merge_as_array()` merges associative arrays and collections with their keys, instead of flattening them to a list. A later key wins and nested values stay as they are. `null`, blank strings and empty arrays next to them are ignored. Any other value next to them still gives one flat list without keys.

  ```php
  merge_as_array(['a' => 1], ['b' => 2]); // ['a' => 1, 'b' => 2]
  merge_as_array(['a' => 1], 'x');        // [1, 'x']
  ```

### Tests

- Added tests for `merge_as_array()` with associative arrays and collections, blank values, mixed values, named arguments and numeric keys, and for `is_associative_array()`.

## [0.91.0] - 2026-11-04

### Added

- `wereChanged(...$columns)`: whether every column was changed by the last save.
- `wereNotChanged(...$columns)`: whether every column was not changed by the last save. Without columns, both methods read any column, like `wasChanged()`.

  ```php
  $order->wereChanged('status', 'note');
  $order->wereNotChanged('status', 'note');
  ```

### Tests

- Added tests for `wereChanged()` and `wereNotChanged()`, including no columns, right after `create()`, a `save()` without changes and a change that is not saved.

## [0.90.0] - 2026-11-04

### Added

- `assign()` also takes an array of `[column => value]`.

  ```php
  $order->assign(['status' => 'paid', 'note' => '-']);
  ```

### Changed

- **Breaking:** `isEmpty()`, `isEmptyAndDirty()`, `assignIfEmpty()` and `assignIfEmptyFrom()` are renamed to `isBlank()`, `isBlankAndDirty()`, `assignIfBlank()` and `assignIfBlankFrom()`.
- **Breaking:** these methods use Laravel's `blank()` instead of PHP's `empty()`, so `0`, `'0'` and `false` are no longer replaced, and a string of only spaces now is. `isBlank()` is now the opposite of `isFilled()`.
- The checks on lists inside the package use `blank()` too, with the same result.

### Tests

- Updated the tests of the renamed methods, and added tests for `0`, `'0'` and `false`, a string of only spaces and `assign()` with an array.

## [0.89.0] - 2026-11-04

### Added

- `qualify($column)`: a column with the table of the model, as a `RawQuery` that is already quoted and has the table prefix of the connection, so a chain can go on from it.

  ```php
  BlogPost::qualify('qty')->zeroIfNull()->sum()->as('total'); // SUM(COALESCE("blog_posts"."qty", 0)) AS total
  ```

- `foreignFrom()` has a second parameter for the prefix of the foreign key, like `foreign()`.

### Changed

- **Breaking:** `foreignFrom()` takes one model class and returns a `RawQuery`, quoted like `qualify()`, using the `$table` of that model. `pluck()` fails on it, so write the column as a string there.
- **Breaking:** `RawQuery::relations()` takes one model class, since a path with more of them is not a valid column. More classes are ignored without an error.

### Removed

- **Breaking:** `snakeTo()`. Use `qualify()`.

### Fixed

- `StaticH::getModel()` did not find the model when `path.model` ended with a backslash.

### Tests

- Updated the tests of `foreignFrom()` and `RawQuery::relations()`, and added tests for `qualify()`, including `havingRaw()` with a table prefix and another connection, and for `getModel()` with a trailing backslash.

## [0.88.0] - 2026-11-04

### Added

- `foreignFrom(...$modelClasses)`: the foreign key column of the model on another table.
- `snakeTo($column, ...$modelClasses)`: a column on another table.

  ```php
  User::foreignFrom(BlogPost::class);      // blog_posts.user_id
  User::snakeTo('title', BlogPost::class); // blog_posts.title
  ```

### Tests

- Added unit tests for `foreignFrom()` and `snakeTo()`, including a join with a table prefix.

## [0.87.0] - 2026-11-04

### Added

- `AndDirty` variants of the comparison methods, which also need the column to be dirty: `sameWithAndDirty()`, `notSameWithAndDirty()`, `sameWithOtherAndDirty()`, `sameWithOtherOrAndDirty()`, `notSameWithOtherAndDirty()`, `notSameWithOtherOrAndDirty()`, `matchAndDirty()`, `isMorphModelSameAndDirty()`, `isEmptyAndDirty()`, `isFilledAndDirty()`, `isNullAndDirty()` and `isNotNullAndDirty()`.

  ```php
  $order->sameWithAndDirty('status', 'paid'); // status has changed to 'paid' and is not saved yet
  ```

### Tests

- Added `AndDirtyTest`.

## [0.86.0] - 2026-11-04

### Added

- `getRelVia(...$relationClasses)`: the related model of nested relations, like `getVia()` without a column. It takes prefixed relations too.

  ```php
  $comment->getRelVia(Post::class, User::class); // $comment->post?->user
  ```

### Changed

- `getManyVia()` is no longer `@experimental`.

### Tests

- Added unit tests for `getRelVia()`.

## [0.85.0] - 2026-11-04

### Added

- `assign_as($value, ...$keys)`: `[key => value]` with the same value for every key.

### Tests

- Added unit tests for `assign_as()`.

## [0.84.0] - 2026-11-04

### Added

- Prefixed relations, written as `[prefix => model class]`, on `Convert::modelToRelation()`, `Arrange::relation()`, `Arrange::relations()`, `Builder\Relation::relation()`, `Builder\Relation::relations()`, `RawQuery::relations()`, `relationTo()`, `columnTo()`, `getVia()` and `getManyVia()`. Another array throws an `InvalidArgumentException`.

  ```php
  Convert::modelToRelation(['latest' => WorkOrderLedger::class]);       // latestWorkOrderLedger
  Convert::modelToRelation(['latest' => WorkOrderLedger::class], true, true); // latest_work_order_ledgers
  Arrange::relation('name', ['latest' => WorkOrderLedger::class]);      // latestWorkOrderLedger.name
  ```

- `singular(?string $prefix = null)` and `plural(?string $prefix = null)`: the relation name of the model with a prefix, e.g. `WorkOrderLedger::singular('latest')`.
- `array_key_values($array)`: `[key, value]` of an array with one item, or every key and then every value in one flat list.
- `array_normalize($list)`: the item of a list with one item, or the list as it is.

### Changed

- **Breaking:** the signatures of `relationTo()`, `columnTo()`, `getVia()`, `getManyVia()`, `singular()` and `plural()` changed for the prefix, so a class that overrides one of them with the old signature gives a fatal error.
- **Breaking:** `Arrange::relation()` and `Arrange::relations()` only flatten lists now. An array with string keys used to be flattened to its values: with one key it is now a prefixed relation, and with several keys it throws an `InvalidArgumentException`.

### Removed

- **Breaking:** `Helper\Arr::arrange()`, deprecated since 0.35.0. Use `str_concat()`.

### Tests

- Added `ConvertTest`, and unit tests for prefixed relations on `Arrange`, `Builder\Relation`, `RawQuery`, `StaticH`, `getVia()` and `getManyVia()`, and for `array_key_values()` and `array_normalize()`.

## [0.83.0] - 2026-11-04

### Added

- `Model\Builder`: Eloquent's `Builder` with `whereSameWith()`, `whereMorphType()`, `whereMorphTypeNot()`, `whereInRelation()` and a `pluck()` that returns a `Builder\Collection`. `KompactModel`, `KompactUser` and `KompactPivot` use it through `$builder`.
- `AdditionalQueries::randomId(...$filter)`: the id of a random row, with the arguments of `where()`, or `null` if there is none.
- `StaticH::baseName()`: the class name without its namespace.

### Changed

- **Breaking:** `whereSameWith()`, `whereMorphType()`, `whereMorphTypeNot()` and `whereInRelation()` moved from scopes on the `AdditionalQueries` trait to `Model\Builder`.
  - A model that only uses the trait has to set `protected static string $builder = Builder::class;`. Without it there is no error: Laravel reads the call as a dynamic where, e.g. `where same_with = ...`.
  - A scope of the same name on a model is no longer called, `hasNamedScope()` returns `false` for them, and they cannot be passed to `scopes()`.
  - They still group earlier conditions that contain an `or`, like a scope.
- **Breaking:** results of `Model\Collection` that are not models are now a `Builder\Collection` instead of Laravel's `Collection`: `pluck()`, `keys()`, `map()` to other values, `flatten()`, `countBy()`, etc. `Post::pluck()` too. So `get()` on them returns a `Str` for a string, and `=== 'value'` is `false`.

### Removed

- **Breaking:** `getDataFromRelation()` and `getDatasFromRelation()`, deprecated since 0.78.0. Use `getVia()` and `getManyVia()`.

### Tests

- Added `BuilderTest`, covering the grouping of an earlier `or`, a related model with and without the builder, and `pluck()`.
- Added unit tests for `randomId()`, `baseName()`, the collection of results that are not models, and the builder of `KompactModel`, `KompactUser` and `KompactPivot`.
- Removed the tests of the deprecated names.

## [0.82.0] - 2026-11-04

### Changed

- **Breaking:** `KompactUser` is now abstract, so it can only be extended.
- **Breaking:** `laravel/framework` (`^12.0|^13.0`) moved from `require-dev` to `require`, because `KompactUser` extends `Illuminate\Foundation\Auth\User`, which only that package has.
- `$collectionClass` moved from the `Kompact` trait to `KompactModel` and `KompactUser`. Another model that uses the `Kompact` trait has to set it itself to get `Model\Collection`.

### Fixed

- Fatal error on PHP 8.3 and 8.4 when loading `KompactModel` or `KompactUser` in 0.81.0: `Model and Kompact define the same property ($collectionClass)`. PHP before 8.5 binds a trait after the parent class, so the different default value of the trait's property was incompatible with `Model`.

### Tests

- Added unit tests for the abstract `KompactUser`, the collection of `KompactUser`, and a check that the `Kompact` trait declares no property of `Model`, since a run on PHP 8.5 alone does not show that fatal error.

## [0.81.0] - 2026-11-03

### Added

- `KompactUser`: Laravel's `Illuminate\Foundation\Auth\User` with everything `KompactModel` has, to extend for the user model.
- `Kompact` trait: every trait of `KompactModel`, `$useSoftDelete` and `flushKompactCache()`, shared by `KompactModel` and `KompactUser`.
- `Model\Collection`: Eloquent's `Collection` with the methods of `Builder\Collection`, sharing them through the `Builder\Trait\Kollection` trait.
- `AdditionalQueries::compact(...$columns)`: `[column => value]` for the given columns, from `model_compact()`.
- `sumAndCompact(...$columns)` on `Builder\Collection` and `Model\Collection`: the sum of each column, as `[column => sum]`.
- `Model\Collection::firstAndCompact(...$columns)`: `[column => value]` of the first model. An empty collection gives `null` for each column.

  ```php
  $user->compact('name', 'email');            // ['name' => 'Ana', 'email' => 'ana@example.com']
  Post::all()->sumAndCompact('views');        // ['views' => 120]
  Post::all()->firstAndCompact('id', 'name'); // ['id' => 1, 'name' => 'First']
  ```

### Changed

- **Breaking:** renamed the `DynamicFillableColumnDefinition` trait to `AutoFillable`, and `DynamicModelRelation` to `AutoRelation`, without keeping the old names.
- Results of `KompactModel`, `KompactUser` and `KompactPivot` now use `Model\Collection` instead of Eloquent's `Collection`, which it extends. As on `Builder\Collection`, `get()`, `before()` and `after()` return a string value or default as a `Str`, and an array as a collection. A model with `#[CollectedBy]` or its own `$collectionClass` keeps that class.
- `Filterable::getCountForFilter()` returns `?static` instead of `?KompactModel`, so it also works on a model that does not extend `KompactModel`.
- `php artisan migrate` also flushes the cache of `KompactUser`.

### Removed

- **Breaking:** the `RelationData` trait, deprecated in 0.80.0. Use `AdditionalQueries` instead.

### Fixed

- `$useSoftDelete = false` now turns soft deletes off for `delete()`. It used to fail on a table without a `deleted_at` column, and to fill that column instead of removing the row on a table with it.

### Tests

- Added unit tests for `KompactUser`, the `Kompact` trait, `Model\Collection`, `compact()`, `sumAndCompact()`, `firstAndCompact()` and `$useSoftDelete`.
- Renamed `RelationDataTest` to `GetViaTest`, without the tests of the removed trait.

## [0.80.0] - 2026-11-03

### Added

- `StaticH::foreign($prefix = null)`: the foreign key column of the model, from `Convert::modelToColumn()`. It always ends with `_id`, even for a model with another primary key, unlike Eloquent's `getForeignKey()`.

  ```php
  BlogPost::foreign();       // blog_post_id
  BlogPost::foreign('from'); // from_blog_post_id
  ```

### Changed

- Moved `getVia()`, `getManyVia()`, `getDataFromRelation()` and `getDatasFromRelation()` to `AdditionalQueries`. `KompactModel` and `KompactPivot` keep every method, and no longer use `RelationData`.
- `RelationData` now only uses `AdditionalQueries`, so a model using it also gets every other method of `AdditionalQueries`. A model can use both traits.

### Deprecated

- `RelationData` trait, use `AdditionalQueries` instead.

### Tests

- Added unit tests for `foreign()`, the deprecated trait and using both traits on a model.

## [0.79.0] - 2026-11-03

### Added

- `Builder\Collection::deleteNull()`: a new collection without the `null` values, keeping the keys. Blank strings, empty arrays, `0`, `'0'` and `false` are kept, unlike `filterFilled()`, which also removes blank strings and empty arrays or collections. The original collection is left as it is.

  ```php
  collect(['a', null, '', 0])->deleteNull()->all(); // [0 => 'a', 2 => '', 3 => 0]
  ```

### Tests

- Added unit tests for `deleteNull()`.

## [0.78.0] - 2026-11-03

### Added

- `RelationData::getVia()` and `RelationData::getManyVia()`: shorter names for `getDataFromRelation()` and `getDatasFromRelation()`, with the same parameters and results. `getManyVia()` is `@experimental`.

  ```php
  $comment->getVia('name', Post::class, User::class);                // $comment->post?->user?->name
  $comment->getManyVia(['name', 'email'], Post::class, User::class); // ['Ana', 'ana@example.com']
  ```

### Deprecated

- `RelationData::getDataFromRelation()`, use `getVia()` instead.
- `RelationData::getDatasFromRelation()`, use `getManyVia()` instead.

### Tests

- Added unit tests for `getVia()`, `getManyVia()` and the deprecated names.

## [0.77.0] - 2026-11-03

### Added

- `StaticH::columnTo($columnName, ...$modelClasses)`: like `relationTo()`, with a column at the end of the path, from `Arrange::relation()`. An empty column gives the same path as `relationTo()`.

  ```php
  User::columnTo('name');                   // user.name
  User::columnTo('name', 'roles');          // user.roles.name
  User::columnTo('title', BlogPost::class); // user.blogPost.title
  ```

### Changed

- `StaticH::relationTo()` now goes through `columnTo()`, so a model that overrides `columnTo()` changes `relationTo()` as well. Its results are otherwise the same.

### Documentation

- Documented `singular()`, `plural()`, `relationTo()` and `columnTo()` in the README.

### Tests

- Added unit tests for `columnTo()`.

## [0.76.0] - 2026-11-03

### Added

- `StaticH::relationTo(...$modelClasses)`: a relation path that starts with the singular name of the model, from `Arrange::relation()`, for use on another model that has a relation to it. Classes become singular names, and other strings are kept as they are, so write a plural relation as a string.

  ```php
  User::relationTo(BlogPost::class); // user.blogPost
  User::relationTo('roles');         // user.roles

  Order::with(User::relationTo('roles')); // order → user → roles
  ```

### Tests

- Added unit tests for `relationTo()`.

## [0.75.0] - 2026-11-03

### Added

- `StaticH::singular()` and `StaticH::plural()`: the relation name of the model in camelCase, from `Convert::modelToRelation()`. A subclass gives its own name, and a morph alias is not used.

  ```php
  BlogPost::singular(); // blogPost
  BlogPost::plural();   // blogPosts
  ```

### Tests

- Added unit tests for `singular()` and `plural()`.

## [0.74.0] - 2026-11-03

### Added

- `AdditionalQueries::whereInRelation()` scope: `whereHas()` with `whereIn()` on a column of the relation. Nested relations (`author.tags`) work, and an empty list of values finds nothing. On a `belongsToMany` relation, a column that is also on the pivot table has to be written with its table (`'tags.id'`), or the query fails with an ambiguous column error.

  ```php
  Order::whereInRelation('items', 'status', ['paid', 'sent'])->get();
  ```

### Tests

- Added unit tests for `whereInRelation()` on `hasMany`, `belongsTo`, `belongsToMany`, `morphTo`, self-referencing and nested relations.

## [0.73.0] - 2026-11-03

### Added

- `array_key_change()` helper function to rename an array key in place. The key moves to the end of the array and an existing `$newKey` is replaced. A missing `$oldKey` gives PHP's `Undefined array key` warning, which Laravel turns into an `ErrorException`. The same key for both leaves the array as it is.

  ```php
  use function JundFauz\EloquentKompact\array_key_change;

  $data = ['name' => 'Ana', 'age' => 20];
  array_key_change($data, 'name', 'full_name'); // ['age' => 20, 'full_name' => 'Ana']
  ```

### Tests

- Added unit tests for `array_key_change()`.

## [0.72.0] - 2026-11-02

### Added

- `AdditionalQueries::sameWithOtherOr()`, `notSameWithOther()` and `notSameWithOtherOr()`, the other forms of `sameWithOther()`. The comparison is strict and after casting, so objects such as the Carbon dates of `datetime` columns are never the same. They return `false` when no column is given.

  ```php
  $order->sameWithOtherOr($otherOrder, 'tenant_id', 'branch_id');    // at least one column is the same
  $order->notSameWithOther($otherOrder, 'tenant_id', 'branch_id');   // every column is different
  $order->notSameWithOtherOr($otherOrder, 'tenant_id', 'branch_id'); // at least one column is different
  ```

### Tests

- Added unit tests for `sameWithOtherOr()`, `notSameWithOther()` and `notSameWithOtherOr()`.

## [0.71.0] - 2026-11-02

### Added

- `AdditionalQueries::assignIfNull()` and `assignIfNullFrom()`, like `assignIfEmpty()` and `assignIfEmptyFrom()` but only a `null` attribute is replaced, so `''`, `0` and `false` are kept. `assignIfNull()` takes a column and a value, or an array of `[column => value]`.

  ```php
  $order->assignIfNull('note', '-');
  $order->assignIfNull(['note' => '-', 'status' => 'new']);
  $order->assignIfNullFrom($otherOrder, 'tenant_id', 'branch_id');
  ```

- `AdditionalQueries::isFilled()`, `isNull()` and `isNotNull()` to check an attribute. `isFilled()` uses Laravel's `filled()`, so `0`, `'0'` and `false` are filled, while `null`, blank strings and empty arrays are not. A model that declares its own method with one of these names must use the same signature.

  ```php
  $order->isFilled('note');
  $order->isNull('note');
  $order->isNotNull('note');
  ```

### Tests

- Added unit tests for `assignIfNull()`, `assignIfNullFrom()`, `isFilled()`, `isNull()` and `isNotNull()`.

## [0.70.0] - 2026-11-02

### Added

- `AdditionalQueries::assignIfEmpty()` also takes an array of `[column => value]`.

  ```php
  $order->assignIfEmpty(['note' => '-', 'status' => 'new']);
  ```

- `AdditionalQueries::isEmpty()` to check whether an attribute is PHP's `empty()`. A model that declares its own `isEmpty()` must use the same signature.

  ```php
  $order->isEmpty('note'); // true
  ```

### Tests

- Added unit tests for `assignIfEmpty()` with an array and for `isEmpty()`.

## [0.69.0] - 2026-11-02

### Added

- `AdditionalQueries::assign()`, `assignFrom()`, `assignIfEmpty()` and `assignIfEmptyFrom()` to set attributes from a value or from the same columns of another model, without saving. The `IfEmpty` variants only set an attribute that is PHP's `empty()`, so `null`, `''`, `'0'`, `0`, `false` and `[]` are replaced.

  ```php
  $order->assign('status', 'paid');
  $order->assignFrom($otherOrder, 'tenant_id', 'branch_id');
  $order->assignIfEmpty('note', '-');
  $order->assignIfEmptyFrom($otherOrder, 'tenant_id', 'branch_id');
  ```

### Tests

- Added unit tests for `assign()`, `assignFrom()`, `assignIfEmpty()` and `assignIfEmptyFrom()`.

## [0.68.0] - 2026-11-02

### Added

- `AdditionalQueries::notSameWith()`, the opposite of `sameWith()`: a shorthand for `$model->{$column} !== $value`, after casting.

  ```php
  $user->notSameWith('role', 'admin'); // true
  ```

### Tests

- Added unit tests for `notSameWith()`.

## [0.67.0] - 2026-11-02

### Added

- `higher_than()` and `lower_than()` helper functions, for `$a > $b` and `$a < $b`. They take an `int`, a `float` or a numeric string, such as the value of a `decimal` cast. A string that is not numeric is compared as text.

  ```php
  use function JundFauz\EloquentKompact\higher_than;
  use function JundFauz\EloquentKompact\lower_than;

  higher_than($order->weight_gram, '2.50'); // true for '2.75'
  lower_than(0.2, 0.9);                     // true
  ```

### Tests

- Added unit tests for `higher_than()` and `lower_than()`.

## [0.66.0] - 2026-11-02

### Added

- `same_with_one_of()` helper function to check whether a value is the same as one of the other values, with a strict `===` comparison like `same_with()`. It returns `false` when no other value is given.

  ```php
  use function JundFauz\EloquentKompact\same_with_one_of;

  same_with_one_of($status, 'paid', 'shipped'); // true
  same_with_one_of(1, '1');                     // false
  ```

### Tests

- Added unit tests for `same_with_one_of()`.

## [0.65.0] - 2026-11-02

### Added

- `AdditionalQueries::sameWithOther()` to check whether the given attributes of a model are the same as those of another model, using `sameWith()`: the comparison is strict and after casting, so objects such as the Carbon dates of `datetime` columns are never the same. It returns `false` when no column is given.

  ```php
  $order->sameWithOther($otherOrder, 'tenant_id', 'branch_id'); // true
  ```

### Tests

- Added unit tests for `sameWithOther()`.

## [0.64.0] - 2026-11-01

### Changed

- **BREAKING:** `Builder\Collection::get()`, `before()` and `after()` return a string value or default as a `Builder\Str` and an array as a `Collection`, like `getOr()`. Code that compares the result with `===` or passes it to a `string` parameter with `declare(strict_types=1)` must call `toString()`.

  ```php
  // 0.63
  collect(['name' => 'Ana'])->get('name');            // 'Ana'

  // 0.64
  collect(['name' => 'Ana'])->get('name')->toString(); // 'Ana'
  ```

### Removed

- The unused `collect()` import in `Builder\Str`.

### Tests

- Added unit tests for `Builder\Collection::get()`, `before()` and `after()`.

## [0.63.0] - 2026-11-01

### Added

- `RawQuery::recursiveUnion()`, the recursive CTE from any two queries that `recursive()` used to build, and the `RawQuery::limit()` chain method.

### Changed

- **BREAKING:** `RawQuery::recursive()` builds a recursive CTE over a self-referencing table from its parts: the columns, the anchor `WHERE` conditions and the `JOIN … ON` conditions of the recursive step. The outer `SELECT` columns come next and `UNION ALL` is the default. Pass two whole queries to `recursiveUnion()` instead, whose `$select` also comes before `$isUnionAll` and defaults to `UNION ALL`. Without `declare(strict_types=1)`, an old positional call does not fail on the `bool`, so update every call.

  ```php
  // 0.62
  RawQuery::recursive('tree', $anchor, $recursive, true, 'id');

  // 0.63
  RawQuery::recursiveUnion('tree', $anchor, $recursive, 'id');
  RawQuery::recursive('tree', 'subs', 'id', ['parent_id' => '?'], ['parent_id' => 'tree.id'], 'id');
  ```

### Tests

- Updated the `RawQuery::recursive()` unit tests and added unit tests for `recursiveUnion()` and `limit()`.

## [0.62.0] - 2026-11-01

### Added

- `Collection::getOrWithDefaultAsCollection()`, like `getOrWithDefault()` but the result is always a `Collection`: an array gives its items, a `null` gives an empty collection and any other value is wrapped in one.

  ```php
  collect(['nickname' => null])->getOrWithDefaultAsCollection('Guest', 'nickname')->all(); // ['Guest']
  ```

### Changed

- **BREAKING:** `Collection::getOr()` and `getOrWithDefault()` return a string value or default as a `Builder\Str` instead of a `string`, so the chain can go on with `Str` methods. Code that compares the result with `===` or passes it to a `string` parameter with `declare(strict_types=1)` must call `toString()`. A `Str` is an object, so an empty string is now truthy.

  ```php
  // 0.61
  collect(['name' => 'Ana'])->getOr('name');                       // 'Ana'

  // 0.62
  collect(['name' => 'Ana'])->getOr('name')->toString();           // 'Ana'
  collect(['name' => 'Ana'])->getOr('name')->upper()->toString();  // 'ANA'
  ```

### Tests

- Updated the `Builder\Collection` unit tests for string values returned as a `Str`, and added unit tests for `getOrWithDefaultAsCollection()`.

## [0.61.0] - 2026-11-01

### Added

- `collect()` helper function to create a `Builder\Collection`, like Laravel's global `collect()`. It lives in the `JundFauz\EloquentKompact` namespace, so Laravel's `collect()` is still used unless it is imported. Unlike Laravel's, it needs a value: call `collect([])` for an empty collection.

  ```php
  use function JundFauz\EloquentKompact\collect;

  collect(['nickname' => null, 'name' => 'Ana'])->getOr('nickname', 'name'); // 'Ana'
  ```

### Tests

- Added unit tests for `collect()`.

## [0.60.0] - 2026-11-01

### Added

- `array_get_or()` helper function to take the first value that is not `null`, in the order of the given keys. Keys may use dot notation, and missing keys are skipped. Only `null` is skipped: `''`, `0` and `false` are returned.

  ```php
  use function JundFauz\EloquentKompact\array_get_or;

  array_get_or(['nickname' => null, 'name' => 'Ana'], 'nickname', 'name'); // 'Ana'
  array_get_or(['user' => ['name' => 'Ana']], 'missing', 'user.name');      // 'Ana'
  ```

- `Builder\Collection`, extending Laravel's `Collection`, with `filterFilled()`, `getOr()` and `getOrWithDefault()`, built on `array_filter_filled()` and `array_get_or()`. An array value or default is returned as a `Collection`.

  ```php
  use JundFauz\EloquentKompact\Builder\Collection;

  $data = new Collection(['nickname' => null, 'name' => 'Ana', 'tags' => ['a', 'b']]);

  $data->getOr('nickname', 'name');             // 'Ana'
  $data->getOr('tags');                         // Collection ['a', 'b']
  $data->getOrWithDefault('Guest', 'nickname'); // 'Guest'
  ```

### Tests

- Added unit tests for `array_get_or()` and `Builder\Collection`.

## [0.59.0] - 2026-11-01

### Added

- `array_filter_filled()` helper function to keep only the values that are Laravel's `filled()`. `null`, blank strings (`''`, `'  '`) and empty arrays or collections are removed; `0`, `'0'` and `false` are kept. The keys are kept, and nested arrays are not filtered.

  ```php
  use function JundFauz\EloquentKompact\array_filter_filled;

  array_filter_filled(['a', '', null, 0, 'k' => ' ']); // [0 => 'a', 3 => 0]
  ```

### Tests

- Added unit tests for `array_filter_filled()`.

## [0.58.0] - 2026-11-01

### Added

- `array_pull_list()` helper function, like `array_pull()` but several keys give a list in the order of the given keys instead of `[key => value]`, to destructure the result. A single key still gives its value, and a missing key is `null`.

  ```php
  use function JundFauz\EloquentKompact\array_pull_list;

  [$name, $email] = array_pull_list($data, 'name', 'email'); // 'Ana', 'ana@example.com'
  array_pull_list($data, 'name');                            // 'Ana'
  ```

### Tests

- Added unit tests for `array_pull_list()`.

## [0.57.0] - 2026-10-31

### Fixed

- `Str::addWord()` and `addWordAtStart()` added a space next to an empty value or word: `Str::of()->addWord('a')` gave `' a'`. Empty words are now skipped: `'a'`.
- `Str::addPath()` and `addPathAtStart()` added a `/` next to an empty value or path, and kept the slashes around each part, so `Str::of('app/')->addPath('/Models')` gave `app///Models`. Empty paths are now skipped and the parts are joined with a single `/`: `app/Models`. The slashes at the start and end of the whole path are kept, so `Str::of('/var/')->addPath('www/')` gives `/var/www/`.

### Tests

- Added unit tests for `Str::addWord()`, `addWordAtStart()`, `addPath()` and `addPathAtStart()` with empty values and extra slashes.

## [0.56.0] - 2026-10-31

### Added

- `Str::addWordAtStart()` and `addPathAtStart()`, the counterparts of `addWord()` and `addPath()`, to prepend words with a space and paths with `/`.

  ```php
  Str::of('FROM users')->addWordAtStart('SELECT', 'id')->toString();    // SELECT id FROM users
  Str::of('User.php')->addPathAtStart('app', 'Models')->toString();    // app/Models/User.php
  ```

### Tests

- Added unit tests for `Str::addWordAtStart()` and `addPathAtStart()`.

## [0.55.0] - 2026-10-31

### Added

- `merge_as_array()` helper function to put every given value in one flat list. Nested arrays and collections are flattened with Laravel's `Arr::flatten()`, so their keys are dropped; `null` is kept and an empty array adds nothing.

  ```php
  use function JundFauz\EloquentKompact\merge_as_array;

  merge_as_array('a', ['b', ['c']], ['k' => 'd'], null); // ['a', 'b', 'c', 'd', null]
  ```

### Tests

- Added unit tests for `merge_as_array()`.

## [0.54.0] - 2026-10-31

### Added

- `RawQuery::asStr()`, the counterpart of `Str::asRawQuery()`, to continue with `Str` methods from the SQL.

  ```php
  RawQuery::select('id', 'users')->asStr()->addAtNewLine('LIMIT 10')->toString(); // "SELECT id FROM users\nLIMIT 10"
  ```

### Fixed

- The `Str` example of the 0.53.0 entry was split over two lines.

### Tests

- Added unit tests for `RawQuery::asStr()`.

## [0.53.0] - 2026-10-31

### Added

- `RawQuery::select()` and `RawQuery::recursive()` to start a `SELECT … FROM …` query and a recursive CTE, and the `where()` and `in()` chain methods.

  ```php
  RawQuery::create('id')->in(RawQuery::select('user_id', 'posts')->where('published_is'))->build();
  // id IN (SELECT user_id FROM posts WHERE published_is = ?)

  RawQuery::recursive('n', 'SELECT 1 AS x', 'SELECT x + 1 FROM n WHERE x < 5', true, 'x')->build();
  // WITH RECURSIVE n AS (SELECT 1 AS x UNION ALL SELECT x + 1 FROM n WHERE x < 5) SELECT x FROM n, on several lines
  ```

  `recursive()` selects `*` when no column is given. Its columns come after `$isUnionAll`, so pass `false` to give columns to a `UNION` query.

- `Str::addWord()`, `addIf()`, `addWordIf()`, `addAtNewLine()` and `newLineIfNotEmpty()`.

  ```php
  Str::of('UNION')->addWordIf($isUnionAll, 'ALL')->addAtNewLine('SELECT 1')->toString(); // "UNION ALL\nSELECT 1"
  ```

- `array_wrap()` helper function, a shorthand for Laravel's `Arr::wrap()`.

### Changed

- `RawQuery::cast()` and `as()` also accept a `RawQuery`.
- `Str::newLine()` appends `NEW_LINE` (`"\n"`) instead of Laravel's `PHP_EOL`, so it gives the same result on every OS (`PHP_EOL` is `"\r\n"` on Windows). A count of 0 or less appends nothing instead of throwing a `ValueError`.

### Tests

- Added unit tests for `RawQuery::select()`, `recursive()`, `where()`, `in()`, `cast()` and `as()` with a `RawQuery`, the new `Str` methods and `array_wrap()`.

## [0.52.0] - 2026-10-31

### Added

- `stringify()` helper function to cast every value of an array to a `string`, nested arrays included, keeping the keys. `null` and `false` become `''`; a value that cannot be cast, such as a `Closure` or an enum, throws an `Error`. It turns a list of `Builder\Relation` into the strings Eloquent's `with()`, `load()` and `loadMissing()` accept.

  ```php
  use function JundFauz\EloquentKompact\stringify;

  stringify([Relation::arrange()->relations(Post::class)->relation(User::class)]); // ['posts.user']
  $user->loadMissing(stringify([$postsUser, $comments]));
  ```

### Tests

- Added unit tests for `stringify()`.

## [0.51.0] - 2026-10-31

### Added

- `Builder\Relation`, an immutable relation path builder started with `Relation::arrange($column)`, with `relation()` and `relations()`. Unlike nested `Arrange` calls, the chain is read from left to right, and the column always comes last.

  ```php
  // Arrange
  Arrange::relations(Arrange::relation('name', User::class), Post::class); // posts.user.name

  // Relation
  Relation::arrange('name')->relations(Post::class)->relation(User::class)->build(); // posts.user.name
  ```

  It is `Stringable` and a query `Expression`. Eloquent's `with()`, `load()` and `loadMissing()` do not accept it as it is: call `build()` or cast it to a `string`.

- `relation_concat()` helper function to join strings with `.`.

### Changed

- `AdditionalQueries::getMany()` declares its `array` return type. A model that overrides `getMany()` must declare it too.

### Tests

- Added unit tests for `Builder\Relation` and `relation_concat()`.

## [0.50.0] - 2026-10-31

### Added

- `AdditionalQueries::getMany()` to read several attributes of a model at once, as a list in the order of the given columns. A missing attribute is `null`.

  ```php
  $user->getMany('name', 'email'); // ['Ana', 'ana@example.com']
  ```

### Tests

- Added unit tests for `getMany()`.

## [0.49.0] - 2026-10-31

### Added

- `StaticH::morphClass()`, a static shorthand for `getMorphClass()`: the morph alias of the model if it is in `Relation::morphMap()`, or its class name.

  ```php
  Post::morphClass(); // 'App\Models\Post', or 'post' with Relation::morphMap(['post' => Post::class])
  ```

### Tests

- Added unit tests for `StaticH::tableName()` and `morphClass()`.

## [0.48.0] - 2026-10-31

### Added

- `add_tab()` helper function to indent a sentence with a number of tabs (1 by default). A count of 0 or less leaves the sentence as it is.

  ```php
  use function JundFauz\EloquentKompact\add_tab;

  add_tab('return $value;');    // '    return $value;'
  add_tab('return $value;', 2); // '        return $value;'
  ```

- `TAB` constant (4 spaces).

### Tests

- Added unit tests for `add_tab()` and `TAB`.

## [0.47.0] - 2026-10-31

### Added

- `Regex::startsWith()`, the counterpart of `endsWith()`, to anchor the pattern at the start of the string.

  ```php
  Regex::create()->startsWith('app'); // /^app/
  ```

### Changed

- **BREAKING:** The `AdditionalQueries::wheres()` scope was renamed to `whereSameWith()`. An old call does not throw right away: Laravel reads `wheres()` as a dynamic where on a column named `s`, so the query fails when it runs.

  ```php
  // 0.46
  Order::wheres($otherOrder, 'tenant_id', 'branch_id')->get();

  // 0.47
  Order::whereSameWith($otherOrder, 'tenant_id', 'branch_id')->get();
  ```

### Tests

- Added unit tests for `Regex`, including `startsWith()`.
- Added unit tests for `whereSameWith()`.

## [0.46.0] - 2026-10-31

### Added

- `AdditionalQueries::whereMorphTypeNot()` scope, the opposite of `whereMorphType()`: it leaves out the rows whose morph type column points to the model class, using its morph alias if the class is in `Relation::morphMap()`. Rows whose morph type is `NULL` are left out too.

  ```php
  Comment::whereMorphTypeNot('commentable', Post::class)->get(); // where not commentable_type = 'App\Models\Post'
  ```

### Removed

- **BREAKING:** Support for Laravel 11, which is out of security support. The package now requires Laravel 12 or 13 (`illuminate/support`, `illuminate/database` and `illuminate/console` `^12.0|^13.0`); Composer keeps apps on Laravel 11 at 0.45.
- Laravel 11 from the GitHub Actions test matrix.

### Tests

- Added unit tests for `whereMorphTypeNot()`.
- Removed the Laravel 11 skip from the `Str::plural()` `$prependCount` test.

## [0.45.0] - 2026-10-31

### Added

- `AdditionalQueries::isMorphModelSame()` to check whether a model's morph type attribute points to a model class, using its morph alias if the class is in `Relation::morphMap()`. The comparison is strict, like `sameWith()`.

  ```php
  $comment->isMorphModelSame('commentable', Post::class); // true
  ```

### Tests

- Added unit tests for `isMorphModelSame()`.

## [0.44.0] - 2026-10-30

### Added

- `Str::asRawQuery()` to start a `RawQuery` from the value.

  ```php
  Str::of('price')->asRawQuery()->sum()->build(); // SUM(price)
  ```

### Changed

- **BREAKING:** `RawQuery::and()` takes a single `string` condition instead of several `string|RawQuery` conditions. Extra arguments are silently ignored by PHP, so an old call with several conditions does not fail but drops every condition after the first; chain `and()` instead. A `RawQuery` argument is still turned into a string, except in a file with `declare(strict_types=1)`, where it throws a `TypeError`. `RawQuery::create()->and('a')` now gives ` AND a` instead of `a`.

  ```php
  // 0.43
  RawQuery::create('a = 1')->and('b = 2', 'c = 3');

  // 0.44
  RawQuery::create('a = 1')->and('b = 2')->and('c = 3');
  ```

- **BREAKING:** `RawQuery::flexibleCase()` and `RawQuery::relations()` return a `RawQuery` instead of a `string`, so the chain can go on. Code that uses the result as a string through Laravel's raw methods or string interpolation is not affected; code that needs a real `string` (comparison with `===`, a `string` parameter with `declare(strict_types=1)`) must call `build()`.

  ```php
  // 0.43
  $sql = RawQuery::flexibleCase('a = 1');

  // 0.44
  $sql = RawQuery::flexibleCase('a = 1')->build();
  RawQuery::relations('title', User::class)->count()->build(); // COUNT(users.title)
  ```

### Tests

- Updated the `RawQuery` unit tests for the single-condition `and()`, and for `flexibleCase()` and `relations()` returning a `RawQuery`.
- Added unit tests for `Str::asRawQuery()`.

## [0.43.0] - 2026-10-30

### Added

- `_type` column token (`Creator::Type`) for morph type columns, with `Creator::type()` and `Checker::isType()`.

  ```php
  Creator::type('commentable'); // commentable_type
  ```

- `AdditionalQueries::whereMorphType()` scope to filter a morph type column by a model class, using its morph alias if the class is in `Relation::morphMap()`.

  ```php
  Comment::whereMorphType('commentable', Post::class)->get(); // where commentable_type = 'App\Models\Post'
  ```

### Changed

- Columns ending in `_type` are now read as having a token: `Creator::getColumnType('blood_type')` returns `_type` instead of `''`, and `Creator::getPlainColumnName('blood_type')` returns `blood` instead of `blood_type`. No cast is added for them.

### Tests

- Added unit tests for the `_type` token and `whereMorphType()`.

## [0.42.0] - 2026-10-30

### Added

- `array_pull()` helper function, a shorthand for `Arr::pullMany()`: it removes the given keys from the array and returns the value of a single key, or `[key => value]` for several keys. A missing key is `null`.

  ```php
  use function JundFauz\EloquentKompact\array_pull;

  array_pull($data, 'name');          // 'Ana'
  array_pull($data, 'name', 'email'); // ['name' => 'Ana', 'email' => 'ana@example.com']
  ```

### Tests

- Added unit tests for `array_pull()`.

## [0.41.0] - 2026-10-30

### Added

- `Str::addPath()` to append paths with `/`, and `Str::appPath()` to resolve the value inside the app directory with Laravel's `app_path()`.

  ```php
  Str::of('Models')->addPath('User.php')->appPath()->toString(); // {app_path}/Models/User.php
  ```

### Changed

- `Str::of()` and the `Str` methods added by the package return `static` instead of `self`, so a subclass of `Str` keeps its own class through the chain.

### Tests

- Added unit tests for `Str::addPath()`, `appPath()` and subclasses of `Str`.

## [0.40.0] - 2026-10-30

### Added

- `model_compact()` helper function to take the given attributes of a model as `[column => value]`, after casting. A missing attribute is `null`, and a loaded relation is converted to an array.

  ```php
  use function JundFauz\EloquentKompact\model_compact;

  model_compact($user, 'name', 'active_is'); // ['name' => 'Ana', 'active_is' => true]
  ```

### Tests

- Added unit tests for `model_compact()`.

## [0.39.1] - 2026-10-30

### Fixed

- The mixin classes generated by `php artisan kompact:ide-helper` had the same short name as their model (`EloquentKompact\IdeHelper\App\Models\User`), so IDEs could offer them as a second `User` class. They are now prefixed with `_EK_` (`EloquentKompact\IdeHelper\App\Models\_EK_User`); run the command again to regenerate the file and `ide.json`.
- The generated `_ide_helper_kompact.php` is now marked `/** @noinspection all */`, so PhpStorm does not report inspections in it.
- The closing backtick was missing in the "Generated by `php artisan kompact:ide-helper`" comment of the generated file.

### Tests

- Added unit tests for the mixin names, mixin blocks and file header generated by `kompact:ide-helper`.

## [0.39.0] - 2026-10-30

### Changed

- **BREAKING:** `Arrange::relation()` and `Arrange::relations()` return a `string` again instead of a `Builder\Str`, as before 0.35.0. Code that chains `Str` methods on the result must wrap it first:

  ```php
  // 0.38
  Arrange::relation('name', User::class)->upper();

  // 0.39
  Str::of(Arrange::relation('name', User::class))->upper();
  ```

  Code that only uses the result as a string is not affected.

### Tests

- Added unit tests for `Arrange::relation()` and `relations()`, and for `RawQuery::relations()` returning a `string`.

## [0.38.1] - 2026-10-30

### Fixed

- `Str::addNamespace()` kept the backslashes around each part, so `Str::of('App\\')->addNamespace('\\Models')` gave `App\\\Models`. It now trims them like `addNamespaceAtStart()`: `App\Models`.
- Typo in the `php artisan kompact:ide-helper` summary (`writtent` → `written`).

### Tests

- Added unit tests for `Str::addNamespace()` with leading and trailing backslashes.

## [0.38.0] - 2026-10-30

### Added

- `Str::addNamespace()` to append namespaces with `\`.

  ```php
  Str::of('App')->addNamespace('Models', 'User')->toString(); // App\Models\User
  ```

### Fixed

- `php artisan kompact:ide-helper` printed its summary in Indonesian; it is now in English.

### Tests

- Added unit tests for `Str::addNamespace()`.

## [0.37.0] - 2026-10-30

### Removed

- **BREAKING:** The `column.to_be_replaced` config. `Creator` always puts the column type token at the end of the column name (`user_id`), so a config that set `'/^/'` for the prefix scheme now silently gets the suffix scheme. A published config may keep the `column` key; it is ignored.

### Changed

- `Creator` no longer reads the config, so it works without a booted Laravel app.

### Tests

- Replaced the `Creator` tests for the `column.to_be_replaced` config with a test that the suffix scheme is always used.

## [0.36.0] - 2026-10-30

### Added

- `Str::removeStart()` and `removeEnd()` to remove a string only at the start or end, as `StrB` had before 0.35.0.

  ```php
  Str::of('app/Models/app')->removeStart('app/')->toString(); // Models/app
  Str::of('app/Models/app')->removeEnd('/app')->toString();   // app/Models
  ```

- README sections for every feature: the column naming convention, `KompactModel` and its traits, the IDE helper, the migration helpers, `Str`, `BoolB`, `Regex`, the helper functions and the other helpers.

### Fixed

- The README said `RawQuery` methods change the same instance; they return a new one since 0.15.0.

### Tests

- Added unit tests for `Str::removeStart()` and `removeEnd()`.

## [0.35.0] - 2026-10-30

### Added

- `php artisan kompact:ide-helper` to generate `_ide_helper_kompact.php` and register it in `ide.json`, so IDEs autocomplete the relations resolved by `DynamicModelRelation`. Set `KOMPACT_IDE_HELPER=true` to run it automatically after `php artisan migrate` in the local environment.
- `column.to_be_replaced` config to choose where `Creator` puts the column type token. The default `Regex::create()->endsWith()` (`/$/`) keeps the suffix scheme (`user_id`); `/^/` switches to a prefix scheme.
- `Builder\Str`, extending Laravel's `Stringable`, with `replaceByRegex()`, `removeByRegex()`, `join()`, `concat()`, `add()`, `addAtStart()`, `addNamespaceAtStart()`, `emptyIfFalse()`, `relation()`, `sameWith()` and `notSameWith()`. `sameWith()` and `notSameWith()` compare strictly, unwrapping any Laravel `Stringable`.

  ```php
  Str::of('App/Models')->removeByRegex('/^app\//i')->toString(); // Models
  Str::of('user')->relation()->sameWith('user_id');             // true
  ```

- `word_concat()`, `schema_concat()`, `write_line()`, `comment()`, `namespace_concat()`, `path_concat()`, `full_path_on_app()`, `array_flat()`, `str_before_last()`, `str_lower()`, `str_upper()`, `same_with()`, `not_same_with()` and `not()` helper functions. `str_concat()` and the other joining functions also accept arrays, which are flattened.
- `NEW_LINE`, `DISTANCE_LINE`, `NAMESPACE_DELIMITER` and `PATH_DELIMITER` constants.
- Dependency on `illuminate/console`.

### Changed

- **BREAKING:** `Builder\StrB` was replaced by `Builder\Str`, which extends Laravel's `Stringable` instead of the internal `Builder`. Every Laravel `Stringable` method is available, but:
  - `StrB::initiate()` is now `Str::of()`, and `build()` is now `toString()`, `value()` or a `(string)` cast.
  - The third argument of `replace()` and the second argument of `remove()` now mean case sensitive, not regex, so an old call with `true` no longer fails but replaces the pattern as plain text. Use `replaceByRegex()` and `removeByRegex()` instead.
  - `removeStart()` and `removeEnd()` were removed; use `replaceStart($search, '')` and `replaceEnd($search, '')` instead.

  ```php
  // 0.34
  StrB::initiate('App/Models')->replace('/^app\//i', '', true)->build();

  // 0.35
  Str::of('App/Models')->replaceByRegex('/^app\//i', '')->toString();
  ```

- **BREAKING:** The helper functions are no longer global; they live in the `JundFauz\EloquentKompact` namespace, as do the new constants.

  ```php
  use function JundFauz\EloquentKompact\is_not_null;
  use function JundFauz\EloquentKompact\str_concat;
  ```

- **BREAKING:** `Helper\Path` is marked `@internal`, and `Path::concat()`, `namespaceConcat()` and `fullPathOnApp()` were removed. A published `config/eloquent-kompact.php` that uses them must be updated:

  ```php
  // 0.34
  use JundFauz\EloquentKompact\Helper\Path;
  'model' => Path::namespaceConcat('App', 'Models'),

  // 0.35
  use function JundFauz\EloquentKompact\namespace_concat;
  'model' => namespace_concat('App', 'Models'),
  ```

  `path_concat()` and `full_path_on_app()` replace `Path::concat()` and `Path::fullPathOnApp()`.

- **BREAKING:** `Creator::getPlainColumnName()` returns a `Builder\Str` instead of a `string`.
- **BREAKING:** `Arrange::relation()` and `Arrange::relations()` return a `Builder\Str` instead of a `string`.
- `Creator` reads its token position from the `column.to_be_replaced` config instead of a constant, so it needs a booted Laravel app.

### Deprecated

- `Arr::arrange()`; use `str_concat()` instead.

### Tests

- Added unit tests for `Builder\Str`, `Creator` and the helper functions and constants.
- Replaced the `StrB` unit tests with `Str` unit tests.

## [0.34.0] - 2026-10-29

### Added

- `StrB::lower()` and `upper()`, backed by Laravel's `Str`, multibyte safe.

  ```php
  StrB::initiate('BlogPost')->lower()->build(); // blogpost
  ```

- Global `str_concat()` helper function to join strings without a delimiter.

  ```php
  str_concat('a', 'b', 'c'); // abc
  ```

### Changed

- **BREAKING:** The `ErrorThrow` trait moved from `Internal\Error` to `Helper\Error` and is no longer `@internal`.

  ```php
  // 0.33
  use JundFauz\EloquentKompact\Internal\Error\ErrorThrow;

  // 0.34
  use JundFauz\EloquentKompact\Helper\Error\ErrorThrow;
  ```

### Removed

- **BREAKING:** `Helper\Str`, deprecated since 0.22.0. Use `Builder\StrB` for the package methods and `Illuminate\Support\Str` for the Laravel methods.

  ```php
  // 0.33
  Str::concat('a', 'b');
  Str::ifTrue($condition, 'a');

  // 0.34
  StrB::initiate('a')->concat('b')->build(); // or str_concat('a', 'b')
  StrB::initiate('a')->emptyIfFalse($condition)->build();
  ```

- **BREAKING:** `Helper\Compare`, deprecated since 0.30.0; use `BoolB::compare()` instead.

  ```php
  // 0.33
  Compare::of($a)->sameWith($b);

  // 0.34
  BoolB::compare($a)->sameWith($b)->result;
  ```

- **BREAKING:** `same_with()`, deprecated since 0.27.0; use `BoolB::compare()->sameWith()` instead.

### Tests

- Added unit tests for `StrB::lower()`, `upper()` and `str_concat()`.
- Removed the tests for `Helper\Compare` and `same_with()`.

## [0.33.0] - 2026-10-29

### Changed

- `StrB::emptyIfFalse()` accepts any value instead of only a `bool`, and empties the string when the value is falsy (`false`, `0`, `''`, `'0'`, `null`, `[]`).

  ```php
  StrB::initiate('a')->emptyIfFalse($user->nickname)->build();
  ```

### Tests

- Added unit tests for `StrB::emptyIfFalse()` with non-boolean values.

## [0.32.0] - 2026-10-29

### Added

- `StrB::before()`, `beforeLast()`, `after()`, `afterLast()` and `between()`, backed by Laravel's `Str`, to take the part of a string before, after or between given strings. If a given string is not found or empty, the whole string is kept. `between()` takes the part from the first `$from` to the last `$to`.

  ```php
  StrB::initiate('App\Models\User')->afterLast('\\')->build();          // User
  StrB::initiate('App\Models\User')->after('\\')->beforeLast('\\')->build(); // Models
  StrB::initiate('[a] [b]')->between('[', ']')->build();                // a] [b
  ```

### Tests

- Added unit tests for `StrB::before()`, `beforeLast()`, `after()`, `afterLast()` and `between()`.

## [0.31.0] - 2026-10-29

### Added

- `BoolB::andGroup()` and `orGroup()` to combine with another `BoolB` (or a `bool`) as a group, instead of chaining from left to right.

  ```php
  // $isAdmin && ($isActive || $isVerified)
  BoolB::compare($user->role)->sameWith('admin')
      ->andGroup(BoolB::compare($user->status)->sameWith('active')->or($user->verified_at)->notSameWith(null))
      ->result;
  ```

### Changed

- `BoolB::initiate()` also accepts a `BoolB`, and returns it as-is.

### Tests

- Added unit tests for `BoolB::andGroup()`, `orGroup()` and `initiate()` with a `BoolB`.

## [0.30.0] - 2026-10-29

### Added

- `BoolB::compare()` to start a boolean from a strict comparison, with `sameWith()` and `notSameWith()`.

  ```php
  BoolB::compare($status)->sameWith('active')->result;
  ```

### Changed

- **BREAKING:** `BoolB::and()` and `or()` take a value to compare instead of a `bool`, and return a comparison to finish with `sameWith()` or `notSameWith()`. Chains are still evaluated from left to right.

  ```php
  // 0.29
  BoolB::initiate($user->is_active)->and($user->role === 'admin')->result;

  // 0.30
  BoolB::initiate($user->is_active)->and($user->role)->sameWith('admin')->result;
  ```

- **BREAKING:** `BoolB::set()` is now `private`.
- **BREAKING:** The `set()` method of the `Internal\Concerns\Builder` base class is now `protected`, so `RawQuery::set()`, `Regex::set()` and `StrB::set()` can no longer be called from outside.

### Removed

- **BREAKING:** `BoolB::create()`, deprecated since 0.26.0; use `BoolB::initiate()` instead.

### Deprecated

- `Helper\Compare`; use `BoolB::compare()` instead.

  ```php
  // 0.29
  Compare::of($a)->sameWith($b);

  // 0.30
  BoolB::compare($a)->sameWith($b)->result;
  ```

### Tests

- Updated the `BoolB` unit tests for `compare()`, `sameWith()` and `notSameWith()` chains.

## [0.29.0] - 2026-10-28

### Added

- `StrB::replaceStart()` and `replaceEnd()`, backed by Laravel's `Str`, to replace a string only at the start or end.
- `StrB::removeStart()` and `removeEnd()` to remove a string only at the start or end.

  ```php
  StrB::initiate('app/Models/app')->removeStart('app/')->build(); // Models/app
  StrB::initiate('app/Models/app')->removeEnd('/app')->build();   // app/Models
  ```

### Tests

- Added unit tests for `StrB::replaceStart()`, `replaceEnd()`, `removeStart()` and `removeEnd()`.

## [0.28.0] - 2026-10-28

### Added

- `StrB::concat()` to append strings without a delimiter.

  ```php
  StrB::initiate('a')->concat('b', 'c')->build(); // abc
  ```

### Changed

- The `Str::concat()` deprecation now points to `StrB::concat()` instead of `StrB::join()`.

  ```php
  // 0.27
  StrB::initiate('a')->join('', 'b', 'c')->build();

  // 0.28
  StrB::initiate('a')->concat('b', 'c')->build();
  ```

### Tests

- Added unit tests for `StrB::concat()`.

## [0.27.0] - 2026-10-28

### Added

- `Helper\Compare`, started with `Compare::of()`, with `sameWith()` and `notSameWith()` for strict `===` / `!==` comparison.

  ```php
  Compare::of($status)->sameWith('active');
  ```

### Deprecated

- `same_with()`; use `Compare::of()->sameWith()` instead.

  ```php
  // 0.26
  same_with($a, $b);

  // 0.27
  Compare::of($a)->sameWith($b);
  ```

### Tests

- Added unit tests for `Compare`.

## [0.26.0] - 2026-10-28

### Added

- `BoolB::initiate()`, matching `StrB::initiate()`.

### Deprecated

- `BoolB::create()`; use `BoolB::initiate()` instead.

  ```php
  // 0.25
  BoolB::create($user->is_active)->and($user->is_verified)->result;

  // 0.26
  BoolB::initiate($user->is_active)->and($user->is_verified)->result;
  ```

## [0.25.0] - 2026-10-28

### Added

- `Builder\BoolB`, an immutable boolean builder started with `BoolB::create()`, with `and()`, `or()` and `set()`. The value is read from the readonly `result` property.

  ```php
  BoolB::create($user->is_active)->and($user->is_verified)->or($user->is_admin)->result;
  ```

- `same_with()` helper function in the `JundFauz\EloquentKompact\Helper` namespace, a strict `===` comparison. It is not global, so import it with `use function JundFauz\EloquentKompact\Helper\same_with;`.

### Changed

- The `Internal\Concerns\Builder` base class is marked `@internal`. The methods it provides to `RawQuery`, `Regex` and `StrB` stay public API.

### Tests

- Added unit tests for `BoolB` and `same_with()`.

## [0.24.0] - 2026-10-28

### Added

- `AdditionalQueries::match()` to check whether a model's attributes match every given condition, using strict comparison. An array value matches if the attribute equals one of its items, unless the attribute itself is an array.

  ```php
  $user->match(['role' => ['admin', 'editor'], 'is_active' => true]);
  ```

- `AdditionalQueries::sameWith()`, a shorthand for `$model->{$column} === $value`. The attribute is compared after casting, so the value must have the cast type.
- Global `is_not_array()` helper function.

## [0.23.0] - 2026-10-28

### Added

- `StrB::singular()`, `plural()`, `pascal()`, `camel()` and `snake()`, backed by Laravel's `Str`. The `plural()` `$prependCount` argument requires Laravel 12+ and the `pascal()` `$normalize` argument requires Laravel 13+; older versions ignore them.

  ```php
  StrB::initiate('blog_post')->plural()->pascal()->build(); // BlogPosts
  ```

### Tests

- Added unit tests for `StrB`.

## [0.22.0] - 2026-10-28

### Added

- `StrB::remove()`, `join()` and `emptyIfFalse()`.

### Deprecated

- `Helper\Str`; use `Builder\StrB` for the package methods and `Illuminate\Support\Str` for the Laravel methods.
- `Str::concat()`; use `StrB::join()` instead.

  ```php
  // 0.21
  Str::concat('a', 'b', 'c');

  // 0.22
  StrB::initiate('a')->join('', 'b', 'c')->build();
  ```

- `Str::ifTrue()`; use `StrB::emptyIfFalse()` instead. Unlike `ifTrue()`, `emptyIfFalse()` only accepts a `bool`.

### Changed

- The internal `methodNotFound()` helper is now `protected`, so it is no longer callable from outside the package classes.

## [0.21.0] - 2026-10-27

### Added

- `Builder\StrB`, an immutable string builder started with `StrB::initiate()`, with `replace()` (plain or regex), `trim()`, `ltrim()` and `rtrim()`.
- `Path::fullPathOnApp()` to turn a namespace-like path into an absolute path inside the app directory.

  ```php
  Path::fullPathOnApp('App/Database/Models/'); // {app_path}\Database/Models
  ```

### Changed

- `RawQuery` and `Regex` share an internal `Builder` base class; `RawQuery::create()`, `build()` and string casting behave as before.
- `Checker` and `Creator` throw their `BadMethodCallException` through a shared internal helper. No behavior change.

## [0.20.3] - 2026-10-27

### Changed

- `AutoCast` and `StaticH` no longer import `Illuminate\Support\Str` under the `LaravelStr` alias; `AutoCast` uses the package `Str` helper instead. No behavior change.

## [0.20.2] - 2026-10-27

### Changed

- The internal `Driver` class moved from `Query\Driver\Driver` to `Internal\Database\Driver`.

## [0.20.1] - 2026-10-27

### Changed

- `RelationData::getDataFromRelation()` and `getDatasFromRelation()` type the relation classes as `string`.
- `RelationData::getDatasFromRelation()` is marked `@experimental` and may change in a minor release.

### Added

- Versioning and backward compatibility policy in the README.
- GitHub Actions workflow that runs the tests on PHP 8.3 to 8.5 against Laravel 11, 12 and 13, on every push and every week, to catch clashes with new Laravel releases early.

### Fixed

- The README listed `App\Database\Models` and `App\Database\Enums` as the default namespaces; they are `App\Models` and `App\Enums` since `0.16.0`.

## [0.20.0] - 2026-10-27

### Changed

- **BREAKING:** `Helper\Arr::pull()` with several keys was renamed to `pullMany()`. `Arr::pull()` is now Laravel's `pull($array, $key, $default = null)`, so an old call with several keys does not fail but treats the second key as the default value and returns only the first key's value.

  ```php
  // 0.19
  Arr::pull($data, 'name', 'email');

  // 0.20
  Arr::pullMany($data, 'name', 'email');
  ```

- `Helper\Arr` extends `Illuminate\Support\Arr` and `Helper\Str` extends `Illuminate\Support\Str`, so every Laravel `Arr` / `Str` method is available on the package helpers.
- `Arrange::relation()` and `Arrange::relations()` accept relation classes as nested arrays, and pass through relation names that are not class names as-is.

  ```php
  Arrange::relations('', [User::class, 'posts']); // users.posts
  ```

## [0.19.1] - 2026-10-27

### Fixed

- `is_all_null()` returned `false` when given arrays of `null` values, e.g. `is_all_null([null, null])`. Nested arrays are now flattened before the check.

## [0.19.0] - 2026-10-27

### Added

- `RelationData::getDatasFromRelation()` to read several columns from the same relation in one call, returning their values in the order of the given column names.

## [0.18.0] - 2026-10-27

### Added

- Global `is_all_null()` helper function.
- Dependency on `symfony/polyfill-php84`, so `is_all_null()` can use `array_all()` on PHP 8.3.

## [0.17.0] - 2026-10-26

### Changed

- **BREAKING:** Removed the dependency on `jund-fauz/regex-builder`. The package now ships its own `JundFauz\EloquentKompact\Regex\Regex`. A published `config/eloquent-kompact.php` that imports `JundFauz\RegexBuilder\Regex` must import `JundFauz\EloquentKompact\Regex\Regex` instead, or the app must require `jund-fauz/regex-builder` itself.

  ```php
  // 0.16
  use JundFauz\RegexBuilder\Regex;

  // 0.17
  use JundFauz\EloquentKompact\Regex\Regex;
  ```

### Added

- `Regex` fluent pattern builder with `create()`, `exact()`, `endsWith()`, `exceptWord()`, `contain()`, `range()` and `build()`.
- `Quantifier` enum (`zeroOrMore`, `oneOrMore`, `zeroOrOne`).
- `Arr::arrange()` to join array elements into a string.

## [0.16.0] - 2026-10-26

### Changed

- **BREAKING:** The default `path.model` namespace is now `App\Models` (was `App\Database\Models`), and the default `path.database_enum` namespace is now `App\Enums` (was `App\Database\Enums`). Apps that keep their models or enums in the old namespaces must publish the config and set these paths.
- **BREAKING:** Requires `jund-fauz/regex-builder` `~2.0` (was `^1.1`). A published config must use the 2.x syntax:

  ```php
  // 0.15
  Regex::create(Regex::exact('id'));
  Regex::create(Regex::endsWith('_at'));

  // 0.16
  Regex::create('id')->exact();
  Regex::create()->endsWith('_at');
  ```

## [0.15.0] - 2026-10-26

### Changed

- **BREAKING:** `RawQuery` is immutable. Every chained method returns a new instance and leaves the original unchanged, so code that relied on mutating an instance must use the returned value.

  ```php
  // 0.14
  $query = RawQuery::create('price');
  $query->sum();
  $query->build(); // SUM(price)

  // 0.15
  $query = RawQuery::create('price');
  $query->sum()->build(); // SUM(price)
  $query->build();        // price
  ```

- **BREAKING:** `RawQuery` implements Laravel's query `Expression`, so methods that take a column or table name (`select`, `orderBy`, `groupBy`, `DB::table`, `from`, …) use it as raw SQL instead of quoting it. `DB::table(RawQuery::create('orders'))` now compiles to `from orders` instead of `from "orders"`, and a subquery no longer needs `DB::raw()`.
- **BREAKING:** The default `path.database_enum` namespace is now `App\Database\Enums` (was `App\Database\Enum`).
- **BREAKING:** Removed the `DynamicModelRelation::basicModelNamespace` constant.
- Dynamic relations are resolved only through `relationResolver()`; the `getRelationValue()` and `__call()` overrides and `hasDynamicRelation()` were removed.
- `Driver` is marked `@internal`.

### Added

- `php artisan vendor:publish --tag=eloquent-kompact-config` to publish the package config.
- `KompactModel::flushKompactCache()` and `KompactPivot::flushKompactCache()` to clear the in-memory column, cast, fillable and relation caches.
- Configuration and column cache sections in the README.

### Fixed

- The package config was never loaded, so `KompactModel` failed with `foreach() argument must be of type array|object, null given` unless the config was published. It is now merged with `mergeConfigFrom()`.
- Model and enum namespaces were joined without a separator (e.g. `App\Database\ModelsUser`), so dynamic relations, enum auto casts and `StaticH::getModel()` never found their classes. Namespaces may now be written with or without a trailing backslash.
- Dynamic relations bypassed `Model::preventLazyLoading()` and `Model::automaticallyEagerLoadRelationships()`.
- The column cache was never cleared after the schema changed, so new columns were missing from the dynamic fillable list and auto casts. It is now cleared automatically after `php artisan migrate`.

### Tests

- Added tests for passing `RawQuery` instances to Laravel query builder methods, and for `RawQuery` immutability.

## [0.14.0] - 2026-10-24

### Changed

- `RawQuery::flexibleCase()` now accepts `RawQuery` instances as conditions and values.

### Tests

- Added unit tests for using `RawQuery` builders inside `replaceIfNull()`, `if()`, `switchCase()`, `and()`, `concat()` and `flexibleCase()`.

## [0.13.0] - 2026-10-24

### Changed

- **BREAKING:** `RawQuery` is now a fluent, chainable builder instead of a set of static string helpers.
  Start an expression with `RawQuery::create($expression)`, chain methods, then call `build()` or cast it to a string.

  ```php
  // 0.12
  RawQuery::sum(RawQuery::zeroIfNull('price'));

  // 0.13
  RawQuery::create('price')->zeroIfNull()->sum()->build();
  ```

  The affected methods no longer take the source column as their first argument and now return `static`:
  `zeroIfNull()`, `isNull()`, `and()`, `wrap()`, `sum()`, `plus()`, `minus()`, `multiply()`, `divide()`, `if()`,
  `switchCase()`, `concat()`, `cast()`, `as()`, `max()`, `dateAfter()`, `diff()` and `compare()`.
- **BREAKING:** `RawQuery::nullIfZero()` was replaced by `replaceIfNull(string|RawQuery $replaceValue)`.
- **BREAKING:** Model traits now type against `Illuminate\Database\Eloquent\Model`, and model / enum namespaces are read from the new `eloquent-kompact` config.
- `Filterable` now builds its count expression with `RawQuery`.
- `RawQuery::queryConcat()` and most builder methods accept `RawQuery` instances as operands.

### Added

- `RawQuery::create()`, `count()`, `build()` and `__toString()`.
- `config/eloquent-kompact.php` with a regex-based list of columns excluded from dynamic fillable.
- Global `is_not_null()` helper function.
- Dependency on `jund-fauz/regex-builder`.
- PHPUnit and Orchestra Testbench test setup with a `composer test` script, and unit tests for `RawQuery`.

## [0.12.0] - 2026-10-24

### Added

- `KompactModel` base model, combining these traits (soft deletes can be toggled with a static property):
  - `AdditionalQueries`: copy relations and scope queries based on other models.
  - `AutoCast`: cast attributes automatically from column types and enums.
  - `DynamicFillableColumnDefinition`: determine fillable columns dynamically, excluding them by regex.
  - `DynamicModelRelation`: resolve relations dynamically from naming conventions.
  - `Filterable`: count non-empty values for given columns, including relational ones.
  - `RelationData`: read nested relation data.
  - `StaticH`: static helpers such as the table name and resolving a model from a schema blueprint.
- `KompactPivot` base pivot with the dynamic relation traits and soft deletes.

## [0.11.0] - 2026-10-23

### Added

- `RawQuery::queryConcat()` to join several query expressions with spaces.

## [0.10.0] - 2026-10-23

### Added

- `Operator` enum for SQL comparison operators.
- `RawQuery::compare()` to build comparison expressions using `Operator`.

### Removed

- `RawQuery::sameWith()`; use `RawQuery::compare()` instead.

### Fixed

- `RawQuery::diff()` now takes two column names and uses the second one correctly in the MySQL and PostgreSQL expressions.

## [0.9.0] - 2026-10-23

### Added

- `RawQuery::now()` returning the current timestamp expression.

### Changed

- `RawQuery::diff()` only supports the `DAY` interval for now.

## [0.8.0] - 2026-10-23

### Added

- `RawQuery::diff()` to compute the interval difference between dates. It generates driver-specific SQL for MySQL, MariaDB and PostgreSQL; other drivers (e.g. SQLite, SQL Server) throw a `RuntimeException`.
- Translated error message for unsupported drivers (`en`, `id`).

## [0.7.0] - 2026-10-23

### Added

- `Interval` enum (`Second`, `Minute`, `Hour`, `Day`, `Month`, `Year`).

### Changed

- `RawQuery::dateAfter()` takes an interval count and an `Interval` type.

## [0.6.0] - 2026-10-23

### Added

- `RawQuery::nullIfZero()`, `dateAfter()` and `string()` (escapes a value with `DB::escape`).

### Changed

- `RawQuery::if()` uses `CASE WHEN` for broader database support.
- `RawQuery::concat()` uses `CONCAT_WS` with an empty separator.
- `RawQuery::divide()` casts the first operand to float and wraps the divisors with `nullIfZero()`.
- `RawQuery::sum()` accepts a single expression.

## [0.5.0] - 2026-10-23

### Added

- `RawQuery::sum()` and `RawQuery::plus()`.

### Changed

- `RawQuery` methods use strict `string` type hints for column names and values.

## [0.4.1] - 2026-10-23

### Fixed

- Wrong delimiter when concatenating relation strings in `RawQuery`.

## [0.4.0] - 2026-10-23

### Added

- `Arr` helper with `pull()` and `isKeysDontExist()`.
- `Str` helper with `concat()` and `ifTrue()`.

## [0.3.0] - 2026-10-23

### Added

- `UuidCast` to cast attributes to and from `UuidInterface`.

## [0.2.0] - 2026-10-23

### Added

- `Relation\Arrange` with `relation()` and `relations()` to build relation strings from model classes and column names.

### Fixed

- Typo in the package description.

## [0.1.0] - 2026-10-23

### Added

- Initial release for PHP 8.3+ and Laravel 11, 12 and 13.
- `EloquentKompactServiceProvider`, registered through Laravel package discovery.
- Column utilities: `Checker`, `ColumnListing`, `Config`, `Convert`, `Creator` and `Payload`.
- `RawQuery` static helpers for raw SQL expressions.
- Translations for `en` and `id`.

[Unreleased]: https://github.com/jund-fauz/eloquent-kompact/compare/v4.1.0...HEAD
[4.1.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v4.0.0...v4.1.0
[4.0.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.30.0...v4.0.0
[3.30.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.29.0...v3.30.0
[3.29.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.28.0...v3.29.0
[3.28.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.27.0...v3.28.0
[3.27.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.26.1...v3.27.0
[3.26.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.26.0...v3.26.1
[3.26.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.25.0...v3.26.0
[3.25.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.24.0...v3.25.0
[3.24.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.23.0...v3.24.0
[3.23.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.22.0...v3.23.0
[3.22.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.21.0...v3.22.0
[3.21.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.20.0...v3.21.0
[3.20.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.19.0...v3.20.0
[3.19.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.18.0...v3.19.0
[3.18.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.17.0...v3.18.0
[3.17.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.16.0...v3.17.0
[3.16.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.15.0...v3.16.0
[3.15.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.14.0...v3.15.0
[3.14.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.13.0...v3.14.0
[3.13.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.12.0...v3.13.0
[3.12.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.11.0...v3.12.0
[3.11.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.10.0...v3.11.0
[3.10.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.9.0...v3.10.0
[3.9.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.8.0...v3.9.0
[3.8.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.7.0...v3.8.0
[3.7.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.6.0...v3.7.0
[3.6.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.5.0...v3.6.0
[3.5.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.4.0...v3.5.0
[3.4.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.3.0...v3.4.0
[3.3.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.2.0...v3.3.0
[3.2.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.1.2...v3.2.0
[3.1.2]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.1.1...v3.1.2
[3.1.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.1.0...v3.1.1
[3.1.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v3.0.0...v3.1.0
[3.0.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.17.1...v3.0.0
[2.17.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.17.0...v2.17.1
[2.17.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.16.0...v2.17.0
[2.16.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.15.0...v2.16.0
[2.15.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.14.0...v2.15.0
[2.14.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.13.0...v2.14.0
[2.13.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.12.0...v2.13.0
[2.12.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.11.0...v2.12.0
[2.11.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.10.0...v2.11.0
[2.10.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.9.0...v2.10.0
[2.9.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.8.0...v2.9.0
[2.8.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.7.0...v2.8.0
[2.7.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.6.0...v2.7.0
[2.6.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.5.1...v2.6.0
[2.5.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.5.0...v2.5.1
[2.5.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.4.0...v2.5.0
[2.4.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.3.0...v2.4.0
[2.3.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.2.0...v2.3.0
[2.2.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.1.0...v2.2.0
[2.1.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v2.0.0...v2.1.0
[2.0.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.21.0...v2.0.0
[1.21.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.20.0...v1.21.0
[1.20.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.19.0...v1.20.0
[1.19.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.18.0...v1.19.0
[1.18.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.17.0...v1.18.0
[1.17.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.16.1...v1.17.0
[1.16.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.16.0...v1.16.1
[1.16.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.15.0...v1.16.0
[1.15.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.14.0...v1.15.0
[1.14.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.13.0...v1.14.0
[1.13.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.12.0...v1.13.0
[1.12.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.11.0...v1.12.0
[1.11.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.10.0...v1.11.0
[1.10.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.9.2...v1.10.0
[1.9.2]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.9.1...v1.9.2
[1.9.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.9.0...v1.9.1
[1.9.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.8.0...v1.9.0
[1.8.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.7.0...v1.8.0
[1.7.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.6.0...v1.7.0
[1.6.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.5.0...v1.6.0
[1.5.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.4.0...v1.5.0
[1.4.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.3.0...v1.4.0
[1.3.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.101.0...v1.0.0
[0.101.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.100.0...v0.101.0
[0.100.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.99.0...v0.100.0
[0.99.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.98.0...v0.99.0
[0.98.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.97.0...v0.98.0
[0.97.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.96.0...v0.97.0
[0.96.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.95.0...v0.96.0
[0.95.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.94.0...v0.95.0
[0.94.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.93.0...v0.94.0
[0.93.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.92.0...v0.93.0
[0.92.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.91.0...v0.92.0
[0.91.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.90.0...v0.91.0
[0.90.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.89.0...v0.90.0
[0.89.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.88.0...v0.89.0
[0.88.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.87.0...v0.88.0
[0.87.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.86.0...v0.87.0
[0.86.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.85.0...v0.86.0
[0.85.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.84.0...v0.85.0
[0.84.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.83.0...v0.84.0
[0.83.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.82.0...v0.83.0
[0.82.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.81.0...v0.82.0
[0.81.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.80.0...v0.81.0
[0.80.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.79.0...v0.80.0
[0.79.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.78.0...v0.79.0
[0.78.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.77.0...v0.78.0
[0.77.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.76.0...v0.77.0
[0.76.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.75.0...v0.76.0
[0.75.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.74.0...v0.75.0
[0.74.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.73.0...v0.74.0
[0.73.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.72.0...v0.73.0
[0.72.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.71.0...v0.72.0
[0.71.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.70.0...v0.71.0
[0.70.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.69.0...v0.70.0
[0.69.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.68.0...v0.69.0
[0.68.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.67.0...v0.68.0
[0.67.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.66.0...v0.67.0
[0.66.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.65.0...v0.66.0
[0.65.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.64.0...v0.65.0
[0.64.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.63.0...v0.64.0
[0.63.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.62.0...v0.63.0
[0.62.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.61.0...v0.62.0
[0.61.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.60.0...v0.61.0
[0.60.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.59.0...v0.60.0
[0.59.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.58.0...v0.59.0
[0.58.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.57.0...v0.58.0
[0.57.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.56.0...v0.57.0
[0.56.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.55.0...v0.56.0
[0.55.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.54.0...v0.55.0
[0.54.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.53.0...v0.54.0
[0.53.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.52.0...v0.53.0
[0.52.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.51.0...v0.52.0
[0.51.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.50.0...v0.51.0
[0.50.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.49.0...v0.50.0
[0.49.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.48.0...v0.49.0
[0.48.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.47.0...v0.48.0
[0.47.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.46.0...v0.47.0
[0.46.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.45.0...v0.46.0
[0.45.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.44.0...v0.45.0
[0.44.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.43.0...v0.44.0
[0.43.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.42.0...v0.43.0
[0.42.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.41.0...v0.42.0
[0.41.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.40.0...v0.41.0
[0.40.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.39.1...v0.40.0
[0.39.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.39.0...v0.39.1
[0.39.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.38.1...v0.39.0
[0.38.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.38.0...v0.38.1
[0.38.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.37.0...v0.38.0
[0.37.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.36.0...v0.37.0
[0.36.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.35.0...v0.36.0
[0.35.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.34.0...v0.35.0
[0.34.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.33.0...v0.34.0
[0.33.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.32.0...v0.33.0
[0.32.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.31.0...v0.32.0
[0.31.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.30.0...v0.31.0
[0.30.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.29.0...v0.30.0
[0.29.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.28.0...v0.29.0
[0.28.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.27.0...v0.28.0
[0.27.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.26.0...v0.27.0
[0.26.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.25.0...v0.26.0
[0.25.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.24.0...v0.25.0
[0.24.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.23.0...v0.24.0
[0.23.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.22.0...v0.23.0
[0.22.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.21.0...v0.22.0
[0.21.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.20.3...v0.21.0
[0.20.3]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.20.2...v0.20.3
[0.20.2]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.20.1...v0.20.2
[0.20.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.20.0...v0.20.1
[0.20.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.19.1...v0.20.0
[0.19.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.19.0...v0.19.1
[0.19.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.18.0...v0.19.0
[0.18.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.17.0...v0.18.0
[0.17.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.16.0...v0.17.0
[0.16.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.15.0...v0.16.0
[0.15.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.14.0...v0.15.0
[0.14.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.13.0...v0.14.0
[0.13.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.12.0...v0.13.0
[0.12.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.11.0...v0.12.0
[0.11.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.10.0...v0.11.0
[0.10.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.9.0...v0.10.0
[0.9.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.8.0...v0.9.0
[0.8.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.7.0...v0.8.0
[0.7.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.6.0...v0.7.0
[0.6.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.5.0...v0.6.0
[0.5.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.4.1...v0.5.0
[0.4.1]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.4.0...v0.4.1
[0.4.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.3.0...v0.4.0
[0.3.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.2.0...v0.3.0
[0.2.0]: https://github.com/jund-fauz/eloquent-kompact/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/jund-fauz/eloquent-kompact/releases/tag/v0.1.0
