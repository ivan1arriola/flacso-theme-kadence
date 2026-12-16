<?php
/**
 * Template para la página de Contacto.
 * Diseño: docs/diseno/contacto/especificacion.md (solo colores de la paleta de Kadence).
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$telefono   = get_theme_mod('flacso_contacto_telefono', '2481 7459');
$correo     = get_theme_mod('flacso_contacto_email', 'secretaria@flacso.edu.uy');
$direccion  = get_theme_mod('flacso_contacto_direccion', '8 de Octubre 2882, CP 11600, Montevideo');
$maps_url   = get_theme_mod('flacso_contacto_maps_url', 'https://maps.google.com/?q=FLACSO+Uruguay+8+de+Octubre+2882+Montevideo');
$embed_url  = get_theme_mod('flacso_contacto_embed_url', '');
$agenda_url = get_theme_mod('flacso_contacto_agenda_url', 'https://agenda.flacso.edu.uy/');

$contactos = function_exists('flacso_get_contactos') ? flacso_get_contactos() : array();

$telefono_tel = preg_replace('/\D/', '', $telefono);
?>

<<?php echo flacso_child_main_tag(); ?> class="flacso-contact-page" id="main">
    <div class="flacso-contact-band">
        <div class="flacso-contact-wrap">
            <?php
            get_template_part('template-parts/components/page-header', null, array(
                'modifier'   => 'light',
                'breadcrumb' => array(
                    array('label' => __('Inicio', 'kadence-child-flacso'), 'url' => home_url('/')),
                    array('label' => __('Contacto', 'kadence-child-flacso')),
                ),
                'title'      => __('Contacto', 'kadence-child-flacso'),
                'lede'       => __('Comunicate con Secretaría, enviá tu consulta o encontrá los datos de referencia de nuestras áreas.', 'kadence-child-flacso'),
            ));
            ?>
        </div>
    </div>

    <div class="flacso-contact-wrap flacso-contact-shell">
        <section class="flacso-contact-main" aria-label="Formulario y datos de contacto">
            <div class="flacso-contact-form-card">
                <div class="flacso-contact-section-head">
                    <h2>Formulario de consulta</h2>
                </div>

                <div class="flacso-contact-form-wrap">
                    <?php
                    if (function_exists('fc_render_form')) {
                        echo fc_render_form(array('titulo' => '', 'descripcion' => '', 'mostrar_encabezado' => false));
                    } else {
                        echo '<p class="flacso-contact-error">El formulario de consulta no está disponible en este momento.</p>';
                    }
                    ?>
                </div>
            </div>

            <aside class="flacso-contact-info-card" aria-label="Datos de Secretaría">
                <h2>Datos de contacto</h2>

                <dl class="flacso-contact-data-list">
                    <div class="flacso-contact-data">
                        <dt class="flacso-contact-data__label">Correo</dt>
                        <dd class="flacso-contact-data__value">
                            <a href="mailto:<?php echo esc_attr($correo); ?>"><?php echo esc_html($correo); ?></a>
                        </dd>
                    </div>

                    <div class="flacso-contact-data">
                        <dt class="flacso-contact-data__label">Teléfono</dt>
                        <dd class="flacso-contact-data__value">
                            <?php if ($telefono_tel) : ?>
                                <a href="tel:<?php echo esc_attr($telefono_tel); ?>"><?php echo esc_html($telefono); ?></a>
                            <?php else : ?>
                                <?php echo esc_html($telefono); ?>
                            <?php endif; ?>
                        </dd>
                    </div>

                    <div class="flacso-contact-data">
                        <dt class="flacso-contact-data__label">Dirección</dt>
                        <dd class="flacso-contact-data__value"><?php echo esc_html($direccion); ?></dd>
                    </div>
                </dl>

                <?php if ($maps_url || $agenda_url) : ?>
                    <div class="flacso-contact-actions">
                        <?php if ($maps_url) : ?>
                            <a class="flacso-contact-btn flacso-contact-btn--outline" href="<?php echo esc_url($maps_url); ?>" target="_blank" rel="noopener noreferrer">
                                Abrir en Google Maps
                            </a>
                        <?php endif; ?>

                        <?php if ($agenda_url) : ?>
                            <a class="flacso-contact-btn flacso-contact-btn--outline" href="<?php echo esc_url($agenda_url); ?>" target="_blank" rel="noopener noreferrer">
                                Agenda web
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </aside>
        </section>

        <?php if ($embed_url) : ?>
            <section class="flacso-contact-map-section" aria-labelledby="flacso-contact-map-title">
                <div class="flacso-contact-map-head">
                    <div>
                        <h2 id="flacso-contact-map-title">Visitá FLACSO Uruguay</h2>
                        <p><?php echo esc_html($direccion); ?></p>
                    </div>

                    <?php if ($maps_url) : ?>
                        <a class="flacso-contact-map-link" href="<?php echo esc_url($maps_url); ?>" target="_blank" rel="noopener noreferrer">
                            Ver recorrido
                        </a>
                    <?php endif; ?>
                </div>

                <div class="flacso-contact-map-frame">
                    <iframe
                        title="Ubicación de FLACSO Uruguay"
                        src="<?php echo esc_url($embed_url); ?>"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($contactos)) : ?>
            <section class="flacso-contact-directory" aria-labelledby="flacso-contact-directory-title">
                <div class="flacso-contact-directory-head">
                    <h2 id="flacso-contact-directory-title">Otros contactos</h2>
                    <p>Referencias específicas para consultas académicas, institucionales y administrativas.</p>
                </div>

                <div class="flacso-contact-directory-grid">
                    <?php foreach ($contactos as $item) : ?>
                        <?php
                        $area    = isset($item['area']) ? trim((string) $item['area']) : '';
                        $persona = isset($item['persona']) ? trim((string) $item['persona']) : '';
                        $email   = isset($item['email']) ? sanitize_email($item['email']) : '';
                        ?>
                        <article class="flacso-contact-directory-card">
                            <?php if ($area) : ?>
                                <h3><?php echo esc_html($area); ?></h3>
                            <?php endif; ?>

                            <?php if ($persona) : ?>
                                <p class="flacso-contact-directory-person"><?php echo esc_html($persona); ?></p>
                            <?php endif; ?>

                            <?php if ($email) : ?>
                                <a class="flacso-contact-directory-email" href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                            <?php else : ?>
                                <span class="flacso-contact-directory-empty">Correo no disponible</span>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</<?php echo flacso_child_main_tag(); ?>>

<?php
get_footer();
