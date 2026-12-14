# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`atk14/iso-date-field` is a single-field PHP library adding `IsoDateField` to [ATK14 Forms](https://github.com/atk14/Forms) (`atk14/forms`). It validates that a submitted value is a real date and normalizes it to ISO format (`YYYY-mm-dd`), optionally bounded by `min_date`/`max_date`. The entire implementation is one file: `src/app/fields/iso_date_field.php`.

Autoloading is classmap-based (`composer.json` → `"autoload": {"classmap": ["src/app/fields"]}`), not PSR-4 — there is no namespace, just the global `IsoDateField` class.

## Commands

Install dependencies (dev deps pull in `atk14/forms` and `atk14/core` for the `CharField` base class and test harness):

```
composer update --dev
```

Run the test suite:

```
cd test && ../vendor/bin/run_unit_tests
```

Run a single test case / method (via `atk14/tester`'s runner, see `vendor/atk14/tester/CLAUDE.md`):

```
cd test && ../vendor/bin/run_unit_tests tc_iso_date_field
cd test && ../vendor/bin/run_unit_tests tc_iso_date_field.php::test
```

CI (`.github/workflows/tests.yml`) runs this exact command across a PHP matrix from 7.1 through 8.5, via `composer update --dev`. `composer.json` pins `"php": ">=7.1"` — avoid syntax newer than that.

## Architecture

`IsoDateField` (`src/app/fields/iso_date_field.php`) extends `CharField` (from `atk14/forms`, vendored at `vendor/atk14/forms/src/fields/char_field.php`):

- `__construct()` reads `min_date`/`max_date` options (plain ISO strings, compared via `atk14/dates`' `Date` class) and forces `null_empty_output => true` as the `CharField` default, so an empty value cleans to `null` rather than `""`.
- `clean($value)` first delegates to `CharField::clean()` (trimming, empty handling), then parses the result with `Date::ByDate()`. A `null` return from `ByDate()` means an unparseable value → invalid. If `min_date`/`max_date` are set, `Date::isOlderThan()`/`isNewerThan()` enforce the range. On success it returns `$date->toString()` — always normalized to `Y-m-d`, regardless of the input date format accepted by `Date::ByDate()`.
- Error messages (`min_date`, `max_date`, and the "not a valid date" message) are plain English strings wrapped in `_()` (gettext-style) — there is no `lang`/i18n option here, unlike sibling packages such as `atk14/country-field`. If adding i18n, follow that package's pattern.

### Tests (`test/`)

- `initialize.php` just loads `vendor/autoload.php`.
- `tc_base.php` defines `TcBase extends TcAtk14Field` (from `atk14/core`, see `vendor/atk14/core/src/tc_atk14_field.php`) — the base class every field test case should extend. It gives you `$this->field`, `assertValid($value)` (returns the cleaned value, fails the test if the field rejects it) and `assertInvalid($value)` (returns the error message, fails the test if the field accepts it).
- `tc_iso_date_field.php` is the single test case; add new assertions there rather than creating new test files unless testing something structurally different (e.g. a new option).
