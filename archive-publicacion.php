<?php
/**
 * Catálogo del CPT Publicación. Los filtros viajan en la dirección y la consulta la arma el plugin.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !class_exists('FLACSO_Publicaciones') || !class_exists('FLACSO_Publicaciones_Catalogo')) {
    exit;
}

get_header();

$catalogo = get_post_type_archive_link('publicacion');
$filtros  = FLACSO_Publicaciones_Catalogo::filtros();
$opciones = FLACSO_Publicaciones_Catalogo::opciones();
$activos  = (bool) array_filter($filtros);
$total    = (int) $GLOBALS['wp_query']->found_posts;
$campos   = [
    'tipo'     => [__('Tipo', 'kadence-child-flacso'), __('Todos los tipos', 'kadence-child-flacso')],
    'area'     => [__('Área temática', 'kadence-child-flacso'), __('Todas las áreas', 'kadence-child-flacso')],
    'anio'     => [__('Año', 'kadence-child-flacso'), __('Todos los años', 'kadence-child-flacso')],
    'programa' => [__('Programa', 'kadence-child-flacso'), __('Todos los programas', 'kadence-child-flacso')],
];
?>
<<?php echo flacso_child_main_tag(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- main o div. ?> class="flacso-pubs" id="main">
    <div class="flacso-page-band">
        <?php
        get_template_part('template-parts/components/page-header', null, [
            'modifier'   => 'light',
            'breadcrumb' => [
                ['label' => __('Inicio', 'kadence-child-flacso'), 'url' => home_url('/')],
                ['label' => __('Publicaciones', 'kadence-child-flacso')],
            ],
            'title'      => __('Publicaciones', 'kadence-child-flacso'),
            'lede'       => __('Libros y otras publicaciones de FLACSO Uruguay.', 'kadence-child-flacso'),
        ]);
        ?>
        <?php if ($total || $activos) : ?>
            <form class="flacso-pubs__form" role="search" action="<?php echo esc_url($catalogo); ?>" method="get">
                <label class="flacso-search-label" for="publicaciones-buscar"><?php esc_html_e('Buscar publicaciones', 'kadence-child-flacso'); ?></label>
                <div class="flacso-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                    <input id="publicaciones-buscar" type="search" name="buscar" value="<?php echo esc_attr($filtros['buscar']); ?>" maxlength="100" placeholder="<?php esc_attr_e('Título, persona, ISBN o palabra clave', 'kadence-child-flacso'); ?>">
                </div>
                <div class="flacso-pubs__filters">
                    <?php foreach ($campos as $campo => [$etiqueta, $todos]) : ?>
                        <?php if ($opciones[$campo]) : ?>
                            <label>
                                <span><?php echo esc_html($etiqueta); ?></span>
                                <select name="<?php echo esc_attr($campo); ?>">
                                    <option value=""><?php echo esc_html($todos); ?></option>
                                    <?php foreach ($opciones[$campo] as $valor => $texto) : ?>
                                        <option value="<?php echo esc_attr((string) $valor); ?>"<?php echo (string) $valor === (string) $filtros[$campo] ? ' selected' : ''; ?>><?php echo esc_html($texto); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <button class="flacso-btn flacso-btn--cta" type="submit"><?php esc_html_e('Buscar', 'kadence-child-flacso'); ?></button>
                </div>
            </form>
        <?php endif; ?>
    </div>
    <div class="flacso-page-shell flacso-pubs__listing">
        <?php if ($total || $activos) : ?>
            <p class="flacso-pubs__status">
                <?php
                /* translators: %d: cantidad de publicaciones */
                echo esc_html(sprintf(_n('%d publicación', '%d publicaciones', $total, 'kadence-child-flacso'), $total));
                ?>
                <?php if ($activos) : ?>
                    <a href="<?php echo esc_url($catalogo); ?>"><?php esc_html_e('Quitar filtros', 'kadence-child-flacso'); ?></a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <?php if (have_posts()) : ?>
            <ul class="flacso-pubs__grid">
                <?php
                while (have_posts()) :
                    the_post();
                    get_template_part('template-parts/publicaciones/card', null, ['id' => get_the_ID(), 'heading' => 'h2']);
                endwhile;
                ?>
            </ul>
            <?php
            the_posts_pagination([
                'mid_size'           => 1,
                'prev_text'          => __('Anterior', 'kadence-child-flacso'),
                'next_text'          => __('Siguiente', 'kadence-child-flacso'),
                'screen_reader_text' => __('Páginas del catálogo', 'kadence-child-flacso'),
                'aria_label'         => __('Páginas del catálogo', 'kadence-child-flacso'),
            ]);
            ?>
        <?php elseif ($activos) : ?>
            <p><?php esc_html_e('Ninguna publicación coincide con la búsqueda. Probá con menos palabras o quitá algún filtro.', 'kadence-child-flacso'); ?></p>
        <?php else : ?>
            <p><?php esc_html_e('Todavía no hay publicaciones.', 'kadence-child-flacso'); ?></p>
        <?php endif; ?>
    </div>
</<?php echo flacso_child_main_tag(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- main o div. ?>>
<?php
get_footer();
