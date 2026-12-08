<?php
/**
 * Portada y datos de la cohorte.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$carta = $args['carta'];
$edicion = trim($carta['abreviacion'] . ' ' . $carta['anio']);
$tipo_edicion = implode(' · ', array_filter([$carta['tipo_oferta'], $edicion]));
$distintivos = [
    'badge_mec' => 'bi-award-fill',
    'badge_apostilla' => 'bi-globe-americas',
    'badge_red' => 'bi-globe',
];
$datos = [
    [__('Próximo inicio', 'flacso-uruguay'), $carta['proximo_inicio'], 'bi-calendar-event'],
    [__('Duración', 'flacso-uruguay'), $carta['duracion'], 'bi-clock-history'],
    [__('Modalidad', 'flacso-uruguay'), $carta['modalidad'], 'bi-laptop'],
    [__('Edición', 'flacso-uruguay'), $carta['cohorte_label'] ?: $carta['anio'], 'bi-layers'],
];
$cover = $carta['thumbnail_id'] > 0 ? wp_get_attachment_image($carta['thumbnail_id'], 'large', false, [
    'alt' => '',
    'loading' => 'eager',
    'fetchpriority' => 'high',
    'decoding' => 'async',
    'sizes' => '(min-width: 992px) 260px, (min-width: 768px) 240px, (min-width: 400px) 360px, calc(100vw - 32px)',
]) : '';
?>
<header class="fc-hero">
    <div class="fc-brand-band">
        <div class="fc-page-container fc-brand-band__inner">
            <span><i class="bi bi-stars" aria-hidden="true"></i> <?php echo esc_html(flacso_theme_brand_slogan()); ?></span>
            <span><?php echo esc_html($tipo_edicion); ?></span>
        </div>
    </div>

    <div class="fc-page-container fc-hero__inner">
        <?php if ($cover !== '' || $carta['thumbnail_url'] !== '') : ?>
            <div class="fc-cover-card">
                <?php if ($cover !== '') : ?>
                    <?php echo $cover; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML de wp_get_attachment_image. ?>
                <?php else : ?>
                    <img src="<?php echo esc_url($carta['thumbnail_url']); ?>" alt="" width="360" height="202" loading="eager" fetchpriority="high" decoding="async">
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="fc-hero__copy">
            <h1 id="fc-carta-title"><?php echo esc_html($carta['titulo']); ?></h1>
            <?php if ($carta['hay_distintivos']) : ?>
                <ul class="fc-certifications">
                    <?php foreach ($distintivos as $clave => $icono) : ?>
                        <?php if ($carta['textos'][$clave] !== '') : ?>
                            <li><i class="bi <?php echo esc_attr($icono); ?>" aria-hidden="true"></i> <?php echo esc_html($carta['textos'][$clave]); ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <?php get_template_part('template-parts/carta/cta', null, $args); ?>
        </div>
    </div>

    <div class="fc-facts">
        <dl class="fc-page-container fc-facts__inner">
            <?php foreach ($datos as [$nombre, $valor, $icono]) : ?>
                <div>
                    <dt><i class="bi <?php echo esc_attr($icono); ?>" aria-hidden="true"></i> <?php echo esc_html($nombre); ?></dt>
                    <dd><?php echo esc_html($valor); ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </div>
</header>
