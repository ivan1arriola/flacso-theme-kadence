<?php
/** Listado académico único: View Model → tarjeta, grupos y orden. Ejecutable sin WordPress: php tests/academic-cards-listing-test.php */
declare(strict_types=1);
define('ABSPATH', __DIR__);

function al_check(bool $ok, string $message): void {
    if (!$ok) { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
}
function __(string $t): string { return $t; }
function _n(string $one, string $many, int $n): string { return $n === 1 ? $one : $many; }
function esc_html(string $t): string { return htmlspecialchars($t, ENT_QUOTES); }
function esc_html__(string $t): string { return esc_html($t); }
function wp_strip_all_tags(string $t): string { return strip_tags($t); }
function wp_trim_words(string $t, int $n, string $more): string { $w = preg_split('/\s+/', $t); return count($w) > $n ? implode(' ', array_slice($w, 0, $n)) . $more : $t; }
function flacso_theme_format_date_es(string $d): string { return 'fecha ' . $d; }
function get_template_part(string $slug, $name, array $args): void { echo '[' . $args['title'] . (isset($args['link_attrs']) ? '|' . $args['link_attrs']['data-x'] : '') . ']'; }
require dirname(__DIR__) . '/inc/academic-cards.php';

$offer = static fn(string $title, string $start, bool $open, array $academic = []): array => [
    'title' => $title, 'type' => 'diploma', 'permalink' => '/x/',
    'academic' => $academic, 'instance' => ['fecha_inicio' => $start, 'modalidad' => 'Virtual'], 'registration' => ['is_open' => $open],
];
$texts = static fn(array $card): array => array_column($card['meta'], 'text', 'label');

$card = flacso_child_academic_card_args($offer('A', '2027-04-14', true, ['duracion_meses' => '3.5', 'carga_horaria' => '154', 'creditos' => '9.5', 'color_principal' => '#C63535', 'presentacion' => '<p>Hola</p>']));
al_check($texts($card) === ['Inicio' => 'fecha 2027-04-14', 'Modalidad' => 'Virtual', 'Duración' => '3,5 meses, 154 horas'], 'inicio, modalidad y duración');
al_check($card['accent'] === '#c63535' && $card['description'] === 'Hola' && $card['is_open'], 'acento validado, descripción sin etiquetas, estado');

$sem = flacso_child_academic_card_args($offer('S', '', true, ['carga_horaria' => 0, 'creditos' => 1, 'color_principal' => 'red;}', 'presentacion' => '', 'objetivo_general' => 'Objetivo']));
al_check($texts($sem) === ['Modalidad' => 'Virtual', 'Duración' => '1 crédito'], 'sin fecha ni horas en cero; singular');
al_check($sem['accent'] === '' && $sem['description'] === 'Objetivo', 'color inválido descartado; respaldo de descripción');
al_check(flacso_child_academic_card_args([])['meta'] === [], 'contexto vacío no rompe');

ob_start();
flacso_child_academic_listing([$offer('Tarde', '2027-05-01', true), $offer('Cerrada', '2026-01-01', false), $offer('Zeta', '2027-04-01', true), $offer('Alfa', '2027-04-01', true), $offer('Sin fecha', '', true)]);
$html = (string) ob_get_clean();
al_check(strpos($html, '[Alfa][Zeta][Tarde][Sin fecha]') !== false, 'orden por inicio, título y sin fecha al final');
al_check(strpos($html, 'Inscripciones abiertas') < strpos($html, 'Sin inscripciones abiertas') && strpos($html, '4 propuestas') !== false && strpos($html, '1 propuesta<') !== false, 'dos grupos rotulados con cantidad');

ob_start();
flacso_child_academic_listing([$offer('Única', '2027-05-01', true)]);
al_check(strpos((string) ob_get_clean(), '__header') === false, 'un solo grupo no lleva rótulo en Formación');
ob_start();
flacso_child_academic_listing([$offer('Única', '2027-05-01', true)], 'h2', true, static fn(array $c): array => ['data-x' => $c['title']]);
$html = (string) ob_get_clean();
al_check(strpos($html, '<h2 class="flacso-formacion-subgroup__title">Inscripciones abiertas</h2>') !== false && strpos($html, '[Única|Única]') !== false, 'por tipo: h2 y atributos de medición');
echo "OK listado académico único\n";
