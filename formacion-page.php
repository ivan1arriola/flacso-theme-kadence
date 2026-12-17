<?php
/**
 * Vista principal del catálogo de Oferta Académica (/formacion/).
 *
 * Muestra el catálogo público de propuestas académicas de FLACSO Uruguay
 * (Doctorados, Maestrías, Especializaciones, Diplomados, Diplomas y Seminarios)
 * consumiendo directamente los CPTs canónicos.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$tipos_oferta = [
    'maestria'        => [
        'label'       => __('Maestrías', 'flacso-uruguay'),
        'url'         => home_url('/formacion/maestrias/'),
        'description' => __('Formación académica avanzada que profundiza en marcos teórico-metodológicos y promueve la investigación.', 'flacso-uruguay'),
    ],
    'especializacion' => [
        'label'       => __('Especializaciones', 'flacso-uruguay'),
        'url'         => home_url('/formacion/especializaciones/'),
        'description' => __('Profundización en el dominio de un tema o área profesional determinada.', 'flacso-uruguay'),
    ],
    'diplomado'       => [
        'label'       => __('Diplomados', 'flacso-uruguay'),
        'url'         => home_url('/formacion/diplomados/'),
        'description' => __('Trayectos formativos orientados a la actualización teórico-práctica.', 'flacso-uruguay'),
    ],
    'diploma'         => [
        'label'       => __('Diplomas', 'flacso-uruguay'),
        'url'         => home_url('/formacion/diplomas/'),
        'description' => __('Formación específica sobre temáticas contemporáneas de relevancia social.', 'flacso-uruguay'),
    ],
    'doctorado'       => [
        'label'       => __('Doctorados', 'flacso-uruguay'),
        'url'         => home_url('/formacion/doctorados/'),
        'description' => __('Máximo nivel de formación de posgrado orientado a la investigación original.', 'flacso-uruguay'),
    ],
];

// Obtener todas las ofertas publicadas
$ofertas_posts = get_posts([
    'post_type'      => 'oferta-academica',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
]);

$ofertas_por_tipo = [];
foreach ($tipos_oferta as $slug => $info) {
    $ofertas_por_tipo[$slug] = [];
}

foreach ($ofertas_posts as $post_obj) {
    $context = flacso_theme_get_offer_context((int) $post_obj->ID);
    if (empty($context)) {
        continue;
    }
    $tipo = $context['type'] ?: 'maestria';
    if (!isset($ofertas_por_tipo[$tipo])) {
        $ofertas_por_tipo[$tipo] = [];
    }
    $ofertas_por_tipo[$tipo][] = $context;
}

// Seminarios destacados
$seminarios = function_exists('flacso_theme_get_seminars_catalog')
    ? flacso_theme_get_seminars_catalog()
    : [];
?>

<<?php echo flacso_child_main_tag(); ?> id="main" class="site-main flacso-formacion-page">

    <div class="flacso-page-band">
            <?php
            get_template_part('template-parts/components/page-header', null, [
                'modifier' => 'light',
                'breadcrumb' => [
                    ['label' => __('Inicio', 'flacso-uruguay'), 'url' => home_url('/')],
                    ['label' => __('Oferta académica', 'flacso-uruguay')],
                ],
                'title' => __('Oferta Académica', 'flacso-uruguay'),
                'lede' => __('Propuestas de posgrado y formación continua en ciencias sociales, educación, género y políticas públicas.', 'flacso-uruguay'),
            ]);
            ?>

            <nav class="flacso-filter" aria-label="<?php esc_attr_e('Tipos de formación', 'flacso-uruguay'); ?>">
                <?php foreach ($tipos_oferta as $slug => $info) : ?>
                    <?php if (!empty($ofertas_por_tipo[$slug])) : ?>
                        <a href="#<?php echo esc_attr($slug); ?>" class="flacso-filter__item">
                            <?php echo esc_html($info['label']); ?>
                            <?php $nav_open = count(array_filter($ofertas_por_tipo[$slug], static fn($o) => !empty($o['registration']['is_open']))); ?>
                            <span class="flacso-filter__count"><?php echo esc_html($nav_open > 0 ? sprintf(__('%d con inscripción abierta', 'flacso-uruguay'), $nav_open) : sprintf(_n('%d propuesta', '%d propuestas', count($ofertas_por_tipo[$slug]), 'flacso-uruguay'), count($ofertas_por_tipo[$slug]))); ?></span>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <a href="<?php echo esc_url(home_url('/formacion/seminarios/')); ?>" class="flacso-filter__item">
                    <?php esc_html_e('Seminarios', 'flacso-uruguay'); ?>
                    <span class="flacso-filter__count"><?php esc_html_e('Formación continua', 'flacso-uruguay'); ?></span>
                </a>
            </nav>
    </div>

    <div class="flacso-page-shell flacso-formacion-catalog">

        <?php foreach ($tipos_oferta as $slug => $info) : ?>
            <?php if (!empty($ofertas_por_tipo[$slug])) : ?>
                <section id="<?php echo esc_attr($slug); ?>" class="flacso-formacion-group" aria-labelledby="heading-<?php echo esc_attr($slug); ?>">
                    <header class="flacso-formacion-group__header">
                        <div class="flacso-formacion-group__heading">
                            <h2 id="heading-<?php echo esc_attr($slug); ?>" class="flacso-formacion-group__title"><?php echo esc_html($info['label']); ?></h2>
                            <p class="flacso-formacion-group__description"><?php echo esc_html($info['description']); ?></p>
                        </div>
                        <a href="<?php echo esc_url($info['url']); ?>" class="flacso-formacion-group__more">
                            <?php
                            $label_lower = mb_strtolower((string) $info['label']);
                            $link_label = in_array($slug, ['diplomado', 'doctorado'], true)
                                ? sprintf(__('Ver todos los %s', 'flacso-uruguay'), $label_lower)
                                : sprintf(__('Ver todas las %s', 'flacso-uruguay'), $label_lower);
                            echo esc_html($link_label);
                            ?>
                        </a>
                    </header>

                    <?php flacso_child_academic_listing($ofertas_por_tipo[$slug]); ?>
                </section>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if (!empty($seminarios)) : ?>
            <section id="seminarios" class="flacso-formacion-group" aria-labelledby="heading-seminarios">
                <header class="flacso-formacion-group__header">
                    <h2 id="heading-seminarios" class="flacso-formacion-group__title"><?php esc_html_e('Seminarios', 'flacso-uruguay'); ?></h2>
                    <a href="<?php echo esc_url(home_url('/formacion/seminarios/')); ?>" class="flacso-formacion-group__more">
                        <?php esc_html_e('Ver todos los seminarios', 'flacso-uruguay'); ?>
                    </a>
                </header>

                <?php flacso_child_academic_grid(array_slice($seminarios, 0, 6)); ?>
            </section>
        <?php endif; ?>

    </div>

</<?php echo flacso_child_main_tag(); ?>>

<?php
get_footer();
