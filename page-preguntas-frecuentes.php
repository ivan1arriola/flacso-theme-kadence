<?php
/**
 * Página pública de preguntas frecuentes.
 *
 * El plugin administra el contenido y el tema solamente define su presentación.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

$faq_title = __('Preguntas frecuentes', 'kadence-child-flacso');
$faq_intro = __('Encontrá respuestas sobre la oferta educativa de FLACSO Uruguay.', 'kadence-child-flacso');

get_header();
?>
<<?php echo flacso_child_main_tag(); ?> class="flacso-faq-page" id="main">
    <div class="flacso-faq-page__band">
        <div class="flacso-faq-page__shell">
            <?php get_template_part('template-parts/components/page-header', null, [
                'modifier' => 'light',
                'title' => $faq_title,
                'lede' => $faq_intro,
                'breadcrumb' => [
                    ['label' => __('Inicio', 'kadence-child-flacso'), 'url' => home_url('/')],
                    ['label' => $faq_title],
                ],
            ]); ?>
        </div>
    </div>
    <div class="flacso-faq-page__shell flacso-faq-page__content">

        <?php
        if (class_exists('FLACSO_Preguntas_Frecuentes')) {
            echo FLACSO_Preguntas_Frecuentes::render([
                'id'           => 'faq-flacso',
                'titulo'       => $faq_title,
                'mostrar_encabezado' => false,
                'nivel_titulo' => 'h1',
            ]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        } elseif (current_user_can('manage_options')) {
            echo '<p class="flacso-faq__empty">'
                . esc_html__('El módulo de preguntas frecuentes no está disponible.', 'kadence-child-flacso')
                . '</p>';
        }
        ?>
    </div>
</<?php echo flacso_child_main_tag(); ?>>
<?php
get_footer();
