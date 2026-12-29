<?php
/**
 * La página About Us está en inglés dentro de un sitio en español: su contenido declara lang="en" (WCAG 3.1.2).
 * Ejecutable sin WordPress: php tests/english-content-lang-test.php
 */
$root = dirname(__DIR__);
if (!defined('ABSPATH')) { define('ABSPATH', __DIR__); }
function el_check($ok, $d) { if (!$ok) { fwrite(STDERR, 'FAIL: ' . $d . "\n"); exit(1); } }
$GLOBALS['page'] = 'about-us'; $GLOBALS['loop'] = true; $GLOBALS['main'] = true; $GLOBALS['filters'] = [];
function add_action() {}
function add_filter($hook, $cb, $priority = 10) { if (is_string($cb)) { $GLOBALS['filters'][$hook][$cb] = $priority; } }
function is_page($slug = '') { return $GLOBALS['page'] === $slug; }
function in_the_loop() { return $GLOBALS['loop']; }
function is_main_query() { return $GLOBALS['main']; }
require $root . '/inc/kadence-compat.php';

el_check(function_exists('flacso_child_english_content_lang'), 'existe flacso_child_english_content_lang()');
$html = '<p>Hi</p>';
$wrapped = '<div class="flacso-lang-scope" lang="en"><p>Hi</p></div>';
el_check(flacso_child_english_content_lang($html) === $wrapped, 'About Us declara inglés');
el_check(flacso_child_english_content_lang('') === '', 'sin contenido no agrega un contenedor vacío');
foreach (['loop' => 'fuera del loop', 'main' => 'en consultas secundarias'] as $key => $label) {
    $GLOBALS[$key] = false;
    el_check(flacso_child_english_content_lang($html) === $html, "$label no cambia");
    $GLOBALS[$key] = true;
}
$GLOBALS['page'] = 'historia';
el_check(flacso_child_english_content_lang($html) === $html, 'las demás páginas no cambian');
el_check(($GLOBALS['filters']['the_content']['flacso_child_english_content_lang'] ?? 0) > 20, 'corre después de los demás filtros del contenido');
el_check(preg_match('/\.flacso-lang-scope\s*\{\s*display:\s*contents;?\s*\}/', (string) file_get_contents($root . '/style.css')) === 1, 'el contenedor no altera el diseño');
echo "OK idioma del contenido de About Us\n";
