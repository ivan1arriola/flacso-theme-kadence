<?php
/** Anuncio de la cohorte: aparece antes del calendario si todavía está vigente. */

define('ABSPATH', __DIR__ . '/../');

function esc_attr_e($s, $d = '') { echo htmlspecialchars((string) $s); }
function wp_strip_all_tags($s) { return trim(strip_tags((string) $s)); }
function wp_kses_post($s) { return (string) $s; }
function wpautop($s) { return (string) $s; }

function carta_extra_assert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$root = dirname(__DIR__);

$render = static function (string $text) use ($root): string {
    $args = ['carta' => ['info_extra' => $text]];
    ob_start();
    include $root . '/template-parts/carta/info-extra.php';
    return trim((string) ob_get_clean());
};

carta_extra_assert($render('') === '', 'sin información extra no se muestra nada');
carta_extra_assert($render('<p> </p>') === '', 'un texto sin contenido visible no se muestra');
$html = $render('<h3>Becas</h3><p>Hasta <strong>80%</strong></p>');
carta_extra_assert(strpos($html, 'fc-extra-info') !== false && strpos($html, '<strong>80%</strong>') !== false, 'se muestra con su formato');

$content = (string) file_get_contents($root . '/template-parts/oferta/carta.php');
$part = strpos($content, "$" . "carta_parte('info-extra')");
$calendar = strpos($content, "$" . "carta_parte('planificacion')");
carta_extra_assert($part !== false && $calendar !== false && $part < $calendar, 'abre el cuerpo antes del calendario');
carta_extra_assert(substr_count($content, "$" . "carta_parte('info-extra')") === 1, 'el anuncio aparece una sola vez');

$model = (string) file_get_contents($root . '/inc/academic-public-model.php');
carta_extra_assert(strpos($model, '"carta_info_extra_html"  => (string) ($current_cohort["carta_info_extra_html"] ?? "")') !== false, 'la cohorte vigente aporta la información extra a la instancia');
carta_extra_assert(strpos($model, '"carta_info_extra_hasta" => (string) ($current_cohort["carta_info_extra_hasta"] ?? "")') !== false, 'la cohorte aporta el vencimiento opcional');
carta_extra_assert(strpos($model, 'carta_presentacion_html') === false, 'la oferta ya no aporta este campo');
$view = (string) file_get_contents($root . '/inc/carta-view-model.php');
carta_extra_assert(strpos($view, "'info_extra' => \$info_extra_hasta === '' || \$hoy <= \$info_extra_hasta") !== false, 'el modelo comprueba el vencimiento inclusivo');

echo "OK carta info extra\n";
