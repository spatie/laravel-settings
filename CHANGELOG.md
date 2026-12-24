# Changelog

All notable changes to `laravel-settings` will be documented in this file

# Unreleased

- Make `spatie/data-transfer-object` dependency optional. (#160)

## 3.10.6 - 2026-12-24

### What's changed

- Return settings controller responses as JSON objects instead of double-encoded JSON strings. (#376)
- Preserve custom toJson() serialization and explicit JSON response behavior.
- Construct the JSON response directly, avoiding unnecessary session initialization and the PHP 8.6/Laravel 12 session-handler compatibility warning on this path.

Clients that worked around the bug by decoding settings responses twice should now decode once. PHP and Laravel requirements are unchanged.

This patch contains #376, its review fix, and changelog changes only.

Thanks to @TosunDebug for the fix.

**Full changelog:** https://github.com/spatie/laravel-settings/compare/3.10.5...3.10.6

## 3.10.5 - 2026-12-24

### What's changed

- Fix `make:setting` generating invalid PHP when `--group` contains an apostrophe or ends with a backslash. Consecutive backslashes now retain their original value. (#377)
- Preserve the existing single-quoted stub format for subclasses that override it.

PHP and Laravel requirements are unchanged.

Thanks to @TosunDebug for the fix and regression tests.

**Full changelog:** https://github.com/spatie/laravel-settings/compare/3.10.4...3.10.5

## 3.10.4 - 2026-12-23

### What's changed

- Reject values from the wrong enum class before saving settings, including enum arrays and foreign enums with matching backing values. A rejected save leaves the stored settings unchanged. (#375)
- Keep the existing stored enum format and loading behavior. Valid string-backed, integer-backed and unit enums, plus null, serialize as before.
- Fix the anonymous settings migration example in the README. (#374)

PHP and Laravel requirements are unchanged.

Thanks to @TosunDebug for the fix and @serious-angel for the report.

**Full changelog:** https://github.com/spatie/laravel-settings/compare/3.10.3...3.10.4

## 3.10.3 - 2026-11-30

### Fixes

- Fix loading cached settings after an additive settings migration during a rolling deployment (#373, fixes #372). If an old application instance refills the cache without a newly added property, the new instance reloads the settings from the configured repository and refreshes the cache.
- Preserve existing cache keys and serialized entries. Complete cached settings still load without a repository read, and ordinary cache writes do not need an extra repository read.
- Cover legacy cache entries, encryption, casts, nullable values, migrated and unmigrated defaults, and array, file, Redis, and memoized caches with regression tests.

### Deployment notes

Run additive settings migrations before directing traffic to the new application version. Incompatible changes to property types, casts, or encryption still need separate cache prefixes or keys and a repository schema that both application versions can use. Separate versioned caches do not refresh one another after saves; clear them after the rollout or configure a suitable TTL.

This is a non-breaking patch release. PHP and Laravel requirements are unchanged. All nine PHP/Laravel test-matrix jobs and PHPStan passed on the final PR head. The squash-merge commit has the same tree as that tested head. The local test suite passed with 177 tests and 603 assertions. Separate-process checks also verified recovery against shared caches.

Thanks to @amirhoseinkh91 for reporting the problem and contributing the fix.

**Full Changelog:** https://github.com/spatie/laravel-settings/compare/3.10.2...3.10.3

## 3.10.2 - 2026-11-13

### Fixes

- Fix loading settings properties typed as `DateTimeInterface` or `CarbonInterface` (#371). These properties now use Laravel's date factory and respect `Date::use()`, including immutable Carbon dates.
- Preserve the existing behavior of concrete `DateTime`, `DateTimeImmutable`, Carbon, CarbonImmutable, and Laravel Carbon properties.
- Add regression coverage for save/reload, nullable properties, timezone offsets, and date factory overrides.

### Maintenance

- Add PHP 8.6 to the test matrix (#370).

This is a non-breaking patch release. PHP and Laravel requirements are unchanged. All nine PHP/Laravel test-matrix jobs and PHPStan passed on the reviewed PR head. Local full suites passed on Laravel 12/Pest 3 and Laravel 13/Pest 5, with 169 tests and 563 assertions each, including all 13 Redis repository tests. Formatting passed for the changed PHP files.

Thanks to @skybleak333 for the fix.

**Full Changelog:** https://github.com/spatie/laravel-settings/compare/3.10.1...3.10.2

## 3.10.1 - 2026-11-04

### Fixes

- Fix settings migrations failing with `Class not found` when the discovered settings cache references a removed or renamed settings class (#369, fixes #368).
- Preserve migration casts for settings classes that still exist, without changing the discovered class list or its cache file.
- Add regressions for stale on-disk discovery, false/zero payloads, surviving-class casts, and the case where no registered classes remain.

### Deployment notes

This fix does not rebuild discovery or discover newly added classes. When deploying added, renamed, or removed settings classes, run `php artisan settings:clear-discovered` followed by `php artisan settings:discover`. Running discovery alone reuses an existing cache. If a migration needs casts from a new or renamed class, rebuild discovery before running migrations. Discovery caching is separate from cached settings values.

This is a non-breaking patch release. PHP and Laravel requirements are unchanged. All seven supported PHP/Laravel test-matrix jobs and PHPStan passed on the reviewed PR head. Local full suites passed on PHP 8.5/Laravel 13 and PHP 8.2/Laravel 12 (160 tests, 500 assertions each), with formatting and Composer validation passing.

Thanks to @MohannadElemary for the fix.

**Full Changelog:** https://github.com/spatie/laravel-settings/compare/3.10.0...3.10.1

## 3.10.0 - 2026-10-19

### New feature

- Generate a settings migration alongside a settings class with `php artisan make:setting SettingName --migration` (or `-m`). The migration uses the existing configured migration path and can be filled in with properties and defaults.

### Fixes and testing

- Preserve a nonzero exit status returned by the migration command instead of reporting success.
- Cover both flags, configured and legacy migration paths, generated PHP, duplicate protection, and failure propagation.
- Isolate command test files instead of deleting unrelated files from the system temporary directory.
- Add reproducible PHP test prerequisites for Amp orbs.

This is an additive, non-breaking release. Existing commands without the new option behave as before. PHP and Laravel requirements are unchanged from 3.9.1.

Thanks to @adereksisusanto for the original feature in #366.

Local validation: 158 tests with 488 assertions passed in the standard test order, along with PHPStan, Composer validation, and formatting checks. Published at the maintainer’s request without waiting for GitHub CI.

**Full Changelog:** https://github.com/spatie/laravel-settings/compare/3.9.1...3.10.0

## 3.9.1 - 2026-10-19

### Fixes

- Correctly rerun anonymous settings migrations after loading a schema dump, including PSR-12 spacing, multiline declarations, and fully qualified parent names.
- Preserve unrelated migration records when their parent class name starts with `SettingsMigration`.
- Access the private cache prefix resolver through its declaring class.

### Maintenance

- Update test tooling for PHP 8.5, Pest 5, PHPUnit 13, and PHPStan 2, while retaining compatible Pest versions for older supported environments.
- Test all seven supported PHP 8.2–8.5 and Laravel 12–13 combinations; run PHPStan on pull requests.
- Drop support for end-of-life Laravel 11. PHP 8.2 remains supported.

Thanks to @pindab0ter for the original fix in #367.

**Validation:** All seven test matrix jobs and PHPStan passed before merging. Each local matrix run passed 153 tests with 466 assertions; repository-wide formatting and Composer validation also passed.

No breaking application API changes. The end-of-life Laravel 11 support removal is not classified as breaking under this release policy.

**Full Changelog:** https://github.com/spatie/laravel-settings/compare/3.9.0...3.9.1

## 3.9.0 - 2026-05-26

### What's Changed

* Adds a cache prefix resolver by @leobeal in https://github.com/spatie/laravel-settings/pull/362

### New Contributors

* @leobeal made their first contribution in https://github.com/spatie/laravel-settings/pull/362

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.8.1...3.9.0

## 3.8.1 - 2026-05-22

### What's Changed

* cast env('SETTINGS_CACHE_ENABLED') to boolean by @ismaail in https://github.com/spatie/laravel-settings/pull/361

### New Contributors

* @ismaail made their first contribution in https://github.com/spatie/laravel-settings/pull/361

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.8.0...3.8.1

## 3.8.0 - 2026-04-28

### What's Changed

* chore(deps): bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 by @dependabot\[bot\] in https://github.com/spatie/laravel-settings/pull/359
* chore(deps): bump dependabot/fetch-metadata from 3.0.0 to 3.1.0 by @dependabot\[bot\] in https://github.com/spatie/laravel-settings/pull/360
* fix(settings): update settings migrator and repositories to deal with locked attribute on rename operation by @carlos-mora in https://github.com/spatie/laravel-settings/pull/358

### New Contributors

* @carlos-mora made their first contribution in https://github.com/spatie/laravel-settings/pull/358

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.7.2...3.8.0

## 3.7.2 - 2026-03-17

### What's Changed

* Add `ShouldBeEncrypted` attribute by @willrowe in https://github.com/spatie/laravel-settings/pull/353

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.7.1...3.7.2

## 3.7.1 - 2026-03-16

### What's Changed

* Add type hint to up method and use config for table name by @bernhardh in https://github.com/spatie/laravel-settings/pull/355
* Allow phpdocumentor/type-resolver v2 for Laravel 12 compatibility by @milorojas in https://github.com/spatie/laravel-settings/pull/354

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.7.0...3.7.1

## 3.7.0 - 2026-02-09

### What's new

- Add support for Laravel's memoized cache driver (`Cache::memo()`, requires Laravel 12.9+)

When enabled, settings cache values are stored in memory during a single request, preventing repeated cache store hits.

#### Configuration

```php
// config/settings.php
'cache' => [
    'enabled' => true,
    'memo' => true, // or env('SETTINGS_CACHE_MEMO', false)
],











```
Per-repository configuration is also supported.

Backwards compatible — on Laravel versions without `Cache::memo()`, the option is silently ignored.

## 3.5.1 - 2025-12-03

### What's Changed

* fix issue 343  Fixed: When multiple tenants have the same cache key, tenants cannot be distinguished by @Wsmallnews in https://github.com/spatie/laravel-settings/pull/344
* Revert "Update migration file publishing with timestamp" by @rubenvanassche in https://github.com/spatie/laravel-settings/pull/349

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.5.0...3.5.1

## 3.5.0 - 2025-10-24

### What's Changed

* Register the auto discover cache and clear commands as optimize commands by @willrowe in https://github.com/spatie/laravel-settings/pull/327
* Update migration file publishing with timestamp by @samuelterra22 in https://github.com/spatie/laravel-settings/pull/341
* \[Feature\] Added ArrayDataCast to cast arrays of Laravel Data by @serious-angel in https://github.com/spatie/laravel-settings/pull/334

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.4.4...3.5.0

## 3.4.4 - 2025-04-11

- Fix #319

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.4.3...3.4.4

## 3.4.3 - 2025-04-11

### What's Changed

* Do not save settings with missing migrations by @gazben in https://github.com/spatie/laravel-settings/pull/313

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.4.2...3.4.3

## 3.4.2 - 2025-02-14

### What's Changed

* Fill missing settings with default values by @gazben in https://github.com/spatie/laravel-settings/pull/298

### New Contributors

* @gazben made their first contribution in https://github.com/spatie/laravel-settings/pull/298

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.4.1...3.4.2

## 3.4.1 - 2025-01-31

### What's Changed

* chore(deps): bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/spatie/laravel-settings/pull/309
* Change out of date stubs in README by @GrandadEvans in https://github.com/spatie/laravel-settings/pull/310
* Support Illuminate\\Support\\Carbon as cast by @Propaganistas in https://github.com/spatie/laravel-settings/pull/311
* chore: fix typo by @danjohnson95 in https://github.com/spatie/laravel-settings/pull/306

### New Contributors

* @GrandadEvans made their first contribution in https://github.com/spatie/laravel-settings/pull/310
* @Propaganistas made their first contribution in https://github.com/spatie/laravel-settings/pull/311
* @danjohnson95 made their first contribution in https://github.com/spatie/laravel-settings/pull/306

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.4.0...3.4.1

## 3.4.0 - 2024-09-20

### What's Changed

* Update README.md by @marventhieme in https://github.com/spatie/laravel-settings/pull/290
* Update README.md by @marventhieme in https://github.com/spatie/laravel-settings/pull/291
* Feat: add exists in migrator by @akshit-arora in https://github.com/spatie/laravel-settings/pull/289

### New Contributors

* @marventhieme made their first contribution in https://github.com/spatie/laravel-settings/pull/290
* @akshit-arora made their first contribution in https://github.com/spatie/laravel-settings/pull/289

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.3.3...3.4.0

## 3.3.3 - 2024-08-13

### What's Changed

* Handle Parentheses On Anonymous Settings Migrations by @Magnesium38 in https://github.com/spatie/laravel-settings/pull/280

### New Contributors

* @Magnesium38 made their first contribution in https://github.com/spatie/laravel-settings/pull/280

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.3.2...3.3.3

## 3.3.2 - 2024-03-22

### What's Changed

* \[3.x\] Fix PHP 7.4 Compatibilty by @Rizky92 in https://github.com/spatie/laravel-settings/pull/264
* Update MakeSettingCommand.php by @hamzaelmaghari in https://github.com/spatie/laravel-settings/pull/262

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.3.1...3.3.2

## 3.3.1 - 2024-03-13

### What's Changed

* fix when base path is app path by @mvenghaus in https://github.com/spatie/laravel-settings/pull/259

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.3.0...3.3.1

## 3.3.0 - 2024-02-19

### What's Changed

* Update composer.json to use Larastan Org by @arnebr in https://github.com/spatie/laravel-settings/pull/252
* Add support for laravel 11 by @shuvroroy in https://github.com/spatie/laravel-settings/pull/256
* Added settings driven custom encoder/decoder by @naxvog in https://github.com/spatie/laravel-settings/pull/250

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/3.2.3...3.3.0

## 3.2.3 - 2023-12-04

- Revert "Use Illuminate\\Database\\Eloquent\\Casts\\Json if possible" (#249)

## 3.2.2 - 2023-12-01

- Use Illuminate\\Database\\Eloquent\\Casts\\Json if possible (#241)

## 3.2.1 - 2023-09-15

- Change provider tag name for config (#233)

## 3.2.0 - 2023-07-05

- Add support for database-less fakes

## 3.1.0 - 2023-05-11

- Add support for nullable enum properties
- Updates to the upgrade guide

## 3.0.0 - 2023-04-28

- Allow repositories to update multiple settings at once (#213 )
- The default location where searching for settings happens is now `app_path('Settings')` instead of `app_path()`
- The default `discovered_settings_cache_path` is changed

## 2.8.3 - 2023-03-30

- Remove doctrine as a dependency

## 2.8.2 - 2023-03-10

- Fix remigration problems with anonymous settings migrations

## 2.8.1 - 2023-03-02

- Show message and target path after setting migration created (#203)
- Follow Laravel's namespace convention in MakeSettingCommand (#200)
- Update MakeSettingsMigrationCommand.php (#205)
- Revert "Add support for structure discoverer"( #207)

## 2.8.0 - 2023-02-10

- Drop Laravel 8 support
- Drop PHP 8.0 support
- Use spatie/structures-discoverer for finding settings

## 2.7.0 - 2023-02-01

- Add Laravel 10 Support (#192)
- Update make:settings migration class as anonymous class (#189)
- Use correct namespace in make:settings command (#190)

## 2.6.1 - 2023-01-06

- Add current date to the settings migration file (#178)
- Add command to make new settings (#181)

## 1.6.1 - 2022-12-21

- create settings migration with current date (#179)

## 2.6.0 - 2022-11-24

- Add support for caching on repository level

## 2.5.0 - 2022-11-10

- Remove deprecated package
- Add laravel data cast
- Add support for PHP 8.2
- Remove PHP 7.4 support
- Remove dto cast from default config

## 2.4.5 - 2022-09-28

- Add deleteIfExists() method to migrator (#154)

## 2.4.4 - 2022-09-07

- cache encrypted settings

Please, be sure to clear your cache since settings classes with encrypted properties will crash due to the cached versions missing a proper encrypted version of the property. Clearing and caching again after installing this version resolves this problem and is something you probably should always do when deploying to production!

## 2.4.3 - 2022-08-10

- add rollback to migration

## 2.4.2 - 2022-06-17

- use Facade imports instead of aliases (#132)

## 2.4.1 - 2022-04-07

- Switch to using scoped instances instead of singletons (#129)

## 2.4.0 - 2022-03-22

## What's Changed

- Add TTL config for settings cache by @AlexVanderbist in https://github.com/spatie/laravel-settings/pull/122

## New Contributors

- @AlexVanderbist made their first contribution in https://github.com/spatie/laravel-settings/pull/122

**Full Changelog**: https://github.com/spatie/laravel-settings/compare/2.3.3...2.4.0

## 2.3.3 - 2022-03-18

- fix debug info method
- convert PHPUnit to Pest (#118)

## 2.3.2 - 2022-02-25

- Allow migrations without a value (#113)

## 2.3.1 - 2022-02-04

- Add support for Laravel 9
- Fix cache implementation with casts
- Remove Psalm
- Add PHPStan

## 2.2.0 - 2021-10-22

- add support for multiple migration paths (#92)

## 2.1.12 - 2021-10-14

- add possibility to check if setting is locked or unlocked (#89)

## 2.1.11 - 2021-08-23

- ignore abstract classes when discovering settings (#84)

## 2.1.10 - 2021-08-17

- add support for `null` in DateTime casts

## 2.1.9 - 2021-07-08

- fix `empty` call not working when properties weren't loaded

## 2.1.8 - 2021-06-21

- fix fake settings not working with `Arrayable`

## 2.1.7 - 2021-06-08

- add support for refreshing settings

## 2.1.6 - 2021-06-03

- add support for defining the database connection table

## 2.1.5 - 2021-05-21

- fix some casting problems
- update php-cs-fixer

## 2.1.4 - 2021-04-28

- added fallback for settings.auto_discover_settings (#63)
- add support for spatie/data-transfer-object v3 (#62)

## 2.1.3 - 2021-04-14

- add support for spatie/temporary-directory v2

## 2.1.2 - 2021-04-08

- skip classes with errors when discovering settings

## 2.1.1 - 2021-04-07

- add better support for nullable types in docblocks

## 2.1.0 - 2021-04-07

- add casts to migrations (#53)
- add original properties to `SavingSettings` event (#57)

## 2.0.1 - 2021-03-05

- add support for lumen

## 2.0.0 - 2021-03-03

- settings classes:
- properties won't be loaded when constructed but when requested
- receive a `SettingsMapper` when constructed
- faking settings will now only request non-given properties from the repository
- rewritten `SettingsMapper` from scratch
- removed `SettingsPropertyData` and `ettingsPropertyDataCollection`
- changed signatures of `SavingSettings` and `LoadingSettings` events
- added support for caching settings
- renamed `cache_path` in settings.php to `discovered_settings_cache_path`

## 1.0.8 - 2021-03-03

- fix for properties without defined type

## 1.0.7 - 2021-02-19

- fix correct 'Event' facade (#30)

## 1.0.6 - 2021-02-05

- add support for restoring settings after a Laravel schema:dump

## 1.0.5 - 2021-01-29

- bump the `doctrine/dbal` dependency

## 1.0.4 - 2021-01-08

- add support for getting the locked settings

## 1.0.3 - 2020-11-26

- add PHP 8 support

## 1.0.2 - 2020-11-26

- fix package namespace within migrations (#9)

## 1.0.1 - 2020-11-18

- fix config file tag (#4)
- fix database migration path exists (#7)

## 1.0.0 - 2020-11-09

- initial release
