# Rector Rules for WordPress

This package is a [Rector](https://github.com/rectorphp/rector) extension developed to provide upgrade rules for WordPress.

## Requirements

- PHP 8.2 or higher
- Rector 2.6 or higher

## Install

Install the `rector-wordpress` package as dependency:

```bash
composer require fsylum/rector-wordpress --dev
```

## Use Sets

To add a set to your config, use `Fsylum\RectorWordPress\Set\WordPressSetList` class and pick one of the constants. For example, to update the codebase to WordPress 7.1, use `WordPressSetList::WP_7_1`.

```php
use Fsylum\RectorWordPress\Set\WordPressSetList;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([
        WordPressSetList::WP_7_1,
    ]);
};
```

You can also use a level set list to include all the applicable rules from the lowest version, 0.71 up to the one you specified. For example, `WordPressLevelSetList::UP_TO_WP_7_1` will include all the rules from WordPress 0.71 up to 7.1. In most cases, this is the preferable way to transform your code as you only need to specify it once.

```php
use Fsylum\RectorWordPress\Set\WordPressLevelSetList;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([
        WordPressLevelSetList::UP_TO_WP_7_1,
    ]);
};
```

## Extra Sets

Beyond deprecations, two opt-in sets replace PHP functions with the WordPress alternatives recommended by the [WordPress-Extra](https://github.com/WordPress/WordPress-Coding-Standards/blob/develop/WordPress-Extra/ruleset.xml) coding standard. They are not part of any level set.

`WordPressSetList::WP_EXTRA` only makes changes that keep the existing behaviour:

| Before | After | Notes |
|---|---|---|
| `json_encode()` | `wp_json_encode()` | Retries with sanitised data instead of returning `false` on invalid UTF-8 |
| `parse_url()` | `wp_parse_url()` | Same arguments and result |
| `unlink($file)` | `wp_delete_file($file)` | Runs the `wp_delete_file` filter; calls with a stream context are left alone |

`WordPressSetList::WP_EXTRA_OPINIONATED` makes changes that alter behaviour, so review its changes before you commit them:

| Before | After | Notes |
|---|---|---|
| `wp_redirect()` | `wp_safe_redirect()` | Redirects to hosts not allowed by the `allowed_redirect_hosts` filter go to `admin_url()` instead |
| `strip_tags($text)` | `wp_strip_all_tags($text)` | Also removes the contents of `<script>` and `<style>` tags and trims the result; calls with allowed tags are left alone |

```php
use Fsylum\RectorWordPress\Set\WordPressLevelSetList;
use Fsylum\RectorWordPress\Set\WordPressSetList;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([
        WordPressLevelSetList::UP_TO_WP_7_1,
        WordPressSetList::WP_EXTRA,
        WordPressSetList::WP_EXTRA_OPINIONATED,
    ]);
};
```

## WordPress Stubs

This package depends on [`php-stubs/wordpress-stubs`](https://github.com/php-stubs/wordpress-stubs) and loads them automatically, so Rector knows WordPress classes and functions. Without them, calls made through your own subclasses of WordPress classes, such as `$this->add_tab()` in a `WP_Customize_Image_Control` child, would be skipped.

If your config sets its own autoload paths with `withAutoloadPaths()`, it replaces the stubs path, so add it to your list:

```php
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withAutoloadPaths([
        __DIR__ . '/vendor/php-stubs/wordpress-stubs/wordpress-stubs.php',
        // your own paths
    ]);
```

## PHP 4 Style Constructors

The WordPress 4.3 set turns calls such as `parent::WP_Widget(...)` into `parent::__construct(...)`, but a widget that declares its own constructor in the PHP 4 style, named after its class, keeps it. Since PHP 8 such a method is no longer a constructor, so the widget is never set up. Rector's built-in `Php4ConstructorRector` (part of the `php70` set) renames it to `__construct()`:

```php
use Fsylum\RectorWordPress\Set\WordPressLevelSetList;
use Rector\Config\RectorConfig;
use Rector\Php70\Rector\ClassMethod\Php4ConstructorRector;

return RectorConfig::configure()
    ->withSets([WordPressLevelSetList::UP_TO_WP_7_1])
    ->withRules([Php4ConstructorRector::class]);
```

## Supported WordPress Versions

This package provides upgrade rules for WordPress versions from 0.71 to 7.1, covering:
- WordPress 0.71, 1.0, 1.2, 1.5
- WordPress 2.x (2.0 through 2.9)
- WordPress 3.x (3.0 through 3.9)
- WordPress 4.x (4.0 through 4.9)
- WordPress 5.x (5.0 through 5.9)
- WordPress 6.x (6.0 through 6.9)
- WordPress 7.x (7.0 through 7.1)
