# The Code Company Coding Standards [DRAFT]

This is the PHPCS ruleset for [The Code Company](https://thecode.co).

## Installation

To use this standard in a project, declare it as a dependency.

You will need to manually add this to your project's composer.json file as part of the `require` and `repositories` property:

```json
"repositories": [
    { "name": "thecodeco/coding-standards", "type": "git", "url": "https://bitbucket.org/thecodeco/coding-standards/" }
],
"require": {
    "thecodeco/coding-standards": "dev-main"
}
```

**NOTE**: If you run into authentication issues, such as composer requesting credentials, please reach out to request OAuth Credentials and they can be provided.

Once provided, you can configure your composer installation to use the authentication for BitBucket private repos.

```bash
php composer.phar config [--global] bitbucket-oauth.bitbucket.org CLIENT_ID CLIENT_SECRET
```

## Using PHPCS

To use this standard with `phpcs` directly from your command line, use the command:

```bash
vendor/bin/phpcs --standard=TCC .
```

Alternatively, you can set this as a composer script, which will automatically reference the correct version of `phpcs` and the dependent standards.

```json
"scripts": {
    "phpcs" : "phpcs --standard=TCC ."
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

  <!-- Path to strip from the front of file paths inside reports (displays shorter paths) -->
  <arg name="basepath" value="." />

  <!-- Set a minimum PHP version for PHPCompatibility -->
  <config name="testVersion" value="8.1-" />

  <!-- Include TCC Rules -->
  <rule ref="vendor/thecodeco/coding-standards" />

  <!-- Include WordPress VIP Ruleset -->
  <rule ref="WordPress-VIP" />
</ruleset>
```

### Customising/Disabling Checks

You can also customise the rule to exclude elements if they aren't applicable to the project:

```xml
<rule ref="vendor/thecodeco/coding-standards">
	<!-- Disable cyclomatic complexity checks -->
	<exclude name="Generic.Metrics.CyclomaticComplexity" />
</rule>
```

### WordPress VIP

As not all sites require the WordPress VIP ruleset, it is included by default, but has been modified for use cross-projects.

To include the entire ruleset on a VIP project, first, require it as a composer dependency:

```bash
composer require --dev automattic/vipwpcs
```

Next, add the ruleset to your project's custom `phpcs.xml` file:

```xml
  <!-- Include WordPress VIP Ruleset -->
  <rule ref="WordPress-VIP-Go" />
```
