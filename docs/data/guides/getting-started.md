---
title: Getting started
description: The requirements, the installation and the configuration of the package.
sidebar:
  order: 1
---

## Requirements

PHP 8.4 or higher, Laravel 12 or 13, and `spatie/laravel-activitylog` 5 (installed with the package, with its `activity_log` table migrated: Spatie ships no migration for a table of an older version, see [its upgrade guide][activitylog-upgrading]).

## Install

```bash
composer require zairakai/laravel-activity
php artisan vendor:publish --tag=laravel-activity-config   # optional
```

## Configuration

The package has one optional config file, `config/laravel-activity.php`.

| Key | Role |
| --- | --- |
| `log_name` | log of the entries (`pivot` by default, `ACTIVITY_PIVOT_LOG_NAME`), `null` for the default log of Spatie |
| `hidden_columns` | columns of the pivot tables never written in the log (`password`, `remember_token`, `token`, `api_token`, `secret` by default) |
| `use_pivot_hidden` | `true` by default (`ACTIVITY_PIVOT_USE_HIDDEN`): also leave out the `$hidden` of the pivot model (`->using(RoleUser::class)`) |

[activitylog-upgrading]: https://github.com/spatie/laravel-activitylog/blob/main/UPGRADING.md
