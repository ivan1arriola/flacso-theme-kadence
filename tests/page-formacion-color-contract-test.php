<?php
/** Regression: /formacion/ must use each offer's configured palette safely. */
declare(strict_types=1);

$root = dirname(__DIR__);
$template = file_get_contents($root . '/formacion-page.php');
$card = file_get_contents($root . '/template-parts/components/academic-card.php'); // la tarjeta vive en el componente compartido
$cards = file_get_contents($root . '/inc/academic-cards.php'); // traduce el View Model a la tarjeta
$styles = file_get_contents($root . '/assets/css/components/academic-card.css');

function check_formacion_color(bool $ok, string $message): void {
    if (!$ok) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

check_formacion_color(strpos($cards, "['color_principal']") !== false, 'color principal del View Model');
check_formacion_color(strpos($cards, "['colores_presentacion']['principal']") !== false, 'respaldo de metadatos de la oferta');
check_formacion_color(strpos($cards, "preg_match( '/^#[0-9a-f]{6}$/',") !== false, 'validacion de hexadecimal completo');
check_formacion_color(strpos($card, 'esc_attr( $accent )') !== false, 'CSS variable escapada al imprimir');
check_formacion_color(strpos($card, 'flacso-formacion-card--accented') !== false && strpos($cards, "'accent' ") !== false, 'acento independiente por tarjeta');
check_formacion_color(strpos($template, 'flacso-formacion-group__palette') === false && strpos($template, 'flacso-formacion-hero__palette') === false, 'el acento se limita a la tarjeta de cada oferta');
check_formacion_color(substr_count($template, 'accent') === 0, 'seminarios sin falso color institucional de oferta');
check_formacion_color(strpos($styles, 'text-decoration-color: var(--offer-accent, var(--global-palette1))') !== false, 'CSS toma el color de cada oferta');
check_formacion_color(strpos($styles, '.flacso-formacion-card:focus-visible') !== false, 'foco accesible');
check_formacion_color(strpos($styles, 'grid-template-columns: minmax(0, 1fr);') !== false, 'rejilla móvil sin desborde');
check_formacion_color(strpos($styles, 'prefers-reduced-motion: reduce') !== false, 'respeto por movimiento reducido');

check_formacion_color(strpos($template, "'modifier' => 'light'") !== false && strpos($template, 'template-parts/components/page-header') !== false, 'cabecera clara compartida');
check_formacion_color(strpos($template, 'flacso-filter__count') !== false, 'navegación con cantidad de propuestas');
check_formacion_color(strpos($template, 'flacso-formacion-group__description') !== false, 'descripción académica por grupo');
check_formacion_color(strpos($cards, '(float) $value <= 0') !== false, 'no presenta horas en cero');
check_formacion_color(strpos($styles, 'aspect-ratio: 4 / 5;') !== false, 'imágenes académicas 4:5');
check_formacion_color(strpos($styles, 'object-fit: cover;') !== false, 'imágenes llenan marco 4:5 con recorte');
check_formacion_color(strpos($styles, 'object-fit: contain;') === false, 'ninguna regla de contención deja márgenes vacíos');
check_formacion_color(strpos($styles, 'repeat(2, minmax(0, 1fr))') !== false, 'mosaico en escritorio');
check_formacion_color(strpos($styles, 'grid-template-columns: minmax(0, min(40%, 230px)) minmax(0, 1fr)') !== false, 'tarjetas móviles con imagen y texto');

check_formacion_color(strpos(file_get_contents($root . '/page-formacion.php'), "require get_stylesheet_directory() . '/formacion-page.php';") !== false, 'entrada WordPress y plugin delega a la plantilla única');
$assets = file_get_contents($root . '/inc/assets.php');
check_formacion_color(strpos($assets, "'page-formacion.php'                  => 'formacion-page'") !== false, 'se carga el CSS nuevo para la ruta virtual');
check_formacion_color(strpos($assets, 'if ( \'formacion\' === $request_path )') !== false, 'detección incondicional de la ruta virtual');

echo "Formación: archivos centralizados, imágenes 4:5 con cover, acentos dinámicos y mobile verificados.\n";
