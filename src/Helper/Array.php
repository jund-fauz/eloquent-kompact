<?php

namespace JundFauz\EloquentKompact\Array;

use Countable;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Stringable;
use JundFauz\EloquentKompact\Builder\Collection;
use JundFauz\EloquentKompact\Builder\Str;
use function JundFauz\EloquentKompact\cast_as;
use function JundFauz\EloquentKompact\collect as collect;
use function JundFauz\EloquentKompact\Compare\is;
use function JundFauz\EloquentKompact\is_all;
use function JundFauz\EloquentKompact\is_all_of;
use function JundFauz\EloquentKompact\is_any;
use function JundFauz\EloquentKompact\is_any_of;
use function JundFauz\EloquentKompact\is_not;
use function JundFauz\EloquentKompact\is_not_null;
use function JundFauz\EloquentKompact\same_with;

/**
 * Flattens the array in place, nested arrays included
 *
 * @param array $array
 * @return void
 */
function flat(array &$array): void
{
    $array = Arr::flatten($array);
}

/**
 * Maps each value and key to a list. A null callback returns [value, key] pairs.
 *
 * @param array $array
 * @param callable|null $callable Receives the value and its key
 * @return array
 */
function map(array $array, callable|null $callable): array
{
    return array_map($callable, $array, array_keys($array));
}

/**
 * array_filter() that also passes the key to the callback, as fn ($value, $key), keeping the keys
 *
 * @param array $array
 * @param callable|null $callable
 * @return array
 */
function filter(array $array, ?callable $callable = null): array
{
    return array_filter($array, $callable, ARRAY_FILTER_USE_BOTH);
}

/**
 * Removes the keys from the array and returns their values: the value for one key, key => value pairs for several.
 * A missing key gives null; dot notation is supported
 *
 * @param array $array
 * @param string ...$keys
 * @return mixed
 */
function pull(array &$array, string ...$keys): mixed
{
    $values = [];

    foreach ($keys as $key) {
        $values[$key] = Arr::pull($array, $key);
    }

    return is_count_one($values)
        ? $values[$keys[0]]
        : $values;
}

/**
 * pull(), with the values of several keys as a list in the given order
 *
 * @param array $array
 * @param string ...$keys
 * @return mixed
 */
function pull_list(array &$array, string ...$keys): mixed
{
    $result = pull($array, ...$keys);
    return is_count_many($keys)
        ? array_values($result)
        : $result;
}

/**
 * The first value of the keys that is not null; dot notation is supported
 *
 * @param array $array
 * @param string ...$keys
 * @return mixed
 */
function get_or(array $array, string ...$keys): mixed
{
    foreach ($keys as $key) {
        if (is_not_null($result = Arr::get($array, $key))) {
            return $result;
        }
    }
    return null;
}

/**
 * The value wrapped in an array, an empty array for null
 *
 * @param mixed $data
 * @return array
 */
function wrap(mixed $data): array
{
    return Arr::wrap($data);
}

/**
 * The value wrapped in an array, `[null]` for null (unlike `wrap()`, which returns `[]`)
 *
 * @param mixed $data
 * @return array
 */
function simple_wrap(mixed $data): array
{
    return is_array($data)
        ? $data
        : [$data];
}

/**
 * The values that are filled(), with their keys
 *
 * @param array $data
 * @return array
 */
function filter_filled(array $data): array
{
    return array_filter($data, 'filled');
}

/**
 * Renames keys in place, processing pairs in order and replacing existing destination values.
 *
 * @param array $array
 * @param string|array $oldKeyOrKeyPairs A source key or an array of old key => new key pairs
 * @param string|null $newKey Destination for a single source key
 * @return void
 */
function key_change(array &$array, string|array $oldKeyOrKeyPairs, ?string $newKey = null): void
{
    if (is_string($oldKeyOrKeyPairs)) {
        $oldKeyOrKeyPairs = [$oldKeyOrKeyPairs => $newKey];
    }
    foreach ($oldKeyOrKeyPairs as $oldKey => $newKey) {
        if (same_with($oldKey, $newKey, 'string')) {
            continue;
        }
        $array[$newKey] = $array[$oldKey];
        unset($array[$oldKey]);
    }
}

/**
 * Every key then every value, as one flat list; [key, value] for a single item
 *
 * @param array $array
 * @return array
 */
function key_values(array $array): array
{
    $keys = array_keys($array);
    $values = array_values($array);

    return merge_as_array(
        normalize($keys),
        normalize($values)
    );
}

/**
 * The item of a single item list, otherwise the list itself
 *
 * @param array $data
 * @return mixed
 */
function normalize(array $data): mixed
{
    return is_count_one($data)
        ? $data[0]
        : $data;
}

/**
 * The value as an array: a collection as its items, a string or a Stringable split by $delimiterIfString
 * when it is given, any other value wrapped by wrap()
 *
 * @param mixed $data
 * @param string|null $delimiterIfString The delimiter to split a string or a Stringable by; null wraps a string as is
 * @return array
 */
function cast(mixed $data, ?string $delimiterIfString = null): array
{
    if ($data instanceof Stringable) {
        $data = $delimiterIfString ? $data->explode($delimiterIfString) : $data->value();
    }
    return match (true) {
        is_string($data) && $delimiterIfString => explode($delimiterIfString, $data),
        $data instanceof SupportCollection => $data->toArray(),
        default => wrap($data)
    };
}

/**
 * The value, or $defaultValue when it is null or missing, without a warning for a missing key.
 * With $cast, the result is cast by cast_as()
 *
 * @param mixed $data E.g. $array['key'], passed by reference so a missing key does not warn
 * @param mixed $defaultValue
 * @param string|null $cast A cast of Laravel, e.g. 'integer' or an enum class
 * @return mixed
 */
function get(mixed &$data, mixed $defaultValue = null, ?string $cast = null): mixed
{
    $result = $data ?? $defaultValue;
    return is_not_null($cast) ? cast_as($result, $cast) : $result;
}

/**
 * get() as a Collection of this package
 *
 * @param mixed $data E.g. $array['key'], passed by reference so a missing key does not warn
 * @param mixed $defaultValue
 * @return Collection
 */
function array_get_as_collection(mixed &$data, mixed $defaultValue = null): Collection
{
    return collect(get($data, $defaultValue));
}

/**
 * The items with an int key, with their keys
 *
 * @param array $from
 * @return array
 */
function get_array_list(array $from): array
{
    return array_filter($from, 'is_int', ARRAY_FILTER_USE_KEY);
}

/**
 * Key => value of the given keys, null for a missing key; a named argument renames the key, e.g. compact($array, x: 'b')
 *
 * @param array $array
 * @param string|array ...$keys
 * @return array
 */
function compact(array $array, string|array ...$keys): array
{
    $results = [];
    foreach (merge_mixed($keys) as $key => $keyValue) {
        $results[is_string($key) ? $key : $keyValue] = get($array[$keyValue]);
    }
    return $results;
}

/**
 * compact(), also removing the keys from the array
 *
 * @param array $array
 * @param string|array ...$keys
 * @return array
 */
function compact_and_unset(array &$array, string|array ...$keys): array
{
    $result = [];
    foreach (merge_mixed($keys) as $key => $keyValue) {
        if (is_string($key)) {
            $result[$key] = get($array[$keyValue]);
        } else {
            $result[$keyValue] = get($array[$keyValue]);
        }
        unset($array[$keyValue]);
    }
    return $result;
}

/**
 * An array with the same value for every key
 *
 * @param mixed $data
 * @param string ...$keys
 * @return array
 */
function assign_as(mixed $data, string ...$keys): array
{
    $result = [];
    foreach ($keys as $key) {
        $result[$key] = $data;
    }
    return $result;
}

/**
 * Shorthand for array_merge()
 *
 * @param array ...$values
 * @return array
 */
function merge(array ...$values): array
{
    return array_merge(...$values);
}

/**
 * The associative arrays merged with their keys when every filled value is one,
 * otherwise every value as one flat list without the keys. Collections count as their items,
 * and a named argument counts as [name => value]
 *
 * @param mixed ...$values
 * @return array
 */
function merge_as_array(mixed ...$values): array
{
    foreach ($values as $key => $value) {
        if (is_string($key)) {
            $values[$key] = [$key => $value];
        } elseif ($value instanceof SupportCollection) {
            $values[$key] = $value->all();
        }
    }
    $filled = filter_filled($values);

    if ($filled && array_all($filled, fn ($value) => is_associative($value))) {
        return merge(...array_values($filled));
    }

    flat($values);
    return $values;
}

/**
 * Whether the value is an array that is not a list
 *
 * @param mixed $data
 * @return bool
 */
function is_associative(mixed $data): bool
{
    return is_array($data) && ! array_is_list($data);
}

/**
 * Whether `$data` has `$howMany` items.
 *
 * @param array|Countable $data
 * @param int $howMany
 * @return bool
 */
function is_count(array|Countable $data, int $howMany): bool
{
    return is($howMany, count($data));
}

/**
 * Whether the count is 0
 *
 * @param array|Countable $data
 * @return bool
 */
function is_count_zero(array|Countable $data): bool
{
    return is_count($data, 0);
}

/**
 * Whether the count is 1
 *
 * @param array|Countable $data
 * @return bool
 */
function is_count_one(array|Countable $data): bool
{
    return is_count($data, 1);
}

/**
 * Whether the count is more than 1
 *
 * @param array|Countable $data
 * @return bool
 */
function is_count_many(array|Countable $data): bool
{
    return count($data) > 1;
}

/**
 * Whether the value is an array or a collection
 *
 * @param mixed $data
 * @return bool
 */
function is_array_or_collection(mixed $data): bool
{
    return is_array($data) || $data instanceof SupportCollection;
}

/**
 * in_array() that also takes a collection, or a string or a Stringable split by $delimiterIfString,
 * e.g. in('max', 'min,max') is true
 *
 * @param mixed $needle
 * @param array|SupportCollection|Collection|Stringable|Str|string $haystack
 * @param bool $strict
 * @param string $delimiterIfString The delimiter to split a string or a Stringable haystack by
 * @return bool
 */
function in(mixed $needle, array|SupportCollection|Collection|Stringable|Str|string $haystack, bool $strict = false, string $delimiterIfString = ','): bool
{
    return in_array($needle, cast($haystack, $delimiterIfString), $strict);
}

/**
 * Strings and arrays merged into one array: an array keeps its keys, a string with a string key becomes key => value
 *
 * @param array $data
 * @return array
 */
function merge_mixed(array $data): array
{
    return is_count_zero($data)
        ? $data
        : merge(...map(
            $data,
            fn (string|array $data, string|int $key) => match (true) {
                is_array($data) => $data,
                is_string($key) => [$key => $data],
                default => [$data]
            }
        ));
}

/**
 * Chains static methods of Laravel's Arr on $array, passing the current array as the first argument of each call.
 * Positional strings take no extra arguments, named arguments pass their parameters through wrap() (wrap an array
 * parameter once more), and a blank() value calls the method with only the current array
 *
 * @see \JundFauz\EloquentKompact\chain()
 * @param array $array
 * @param mixed ...$methods An Arr method name, or method name => its extra parameter(s) (blank for none)
 * @return mixed
 */
function arrs(array $array, mixed ...$methods): mixed
{
    $result = $array;
    foreach ($methods as $key => $value) {
        $result = match (true) {
            blank($value) => Arr::{$key}($result),
            is_string($key) => Arr::{$key}($result, ...wrap($value)),
            default => Arr::{$value}($result)
        };
    }
    return $result;
}

/**
 * Unsets multiple keys from an array, including keys grouped in nested arrays.
 *
 * @param array $data
 * @param string|array ...$keys
 * @return void
 */
function unset_many(array &$data, string|array ...$keys): void
{
    flat($keys);
    foreach ($keys as $key) {
        unset($data[$key]);
    }
}

/**
 * Check whether Laravel considers an array element filled. A missing key returns false.
 *
 * @param mixed $data An element such as $array['key'], passed by reference to avoid an undefined key warning
 * @return bool
 */
function filled(mixed &$data): bool
{
    return \filled(get($data));
}

/**
 * Check whether Laravel considers an array element blank. A missing key returns true.
 *
 * @param mixed $data An element such as $array['key'], passed by reference to avoid an undefined key warning
 * @return bool
 */
function blank(mixed &$data): bool
{
    return \blank(get($data));
}
