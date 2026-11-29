<?php

namespace JundFauz\EloquentKompact\Compare;

/**
 * Whether `$firstValue` and `$secondValue` are strictly identical (`===`).
 *
 * @param mixed $firstValue
 * @param mixed $secondValue
 * @return bool
 */
function is(mixed $firstValue, mixed $secondValue): bool
{
    return $firstValue === $secondValue;
}