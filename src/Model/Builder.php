<?php

namespace JundFauz\EloquentKompact\Model;

use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Eloquent\Builder as LBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use JundFauz\EloquentKompact\Builder\Collection;
use JundFauz\EloquentKompact\Column\ColumnCreator;
use function JundFauz\EloquentKompact\Array\filter_filled;
use function JundFauz\EloquentKompact\Array\get;
use function JundFauz\EloquentKompact\Array\is_count_zero;
use function JundFauz\EloquentKompact\Array\merge_as_array;

class Builder extends LBuilder
{
    /**
     * Constrains each given column to equal its value on `$other`.
     *
     * @param Model|array $other
     * @param string ...$columns
     * @return static
     * @final
     */
    public function whereSameWith(Model|array $other, ...$columns): static
    {
        return $this->callScope(function (LBuilder $query) use ($other, $columns) {
            foreach ($columns as $column) {
                $query->where($column, $other instanceof Model ? $other->{$column} : get($other[$column]));
            }
        });
    }

    /**
     * Constrains the polymorphic type column of `$morphName` to the morph alias of `$modelClass`.
     *
     * @param string $morphName
     * @param class-string<Model>|string $modelClass
     * @return static
     * @final
     */
    public function whereMorphType(string $morphName, string $modelClass): static
    {
        return $this->callScope(fn (LBuilder $query) => $query->where(ColumnCreator::type($morphName), Relation::getMorphAlias($modelClass)));
    }

    /**
     * Constrains the polymorphic type column of `$morphName` to differ from the morph alias of `$modelClass`.
     *
     * @param string $morphName
     * @param class-string<Model>|string $modelClass
     * @return static
     * @final
     */
    public function whereMorphTypeNot(string $morphName, string $modelClass): static
    {
        return $this->callScope(fn (LBuilder $query) => $query->whereNot(ColumnCreator::type($morphName), Relation::getMorphAlias($modelClass)));
    }

    /**
     * Filters models having at least one related `$relation` record where `$columnName` is in `$valuesToCompare`.
     *
     * @param string $relation
     * @param string $columnName
     * @param array<int, mixed> $valuesToCompare
     * @return static
     * @final
     */
    public function whereInRelation(string $relation, string $columnName, array $valuesToCompare): static
    {
        return $this->callScope(fn (LBuilder $query) => $query->whereHas($relation, fn (LBuilder $query) => $query->whereIn($columnName, $valuesToCompare)));
    }

    /**
     * Plucks `$column` values from the query as a Kompact `Builder\Collection`.
     *
     * @param string|Expression $column
     * @param string|null $key
     * @return Collection
     */
    public function pluck($column, $key = null): Collection
    {
        return new Collection(parent::pluck($column, $key));
    }

    /**
     * Merges non-empty associative attribute arrays and updates matching records; returns false when no data is given or any entry is a list.
     *
     * @param array<string, mixed> ...$data
     * @return bool
     * @final
     */
    public function updateMany(array ...$data): bool
    {
        $data = filter_filled($data);
        if (is_count_zero($data) || array_any($data, fn ($data) => array_is_list($data))) {
            return false;
        }
        return $this->update(merge_as_array(...array_values($data)));
    }

    /**
     * Associative array of `[$primaryKeyColumn => $columnToShow]` from the query results.
     *
     * @param string $columnToShow
     * @param string $primaryKeyColumn
     * @return array<int|string, mixed>
     * @final
     */
    public function options(string $columnToShow, string $primaryKeyColumn = 'id'): array
    {
        return $this->pluck($columnToShow, $primaryKeyColumn)->toArray();
    }
}