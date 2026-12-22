---
title: Getting started
description: The requirements, the installation and the configuration of the package.
sidebar:
  order: 1
---

## Requirements

PHP 8.4 or higher, Laravel 12 or 13, and `spatie/laravel-activitylog` 5 (installed with the package). What changes in the code between Spatie 4 and 5 is in [its upgrade guide][activitylog-upgrading].

## Install

```bash
composer require zairakai/laravel-activity
php artisan vendor:publish --tag=laravel-activity-config   # optional
```

## Migrations

The package loads its migrations: the names of the table and of its columns are those of the model of
`activitylog.activity_model`. An application that has its own activity log migrations removes them.

On a table of the Spatie 4 schema, `attributes` and `old` move from `properties` to `attribute_changes`, and the
`batch_uuid` column is removed with its values. Set `ACTIVITY_LOAD_MIGRATIONS=false` to manage the table yourself.

## Configuration

The package has one optional config file, `config/laravel-activity.php`.

| Key | Role |
| --- | --- |
| `load_migrations` | `true` by default (`ACTIVITY_LOAD_MIGRATIONS`): run the migrations of the package |
| `log_name` | log of the entries (`pivot` by default, `ACTIVITY_PIVOT_LOG_NAME`), `null` for the default log of Spatie |
| `hidden_columns` | columns of the pivot tables never written in the log (`password`, `remember_token`, `token`, `api_token`, `secret` by default) |
| `use_pivot_hidden` | `true` by default (`ACTIVITY_PIVOT_USE_HIDDEN`): also leave out the `$hidden` of the pivot model (`->using(RoleUser::class)`) |

[activitylog-upgrading]: https://github.com/spatie/laravel-activitylog/blob/main/UPGRADING.md
