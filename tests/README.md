# Tests

PHPUnit tests with the WordPress test suite ([wp-phpunit](https://github.com/wp-phpunit/wp-phpunit)): access by role and its page, the menu, "What's new" and the changelog, updates and update.json, uninstall, the beacon, and the size of files and functions.

GitHub Actions runs them on every push to `main` and pull request (`.github/workflows/tests.yml`: PHP 7.4 with WordPress 6.0 and 7.1, PHP 8.3 with WordPress 7.1), and before every release: a tag whose tests fail gets no release.

## Running them locally

Needs PHP 7.4+ with `mysqli`, Composer, WP-CLI and a MySQL database **for the tests only** (they drop and recreate its tables).

```
composer install
wp core download --version=7.1 --path=/tmp/wordpress --skip-content
WP_CORE_DIR=/tmp/wordpress WP_TESTS_DB_HOST=localhost tests/vendor/bin/phpunit
```

The environment variables `tests/wp-tests-config.php` reads:

| Variable | Default |
|---|---|
| `WP_CORE_DIR` | `/tmp/wordpress` |
| `WP_TESTS_DB_NAME` | `wp_scroll_progress_tests` |
| `WP_TESTS_DB_USER` | `root` |
| `WP_TESTS_DB_PASSWORD` | (empty) |
| `WP_TESTS_DB_HOST` | `localhost` |

## Writing tests

Files named `test-*.php` in this folder. `WP_Scroll_Progress_TestCase` (`class-wp-scroll-progress-testcase.php`) blocks real HTTP requests, logs in users of a role and returns what a page prints.
