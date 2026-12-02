<?php
/**
 * Página individual del CPT Convenio.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $external_url = (string) get_post_meta(get_the_ID(), '_flacso_convenio_external_url', true);
    $content = trim((string) apply_filters('the_content', get_the_content()));
    $benefit = (string) get_option('flacso_convenios_beneficio', '');
    $how = (string) get_option('flacso_convenios_como_pedirlo', '');
    ?>
    <<?php echo flacso_child_main_tag(); ?> class="flacso-convenio-single" id="main">
        <div class="flacso-convenios-container">
            <nav class="flacso-convenios-breadcrumb" aria-label="<?php esc_attr_e('Navegación', 'kadence-child-flacso'); ?>">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Inicio', 'kadence-child-flacso'); ?></a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo esc_url(get_post_type_archive_link('convenio')); ?>"><?php esc_html_e('Convenios', 'kadence-child-flacso'); ?></a>
                <span aria-hidden="true">/</span>
                <span><?php the_title(); ?></span>
            </nav>

            <article class="flacso-convenio-single__card">
                <div class="flacso-convenio-single__logo">
                    <?php the_post_thumbnail('large', ['alt' => get_the_title()]); ?>
                </div>
                <div class="flacso-convenio-single__content">
                    <span class="flacso-convenios-eyebrow"><?php esc_html_e('Convenio institucional', 'kadence-child-flacso'); ?></span>
                    <h1><?php the_title(); ?></h1>
                    <?php if ($content !== '') : ?>
                        <div class="flacso-convenio-single__description"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                    <?php endif; ?>
                    <?php if ($benefit !== '') : ?>
                        <div class="flacso-convenio-benefit">
                            <div>
                                <h2><?php echo esc_html(sprintf(__('Beneficio para integrantes de %s', 'kadence-child-flacso'), get_the_title())); ?></h2>
                                <p class="flacso-convenios-benefit__text"><?php echo esc_html($benefit); ?></p>
                                <?php if ($how !== '') : ?>
                                    <p class="flacso-convenios-benefit__how"><?php echo esc_html($how); ?></p>
                                <?php endif; ?>
                            </div>
                            <a class="flacso-btn flacso-btn--cta" href="<?php echo esc_url(home_url('/formacion/')); ?>"><?php esc_html_e('Ver oferta académica', 'kadence-child-flacso'); ?></a>
                        </div>
                    <?php endif; ?>
                    <div class="flacso-convenio-single__actions">
                        <?php if ($external_url !== '') : ?>
                            <a class="flacso-btn flacso-btn--outline" href="<?php echo esc_url($external_url); ?>" target="_blank" rel="noopener noreferrer">
                                <?php esc_html_e('Visitar sitio web', 'kadence-child-flacso'); ?>
                                <span aria-hidden="true">↗</span>
                            </a>
                        <?php endif; ?>
                        <a class="flacso-convenio-button" href="<?php echo esc_url(get_post_type_archive_link('convenio')); ?>">
                            <span aria-hidden="true">←</span> <?php esc_html_e('Ver todos los convenios', 'kadence-child-flacso'); ?>
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </<?php echo flacso_child_main_tag(); ?>>
    <?php
endwhile;

get_footer();
