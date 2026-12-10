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
<?php $carta_post_id = (int) $args['carta']['post_id']; ?>
<a class="fc-button fc-primary-button" href="<?php echo esc_url($args['carta']['url_inscripcion']); ?>" data-flacso-preinscription-cta="1"
    data-flacso-offer-code="<?php echo esc_attr(function_exists('flacso_tracking_offer_code') ? flacso_tracking_offer_code($carta_post_id) : ''); ?>"
    data-flacso-offer-type="oferta" data-flacso-offer-name="<?php echo esc_attr($args['carta']['titulo']); ?>"
    data-flacso-cta-placement="<?php echo esc_attr($args['cta_placement'] ?? 'carta'); ?>">
    <?php esc_html_e('Preinscribirme', 'flacso-uruguay'); ?>
</a>
