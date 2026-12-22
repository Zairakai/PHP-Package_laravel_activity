<?php

declare(strict_types=1);

namespace Zairakai\LaravelActivity\Tests\Feature;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Zairakai\LaravelActivity\Tests\Fixtures\RenamedActivity;
use Zairakai\LaravelActivity\Tests\TestCase;

final class MigrationsTest extends TestCase
{
    #[Test]
    public function it_creates_the_table_of_spatie_5_that_can_be_written(): void
    {
        Schema::drop('activity_log');

        $this->migrateUp();

        self::assertTrue(Schema::hasColumns('activity_log', [
            'log_name',
            'event',
            'attribute_changes',
            'properties',
        ]));
        self::assertFalse(Schema::hasColumn('activity_log', 'batch_uuid'));

        activity()->log('written');

        self::assertSame(1, DB::table('activity_log')->count());
    }

    #[Test]
    public function it_gives_the_migrations_to_the_migrator(): void
    {
        /** @var Migrator $migrator */
        $migrator = resolve('migrator');

        self::assertNotEmpty(array_filter(
            $migrator->paths(),
            static fn (string $path): bool => str_ends_with($path, '/../database/migrations'),
        ));
    }

    #[Test]
    public function it_moves_an_old_table_to_the_new_schema_and_keeps_its_history(): void
    {
        $this->createSpatie4Table('activity_log');

        DB::table('activity_log')->insert([
            [
                'description' => 'changed',
                'properties'  => '{"attributes":{"a":2},"old":{"a":1},"ip":"x"}',
            ],
            [
                'description' => 'only changes',
                'properties'  => '{"attributes":{"a":3}}',
            ],
            [
                'description' => 'custom only',
                'properties'  => '{"ip":"y"}',
            ],
        ]);

        $this->migrateUp();
        // A second run changes nothing
        $this->migrateUp();

        $rows = DB::table('activity_log')->orderBy('id')->get();

        self::assertFalse(Schema::hasColumn('activity_log', 'batch_uuid'));
        self::assertSame('{"attributes":{"a":2},"old":{"a":1}}', $rows[0]->attribute_changes);
        self::assertSame('{"ip":"x"}', $rows[0]->properties);
        self::assertSame('{"attributes":{"a":3}}', $rows[1]->attribute_changes);
        self::assertNull($rows[1]->properties);
        self::assertNull($rows[2]->attribute_changes);
        self::assertSame('{"ip":"y"}', $rows[2]->properties);
    }

    #[Test]
    public function it_takes_the_names_of_the_model_of_the_application(): void
    {
        // SQLite shares the names of the indexes between the tables
        Schema::drop('activity_log');
        config()->set('activitylog.activity_model', RenamedActivity::class);

        $this->migrateUp();

        self::assertTrue(Schema::hasColumns('renamed_logs', [
            'journal',
            'attribute_changes',
        ]));
    }

    private function createSpatie4Table(string $table): void
    {
        Schema::drop($table);
        Schema::create($table, function (Blueprint $blueprint): void {
            $blueprint->bigIncrements('id');
            $blueprint->string('log_name')->nullable();
            $blueprint->text('description');
            $blueprint->string('event')->nullable();
            $blueprint->json('properties')->nullable();
            $blueprint->uuid('batch_uuid')->nullable();
        });
    }

    private function migrateUp(): void
    {
        $files = (array) glob(__DIR__ . '/../../database/migrations/*.php');

        foreach ($files as $file) {
            /** @var Migration $migration */
            $migration = require (string) $file;

            $migration->up();
        }
    }
}
