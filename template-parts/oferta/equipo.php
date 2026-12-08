<?php
/**
 * Equipo académico compartido por la ficha pública y la carta.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

$academic = $args['academic'] ?? [];
$program = $args['program'] ?? [];
$instance = $args['instance'] ?? [];
$is_carta = !empty($args['is_carta']);

$render_docente_item = static function ($docente_id, $rol = '') {
    $doc_post = get_post($docente_id);
    if (!$doc_post || $doc_post->post_type !== 'docente') {
        return;
    }

    $doc_titulo = function_exists('dp_nombre_completo')
        ? dp_nombre_completo($docente_id, false)
        : get_the_title($docente_id);
    $nombre = trim((string) get_post_meta($docente_id, 'nombre', true));
    $apellido = trim((string) get_post_meta($docente_id, 'apellido', true));
    $tit_acad = trim((string) get_post_meta($docente_id, 'titulo_academico', true));
    $cargo = trim((string) get_post_meta($docente_id, 'cargo', true));
    $academic_label = $tit_acad ?: $cargo;

    // No mostrar el mismo título académico dos veces.
    if ($academic_label !== '' && stripos($doc_titulo, $academic_label) !== false) {
        $academic_label = '';
    }

    $cv = trim((string) get_post_meta($docente_id, 'cv', true));
    $has_bio = trim(wp_strip_all_tags($cv)) !== '' || $academic_label !== '' || trim((string) $rol) !== '';
    // No utilizar dp_avatar_markup() en estas tarjetas: devuelve un div e
    // imagen de 104px que se recortan dentro de un avatar de 56px.
    // "medium" obtiene la fotografía sin el recorte cuadrado de "thumbnail".
    $avatar_html = '';
    if (has_post_thumbnail($docente_id)) {
        $avatar_html = (string) get_the_post_thumbnail($docente_id, 'medium', [
            'class' => 'flacso-academic-person__avatar-image',
            'alt' => '',
            'loading' => 'lazy',
            'decoding' => 'async',
        ]);
    }
    if ($avatar_html === '') {
        $initials = $nombre !== '' || $apellido !== ''
            ? mb_substr($nombre, 0, 1) . mb_substr($apellido, 0, 1)
            : mb_substr($doc_titulo, 0, 2);
        $avatar_html = '<span class="flacso-academic-person__initials" aria-hidden="true">'
            . esc_html(mb_strtoupper($initials ?: 'FL', 'UTF-8')) . '</span>';
    }
    ?>
    <div class="flacso-academic-person">
        <?php if ($has_bio) : ?>
            <details class="flacso-academic-person__details">
                <summary class="flacso-academic-person__summary">
                    <span class="flacso-academic-person__avatar" aria-hidden="true"><?php echo $avatar_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                    <span class="flacso-academic-person__identity">
                        <?php if (trim((string) $rol) !== '') : ?>
                            <span class="flacso-academic-person__role"><?php echo esc_html($rol); ?></span>
                        <?php endif; ?>
                        <span class="flacso-academic-person__name"><?php echo esc_html($doc_titulo); ?></span>
                    </span>
                    <span class="flacso-academic-person__toggle" aria-hidden="true"></span>
                </summary>
                <div class="flacso-academic-person__body">
                    <?php if ($academic_label !== '') : ?>
                        <p class="flacso-academic-person__qualification"><?php echo esc_html($academic_label); ?></p>
                    <?php endif; ?>
                    <?php if (trim(wp_strip_all_tags($cv)) !== '') : ?>
                        <div class="flacso-academic-person__bio"><?php echo wp_kses_post(wpautop($cv)); ?></div>
                    <?php endif; ?>
                </div>
            </details>
        <?php else : ?>
            <?php /* translators: %s: nombre del docente. */ ?>
            <article class="flacso-academic-person__static" aria-label="<?php echo esc_attr(sprintf(__('Docente: %s', 'flacso-uruguay'), $doc_titulo)); ?>">
                <span class="flacso-academic-person__avatar" aria-hidden="true"><?php echo $avatar_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                <span class="flacso-academic-person__name"><?php echo esc_html($doc_titulo); ?></span>
            </article>
        <?php endif; ?>
    </div>
    <?php
};

// Coordinación: tarjeta propia, con el CV siempre desplegado (no es un acordeón).
$render_coordinador = static function ($docente_id, $rol = '', $con_cv = true) {
    $doc_post = get_post($docente_id);
    if (!$doc_post || $doc_post->post_type !== 'docente') {
        return;
    }
    $nombre_completo = function_exists('dp_nombre_completo')
        ? dp_nombre_completo($docente_id, false)
        : get_the_title($docente_id);
    $nombre   = trim((string) get_post_meta($docente_id, 'nombre', true));
    $apellido = trim((string) get_post_meta($docente_id, 'apellido', true));
    $titulo_acad = trim((string) get_post_meta($docente_id, 'titulo_academico', true));
    if ($titulo_acad === '') {
        $titulo_acad = trim((string) get_post_meta($docente_id, 'cargo', true));
    }
    if ($titulo_acad !== '' && stripos($nombre_completo, $titulo_acad) !== false) {
        $titulo_acad = '';
    }
    $cv = trim((string) get_post_meta($docente_id, 'cv', true));
    $iniciales = ($nombre !== '' || $apellido !== '')
        ? mb_substr($nombre, 0, 1) . mb_substr($apellido, 0, 1)
        : mb_substr($nombre_completo, 0, 2);
    ?>
    <article class="flacso-coordinator">
        <header class="flacso-coordinator__head">
            <span class="flacso-coordinator__avatar" aria-hidden="true">
                <?php if (has_post_thumbnail($docente_id)) : ?>
                    <?php echo get_the_post_thumbnail($docente_id, 'medium', ['alt' => '', 'loading' => 'lazy', 'decoding' => 'async']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php else : ?>
                    <span class="flacso-coordinator__initials"><?php echo esc_html(mb_strtoupper($iniciales ?: 'FL', 'UTF-8')); ?></span>
                <?php endif; ?>
            </span>
            <div class="flacso-coordinator__id">
                <?php if (trim((string) $rol) !== '') : ?>
                    <span class="flacso-coordinator__role"><?php echo esc_html($rol); ?></span>
                <?php endif; ?>
                <h3 class="flacso-coordinator__name"><?php echo esc_html($nombre_completo); ?></h3>
                <?php if ($titulo_acad !== '') : ?>
                    <p class="flacso-coordinator__qualification"><?php echo esc_html($titulo_acad); ?></p>
                <?php endif; ?>
            </div>
        </header>
        <?php if ($con_cv && trim(wp_strip_all_tags($cv)) !== '') : ?>
            <div class="flacso-coordinator__bio"><?php echo wp_kses_post(wpautop($cv)); ?></div>
        <?php endif; ?>
    </article>
    <?php
};

$coordination_groups = [];
$academic_team_groups = [];

// Coordinación académica de la Oferta: mismo orden de integrantes que en el editor.
$equipos = $academic['equipos'] ?? [];
$oferta_coordinacion = [];
if (!empty($equipos) && is_array($equipos)) {
    foreach ($equipos as $eq_index => $eq) {
        if (($eq['tipo'] ?? '') === 'coordinacion_academica') {
            if (!empty($eq['docentes']) && is_array($eq['docentes'])) {
                $oferta_coordinacion[] = $eq;
            }
            unset($equipos[$eq_index]);
        }
    }
}
foreach ($oferta_coordinacion as $eq) {
    $coordination_groups[] = [
        'nombre'      => __('Coordinación académica', 'flacso-uruguay'),
        'descripcion' => (string) ($eq['descripcion'] ?? ''),
        'docentes'    => $eq['docentes'],
        'importancia' => '1',
    ];
}

$coordinacion_academica = $oferta_coordinacion ? [] : ($academic['coordinacion_academica'] ?? []);
if (!empty($coordinacion_academica) && is_array($coordinacion_academica)) {
    $coordination_people = [];
    foreach ($coordinacion_academica as $coord) {
        if (!empty($coord['docentes']) && is_array($coord['docentes'])) {
            foreach ($coord['docentes'] as $docente_item) {
                $person = is_array($docente_item) ? $docente_item : ['id' => $docente_item];
                if (empty($person['rol'])) {
                    $person['rol'] = (string) ($coord['rol'] ?? '');
                }
                $coordination_people[] = $person;
            }
        }
    }
    if ($coordination_people) {
        $coordination_groups[] = [
            'nombre'      => __('Coordinación académica', 'flacso-uruguay'),
            'descripcion' => '',
            'docentes'    => $coordination_people,
            'importancia' => '1',
        ];
    }
}

$prog_coord = $program['coordinacion'] ?? [];
if (empty($coordination_groups) && !empty($prog_coord) && is_array($prog_coord)) {
    $coordination_groups[] = [
        'nombre'      => __('Coordinación académica', 'flacso-uruguay'),
        'descripcion' => '',
        'docentes'    => array_filter(array_map(static function ($m) {
            return !empty($m['docente_id']) ? ['id' => $m['docente_id'], 'rol' => $m['rol'] ?? ''] : null;
        }, $prog_coord)),
        'importancia' => '1',
    ];
}

if (!empty($equipos) && is_array($equipos)) {
    foreach ($equipos as $eq) {
        if (!empty($eq['docentes']) && is_array($eq['docentes'])) {
            $academic_team_groups[] = [
                'nombre'      => $eq['nombre'] ?? '',
                'descripcion' => $eq['descripcion'] ?? '',
                'docentes'    => $eq['docentes'],
                'alcance'     => $is_carta ? ($eq['alcance'] ?? '') : '',
                'importancia' => strval($eq['importancia'] ?? '3'),
            ];
        }
    }
}
if ($is_carta) {
    // Los grupos pueden conservar referencias a docentes eliminados.
    $only_existing_people = static function (array $group): array {
        $group['docentes'] = array_values(array_filter($group['docentes'], static function ($member): bool {
            $id = is_array($member) ? absint($member['id'] ?? 0) : absint($member);
            $post = $id > 0 ? get_post($id) : null;
            return $post && $post->post_type === 'docente' && $post->post_status === 'publish';
        }));
        return $group;
    };
    $has_people = static fn (array $group): bool => !empty($group['docentes']);
    $coordination_groups = array_filter(array_map($only_existing_people, $coordination_groups), $has_people);
    $academic_team_groups = array_filter(array_map($only_existing_people, $academic_team_groups), $has_people);
    if (!$coordination_groups && !$academic_team_groups) {
        return;
    }
}
?>

<?php if ($is_carta) : ?>
    <section class="fc-section fc-team" aria-labelledby="fc-team-title">
        <h2 id="fc-team-title"><?php esc_html_e('Equipo docente', 'flacso-uruguay'); ?></h2>
<?php endif; ?>
<?php if (!empty($coordination_groups) || !empty($academic_team_groups)) : ?>
    <?php foreach ([
        ['groups' => $coordination_groups, 'title' => __('Coordinación académica', 'flacso-uruguay'), 'id' => 'flacso-academic-coordination-title', 'class' => 'flacso-academic-team--coordination'],
        ['groups' => $academic_team_groups, 'title' => $is_carta ? __('Docentes', 'flacso-uruguay') : __('Equipo académico', 'flacso-uruguay'), 'id' => 'flacso-academic-team-title', 'class' => 'flacso-academic-team--faculty'],
    ] as $team_section) : ?>
    <?php if (empty($team_section['groups'])) { continue; } ?>
    <section class="flacso-academic-team flacso-oa-team-section <?php echo esc_attr($team_section['class']); ?>" aria-labelledby="<?php echo esc_attr($team_section['id']); ?>">
        <div class="flacso-oa-container flacso-academic-team__container">
            <header class="flacso-academic-team__header">
                <?php if ($is_carta) : ?>
                    <h3 id="<?php echo esc_attr($team_section['id']); ?>"><?php echo esc_html($team_section['title']); ?></h3>
                <?php else : ?>
                    <h2 id="<?php echo esc_attr($team_section['id']); ?>"><?php echo esc_html($team_section['title']); ?></h2>
                <?php endif; ?>
            </header>

            <div class="flacso-academic-team__groups">
                <?php
                // El identificador se obtiene de la cohorte publicada que alimenta esta página.
                $cohorte_equipo_label = absint($instance['id'] ?? 0) > 0
                    ? trim((string) ($instance['label'] ?? ''))
                    : '';
                ?>
                <?php foreach ($team_section['groups'] as $grupo) : ?>
                    <?php
                    $grupo_nombre = trim((string) ($grupo['nombre'] ?? ''));
                    if ($grupo_nombre !== '' && ($grupo['alcance'] ?? '') === 'cohorte'
                        && $cohorte_equipo_label !== ''
                        && stripos($grupo_nombre, $cohorte_equipo_label) === false) {
                        $grupo_nombre = sprintf(
                            /* translators: %1$s: nombre del equipo, %2$s: etiqueta de la cohorte. */
                            __('%1$s - %2$s', 'flacso-uruguay'),
                            $grupo_nombre,
                            $cohorte_equipo_label
                        );
                    }
                    $nivel = in_array((string) ($grupo['importancia'] ?? '3'), ['1', '2', '3'], true)
                        ? (string) ($grupo['importancia'] ?? '3')
                        : '3';
                    $docentes_grupo = array_values((array) ($grupo['docentes'] ?? []));
                    $desplegable = $is_carta && $team_section['class'] === 'flacso-academic-team--faculty';
                    if (!$docentes_grupo) {
                        continue;
                    }
                    ?>
                    <?php if ($desplegable) : ?>
                        <details class="fc-disclosure fc-team__group">
                            <summary>
                                <i class="bi bi-people" aria-hidden="true"></i>
                                <span class="fc-disclosure__title"><?php echo esc_html($grupo_nombre ?: __('Docentes', 'flacso-uruguay')); ?>
                                <small><?php echo esc_html(sprintf(
                                    /* translators: %s: cantidad de integrantes del grupo. */
                                    _n('%s persona', '%s personas', count($docentes_grupo), 'flacso-uruguay'),
                                    number_format_i18n(count($docentes_grupo))
                                )); ?></small></span>
                                <span class="fc-disclosure__toggle" aria-hidden="true"></span>
                            </summary>
                            <div class="fc-disclosure__body">
                    <?php endif; ?>
                    <div class="flacso-academic-team__group flacso-academic-team__group--level-<?php echo esc_attr($nivel); ?>">
                        <?php if (!$desplegable && $grupo_nombre !== '' && $team_section['class'] !== 'flacso-academic-team--coordination') : ?>
                            <h3 class="flacso-academic-team__group-title"><?php echo esc_html($grupo_nombre); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($grupo['descripcion'])) : ?>
                            <div class="flacso-academic-team__group-description"><?php echo wp_kses_post(wpautop($grupo['descripcion'])); ?></div>
                        <?php endif; ?>
                        <div class="flacso-academic-team__grid">
                            <?php foreach ($docentes_grupo as $docente_item) : ?>
                                <?php
                                $docente_id = is_array($docente_item) ? (int) ($docente_item['id'] ?? 0) : (int) $docente_item;
                                $rol_especifico = is_array($docente_item) ? (string) ($docente_item['rol'] ?? '') : '';
                                if ($team_section['class'] === 'flacso-academic-team--coordination') {
                                    $render_coordinador($docente_id, $rol_especifico, !$is_carta);
                                    continue;
                                }
                                $render_docente_item($docente_id, $rol_especifico);
                                ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php if ($desplegable) : ?>
                            </div>
                        </details>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endforeach; ?>
<?php else : ?>
    <section class="flacso-oa-team-section flacso-oa-team-section--empty">
        <div class="flacso-oa-container">
            <header class="flacso-oa-section-header">
                <h2><?php esc_html_e('Equipo Académico', 'flacso-uruguay'); ?></h2>
            </header>
            <div class="flacso-oa-team-empty">
                <p class="flacso-oa-empty-field">
                    <?php esc_html_e('El equipo docente y coordinación se encuentra en proceso de confirmación.', 'flacso-uruguay'); ?>
                </p>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php if ($is_carta) : ?>
    </section>
<?php endif; ?>
