<?php
/**
 * Página de un Seminario y su edición vigente: contenido a la izquierda y panel de inscripción a la derecha
 * (en celular, el panel va debajo del título).
 *
 * Consume el View Model normalizado provisto en $args['context']. Cada dato se muestra una sola vez y las secciones
 * sin datos no se imprimen.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

$context = isset($args['context']) && is_array($args['context']) ? $args['context'] : null;
if (!$context) {
    $context = function_exists('flacso_theme_get_seminar_context') ? flacso_theme_get_seminar_context((int) get_the_ID()) : [];
}

if (empty($context)) {
    return;
}

$post_id      = (int) $context['offer_id'];
$title        = (string) $context['title'];
$academic     = $context['academic'] ?? [];
$instance     = $context['instance'] ?? [];
$registration = $context['registration'] ?? [];
$offer_code   = function_exists('flacso_tracking_offer_code') ? flacso_tracking_offer_code($post_id) : '';

// Inscripción: las fechas límite y el precio solo orientan mientras se puede inscribir.
$is_open            = !empty($registration['is_open']);
$preinscripcion_url = esc_url((string) ($registration['url'] ?? ''));
$can_register       = $is_open && $preinscripcion_url !== '';
$es_gratuito        = !empty($instance['es_gratuito']);
$has_inversion      = !empty($instance['has_inversion']);
$correo             = (string) ($academic['correo'] ?? '');
$cierre             = (string) ($instance['fecha_cierre_inscripcion'] ?? '');
$descuento          = (string) ($instance['fecha_descuento_anticipado'] ?? '');
$descuento          = $descuento >= current_time('Y-m-d') ? $descuento : '';
$requisitos         = trim((string) ($instance['requisitos_ingreso'] ?? ''));

// Encabezado: lo que sigue a los dos puntos del título va como segunda línea.
$title_parts  = array_map('trim', explode(':', $title, 2));
$has_subtitle = count($title_parts) === 2 && $title_parts[0] !== '' && $title_parts[1] !== '';
$kicker       = ($academic['etiqueta_encabezado'] ?? '') !== '' ? (string) $academic['etiqueta_encabezado'] : __('Seminario', 'flacso-uruguay');
if (!empty($instance['anio'])) {
    $kicker .= ' · ' . sprintf(__('Ciclo %d', 'flacso-uruguay'), $instance['anio']);
}

// Cursada.
$acredita = array_filter([
    !empty($academic['acredita_maestria']) ? __('Maestría', 'flacso-uruguay') : '',
    !empty($academic['acredita_doctorado']) ? __('Doctorado', 'flacso-uruguay') : '',
]);
$modalidad = wp_strip_all_tags((string) ($instance['modalidad'] ?? ''));
if (!empty($instance['es_asincronico'])) {
    $modalidad = __('Virtual asincrónica, sin encuentros en horarios fijos', 'flacso-uruguay');
}
$facts = array_filter([
    __('Inicio', 'flacso-uruguay')        => !empty($instance['fecha_inicio']) ? flacso_theme_format_date_es($instance['fecha_inicio']) : '',
    __('Fin', 'flacso-uruguay')           => !empty($instance['fecha_fin']) ? flacso_theme_format_date_es($instance['fecha_fin']) : '',
    __('Modalidad', 'flacso-uruguay')     => $modalidad,
    __('Créditos', 'flacso-uruguay')      => !empty($academic['creditos']) ? (string) $academic['creditos'] : '',
    __('Carga horaria', 'flacso-uruguay') => !empty($academic['carga_horaria']) ? sprintf(__('%s horas', 'flacso-uruguay'), $academic['carga_horaria']) : '',
    __('Acredita a', 'flacso-uruguay')    => implode(__(' y ', 'flacso-uruguay'), $acredita),
]);
$posgrados  = array_column($context['relations']['related_programs'] ?? [], null, 'id');
$encuentros = flacso_theme_group_meetings($instance['encuentros'] ?? []);

$unidades = array_filter($academic['unidades_academicas'] ?? [], static fn($unidad): bool => trim(($unidad['titulo'] ?? '') . ($unidad['contenido'] ?? '')) !== '');

$coordinacion     = $instance['coordinacion_posts'] ?? [];
$coordinacion_ids = array_column($coordinacion, 'ID');
$docentes         = array_filter($instance['docentes_posts'] ?? [], static fn($docente): bool => !in_array($docente->ID, $coordinacion_ids, true));

$rich = static fn($html): string => flacso_theme_normalize_academic_rich_text(wpautop((string) $html));
$cta  = static function (string $placement) use ($preinscripcion_url, $offer_code, $title): void {
    ?>
    <a
        class="flacso-btn flacso-btn--cta seminario-cta"
        href="<?php echo $preinscripcion_url; // phpcs:ignore WordPress.Security.EscapeOutput -- ya pasó por esc_url(). ?>"
        data-flacso-preinscription-cta="1"
        data-flacso-offer-code="<?php echo esc_attr($offer_code); ?>"
        data-flacso-offer-type="seminario"
        data-flacso-offer-name="<?php echo esc_attr($title); ?>"
        data-flacso-cta-placement="<?php echo esc_attr($placement); ?>"
    ><?php esc_html_e('Preinscribirme', 'flacso-uruguay'); ?></a>
    <?php
};
$price = static function (string $name, $uyu, $usd, string $note = '', bool $discount = false): void {
    if ($uyu === null && $usd === null) {
        return;
    }
    ?>
    <div class="seminario-investment-card<?php echo $discount ? ' is-discount' : ''; ?>">
        <p class="seminario-investment-name"><?php echo esc_html($name); ?><?php if ($note !== '') : ?> <small><?php echo esc_html($note); ?></small><?php endif; ?></p>
        <?php foreach (['UYU' => ['$', $uyu], 'USD' => ['U$S ', $usd]] as $currency => [$symbol, $amount]) : ?>
            <?php if ($amount !== null) : ?>
                <p class="seminario-amount">
                    <span class="seminario-amount-label"><?php echo esc_html($currency); ?></span>
                    <span class="seminario-amount-value"><?php echo esc_html($symbol . flacso_theme_format_amount($amount)); ?></span>
                </p>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php
};
?>

<<?php echo flacso_child_main_tag(); ?> id="main" class="site-main flacso-seminario-page"<?php if (!empty($academic['color_principal'])) : ?> style="--offer-accent: <?php echo esc_attr($academic['color_principal']); ?>"<?php endif; ?> data-offer-code="<?php echo esc_attr($offer_code); ?>">
    <div class="flacso-page-band flacso-page-band--accent">
        <?php
        get_template_part('template-parts/components/page-header', null, [
            'modifier'    => 'light',
            'breadcrumb'  => [
                ['label' => __('Inicio', 'flacso-uruguay'), 'url' => home_url('/')],
                ['label' => __('Formación', 'flacso-uruguay'), 'url' => home_url('/formacion/')],
                ['label' => __('Seminarios', 'flacso-uruguay'), 'url' => home_url('/formacion/seminarios/')],
                ['label' => $has_subtitle ? $title_parts[0] : $title],
            ],
            'kicker'      => $kicker,
            'title'       => $has_subtitle ? $title_parts[0] . ':' : $title,
            'subtitle'    => $has_subtitle ? $title_parts[1] : '',
            'title_id'    => 'seminario-title',
            'image_id'    => (int) ($context['thumbnail_id'] ?? 0),
            'image_sizes' => '(max-width: 767px) 92vw, 300px',
        ]);
        ?>
    </div>

    <div class="flacso-page-shell seminario-layout">
        <aside class="seminario-panel" aria-labelledby="seminario-panel-title">
            <h2 id="seminario-panel-title"><?php echo $can_register ? esc_html__('Inscripciones abiertas', 'flacso-uruguay') : esc_html__('Inscripciones cerradas', 'flacso-uruguay'); ?></h2>

            <?php if ($can_register) : ?>
                <?php if ($cierre !== '') : ?>
                    <p class="seminario-panel-deadline"><?php echo esc_html(sprintf(__('Hasta el %s', 'flacso-uruguay'), flacso_theme_format_date_es($cierre))); ?></p>
                <?php endif; ?>

                <?php if ($es_gratuito) : ?>
                    <p class="seminario-panel-highlight"><?php esc_html_e('Gratuito', 'flacso-uruguay'); ?></p>
                <?php elseif ($has_inversion) : ?>
                    <div class="seminario-section--investment">
                        <?php
                        $price(__('Valor general', 'flacso-uruguay'), $instance['valor_uyu'] ?? null, $instance['valor_usd'] ?? null);
                        $price(__('Comunidad FLACSO Uruguay', 'flacso-uruguay'), $instance['valor_uyu_15_descuento'] ?? null, $instance['valor_usd_15_descuento'] ?? null, __('15 % de descuento', 'flacso-uruguay'), true);
                        ?>
                    </div>
                <?php else : ?>
                    <p class="seminario-panel-highlight"><?php esc_html_e('Precio a confirmar', 'flacso-uruguay'); ?></p>
                <?php endif; ?>

                <?php if ($descuento !== '') : ?>
                    <p><?php echo esc_html(sprintf(__('Descuento por inscripción anticipada hasta el %s.', 'flacso-uruguay'), flacso_theme_format_date_es($descuento, false))); ?></p>
                <?php endif; ?>

                <?php $cta('hero'); ?>

                <?php if ($requisitos !== '') : ?>
                    <div class="seminario-panel-block">
                        <h3><?php esc_html_e('Cupos y requisitos', 'flacso-uruguay'); ?></h3>
                        <?php echo $rich($requisitos); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <p><?php esc_html_e('En este momento no se reciben preinscripciones para este seminario.', 'flacso-uruguay'); ?></p>
            <?php endif; ?>

            <?php if ($correo !== '') : ?>
                <div class="seminario-panel-block">
                    <h3><?php esc_html_e('Consultas', 'flacso-uruguay'); ?></h3>
                    <p><a href="<?php echo esc_url('mailto:' . $correo); ?>"><?php echo esc_html($correo); ?></a></p>
                </div>
            <?php endif; ?>
        </aside>

        <div class="seminario-content">
            <?php if (trim(wp_strip_all_tags((string) ($academic['presentacion'] ?? ''))) !== '') : ?>
                <section aria-labelledby="seminario-presentacion-title">
                    <h2 id="seminario-presentacion-title"><?php esc_html_e('Presentación', 'flacso-uruguay'); ?></h2>
                    <div class="seminario-prose"><?php echo $rich($academic['presentacion']); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
                </section>
            <?php endif; ?>

            <?php if ($facts || $posgrados || $encuentros['named'] || $encuentros['dates']) : ?>
                <section id="informacion" aria-labelledby="seminario-info-title">
                    <h2 id="seminario-info-title"><?php esc_html_e('Cursada', 'flacso-uruguay'); ?></h2>
                    <dl class="seminario-facts">
                        <?php foreach ($facts as $label => $value) : ?>
                            <div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd></div>
                        <?php endforeach; ?>
                        <?php if ($posgrados) : ?>
                            <div class="seminario-facts-wide">
                                <dt><?php esc_html_e('Integra el plan de', 'flacso-uruguay'); ?></dt>
                                <?php foreach ($posgrados as $posgrado) : ?>
                                    <dd><a href="<?php echo esc_url($posgrado['url']); ?>"><?php echo esc_html($posgrado['title']); ?></a></dd>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </dl>

                    <?php if ($encuentros['named'] || $encuentros['dates']) : ?>
                        <h3><?php esc_html_e('Encuentros sincrónicos', 'flacso-uruguay'); ?></h3>
                        <?php foreach ($encuentros['named'] as $encuentro) : ?>
                            <p><strong><?php echo esc_html($encuentro['title']); ?>:</strong> <?php echo esc_html($encuentro['date'] . ($encuentro['time'] !== '' ? ', ' . $encuentro['time'] : '')); ?></p>
                        <?php endforeach; ?>
                        <?php if ($encuentros['summary'] !== '') : ?>
                            <p><?php echo esc_html($encuentros['summary']); ?>:</p>
                        <?php endif; ?>
                        <?php if ($encuentros['dates']) : ?>
                            <ul class="seminario-dates">
                                <?php foreach ($encuentros['dates'] as $encuentro) : ?>
                                    <li><?php echo esc_html($encuentro['date'] . ($encuentro['time'] !== '' ? ', ' . $encuentro['time'] : '')); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <?php if (!empty($academic['forma_aprobacion'])) : ?>
                <section aria-labelledby="seminario-evaluacion-title">
                    <h2 id="seminario-evaluacion-title"><?php esc_html_e('Evaluación', 'flacso-uruguay'); ?></h2>
                    <div class="seminario-prose"><?php echo $rich($academic['forma_aprobacion']); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
                </section>
            <?php endif; ?>

            <?php if (!empty($academic['objetivo_general']) || !empty($academic['objetivos_especificos'])) : ?>
                <section aria-labelledby="seminario-objetivos-title">
                    <h2 id="seminario-objetivos-title"><?php esc_html_e('Objetivos', 'flacso-uruguay'); ?></h2>
                    <div class="seminario-prose">
                        <?php echo $rich($academic['objetivo_general'] ?? ''); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                        <?php if (!empty($academic['objetivos_especificos'])) : ?>
                            <h3><?php esc_html_e('Objetivos específicos', 'flacso-uruguay'); ?></h3>
                            <ul>
                                <?php foreach ($academic['objetivos_especificos'] as $objetivo) : ?>
                                    <li><?php echo flacso_theme_normalize_academic_rich_text((string) $objetivo); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ($unidades) : ?>
                <section aria-labelledby="seminario-contenidos-title">
                    <h2 id="seminario-contenidos-title"><?php esc_html_e('Contenidos', 'flacso-uruguay'); ?></h2>
                    <?php foreach ($unidades as $unidad) : ?>
                        <?php if (trim((string) ($unidad['titulo'] ?? '')) !== '') : ?><h3><?php echo esc_html($unidad['titulo']); ?></h3><?php endif; ?>
                        <div class="seminario-prose"><?php echo $rich($unidad['contenido'] ?? ''); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

            <?php foreach (['coordinacion' => [__('Coordinación académica', 'flacso-uruguay'), $coordinacion], 'docentes' => [__('Equipo docente', 'flacso-uruguay'), $docentes]] as $grupo => [$encabezado, $personas]) : ?>
                <?php if ($personas) : ?>
                    <section aria-labelledby="seminario-<?php echo esc_attr($grupo); ?>-title">
                        <h2 id="seminario-<?php echo esc_attr($grupo); ?>-title"><?php echo esc_html($encabezado); ?></h2>
                        <?php array_map('flacso_theme_render_teacher_card', $personas); ?>
                    </section>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($can_register) : ?>
        <div class="seminario-mobile-cta"><?php $cta('flotante'); ?></div>
    <?php endif; ?>
</<?php echo flacso_child_main_tag(); ?>>

<script>
(function () {
    if (typeof window.flacsoMetaTrack !== 'function') {
        return;
    }

    try {
        window.flacsoMetaTrack('ViewContent', {
            content_name: <?php echo wp_json_encode($title); ?>,
            content_category: 'seminario',
            content_ids: [<?php echo wp_json_encode($offer_code !== '' ? $offer_code : 'seminario-' . $post_id); ?>],
            offer_code: <?php echo wp_json_encode($offer_code); ?>,
            offer_type: 'seminario',
            flacso_stage: 'pagina_seminario'
        });
    } catch (e) {
        if (window.console && typeof window.console.warn === 'function') {
            console.warn('[Seminario] Error enviando ViewContent:', e);
        }
    }
})();
</script>
