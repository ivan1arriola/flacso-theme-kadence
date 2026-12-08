<?php
/**
 * Presentación y desplegables con los detalles académicos.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$carta = $args['carta'];
$descripcion = trim((string) ($carta['academic']['descripcion_html'] ?? ''));
$detalles = $carta['detalles_academicos'];
$orientaciones = $carta['arr_orientaciones'];

if ($descripcion === '' && !$detalles && !$orientaciones) {
    return;
}
?>
<section class="fc-section" aria-labelledby="fc-overview-title">
    <h2 id="fc-overview-title"><?php esc_html_e('Sobre la propuesta', 'flacso-uruguay'); ?></h2>
    <?php if ($descripcion !== '') : ?>
        <div class="fc-prose fc-description"><?php echo wp_kses_post($descripcion); ?></div>
    <?php endif; ?>
    <?php if ($detalles || $orientaciones) : ?>
        <div class="fc-disclosures">
            <?php foreach ($detalles as $detalle) : ?>
                <details class="fc-disclosure">
                    <summary>
                        <i class="bi <?php echo esc_attr($detalle['icono']); ?>" aria-hidden="true"></i>
                        <span class="fc-disclosure__title"><?php echo esc_html($detalle['titulo']); ?></span>
                        <span class="fc-disclosure__toggle" aria-hidden="true"></span>
                    </summary>
                    <div class="fc-disclosure__body fc-prose"><?php echo wp_kses_post($detalle['html']); ?></div>
                </details>
            <?php endforeach; ?>
            <?php if ($orientaciones) : ?>
                <details class="fc-disclosure">
                    <summary>
                        <i class="bi bi-signpost-split" aria-hidden="true"></i>
                        <span class="fc-disclosure__title"><?php esc_html_e('Orientaciones metodológicas', 'flacso-uruguay'); ?></span>
                        <span class="fc-disclosure__toggle" aria-hidden="true"></span>
                    </summary>
                    <div class="fc-disclosure__body">
                        <ul class="fc-prose">
                            <?php foreach ($orientaciones as $orientacion) : ?>
                                <li><?php echo esc_html($orientacion); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </details>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
