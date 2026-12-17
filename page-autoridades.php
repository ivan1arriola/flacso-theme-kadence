<?php
/**
 * Autoridades (/sobre-nosotros/autoridades/). El plugin aporta el contenido con [flacso_autoridades]; el tema, el encabezado.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
the_post();

$parent_id = (int) wp_get_post_parent_id(get_the_ID());
?>
<<?php echo esc_html(flacso_child_main_tag()); ?> class="flacso-authorities-page" id="main">
    <div class="flacso-page-band">
        <?php
        get_template_part('template-parts/components/page-header', null, [
            'modifier'   => 'light',
            'breadcrumb' => array_values(array_filter([
                ['label' => __('Inicio', 'flacso-uruguay'), 'url' => home_url('/')],
                $parent_id ? ['label' => get_the_title($parent_id), 'url' => get_permalink($parent_id)] : null,
                ['label' => __('Autoridades', 'flacso-uruguay')],
            ])),
            'title'      => __('Autoridades de FLACSO Uruguay', 'flacso-uruguay'),
            'lede'       => __('Conocé el equipo directivo, académico y administrativo de FLACSO Uruguay.', 'flacso-uruguay'),
        ]);
        ?>
    </div>
    <div class="flacso-page-shell">
        <?php the_content(); ?>
    </div>
</<?php echo esc_html(flacso_child_main_tag()); ?>>
<?php
get_footer();
