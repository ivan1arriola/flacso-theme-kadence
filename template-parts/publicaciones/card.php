<?php
/**
 * Tarjeta de una publicación. Args: id, heading (h2 o h3).
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !class_exists('FLACSO_Publicaciones_Catalogo')) {
    exit;
}

/** @var array{id: int, heading: string} $args */
$pub    = FLACSO_Publicaciones_Catalogo::tarjeta((int) $args['id']);
$titulo = $args['heading'] === 'h3' ? 'h3' : 'h2';
$datos  = implode(', ', array_filter([$pub['tipo'], $pub['anio'] ? (string) $pub['anio'] : '']));
?>
<li class="flacso-pub-card">
    <div class="flacso-pub-card__cover"><?php echo $pub['tapa_id'] ? wp_get_attachment_image($pub['tapa_id'], 'large', false, ['alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 767px) 46vw, 270px']) : ''; ?></div>
    <<?php echo $titulo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- h2 o h3. ?> class="flacso-pub-card__title"><a href="<?php echo esc_url($pub['url']); ?>"><?php echo $pub['titulo']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_the_title(). ?></a></<?php echo $titulo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
    <?php if ($pub['subtitulo'] !== '') : ?>
        <p class="flacso-pub-card__subtitle"><?php echo esc_html($pub['subtitulo']); ?></p>
    <?php endif; ?>
    <?php if ($pub['firma'] !== '') : ?>
        <p class="flacso-pub-card__by"><?php echo $pub['firma']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- firma() escapa. ?></p>
    <?php endif; ?>
    <?php if ($datos !== '') : ?>
        <p class="flacso-pub-card__meta"><?php echo esc_html($datos); ?></p>
    <?php endif; ?>
</li>
