<?php
/**
 * Enlace de preinscripción con el atributo usado por la medición.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}
?>
<a class="fc-button fc-primary-button" href="<?php echo esc_url($args['carta']['url_inscripcion']); ?>" data-flacso-preinscription-cta="1">
    <?php esc_html_e('Preinscribirme', 'flacso-uruguay'); ?>
</a>
