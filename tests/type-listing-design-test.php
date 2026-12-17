<?php
/** Regression: every academic type listing uses the /formacion card language. */
declare(strict_types=1);

$root = dirname(__DIR__);
$taxonomy = (string) file_get_contents($root . '/taxonomy-tipo-oferta-academica.php') . (string) file_get_contents($root . '/template-parts/components/academic-card.php'); // la tarjeta vive en el componente
$seminars = (string) file_get_contents($root . '/seminarios-listado.php');

function check_type_listing(bool $ok, string $message): void {
    if (!$ok) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

foreach (['flacso-formacion-card', 'flacso-formacion-card__media', 'flacso-formacion-card__title', 'flacso-formacion-card__footer'] as $class) {
    check_type_listing(strpos($taxonomy, $class) !== false, "ofertas: {$class}");
}
check_type_listing(strpos($taxonomy, 'assets/css/formacion-page.css') !== false, 'ofertas cargan estilo compartido');
check_type_listing(strpos($seminars, 'template-parts/components/academic-card') !== false && strpos($seminars, 'flacso-formacion-card__') === false, 'seminarios usan la misma tarjeta, sin repetir su marcado');
$assets = (string) file_get_contents($root . '/inc/assets.php');
check_type_listing(preg_match("/'page-formacion.php', 'taxonomy-tipo-oferta-academica.php', 'archive-seminario.php'[^\n]*\n\s*\\\$components\[\] = 'academic-card'/", str_replace("\r", '', $assets)) === 1, 'los tres listados cargan estilo compartido');
check_type_listing(strpos($seminars, 'data-seminar-card') !== false, 'búsqueda de seminarios conservada');
check_type_listing(strpos($seminars, 'data-month-group') !== false, 'filtros por mes conservados');

echo "Listados por tipo: tarjetas del catálogo compartidas.\n";
