<?php
/**
 * El anillo de foco usa los roles configurables de Kadence: contorno palette1 y halo palette9.
 * Ejecutable sin WordPress: php tests/global-focus-contrast-contract-test.php
 */
$root = dirname(__DIR__);

function focus_check($ok, $description) {
    if (!$ok) { fwrite(STDERR, "FAIL: " . $description . "\n"); exit(1); }
}

$css = str_replace("\r\n", "\n", (string) file_get_contents($root . '/style.css'));
focus_check(preg_match('/:where\(a, button, input, select, textarea, \[tabindex\]\):focus-visible\s*\{([^}]*)\}/', $css, $m) === 1, 'existe la regla de foco global');
$rule = $m[1];

focus_check(preg_match('/outline:\s*3px solid var\(--flacso-color-primary\)/', $rule) === 1, 'el contorno usa el azul institucional (palette1), no el amarillo');
focus_check(strpos($rule, '--flacso-color-accent') === false, 'el anillo global ya no depende del amarillo (1,47:1 sobre blanco)');
focus_check(preg_match('/box-shadow:\s*0 0 0 3px var\(--flacso-color-focus-halo\)/', $rule) === 1, 'el halo usa palette9 para separar el contorno del elemento');
focus_check(preg_match('/outline-offset:\s*([2-9])px/', $rule) === 1, 'el contorno deja un margen para que la franja se vea');
focus_check(strpos($rule, 'outline: 0') === false && strpos($rule, 'outline: none') === false, 'no se anula el contorno');
focus_check(strpos($rule, '#') === false, 'la regla de foco no contiene colores fijos');
focus_check(preg_match('/body\.hide-focus-outline :is\([^)]*\):focus-visible\s*\{([^}]*)\}/', $css, $override) === 1, 'Kadence no oculta el foco cuando activa hide-focus-outline');
focus_check(strpos($override[1], 'var(--flacso-color-focus-halo)') !== false, 'la excepción de Kadence conserva el halo configurable');

// Valores medidos de la paleta activa (B-0046); los contratos CSS usan roles, no estos valores.
function lum($hex) { $hex = ltrim($hex, '#'); $c = [0, 2, 4]; $v = array_map(function ($i) use ($hex) { $x = hexdec(substr($hex, $i, 2)) / 255; return $x <= 0.03928 ? $x / 12.92 : pow(($x + 0.055) / 1.055, 2.4); }, $c); return 0.2126 * $v[0] + 0.7152 * $v[1] + 0.0722 * $v[2]; }
$palette1 = '#1d3a72';
$palette2 = '#fed222';
$palette3 = '#0f1a2d';
$palette9 = '#ffffff';
$focus_ratio = (lum($palette9) + 0.05) / (lum($palette1) + 0.05);
$cta_ratio = (lum($palette2) + 0.05) / (lum($palette3) + 0.05);
$cta_border_ratio = (lum($palette2) + 0.05) / (lum($palette1) + 0.05);
focus_check($focus_ratio >= 3, sprintf('el foco contrasta %.2f:1 con palette9 (mínimo 3:1)', $focus_ratio));
focus_check($cta_ratio >= 4.5, sprintf('el texto del CTA contrasta %.2f:1 sobre palette2 (mínimo 4,5:1)', $cta_ratio));
focus_check($cta_border_ratio >= 3, sprintf('el borde del CTA contrasta %.2f:1 con palette2 (mínimo 3:1)', $cta_border_ratio));

echo "OK foco global con contraste\n";
