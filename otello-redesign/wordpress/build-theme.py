#!/usr/bin/env python3
"""Собирает дочернюю тему Astra «astra-child-otello» из макета option-c.

Запуск из папки otello-redesign:  python3 wordpress/build-theme.py
Тема пересобирается целиком из option-c/index.html, поэтому правки вносите в макет,
а не в front-page.php, и затем запускайте сборку заново.
"""
import pathlib, re, shutil

ROOT = pathlib.Path(__file__).resolve().parent.parent
SRC = ROOT / 'option-c'
OUT = ROOT / 'wordpress' / 'astra-child-otello'
TPL = ROOT / 'wordpress' / 'theme-src'

html = (SRC / 'index.html').read_text(encoding='utf-8')

# палитра из <style> в <head>: уходит в wp_add_inline_style
palette = re.search(r'<style>\s*(:root \{.*?\})\s*</style>', html, re.S).group(1)

# всё содержимое <body>
body = re.search(r'<body>\n(.*)</body>', html, re.S).group(1)
body = re.sub(r'<!-- type: service.*?-->\n', '', body, flags=re.S)
# встроенные скрипты (копирование кода, калькулятор) переезжают в otello-home.js
scripts = re.findall(r'<script>\n(.*?)</script>\n', body, re.S)
body = re.sub(r'<script>\n.*?</script>\n', '', body, flags=re.S)
body = re.sub(r'<script type="module" src="[^"]+"></script>\n', '', body)
assert '<script' not in body, 'в разметке остался скрипт'

# пути к картинкам → папка темы; ссылки на сайт → home_url()
def fix_attr(m):
    return m.group(1) + '="' + re.sub(r'(^|[\s,])img/', r'\1<?php echo $otello; ?>img/', m.group(2)) + '"'
body = re.sub(r'\b(src|srcset)="([^"]*)"', fix_attr, body)
body = body.replace('https://promokod-otello.ru/', "<?php echo esc_url( home_url( '/' ) ); ?>")
assert 'promokod-otello.ru' not in body

html_attrs = re.search(r'<html lang="ru" ([^>]*)>', html).group(1)

front = f'''<?php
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
<html <?php language_attributes(); ?> {html_attrs}>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#f5f7f3">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'otello-home' ); ?>>
<?php wp_body_open(); ?>
{body}<?php wp_footer(); ?>
</body>
</html>
'''

if OUT.exists():
    shutil.rmtree(OUT)
(OUT / 'otello').mkdir(parents=True)
for name in ('assets', 'img'):
    shutil.copytree(SRC / name, OUT / 'otello' / name)
for name in ('otello.css', 'otello-search.css', 'favicon.svg', 'share.jpg'):
    shutil.copy2(SRC / name, OUT / 'otello' / name)
(OUT / 'otello' / 'otello-home.js').write_text(
    '/* «В отели — дешевле!»: кнопки «Скопировать» и калькулятор скидки на главной. */\n' + '\n'.join(scripts), encoding='utf-8')
(OUT / 'otello' / 'palette.css').write_text(palette + '\n', encoding='utf-8')
(OUT / 'front-page.php').write_text(front, encoding='utf-8')
for f in TPL.iterdir():
    shutil.copy2(f, OUT / f.name)
print('ok:', OUT)
