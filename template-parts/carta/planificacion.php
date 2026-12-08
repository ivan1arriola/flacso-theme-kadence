<?php
/**
 * Documentos académicos de la oferta.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$carta = $args['carta'];
$calendario = $carta['calendario_url'];
$malla = $carta['malla_curricular_document'];
$compartido = $carta['calendario_y_malla_compartidos'];
if ($calendario === '' && $malla === '') {
    return;
}

/* translators: %s: año de la cohorte. */
$cronograma_titulo = sprintf(__('Calendario %s', 'flacso-uruguay'), $carta['anio']);
$malla_titulo = __('Malla curricular', 'flacso-uruguay');
if ($calendario !== '' && $malla !== '') {
    /* translators: %s: año de la cohorte. */
    $titulo = sprintf(__('Calendario %s y malla curricular', 'flacso-uruguay'), $carta['anio']);
} else {
    $titulo = $calendario !== '' ? $cronograma_titulo : $malla_titulo;
}

$documentos = [];
if ($calendario !== '') {
    $documentos[] = [
        'url' => $calendario,
        'tipo' => $compartido ? 'calendario malla' : 'calendario',
        'icono' => 'bi-calendar2-check',
        'titulo' => $compartido ? __('Cronograma y malla curricular', 'flacso-uruguay') : __('Cronograma de cursada', 'flacso-uruguay'),
        'accion' => $compartido ? __('Ver documento (PDF)', 'flacso-uruguay') : __('Ver calendario (PDF)', 'flacso-uruguay'),
        'descripcion' => $compartido
            ? __('Fechas de cursada y estructura académica en un único documento.', 'flacso-uruguay')
            : __('Fechas de los encuentros sincrónicos, los seminarios y demás actividades.', 'flacso-uruguay'),
    ];
}
if ($malla !== '' && !$compartido) {
    $documentos[] = [
        'url' => $malla,
        'tipo' => 'malla',
        'icono' => 'bi-diagram-3',
        'titulo' => __('Malla académica', 'flacso-uruguay'),
        'accion' => __('Ver malla académica (PDF)', 'flacso-uruguay'),
        'descripcion' => __('Organización de contenidos y trayectoria curricular.', 'flacso-uruguay'),
    ];
}
?>
<section id="fc-planificacion" class="fc-section" aria-labelledby="fc-planning-title">
    <h2 id="fc-planning-title"><?php echo esc_html($titulo); ?></h2>
    <div class="fc-documents">
        <?php foreach ($documentos as $documento) : ?>
            <div class="fc-document-row">
                <i class="bi <?php echo esc_attr($documento['icono']); ?>" aria-hidden="true"></i>
                <div>
                    <h3><?php echo esc_html($documento['titulo']); ?></h3>
                    <p><?php echo esc_html($documento['descripcion']); ?></p>
                </div>
                <a class="fc-button fc-secondary-button" data-fc-document="<?php echo esc_attr($documento['tipo']); ?>" href="<?php echo esc_url($documento['url']); ?>" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                    <?php echo esc_html($documento['accion']); ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
