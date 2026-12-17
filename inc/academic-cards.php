<?php
/**
 * Listado académico: única traducción del View Model a la tarjeta (template-parts/components/academic-card.php).
 * Lo usan Formación, los listados por tipo y Seminarios.
 *
 * @package kadence-child-flacso
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Argumentos de la tarjeta a partir de flacso_theme_get_offer_context().
 *
 * @param array $context View Model de una oferta o un seminario.
 */
function flacso_child_academic_card_args( array $context ): array {
	$academic = (array) ( $context['academic'] ?? array() );
	$instance = (array) ( $context['instance'] ?? array() );

	$color = $academic['color_principal'] ?? '';
	if ( ! is_string( $color ) || '' === $color ) {
		$color = $academic['colores_presentacion']['principal'] ?? '';
	}
	$color = is_string( $color ) ? strtolower( trim( $color ) ) : '';

	$description = '';
	foreach ( array( 'presentacion', 'objetivo_general' ) as $field ) {
		$description = trim( wp_strip_all_tags( (string) ( $academic[ $field ] ?? '' ) ) );
		if ( '' !== $description ) {
			break;
		}
	}

	$start = (string) ( $instance['fecha_inicio'] ?? '' );
	$dates = (string) ( $instance['fechas_formateadas'] ?? '' );
	if ( '' === $dates && '' !== $start ) {
		$dates = flacso_theme_format_date_es( $start );
	}

	// Cero o vacío es «sin dato»: no se muestra.
	$amount = static function ( $value, string $one, string $many ): string {
		if ( ! is_numeric( $value ) || (float) $value <= 0 ) {
			return '';
		}
		return str_replace( '.', ',', (string) (float) $value ) . ' ' . ( 1.0 === (float) $value ? $one : $many );
	};
	$months = $amount( $academic['duracion_meses'] ?? '', __( 'mes', 'flacso-uruguay' ), __( 'meses', 'flacso-uruguay' ) );
	$length = array(
		$months,
		$amount( $academic['carga_horaria'] ?? '', __( 'hora', 'flacso-uruguay' ), __( 'horas', 'flacso-uruguay' ) ),
		// Los seminarios no tienen meses: ahí el dato que decide es el crédito.
		'' === $months ? $amount( $academic['creditos'] ?? '', __( 'crédito', 'flacso-uruguay' ), __( 'créditos', 'flacso-uruguay' ) ) : '',
	);

	$meta = array(
		array(
			'icon'     => 'bi-calendar3',
			'label'    => __( 'Inicio', 'flacso-uruguay' ),
			'text'     => $dates,
			'datetime' => $start,
		),
		array(
			'icon'  => 'bi-laptop',
			'label' => __( 'Modalidad', 'flacso-uruguay' ),
			'text'  => trim( wp_strip_all_tags( (string) ( $instance['modalidad'] ?? '' ) ) ),
		),
		array(
			'icon'  => 'bi-clock',
			'label' => __( 'Duración', 'flacso-uruguay' ),
			'text'  => implode( ', ', array_filter( $length ) ),
		),
	);

	return array(
		'title'       => (string) ( $context['title'] ?? '' ),
		'url'         => (string) ( $context['permalink'] ?? '' ),
		'type'        => (string) ( $context['type'] ?? '' ),
		'description' => wp_trim_words( $description, 22, '…' ),
		'image_id'    => (int) ( $context['thumbnail_id'] ?? 0 ),
		'image_url'   => (string) ( $context['thumbnail_url'] ?? '' ),
		'accent'      => preg_match( '/^#[0-9a-f]{6}$/', $color ) ? $color : '',
		'is_open'     => ! empty( $context['registration']['is_open'] ),
		'status'      => (string) ( $instance['estado'] ?? '' ),
		'meta'        => array_values( array_filter( $meta, static fn( array $item ): bool => '' !== $item['text'] ) ),
	);
}

/**
 * Imprime la grilla de tarjetas en el orden recibido.
 *
 * @param array[]       $contexts   View Models.
 * @param callable|null $link_attrs Recibe los argumentos de la tarjeta y devuelve atributos para su enlace.
 */
function flacso_child_academic_grid( array $contexts, ?callable $link_attrs = null ): void {
	echo '<div class="flacso-formacion-grid">';
	foreach ( $contexts as $context ) {
		$card = flacso_child_academic_card_args( $context );
		if ( $link_attrs ) {
			$card['link_attrs'] = $link_attrs( $card );
		}
		get_template_part( 'template-parts/components/academic-card', null, $card );
	}
	echo '</div>';
}

/**
 * Imprime las ofertas por fecha de inicio: primero las que reciben inscripciones, después el resto.
 *
 * @param array[]       $contexts   View Models.
 * @param string        $heading    Nivel del título de cada grupo: h2 o h3.
 * @param bool          $always     Rotula el grupo aunque haya uno solo.
 * @param callable|null $link_attrs Ver flacso_child_academic_grid().
 */
function flacso_child_academic_listing( array $contexts, string $heading = 'h3', bool $always = false, ?callable $link_attrs = null ): void {
	$start = static function ( array $context ): int {
		$date = (string) ( $context['instance']['fecha_inicio'] ?? '' );
		return '' !== $date ? (int) strtotime( $date ) : PHP_INT_MAX;
	};
	usort(
		$contexts,
		static fn( array $a, array $b ): int => array( $start( $a ), mb_strtolower( (string) $a['title'] ) ) <=> array( $start( $b ), mb_strtolower( (string) $b['title'] ) )
	);

	$is_open = static fn( array $context ): bool => ! empty( $context['registration']['is_open'] );
	$groups  = array_filter(
		array(
			'open'   => array_filter( $contexts, $is_open ),
			'closed' => array_filter( $contexts, static fn( array $context ): bool => ! $is_open( $context ) ),
		)
	);
	$heading = 'h2' === $heading ? 'h2' : 'h3';

	foreach ( $groups as $state => $items ) {
		echo '<div class="flacso-formacion-subgroup">';
		if ( $always || count( $groups ) > 1 ) {
			printf(
				'<div class="flacso-formacion-subgroup__header"><%1$s class="flacso-formacion-subgroup__title">%2$s</%1$s><span class="flacso-formacion-subgroup__count">%3$s</span>%4$s</div>',
				$heading, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- lista cerrada, arriba.
				esc_html( 'open' === $state ? __( 'Inscripciones abiertas', 'flacso-uruguay' ) : __( 'Sin inscripciones abiertas', 'flacso-uruguay' ) ),
				/* translators: %d: cantidad de propuestas. */
				esc_html( sprintf( _n( '%d propuesta', '%d propuestas', count( $items ), 'flacso-uruguay' ), count( $items ) ) ),
				'closed' === $state ? '<p class="flacso-formacion-subgroup__note">' . esc_html__( 'Podés consultar el plan de estudios y dejar tu consulta para la próxima convocatoria.', 'flacso-uruguay' ) . '</p>' : ''
			);
		}
		flacso_child_academic_grid( $items, $link_attrs );
		echo '</div>';
	}
}
