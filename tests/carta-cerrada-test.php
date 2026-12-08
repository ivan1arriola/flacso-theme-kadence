<?php
/** Sin preinscripción abierta, la carta es solo un aviso: sin secciones ni precios. */
declare(strict_types=1);

define('ABSPATH', dirname(__DIR__) . '/');

function wp_enqueue_style(...$a): void {}
function wp_style_is(...$a): bool { return true; }
function get_stylesheet_directory_uri(): string { return ''; }
function flacso_child_asset_version(string $path): string { return '1'; }
function flacso_child_main_tag(): string { return 'main'; }
function esc_html($t): string { return htmlspecialchars((string) $t); }
function esc_attr($t): string { return esc_html($t); }
function esc_html_e(string $t): void { echo esc_html($t); }
function get_template_part(string $slug): void { $GLOBALS['parts'][] = $slug; }
function flacso_theme_get_carta_view(array $context): array {
    return ['titulo' => 'Maestría de prueba', 'inscripciones_abiertas' => false];
}

$GLOBALS['parts'] = [];
$args = ['context' => ['title' => 'Maestría de prueba']];
ob_start();
include dirname(__DIR__) . '/template-parts/oferta/carta.php';
$html = (string) ob_get_clean();

if (strpos($html, 'Las preinscripciones no están abiertas por el momento.') === false
    || strpos($html, 'Maestría de prueba') === false
    || $GLOBALS['parts'] !== []) {
    fwrite(STDERR, "FAIL carta cerrada: debe mostrar solo el aviso\n");
    exit(1);
}
echo "OK carta cerrada\n";
