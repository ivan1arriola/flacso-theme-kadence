<?php
/**
 * Requisitos de ingreso a la vista.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$requisitos = trim((string) ($args['carta']['academic']['requisitos_ingreso_html'] ?? ''));
if ($requisitos === '') {
    return;
}
?>
<section class="fc-section" aria-labelledby="fc-requisitos-title">
    <h2 id="fc-requisitos-title"><?php esc_html_e('Requisitos de ingreso', 'flacso-uruguay'); ?></h2>
    <div class="fc-prose"><?php echo wp_kses_post($requisitos); ?></div>
</section>
