# Changelog

All notable changes to this project are documented in this file. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [2.0.0] - 2026-11-30

### Breaking changes

- `wp-content/plugins` and `vip-config` are no longer excluded. Custom plugins and VIP config are now scanned. Projects should list their first-party code with `<file>` entries, or exclude third-party plugins in their own ruleset.
- `testVersion` is no longer set by TCC. Each project must set it in its own ruleset. Previously a project's value was silently overridden with `8.2-`.
- `WordPress.DB.SlowDBQuery.slow_db_query_meta_key` and `get_children()` warnings now report at the default severity. They were previously hidden.
- `file_get_contents()` on a known remote URL is now an error. When the sniff can't tell whether the target is local or remote, it now reports a warning (previously an error).
- `mkdir()` and `rmdir()` are no longer flagged, matching the other excluded VIP filesystem checks.

### Fixed

- Removed the root `ruleset.xml` proxy. It only worked from the project root and registered a stray `coding-standards` standard.
- Removed the result cache setting, which wrote `phpcs.cache` inside `vendor/`. Projects can set their own cache path.
- Removed forced coloured output.
- Removed a rule for `get_page_by_title`, which doesn't exist in VIPCS 3. WPCS already flags the function as deprecated.
- Removed duplicate exclusions.
- Documented that warnings don't fail a run, and how to make them fail with `--runtime-set ignore_warnings_on_exit 0`.
- Corrected the package name and install instructions in the README.

### Added

- LICENSE file (MIT).
- Ruleset tests (`composer test`) and a GitHub Actions workflow.
- `.gitattributes` to keep development files out of installed packages.

### Changed

- Dependency versions are now constrained instead of `*`.
- Removed the `version` field from `composer.json`. Versions now come from git tags.
- Updated the schema URL to the PHPCSStandards repository.

## [1.0.1]

- Updated to WPCS 3.2.0.

[2.0.0]: https://github.com/TheCodeCompany/php-coding-standards/releases/tag/v2.0.0
