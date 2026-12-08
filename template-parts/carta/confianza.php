<?php
/**
 * Información institucional de trayectoria y gestión académica.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$textos = $args['carta']['textos'];
$items = [
    [$textos['mas_info_trayectoria_titulo'], $textos['mas_info_trayectoria_html'], 'bi-award'],
    [$textos['mas_info_gestion_titulo'], $textos['mas_info_gestion_html'], 'bi-gear'],
];
$items = array_filter($items, static fn (array $item): bool => $item[0] !== '' && $item[1] !== '');
if (!$items) {
    return;
}
?>
<section id="fc-trust" class="fc-section" aria-labelledby="fc-trust-title">
    <h2 id="fc-trust-title"><?php echo esc_html($textos['mas_info_titulo_seccion'] ?: __('Más información', 'flacso-uruguay')); ?></h2>
    <div class="fc-rows">
        <?php foreach ($items as [$titulo, $html, $icono]) : ?>
            <article class="fc-info-row">
                <i class="bi <?php echo esc_attr($icono); ?>" aria-hidden="true"></i>
                <div>
                    <h3><?php echo esc_html($titulo); ?></h3>
                    <div class="fc-prose"><?php echo wp_kses_post($html); ?></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
