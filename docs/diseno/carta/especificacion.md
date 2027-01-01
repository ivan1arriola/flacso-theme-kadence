# Carta de oferta académica: especificación

## Objetivo
La carta (`/formacion/<tipo>/<slug>/carta/`) es el único lugar con precios; se llega dejando datos en el
formulario o por correo. Rediseñarla para conseguir más preinscripciones. Referencia visual: `prototipos/`.
Si el texto y el prototipo difieren, manda el texto. No trasladar el script ni los estilos en línea del
prototipo, ni sus cifras.

## Reglas de trabajo
- Leer `AGENTS.md` y `docs/sistema-de-diseno.md`. Esto es paso U3, familia Carta.
- **Confirmar con la persona responsable cada cambio de diseño** que no esté en este documento, antes de hacerlo.
- Tema: worktree aparte, rama desde `origin/main`, PR. Sin merge ni despliegue sin pedido explícito.
- Plugin (`ivan1arriola/flacso-wp-plugin`, local `flacso-uruguay-plugin`): sin ramas, commit directo a `main`;
  pedir permiso antes del push, porque crea un release.
- El despliegue automático está roto (SSH): se instala por ZIP en wp-admin, pidiendo permiso cada vez, primero
  el plugin. El tema debe funcionar aunque el plugin nuevo no esté.
- No modificar datos de producción sin permiso.

## Estructura de la página
**Portada** (propia; sin page-header ni migas, excepción aprobada)
- Franja oscura: ícono de estrellas, `flacso_theme_brand_slogan()` y "tipo · abreviatura año".
- Imagen de la oferta 16:9, chica (260 px desde 992; 240 px desde 768; máximo 360 en móvil) junto al título.
- Título, distintivos cargados (MEC, apostilla, red) y "Preinscribirme".
- Franja azul de datos clave a lo ancho: Próximo inicio, Duración, Modalidad, Edición. Cuatro columnas desde
  768; dos en móvil, con el inicio a lo ancho.

**Cuerpo**: dos columnas desde 992 px (contenido | panel fijo de 320 px). En este orden:
1. Anuncio de la cohorte (`info_extra`), solo si existe y no venció.
2. "Calendario {año} y malla curricular": filas con ícono, explicación y botón PDF. Cronograma: "Fechas de los
   encuentros sincrónicos, los seminarios y demás actividades." Malla: "Organización de contenidos y
   trayectoria curricular." Conservar el comportamiento actual cuando ambos son el mismo documento.
3. "Costos y financiación":
   - Tabla en un solo recuadro: filas, nota como pie con ícono y fila "Ver formas de pago"
     (`/formas-de-pago/`, pestaña nueva). Respetar columnas y "mostrar dólares" actuales. En móvil, cada fila
     es una tarjeta.
   - Las filas con fechas se muestran solo durante su vigencia (ambos extremos incluidos, fecha local);
     las futuras y las vencidas permanecen guardadas, pero no se renderizan. Las filas sin fechas siguen
     visibles; si no hay filas aplicables, se muestra el mensaje de consulta de costos.
   - Fila vigente: fondo con el color de la oferta al 14 %, etiqueta "Vigente" con ícono, y la cuota en cifra
     grande (2.441rem) con "N cuotas de" arriba. Si la celda no tiene ese formato, queda en tamaño normal.
   - "Preinscribirme" bajo la tabla solo por debajo de 992.
   - "Descuento por convenio": carrusel (abajo).
4. "Información práctica": `$carta['info_practica']` (CPT `carta_info`, ya publicado), con sus íconos.
5. "Requisitos de ingreso": a la vista, no desplegable.
6. "Qué título obtenés": menciones en recuadros con ícono; título intermedio; articulaciones si hay. Una sola
   vez en toda la página.
7. "Equipo docente": "Coordinación académica" en tarjetas azules; "Docentes" en grupos desplegables (ícono,
   cantidad, botón circular), cada persona en su recuadro; al abrir la biografía ocupa todo el ancho. Sin
   equipo cargado, no aparece.
8. "Sobre la propuesta": presentación completa a la vista y 24 px antes de los desplegables Modalidad de
   cursada, Perfil de ingreso, Perfil de egreso, Requisitos de egreso y Orientaciones metodológicas.
9. "Más información": Trayectoria Académica y Gestión Académica (textos actuales de `confianza.php`).

**Panel lateral** (en móvil queda al final): "Preinscribirme"; "¿Dudas?" con foto, nombre, rol, correo y
teléfono (`+598 2481 7459`) del contacto de la oferta; pie "Ver la propuesta completa".

**Botón flotante**: solo por debajo de 992 y oculto si hay otro "Preinscribirme" a la vista.

**Se quita**: índice lateral, mensaje de bienvenida, bloque de cierre, "¿A quiénes está dirigido?"
(`fc_audience_summary`, repite el perfil de ingreso), "Ver información completa" de la portada y menciones o
intermedios repetidos.

## Carrusel de convenios
- Texto: opciones `flacso_convenios_beneficio` y `flacso_convenios_como_pedirlo` (como `archive-convenio.php`).
- Logo (imagen destacada) y nombre de cada convenio publicado; sin carga diferida de Smush.
- Se mueve solo; se arrastra con el mouse y con el dedo; sin botón "Pausar". Se detiene con mouse encima, foco
  de teclado o arrastre. Con "reducir movimiento" no se mueve. La copia para el bucle va oculta a lectores.
- Al pasar el mouse, el nombre aparece dentro de la ficha.
- "Ver todos los convenios" en pestaña nueva. Sin convenios o sin texto de beneficio, no aparece. No se imprime.
- Límite conocido: sin botón de pausa, WCAG 2.2.2 se cumple solo en parte en táctil (decisión de la persona responsable).

## Estilo
- Variables de Kadence; sin hex sueltos. Declarar `var(--global-body-font-family)` y la de títulos: en
  producción el `body` computa `system-ui` y la carta va en Roboto. Pesos 400 y 600.
- H1 `clamp(2.2rem,4.5vw,3.5rem)`; secciones 1.953rem; subtítulos 1.25rem; texto 1rem; auxiliar .8rem.
- Radios: contenedores 16, controles 8, botones pastilla. Logos sin radio. Cortes 480 / 767 / 992.
- Párrafos a 65ch (sin afectar carrusel ni menciones). Sin mayúsculas sostenidas.
- Foco de dos tonos de `style.css`; sombra `--flacso-shadow-card`; sin `!important` ni estilos en línea nuevos.
- Único color propio: el de la oferta, como fondo con su tinta calculada (estilos de marca actuales); no usarlo
  como color de texto sin medir contraste.

## Tema: archivos
- `template-parts/oferta/carta.php` y `template-parts/carta/*`, reutilizando `flacso_theme_get_carta_view()`
  (`inc/carta-view-model.php`).
- Las tres hojas `single-carta*.css` quedan en una sola, `assets/css/single-carta.css` (una prueba exige ese
  nombre). Actualizar el encolado en `carta.php` y en `inc/assets.php`.
- Equipo: pasar el bloque y `$render_docente_item` de `oferta-academica/page.php` a
  `template-parts/oferta/equipo.php`, usado por las dos páginas. La página pública debe verse igual (capturas
  antes y después); sus estilos están en `oferta-academica/style.css`.
- Conservar: el retorno temprano "Las preinscripciones no están abiertas por el momento.", el `noindex,
  nofollow` de `inc/open-graph.php` y `data-flacso-preinscription-cta="1"` en cada botón.
- Pruebas: conservar `carta-cerrada`, `carta-robots-unico` y `carta-info-practica`. Quitar
  `carta-audience-layout-contract`. Las demás `carta-*`, `intermediate-titles-carta` y
  `retired-generic-financing` describen el diseño anterior: reemplazar sus comprobaciones por las del nuevo y
  decirlo en el PR.

## Plugin: dos campos nuevos
- Filas de la tabla de precios con fechas "desde" y "hasta" (`class-tabla-precio-schema.php`,
  `class-cpt-tabla-precio.php`). "Vigente" sale de las fechas. Sin fechas cargadas: destacar la fila marcada
  como hoy, sin la etiqueta. Cargar las fechas en producción requiere permiso.
- "Mostrar hasta" opcional para `carta_info_extra_html` de la cohorte (`class-cohorte.php`,
  `class-academic-repositories.php`, `tests/cohort-carta-info-extra-test.php`).
- Retirar de "Textos de la carta" los campos que queden sin uso.

## Aceptación
- `bin/check-theme.sh` y las pruebas del plugin pasan. `carta-view-model-test.php` se omite salvo que el plugin
  esté en `../../flacso-uruguay-plugin`: ejecutarla de todos modos.
- Sin desborde horizontal a 320, 375, 768, 992, 1440 y 1920 px; probar nombres largos (diplomados).
- Contraste AA en las 18 ofertas, incluidas tabla y botón con cada color.
- Oferta cerrada: solo el mensaje. Todas las cartas con `noindex`; sin enlaces a ellas desde la web pública.
- Teclado y "reducir movimiento" verificados. Informar lo que no se haya podido probar.

## Pendientes de una persona
- Antes de publicar, anotar en GA4 `preinscripcion_click` sobre vistas de la carta (el descuento del 31/12
  afecta la comparación).
- Convenios: los archivos de imagen de MIDES y MTSS parecen cruzados respecto de sus nombres; revisar en
  WordPress.
