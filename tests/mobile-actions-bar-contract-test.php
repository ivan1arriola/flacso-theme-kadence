<?php
/**
 * La barra fija inferior de la ficha de oferta en móvil ("Más Información" y "Preinscribirme") es la acción
 * principal de la página: debe separarse del contenido que pasa por debajo y tener botones grandes y legibles.
 * Verificación de comportamiento real: barra-acciones.mjs (Playwright, 412 y 360 px).
 * Ejecutable sin WordPress: php tests/mobile-actions-bar-contract-test.php
 */
$root = dirname(__DIR__);

function bar_check($ok, $description) {
    if (!$ok) { fwrite(STDERR, "FAIL: " . $description . "\n"); exit(1); }
}

$css = str_replace("\r\n", "\n", (string) file_get_contents($root . '/oferta-academica/style.css'));

function bar_rule(string $css, string $selector): string {
    return preg_match('/' . preg_quote($selector, '/') . '\s*\{([^}]*)\}/', $css, $m) ? $m[1] : '';
}

$bar = bar_rule($css, '.flacso-oferta-responsive.flacso-mobile-sheet-ready .flacso-mobile-actions');
bar_check($bar !== '', 'existe la regla de la barra fija');
bar_check(preg_match('/border-top:\s*[3-9]px solid var\(--flacso-color-cta-border\)/', $bar) === 1, 'el borde superior usa el color institucional de Kadence');
bar_check(preg_match('/background:\s*var\(--global-palette9\)\s*;/', $bar) === 1, 'el fondo sólido usa palette9');
bar_check(strpos($bar, 'color-mix(in srgb, var(--flacso-color-cta-border)') !== false, 'la sombra deriva del color institucional configurado');
bar_check(strpos($bar, 'backdrop-filter') === false, 'no usa desenfoque de fondo (la barra no se confunde con el contenido)');
bar_check(preg_match('/box-shadow:\s*0 -(1[2-9]|[2-9]\d)px/', $bar) === 1, 'la sombra superior es marcada');
bar_check(preg_match('/align-items:\s*stretch/', $bar) === 1, 'los dos botones tienen el mismo alto');

$botones = bar_rule($css, ".flacso-oferta-responsive .flacso-mobile-actions__info,\n    .flacso-oferta-responsive .flacso-mobile-actions__register");
bar_check(preg_match('/min-height:\s*(5[6-9]|[6-9]\d)px/', $botones) === 1, 'los botones miden al menos 56px');
bar_check(preg_match('/font-size:\s*clamp\(1rem,/', $botones) === 1, 'el texto de los botones es de al menos 1rem (16px)');
bar_check(strpos($botones, 'var(--flacso-color-cta-border)') !== false, 'el borde de ambos botones sigue la paleta Kadence');

$info = bar_rule($css, '.flacso-oferta-responsive .flacso-mobile-actions__info');
$register = bar_rule($css, '.flacso-oferta-responsive .flacso-mobile-actions__register:visited');
bar_check(strpos($info, 'var(--flacso-color-cta-info-background)') !== false && strpos($info, 'var(--flacso-color-cta-info-foreground)') !== false, 'el botón informativo usa roles configurables');
bar_check(strpos($register, 'var(--flacso-color-cta-background)') !== false && strpos($register, 'var(--flacso-color-cta-foreground)') !== false, 'Preinscribirme usa los roles configurables de CTA');
bar_check(strpos($bar, '#') === false && strpos($info, '#') === false && strpos($register, '#') === false, 'la barra móvil y sus botones no contienen colores fijos');

bar_check(preg_match('/html:has\([^{}]*flacso-mobile-sheet-ready[^{}]*\)\s*\{[^}]*scroll-padding-bottom:\s*calc\(var\(--oa-bar-height,[^}]*safe-area-inset-bottom/s', $css) === 1, 'el scroll padding del foco pertenece al viewport, sigue el alto de la barra y contempla el área segura');
bar_check(!preg_match('/\.flacso-oferta-responsive\.flacso-mobile-sheet-ready\s*\{\s*scroll-padding-bottom/s', $css), 'el scroll padding no queda limitado al componente');

// Ninguna regla para pantallas angostas debe volver a achicar el texto por debajo de 16px.
bar_check(!preg_match('/@media \(max-width: 385px\)\s*\{[^@]*?flacso-mobile-actions[^}]*font-size/s', $css), 'ningún bloque de pantallas angostas fija un tamaño de texto menor');

// L18 (H-G02/H-I02): con la barra activa, un solo llamado a preinscribirse antes del contenido y una sola etiqueta.
bar_check(preg_match('/@media \(max-width: 760px\) \{[^@]*\.flacso-oferta-responsive\.flacso-mobile-sheet-ready \.flacso-academic-hero__actions \{\s*display: none;/', $css) === 1, 'con la barra fija activa se oculta el llamado del encabezado');
$labels = '';
foreach (['/oferta-academica/page.php', '/template-parts/carta/cta.php'] as $f) {
    $labels .= (string) file_get_contents($root . $f);
}
foreach (['Preinscripción %s', 'Iniciar preinscripción', 'Formulario de Preinscripción', 'Abrir formulario de preinscripción'] as $vieja) {
    bar_check(strpos($labels, $vieja) === false, 'el llamado a preinscribirse dice «Preinscribirme», no «' . $vieja . '»');
}
// El espacio reservado sigue el alto real de la barra, y el desplazamiento al foco se define en el elemento que hace scroll.
$js = (string) file_get_contents($root . '/oferta-academica/script.js');
bar_check(strpos($js, "setProperty('--oa-bar-height'") !== false, 'script.js publica el alto real de la barra en --oa-bar-height');
bar_check(preg_match('/body:has\(\.flacso-mobile-sheet-ready\)\s*\{[^}]*padding-bottom:\s*var\(--oa-bar-height,/', $css) === 1, 'el padding inferior de body usa --oa-bar-height');
bar_check(preg_match('/html:has\(\.flacso-mobile-sheet-ready\)\s*\{[^}]*scroll-padding-bottom:\s*calc\(var\(--oa-bar-height,/', $css) === 1, 'scroll-padding-bottom está en html, que es quien hace scroll');
echo "OK barra fija inferior en móvil\n";
