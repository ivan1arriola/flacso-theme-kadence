<?php
/**
 * Carta · Información práctica: muestra los ítems del plugin y no rompe sin él.
 * Ejecutable sin WordPress: php tests/carta-info-practica-test.php
 */
define('ABSPATH', __DIR__ . '/../');

function esc_attr($s) { return htmlspecialchars((string) $s, ENT_QUOTES); }
function esc_attr_e($s, $d = '') { echo esc_attr($s); }
function esc_html_e($s, $d = '') { echo esc_attr($s); }
function wp_kses_post($s) { return (string) $s; }

function carta_practica_assert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}
function carta_practica_render(array $items): string {
    $args = ['carta' => ['info_practica' => $items]];
    ob_start();
    require __DIR__ . '/../template-parts/carta/practica.php';
    return (string) ob_get_clean();
}

$html = carta_practica_render([
    ['icono' => 'bi-truck', 'html' => 'Primero'],
    ['icono' => 'bi-envelope', 'html' => '<strong>Segundo</strong>'],
]);
carta_practica_assert(substr_count($html, 'class="fc-info-row"') === 2, 'una fila por ítem');
carta_practica_assert(strpos($html, 'bi bi-truck') !== false && strpos($html, '<strong>Segundo</strong>') !== false, 'muestra ícono y HTML');
carta_practica_assert(strpos($html, 'Primero') < strpos($html, 'Segundo'), 'respeta el orden recibido');

$empty = carta_practica_render([]);
carta_practica_assert(strpos($empty, 'fc-info-row') === false && strpos($empty, 'formas-de-pago/') !== false, 'sin ítems quedan los botones');

$model = (string) file_get_contents(__DIR__ . '/../inc/carta-view-model.php');
carta_practica_assert(strpos($model, "function_exists('flacso_carta_info_items')") !== false, 'un plugin anterior no rompe la carta');
carta_practica_assert(strpos($model, "flacso_carta_info_items(\$post_id, ['{anio}' => \$anio])") !== false, 'el modelo pide los ítems de la oferta con su año');

echo "OK carta información práctica\n";
