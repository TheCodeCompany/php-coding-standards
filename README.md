# The Code Company Coding Standards

This is the PHPCS ruleset for [The Code Company](https://thecode.co) WordPress projects. It builds on the [WordPress Coding Standards](https://github.com/WordPress/WordPress-Coding-Standards), [WordPress VIP Coding Standards](https://github.com/Automattic/VIP-Coding-Standards) and [PHPCompatibilityWP](https://github.com/PHPCompatibility/PHPCompatibilityWP), with some customisations.

## Installation

Add the standard to your project as a development dependency:

```bash
composer require --dev thecodeco/coding-standards:^2.0
```

Composer will ask you to allow the `dealerdirect/phpcodesniffer-composer-installer` plugin. This plugin registers the `TCC` standard and its dependencies with PHPCS, so allow it.

## Project ruleset

Each project needs its own `phpcs.xml.dist` that includes `TCC` and sets the values below. TCC doesn't set them, because a `<config>` value set in an included ruleset overrides the same value in your project's ruleset, and these differ between projects.

```xml
<?xml version="1.0"?>
<ruleset name="Project">
	<description>Project coding standards.</description>

	<!-- Only scan first-party code. List each custom theme and plugin. -->
	<file>wp-content/themes/client-theme</file>
	<file>wp-content/plugins/client-plugin</file>
	<file>wp-content/mu-plugins</file>

	<!-- Required: the minimum PHP version the project supports. -->
	<config name="testVersion" value="8.2-"/>

	<!-- Recommended: the minimum WordPress version the project supports. -->
	<config name="minimum_wp_version" value="6.5"/>

	<!-- Optional: cache results between runs. Add .phpcs.cache to .gitignore. -->
	<arg name="cache" value=".phpcs.cache"/>

	<!-- Optional: show coloured output. -->
	<arg name="colors"/>

	<rule ref="TCC"/>
</ruleset>
```

### Third-party code

TCC excludes only `vendor`, `node_modules`, `languages`, `kinsta-mu-plugins`, and CSS and JS files. It doesn't exclude `wp-content/plugins` or `vip-config`, because those usually hold custom code that needs checking.

Scope each project with `<file>` entries for its first-party code, as in the example above. You can also add `<exclude-pattern>` entries to the project ruleset for third-party plugins:

```xml
<exclude-pattern>wp-content/plugins/woocommerce/*</exclude-pattern>
```

### Warnings

Warnings don't fail a run: PHPCS exits with 0 when it finds only warnings. Errors still fail.

Some security checks report as warnings, such as `WordPress.Security.NonceVerification.Recommended` and `WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize`, so review warnings rather than ignoring them.

TCC sets this with `<config>`, and that overrides the same setting in a project ruleset. To make warnings fail a run, set it on the command line instead:

```bash
vendor/bin/phpcs --runtime-set ignore_warnings_on_exit 0
```

### PHP compatibility

PHPCompatibilityWP 2.x uses PHPCompatibility 9.3, which predates PHP 8. It checks that syntax is available in older PHP versions, but it doesn't detect features that PHP 8.x deprecated or removed. We'll move to PHPCompatibilityWP 3 when it has a stable release.

## Running PHPCS

Run PHPCS with your project ruleset:

```bash
vendor/bin/phpcs
```

Or check a path against the TCC standard directly:

```bash
vendor/bin/phpcs --standard=TCC path/to/code
```

You can also add a Composer script:

```json
"scripts": {
    "phpcs": "phpcs"
}
```

Then run it, passing extra arguments after `--`:

```bash
composer run phpcs -- --report=summary
```

## Customising and disabling checks

Exclude a check for the whole project:

```xml
<rule ref="TCC">
	<!-- Disable cyclomatic complexity checks. -->
	<exclude name="Generic.Metrics.CyclomaticComplexity"/>
</rule>
```

Or ignore a specific check on one line, naming the sniff and giving a reason:

```php
$value = get_children( $post_id ); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.get_posts_get_children -- Small, known set of children.
```

## WordPress VIP

TCC includes the `WordPress-VIP-Go` ruleset, but turns off its filesystem write checks (such as `file_put_contents()`, `unlink()` and `mkdir()`), because those restrictions only apply on VIP's infrastructure.

To use the full VIP ruleset on a VIP project, add it to your project ruleset after TCC. Re-including `WordPress-VIP-Go` restores the `file_ops_*` checks. The `mkdir()` and `rmdir()` checks need to be re-enabled separately with an explicit severity:

```xml
<rule ref="TCC"/>
<rule ref="WordPress-VIP-Go"/>
<rule ref="WordPressVIPMinimum.Functions.RestrictedFunctions.directory_mkdir">
	<severity>5</severity>
</rule>
<rule ref="WordPressVIPMinimum.Functions.RestrictedFunctions.directory_rmdir">
	<severity>5</severity>
</rule>
```

## Development

```bash
composer install
composer lint
composer test
```

`composer test` runs PHPCS over the fixtures in `tests/fixtures` and checks which sniffs are reported, their type and the exit code. Add a case to `tests/run-tests.php` whenever you change the ruleset.

## Licence

MIT. See [LICENSE](LICENSE).
