<?php
/** Contrato de titulos intermedios vinculados de la carta. */
if (!defined('ABSPATH')) define('ABSPATH', dirname(__DIR__) . '/');
$GLOBALS['offers'] = [
    10 => (object) ['ID' => 10, 'post_type' => 'oferta-academica', 'post_status' => 'publish', 'post_title' => 'Maestría en Educación'],
    11 => (object) ['ID' => 11, 'post_type' => 'oferta-academica', 'post_status' => 'publish', 'post_title' => 'Especialización en Educación'],
    12 => (object) ['ID' => 12, 'post_type' => 'oferta-academica', 'post_status' => 'publish', 'post_title' => 'Diplomado en Educación'],
    13 => (object) ['ID' => 13, 'post_type' => 'oferta-academica', 'post_status' => 'publish', 'post_title' => 'Diploma en Educación'],
    14 => (object) ['ID' => 14, 'post_type' => 'oferta-academica', 'post_status' => 'publish', 'post_title' => 'Maestría en Género'],
    15 => (object) ['ID' => 15, 'post_type' => 'oferta-academica', 'post_status' => 'draft', 'post_title' => 'Diploma borrador'],
    20 => (object) ['ID' => 20, 'post_type' => 'seminario', 'post_status' => 'publish', 'post_title' => 'Seminario'],
];
$GLOBALS['offerTypes'] = [10=>'maestria', 11=>'especializacion', 12=>'diplomado', 13=>'diploma', 14=>'maestria', 15=>'diploma'];
$GLOBALS['offersMeta'] = [
    11 => ['menciones'=>['Investigación','Gestión'], 'titulo_otorgado' => 'Especialista en Educación'],
    12 => ['menciones'=>['Educación']],
];
function absint($value) { return abs((int)$value); }
function get_post($id) { return $GLOBALS['offers'][$id] ?? null; }
function get_post_meta($id, $key, $single=true) { return $GLOBALS['offersMeta'][$id][$key] ?? ''; }
function get_permalink($id) { return 'https://flacso.edu.uy/formacion/' . $id . '/'; }
function wp_get_object_terms($id, $taxonomy) {
    $slug = $GLOBALS['offerTypes'][$id] ?? '';
    return $slug !== '' ? [(object)['slug' => $slug]] : [];
}
function is_wp_error($obj) { return false; }
function sanitize_key($text) { return strtolower(trim((string)$text)); }
function sanitize_text_field($text) { return trim(strip_tags((string) $text)); }
function __($text, $domain) { return $text; }
function _n($single, $plural, $count, $domain) { return $count === 1 ? $single : $plural; }
function esc_html($text) { return htmlspecialchars((string) $text, ENT_QUOTES); }
function esc_html__($text, $domain) { return esc_html($text); }
function esc_html_e($text, $domain) { echo esc_html($text); }
function esc_url($url) { return esc_html($url); }
function wp_kses_post($html) { return $html; }
require_once dirname(__DIR__) . '/inc/academic-public-model.php';
function check_intermediate(bool $condition, string $reason): void {
    if (!$condition) { fwrite(STDERR, "FAIL: {$reason}\n"); exit(1); }
}
$raw = [
    ['oferta_id'=>11, 'menciones'=>['Gestión','No existe','Gestión']],
    ['oferta_id'=>12, 'menciones'=>[]],
    ['oferta_id'=>13],
    ['oferta_id'=>14],
    ['oferta_id'=>10],
    ['oferta_id'=>11],
    ['oferta_id'=>15],
    ['oferta_id'=>20],
];
$result = flacso_theme_resolve_intermediate_titles(10, $raw);
check_intermediate(count($result) === 3, 'unicamente titulos publicados de menor nivel');
check_intermediate($result[0] === [
    'oferta_id'=>11, 'titulo'=>'Especialización en Educación',
    'url'=>'https://flacso.edu.uy/formacion/11/', 'menciones'=>['Gestión'],
], 'titulo y URL de la oferta, con menciones validas');
check_intermediate($result[1]['menciones'] === [], 'titulo sin menciones es valido');
check_intermediate($result[2]['titulo'] === 'Diploma en Educación', 'titulo oficial');
check_intermediate(flacso_theme_resolve_intermediate_titles(13, $raw) === [], 'diploma no admite titulos intermedios');
check_intermediate(flacso_theme_resolve_intermediate_titles(10, ['texto libre']) === [], 'texto libre no aceptado');

require_once dirname(__DIR__) . '/inc/carta-view-model.php';
$academic = ['menciones' => ['Evaluación'], 'titulos_intermedios' => $result];
$titulacion = flacso_theme_carta_titulacion(10, 'Maestría en Educación', $academic);
$args = ['carta' => ['academic' => $academic, 'titulacion' => $titulacion]];
ob_start();
require dirname(__DIR__) . '/template-parts/carta/titulacion.php';
$html = (string) ob_get_clean();
check_intermediate(substr_count($html, 'Evaluación') === 1 && strpos($html, 'fc-mentions') !== false, 'la mención se muestra una sola vez dentro de su recuadro');
check_intermediate(substr_count($html, 'Especialista en Educación') === 1 && strpos($html, 'con mención en Gestión') !== false, 'el título intermedio figura una vez con su título otorgado y su mención');
check_intermediate(strpos($html, 'href="https://flacso.edu.uy/formacion/11/"') !== false, 'el título intermedio conserva el enlace a la ficha correspondiente');

echo "OK títulos intermedios y menciones en la carta\n";

