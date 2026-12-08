<?php
/**
 * Carta · Orientaciones y articulaciones.
 *
 * Las menciones y los títulos intermedios no se listan acá: ya van en el texto de titulación.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

[
    'academic' => $academic,
    'arr_orientaciones' => $arr_orientaciones,
] = $args['carta'];
?>
        <?php if (!empty($arr_orientaciones)) : ?>
            <section class="fc-specializations" aria-label="<?php esc_attr_e('Orientaciones de la propuesta', 'flacso-uruguay'); ?>">
                <div class="fc-specializations__inner">
                    <div class="fc-chip-block">
                        <p><?php esc_html_e('Orientaciones metodológicas:', 'flacso-uruguay'); ?></p>
                        <div class="fc-chip-grid">
                            <?php foreach ($arr_orientaciones as $orientacion) : ?>
                                <span><?php echo esc_html($orientacion); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($academic['articulaciones'])) : ?>
            <div class="fc-page-container">
                <?php get_template_part('template-parts/oferta/articulaciones', null, ['planes' => $academic['articulaciones']]); ?>
            </div>
        <?php endif; ?>
