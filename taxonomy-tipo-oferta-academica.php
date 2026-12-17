<?php
/**
 * Template para el archivo de Taxonomía: Tipo de Oferta Académica.
 *
 * Muestra las ofertas académicas pertenecientes al tipo consultado
 * (Doctorados, Maestrías, Especializaciones, Diplomados, Diplomas)
 * utilizando el View Model canónico.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

$catalog_css = 'assets/css/formacion-page.css';
wp_enqueue_style(
    'flacso-formacion-page',
    get_stylesheet_directory_uri() . '/' . $catalog_css,
    ['flacso-taxonomy-oferta'],
    flacso_child_asset_version($catalog_css)
);
$term = get_queried_object();
if (!$term || !($term instanceof WP_Term)) {
    return;
}

$taxonomy_name = $term->name;
if (class_exists('FLACSO_Oferta_Academica') && method_exists('FLACSO_Oferta_Academica', 'tipos')) {
    $tipos = FLACSO_Oferta_Academica::tipos();
    if (isset($tipos[$term->slug])) {
        $taxonomy_name = $tipos[$term->slug];
    }
}

$archive_args = [
    'post_type'      => 'oferta-academica',
    'post_status'    => current_user_can('manage_options') ? ['publish', 'private'] : ['publish'],
    'posts_per_page' => -1,
    'no_found_rows'  => true,
    'tax_query'      => [
        [
            'taxonomy' => 'tipo-oferta-academica',
            'field'    => 'term_id',
            'terms'    => (int) $term->term_id,
        ],
    ],
];

$ofertas_query = new WP_Query($archive_args);
$offers_list = [];
foreach ($ofertas_query->posts as $offer_post) {
    $offers_list[] = flacso_theme_get_offer_context((int) $offer_post->ID);
}
$offers_list = array_filter($offers_list);

get_header();
?>

<<?php echo flacso_child_main_tag(); ?> class="flacso-taxonomy-oferta" id="main">
    <?php
    $term_lede = trim(wp_strip_all_tags((string) term_description()));
    $term_image_id = (int) get_term_meta((int) get_queried_object_id(), 'thumbnail_id', true);
    $lede_is_short = '' !== $term_lede && mb_strlen($term_lede) <= 260;
    ?>
    <div class="flacso-page-band">
    <?php
    get_template_part(
        'template-parts/components/page-header',
        null,
        [
            'breadcrumb' => [
                ['label' => __('Inicio', 'flacso-uruguay'), 'url' => home_url('/')],
                ['label' => __('Oferta académica', 'flacso-uruguay'), 'url' => home_url('/formacion/')],
                ['label' => $taxonomy_name],
            ],
            'modifier'   => 'light',
            'title'      => $taxonomy_name,
            'lede'       => $lede_is_short ? $term_lede : __('Conocé las propuestas disponibles. Revisá la duración, modalidad, fecha de inicio y requisitos de inscripción de cada programa.', 'flacso-uruguay'),
            'image_id'   => $term_image_id,
            'image_size' => 'flacso-seminario-4x5',
        ]
    );
    ?>
    </div>
    <div class="flacso-page-shell">

        <div id="flacso-listado-ofertas"></div>
        <?php if (!empty($offers_list)) : ?>
            <?php
            flacso_child_academic_listing($offers_list, 'h2', true, static fn(array $card): array => [
                'data-flacso-offer-click' => '1',
                'data-offer-title'        => $card['title'],
                'data-offer-status'       => $card['is_open'] ? 'inscripciones_abiertas' : 'proxima_apertura',
            ]);
            ?>
        <?php else : ?>
            <div class="col-12 text-center py-5">
                <h2 class="fw-bold"><?php esc_html_e('Próximamente', 'flacso-uruguay'); ?></h2>
                <p class="text-muted"><?php esc_html_e('En este momento no hay propuestas académicas listadas en esta categoría. Consultá esta página más adelante para ver las próximas aperturas.', 'flacso-uruguay'); ?></p>
            </div>
        <?php endif; ?>

        <?php
        $term_desc = term_description();
        if (!empty($term_desc) && !$lede_is_short) :
        ?>
            <div class="flacso-taxonomy-description-footer mt-5">
                <div class="flacso-content-box">
                    <?php echo wp_kses_post($term_desc); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</<?php echo flacso_child_main_tag(); ?>>

<script>
(function() {
    var termTitle = <?php echo wp_json_encode((string) single_term_title('', false)); ?>;

    if (typeof window.flacsoMetaTrack === 'function') {
        try {
            window.flacsoMetaTrack('ViewContent', {
                content_name: 'Listado: ' + termTitle,
                content_category: 'listado_ofertas',
                flacso_stage: 'listado_tipo_oferta'
            });
        } catch (e) {}
    }

    document.addEventListener('click', function(event) {
        var link = event.target.closest ? event.target.closest('a[data-flacso-offer-click]') : null;
        if (!link) return;

        var offerTitle = link.getAttribute('data-offer-title') || '';
        var offerStatus = link.getAttribute('data-offer-status') || '';

        if (typeof window.flacsoMetaTrackCustom === 'function') {
            try {
                window.flacsoMetaTrackCustom('OfertaAcademicaClick', {
                    content_name: offerTitle,
                    content_category: termTitle,
                    flacso_offer_status: offerStatus,
                    flacso_stage: 'click_desde_listado'
                });
            } catch (e) {}
        }
    }, true);
})();
</script>
<?php
get_footer();
