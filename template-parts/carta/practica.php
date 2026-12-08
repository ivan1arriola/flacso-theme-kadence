<?php
/**
 * Carta · Sección 04: información práctica (pagos, título, envíos, financiación).
 *
 * Presenta datos ya resueltos por flacso_theme_get_carta_view().
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

[
    'info_practica' => $info_practica,
] = $args['carta'];
?>
            <!-- INFORMACIÓN PRÁCTICA -->
            <section id="fc-practica" class="fc-section fc-info-important fc-major-section fc-major-section--practical">
                <header class="fc-major-heading">
                    <span class="fc-major-heading__kicker" aria-hidden="true">04</span>
                    <div>
                        <h2><?php esc_html_e('Información práctica', 'flacso-uruguay'); ?></h2>
                        <span class="fc-major-heading__rule" aria-hidden="true"></span>
                    </div>
                </header>

                <?php // Los ítems se editan en el plugin (FLACSO → Información práctica de la carta). ?>
                <div class="fc-info-list">
                    <?php foreach ($info_practica as $item) : ?>
                        <div class="fc-info-row">
                            <div class="fc-info-icon"><i class="bi <?php echo esc_attr($item['icono']); ?>" aria-hidden="true"></i></div>
                            <div><?php echo wp_kses_post($item['html']); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="fc-action-buttons">
                    <a href="https://flacso.edu.uy/convenios/" target="_blank" rel="noopener" aria-label="<?php esc_attr_e('Ver convenios de FLACSO Uruguay', 'flacso-uruguay'); ?>">
                        <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                        <?php esc_html_e('Ver convenios', 'flacso-uruguay'); ?>
                    </a>

                    <a href="https://flacso.edu.uy/formas-de-pago/" target="_blank" rel="noopener" aria-label="<?php esc_attr_e('Ver formas de pago de FLACSO Uruguay', 'flacso-uruguay'); ?>">
                        <i class="bi bi-credit-card" aria-hidden="true"></i>
                        <?php esc_html_e('Ver formas de pago', 'flacso-uruguay'); ?>
                    </a>
                </div>
            </section>
