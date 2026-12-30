<?php
/**
 * Ficha del CPT Publicación. Cada sección aparece solo si tiene datos.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !class_exists('FLACSO_Publicaciones') || !class_exists('FLACSO_Publicaciones_Catalogo')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    if (post_password_required()) {
        echo '<' . flacso_child_main_tag() . ' class="flacso-page-shell flacso-pub__layout" id="main"><div>' . get_the_password_form() . '</div></' . flacso_child_main_tag() . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        continue;
    }
    $id           = get_the_ID();
    $pub          = FLACSO_Publicaciones_Catalogo::tarjeta($id);
    $titulo       = html_entity_decode($pub['titulo'], ENT_QUOTES, 'UTF-8');
    $firma        = FLACSO_Publicaciones_Catalogo::firma($id, true);
    $resena       = trim((string) apply_filters('the_content', get_the_content()));
    $recursos     = FLACSO_Publicaciones_Catalogo::recursos($id);
    $bibliografia = FLACSO_Publicaciones_Catalogo::bibliografia($id);
    $indice       = FLACSO_Publicaciones_Catalogo::indice($id);
    $creditos     = FLACSO_Publicaciones_Catalogo::creditos($id);
    $referencia   = wp_kses_post((string) FLACSO_Publicaciones::meta($id, 'referencia_bibliografica'));
    $vinculos     = FLACSO_Publicaciones_Catalogo::vinculos($id);
    $licencia     = FLACSO_Publicaciones_Catalogo::licencia($id);
    $relacionadas = FLACSO_Publicaciones_Catalogo::relacionadas($id);
    ?>
    <<?php echo flacso_child_main_tag(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- main o div. ?> class="flacso-pub" id="main">
        <div class="flacso-page-band">
            <?php
            get_template_part('template-parts/components/page-header', null, [
                'modifier'   => 'light',
                'breadcrumb' => [
                    ['label' => __('Inicio', 'kadence-child-flacso'), 'url' => home_url('/')],
                    ['label' => __('Publicaciones', 'kadence-child-flacso'), 'url' => get_post_type_archive_link('publicacion')],
                    ['label' => $titulo],
                ],
                'title'      => $titulo,
                'subtitle'   => $pub['subtitulo'],
                'facts'      => array_filter([$pub['tipo'], $pub['anio'] ? (string) $pub['anio'] : '']),
            ]);
            ?>
        </div>
        <div class="flacso-page-shell flacso-pub__layout">
            <div class="flacso-pub__aside">
                <?php
                if ($pub['tapa_id']) {
                    /* translators: %s: título de la publicación */
                    echo wp_get_attachment_image($pub['tapa_id'], 'large', false, ['class' => 'flacso-pub__cover', 'alt' => sprintf(__('Portada de %s', 'kadence-child-flacso'), $titulo), 'loading' => 'eager', 'sizes' => '(max-width: 767px) 280px, 300px']);
                }
                ?>
                <?php if ($recursos['principal']) : ?>
                    <a class="flacso-btn flacso-btn--cta" href="<?php echo esc_url($recursos['principal']['url']); ?>"><?php echo esc_html($recursos['principal']['texto']); ?></a>
                <?php endif; ?>
            </div>
            <div class="flacso-pub__body">
                <?php if ($firma !== '') : ?>
                    <p class="flacso-pub__by"><?php echo $firma; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- firma() escapa. ?></p>
                <?php endif; ?>
                <?php if ($resena !== '') : ?>
                    <div class="flacso-pub__summary"><?php echo $resena; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                <?php endif; ?>

                <?php if ($recursos['otros']) : ?>
                    <section aria-labelledby="pub-recursos">
                        <h2 id="pub-recursos"><?php esc_html_e('Más recursos', 'kadence-child-flacso'); ?></h2>
                        <ul class="flacso-pub__list">
                            <?php foreach ($recursos['otros'] as $recurso) : ?>
                                <li><a href="<?php echo esc_url($recurso['url']); ?>"><?php echo esc_html($recurso['texto']); ?></a><?php echo $recurso['descripcion'] !== '' ? '<br>' . esc_html($recurso['descripcion']) : ''; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <?php if ($indice) : ?>
                    <section aria-labelledby="pub-indice">
                        <h2 id="pub-indice"><?php esc_html_e('Índice', 'kadence-child-flacso'); ?></h2>
                        <?php foreach ($indice as $parte) : ?>
                            <?php if ($parte['titulo'] !== '') : ?>
                                <h3><?php echo esc_html($parte['titulo']); ?></h3>
                            <?php endif; ?>
                            <?php if ($parte['items']) : ?>
                                <ul class="flacso-pub__toc">
                                    <?php foreach ($parte['items'] as $item) : ?>
                                        <li>
                                            <div>
                                                <?php if ($item['url'] !== '') : ?>
                                                    <a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['titulo'] . ($item['peso'] !== '' ? " ({$item['peso']})" : '')); ?></a>
                                                <?php else : ?>
                                                    <?php echo esc_html($item['titulo']); ?>
                                                <?php endif; ?>
                                                <?php if ($item['autores'] !== '') : ?>
                                                    <span class="flacso-pub__toc-by"><?php echo esc_html($item['autores']); ?></span>
                                                <?php endif; ?>
                                                <?php if ($item['distincion'] !== '') : ?>
                                                    <span class="flacso-badge"><?php echo esc_html($item['distincion']); ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($item['paginas'] !== '') : ?>
                                                <span class="flacso-pub__toc-page"><span class="screen-reader-text"><?php esc_html_e('Página', 'kadence-child-flacso'); ?> </span><?php echo esc_html($item['paginas']); ?></span>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>

                <?php if ($bibliografia) : ?>
                    <section aria-labelledby="pub-datos">
                        <h2 id="pub-datos"><?php esc_html_e('Ficha bibliográfica', 'kadence-child-flacso'); ?></h2>
                        <dl class="flacso-pub__data">
                            <?php foreach ($bibliografia as [$etiqueta, $valor]) : ?>
                                <div>
                                    <dt><?php echo esc_html($etiqueta); ?></dt>
                                    <dd><?php echo $valor; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bibliografia() escapa. ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </section>
                <?php endif; ?>

                <?php if ($creditos['personas'] || $creditos['instituciones']) : ?>
                    <section aria-labelledby="pub-creditos">
                        <h2 id="pub-creditos"><?php esc_html_e('Créditos', 'kadence-child-flacso'); ?></h2>
                        <dl class="flacso-pub__data">
                            <?php foreach (array_merge($creditos['personas'], $creditos['instituciones']) as $credito) : ?>
                                <div>
                                    <dt><?php echo esc_html($credito[0]); ?></dt>
                                    <dd>
                                        <?php echo $credito[1]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- creditos() escapa. ?>
                                        <?php echo empty($credito[2]) ? '' : wp_get_attachment_image($credito[2], 'medium', false, ['class' => 'flacso-pub__logo', 'alt' => '', 'loading' => 'lazy']); ?>
                                    </dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </section>
                <?php endif; ?>

                <?php if ($referencia !== '') : ?>
                    <section aria-labelledby="pub-referencia">
                        <h2 id="pub-referencia"><?php esc_html_e('Cómo citar', 'kadence-child-flacso'); ?></h2>
                        <?php echo wpautop($referencia); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pasó por wp_kses_post(). ?>
                    </section>
                <?php endif; ?>

                <?php if ($vinculos) : ?>
                    <section aria-labelledby="pub-vinculos">
                        <h2 id="pub-vinculos"><?php esc_html_e('Formación vinculada', 'kadence-child-flacso'); ?></h2>
                        <ul class="flacso-pub__list">
                            <?php foreach ($vinculos as [$nombre, $url]) : ?>
                                <li><a href="<?php echo esc_url($url); ?>"><?php echo $nombre; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_the_title(). ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <?php if ($licencia['texto'] !== '' || $licencia['derechos'] !== '') : ?>
                    <section aria-labelledby="pub-licencia">
                        <h2 id="pub-licencia"><?php esc_html_e('Licencia y derechos', 'kadence-child-flacso'); ?></h2>
                        <?php if ($licencia['url'] !== '') : ?>
                            <p><a rel="license" href="<?php echo esc_url($licencia['url']); ?>"><?php echo esc_html($licencia['texto']); ?></a></p>
                        <?php elseif ($licencia['texto'] !== '') : ?>
                            <p><?php echo esc_html($licencia['texto']); ?></p>
                        <?php endif; ?>
                        <?php echo wpautop($licencia['derechos']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pasó por wp_kses_post(). ?>
                    </section>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($relacionadas) : ?>
            <section class="flacso-page-shell flacso-pub__related" aria-labelledby="pub-relacionadas">
                <h2 id="pub-relacionadas"><?php esc_html_e('Publicaciones relacionadas', 'kadence-child-flacso'); ?></h2>
                <ul class="flacso-pubs__grid">
                    <?php
                    foreach ($relacionadas as $relacionada) {
                        get_template_part('template-parts/publicaciones/card', null, ['id' => $relacionada, 'heading' => 'h3']);
                    }
                    ?>
                </ul>
            </section>
        <?php endif; ?>
    </<?php echo flacso_child_main_tag(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- main o div. ?>>
    <?php
endwhile;

get_footer();
