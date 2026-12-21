# Browser tests

Playwright 1.48.2 in the installed Chrome, on the local site only: `fixture.php` is a page of seven sections with the line's settings of one case from `cases.php` (`?case=even`), the plugin's own files only. It opens from 127.x only and never goes into the release.

```
cd tests/browser
npm install
npx playwright test
```

The site: `WP_SCROLL_PROGRESS_SITE` (default `https://wordpress-test.local`), with the plugin active.

`admin.spec.js` logs in as the site's first administrator through `wp.php`, from the command line only (no page of the site does it), and puts the line's saved settings back afterwards. It needs PHP and the site's `wp-load.php`: `WP_SCROLL_PROGRESS_PHP` (default `php`) and `WP_SCROLL_PROGRESS_WP_LOAD` (default: five folders up). Without that file it is skipped.

```
WP_SCROLL_PROGRESS_PHP=C:/OSPanel/modules/PHP-8.3/php.exe npx playwright test
```

- `line.spec.js` (desktop): the points found and typed by hand, their places, the line reaching a point as its section becomes current, clicks, Tab, the side, the marker and its swing, "reduce motion".
- `bar.spec.js` (phone): the bar "3/7 …" and the list of sections it opens.
- `admin.spec.js` (desktop): Scroll Progress → Line: the live preview following the form and keeping its place, rows shown by another field, the points typed by hand, the phone preview, saving, the unsaved-changes question.
- `kit.js`: opening a case, scrolling to a section, reading the line.
