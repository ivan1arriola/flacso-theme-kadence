# 5. Wireframing

**Aprobado (2026-12-02).**

Archivo: `05-wireframe.html` (HTML estático, solo grises, fuente del sistema). Los números negros remiten a la columna # del inventario (paso 3).

## Qué muestra
- **/convenios a 1280:** breadcrumb (#1), kicker + H1 (#2), bloque de beneficio (#4) con CTA (#5), search field (#6) con «Limpiar» (#7) y conteo (#8), índice «Ir a la letra» (#16), H2 + «Orden alfabético» (#9) y grupos por letra (#17), cada uno con su grid de 4 columnas (#10) de cards con logo + nombre (#11, #12).
- **/convenios a 375:** la misma página en una columna; la card pone el logo a la izquierda y el nombre a la derecha.
- **Empty state (#13):** un marco móvil con una búsqueda sin resultados y el button «Limpiar búsqueda».
- **Página individual:** lo actual de `single-convenio.php` más el recuadro «Beneficio para integrantes de {institución}» (#14) con el mismo CTA.

Se usan los 46 títulos reales de producción (REST pública), así que las letras activas son las reales: A C E F I L M N O P S T U. Un clic en una letra baja a su grupo y le pasa el foco al `h3`. Los logos son cajas con proporciones reales (de 1:1 a 1,75:1), asignadas en ciclo: no son las de cada institución.

## Por qué así
- **El beneficio va arriba y una sola vez.** Es igual para todos, así que no se repite en 46 cards.
- **La card es solo logo + nombre**, con el nombre completo sin cortar: los títulos llegan a 82 caracteres y la sigla está al final.
- **Logo en caja fija con `contain`**: un logo cuadrado y uno de 1,75:1 ocupan la misma altura de card.
- **Índice en varias filas en móvil, no con scroll horizontal.** A 375 entran 7 letras de 44 px por fila, así que el índice ocupa 4 filas (unos 190 px). Se acepta ese alto porque:
  - todas las letras quedan a la vista, incluidas las desactivadas, que avisan qué iniciales no existen;
  - un scroll horizontal esconde la mitad del alfabeto sin ninguna señal de que hay más;
  - con el dedo compite con el scroll vertical de la página;
  - con teclado se recorre igual en los dos casos.

  En escritorio son 2 filas, como en la captura de referencia.
- **Búsqueda + índice:** al buscar se ocultan los grupos vacíos y se desactivan (sin ocultarse) las letras sin coincidencias, para que el índice no salte con cada tecla (justificado en el paso 4).
- **«Limpiar» dentro del field**, visible solo con texto; el empty state repite la salida con «Limpiar búsqueda». No tiene enlace de contacto: no hay contacto definido para el beneficio.

## Decisiones posteriores al wireframe
- **Decidido (2026-12-02):** CTA «Ver oferta académica» → `/formacion/`, con una línea «cómo pedirlo» junto al texto del beneficio. Valor inicial: «Al inscribirte, indica tu institución y presenta la constancia.»
- **Decidido (2026-12-02):** lede, beneficio y «cómo pedirlo» son contenido de «Ajustes de convenios», sin texto por defecto en el código; un campo vacío no se muestra. Los valores iniciales se cargan una vez con WP-CLI al desplegar (ver 03 y 04). La cuestión tuteo/voseo queda cerrada: el texto lo controla el usuario.
- **Decidido (2026-12-02): sin lede inicial.** El encabezado queda breadcrumb → kicker + H1 → bloque de beneficio.
- **Decidido (2026-12-02):** fichas vacías (Intendencia de Montevideo, Caja de Profesionales): alcanza con el recuadro de beneficio.

## Preguntas abiertas
Ninguna de contenido. Para el paso 6 quedan las discrepancias de `00-kadence-tokens.md`.
