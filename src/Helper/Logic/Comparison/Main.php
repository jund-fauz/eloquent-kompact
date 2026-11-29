<?php

namespace JundFauz\EloquentKompact;

use function JundFauz\EloquentKompact\Array\is_count;

/**
 * Whether the values are identical (===), after casting both with $cast when it is given
 *
 * @param mixed $firstValue
 * @param mixed $secondValue
 * @param string|null $cast A cast of Laravel, see cast_as()
 * @return bool
 */
function same_with(mixed $firstValue, mixed $secondValue, ?string $cast = null): bool
{
    return cast_as($firstValue, $cast) === cast_as($secondValue, $cast);
}

/**
 * Whether the value is identical (===) to one of the other values
 *
 * @param mixed $toCompareValue
 * @param mixed ...$anotherValues
 * @return bool
 */
function same_with_one_of(mixed $toCompareValue, mixed ...$anotherValues): bool
{
    return in_array($toCompareValue, $anotherValues, true);
}

/**
 * Whether every (or at least one, when `$matchAll` is `false`) payload in `$comparison` matches via `same_with()`
 * (or against one of the items when the second value is an array), negated when a trailing `'not'` element is appended;
 * returns `$matchAll` when `$comparison` is empty.
 *
 * @param array<int, array<int, mixed>> $comparison
 * @param bool $matchAll
 * @return bool
 */
function matches(array $comparison, bool $matchAll = true): bool
{
    return array_reduce($comparison, function ($acc, $payload) use ($matchAll) {
        if (is_array($payload[1])) {
            $function = 'in_array';
        } else {
            $function = 'same_with';
            if (count($payload) > 2 && same_with(array_last($payload), 'not')) {
                $function = snake_concat(array_pop($payload), $function);
            }
            $function = namespace_concat(__NAMESPACE__, $function);
        }
        $current = $function(...$payload);
        return $matchAll
            ? $acc && $current
            : $acc || $current;
    }, $matchAll);
}

/**
 * @experimental
 * @param mixed $value
 * @param mixed $ifNotNullValue
 * @return mixed|null
 */
function if_not_null(mixed $value, mixed $ifNotNullValue): mixed
{
    return is_not_null($value)
        ? $ifNotNullValue
        : null;
}

/**
 * null when the condition is truthy, otherwise the value, e.g. null_if($order->isCancelled(), $order->total)
 *
 * @param mixed $condition
 * @param mixed $ifNotTrueValue
 * @return mixed
 */
function null_if(mixed $condition, mixed $ifNotTrueValue): mixed
{
    return $condition
        ? null
        : $ifNotTrueValue;
}

/**
 * null when the condition is falsy, otherwise the value, e.g. null_if_not($order->isFinished(), $order->total)
 *
 * @param mixed $condition
 * @param mixed $ifTrueValue
 * @return mixed
 */
function null_if_not(mixed $condition, mixed $ifTrueValue): mixed
{
    return $condition
        ? $ifTrueValue
        : null;
}

/**
 * null when the condition is truthy, otherwise the value, e.g. nullIf($order->isCancelled(), $order->total)
 *
 * @param mixed $condition
 * @param mixed $ifNotTrueValue
 * @return mixed
 */
function nullIf(mixed $condition, mixed $ifNotTrueValue): mixed
{
    return null_if($condition, $ifNotTrueValue);
}