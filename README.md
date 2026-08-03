# The Code Company Coding Standards

This is the PHPCS ruleset for [The Code Company](https://thecode.co).

## Installation

To use this standard in a project, declare it as a dependency.

```json
"require": {
    "thecodeco/php-coding-standards": "dev-main"
}
```

## Using PHPCS

To use this standard with `phpcs` directly from your command line, use the command:

```bash
vendor/bin/phpcs --standard=TCC .

# or if you have a custom phpcs.xml in your project...
vendor/bin/phpcs --standard=phpcs.xml .
```

Alternatively, you can set this as a composer script, which will automatically reference the correct version of `phpcs` and the dependent standards.

```json
"scripts": {
    "phpcs" : "vendor/bin/phpcs --standard=phpcs.xml ."
}
```

Then use the following command:

```bash
composer run phpcs
```

You can also pass arguments to the composer phpcs script, following a `--` operator like this:

```bash
composer run phpcs -- --report=summary
```

## Extending the ruleset

You can create a custom ruleset for your project that extends or customizes these rules by creating your own `phpcs.xml` or `phpcs.xml.dist` file in your project, which references these rules, like this:

```xml
<?xml version="1.0"?>
<ruleset>
  <description>Example project ruleset</description>

  <!-- Files or directories to check -->
  <file>.</file>

  <!-- Set a minimum PHP version for PHPCompatibility -->
  <config name="testVersion" value="8.3-" />

  <!-- Include TCC Rules -->
  <rule ref="TCC" />

  <!-- Include WordPress VIP Ruleset -->
  <rule ref="WordPress-VIP-Go" />
</ruleset>
```

All projects created from our base template will include the TCC ruleset by default, but you can add additional rules to your project's ruleset as needed.

### Customising/Disabling Checks

You can also customise the rule to exclude elements if they aren't applicable to the project:

```xml
<rule ref="TCC">
	<!-- Disable cyclomatic complexity checks -->
	<exclude name="Generic.Metrics.CyclomaticComplexity" />
</rule>
```

Or you can disable a specific warning or error inline using the `phpcs:ignore` annotation:

```php
$some_variable = null; // phpcs:ignore
```

### WordPress VIP

As not all sites require the WordPress VIP ruleset, it is included by default, but has been modified for use cross-projects.

To include the entire ruleset on a VIP project, simply add the ruleset to your project's custom `phpcs.xml` file, AFTER the TCC ruleset:

```xml
  <!-- Include WordPress VIP Ruleset -->
  <rule ref="WordPress-VIP-Go" />
```
