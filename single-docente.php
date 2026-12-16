<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();

    $docente_id       = get_the_ID();
    $prefijo_abrev    = (string) get_post_meta($docente_id, 'prefijo_abrev', true);
    $titulo_academico = (string) get_post_meta($docente_id, 'titulo_academico', true);
    $cargo            = (string) get_post_meta($docente_id, 'cargo', true);
    $roles            = class_exists('Docente_Meta') ? Docente_Meta::get_roles($docente_id) : ['docente'];
    $nombre           = (string) get_post_meta($docente_id, 'nombre', true);
    $apellido         = (string) get_post_meta($docente_id, 'apellido', true);
    $cv_raw           = (string) get_post_meta($docente_id, 'cv', true);

    $nombre_completo = function_exists('dp_nombre_completo')
        ? dp_nombre_completo($docente_id, true)
        : get_the_title($docente_id);

    // Si no hay prefijo en el nombre completo pero existe el abreviado, lo agregamos
    if ($prefijo_abrev && strpos($nombre_completo, $prefijo_abrev) === false) {
        $nombre_completo = $prefijo_abrev . ' ' . $nombre_completo;
    }

    $iniciales = function_exists('dp_iniciales')
        ? dp_iniciales($nombre, $apellido, 'DP')
        : strtoupper(substr($nombre_completo, 0, 2));

    if (in_array('administrativo', $roles, true) && !in_array('docente', $roles, true)) {
        $archive_url   = home_url('/equipo/administrativo/');
        $archive_label = __('Equipo Administrativo', 'flacso-uruguay');
    } elseif (in_array('docente', $roles, true) && !in_array('administrativo', $roles, true)) {
        $archive_url   = home_url('/equipo/docentes/');
        $archive_label = __('Cuerpo Docente', 'flacso-uruguay');
    } else {
        $archive_url   = home_url('/equipo/');
        $archive_label = __('Equipo FLACSO', 'flacso-uruguay');
    }

    $docente_redes = function_exists('dp_get_docente_socials') ? dp_get_docente_socials($docente_id) : [];

    ?>

    <<?php echo flacso_child_main_tag(); ?> class="flacso-docente-page" id="main">
        <div class="flacso-page-band">
            <?php
            get_template_part('template-parts/components/page-header', null, [
                'modifier'    => 'light',
                'breadcrumb'  => array_values(array_filter([
                    ['label' => __('Inicio', 'flacso-uruguay'), 'url' => home_url('/')],
                    ['label' => __('Equipo', 'flacso-uruguay'), 'url' => home_url('/equipo/')],
                    $archive_url !== home_url('/equipo/') ? ['label' => $archive_label, 'url' => $archive_url] : null,
                    ['label' => $nombre_completo],
                ])),
                'title'       => $nombre_completo,
                'lede'        => implode('. ', array_filter([$cargo, $titulo_academico])),
                'facts'       => array_values(array_filter([
                    in_array('docente', $roles, true) ? __('Cuerpo Docente', 'flacso-uruguay') : '',
                    in_array('administrativo', $roles, true) ? __('Equipo de Gestión / Administrativo', 'flacso-uruguay') : '',
                ])),
                'image_id'    => (int) get_post_thumbnail_id($docente_id),
                'image_size'  => 'medium',
                'image_sizes' => '200px',
                'initials'    => $iniciales,
            ]);
            ?>
        </div>
        <div class="flacso-page-shell docente-content">

            <div class="docente-grid">
                <!-- Columna Principal: CV -->
                <div class="docente-main">
                    <section class="docente-card profile-section">
                        <div class="card-header">
                            <h2><?php esc_html_e('Trayectoria Profesional', 'flacso-uruguay'); ?></h2>
                        </div>
                        <div class="cv-content">
                            <?php if ($cv_raw) : ?>
                                <?php echo wp_kses_post(wpautop($cv_raw)); ?>
                            <?php else : ?>
                                <p class="empty-state"><?php esc_html_e('No hay información de trayectoria disponible para este perfil.', 'flacso-uruguay'); ?></p>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>

                <!-- Sidebar: Redes y Enlaces -->
                <aside class="docente-sidebar">
                    <?php if (!empty($docente_redes)) : ?>
                        <section class="docente-card contact-section">
                            <div class="card-header">
                                <h2><?php esc_html_e('Redes y Enlaces', 'flacso-uruguay'); ?></h2>
                            </div>
                            <div class="social-grid">
                                <?php foreach ($docente_redes as $red) :
                                    $url = $red['url'] ?? '';
                                    if (!$url) continue;
                                    $label = !empty($red['label']) ? $red['label'] : __('Perfil', 'flacso-uruguay');
                                ?>
                                    <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer" class="flacso-btn flacso-btn--outline">
                                        <?php echo esc_html($label); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php if (current_user_can('edit_post', $docente_id)) : ?>
                        <div class="docente-card">
                            <p><?php esc_html_e('Estás viendo este perfil como administrador.', 'flacso-uruguay'); ?></p>
                            <a href="<?php echo esc_url(get_edit_post_link()); ?>" class="flacso-btn flacso-btn--outline"><?php esc_html_e('Editar en WordPress', 'flacso-uruguay'); ?></a>
                        </div>
                    <?php endif; ?>
                </aside>
            </div>
        </div>
    </<?php echo flacso_child_main_tag(); ?>>

<?php
endwhile;
get_footer();
