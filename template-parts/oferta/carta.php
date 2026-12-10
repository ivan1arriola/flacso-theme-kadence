<?php
/**
 * Carta de presentación de una oferta académica.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

// La directiva robots de la carta se resuelve en inc/open-graph.php.
$context = $args['context'] ?? [];
if (!$context && function_exists('flacso_theme_get_offer_context')) {
    $context = flacso_theme_get_offer_context((int) get_the_ID());
}
if (!$context) {
    return;
}

$carta = flacso_theme_get_carta_view($context);
$carta_args = ['carta' => $carta];
$carta_parte = static function (string $parte) use ($carta_args): void {
    get_template_part('template-parts/carta/' . $parte, null, $carta_args);
};

if (!$carta['inscripciones_abiertas']) :
    ?>
    <div id="primary" class="content-area flacso-carta-virtual">
        <<?php echo flacso_child_main_tag(); ?> id="main" class="site-main fc-page-container fc-closed" aria-labelledby="fc-carta-title">
            <h1 id="fc-carta-title"><?php echo esc_html($carta['titulo']); ?></h1>
            <p><?php esc_html_e('Las preinscripciones no están abiertas por el momento.', 'flacso-uruguay'); ?></p>
        </<?php echo flacso_child_main_tag(); ?>>
    </div>
    <?php
    return;
endif;

flacso_child_enqueue_carta_assets(true);
?>

<div id="primary" class="content-area flacso-carta-virtual"
    data-fc-offer-id="<?php echo esc_attr((string) $carta['post_id']); ?>"
    data-fc-offer-code="<?php echo esc_attr(function_exists('flacso_tracking_offer_code') ? flacso_tracking_offer_code((int) $carta['post_id']) : ''); ?>"
    data-fc-offer-title="<?php echo esc_attr($carta['titulo']); ?>"
    <?php if ($carta['inline_brand_styles'] !== '') : ?>style="<?php echo esc_attr($carta['inline_brand_styles']); ?>"<?php endif; ?>>
    <<?php echo flacso_child_main_tag(); ?> id="main" class="site-main" aria-labelledby="fc-carta-title">
        <?php $carta_parte('hero'); ?>
        <div class="fc-page-container fc-reading-layout">
            <div class="fc-reading-main">
                <?php $carta_parte('info-extra'); ?>
                <?php $carta_parte('planificacion'); ?>
                <?php $carta_parte('costos'); ?>
                <?php $carta_parte('convenios'); ?>
                <?php $carta_parte('practica'); ?>
                <?php $carta_parte('requisitos'); ?>
                <?php $carta_parte('titulacion'); ?>
                <?php get_template_part('template-parts/oferta/equipo', null, [
                    'academic' => $carta['academic'],
                    'program' => $context['program'] ?? [],
                    'instance' => $context['instance'] ?? [],
                    'is_carta' => true,
                ]); ?>
                <?php $carta_parte('contenido'); ?>
                <?php $carta_parte('confianza'); ?>
            </div>
            <?php $carta_parte('contacto'); ?>
        </div>
        <?php $carta_parte('flotante'); ?>
    </<?php echo flacso_child_main_tag(); ?>>
</div>
