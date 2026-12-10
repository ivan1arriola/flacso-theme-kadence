<?php
/**
 * Tabla de aranceles con sus columnas, nota y formas de pago.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH') || !isset($args['carta'])) {
    exit;
}

$carta = $args['carta'];
$columnas = [
    'uyu' => [__('Valor en $', 'flacso-uruguay'), __('residentes en Uruguay', 'flacso-uruguay')],
];
if ($carta['mostrar_precios_dolares']) {
    $columnas['usd'] = [__('Valor en U$S', 'flacso-uruguay'), __('residentes en el exterior', 'flacso-uruguay')];
}
$render_precio = static function (string $importe, bool $destacado): void {
    $texto = html_entity_decode($importe, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if ($destacado && preg_match('/^\s*(\d+\s+cuotas?\s+de)\s+((?:U?S?\$S?|UYU|USD)?\s*\d[\d.,]*)\s*$/iu', $texto, $cuota)) {
        echo '<span class="fc-pricing-quantity">' . esc_html($cuota[1]) . '</span> ';
        echo '<strong class="fc-pricing-amount">' . esc_html(trim($cuota[2])) . '</strong>';
        return;
    }
    echo wp_kses_post(preg_replace('/(U\$S|\$)\s+(?=\d)/u', '$1&nbsp;', $importe));
};
?>
<section class="fc-section fc-pricing-section" aria-labelledby="fc-pricing-title">
    <h2 id="fc-pricing-title"><?php esc_html_e('Costos y financiación', 'flacso-uruguay'); ?></h2>
    <div class="fc-pricing-wrapper">
        <?php if ($carta['precios_filas']) : ?>
            <table class="fc-pricing-table" role="table" aria-labelledby="fc-pricing-title">
                <thead role="rowgroup">
                    <tr role="row">
                        <th id="fc-price-concepto" role="columnheader" scope="col"><?php esc_html_e('Concepto', 'flacso-uruguay'); ?></th>
                        <?php foreach ($columnas as $codigo => [$etiqueta, $subtitulo]) : ?>
                            <th id="fc-price-<?php echo esc_attr($codigo); ?>" role="columnheader" scope="col">
                                <?php echo esc_html($etiqueta); ?>
                                <small><?php echo esc_html($subtitulo); ?></small>
                            </th>
                        <?php endforeach; ?>
                        <?php foreach ($carta['precios_columnas'] as $columna) : ?>
                            <th id="fc-price-extra-<?php echo esc_attr((string) $columna['id']); ?>" role="columnheader" scope="col"><?php echo esc_html((string) $columna['titulo']); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    <?php foreach ($carta['precios_filas'] as $row) :
                        $concepto = (string) ($row['concepto'] ?? $row['concept'] ?? '');
                        $detalle = (string) ($row['detalle'] ?? '');
                        $valores = [
                            'uyu' => (string) ($row['uyu'] ?? $row['uy'] ?? ''),
                            'usd' => (string) ($row['usd'] ?? $row['us'] ?? ''),
                        ];
                        $extras = is_array($row['extras'] ?? null) ? $row['extras'] : [];
                        ?>
                        <tr role="row"<?php if ($row['carta_destacada']) : ?> class="is-highlighted"<?php endif; ?>>
                            <th role="rowheader" scope="row" headers="fc-price-concepto">
                                <?php if ($row['carta_vigente']) : ?>
                                    <span class="fc-price-status"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> <?php esc_html_e('Vigente', 'flacso-uruguay'); ?></span>
                                <?php endif; ?>
                                <?php echo wp_kses_post($concepto); ?>
                                <?php if ($detalle !== '') : ?>
                                    <small class="fc-pricing-detail"><?php echo esc_html($detalle); ?></small>
                                <?php endif; ?>
                            </th>
                            <?php foreach ($columnas as $codigo => [$etiqueta, $subtitulo]) : ?>
                                <td role="cell" headers="fc-price-<?php echo esc_attr($codigo); ?>">
                                    <span class="fc-pricing-mobile-label" aria-hidden="true"><?php echo esc_html($etiqueta); ?></span>
                                    <?php $render_precio($valores[$codigo], $row['carta_destacada']); ?>
                                </td>
                            <?php endforeach; ?>
                            <?php foreach ($carta['precios_columnas'] as $columna) : ?>
                                <td role="cell" headers="fc-price-extra-<?php echo esc_attr((string) $columna['id']); ?>">
                                    <span class="fc-pricing-mobile-label" aria-hidden="true"><?php echo esc_html((string) $columna['titulo']); ?></span>
                                    <?php echo esc_html((string) ($extras[$columna['id']] ?? '')); ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p class="fc-pricing-empty"><?php esc_html_e('Consultá los costos con el contacto de la oferta.', 'flacso-uruguay'); ?></p>
        <?php endif; ?>
        <?php if ($carta['precios_nota'] !== '') : ?>
            <div class="fc-pricing-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <div><?php echo wp_kses_post($carta['precios_nota']); ?></div>
            </div>
        <?php endif; ?>
        <a class="fc-payment-link" href="<?php echo esc_url(home_url('/formas-de-pago/')); ?>" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-credit-card" aria-hidden="true"></i>
            <span><?php esc_html_e('Ver formas de pago', 'flacso-uruguay'); ?></span>
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
    <div class="fc-pricing-cta">
        <?php get_template_part('template-parts/carta/cta', null, $args + ['cta_placement' => 'costos']); ?>
    </div>
</section>
