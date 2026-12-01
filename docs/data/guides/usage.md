---
title: Usage
description: Log the changes of a pivot table, what an entry contains, the causer and the message, and how to query the entries of a model.
sidebar:
  order: 2
---

## Log a change

```php
$user->roles()
    ->activity()
    ->by(auth()->user())
    ->withMessage('Assigned roles')
    ->sync([1, 2, 3]);

$user->tags()->activity()->attach(5);
$user->tags()->activity()->detach(5);
```

## What an entry contains

One entry per operation. The subject is the parent model, the `event` is the operation (`attached`, `detached`, `synced`, `synced_without_detaching`, `toggled`, `updated_pivot`), the `properties` hold the relation, the pivot table and the type of the related model, and `attribute_changes` hold the pivot rows before (`old`) and after (`attributes`), by ID of the related model, only for the rows that changed. Detaching the role 3 from the user 1:

```json
{
    "event": "detached",
    "log_name": "pivot",
    "description": "Detached 1 role",
    "properties": {
        "relation": "roles",
        "table": "role_user",
        "related_type": "App\\Models\\Role"
    },
    "attribute_changes": {
        "old": { "3": { "user_id": 1, "role_id": 3, "granted_by": "System" } },
        "attributes": []
    }
}
```

An attached row is only in `attributes`, a detached one only in `old` (with all its columns, so it can be restored), a modified one in both.

## Causer, message, log and columns

- `->by($model)`, `->by($id)` and `->byAnonymous()` work as in Spatie (`causedBy()` and `causedByAnonymous()` too). Without a causer, Spatie decides.
- `->withMessage('…')` is for the next operation only.
- `->inLog('audit')` writes the entries of the instance in another log.
- `->withoutColumns(['granted_by'])` leaves more columns out of the rows.
- When Spatie is disabled, the operation runs and nothing is written.

## Query the entries of a model

```php
use Zairakai\LaravelActivity\Traits\TraceActivities;

$user->activities()->on()->get();       // its relations changed
$user->activities()->by()->get();       // caused by the user
$user->activities()->all();             // both
$role->activities()->related()->get();  // where the role was attached or detached, on any user
```

`related()` filters on the `log_name` (indexed) before it reads the JSON, so it does not find the entries written with `->inLog()` in another log. On a big table, an index on the JSON paths of your database helps.
