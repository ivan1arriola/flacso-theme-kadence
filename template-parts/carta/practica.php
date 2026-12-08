<?php
/**
 * Información práctica administrada en el tipo de contenido carta_info.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$items = $args['carta']['info_practica'];
if (!$items) {
    return;
}
?>
<section id="fc-practica" class="fc-section" aria-labelledby="fc-practica-title">
    <h2 id="fc-practica-title"><?php esc_html_e('Información práctica', 'flacso-uruguay'); ?></h2>
    <div class="fc-info-list fc-rows">
        <?php foreach ($items as $item) : ?>
            <div class="fc-info-row">
                <i class="bi <?php echo esc_attr($item['icono']); ?>" aria-hidden="true"></i>
                <div><?php echo wp_kses_post($item['html']); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
