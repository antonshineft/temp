# Установка новой главной promokod-otello.ru (вариант C)

Новая главная поставляется как дочерняя тема Astra: `astra-child-otello.zip`.
Тема меняет **только главную страницу**. Записи гостиниц, страницы городов, блог и все остальные страницы по-прежнему выводит Astra.

English version below.

## Требования

- WordPress 6.5 или новее. Для ES-модулей тема использует `wp_enqueue_script_module`; на более старых версиях есть запасной путь через `type="module"`.
- Установленная родительская тема **Astra**. Сейчас она уже стоит на сайте.
- Плагин поиска промокодов (AJAX-действие `promokod_home_promo_search`) остаётся включённым. Тема только выводит разметку, на которую он вешается.

## Установка

1. **Сделайте резервную копию** базы и папки `wp-content`, или снимок хостинга.
2. Лучше сначала поставить тему на копию сайта (staging).
3. Откройте «Внешний вид → Темы → Добавить → Загрузить тему» и выберите `astra-child-otello.zip`.
4. Нажмите «Активировать».
   - Настройки Astra (меню, виджеты, Customizer) у дочерней темы свои. Для главной они не нужны: у неё своя шапка и подвал.
   - На остальных страницах проверьте шапку и подвал. Если они пропали, перенесите настройки: «Внешний вид → Настроить», или плагин Customizer Export/Import.
5. Сбросьте кэш LiteSpeed: «LiteSpeed Cache → Toolbox → Purge All».

## Что проверить после активации

Откройте главную в окне инкогнито.

1. **Поиск.**
   - Введите «Слав» или название реальной гостиницы и нажмите «Найти промокод».
   - Должна появиться карточка с кодом. Ответ с типом `not_found` должен показать ссылку «Добавить гостиницу».
   - Если ничего не происходит, в консоли браузера выполните `window.promokodHomePromoSearch`. Там должен быть объект с `ajaxUrl` и `nonce`.
   - Если объекта нет, значит плагин не подключает свой скрипт на главной. Обычно плагин проверяет шаблон или шорткод. Нужно, чтобы на `is_front_page()` он подключал скрипт и `wp_localize_script` без условия на шорткод.
   - Разметка формы та же, что сейчас: `.home-promo-search-wrap`, `.home-promo-search-form`, `.home-promo-search-input`, `#home-promo-result`.
2. **Кнопки «Скопировать».** Их три: карточка в первом экране, блок промокода, подвал. Каждая кладёт в буфер `SPATPM` и на 2–3 секунды пишет «Скопировано».
3. **Калькулятор** в блоке промокода: 15 000 → скидка 2 250, к оплате 12 750.
4. **Ссылки** на города (`/location/…`), на «Все 93 города» и на Отелло (с `erid`).
5. **Метка рекламы** в подвале: ООО «ДубльГИС», ИНН, erid.
6. **Телефон** (ширина 390 px): нет горизонтальной прокрутки, меню открывается.
7. **Консоль браузера без ошибок.** Вкладка «Сеть»: нет ответов 404.

## Настройки, которые нужно сделать вручную

- **LiteSpeed Cache → Page Optimization.** Файлы `wp-content/themes/astra-child-otello/otello/assets/*.js` — ES-модули. Их нельзя объединять (JS Combine), откладывать (Defer/Delay) или минифицировать в один файл. Добавьте `astra-child-otello/otello/assets` в «JS Excludes» и «JS Deferred/Delayed Excludes». Иначе меню и появление блоков перестанут работать.
- **Rank Math → Titles & Meta → Главная.** Поставьте картинкой для соцсетей `wp-content/themes/astra-child-otello/otello/share.jpg` (1200×630). Свой `og:image` тема выводит, только если Rank Math выключен.
- **Иконка сайта.** Если в «Настроить → Свойства сайта» не задана иконка, тема выводит `otello/favicon.svg`.

## Что тема делает технически

- `front-page.php` — полная страница: `wp_head()`, `body_class('otello-home')`, `wp_body_open()`, разметка, `wp_footer()`. Счётчики, Rank Math и плагины продолжают выводиться через эти хуки.
- `functions.php` на главной:
  - подключает Manrope (Google Fonts), стили дизайн-системы, палитру, `otello-search.css`, `otello.css`;
  - подключает `otello-home.js` (кнопки «Скопировать», калькулятор) и три ES-модуля;
  - снимает стили Astra и блоков Gutenberg (`astra-theme-css`, `wp-block-library` и т. п.), потому что они ломают вёрстку главной. Если стиль какого-то плагина нужен на главной, отключите снятие фильтром: `add_filter( 'otello_home_dequeue_theme_styles', '__return_false' );`.
- На других страницах тема ничего не подключает.

## Как вносить правки

Тема **собирается** из макета `option-c/index.html` скриптом `wordpress/build-theme.py`. Если править `front-page.php` руками, правки пропадут при следующей сборке.

1. Правьте `option-c/index.html`, `option-c/otello.css` или картинки в `option-c/img/`.
2. Проверьте макет локально: `start-mac.command`, `start-linux.sh` или `start-windows.bat` в корне архива, либо `python3 -m http.server` в корне.
3. Соберите тему: `python3 wordpress/build-theme.py`. Нужен только Python 3, без пакетов.
4. Поднимите `Version` в `wordpress/theme-src/style.css` и `OTELLO_HOME_VERSION` в `wordpress/theme-src/functions.php`, чтобы сбросился кэш браузеров.
5. Запакуйте папку `wordpress/astra-child-otello` в zip (папка в корне архива) и загрузите заново: «Загрузить тему → Заменить текущую».

Если вносить правки в WordPress напрямую удобнее, считайте `wordpress/astra-child-otello` исходником и больше не запускайте сборку.

## Откат

Включите обратно тему **Astra** («Внешний вид → Темы»). Нынешняя главная вернётся сразу: её шаблон и данные тема не трогала. Затем сбросьте кэш LiteSpeed.

## Что проверено, а что нет

- Макет варианта C прошёл автоматическую проверку дизайн-системы. Проверены ширина 1440 и 390 px, кнопки «Скопировать», калькулятор и поиск на тестовых данных.
- `php -l` для `functions.php` и `front-page.php` проходит без ошибок.
- Шаблон отрисован с заглушками функций WordPress. Все стили, скрипты и картинки загрузились без 404, ошибок в консоли нет.
- **В настоящем WordPress с Astra, Rank Math, LiteSpeed и плагином поиска тема не запускалась.** Поэтому шаги проверки выше на копии сайта обязательны.

---

# Installing the new promokod-otello.ru home page (option C)

The new home page ships as an Astra child theme, `astra-child-otello.zip`. It changes **only the front page**. Hotel posts, city pages and everything else stay on Astra.

**Requirements**
- WordPress 6.5+. The theme uses `wp_enqueue_script_module`, with a `type="module"` fallback for older versions.
- The Astra parent theme installed.
- The promo-search plugin (AJAX action `promokod_home_promo_search`) left active.

**Install**
1. Back up the database and `wp-content`. Use staging first.
2. Go to Appearance → Themes → Add New → Upload Theme, choose `astra-child-otello.zip`, then Activate.
3. Child themes keep their own Customizer settings. Check the header and footer on inner pages and copy Astra's settings over if needed.
4. Purge the LiteSpeed cache.

**Check**
- **Search works.** Try `window.promokodHomePromoSearch` in the console; it must have `ajaxUrl` and `nonce`. If it is missing, make the plugin enqueue and localize its script on `is_front_page()`. The markup classes are unchanged.
- **Copy buttons.** The three «Скопировать» buttons copy `SPATPM`.
- **Calculator.** 15 000 → 2 250 off, 12 750 to pay.
- **Links and ad label.** City links, the Otello link with `erid`, and the ad label in the footer are present.
- **Mobile.** No horizontal scroll at 390 px.
- **Console and network.** No console errors and no 404s.

**Manual settings**
- **LiteSpeed.** Exclude `astra-child-otello/otello/assets` from JS combine, defer and delay. These files are ES modules.
- **Rank Math.** Set `otello/share.jpg` as the home page social image.

**Editing**
- The theme is generated from `option-c/index.html` by `python3 wordpress/build-theme.py`. Edit the mock-up, rebuild, bump the version in `theme-src/style.css` and `theme-src/functions.php`, re-zip `wordpress/astra-child-otello`, and upload it as a replacement.
- To style a plugin on the front page, turn off the Astra style removal with `add_filter( 'otello_home_dequeue_theme_styles', '__return_false' );`.

**Rollback**
- Activate Astra again and purge the cache.

**Tested**
- Layout gate, PHP lint, and a render with stubbed WordPress functions: 0 missing files, 0 console errors.
- **Not run in a real WordPress install** with the live plugins, so do the checks above on staging.
