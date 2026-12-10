# promokod-otello.ru: три варианта главной страницы

Три готовых варианта главной для «В отели — дешевле!». Каждый лежит в своей папке: `option-a/`, `option-b/`, `option-c/`. Быстрее всего запустить архив `dist/otello-redesign-local.zip`: в нём `start-mac.command`, `start-windows.bat` и `start-linux.sh`, инструкция в `ЗАПУСК.txt`. Вручную: через простой локальный сервер (например, `python3 -m http.server` в папке варианта и затем http://localhost:8000/): браузер не загружает модули JavaScript со страницы, открытой как файл. Поиск в первом экране работает и в предпросмотре: он отвечает примерными данными из каталога.

| Вариант | Идея | Для кого сильнее |
|---|---|---|
| **A. Поиск** | Сайт как сервис: окно каталога, карточка гостиницы со всеми акциями, три шага до скидки. Бирюзовый на светлом, шрифт Onest. | Гость, который пришёл за кодом и хочет понять механику |
| **B. Направления** | Сайт как путеводитель: большое фото, плитки городов, промокод набором на тёмно-оливковой полосе. Шрифт с засечками Source Serif 4. | Гость, который выбирает город и поездку |
| **C. Бренд** (выбран) | Нынешний зелёный сайта (#15803d), собранный в строгую систему: фото номера с карточкой промокода, три шага с макетами интерфейса, список городов с фото, живой калькулятор скидки. Шрифт Manrope. | Самый близкий к нынешнему сайту, меньше всего риска |

Разбор каждого варианта (оценки и замечания) лежит в [REVIEW.md](REVIEW.md).

**Выбран вариант C.** В нём исправлены замечания P1 из разбора, переделан блок «Как получить скидку» и заменены все изображения (список изменений в конце REVIEW.md).

## Как устроен сайт сейчас

- **Движок.** WordPress, тема Astra, кеш LiteSpeed, SEO-плагин Rank Math.
- **Гостиницы.** Записи своего типа `hotel`: 6 030 штук, без фотографий.
- **Города.** Страницы вида `/location/gostinicy-moskvy/`.
- **Поиск на главной.** Его выводит собственный плагин сайта. Скрипт плагина ищет на странице:
  - форму `.home-promo-search-form`;
  - поле `.home-promo-search-input`;
  - блок ответа `#home-promo-result` внутри `.home-promo-search-wrap`.
- **Как работает поиск.** Скрипт отправляет запрос `admin-ajax.php?action=promokod_home_promo_search` с одноразовым ключом (nonce). Ключ и адрес он берёт из `window.promokodHomePromoSearch`, который выводит сам плагин.
- **Главная.** Её выводит шаблон или плагин, а не текст страницы в редакторе.

**Во всех трёх вариантах форма поиска размечена теми же классами и id.** Скрипт плагина подхватит её без изменений, а ответ нарисует в `#home-promo-result`. Стили ответа (`home-promo-*`) лежат в `otello-search.css` каждого варианта.

## Что внутри папки варианта

```
index.html            главная
otello.css            стили этой страницы
otello-search.css     стили формы поиска и ответа плагина
favicon.svg           значок
credits.html          авторы фотографий (в варианте B)
img/                  изображения (см. ниже)
share.jpg             картинка для соцсетей 1200×630 (в варианте C)
assets/               дизайн-система: только те файлы, которые страница загружает
otello-preview.js     ТОЛЬКО ДЛЯ ПРЕДПРОСМОТРА: имитация ответа поиска
plugin-home-search.js ТОЛЬКО ДЛЯ ПРЕДПРОСМОТРА: копия скрипта плагина
```

## Как поставить выбранный вариант на сайт

Готовую дочернюю тему WordPress можно собрать, когда будет доступ к коду плагина или шаблона, который выводит главную. Сейчас его не видно снаружи. Ниже ручной путь для разработчика сайта.

1. **Сделайте резервную копию.** Это база и папка темы, или снимок хостинга.
2. **Создайте дочернюю тему Astra**, например `astra-child`, и скопируйте в неё `otello.css`, `otello-search.css`, `favicon.svg`, `img/` и `assets/`.
3. **Подключите стили.** В `functions.php` дочерней темы подключите на главной (`is_front_page()`) все `<link rel="stylesheet">` из `<head>` файла `index.html`, в том же порядке: шрифты Google, файлы `assets/…`, блок `<style>` с переменными палитры, `otello-search.css`, `otello.css`.
4. **Подключите скрипты** `assets/system.js`, `assets/motion/motion.js` и `assets/layout/layout.js` как модули (`type="module"`), в подвале.
5. **Перенесите разметку.** Содержимое `<body>` из `index.html` (шапка, `<main>`, подвал) переносится в шаблон главной: файл `front-page.php` дочерней темы или шаблон плагина.
   - Строки `otello-preview.js` и `plugin-home-search.js` **не переносите.** На сайте настоящий скрипт и ключ выводит плагин.
   - Пути `img/…` и `assets/…` замените на `get_stylesheet_directory_uri()`.
6. **Проверьте на копии сайта.**
   - Поиск находит гостиницу и показывает промокод.
   - Кнопка «Скопировать» работает.
   - Ссылки на города открываются.
   - Метка «Реклама…» с erid на месте.
7. **Откат.** Включите обратно тему Astra или удалите `front-page.php`. Нынешняя главная вернётся, так как её шаблон не трогали.

## Что заменить до запуска

- **Изображения варианта C** созданы Google Gemini (модель gemini-2.5-flash-image) специально для этой страницы: номер гостиницы, пять городов, стойка регистрации, хозяйка гостиницы, гостья с телефоном. Достопримечательности на них узнаваемы, но это не фотографии реальных мест: если важна точность, замените города фото каталога. Строку «Изображения в макете созданы Google Gemini» в подвале уберите или оставьте по своим правилам. У каждого `<img>` атрибут `data-source="generated"`.
- **Фотографии варианта B** временные: Wikimedia Commons, свободные лицензии, авторы указаны в `credits.html`.
- **Картинка для соцсетей.** В варианте C готов `share.jpg` (1200×630); в `<head>` указан адрес `https://promokod-otello.ru/share.jpg`. Положите файл в корень сайта или поправьте адрес.
- **Цифры и сроки.** 6 030 гостиниц, 93 направления, SPATPM до 31.12.2026, акция для первых 100 гостиниц. Взяты с нынешнего сайта на 10.12.2026. Если они выводятся из базы, лучше подставить их из WordPress.
- **Маркировка рекламы.** «Реклама. ООО «ДубльГИС», ИНН …, erid …» перенесена в подвал как есть. Если erid меняется, его нужно править в шаблоне.

## Проверки

Каждый вариант прошёл автоматическую проверку вёрстки дизайн-системы:
- экраны на 1440 и 390 px;
- нет ли вылезающего текста;
- контраст и размеры кнопок;
- проверка текста.

Итоги и найденные замечания лежат в REVIEW.md.

---

## English summary

Three self-contained homepage options for promokod-otello.ru. The live site is WordPress, the Astra theme, LiteSpeed and Rank Math. Its homepage search is a custom plugin, an AJAX action called `promokod_home_promo_search`. All three options keep the plugin's markup contract (`.home-promo-search-form`, `.home-promo-search-input`, `#home-promo-result` inside `.home-promo-search-wrap`), so the plugin's script works unchanged. `otello-preview.js` and `plugin-home-search.js` exist only for offline preview and must not be deployed.

To install, move the `<body>` markup into a child theme's `front-page.php` and enqueue the listed CSS and JS. Roll back by switching back to Astra.

Option C was chosen. Its P1 review findings are fixed, the «Как получить скидку» steps were rebuilt as three static cards with interface mock-ups (the pinned-scroll animation rendered broken and left a blank screen), and every image was replaced with one generated by Google Gemini for the page. The photos in B are openly licensed stand-ins, credited in `credits.html`. Open each option through a local web server: browsers don't load JavaScript modules from a page opened as a file. See REVIEW.md for the design review.
