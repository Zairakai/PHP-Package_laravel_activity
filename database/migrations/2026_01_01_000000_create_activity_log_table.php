<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Zairakai\LaravelActivity\Support\ActivityLogTable;

/*
 * The activity log in the schema of Spatie 5. An existing table is left as it is (see the next migrations).
 *
 * There is no down(): a rollback must not delete a history, and the table may be older than this migration.
 */
return new class extends Migration
{
    public function up(): void
    {
        $activityLogTable = new ActivityLogTable;

        if ($activityLogTable->schema()->hasTable($activityLogTable->name())) {
            return;
        }

        $activityLogTable->schema()->create($activityLogTable->name(), function (Blueprint $blueprint) use ($activityLogTable): void {
            $logName     = $activityLogTable->column('logName', 'log_name');
            $subjectType = $activityLogTable->column('subjectType', 'subject_type');
            $subjectId   = $activityLogTable->column('subjectId', 'subject_id');
            $causerType  = $activityLogTable->column('causerType', 'causer_type');
            $causerId    = $activityLogTable->column('causerId', 'causer_id');

            $blueprint->bigIncrements($activityLogTable->column('id', 'id'));
            $blueprint->string($logName)->nullable()->index();
            $blueprint->text($activityLogTable->column('description', 'description'));
            $blueprint->string($subjectType)->nullable();
            $blueprint->unsignedBigInteger($subjectId)->nullable();
            $blueprint->index([$subjectType, $subjectId], 'subject');
            $blueprint->string($activityLogTable->column('event', 'event'))->nullable();
            $blueprint->string($causerType)->nullable();
            $blueprint->unsignedBigInteger($causerId)->nullable();
            $blueprint->index([$causerType, $causerId], 'causer');
            $blueprint->json($activityLogTable->column('attributeChanges', 'attribute_changes'))->nullable();
            $blueprint->json($activityLogTable->column('properties', 'properties'))->nullable();
            $blueprint->timestamp($activityLogTable->column('createdAt', 'created_at'))->nullable();
            $blueprint->timestamp($activityLogTable->column('updatedAt', 'updated_at'))->nullable();
        });
    }
};
