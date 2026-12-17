<?php
/**
 * Página institucional. Conserva las acciones de contenido del tema padre.
 *
 * @package kadence-child-flacso
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// El color blanco del editor precede a los colores del tema en los bloques de texto.
$flacso_about_palette = static function ( string $content, array $block ): string {
    if ( ! class_exists( 'WP_HTML_Tag_Processor' )
        || ! in_array( $block['blockName'] ?? '', [ 'core/heading', 'core/paragraph' ], true )
    ) {
        return $content;
    }

    $html = new WP_HTML_Tag_Processor( $content );
    while ( $html->next_tag( [ 'class_name' => 'has-white-color' ] ) ) {
        $html->remove_class( 'has-white-color' );
        $html->add_class( 'has-palette-9-color' );
    }
    return $html->get_updated_html();
};

get_header();
if (function_exists('Kadence\\kadence')) {
    \Kadence\kadence()->print_styles( 'kadence-content' );
}
?>
<<?php echo esc_html(flacso_child_main_tag()); ?> id="main" class="flacso-about-page">
    <?php
    add_filter( 'render_block', $flacso_about_palette, 10, 2 );
    do_action( 'kadence_single' );
    remove_filter( 'render_block', $flacso_about_palette, 10 );
    ?>
</<?php echo esc_html(flacso_child_main_tag()); ?>>
<?php
get_footer();
