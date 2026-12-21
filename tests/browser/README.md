# Browser tests

Playwright 1.48.2 in the installed Chrome, on the local site only: `fixture.php` is a page of seven sections with the line's settings of one case from `cases.php` (`?case=even`), the plugin's own files only. It opens from 127.x only and never goes into the release.

```
cd tests/browser
npm install
npx playwright test
```

The site: `WP_SCROLL_PROGRESS_SITE` (default `https://wordpress-test.local`), with the plugin active.

- `line.spec.js` (desktop): the points found and typed by hand, their places, the line reaching a point as its section becomes current, clicks, Tab, the side, the marker and its swing, "reduce motion".
- `bar.spec.js` (phone): the bar "3/7 …" and the list of sections it opens.
- `kit.js`: opening a case, scrolling to a section, reading the line.
