# The Code Company Coding Standards [DRAFT]

This is the PHPCS ruleset for [The Code Company](https://thecode.co).

## Installation

To use this standard in a project, declare it as a dependency.

```
composer require thecodeco/coding-standards
```

This will install the latest compatible version of PHPCS, WPCS, and VIPCS to your vendor directory in order to run sniffs locally.

You can also manually add this to your project's composer.json file as part of the `require` and `repositories` property:

```
"repositories": [
    { "name": "thecodeco/coding-standards", "type": "git", "url": "https://bitbucket.org/thecodeco/coding-standards/" }
],
"require": {
    "thecodeco/coding-standards": "dev-main"
}
```

## Using PHPCS

To use this standard with `phpcs` directly from your command line, use the command:

```
vendor/bin/phpcs --standard=TCC .
```

Alternatively, you can set this as a composer script, which will automatically reference the correct version of `phpcs` and the dependent standards.

```
"scripts": {
    "phpcs" : "phpcs --standard=TCC ."
}
```

Then use the following command:

```
composer run phpcs
```

You can also pass arguments to the composer phpcs script, following a `--` operator like this:

```
composer run phpcs -- --report=summary
```

## Extending the ruleset

You can create a custom ruleset for your project that extends or customizes these rules by creating your own  `phpcs.xml` or `phpcs.xml.dist` file in your project, which references these rules, like this:

```xml
<?xml version="1.0"?>
<ruleset>
  <description>Example project ruleset</description>

  <!-- Include TCC Rules -->
  <rule ref="TCC" />

  <!-- Project customizations go here -->
</ruleset>
```

## Using Coding Standards on PHP 8.1

If you plan on using this ruleset on PHP 8.1, you will need to make some
modifications to your Composer configuration. For some context, the current
version of this ruleset requires `wp-coding-standards/wpcs` 2.3. This package is
not compatible with PHP 8.1 and runs into some issues when being used. Until
`wp-coding-standards/wpcs` 3.0 is released we can use a forked version of the
package that is compatible with PHP 8.1.

### 1. Add the Repository

Add the Composer repository to your project's `composer.json` file:

```json
{
    "repositories": [
        { "name": "wp-coding-standards/wpcs", "type": "vcs", "url": "https://github.com/alleyinteractive/WordPress-Coding-Standards" }
	]
}
```

### 2. Switch to the Forked Version

Add the following to your `composer.json` file `autoload-dev` section:

```json
{
    "require-dev": {
        "thecodeco/coding-standards": "dev-main",
        "wp-coding-standards/wpcs": "dev-php-8-1 as 2.3.x-dev"
    },
}
```

### 3. Run `composer update`

If you run into any problems, please open an issue. After
`wp-coding-standards/wpcs` 3.0 is released we will remove the above fork from
our projects and rely on the official release.
