<?php
/**
 * Título otorgado, menciones, niveles intermedios y articulaciones.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$carta = $args['carta'];
$academic = $carta['academic'];
$titulacion = $carta['titulacion'];
$articulaciones = $academic['articulaciones'] ?? [];
if (!$titulacion['titulo'] && !$titulacion['html'] && !$articulaciones) {
    return;
}
?>
<section class="fc-section" aria-labelledby="fc-titulacion-title">
    <h2 id="fc-titulacion-title"><?php esc_html_e('Qué título obtenés', 'flacso-uruguay'); ?></h2>
    <?php if ($titulacion['html'] !== '') : ?>
        <div class="fc-prose"><?php echo wp_kses_post($titulacion['html']); ?></div>
    <?php elseif ($titulacion['titulo'] !== '') : ?>
        <p>
            <?php
            printf(
                $titulacion['menciones']
                    /* translators: %s: título otorgado por la oferta. */
                    ? esc_html__('Según lo cursado, las personas egresadas reciben el título de %s con mención en:', 'flacso-uruguay')
                    /* translators: %s: título otorgado por la oferta. */
                    : esc_html__('Las personas egresadas reciben el título de %s.', 'flacso-uruguay'),
                '<strong>' . esc_html($titulacion['titulo']) . '</strong>'
            );
            ?>
        </p>
        <?php if ($titulacion['menciones']) : ?>
            <ul class="fc-mentions" role="list">
                <?php foreach ($titulacion['menciones'] as $mencion) : ?>
                    <li><i class="bi bi-bookmark-star" aria-hidden="true"></i> <?php echo esc_html($mencion); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <?php if ($titulacion['intermedios']) : ?>
            <h3><?php echo esc_html(_n('Título intermedio', 'Títulos intermedios', count($titulacion['intermedios']), 'flacso-uruguay')); ?></h3>
            <ul class="fc-prose">
                <?php foreach ($titulacion['intermedios'] as $intermedio) : ?>
                    <li>
                        <a href="<?php echo esc_url($intermedio['url']); ?>"><?php echo esc_html($intermedio['titulo']); ?></a>
                        <?php if ($intermedio['menciones']) : ?>
                            <span><?php echo esc_html(sprintf(
                                /* translators: %s: menciones de un título intermedio. */
                                __('con mención en %s', 'flacso-uruguay'),
                                implode(', ', $intermedio['menciones'])
                            )); ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>
    <?php if ($articulaciones) : ?>
        <?php get_template_part('template-parts/oferta/articulaciones', null, ['planes' => $articulaciones]); ?>
    <?php endif; ?>
</section>
