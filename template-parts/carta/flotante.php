<?php
/**
 * Preinscripción flotante en pantallas pequeñas.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}
?>
<div class="fc-floating-cta" data-fc-floating-cta hidden>
    <?php get_template_part('template-parts/carta/cta', null, $args + ['cta_placement' => 'flotante']); ?>
</div>
