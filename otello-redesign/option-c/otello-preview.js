/* ПРЕДПРОСМОТР. В WordPress этот файл НЕ подключается.
   Плагин сайта сам выводит window.promokodHomePromoSearch (ajaxUrl и nonce) и скрипт поиска.
   Здесь — заглушка ответа admin-ajax.php (action=promokod_home_promo_search) на четырёх гостиницах
   из каталога, чтобы поиск можно было проверить без сервера. Формат ответа повторяет настоящий. */
(function () {
  'use strict';
  var HOTELS = [
    { title: 'Гостиница Славянка, Челябинск', url: 'https://promokod-otello.ru/hotels/gostinica-slavyanka-chelyabinsk/' },
    { title: 'Гостиница ShelestoFF, Кострома', url: 'https://promokod-otello.ru/hotels/gostinica-shelestoff-kostroma/' },
    { title: 'Апарт-отель 4★ в Измайлово Тета', url: 'https://promokod-otello.ru/hotels/apart-otel-4%e2%98%85-v-izmajlovo-teta/' },
    { title: 'Отель Грин Флоу, Красная Поляна, Сочи', url: 'https://promokod-otello.ru/hotels/grin-flou-krasnaya-polyana-sochi/' }
  ];
  var OTELLO = 'https://otello.tpk.lv/eCpwivRb?erid=2VtzqvYDHMf';
  window.promokodHomePromoSearch = window.promokodHomePromoSearch || { ajaxUrl: '/wp-admin/admin-ajax.php', nonce: 'preview' };
  var realFetch = window.fetch.bind(window);
  window.fetch = function (input, init) {
    var url = typeof input === 'string' ? input : (input && input.url) || '';
    if (url.indexOf('admin-ajax.php') === -1) return realFetch(input, init);
    var params = new URLSearchParams((init && init.body) || '');
    var q = (params.get('query') || '').trim();
    var needle = q.toLowerCase().replace(/ё/g, 'е');
    var hit = HOTELS.filter(function (h) { return h.title.toLowerCase().replace(/ё/g, 'е').indexOf(needle) !== -1; })[0];
    var data = hit
      ? { type: 'found', title: hit.title, url: hit.url, promo_code: 'SPATPM', otello_url: OTELLO }
      : { type: 'not_found', query: q, add_hotel_url: 'https://promokod-otello.ru/add-hotel/' };
    return new Promise(function (resolve) {
      setTimeout(function () {
        resolve(new Response(JSON.stringify({ success: true, data: data }), { headers: { 'Content-Type': 'application/json' } }));
      }, 220);
    });
  };
})();

/* Метка «макет»: показывается только в предпросмотре, вместе с этим файлом. */
(function () {
  function badge() {
    var b = document.createElement('div');
    b.textContent = 'Макет для согласования · поиск на тестовых данных';
    b.setAttribute('role', 'note');
    b.style.cssText = 'position:fixed;left:12px;bottom:12px;z-index:9999;padding:6px 10px;border-radius:6px;' +
      'background:#222;color:#fff;font:500 12px/1.3 system-ui,sans-serif;pointer-events:none;max-width:calc(100vw - 24px)';
    (document.querySelector('.footer__legal') || document.body).appendChild(b);
  }
  if (document.body) badge(); else document.addEventListener('DOMContentLoaded', badge);
})();
