/* «В отели — дешевле!»: кнопки «Скопировать» и калькулятор скидки на главной. */
/* кнопки «Скопировать» у промокода */
(() => {
  const status = document.getElementById('copy-status');
  const fallback = code => { const t = document.createElement('textarea'); t.value = code; t.setAttribute('readonly', ''); t.style.position = 'fixed'; t.style.opacity = '0';
    document.body.appendChild(t); t.select(); let ok = false; try { ok = document.execCommand('copy'); } catch (e) {} t.remove(); return ok; };
  document.querySelectorAll('.copy-code').forEach(btn => {
    const label = btn.querySelector('.copy-code__label'), text = label.textContent;
    btn.addEventListener('click', async () => {
      const code = btn.dataset.code; let ok = false;
      try { await navigator.clipboard.writeText(code); ok = true; } catch (e) { ok = fallback(code); }
      label.textContent = ok ? 'Скопировано' : code; btn.classList.toggle('is-copied', ok);
      status.textContent = ok ? 'Промокод ' + code + ' скопирован' : 'Не удалось скопировать, код: ' + code;
      clearTimeout(btn._t); btn._t = setTimeout(() => { label.textContent = text; btn.classList.remove('is-copied'); }, 2400);
    });
  });
})();

/* расчёт скидки SPATPM: 15 %, не больше 2 500 ₽ */
(() => {
  const sum = document.getElementById('calc-sum'), range = document.getElementById('calc-range');
  const off = document.getElementById('calc-off'), total = document.getElementById('calc-total'), note = document.getElementById('calc-note');
  if (!sum) return;
  const rub = n => Math.floor(n).toLocaleString('ru-RU').replace(/\s/g, ' ') + ' ₽';
  const run = v => {
    const s = Number(v);
    if (v === '' || !Number.isFinite(s) || s <= 0) return;  /* пустое поле: оставить прошлый расчёт */
    const d = Math.min(Math.floor(s * 0.15), 2500);
    off.textContent = rub(d); total.textContent = rub(s - d);
    note.textContent = d >= 2500 ? 'Скидка упёрлась в предел 2 500 ₽.' : 'Предел 2 500 ₽ наступает при брони от 16 667 ₽.';
  };
  sum.addEventListener('input', () => { if (Number(sum.value) > 0) range.value = sum.value; run(sum.value); });
  range.addEventListener('input', () => { sum.value = range.value; run(range.value); });
  document.getElementById('calc').addEventListener('submit', e => e.preventDefault());
})();
