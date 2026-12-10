<?php
/**
 * Дочерняя тема Astra для promokod-otello.ru: новая главная (вариант C «Бренд»).
 *
 * Тема меняет только главную страницу (шаблон front-page.php). Все остальные
 * страницы, записи гостиниц и города выводит Astra, как раньше.
 */
defined( 'ABSPATH' ) || exit;

define( 'OTELLO_HOME_VERSION', '1.0.0' );

/** Главная страница сайта: на ней работает новый шаблон. */
function otello_is_home() {
	return is_front_page() && ! is_paged();
}

/** Стили и скрипты дочерней темы: только на главной. */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! otello_is_home() ) {
		return;
	}
	$u = get_stylesheet_directory_uri() . '/otello/';
	$v = OTELLO_HOME_VERSION;

	wp_enqueue_style( 'otello-font', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400..700&display=swap', array(), null );

	// Порядок важен: дизайн-система, палитра, поиск плагина, стили страницы.
	$styles = array(
		'otello-system'  => 'assets/system.css',
		'otello-cards'   => 'assets/ui/cards.css',
		'otello-motion'  => 'assets/motion/motion.css',
		'otello-layout'  => 'assets/layout/layout.css',
		'otello-icon'    => 'assets/icons/icon.css',
		'otello-palette' => 'palette.css',
		'otello-search'  => 'otello-search.css',
		'otello-page'    => 'otello.css',
	);
	$prev = 'otello-font';
	foreach ( $styles as $handle => $path ) {
		wp_enqueue_style( $handle, $u . $path, array( $prev ), $v );
		$prev = $handle;
	}

	// Кнопки «Скопировать» и калькулятор скидки.
	wp_enqueue_script( 'otello-home', $u . 'otello-home.js', array(), $v, true );

	// Дизайн-система: ES-модули (меню, появление блоков, смена фото городов).
	foreach ( otello_modules() as $handle => $path ) {
		if ( function_exists( 'wp_enqueue_script_module' ) ) {
			wp_enqueue_script_module( $handle, $u . $path, array(), $v );
		} else {
			wp_enqueue_script( $handle, $u . $path, array(), $v, true );
		}
	}
}, 20 );

function otello_modules() {
	return array(
		'otello-system-js' => 'assets/system.js',
		'otello-motion-js' => 'assets/motion/motion.js',
		'otello-layout-js' => 'assets/layout/layout.js',
	);
}

/** WordPress до 6.5: те же файлы как обычные скрипты, но с type="module". */
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( array_key_exists( $handle, otello_modules() ) && false === strpos( $tag, 'type="module"' ) ) {
		$tag = str_replace( '<script ', '<script type="module" ', $tag );
	}
	return $tag;
}, 10, 2 );

/**
 * Стили Astra и блоков на главной не нужны: шаблон свой от шапки до подвала.
 * Чтобы оставить их, добавьте: add_filter( 'otello_home_dequeue_theme_styles', '__return_false' );
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! otello_is_home() || ! apply_filters( 'otello_home_dequeue_theme_styles', true ) ) {
		return;
	}
	foreach ( array( 'astra-theme-css', 'astra-addon-css', 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}, 100 );

/** Классы появления блоков: ставятся до отрисовки, чтобы не было мигания. */
add_action( 'wp_head', function () {
	if ( ! otello_is_home() ) {
		return;
	}
	echo "<script>document.documentElement.classList.add('m-enter','mo-js');setTimeout(function(){document.documentElement.classList.add('m-enter-done')},700);setTimeout(function(){document.documentElement.classList.add('mo-safe')},2500)</script>\n";
}, 1 );

/** Предварительное соединение со шрифтами Google. */
add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type && otello_is_home() ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/** Значок сайта, если в «Настройки → Общие» он не задан. */
add_action( 'wp_head', function () {
	if ( otello_is_home() && ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_stylesheet_directory_uri() . '/otello/favicon.svg' ) );
	}
}, 5 );

/** Картинка для соцсетей, если Rank Math не активен (с ним задайте её в настройках главной). */
add_action( 'wp_head', function () {
	if ( otello_is_home() && ! defined( 'RANK_MATH_VERSION' ) ) {
		$img = esc_url( get_stylesheet_directory_uri() . '/otello/share.jpg' );
		echo '<meta property="og:image" content="' . $img . '">' . "\n";
		echo '<meta property="og:image:width" content="1200">' . "\n" . '<meta property="og:image:height" content="630">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}
}, 6 );
