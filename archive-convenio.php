<?php
/**
 * Archivo del CPT Convenio.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$lede    = (string) get_option('flacso_convenios_lede', '');
$benefit = (string) get_option('flacso_convenios_beneficio', '');
$how     = (string) get_option('flacso_convenios_como_pedirlo', '');

$convenios = new WP_Query([
    'post_type' => 'convenio',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'no_found_rows' => true,
]);

$items = [];
foreach ($convenios->posts as $convenio) {
    $title = html_entity_decode(wp_strip_all_tags(get_the_title($convenio)), ENT_QUOTES, 'UTF-8');
    $items[] = ['post' => $convenio, 'search' => trim(strtolower(remove_accents($title)))];
}
// Se ordena sin tildes ni mayúsculas para que «Área» quede en la A.
usort($items, static function (array $a, array $b): int {
    return strcmp($a['search'], $b['search']);
});
$groups = [];
foreach ($items as $item) {
    $groups[strtoupper(mb_substr($item['search'], 0, 1))][] = $item;
}
?>
<<?php echo flacso_child_main_tag(); ?> class="flacso-convenios-archive" id="main">
    <div class="flacso-convenios-band">
        <div class="flacso-wrap">
            <?php
            get_template_part('template-parts/components/page-header', null, [
                'modifier'   => 'light',
                'breadcrumb' => [
                    ['label' => __('Inicio', 'kadence-child-flacso'), 'url' => home_url('/')],
                    ['label' => __('Convenios', 'kadence-child-flacso')],
                ],
                'title'      => __('Convenios', 'kadence-child-flacso'),
                'lede'       => $lede,
            ]);
            ?>
            <?php if ($benefit !== '') : ?>
                <div class="flacso-convenios-benefit">
                    <div class="flacso-convenios-benefit__copy">
                        <p class="flacso-convenios-benefit__text"><?php echo esc_html($benefit); ?></p>
                        <?php if ($how !== '') : ?>
                            <p class="flacso-convenios-benefit__how"><?php echo esc_html($how); ?></p>
                        <?php endif; ?>
                    </div>
                    <a class="flacso-btn flacso-btn--cta" href="<?php echo esc_url(home_url('/formacion/')); ?>"><?php esc_html_e('Ver oferta académica', 'kadence-child-flacso'); ?></a>
                </div>
            <?php endif; ?>
            <?php if ($groups) : ?>
                <div class="flacso-convenios-search">
                    <div class="flacso-convenios-search__row">
                        <label for="convenios-search"><?php esc_html_e('Buscar institución', 'kadence-child-flacso'); ?></label>
                        <span class="flacso-convenios-search__status">
                            <span data-convenios-count aria-live="polite"></span>
                            <button class="flacso-convenios-search__clear" type="button" data-convenios-clear hidden><?php esc_html_e('Limpiar filtros', 'kadence-child-flacso'); ?></button>
                        </span>
                    </div>
                    <div class="flacso-convenios-search__control">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                        <input id="convenios-search" type="search" placeholder="<?php esc_attr_e('Nombre o sigla', 'kadence-child-flacso'); ?>" autocomplete="off" data-convenios-search>
                    </div>
                </div>
                <nav class="flacso-convenios-az" aria-label="<?php esc_attr_e('Filtrar por letra', 'kadence-child-flacso'); ?>">
                    <p class="flacso-convenios-az__label"><?php esc_html_e('Filtrar por letra', 'kadence-child-flacso'); ?></p>
                    <button class="flacso-convenios-az__toggle" type="button" aria-expanded="false" aria-controls="convenios-az-list" data-convenios-az-toggle>
                        <span data-convenios-az-toggle-text data-default="<?php esc_attr_e('Filtrar por letra', 'kadence-child-flacso'); ?>" data-selected="<?php esc_attr_e('Letra:', 'kadence-child-flacso'); ?>"><?php esc_html_e('Filtrar por letra', 'kadence-child-flacso'); ?></span>
                        <span aria-hidden="true">▾</span>
                    </button>
                    <ul id="convenios-az-list">
                        <?php foreach (range('A', 'Z') as $letter) : ?>
                            <li><button type="button" data-l="<?php echo esc_attr($letter); ?>" aria-pressed="false"<?php echo isset($groups[$letter]) ? '' : ' disabled'; ?>><?php echo esc_html($letter); ?></button></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>

    <div class="flacso-wrap flacso-convenios-listing">
        <?php if ($groups) : ?>
            <h2 id="convenios-listado" tabindex="-1"><?php esc_html_e('Instituciones con convenio', 'kadence-child-flacso'); ?></h2>
            <?php foreach ($groups as $letter => $group) : ?>
                <section class="flacso-convenios-group" data-letter="<?php echo esc_attr($letter); ?>">
                    <h3><?php echo esc_html($letter); ?></h3>
                    <ul class="flacso-convenios-grid">
                        <?php foreach ($group as $item) : ?>
                            <li class="flacso-convenio-card" data-search="<?php echo esc_attr($item['search']); ?>" data-letter="<?php echo esc_attr($letter); ?>">
                                <a href="<?php echo esc_url(get_permalink($item['post'])); ?>">
                                    <span class="flacso-convenio-card__logo"><?php echo get_the_post_thumbnail($item['post'], 'medium', ['alt' => '', 'loading' => 'lazy']); ?></span>
                                    <h4><?php echo esc_html(get_the_title($item['post'])); ?></h4>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
            <div class="flacso-convenios-empty" hidden data-convenios-empty>
                <h3><?php esc_html_e('No encontramos', 'kadence-child-flacso'); ?> «<span data-convenios-query></span>»</h3>
                <p><?php esc_html_e('Prueba con otra parte del nombre o con la sigla.', 'kadence-child-flacso'); ?></p>
                <button class="flacso-btn flacso-btn--outline" type="button" data-convenios-reset><?php esc_html_e('Limpiar búsqueda', 'kadence-child-flacso'); ?></button>
            </div>
        <?php else : ?>
            <div class="flacso-convenios-empty">
                <h2><?php esc_html_e('Todavía no hay convenios publicados', 'kadence-child-flacso'); ?></h2>
            </div>
        <?php endif; ?>
    </div>
</<?php echo flacso_child_main_tag(); ?>>
<?php
get_footer();
