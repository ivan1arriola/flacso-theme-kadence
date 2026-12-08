<?php
/**
 * Requisitos de ingreso a la vista.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$requisitos = $args['carta']['academic']['requisitos_ingreso_html'] ?? '';
?>
<section class="fc-section" aria-labelledby="fc-requisitos-title">
    <h2 id="fc-requisitos-title"><?php esc_html_e('Requisitos de ingreso', 'flacso-uruguay'); ?></h2>
    <?php if ($requisitos !== '') : ?>
        <div class="fc-prose"><?php echo wp_kses_post($requisitos); ?></div>
    <?php else : ?>
        <ul class="fc-prose">
            <li><?php esc_html_e('Título de grado o formación terciaria equivalente en áreas afines.', 'flacso-uruguay'); ?></li>
            <li><?php esc_html_e('Currículum vitae actualizado.', 'flacso-uruguay'); ?></li>
            <li><?php esc_html_e('Copia de cédula de identidad o pasaporte vigente.', 'flacso-uruguay'); ?></li>
            <li><?php esc_html_e('Carta de motivación.', 'flacso-uruguay'); ?></li>
        </ul>
    <?php endif; ?>
</section>
