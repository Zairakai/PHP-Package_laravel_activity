<?php

declare(strict_types=1);

namespace Zairakai\LaravelActivity\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\Schema;
use Spatie\Activitylog\Models\Activity;

/**
 * Where the activity log lives: the table, the connection and the column names are those of the model of
 * `activitylog.activity_model`, so that an application with its own model gets its own names.
 */
final readonly class ActivityLogTable
{
    private Model $model;

    /**
     * Reads the model of the configuration.
     */
    public function __construct()
    {
        /** @var class-string<Model> $class */
        $class = config('activitylog.activity_model', Activity::class);

        $this->model = new $class;
    }

    /**
     * The name of a column: the one the model gives for `$key` with `resolveColumn()`, otherwise the Spatie name.
     *
     * @param string $key     The key of the column in the model.
     * @param string $default The Spatie name of the column.
     */
    public function column(string $key, string $default): string
    {
        $resolve = [$this->model::class, 'resolveColumn'];

        // Not is_callable() alone: a model answers any static call.
        if (! method_exists($this->model, 'resolveColumn') || ! is_callable($resolve)) {
            return $default;
        }

        $column = $resolve($key);

        // A key the model does not list comes back as it is.
        return is_string($column) && $column !== $key
            ? $column
            : $default;
    }

    /**
     * The name of the connection, `null` for the default one.
     */
    public function connection(): ?string
    {
        return $this->model->getConnectionName();
    }

    /**
     * The name of the table.
     */
    public function name(): string
    {
        return $this->model->getTable();
    }

    /**
     * The schema builder of the connection of the table.
     */
    public function schema(): Builder
    {
        return Schema::connection($this->connection());
    }
}
