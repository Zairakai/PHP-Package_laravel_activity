<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Zairakai\LaravelActivity\Support\ActivityLogTable;

/*
 * Moves a table of the Spatie 4 schema to the Spatie 5 one: `attributes` and `old` leave `properties` for
 * `attribute_changes`, and the batch column is removed. A table that is already there is left as it is.
 *
 * There is no down(): the values of the batch column cannot come back.
 */
return new class extends Migration
{
    public function up(): void
    {
        $activityLogTable = new ActivityLogTable;
        $table            = $activityLogTable->name();
        $changes          = $activityLogTable->column('attributeChanges', 'attribute_changes');
        $batch            = $activityLogTable->column('batchUuid', 'batch_uuid');

        if (! $activityLogTable->schema()->hasColumn($table, $changes)) {
            $activityLogTable->schema()->table($table, function (Blueprint $blueprint) use ($changes): void {
                $blueprint->json($changes)->nullable();
            });

            $this->moveChanges($activityLogTable, $changes);
        }

        if ($activityLogTable->schema()->hasColumn($table, $batch)) {
            $activityLogTable->schema()->table($table, function (Blueprint $blueprint) use ($batch): void {
                $blueprint->dropColumn($batch);
            });
        }
    }

    private function moveChanges(ActivityLogTable $activityLogTable, string $changes): void
    {
        $id         = $activityLogTable->column('id', 'id');
        $properties = $activityLogTable->column('properties', 'properties');
        $query      = DB::connection($activityLogTable->connection())->table($activityLogTable->name());

        (clone $query)->whereNotNull($properties)->select([$id, $properties])->chunkById(
            500,
            function ($rows) use ($query, $id, $properties, $changes): void {
                foreach ($rows as $row) {
                    $json = $row->{$properties};

                    $values = is_string($json)
                        ? json_decode($json, true)
                        : null;

                    if (! is_array($values)) {
                        continue;
                    }

                    $moved = array_intersect_key($values, [
                        'attributes' => true,
                        'old'        => true,
                    ]);

                    if ([] === $moved) {
                        continue;
                    }

                    $left = array_diff_key($values, $moved);

                    (clone $query)->where($id, $row->{$id})->update([
                        $changes    => json_encode($moved, JSON_THROW_ON_ERROR),
                        $properties => [] === $left
                            ? null
                            : json_encode($left, JSON_THROW_ON_ERROR),
                    ]);
                }
            },
            $id,
        );
    }
};
