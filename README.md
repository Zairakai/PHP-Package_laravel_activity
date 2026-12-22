<p align="center">
  <img src="https://gitlab.com/zairakai/php-packages/laravel-activity/-/raw/main/assets/banner.png" width="720" alt="Laravel Activity: the history of the pivot tables of Eloquent relations" style="display: block; width: 100%; max-width: 720px; margin: 0 auto;">
</p>

# zairakai/laravel-activity

[![Main][pipeline-main-badge]][pipeline-main-link]
[![Develop][pipeline-develop-badge]][pipeline-develop-link]
[![Coverage][coverage-badge]][coverage-link]

[![GitLab Release][gitlab-release-badge]][gitlab-release]
[![Packagist][packagist-badge]][packagist]
[![Docs][docs-badge]][docs]
[![Downloads][downloads-badge]][packagist]
[![License][license-badge]][license]

[![PHP][php-badge]][php]
[![Laravel][laravel-badge]][laravel]
[![Static Analysis][phpstan-badge]][phpstan]
[![Code Style][pint-badge]][pint]

Activity logs for the changes of Eloquent many-to-many relationships, built on [Spatie Laravel Activity Log](https://github.com/spatie/laravel-activitylog).

---

## Features

- **History of the pivot table**: a pivot table has no model, so each entry keeps its rows before and after the change.
- **Fluent API**: `->activity()` on a `BelongsToMany` or `MorphToMany` relation, then `attach`, `detach`, `sync`, `syncWithoutDetaching`, `toggle` or `updateExistingPivot`.
- **Built on Spatie**: same causer, log name and enable switch, with the data in `attribute_changes`.
- **Migrations included**: `php artisan migrate` creates the activity log table, and moves a table of Spatie 4 to Spatie 5.
- **Safe**: sensitive columns (`password`, `token`…) are never logged, and nothing is logged when nothing changes.
- **`TraceActivities` trait**: the entries a model caused, the ones on it, and the ones where it is on the other side of a relation.

## Documentation

The [documentation site][docs] has the guides (the requirements, the configuration and the usage, with what an entry contains) and the reference of the classes, read from the source.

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

## Development

See [CONTRIBUTING.md][contributing] for the workflow and the quality standards. `composer install` and `make install-hooks` set the package up.

```bash
make quality        # Pint, PHPStan and Markdownlint (with the rest of the gate)
make quality-fast   # Pint, PHPStan and Markdownlint
make quality-fix    # every automatic fix
make test           # PHPUnit
make bats           # the structure tests of the repository
make ci             # the whole gate: quality, tests and Bats
```

The configuration of each tool is in `config/dev-tools/`, one file per setting. These files come from [laravel-dev-tools][dev-tools]: `make setup-check` tells which ones are late on the package (`make setup-update` publishes them again).

## Statistics

<details>
<summary>Show the statistics</summary>

<p style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 8px; max-width: 888px; margin: 0 auto;">
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/projects/laravel-activity.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Statistics of laravel-activity" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-activity/activity.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Activity of laravel-activity" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-activity/punch-card.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Punch card of laravel-activity" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-activity/releases.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Releases of laravel-activity" />
</p>

</details>

## Contributing

Contributions are welcome. Please read [CONTRIBUTING.md][contributing] for the project-specific workflow and quality standards.

---

## Getting Help

[![License][license-badge]][license]
[![Security Policy][security-badge]][security]
[![Issues][issues-badge]][issues]

**Made by [Zairakai][ecosystem]**

<!-- Reference Links -->
[pipeline-main-badge]: https://gitlab.com/zairakai/php-packages/laravel-activity/badges/main/pipeline.svg?ignore_skipped=true&key_text=Main
[pipeline-main-link]: https://gitlab.com/zairakai/php-packages/laravel-activity/commits/main
[pipeline-develop-badge]: https://gitlab.com/zairakai/php-packages/laravel-activity/badges/develop/pipeline.svg?ignore_skipped=true&key_text=Develop
[pipeline-develop-link]: https://gitlab.com/zairakai/php-packages/laravel-activity/commits/develop
[coverage-badge]: https://gitlab.com/zairakai/php-packages/laravel-activity/badges/main/coverage.svg
[coverage-link]: https://gitlab.com/zairakai/php-packages/laravel-activity/-/commits/main
[gitlab-release-badge]: https://img.shields.io/gitlab/v/release/zairakai/php-packages/laravel-activity?logo=gitlab
[gitlab-release]: https://gitlab.com/zairakai/php-packages/laravel-activity/-/releases
[packagist-badge]: https://img.shields.io/packagist/v/zairakai/laravel-activity
[packagist]: https://packagist.org/packages/zairakai/laravel-activity
[downloads-badge]: https://img.shields.io/packagist/dt/zairakai/laravel-activity
[license-badge]: https://img.shields.io/badge/license-MIT-blue.svg
[license]: ./LICENSE
[security-badge]: https://img.shields.io/badge/security-scanned-green.svg
[security]: ./SECURITY.md
[issues-badge]: https://img.shields.io/gitlab/issues/open-raw/zairakai%2Fphp-packages%2Flaravel-activity?logo=gitlab&label=Issues
[issues]: https://gitlab.com/zairakai/php-packages/laravel-activity/-/issues
[php-badge]: https://img.shields.io/badge/php-8.4-blue?logo=php
[php]: https://www.php.net
[laravel-badge]: https://img.shields.io/badge/Laravel-12%20%7C%2013-red?logo=laravel
[laravel]: https://laravel.com
[phpstan-badge]: https://img.shields.io/badge/static%20analysis-phpstan-5B2C6F.svg?logo=php
[phpstan]: https://phpstan.org
[pint-badge]: https://img.shields.io/badge/code%20style-pint-22C55E.svg
[pint]: https://laravel.com/docs/pint
[ecosystem]: https://gitlab.com/zairakai
[contributing]: ./CONTRIBUTING.md
[dev-tools]: https://gitlab.com/zairakai/php-packages/laravel-dev-tools
[docs]: https://laravel-activity-a54436.gitlab.io
[docs-badge]: https://img.shields.io/badge/docs-online-blue
