<?php

declare(strict_types=1);

namespace Zairakai\LaravelActivity\Tests\Fixtures;

use Spatie\Activitylog\Models\Activity;

/**
 * A model with its own table and column names, as an application writes it.
 */
final class RenamedActivity extends Activity
{
    protected $table = 'renamed_logs';

    public static function resolveColumn(string $key): string
    {
        return 'logName' === $key
            ? 'journal'
            : $key;
    }
}
