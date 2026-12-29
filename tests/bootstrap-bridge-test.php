<?php
/**
 * Puente entre Bootstrap y Kadence: Bootstrap se imprime después de style.css, así que sus colores solo se corrigen
 * con reglas pegadas a su propia hoja. Ejecutable sin WordPress: php tests/bootstrap-bridge-test.php
 */
$root = dirname(__DIR__);
if (!defined('ABSPATH')) { define('ABSPATH', __DIR__); }
function bb_check($ok, $d) { if (!$ok) { fwrite(STDERR, 'FAIL: ' . $d . "\n"); exit(1); } }
$GLOBALS['styles'] = [];
$GLOBALS['inline'] = [];
$GLOBALS['hooks'] = [];
function add_action($hook, $cb, $priority = 10) { if (is_string($cb)) { $GLOBALS['hooks'][$cb] = [$hook, $priority]; } }
function add_filter() {}
function __return_true() { return true; }
function get_stylesheet_directory() { return dirname(__DIR__); }
function get_stylesheet_directory_uri() { return ''; }
function wp_register_style($h) { $GLOBALS['styles'][$h] = 'registered'; }
function wp_enqueue_style($h) { if (isset($GLOBALS['styles'][$h])) { $GLOBALS['styles'][$h] = 'enqueued'; } }
// Como en el núcleo: sin la hoja registrada devuelve false y no imprime nada.
function wp_add_inline_style($h, $css) {
    if (!isset($GLOBALS['styles'][$h])) { return false; }
    $GLOBALS['inline'][$h] = ($GLOBALS['inline'][$h] ?? '') . $css;
    return true;
}
require $root . '/inc/assets.php';

bb_check(function_exists('flacso_child_bootstrap_bridge_css'), 'existe flacso_child_bootstrap_bridge_css()');
$css = flacso_child_bootstrap_bridge_css();
bb_check(strpos($css, 'a{color:var(--global-palette1)}') !== false, 'los enlaces usan el azul institucional');
bb_check(strpos($css, '--bs-code-color:var(--global-palette4)') !== false, 'el código usa el color de texto');
bb_check(strpos($css, '--bs-body-font-family:var(--global-body-font-family)') !== false, 'el texto usa la fuente configurada en Kadence');
bb_check(strpos($css, '!important') === false && strpos($css, '#') === false, 'sin !important ni colores fijos');

[$register, $enqueue] = [$GLOBALS['hooks']['child_theme_register_bootstrap'], $GLOBALS['hooks']['child_theme_enqueue_bootstrap']];
bb_check($register[0] === $enqueue[0] && $register[1] < $enqueue[1], 'Bootstrap se registra antes de encolarse; si no, el puente no se imprime');
child_theme_register_bootstrap();
child_theme_enqueue_bootstrap();
bb_check($GLOBALS['styles']['bootstrap-css'] === 'enqueued', 'Bootstrap se encola');
bb_check(($GLOBALS['inline']['bootstrap-css'] ?? '') === $css, 'el puente se imprime pegado a bootstrap-css');

$novedades = (string) file_get_contents($root . '/assets/css/category-novedades.css');
bb_check(strpos($novedades, '--flacso-muted: var(--global-palette5);') !== false && stripos($novedades, '#64748b') === false, 'Novedades usa el color secundario de Kadence');
echo "OK puente entre Bootstrap y Kadence\n";
