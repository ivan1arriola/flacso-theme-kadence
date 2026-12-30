<?php
/**
 * Componentes compartidos: toda plantilla que los usa carga su CSS, y ninguna hoja vuelve a definir la franja, el botón,
 * el buscador, el filtro o la tarjeta de persona por su cuenta.
 * Ejecutable sin WordPress: php tests/shared-components-contract-test.php
 */
$root = dirname(__DIR__);
function sc_check($ok, $d) { if (!$ok) { fwrite(STDERR, "FAIL: " . $d . "\n"); exit(1); } }
function sc_read($p) { return str_replace("\r\n", "\n", (string) file_get_contents($p)); }

$assets = sc_read($root . '/inc/assets.php');
sc_check(preg_match('/\$component_templates = array\((.*?)\);/s', $assets, $m) === 1, 'inc/assets.php lista las plantillas con componentes');
preg_match_all("/'([\w-]+\.php)'/", $m[1], $list);
sc_check(strpos($assets, "array( 'page-header', 'controls' )") !== false, 'las dos hojas de componentes se cargan juntas');
sc_check(strpos($assets, 'equipo/agustina-gradin') === false, 'el CSS no se elige por la dirección de una página concreta');

// Vistas que se incluyen desde otra plantilla: lo que cuenta es la plantilla que las llama.
$included_by = ['formacion-page.php' => 'page-formacion.php', 'seminarios-listado.php' => 'archive-seminario.php'];
$uses = '/components\/page-header\'|flacso-page-(?:band|shell)|flacso-(?:btn|search|filter|person)\b/';
$found = 0;
foreach (glob($root . '/*.php') as $file) {
    $name = basename($file);
    if ($name === 'functions.php' || preg_match($uses, sc_read($file)) !== 1) { continue; }
    $found++;
    $template = $included_by[$name] ?? $name;
    sc_check(in_array($template, $list[1], true), $name . ' usa componentes compartidos: ' . $template . ' tiene que estar en $component_templates');
}
sc_check($found >= 11, 'la búsqueda encuentra las plantillas que usan componentes');

// Una sola implementación de cada componente.
foreach (glob($root . '/assets/css/*.css') as $file) {
    sc_check(preg_match('/(?:^|[\s,}])\.flacso-(?:page-band|page-shell|btn|search|filter|filter__item|person)\s*[{,]/m', sc_read($file)) !== 1, basename($file) . ' no redefine un componente compartido');
}
sc_check(strpos($assets, "\$components[] = 'academic-card';") !== false, 'los listados cargan la hoja de la tarjeta académica');
foreach (glob($root . '/assets/css/*.css') as $file) {
    sc_check(strpos(sc_read($file), '.flacso-formacion-card') === false && strpos(sc_read($file), '.flacso-formacion-grid') === false, basename($file) . ' no redefine la tarjeta académica');
}
$controls = sc_read($root . '/assets/css/components/controls.css');
sc_check(preg_match('/#[0-9a-fA-F]{3,8}\b|\b(?:rgba?|hsla?|oklch)\(|!important|gradient\(/', $controls) === 0, 'controls.css usa solo la paleta, sin !important ni degradados');
sc_check(preg_match('/\.flacso-filter__item\s*\{[^}]*min-height:\s*44px/', $controls) === 1, 'los filtros miden al menos 44 px de alto');
sc_check(preg_match('/\.flacso-search > input:focus-visible\s*\{[^}]*outline:\s*3px solid/', $controls) === 1, 'el buscador muestra un anillo al recibir foco');

$about = sc_read($root . '/assets/css/sobre-nosotros.css');
sc_check(preg_match('/idflacso_quienes_hero::before\s*\{[^}]*color-mix\(in srgb, var\(--global-palette3\) (\d+)%/s', $about, $o) === 1 && (int) $o[1] >= 60, 'la foto de Quiénes somos lleva una capa oscura suficiente para el texto blanco');
sc_check(preg_match('/idflacso_quienes_hero::before\s*\{[^}]*display:\s*block/s', $about) === 1, 'la capa oscura de Quiénes somos tiene display: block (el clearfix de Kadence la deja en 0 x 0)');
// Colores: paleta de Kadence en las hojas de las páginas públicas revisadas. La única excepción es --offer-accent, que llega desde PHP.
$palette_only = ['style.css', 'oferta-academica/style.css'];
foreach (['archive-docente', 'convenio', 'formacion-page', 'front-page', 'page-contacto', 'page-faq', 'publicaciones', 'seminarios-listado', 'seminarios-listado-current', 'seminarios-listado-polish', 'single-docente', 'single-seminario', 'single-post', 'site-chrome', 'sobre-nosotros', 'taxonomy-oferta', 'components/academic-card'] as $sheet) {
    $palette_only[] = 'assets/css/' . $sheet . '.css';
}
foreach ($palette_only as $sheet) {
    $rules = preg_replace('/\/\*.*?\*\//s', '', sc_read($root . '/' . $sheet));
    sc_check($rules !== '' && preg_match('/:[^;{}]*(?:#[0-9a-fA-F]{3,8}\b|\b(?:rgba?|hsla?)\()/', $rules, $bad) !== 1, $sheet . ' usa solo la paleta de Kadence: ' . trim($bad[0] ?? ''));
}
// Degradados solo como capa de lectura sobre una foto.
foreach (['oferta-academica/style.css', 'assets/css/taxonomy-oferta.css', 'assets/css/formacion-page.css', 'assets/css/seminarios-listado-polish.css', 'assets/css/site-chrome.css'] as $sheet) {
    sc_check(strpos(sc_read($root . '/' . $sheet), 'gradient(') === false, $sheet . ' no usa degradados decorativos');
}
$seminar_sheet = sc_read($root . '/assets/css/single-seminario.css');
sc_check(strpos($seminar_sheet, '!important') === false && strpos($seminar_sheet, 'gradient(') === false, 'single-seminario.css no usa !important ni degradados');
$seminar_view = sc_read($root . '/template-parts/oferta/seminario.php');
sc_check(strpos($seminar_view, "'template-parts/components/page-header'") !== false && strpos($seminar_view, '<h1') === false, 'la página del seminario usa el encabezado compartido y no imprime otro h1');
// Única excepción: el color que hereda de su posgrado (docs/sistema-de-diseno.md, decisión 2).
sc_check(preg_match('/\sstyle="/', str_replace(' style="--offer-accent: <?php echo esc_attr($academic[\'color_principal\']); ?>"', '', $seminar_view)) === 0, 'la página del seminario no usa estilos en línea');
echo "OK componentes compartidos\n";
