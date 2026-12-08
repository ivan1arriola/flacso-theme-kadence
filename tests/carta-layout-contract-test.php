<?php
/** Contrato de la estructura de la carta y de la tarjeta móvil de aranceles. */
declare(strict_types=1);

$root = dirname(__DIR__);
require_once __DIR__ . '/helpers/carta-source.php';

function carta_layout_assert(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$template = (string) file_get_contents($root . '/template-parts/oferta/carta.php');
$secciones = [
    "('hero')", "('info-extra')", "('planificacion')", "('costos')",
    "('convenios')", "('practica')", "('requisitos')", "('titulacion')",
    "'template-parts/oferta/equipo'", "('contenido')", "('confianza')", "('contacto')", "('flotante')",
];
$anterior = -1;
foreach ($secciones as $seccion) {
    $actual = strpos($template, $seccion);
    carta_layout_assert($actual !== false && $actual > $anterior, "orden de la sección {$seccion}");
    $anterior = $actual;
}
$source = flacso_carta_template_source($root);
foreach (['fc_audience_summary', 'flacso_mensaje_bienvenida', "('cierre')", "('indice')", 'Ver información completa'] as $retirado) {
    carta_layout_assert(strpos($source, $retirado) === false, "se retiró {$retirado}");
}
carta_layout_assert(strpos($source, 'Ver la propuesta completa') !== false, 'el enlace público queda en el panel');
carta_layout_assert(strpos($source, 'data-flacso-preinscription-cta="1"') !== false, 'se conserva el atributo de medición');
carta_layout_assert(count(glob($root . '/assets/css/single-carta*.css') ?: []) === 1, 'la carta carga una hoja de estilos propia');
carta_layout_assert(strpos($source, 'flacso_convenios_beneficio') !== false, 'el carrusel usa el beneficio real');

define('ABSPATH', $root);
require $root . '/inc/carta-view-model.php';
$hoy = '2026-12-31';
$rows = flacso_theme_carta_precio_filas([
    ['vigente_desde' => '2026-12-01', 'vigente_hasta' => '2026-12-30'],
    ['vigente_desde' => $hoy, 'vigente_hasta' => $hoy],
    ['vigente_desde' => '2027-01-01', 'destacada' => true],
    ['vigente_hasta' => $hoy],
    ['destacada' => true],
], $hoy);
carta_layout_assert(array_column($rows, 'carta_vigente') === [false, true, false, true, false], 'límites de vigencia inclusivos en cada fila');
carta_layout_assert(array_column($rows, 'carta_destacada') === [false, true, false, true, false], 'una tabla con fechas resuelve el destaque por vigencia');
$legacy = flacso_theme_carta_precio_filas([['destacada' => true], ['vigente_desde' => '', 'vigente_hasta' => ''], ['highlight' => true]], $hoy);
carta_layout_assert(array_column($legacy, 'carta_vigente') === [false, false, false], 'una tabla sin fechas no muestra etiquetas Vigente');
carta_layout_assert(array_column($legacy, 'carta_destacada') === [true, false, true], 'una tabla sin fechas conserva sus destacados');

echo "OK carta layout y vigencia\n";
