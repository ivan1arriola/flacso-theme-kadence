<?php
/**
 * Tarjeta académica compartida (componente C4): oferta o seminario en Formación, los listados por tipo y Seminarios.
 * Estilos: assets/css/components/academic-card.css. Los argumentos los arma flacso_child_academic_card_args().
 *
 * Args: title, url, type (maestria, seminario…: define el texto del enlace), description, image_id, image_url, accent (#rrggbb, opcional), is_open, status (estado de la cohorte; finalizada/cancelada → «Sin convocatoria vigente»),
 * meta [[icon, label, text, datetime?]], link_attrs [atributo => valor] (aria-label, data-*).
 *
 * @package kadence-child-flacso
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args      = isset( $args ) && is_array( $args ) ? $args : array();
$title     = (string) ( $args['title'] ?? '' );
$accent    = (string) ( $args['accent'] ?? '' );
$is_open   = ! empty( $args['is_open'] );
$status    = sanitize_key( (string) ( $args['status'] ?? '' ) );
$closed    = ! $is_open && in_array( $status, array( 'finalizada', 'finalizado', 'cancelada', 'cancelado', 'cerrada', 'cerrado' ), true );
$image_url = (string) ( $args['image_url'] ?? '' );
$meta      = isset( $args['meta'] ) && is_array( $args['meta'] ) ? $args['meta'] : array();
$attrs     = isset( $args['link_attrs'] ) && is_array( $args['link_attrs'] ) ? $args['link_attrs'] : array();
$actions   = array(
	'maestria'        => __( 'Ver la maestría', 'flacso-uruguay' ),
	'especializacion' => __( 'Ver la especialización', 'flacso-uruguay' ),
	'diplomado'       => __( 'Ver el diplomado', 'flacso-uruguay' ),
	'diploma'         => __( 'Ver el diploma', 'flacso-uruguay' ),
	'doctorado'       => __( 'Ver el doctorado', 'flacso-uruguay' ),
	'seminario'       => __( 'Ver el seminario', 'flacso-uruguay' ),
);
?>
<a href="<?php echo esc_url( $args['url'] ?? '' ); ?>"
	class="flacso-formacion-card<?php echo '' !== $accent ? ' flacso-formacion-card--accented' : ''; ?>"
	<?php if ( '' !== $accent ) : ?>style="--offer-accent: <?php echo esc_attr( $accent ); ?>;"<?php endif; ?>
	<?php foreach ( $attrs as $name => $value ) : ?>
		<?php echo esc_attr( $name ); ?>="<?php echo esc_attr( $value ); ?>"
	<?php endforeach; ?>>
	<div class="flacso-formacion-card__media">
		<?php if ( '' !== $image_url ) : ?>
			<?php echo flacso_child_card_image_html( (int) ( $args['image_id'] ?? 0 ), $image_url, '', '(max-width: 720px) 40vw, 230px', array( 'class' => 'flacso-formacion-card__image', 'onerror' => "this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapa. ?>
			<div class="flacso-formacion-card__placeholder" style="display:none;">
				<i class="bi bi-mortarboard" aria-hidden="true"></i>
			</div>
		<?php else : ?>
			<div class="flacso-formacion-card__placeholder">
				<i class="bi bi-mortarboard" aria-hidden="true"></i>
			</div>
		<?php endif; ?>
	</div>
	<div class="flacso-formacion-card__body">
		<h3 class="flacso-formacion-card__title"><?php echo esc_html( $title ); ?></h3>
		<?php if ( ! empty( $args['description'] ) ) : ?>
			<p class="flacso-formacion-card__excerpt"><?php echo esc_html( $args['description'] ); ?></p>
		<?php endif; ?>
		<?php if ( $meta ) : ?>
			<div class="flacso-formacion-card__meta">
				<?php foreach ( $meta as $item ) : ?>
					<span class="flacso-formacion-card__meta-item">
						<i class="bi <?php echo esc_attr( $item['icon'] ?? '' ); ?>" aria-hidden="true"></i>
						<?php if ( ! empty( $item['label'] ) ) : ?>
							<span class="screen-reader-text"><?php echo esc_html( $item['label'] ); ?>:</span>
						<?php endif; ?>
						<?php if ( ! empty( $item['datetime'] ) ) : ?>
							<time datetime="<?php echo esc_attr( $item['datetime'] ); ?>"><?php echo esc_html( $item['text'] ?? '' ); ?></time>
						<?php else : ?>
							<span><?php echo esc_html( $item['text'] ?? '' ); ?></span>
						<?php endif; ?>
					</span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<div class="flacso-formacion-card__footer">
			<span class="flacso-formacion-card__status<?php echo $is_open ? ' is-open' : ( $closed ? ' is-closed' : '' ); ?>">
				<i class="bi <?php echo $is_open ? 'bi-check-circle-fill' : 'bi-clock-history'; ?>" aria-hidden="true"></i>
				<?php echo esc_html( $is_open ? __( 'Inscripciones abiertas', 'flacso-uruguay' ) : ( $closed ? __( 'Sin convocatoria vigente', 'flacso-uruguay' ) : __( 'Próxima apertura', 'flacso-uruguay' ) ) ); ?>
			</span>
			<span class="flacso-formacion-card__action">
				<?php echo esc_html( $actions[ $args['type'] ?? '' ] ?? __( 'Ver la propuesta', 'flacso-uruguay' ) ); ?>
			</span>
		</div>
	</div>
</a>
