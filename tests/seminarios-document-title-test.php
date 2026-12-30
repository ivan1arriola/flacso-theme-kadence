<?php
/**
 * Regresión: los archivos de Seminarios y Convenios no muestran "... Archive".
 */
declare(strict_types=1);

define('ABSPATH', __DIR__ . '/');
$GLOBALS['flacso_title_test_filters'] = [];
$GLOBALS['flacso_title_test_archive'] = '';

function add_filter($hook, $callback, $priority = 10) {
    $GLOBALS['flacso_title_test_filters'][$hook] = $callback;
}
function is_post_type_archive($post_type) {
    return $post_type === $GLOBALS['flacso_title_test_archive'];
}
function get_bloginfo($key) {
    return $key === 'name' ? 'FLACSO Uruguay' : '';
}

require dirname(__DIR__) . '/inc/theme-setup.php';

$expected_hooks = ['pre_get_document_title', 'rank_math/frontend/title', 'wpseo_title', 'aioseo_title'];
foreach ($expected_hooks as $hook) {
    if (($GLOBALS['flacso_title_test_filters'][$hook] ?? null) !== 'flacso_theme_archive_document_title') {
        fwrite(STDERR, "FAIL: falta el filtro {$hook}\n");
        exit(1);
    }
}

foreach (['seminario' => 'Seminarios', 'convenio' => 'Convenios', 'publicacion' => 'Publicaciones'] as $post_type => $label) {
    $GLOBALS['flacso_title_test_archive'] = $post_type;
    foreach ($expected_hooks as $hook) {
        $result = call_user_func($GLOBALS['flacso_title_test_filters'][$hook], $label . ' Archive - FLACSO Uruguay');
        if ($result !== $label . ' | FLACSO Uruguay') {
            fwrite(STDERR, "FAIL: título de {$post_type} incorrecto en {$hook}\n");
            exit(1);
        }
    }
}

$GLOBALS['flacso_title_test_archive'] = '';
if (flacso_theme_archive_document_title('Otro título') !== 'Otro título') {
    fwrite(STDERR, "FAIL: el título de otras páginas fue alterado\n");
    exit(1);
}

echo "OK seminarios-document-title-test\n";
