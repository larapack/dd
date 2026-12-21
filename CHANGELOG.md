# Changelog

All notable changes to `larapack/dd` are documented in this file.

## [1.2.0] - Unreleased

### Changed
- Requires PHP 7.4 or newer (tested on 7.4 to 8.5).
- Requires `symfony/var-dumper` 4.1 – 8.x instead of any version.
- `dd()` and `d()` now use variadic arguments.
- `dd()` fallback exits with status `1`, the same as Symfony's `dd()`.
- Removed the hard-coded `version` field from `composer.json` so Packagist reads versions from Git tags.

### Added
- Test suite and GitHub Actions CI across PHP 7.4 – 8.5, with lowest and highest dependencies.
- README badges, compatibility table, CHANGELOG and CONTRIBUTING guide.

## [1.1] - 2016-12-15

### Added
- `d()` helper: dump without ending the script.

## [1.0]

- Initial release with the `dd()` helper.
