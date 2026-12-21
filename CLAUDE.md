# WP Scroll Progress: інструкції для нового чату

Власний плагін WordPress: вертикальна лінія прогресу прокрутки біля краю
екрана з точками-розділами, маркером, що спускається з прокруткою, і
панеллю «3/7 …» на телефоні. Автор Relevant AS, репозиторій
`Andrusi4ka/WP-Scroll-Progress`, одна гілка `main`. Цей файл і `docs/` не
потрапляють у реліз (`export-ignore` у `.gitattributes`).

Тут — лише те, що треба пам'ятати завжди. **Рішення користувача й чому
так — у [docs/decisions.md](docs/decisions.md).** Що в якому релізі —
changelog у `readme.txt` і `git log`.

## Як працювати з користувачем

- Відповідай українською. Інтерфейс плагіна — англійською (так пишемо в коді);
  тимчасово є український переклад — див. «Мова плагіна».
- Питання й «чи можна…» — це обговорення. Код — лише після явного «так /
  давай / зроби». Кілька варіантів — коротко план і порада.
- Працюємо етапами (план — `docs/decisions.md`), кожен етап — після «так».
- Перед зміною коду — точка відкату (zip у `_backups` поруч із сайтом).
- На кожну нову функцію — тести в `tests/`. Перед комітом — весь PHPUnit,
  а якщо змінено сайт або адмінку — і в браузері.
- Комітить, пушить і випускати реліз — лише на прохання. Автор комітів —
  тільки `Andrii Boiko <Andrusi4ka1985@gmail.com>`, без співавторів і без
  «Generated with …».
- **Не оновлювати плагін через WordPress на сайті з робочою копією** (тека
  з `.git`): оновлення стирає теку. Копія з `.git` оновлень не отримує
  (`WP_Scroll_Progress_Updates::is_working_copy()`) — не прибирати.

## Стандарт плагінів користувача (усі 10 пунктів)

Автор Relevant AS; `uninstall.php` прибирає все з бази; Settings з ролями
(адміністратор завжди); «What's new» після оновлення; малі файли й функції;
безпека; питання про незбережене; рядок у списку плагінів «Version | By
Relevant AS | View details | Check for updates» (тому **немає** `Plugin URI`);
оновлення з релізів GitHub; нагадати про скріншот для README.

## Не міняти без прохання

- `beacon/` — однакова тека в усіх плагінах Relevant: тут не правити.
  `beacon/config.php` не міняти. `README.md` іде в zip (маячок читає з
  нього скріншоти).
- Slug і тека `wp-scroll-progress`, text domain, опції `wp_scroll_progress_*`,
  можливість `wp_scroll_progress_access`, класи CSS `wpsp-` — не
  перейменовувати: сайти втратять оновлення чи налаштування.
- Права — на льоту фільтром `user_has_cap`, у ролі не записуються.

## Як влаштований код

- `wp-scroll-progress.php` — заголовок, константи, підключення, `init()`.
- `includes/class-wp-scroll-progress-<тема>.php` — один клас на тему:
  `roles` (доступ), `menu` (меню й сторінка Line), `roles-page`
  (Settings), `unsaved`, `changelog`, `whats-new`, `updates`, `settings`
  (поля лінії, `fields()`, одна опція `wp_scroll_progress_line`), `sanitize`
  (очищення за типом поля), `frontend` (файли й налаштування для сайту),
  `line-page` (сторінка Line: збереження, файли, групи меню `groups()`), `fields` (поля
  сторінки), `pages-field` (вибір сторінок),
  `preview` (AJAX прев'ю, пристрої `SIZES` / `DEVICES`), `color-picker` і `palette` (Pickr у `vendor/pickr`).
  Помічники — `includes/functions.php` (`wp_scroll_progress_view()`,
  `…_enqueue_style()`, `…_enqueue_script()`).
- Розмітка сторінок — `views/*.php` (Line: `line-page` — меню й групи `line-general`,
  `line-line` (тип, місце, вигляд), `line-points` (+ `line-points-list`, `line-point`; у меню лише для
  лінії з точками), `line-marker` (+ `line-tip`), `line-phones` (рамка й кути — спільний `line-frame`),
  потім `line-preview`; прев'ю — `preview-page`);
  стилі й скрипти — `assets/` (адмінка Line: `line-page.js` (меню, поля), `pages-field.js`,
  `preview.js` (пристрої, малюнки `assets/images/preview/`), `color-picker.js`; у iframe прев'ю — `preview-frame.js`).
- Сайт: `assets/js/points.js` (точки) → `marker.js` (маркер, гойдання) →
  `line.js` (лінія з точками) → `progress.js` (проста лінія, `type` plain; збоку або вгорі — `side` top)
  → `bar.js` (панель на телефоні) → `frontend.js` (запуск);
  порядок — `WP_Scroll_Progress_Frontend::SCRIPTS`, спільне — `window.wpScrollProgress`,
  налаштування — `window.wpScrollProgressConfig`. Без бібліотек, DOM лише через
  `createElement` / `textContent` (жодного `innerHTML`). Розділ поточний, коли його верх
  пройшов 45% вікна; нитка доходить до точки саме тоді (`stops()`, `reach()`).
- Межі: PHP-файл ≤ 400 рядків, функція ≤ 60 (`tests/test-code-size.php`).
  Одна функція — одна задача; не більше 4–5 параметрів і 3 рівнів
  вкладеності; без повторів.
- Безпека: nonce і `current_user_can` на кожну дію, екранування при
  виведенні, санітизація при збереженні; жодних завантажень файлів і
  стороннього коду (маркери — лише вбудовані).

## Мова плагіна (українська — тимчасово)

Scroll Progress → Settings → Language: English (за замовчуванням) або Українська,
незалежно від мови WordPress; діє на сторінки плагіна й тексти лінії на сайті
(`WP_Scroll_Progress_Language`, опція `wp_scroll_progress_language`). Переклад —
`languages/wp-scroll-progress-uk.po` і `.mo`.

- Змінив чи додав текст у `__()` / `esc_html_e()` → оновити `.pot` (команда нижче),
  дописати переклад у `.po` (з `.pot` перенести новий `msgid`, заповнити `msgstr`),
  зібрати `.mo`: `wp i18n make-mo languages/wp-scroll-progress-uk.po languages/`.
  Тест `test-language.php` падає, якщо в `.po` чогось немає або `.mo` старший.
- Користувач сказав, що українську потім приберемо. Тоді: клас `language` (require і
  `init()`), блок Language у `views/settings-page.php`, файли `languages/*-uk.*`,
  `tests/test-language.php` і тест мови в `tests/browser/admin.spec.js`; рядки
  «Language…» зникнуть з `.pot` після make-pot. `load_plugin_textdomain()` лишається.

## Реліз (на прохання)

1. Версія в `wp-scroll-progress.php` (`Version:` і
   `WP_SCROLL_PROGRESS_VERSION`) та в `readme.txt` (`Stable tag:`), changelog.
2. `.pot`: `wp i18n make-pot . languages/wp-scroll-progress.pot
   --exclude=vendor,tests,docs,beacon` (WP-CLI 2.11.0 phar, SHA-512 звірити).
3. Тег `vX.Y.Z` → workflow Release (спершу тести): zip
   `wp-scroll-progress.zip` (JS і CSS мінімізовано) і `update.json`. Без
   `update.json` сайти оновлення не побачать.

## Тести

`tests/README.md`; у браузері — `tests/browser/README.md` (`npx playwright test`,
сторінка `fixture.php`, випадки `cases.php`; адмінка — `admin.spec.js`, вхід через
`wp.php` лише з командного рядка, `WP_SCROLL_PROGRESS_PHP=<php.exe>`). База лише для тестів `wp_scroll_progress_tests`.
На роботі: `WP_CORE_DIR=<копія ядра без wp-content> WP_TESTS_DB_HOST=127.0.1.13
C:/OSPanel/modules/PHP-8.3/php.exe -d display_startup_errors=0 tests/vendor/bin/phpunit`
(і `PHP-7.4/php.exe`). Composer на роботі немає: `tests/vendor` скопійовано
з Relevant Slider.
