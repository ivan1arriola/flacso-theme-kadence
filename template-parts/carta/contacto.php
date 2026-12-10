<?php
/**
 * Panel de preinscripción y contacto.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$carta = $args['carta'];
$contacto = $carta['contacto'];
?>
<aside class="fc-sidebar" aria-labelledby="fc-contact-title">
    <div class="fc-sidebar__card">
        <div class="fc-sidebar__cta">
            <?php get_template_part('template-parts/carta/cta', null, $args + ['cta_placement' => 'sidebar']); ?>
        </div>
        <div class="fc-sidebar__contact">
            <h2 id="fc-contact-title"><?php esc_html_e('¿Dudas?', 'flacso-uruguay'); ?></h2>
            <div class="fc-contact-identity">
                <?php if ($contacto['foto_url'] !== '') : ?>
                    <img src="<?php echo esc_url($contacto['foto_url']); ?>" alt="" width="56" height="56" loading="lazy" decoding="async">
                <?php endif; ?>
                <div>
                    <strong><?php echo esc_html($contacto['nombre']); ?></strong>
                    <p><?php echo esc_html($contacto['rol']); ?></p>
                </div>
            </div>
            <ul class="fc-contact-links">
                <?php if ($contacto['correo'] !== '') : ?>
                    <li><a href="mailto:<?php echo esc_attr($contacto['correo']); ?>"><i class="bi bi-envelope" aria-hidden="true"></i> <?php echo esc_html($contacto['correo']); ?></a></li>
                <?php endif; ?>
                <li><a href="tel:+59824817459"><i class="bi bi-telephone" aria-hidden="true"></i> +598 2481 7459</a></li>
            </ul>
        </div>
        <?php if ($carta['oferta_url'] !== '') : ?>
            <a class="fc-sidebar__footer" href="<?php echo esc_url($carta['oferta_url']); ?>">
                <i class="bi bi-journal-text" aria-hidden="true"></i>
                <?php esc_html_e('Ver la propuesta completa', 'flacso-uruguay'); ?>
            </a>
        <?php endif; ?>
    </div>
</aside>
