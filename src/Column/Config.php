<?php

namespace JundFauz\EloquentKompact\Column;

use Illuminate\Database\Schema\ColumnDefinition;
use Illuminate\Database\Schema\ForeignKeyDefinition;
use function JundFauz\EloquentKompact\Array\merge;
use function JundFauz\EloquentKompact\Array\pull;
use function JundFauz\EloquentKompact\Array\wrap;
use function JundFauz\EloquentKompact\collect;
use function JundFauz\EloquentKompact\is_not_null;
use function JundFauz\EloquentKompact\same_with;
use function JundFauz\EloquentKompact\same_with_one_of;

/**
 * Apply batch schema modifiers (`all`, exact names, regexes, and `rest`) onto Blueprint column definitions.
 *
 * @final
 */
class Config
{
    /**
     * Apply configured modifier payloads across a list of Blueprint column and foreign key definitions.
     *
     * @param array<int, ColumnDefinition|ForeignKeyDefinition> $columns
     * @param array<string, string|array> $payloads
     * @return void
     */
    public static function apply(array $columns, array $payloads): void
    {
        if ($toAllPayload = pull($payloads, 'all')) {
            foreach ($columns as $column) {
                self::applies($column, $toAllPayload);
            }
        }
        $columnsByName = [];
        $processedColumns = [];
        foreach ($columns as $column) {
            if ($payload = same_with($realColumnName = $column->name, $plainColumnName = ColumnCreator::getPlainColumnName($realColumnName)->value())
                ? pull($payloads, $realColumnName)
                : merge(...collect($payloads)
                    ->filter(fn ($value, $key) => same_with_one_of($key, $realColumnName, $plainColumnName) && is_not_null($value))
                    ->map(fn ($value) => wrap($value))
                    ->values()
                    ->toArray())) {
                self::applies($column, $payload);
                $processedColumns[] = $realColumnName;
            }
            $columnsByName[$realColumnName] = $column;
        }
        $columnNames = array_keys($columnsByName);
        if (! blank($payloads)) {
            $restPayloads = pull($payloads, 'rest');
            foreach ($payloads as $regex => $payload) {
                if (@preg_match($regex, '') !== false) {
                    $matchColumnNames = preg_grep($regex, $columnNames);
                    foreach ($matchColumnNames as $columnName) {
                        self::applies($columnsByName[$columnName], $payload);
                        $processedColumns[] = $columnName;
                    }
                }
            }
            if ($restPayloads) {
                foreach (array_filter($columns, fn (ColumnDefinition|ForeignKeyDefinition $column) => ! in_array($column->name, $processedColumns)) as $column) {
                    self::applies($column, $restPayloads);
                }
            }
        }
    }

    /**
     * Invoke one or more Blueprint modifier methods on a single column or foreign key definition.
     *
     * @param ColumnDefinition|ForeignKeyDefinition $column
     * @param mixed $payloads
     * @return ColumnDefinition|ForeignKeyDefinition
     */
    public static function applies(ColumnDefinition|ForeignKeyDefinition $column, mixed $payloads): ColumnDefinition|ForeignKeyDefinition
    {
        if (! is_array($payloads)) {
            $payloads = wrap($payloads);
        }
        foreach ($payloads as $payload => $parameters) {
            if (is_numeric($payload)) {
                $column->{$parameters}();
            } else {
                $parameters = wrap($parameters);
                $column->{$payload}(...$parameters);
            }
        }

        return $column;
    }
}
