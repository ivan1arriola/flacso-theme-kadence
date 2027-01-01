<?php
/**
 * Modelo de vista de la carta de presentación de una Oferta Académica.
 *
 * Reúne en un solo lugar las reglas de visibilidad, los valores por defecto y
 * los textos institucionales que usa la carta, a partir del contexto de
 * `flacso_theme_get_offer_context()` y de los ajustes del plugin
 * (`FLACSO_Carta_Settings`). Las plantillas de `template-parts/carta/` solo
 * presentan lo que este modelo les entrega.
 *
 * @package kadence-child-flacso
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Color de presentación de la oferta y variables CSS derivadas.
 *
 * @param array<string,mixed> $context
 * @param array<string,mixed> $academic
 */
function flacso_theme_carta_brand_styles(array $context, array $academic, int $post_id): string {
    if (!function_exists('flacso_child_contrast_ink')) {
        require_once __DIR__ . '/color-contrast.php';
    }

    $raw_color = '';
    if (!empty($academic['color_principal']) && is_string($academic['color_principal'])) {
        $raw_color = trim($academic['color_principal']);
    } elseif (!empty($academic['colores_presentacion']['principal']) && is_string($academic['colores_presentacion']['principal'])) {
        $raw_color = trim($academic['colores_presentacion']['principal']);
    } elseif (!empty($context['color_principal']) && is_string($context['color_principal'])) {
        $raw_color = trim($context['color_principal']);
    } else {
        $meta_colores = get_post_meta($post_id, 'colores_presentacion', true);
        if (is_array($meta_colores) && !empty($meta_colores['principal']) && is_string($meta_colores['principal'])) {
            $raw_color = trim($meta_colores['principal']);
        }
    }

    if (!preg_match('/^#[0-9a-fA-F]{6}$/', $raw_color)) {
        return '';
    }

    $brand_hex = strtolower($raw_color);
    return sprintf(
        '--fc-brand: %s; --fc-brand-contrast: %s;',
        $brand_hex,
        flacso_child_contrast_ink($brand_hex)
    );
}

/**
 * Textos institucionales de la carta, según los ajustes del plugin.
 *
 * Cada texto ya viene resuelto para esta oferta: es vacío cuando su regla de
 * visibilidad (FLACSO_Carta_Settings::applies) no se cumple o cuando quien lo
 * edita lo dejó vacío. Las plantillas solo preguntan `!== ''`.
 *
 * @param array<string,mixed> $academic
 * @return array<string,string>
 */
function flacso_theme_carta_texts(string $anio, array $academic): array {
    $text = static function (string $key) use ($anio, $academic): string {
        return class_exists('FLACSO_Carta_Settings')
            ? FLACSO_Carta_Settings::visible_text($key, $academic, ['{anio}' => $anio])
            : '';
    };

    return [
        'badge_mec' => $text('carta_badge_mec'),
        'badge_apostilla' => $text('carta_badge_apostilla'),
        'badge_red' => $text('carta_badge_red'),

        'mas_info_titulo_seccion' => $text('carta_mas_info_section_title'),
        'mas_info_trayectoria_titulo' => $text('carta_mas_info_trayectoria_title'),
        'mas_info_trayectoria_html' => $text('carta_mas_info_trayectoria_html'),
        'mas_info_gestion_titulo' => $text('carta_mas_info_gestion_title'),
        'mas_info_gestion_html' => $text('carta_mas_info_gestion_html'),

        'contacto_nombre' => $text('carta_contacto_nombre'),
        'contacto_rol' => $text('carta_contacto_rol'),
    ];
}

/**
 * Devuelve solo los aranceles aplicables hoy, con fecha local.
 *
 * Las filas sin fechas siguen visibles por compatibilidad con tablas anteriores.
 *
 * @param array<int,mixed> $filas
 * @return array<int,array<string,mixed>>
 */
function flacso_theme_carta_precio_filas(array $filas, string $hoy): array {
    $visibles = [];
    $hay_fechas = false;
    foreach ($filas as $fila) {
        if (!is_array($fila)) {
            continue;
        }
        $desde = (string) ($fila['vigente_desde'] ?? '');
        $hasta = (string) ($fila['vigente_hasta'] ?? '');
        $con_fechas = $desde !== '' || $hasta !== '';
        $hay_fechas = $hay_fechas || $con_fechas;
        $fila['carta_vigente'] = $con_fechas
            && ($desde === '' || $desde <= $hoy)
            && ($hasta === '' || $hoy <= $hasta);

        // Las promociones vencidas o futuras no se renderizan en la carta pública.
        if (!$con_fechas || $fila['carta_vigente']) {
            $visibles[] = $fila;
        }
    }

    foreach ($visibles as &$fila) {
        $fila['carta_destacada'] = $hay_fechas
            ? $fila['carta_vigente']
            : (!empty($fila['destacada']) || !empty($fila['highlight']));
    }
    unset($fila);
    return $visibles;
}

/**
 * Respeta la titulación manual y estructura la titulación automática.
 *
 * @param array<string,mixed> $academic
 * @return array{titulo:string,html:string,menciones:array,intermedios:array}
 */
function flacso_theme_carta_titulacion(int $post_id, string $titulo, array $academic): array {
    $html = trim((string) ($academic['titulos_certificaciones_html'] ?? ''));
    $manual = filter_var(get_post_meta($post_id, 'titulacion_manual', true), FILTER_VALIDATE_BOOLEAN);
    if ($manual || ($html !== '' && !is_callable(['FLACSO_Oferta_Academica', 'titulacion_html']))) {
        return ['titulo' => '', 'html' => $html, 'menciones' => [], 'intermedios' => []];
    }

    $titulo_otorgado = trim((string) get_post_meta($post_id, 'titulo_otorgado', true));
    $menciones = array_values(array_filter(array_map('sanitize_text_field', (array) ($academic['menciones'] ?? []))));
    $intermedios = $academic['titulos_intermedios'] ?? [];
    foreach ($intermedios as &$intermedio) {
        $titulo_intermedio = trim((string) get_post_meta((int) $intermedio['oferta_id'], 'titulo_otorgado', true));
        if ($titulo_intermedio !== '') {
            $intermedio['titulo'] = $titulo_intermedio;
        }
    }
    unset($intermedio);

    return [
        'titulo' => $titulo_otorgado ?: $titulo,
        'html' => '',
        'menciones' => $menciones,
        'intermedios' => $intermedios,
    ];
}

/**
 * Contacto académico de la carta.
 *
 * Orden: persona elegida en Coordinación académica (con su rol y correo);
 * si no hay, el primer integrante de un grupo "asistencia" o "coordinación";
 * si tampoco, el correo propio de la oferta. Nunca un correo global de inscripciones.
 *
 * @param array<string,mixed> $academic
 * @param array<string,string> $textos Resultado de flacso_theme_carta_texts().
 * @return array{nombre:string,rol:string,correo:string,foto_url:string}
 */
function flacso_theme_carta_contact(array $academic, array $textos): array {
    $correo_oferta = sanitize_email(trim((string) ($academic['correo'] ?? '')));
    $docente_id = absint($academic['asistente_academica_docente_id'] ?? 0);
    $rol = trim((string) ($academic['asistente_academica_rol'] ?? ''));
    $correo = trim((string) ($academic['asistente_academica_correo'] ?? ''));

    $docente = $docente_id > 0 ? get_post($docente_id) : null;

    if (!$docente && !empty($academic['equipos']) && is_array($academic['equipos'])) {
        foreach ($academic['equipos'] as $equipo) {
            $nombre_equipo = mb_strtolower((string) ($equipo['nombre'] ?? ''));
            if ((strpos($nombre_equipo, 'asistent') !== false || strpos($nombre_equipo, 'coordinaci') !== false) && !empty($equipo['docentes'])) {
                $primero = is_array($equipo['docentes'][0]) ? ($equipo['docentes'][0]['id'] ?? 0) : $equipo['docentes'][0];
                if ($primero) {
                    $docente = get_post(absint($primero));
                    if ($rol === '') {
                        $rol = (string) ($equipo['nombre'] ?? '');
                    }
                    break;
                }
            }
        }
    }

    $nombre = '';
    $foto_url = '';
    if ($docente && $docente->post_type === 'docente') {
        $meta = get_post_meta($docente->ID);
        $prefijo = !empty($meta['prefijo_abrev'][0]) ? trim((string) $meta['prefijo_abrev'][0]) : '';
        $titulo = get_the_title($docente->ID);
        if (function_exists('dp_strip_prefix_from_name')) {
            $titulo = dp_strip_prefix_from_name($titulo, $prefijo);
        }
        $nombre = ($prefijo ? $prefijo . ' ' : '') . $titulo;
        $foto_url = get_the_post_thumbnail_url($docente->ID, 'medium') ?: '';
        if ($correo === '' && !empty($meta['correo'][0])) {
            $correo = trim((string) $meta['correo'][0]);
        }
    } else {
        $nombre = $textos['contacto_nombre'] !== '' ? $textos['contacto_nombre'] : __('Inscripciones FLACSO Uruguay', 'flacso-uruguay');
        $rol = $rol !== '' ? $rol : ($textos['contacto_rol'] !== '' ? $textos['contacto_rol'] : __('Asistencia Académica', 'flacso-uruguay'));
    }

    return [
        'nombre' => $nombre,
        'rol' => $rol !== '' ? $rol : __('Asistente Académica', 'flacso-uruguay'),
        'correo' => $correo !== '' ? sanitize_email($correo) : $correo_oferta,
        'foto_url' => $foto_url,
    ];
}

/**
 * @param array<string,mixed> $context Resultado de flacso_theme_get_offer_context().
 * @return array<string,mixed>
 */
function flacso_theme_get_carta_view(array $context): array {
    $post_id = (int) $context['offer_id'];
    $academic = $context['academic'] ?? [];
    $instance = $context['instance'] ?? [];
    $registration = $context['registration'] ?? [];

    $anio = !empty($instance['anio_inicio'])
        ? (string) $instance['anio_inicio']
        : (!empty($instance['fecha_inicio']) ? substr((string) $instance['fecha_inicio'], 0, 4) : wp_date('Y'));

    $textos = flacso_theme_carta_texts($anio, $academic);
    $contacto = flacso_theme_carta_contact($academic, $textos);
    $hoy = wp_date('Y-m-d');

    // Inscripción: solo con cohorte abierta y enlace publicado.
    $url_inscripcion = (string) ($registration['url'] ?? '');
    $inscripciones_abiertas = !empty($registration['is_open']) && !empty($registration['url']);

    // Fechas y datos clave
    $proximo_inicio = trim((string) ($instance['fechas_formateadas'] ?? ''));
    if ($proximo_inicio === '' && !empty($instance['fecha_inicio'])) {
        $proximo_inicio = function_exists('flacso_theme_format_date_es')
            ? flacso_theme_format_date_es((string) $instance['fecha_inicio'])
            : (string) $instance['fecha_inicio'];
    }
    if ($proximo_inicio === '') {
        $proximo_inicio = __('A definir', 'flacso-uruguay');
    }

    $duracion_meses = $academic['duracion_meses'] ?? '';
    $duracion = $duracion_meses !== '' && function_exists('flacso_theme_format_duration_months')
        ? flacso_theme_format_duration_months($duracion_meses)
        : __('A definir', 'flacso-uruguay');

    // La existencia de actividades solo presenciales no determina la modalidad
    // general (puede ser virtual, presencial o semipresencial).
    $modalidad_cruda = trim((string) ($instance['modalidad'] ?? ''));
    if ($modalidad_cruda === '') {
        $modalidad_cruda = trim((string) ($instance['modalidad_descripcion'] ?? ''));
    }
    $modalidad_texto = trim(wp_strip_all_tags($modalidad_cruda));
    $modalidad = $modalidad_texto === '' || mb_strlen($modalidad_texto) > 50
        ? __('Modalidad a confirmar', 'flacso-uruguay')
        : $modalidad_texto;

    if (!empty($instance['modalidad_descripcion']) && empty($academic['modalidad_html'])) {
        $academic['modalidad_html'] = $instance['modalidad_descripcion'];
    }

    // Tabla de precios: sin tabla, el dólar se muestra.
    $tabla_precio = $instance['tabla_precio'] ?? null;
    $precios_filas = [];
    $precios_nota = '';
    $mostrar_precios_dolares = true;
    $precios_columnas = [];
    if (!empty($tabla_precio) && is_array($tabla_precio)) {
        $precios_filas = is_array($tabla_precio['filas'] ?? null)
            ? flacso_theme_carta_precio_filas($tabla_precio['filas'], $hoy)
            : [];
        $precios_nota = (string) ($tabla_precio['nota'] ?? '');
        $mostrar_precios_dolares = !empty($tabla_precio['mostrar_dolares']);
        $precios_columnas = is_array($tabla_precio['columnas'] ?? null) ? $tabla_precio['columnas'] : [];
    }

    $etiquetas_detalles = [
        'modalidad_html' => [__('Modalidad de cursada', 'flacso-uruguay'), 'bi-laptop'],
        'perfil_ingreso_html' => [__('Perfil de ingreso', 'flacso-uruguay'), 'bi-person-check'],
        'perfil_egreso_html' => [__('Perfil de egreso', 'flacso-uruguay'), 'bi-mortarboard'],
        'requisitos_egreso_html' => [__('Requisitos de egreso', 'flacso-uruguay'), 'bi-list-check'],
    ];
    $detalles_academicos = [];
    foreach ($etiquetas_detalles as $clave => [$etiqueta, $icono]) {
        $html = trim((string) ($academic[$clave] ?? ''));
        if ($html !== '') {
            $detalles_academicos[] = ['titulo' => $etiqueta, 'html' => $html, 'icono' => $icono];
        }
    }
    $info_extra_hasta = (string) ($instance['carta_info_extra_hasta'] ?? '');

    // Ambos documentos conservan su origen; la coincidencia solo modifica el HTML público.
    $calendario_url = trim((string) ($academic['calendario_pdf_url'] ?? ''));
    $malla_curricular_document = trim((string) ($academic['malla_curricular_url'] ?? ''));

    return [
        'post_id' => $post_id,
        'titulo' => (string) $context['title'],
        'oferta_url' => (string) ($context['permalink'] ?? ''),
        'tipo_oferta' => (string) $context['type_label'],
        'thumbnail_id' => (int) ($context['thumbnail_id'] ?? 0),
        'thumbnail_url' => (string) ($context['thumbnail_url'] ?? ''),
        'academic' => $academic,
        'inline_brand_styles' => flacso_theme_carta_brand_styles($context, $academic, $post_id),

        'abreviacion' => trim((string) ($academic['abreviacion'] ?? '')),
        'cohorte_label' => trim((string) ($instance['label'] ?? '')),
        'anio' => $anio,
        'proximo_inicio' => $proximo_inicio,
        'duracion' => $duracion,
        'modalidad' => $modalidad,


        'url_inscripcion' => $url_inscripcion,
        'inscripciones_abiertas' => $inscripciones_abiertas,

        'arr_orientaciones' => array_values(array_filter((array) ($academic['orientaciones'] ?? []))),

        'detalles_academicos' => $detalles_academicos,
        'titulacion' => flacso_theme_carta_titulacion($post_id, (string) $context['title'], $academic),
        'info_extra' => $info_extra_hasta === '' || $hoy <= $info_extra_hasta
            ? trim((string) ($instance['carta_info_extra_html'] ?? ''))
            : '',

        'calendario_url' => $calendario_url,
        'malla_curricular_document' => $malla_curricular_document,
        'calendario_y_malla_compartidos' => flacso_theme_calendar_and_curriculum_share_document(
            $calendario_url,
            $malla_curricular_document
        ),
        'precios_filas' => $precios_filas,
        'precios_nota' => $precios_nota,
        'mostrar_precios_dolares' => $mostrar_precios_dolares,
        'precios_columnas' => $precios_columnas,

        'hay_distintivos' => $textos['badge_mec'] !== '' || $textos['badge_apostilla'] !== '' || $textos['badge_red'] !== '',
        'textos' => $textos,
        'info_practica' => function_exists('flacso_carta_info_items')
            ? flacso_carta_info_items($post_id, ['{anio}' => $anio])
            : [],
        'contacto' => $contacto,
    ];
}
