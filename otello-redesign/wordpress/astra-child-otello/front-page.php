<?php
/**
 * Главная страница «В отели — дешевле!» (вариант C).
 *
 * Файл собран скриптом wordpress/build-theme.py из макета option-c/index.html.
 * SEO-теги (title, description, Open Graph, canonical) выводит Rank Math через wp_head().
 * Стили и скрипты подключаются в functions.php.
 */
defined( 'ABSPATH' ) || exit;
$otello = esc_url( get_stylesheet_directory_uri() . '/otello/' );
?><!doctype html>
<html <?php language_attributes(); ?> data-type="service" data-radius="soft" data-buttons="solid" data-motion>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#f5f7f3">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'otello-home' ); ?>>
<?php wp_body_open(); ?>

<header class="nav nav--split">
  <div class="wrap nav__bar">
    <a class="skip-link" href="#top">К содержанию</a>
    <nav class="nav__links" aria-label="Главное меню">
      <div class="nav__item">
        <a class="nav__link" href="#cities">Города <svg class="chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <div class="nav__menu">
          <div class="wrap grid">
            <div class="menu-col span-3">
              <p class="t-label">Популярные</p>
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-moskvy/">Москва<span>Гостиницы и апарт-отели</span></a>
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-sankt-peterburga/">Санкт-Петербург<span>Центр и пригороды</span></a>
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>location/oteli-sochi-i-krasnodarskogo-kraya/">Сочи<span>Побережье и Красная Поляна</span></a>
            </div>
            <div class="menu-col span-3">
              <p class="t-label">Ещё</p>
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-kazani-i-oteli-tatarstana/">Казань<span>Гостиницы Татарстана</span></a>
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-ekaterinburga/">Екатеринбург<span>Гостиницы Урала</span></a>
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>locations/">Все направления<span>93 города и региона</span></a>
            </div>
          </div>
        </div>
      </div>
      <div class="nav__item"><a class="nav__link" href="#how">Как получить скидку</a></div>
      <div class="nav__item"><a class="nav__link" href="#hotels">Отелям</a></div>
    </nav>
    <a class="nav__logo" href="#top"><span class="mark mark--initial" aria-hidden="true">В</span>В отели — дешевле!</a>
    <div class="nav__actions">
      <a class="nav__link" href="#faq">Вопросы</a>
      <a class="btn btn--primary" href="#search">Найти промокод</a>
    </div>
    <button class="nav__toggle" type="button" aria-expanded="false" aria-label="Меню">
      <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M2 5h14M2 13h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    </button>
  </div>
</header>

<main id="top">
  <section class="hero hero--split" data-enter aria-labelledby="hero-h">
    <div class="wrap"><div class="hero-text grid hero__grid">
      <div class="hero__text span-5">
        <p class="hero__kicker"><span class="dot" aria-hidden="true"></span>Промокод SPATPM действует до 31.12.2026</p>
        <h1 id="hero-h">Промокоды Отелло для гостиниц</h1>
        <p class="hero__lead">6&nbsp;030 гостиниц в 93 городах и регионах. Найдите свою по названию и бронируйте со скидкой на Отелло.</p>
        <div class="home-promo-search-wrap" id="search">
          <form class="home-promo-search-form" autocomplete="off" role="search" aria-label="Поиск промокода для гостиницы">
            <label for="hotel-q">Название гостиницы</label>
            <div class="search__row">
              <input id="hotel-q" type="search" class="home-promo-search-input" name="hotel_name" placeholder="Например: Славянка, Челябинск" minlength="2" required>
              <button type="submit" class="btn btn--primary home-promo-search-button">Найти промокод</button>
            </div>
          </form>
          <div id="home-promo-result" class="home-promo-result" aria-live="polite" hidden></div>
        </div>
        <nav class="city-links" aria-label="Гостиницы по городам">
          <span>Или выберите город:</span>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-moskvy/">Москва</a>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-sankt-peterburga/">Санкт-Петербург</a>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>location/oteli-sochi-i-krasnodarskogo-kraya/">Сочи</a>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-kazani-i-oteli-tatarstana/">Казань</a>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>locations/">Все 93</a>
        </nav>
      </div>
      <div class="hero__media span-6 start-7">
        <img src="<?php echo $otello; ?>img/g-hero-896.jpg" srcset="<?php echo $otello; ?>img/g-hero-640.jpg 640w, <?php echo $otello; ?>img/g-hero-896.jpg 896w" sizes="(max-width: 1023px) 100vw, 50vw" alt="Светлый номер гостиницы утром: белая постель с зелёным пледом, окно с лёгкими шторами" style="--ly-pos: 50% 55%" fetchpriority="high" data-source="generated">
        <button class="ly-float copy-code" type="button" data-code="SPATPM" aria-label="Скопировать промокод SPATPM">
          <span class="ly-float__row"><span class="ly-live">Первая бронь на Отелло</span><span>до 2&nbsp;500&nbsp;₽</span></span>
          <span class="ly-float__title">Промокод SPATPM, скидка 15&nbsp;%</span>
          <span class="copy-code__label">Скопировать</span>
        </button>
      </div>
    </div></div>
  </section>

  <section class="section" id="how" style="--hm: 2" aria-labelledby="how-h">
    <div class="wrap">
      <div class="section-head">
        <h2 id="how-h">Как получить скидку на гостиницу</h2>
        <p>Три шага, около минуты. Каталог подсказывает код, а бронь и оплата проходят на Отелло.</p>
      </div>
      <ol class="steps grid fill">
        <li class="step span-4">
          <div class="step__ui" role="img" aria-label="Поиск: введено «Славян», найдена гостиница Славянка в Челябинске с промокодом SPATPM">
            <div class="ui-field"><span>Славян</span><i aria-hidden="true"></i></div>
            <div class="ui-hit"><b>Гостиница Славянка</b><span>Челябинск</span><em>SPATPM</em></div>
          </div>
          <p class="step__n">Шаг 1</p>
          <h3>Найдите гостиницу</h3>
          <p>Начните вводить название, результат появится сразу. Или откройте список гостиниц города.</p>
        </li>
        <li class="step span-4">
          <div class="step__ui" role="img" aria-label="Промокод SPATPM с кнопкой «Скопировать»: 15 процентов, до 2 500 рублей, до 31.12.2026">
            <p class="ui-cap">Промокод на первую бронь</p>
            <div class="ui-code"><b>SPATPM</b><span class="ui-btn">Скопировать</span></div>
            <p class="ui-terms">15&nbsp;% · до 2&nbsp;500&nbsp;₽ · до 31.12.2026</p>
          </div>
          <p class="step__n">Шаг 2</p>
          <h3>Скопируйте промокод</h3>
          <p>Кнопка рядом с кодом. Скидка, предел и срок указаны тут же.</p>
        </li>
        <li class="step span-4">
          <div class="step__ui" role="img" aria-label="Оформление брони на Отелло: проживание 15 000 рублей, промокод SPATPM минус 2 250, к оплате 12 750 рублей">
            <div class="ui-line"><span>Проживание, 2 ночи</span><span>15&nbsp;000&nbsp;₽</span></div>
            <div class="ui-line ui-line--off"><span>Промокод SPATPM</span><span>−2&nbsp;250&nbsp;₽</span></div>
            <div class="ui-line ui-line--total"><span>К оплате</span><span>12&nbsp;750&nbsp;₽</span></div>
          </div>
          <p class="step__n">Шаг 3</p>
          <h3>Введите его при оплате</h3>
          <p>В поле промокода на Отелло. Цена пересчитается до оплаты; если тариф не участвует, Отелло скажет об этом.</p>
        </li>
      </ol>
    </div>
  </section>

  <section class="section ground-surface" id="cities" aria-labelledby="cities-h">
    <div class="wrap">
      <div class="section-head">
        <h2 id="cities-h">Гостиницы по городам</h2>
        <p>Пять направлений, где ищут чаще всего.</p>
      </div>
      <div class="grid grid--top fill" data-peek>
        <ul class="rows span-6">
          <li data-peek-to="msk"><a class="rows__name" href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-moskvy/">Москва</a><span class="rows__value" aria-hidden="true">Открыть</span><p>Гостиницы и апарт-отели в центре и у вокзалов</p></li>
          <li data-peek-to="spb"><a class="rows__name" href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-sankt-peterburga/">Санкт-Петербург</a><span class="rows__value" aria-hidden="true">Открыть</span><p>Центр, набережные и пригороды</p></li>
          <li data-peek-to="sochi"><a class="rows__name" href="<?php echo esc_url( home_url( '/' ) ); ?>location/oteli-sochi-i-krasnodarskogo-kraya/">Сочи и Краснодарский край</a><span class="rows__value" aria-hidden="true">Открыть</span><p>Побережье и Красная Поляна</p></li>
          <li data-peek-to="kzn"><a class="rows__name" href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-kazani-i-oteli-tatarstana/">Казань и Татарстан</a><span class="rows__value" aria-hidden="true">Открыть</span><p>Гостиницы у Кремля и по республике</p></li>
          <li data-peek-to="ekb"><a class="rows__name" href="<?php echo esc_url( home_url( '/' ) ); ?>location/gostinicy-ekaterinburga/">Екатеринбург</a><span class="rows__value" aria-hidden="true">Открыть</span><p>Гостиницы Урала</p></li>
          <li class="rows__all"><a class="rows__name" href="<?php echo esc_url( home_url( '/' ) ); ?>locations/">Все 93 города и региона</a><span class="rows__value" aria-hidden="true">→</span></li>
        </ul>
        <div class="frame frame--photo frame--fill span-6 start-7">
          <img class="frame__img" loading="lazy" data-peek-for="msk" src="<?php echo $otello; ?>img/g-msk-1248.jpg" srcset="<?php echo $otello; ?>img/g-msk-640.jpg 640w, <?php echo $otello; ?>img/g-msk-1248.jpg 1248w" sizes="(max-width: 1023px) 100vw, 62vw" alt="Московский Кремль и набережная на закате" data-source="generated">
          <img class="frame__img" loading="lazy" data-peek-for="spb" src="<?php echo $otello; ?>img/g-spb-1248.jpg" srcset="<?php echo $otello; ?>img/g-spb-640.jpg 640w, <?php echo $otello; ?>img/g-spb-1248.jpg 1248w" sizes="(max-width: 1023px) 100vw, 62vw" alt="Дворцовая набережная Невы и разведённый мост светлым вечером" data-source="generated" hidden>
          <img class="frame__img" loading="lazy" data-peek-for="sochi" src="<?php echo $otello; ?>img/g-sochi-1248.jpg" srcset="<?php echo $otello; ?>img/g-sochi-640.jpg 640w, <?php echo $otello; ?>img/g-sochi-1248.jpg 1248w" sizes="(max-width: 1023px) 100vw, 62vw" alt="Курорт в Красной Поляне: шале среди зелёных склонов и снежные вершины" data-source="generated" hidden>
          <img class="frame__img" loading="lazy" data-peek-for="kzn" src="<?php echo $otello; ?>img/g-kzn-1248.jpg" srcset="<?php echo $otello; ?>img/g-kzn-640.jpg 640w, <?php echo $otello; ?>img/g-kzn-1248.jpg 1248w" sizes="(max-width: 1023px) 100vw, 62vw" alt="Казанский кремль и мечеть Кул-Шариф в сумерках" data-source="generated" hidden>
          <img class="frame__img" loading="lazy" data-peek-for="ekb" src="<?php echo $otello; ?>img/g-ekb-1248.jpg" srcset="<?php echo $otello; ?>img/g-ekb-640.jpg 640w, <?php echo $otello; ?>img/g-ekb-1248.jpg 1248w" sizes="(max-width: 1023px) 100vw, 62vw" alt="Набережная Городского пруда и каменная плотина в Екатеринбурге" data-source="generated" hidden>
        </div>
      </div>
    </div>
  </section>

  <section class="section ground-surface" id="promo" aria-labelledby="promo-h">
    <div class="wrap">
      <div class="grid grid--top fill">
        <div class="span-5 side-col">
          <h2 id="promo-h">Сколько вы сэкономите</h2>
          <p>15&nbsp;% на первую бронь на Отелло, не больше 2&nbsp;500&nbsp;₽. Бонусы СберСпасибо принимаются, код действует до 31.12.2026.</p>
          <p class="promo-code" aria-label="Промокод S P A T P M">SPATPM</p>
          <div class="btn-row">
            <button class="btn btn--primary copy-code" type="button" data-code="SPATPM"><span class="copy-code__label">Скопировать код</span></button>
            <a class="link" href="https://otello.tpk.lv/eCpwivRb?erid=2VtzqvYDHMf" rel="sponsored noopener" target="_blank">Выбрать номер на Отелло<span class="sr-only"> (откроется в новой вкладке)</span></a>
          </div>
          <div class="frame frame--photo side-photo"><img class="frame__img" src="<?php echo $otello; ?>img/g-promo-1184.jpg" srcset="<?php echo $otello; ?>img/g-promo-640.jpg 640w, <?php echo $otello; ?>img/g-promo-1184.jpg 1184w" sizes="(max-width: 1023px) 100vw, 40vw" alt="Стойка регистрации гостиницы: звонок, ключ-карта и телефон на деревянной стойке" loading="lazy" style="--pos: 50% 60%" data-source="generated"></div>
        </div>
        <form class="calc span-6 start-7" id="calc" aria-label="Расчёт скидки по промокоду SPATPM">
          <label for="calc-sum">Стоимость проживания, ₽</label>
          <input id="calc-sum" type="number" inputmode="numeric" min="0" step="500" value="15000">
          <label for="calc-range" class="calc__hint">Или сдвиньте ползунок: от 2&nbsp;000 до 40&nbsp;000&nbsp;₽</label>
          <input id="calc-range" type="range" min="2000" max="40000" step="500" value="15000">
          <dl class="calc__out" aria-live="polite">
            <div><dt>Скидка 15&nbsp;%</dt><dd id="calc-off">2&nbsp;250&nbsp;₽</dd></div>
            <div><dt>К оплате</dt><dd id="calc-total">12&nbsp;750&nbsp;₽</dd></div>
          </dl>
          <p class="calc__note" id="calc-note">Предел 2&nbsp;500&nbsp;₽ наступает при брони от 16&nbsp;667&nbsp;₽.</p>
        </form>
      </div>
    </div>
  </section>

  <section class="section" id="hotels" aria-labelledby="hotels-h" style="--hm: 2">
    <div class="wrap">
      <div class="grid grid--top fill">
        <div class="span-4 side-col">
          <h2 id="hotels-h">Размещение для гостиниц</h2>
          <p>Первые 100 гостиниц, подключённые до 31.12.2026, получают прямое бронирование бесплатно и навсегда.</p>
          <div class="frame frame--photo side-photo"><img class="frame__img" src="<?php echo $otello; ?>img/g-hotels-864.jpg" srcset="<?php echo $otello; ?>img/g-hotels-640.jpg 640w, <?php echo $otello; ?>img/g-hotels-864.jpg 864w" sizes="(max-width: 639px) 100vw, 34vw" alt="Хозяйка небольшой гостиницы за стойкой регистрации в уютном холле" loading="lazy" style="--pos: 50% 35%" data-source="generated"></div>
        </div>
        <article class="card card--plan span-4 start-5">
          <h3>Базовая карточка</h3>
          <p class="price"><span class="t-stat">0&nbsp;₽</span><span>навсегда</span></p>
          <a class="btn btn--secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>add-hotel/">Добавить гостиницу</a>
          <ul class="checks">
            <li>Карточка в каталоге города</li>
            <li>Описание, адрес и контакты</li>
            <li>Индексация в поиске</li>
            <li>Публикация за 24 часа</li>
          </ul>
        </article>
        <article class="card card--plan is-featured span-4 start-9">
          <h3>С прямым бронированием</h3>
          <p class="price"><span class="t-stat">0&nbsp;₽</span><span>навсегда для первых 100 гостиниц, подключённых до 31.12.2026</span></p>
          <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>add-hotel/">Подключить бронирование</a>
          <ul class="checks">
            <li>Ссылка на официальный сайт</li>
            <li>Кнопка прямого бронирования</li>
            <li>Приоритет в списке города</li>
            <li>Витрина номеров и статистика просмотров</li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <section class="section" id="faq" aria-labelledby="faq-h" style="--hm: 2">
    <div class="wrap">
      <div class="grid grid--top fill">
        <div class="span-5 side-col">
          <h2 id="faq-h">Вопросы о промокодах</h2>
          <p>Промокод не сработал или ссылка ведёт не туда? Напишите, проверим.</p>
          <a class="link" href="<?php echo esc_url( home_url( '/' ) ); ?>kontakty/">Написать в поддержку</a>
          <div class="frame frame--photo side-photo"><img class="frame__img" src="<?php echo $otello; ?>img/g-faq-864.jpg" srcset="<?php echo $otello; ?>img/g-faq-640.jpg 640w, <?php echo $otello; ?>img/g-faq-864.jpg 864w" sizes="(max-width: 639px) 100vw, 40vw" alt="Путешественница на кровати в номере проверяет бронь в телефоне, рядом открытый чемодан" loading="lazy" style="--pos: 50% 40%" data-source="generated"></div>
        </div>
        <div class="faq span-6 start-7">
          <div class="faq__item"><h3>Где взять промокод для гостиницы?</h3><p>Код SPATPM действует на первую бронь на Отелло в любой гостинице каталога. Если у гостиницы есть своя акция, она указана на её карточке со скидкой, пределом и сроком.</p></div>
          <div class="faq__item"><h3>Куда вводить промокод?</h3><p>На Отелло, в поле промокода при оформлении брони. Цена пересчитается до оплаты.</p></div>
          <div class="faq__item"><h3>Скидка не появилась. Что проверить?</h3><p>SPATPM действует только на первую бронь на Отелло и не на всех тарифах. Код применяется на шаге оплаты; вводите его латиницей.</p></div>
          <div class="faq__item"><h3>Можно ли платить бонусами СберСпасибо?</h3><p>Да, по большинству акций бонусами можно оплатить до 99&nbsp;% брони.</p></div>
          <div class="faq__item"><h3>Вы бронируете номера?</h3><p>Нет. Каталог не турагентство и не система бронирования: бронь и оплата проходят на Отелло или у гостиницы.</p></div>
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="footer closing footer--dark ground-inverse" id="contact" aria-labelledby="close-h">
  <div class="wrap">
    <div class="closing__cta close--type">
      <div class="section-head">
        <h2 id="close-h">Промокод для вашей поездки</h2>
        <p>SPATPM: 15&nbsp;% на первое бронирование на Отелло, не больше 2&nbsp;500&nbsp;₽, до 31 декабря 2026.</p>
      </div>
      <div class="btn-row">
        <button class="btn btn--primary copy-code" type="button" data-code="SPATPM"><span class="copy-code__label">Скопировать SPATPM</span></button>
        <a class="link" href="#search">Найти гостиницу по названию</a>
      </div>
      <p class="sr-only" id="copy-status" aria-live="polite"></p>
    </div>
    <div class="closing__links">
      <div class="grid">
        <div class="span-4 stack-4">
          <a class="nav__logo" href="#top">В отели — дешевле!</a>
          <p class="footer__lede">Каталог гостиниц России с промокодами Отелло.</p>
        </div>
        <div class="span-2 footer__col"><h3>Города</h3><ul><li><a href="#cities">Популярные</a></li><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>locations/">Все направления</a></li></ul></div>
        <div class="span-2 footer__col"><h3>Скидка</h3><ul><li><a href="#how">Как получить</a></li><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>uslugi/">Услуги</a></li></ul></div>
        <div class="span-2 footer__col"><h3>Отелям</h3><ul><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>add-hotel/">Добавить гостиницу</a></li><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>dlya-oteley/">Размещение</a></li></ul></div>
        <div class="span-2 footer__col"><h3>Вопросы</h3><ul><li><a href="#faq">Частые вопросы</a></li><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>kontakty/">Контакты</a></li></ul></div>
      </div>
      <div class="footer__legal">
        <span>&copy; 2026 «В отели — дешевле!». Не турагентство и не система бронирования.</span>
        <span class="ad-mark">Реклама. ООО «ДубльГИС», ИНН 5405276278, erid 2VtzqwJcFe1</span>
        <span class="credits-link">Изображения в макете созданы Google Gemini.</span>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
