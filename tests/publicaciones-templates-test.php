<?php
/**
 * Catálogo y ficha de publicaciones: se renderizan las plantillas reales con dobles.
 * Ejecutable sin WordPress: php tests/publicaciones-templates-test.php
 */
define('ABSPATH', __DIR__ . '/');
$root = dirname(__DIR__);

final class FLACSO_Publicaciones { public static function meta(int $id, string $campo) { return FLACSO_Publicaciones_Catalogo::$x[$id][$campo] ?? ''; } }
final class FLACSO_Publicaciones_Catalogo {
    public static array $x = [];
    public static array $filtros = [];
    public static array $opciones = [];
    public static function filtros(): array { return self::$filtros + ['buscar' => '', 'tipo' => '', 'area' => '', 'anio' => 0, 'programa' => 0]; }
    public static function opciones(): array { return self::$opciones + ['tipo' => [], 'area' => [], 'anio' => [], 'programa' => []]; }
    public static function tarjeta(int $id): array { return (self::$x[$id]['tarjeta'] ?? []) + ['titulo' => "Obra $id", 'subtitulo' => '', 'url' => "https://x.test/publicaciones/$id/", 'firma' => '', 'anio' => 0, 'tipo' => '', 'tapa_id' => 0]; }
    public static function firma(int $id, bool $enlaces): string { return self::$x[$id]['firma'] ?? ''; }
    public static function recursos(int $id): array { return (self::$x[$id]['recursos'] ?? []) + ['principal' => null, 'otros' => []]; }
    public static function bibliografia(int $id): array { return self::$x[$id]['bibliografia'] ?? []; }
    public static function creditos(int $id): array { return (self::$x[$id]['creditos'] ?? []) + ['personas' => [], 'instituciones' => []]; }
    public static function indice(int $id): array { return self::$x[$id]['indice'] ?? []; }
    public static function vinculos(int $id): array { return self::$x[$id]['vinculos'] ?? []; }
    public static function licencia(int $id): array { return (self::$x[$id]['licencia'] ?? []) + ['texto' => '', 'url' => '', 'derechos' => '']; }
    public static function relacionadas(int $id): array { return self::$x[$id]['relacionadas'] ?? []; }
}

$cola = []; $actual = 0; $wp_query = (object) ['found_posts' => 0];
function __($t) { return $t; }
function _n($uno, $varios, $n) { return $n === 1 ? $uno : $varios; }
function esc_html($t) { return htmlspecialchars((string) $t, ENT_QUOTES); }
function esc_attr($t) { return esc_html($t); }
function esc_url($t) { return esc_html($t); }
function esc_html_e($t) { echo esc_html($t); }
function esc_attr_e($t) { echo esc_html($t); }
function home_url($p) { return "https://x.test$p"; }
function get_post_type_archive_link($t) { return 'https://x.test/publicaciones/'; }
function flacso_child_main_tag() { return 'main'; }
function get_header() {}
function get_footer() {}
function have_posts() { return (bool) $GLOBALS['cola']; }
function the_post() { $GLOBALS['actual'] = array_shift($GLOBALS['cola']); }
function get_the_ID() { return $GLOBALS['actual']; }
function get_the_content() { return FLACSO_Publicaciones_Catalogo::$x[$GLOBALS['actual']]['resena'] ?? ''; }
function apply_filters($h, $v) { return $v; }
function wp_kses_post($v) { return $v; }
function post_password_required() { return $GLOBALS['clave'] ?? false; }
function get_the_password_form() { return '<form class="post-password-form"></form>'; }
function wpautop($v) { return $v === '' ? '' : "<p>$v</p>"; }
function the_posts_pagination($a) { echo '<nav class="pagination" aria-label="' . esc_attr($a['aria_label']) . '"></nav>'; }
function wp_get_attachment_image($id, $size, $icon, $a) { $h = "<img src=\"$id\""; foreach ($a as $k => $v) { $h .= " $k=\"" . esc_attr($v) . '"'; } return $h . '>'; }
function get_template_part($slug, $name = null, $args = []) { require $GLOBALS['root'] . "/$slug.php"; }

function check(bool $ok, string $caso): void { if (!$ok) { fwrite(STDERR, "FAIL: $caso\n"); exit(1); } }
function pagina(string $archivo, array $ids, ?int $total = null): string {
    $GLOBALS['cola'] = $ids; $GLOBALS['wp_query']->found_posts = $total ?? count($ids);
    ob_start(); require $GLOBALS['root'] . "/$archivo-publicacion.php"; $html = ob_get_clean();
    check(substr_count($html, '<main') === 1 && substr_count($html, '</main>') === 1, "$archivo: un solo main");
    check(substr_count($html, '<h1') === 1, "$archivo: un solo h1");
    check(strpos($html, 'style="') === false, "$archivo: sin estilos en línea");
    preg_match_all('/ id="([^"]+)"/', $html, $ids_html);
    check($ids_html[1] === array_unique($ids_html[1]), "$archivo: sin ids repetidos");
    preg_match_all('/aria-labelledby="([^"]+)"/', $html, $m);
    check(array_diff($m[1], $ids_html[1]) === [], "$archivo: cada sección tiene su título");
    preg_match_all('/<h([1-6])/', $html, $niveles);
    foreach ($niveles[1] as $i => $n) { check($i === 0 || $n - $niveles[1][$i - 1] <= 1, "$archivo: títulos sin saltos de nivel"); }
    $dom = new DOMDocument(); libxml_use_internal_errors(true); $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    $errores = array_filter(libxml_get_errors(), fn($e) => $e->code !== 801); libxml_clear_errors();
    check($errores === [], "$archivo: HTML bien formado " . trim(reset($errores)->message ?? ''));
    return $html;
}
$tiene = fn(string $html, string ...$textos): bool => array_filter($textos, fn($t) => strpos($html, $t) === false) === [];

FLACSO_Publicaciones_Catalogo::$x = [
    1 => [
        'tarjeta' => ['titulo' => 'Uno &amp; dos', 'subtitulo' => 'Sub <b>', 'firma' => 'Iris (coord.)', 'anio' => 2026, 'tipo' => 'Libro', 'tapa_id' => 9],
        'firma' => '<a href="https://x.test/iris/">Iris</a> (coord.)', 'resena' => '<p>Reseña.</p>',
        'recursos' => ['principal' => ['texto' => 'Descargar PDF (1,4 MB)', 'url' => 'https://x.test/uno.pdf'], 'otros' => [['texto' => 'Anexo', 'url' => 'https://x.test/a', 'descripcion' => 'Tablas <i>']]],
        'bibliografia' => [['ISBN', '978']],
        'creditos' => ['personas' => [['Edición', 'Eva']], 'instituciones' => [['Institución financiadora', 'UNICEF', 7]]],
        'indice' => [['titulo' => '', 'paginas' => '', 'items' => [['titulo' => 'Prólogo', 'autores' => '', 'paginas' => '7', 'distincion' => '', 'url' => '', 'peso' => '']]], ['titulo' => 'Parte I', 'paginas' => '9', 'items' => [['titulo' => 'Cap', 'autores' => 'Ana', 'paginas' => '', 'distincion' => 'Mención', 'url' => 'https://x.test/c.pdf', 'peso' => '1 MB']]], ['titulo' => 'Parte II', 'paginas' => '', 'items' => []]],
        'referencia_bibliografica' => 'Iris (2026). <em>Uno</em>.', 'vinculos' => [['Maestría', 'https://x.test/m/']],
        'licencia' => ['texto' => 'CC BY 4.0', 'url' => 'https://creativecommons.org/licenses/by/4.0/deed.es', 'derechos' => 'Del equipo'], 'relacionadas' => [2],
    ],
];

// Catálogo.
FLACSO_Publicaciones_Catalogo::$opciones = ['tipo' => ['libro' => 'Libro', 'informe' => 'Informe'], 'anio' => [2026 => '2026']];
$html = pagina('archive', [1, 2]);
check(substr_count($html, '<li class="flacso-pub-card">') === 2 && substr_count($html, '<h2') === 2, 'una tarjeta con h2 por publicación');
check($tiene($html, 'Uno &amp; dos</a>', 'Sub &lt;b&gt;', 'Iris (coord.)', 'Libro, 2026', '2 publicaciones', 'aria-label="Páginas del catálogo"'), 'datos de la tarjeta, cantidad y paginación');
check(substr_count($html, 'flacso-pub-card__meta') === 1 && substr_count($html, 'flacso-pub-card__by') === 1 && substr_count($html, '<img') === 1, 'lo que falta no deja huecos');
check($tiene($html, 'alt=""', 'for="publicaciones-buscar"', 'action="https://x.test/publicaciones/" method="get"'), 'portada decorativa, buscador con etiqueta');
check(substr_count($html, '<select') === 2 && !$tiene($html, 'name="area"'), 'solo los filtros con opciones');
check(!$tiene($html, 'Quitar filtros') && substr_count($html, ' selected') === 0, 'sin filtros activos');
FLACSO_Publicaciones_Catalogo::$filtros = ['buscar' => '"><script>', 'tipo' => 'informe', 'anio' => 2026];
$html = pagina('archive', [1]);
check($tiene($html, 'value="&quot;&gt;&lt;script&gt;"', 'value="informe" selected', 'value="2026" selected', '1 publicación', 'Quitar filtros') && !$tiene($html, '<script>'), 'conserva y escapa lo elegido');
$html = pagina('archive', []);
check($tiene($html, 'Ninguna publicación coincide', 'Quitar filtros', '<form', '0 publicaciones') && !$tiene($html, '<ul class="flacso-pubs__grid'), 'sin resultados se puede corregir la búsqueda');
FLACSO_Publicaciones_Catalogo::$filtros = [];
$html = pagina('archive', []);
check($tiene($html, 'Todavía no hay publicaciones.') && !$tiene($html, '<form') && !$tiene($html, 'Quitar filtros'), 'catálogo vacío, sin buscador');

// Ficha completa.
$html = pagina('single', [1]);
check($tiene($html, 'Uno &amp; dos', '<span class="flacso-page-header__subtitle">Sub &lt;b&gt;</span>', 'alt="Portada de Uno &amp; dos"', 'href="https://x.test/uno.pdf">Descargar PDF (1,4 MB)</a>', '<a href="https://x.test/iris/">Iris</a> (coord.)', '<p>Reseña.</p>'), 'encabezado, portada, acción principal, firma y reseña');
check(!$tiene($html, '&amp;amp;'), 'el título no se escapa dos veces');
check($tiene($html, '>Anexo</a><br>Tablas &lt;i&gt;', '<dt>ISBN</dt>', '<dt>Institución financiadora</dt>', 'src="7"', '<em>Uno</em>', '>Maestría</a>', 'rel="license"', 'Del equipo'), 'recursos, datos, créditos con logotipo, cita, vínculos y licencia');
check($tiene($html, '<h3>Parte I</h3>', '<h3>Parte II</h3>', 'href="https://x.test/c.pdf">Cap (1 MB)</a>', 'Mención', 'Página </span>7<') && substr_count($html, 'flacso-pub__toc"') === 2, 'índice con partes, descargas, distinción y página');
check(preg_match('#id="pub-relacionadas".*<h3 class="flacso-pub-card__title">#s', $html) === 1, 'relacionadas con h3');
check(substr_count($html, 'flacso-btn--cta') === 1, 'una sola acción principal');

// Con contraseña: solo el formulario.
$clave = true; $cola = [1]; ob_start(); require "$root/single-publicacion.php"; $html = ob_get_clean(); $clave = false;
check($tiene($html, 'post-password-form', '<main', '</main>') && !preg_match('/uno\.pdf|Reseña|ISBN|Uno/', $html), 'con contraseña no se muestra ningún dato');

// Ficha mínima: solo el encabezado.
$html = pagina('single', [2]);
check(!preg_match('/<h2|<dl|<img|flacso-btn|flacso-pub__(by|summary|related)/', $html), 'sin datos no hay secciones, botones ni huecos');

// Estilos.
$assets = str_replace("\r", '', (string) file_get_contents($root . '/inc/assets.php'));
foreach (['archive-publicacion.php', 'single-publicacion.php'] as $plantilla) {
    check(preg_match("/'" . preg_quote($plantilla) . "'\s*=> 'publicaciones'/", $assets) === 1 && preg_match("/^\s+'" . preg_quote($plantilla) . "',$/m", $assets) === 1, "$plantilla carga su hoja y los componentes");
}
$css = (string) file_get_contents($root . '/assets/css/publicaciones.css');
check(strpos($css, '!important') === false && strpos($css, 'gradient(') === false, 'sin !important ni degradados');
$fuentes = file_get_contents("$root/archive-publicacion.php") . file_get_contents("$root/single-publicacion.php") . file_get_contents("$root/template-parts/publicaciones/card.php");
preg_match_all('/flacso-pub(?:s|-card)?__[a-z-]+/', $fuentes, $m);
foreach (array_unique($m[0]) as $clase) { check(strpos($css, ".$clase") !== false, "$clase tiene estilo"); }

echo "OK plantillas de publicaciones\n";
