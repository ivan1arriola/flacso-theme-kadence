<?php
/**
 * Carrusel de los convenios publicados.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$beneficio = trim((string) get_option('flacso_convenios_beneficio', ''));
if ($beneficio === '') {
    return;
}

$convenios = get_posts([
    'post_type' => 'convenio',
    'post_status' => 'publish',
    'numberposts' => -1,
    'orderby' => 'title',
    'order' => 'ASC',
    'no_found_rows' => true,
]);
if (!$convenios) {
    return;
}

$como = trim((string) get_option('flacso_convenios_como_pedirlo', ''));
?>
<section class="fc-section fc-convenios" aria-labelledby="fc-convenios-title">
    <h2 id="fc-convenios-title"><?php esc_html_e('Descuento por convenio', 'flacso-uruguay'); ?></h2>
    <p><?php echo esc_html($beneficio); ?></p>
    <?php if ($como !== '') : ?>
        <p><?php echo esc_html($como); ?></p>
    <?php endif; ?>
    <div class="fc-convenios__viewport" data-fc-carousel tabindex="0" role="region" aria-labelledby="fc-convenios-title">
        <div class="fc-convenios__track">
            <ul class="fc-convenios__list" role="list">
                <?php foreach ($convenios as $convenio) : ?>
                    <?php $logo = get_the_post_thumbnail($convenio, 'medium', ['alt' => '', 'loading' => 'eager', 'decoding' => 'async', 'class' => 'no-lazyload']); ?>
                    <li class="fc-convenios__item<?php if ($logo !== '') : ?> fc-convenios__item--with-logo<?php endif; ?>">
                        <?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML de get_the_post_thumbnail. ?>
                        <span><?php echo esc_html(get_the_title($convenio)); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <a class="fc-button fc-secondary-button" href="<?php echo esc_url(home_url('/convenios/')); ?>" target="_blank" rel="noopener noreferrer">
        <?php esc_html_e('Ver todos los convenios', 'flacso-uruguay'); ?>
    </a>
</section>
