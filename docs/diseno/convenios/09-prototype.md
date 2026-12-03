# 9. Prototype

**Aprobado (2026-12-02)** (v3, sin «Todas»).

Archivo: `09-prototype.html`. Es una sola página fluida, sin marcos, con el markup y las clases pensados para pasar a `archive-convenio.php`, `convenio.css` y `page-header.css` (`--light`). Usa los 46 títulos reales y logos marcadores con proporciones variadas. El archivo incluye `<!doctype html>` y el meta viewport, así que también funciona abierto suelto.

## Estructura
- `lang="es"`.
- Marcador del header del sitio.
- Un `<main id="main">` con:
  - la banda (page-header `--light`, beneficio, buscador y `nav` «Filtrar por letra»);
  - el listado.
- Debajo, la ficha individual (`#ficha`). La abre cualquier card.

## Filtro por letra (Decidido (2026-12-02): el índice filtra)
- **Controles:** un `button type="button" aria-pressed` por letra A–Z dentro de `nav aria-label="Filtrar por letra"`.
  - **No hay botón «Todas»** (lo pidió el usuario). Sin letra pulsada se ven todas las instituciones.
  - Una letra a la vez. Pulsar otra vez la letra elegida quita el filtro.
  - Las letras sin convenios llevan `disabled`.
- **«Limpiar filtros»:** aparece mientras hay texto o letra y limpia los dos. «Limpiar búsqueda», en el empty state, hace lo mismo.
- **Combinado con la búsqueda (texto Y letra):**
  - al buscar se desactivan las letras sin coincidencias;
  - si al escribir la letra elegida se queda sin resultados, se quita el filtro de letra y la región en vivo dice «… · se quitó el filtro C» hasta el siguiente cambio.
- **Respuesta:** `aria-live` vacío en reposo; con filtro dice, por ejemplo, «7 instituciones con C».
- **Scroll y foco:**
  - Al elegir (o quitar) una letra, el H2 «Instituciones con convenio» sube al borde superior con `scrollIntoView({block:'start'})`. Es suave salvo con `prefers-reduced-motion`.
  - El foco queda en el botón pulsado; en móvil, en el botón desplegable, que se cierra.
  - Al escribir no hay scroll: la señal es el conteo junto al campo.
- **URL:** `history.replaceState` con `?letra=c&q=…`; sin letra no hay parámetro `letra`. Al cargar con `?letra=c` se aplica el filtro. En el artifact el sandbox puede ignorar la query string; en el tema funciona.
- **Fila segmentada única:** 26, 13, 7 o 6 columnas, celdas de 44 px o más y ninguna fila ni celda extra.
- **Móvil (< 768 px):**
  - la fila se pliega detrás del botón «Filtrar por letra» (`aria-expanded`, 44 px), que dice «Letra: C» cuando hay letra;
  - no lleva «✕» (en un botón que abre y cierra sería ambiguo); para limpiar está «Limpiar filtros»;
  - desde 768 px la fila está siempre abierta.
- **Ficha a ≤ 359 px:** el recuadro de beneficio baja su padding a 1rem, para que el CTA entre en la pantalla.

## Solo del prototipo
- La card agrega una entrada al historial (`#ficha-<slug>`), y «← Ver todos los convenios» vuelve con `history.back()`. Se conserva el filtro (como el «Atrás» del navegador) y el foco pasa al H2 «Instituciones con convenio».
- En el tema, la card es un enlace a la ficha real.
- La coincidencia de la búsqueda se resalta con `<mark>` en el nombre de la card: palette2 de fondo y texto palette3, 11,99:1.

## Breakpoints
| Ancho | Letras | Grid | Banda |
|---|---|---|---|
| ≥ 1200 | 26 columnas | 4 | padding 32 / 40 px, beneficio 20 px |
| 768–1199 | 13 columnas (2 filas) | 3 | igual |
| 480–767 | 7 columnas, plegadas | 2 | padding 8 / 32 px, beneficio 18 px, campo 52 px |
| 360–479 | 7 columnas, plegadas | 1 (card en fila: logo + nombre) | igual |
| < 360 | 6 columnas, plegadas | 1 | igual |

Margen lateral: 1,2rem (el de Kadence).

## Correcciones del paso 8
- Breakpoints reales del sistema.
- 6 columnas a 320 px.
- `lang="es"`.
- Un único `<main>`.
- El estado pulsado se conserva al cambiar la búsqueda mientras la letra tenga resultados.
- (Reemplazado por el filtro: la URL usa `?letra=`.)

## Medición (Chrome headless, v3: sin «Todas»)
| Ancho | Overflow | Columnas A–Z | Filas | Segmentos cortados | Celda mín. (an × al) | Grid | Desplegable |
|---|---|---|---|---|---|---|---|
| 1280 | No | 26 | 1 | 0 | 45,3 × 44 | 4 | No |
| 992 | No | 13 | 2 | 0 | 72 × 44 | 3 | No |
| 767 | No | 7 | 4 | 0 | 101,5 × 44 | 2 | Sí, 44 px |
| 480 | No | 7 | 4 | 0 | 62,8 × 44 | 2 | Sí, 44 px |
| 375 | No | 7 | 4 | 0 | 47,8 × 44 | 1 | Sí, 44 px |
| 320 | No | 6 | 5 | 0 | 46,6 × 44 | 1 | Sí, 44 px |

En móvil, las celdas se midieron con el panel abierto. Las 26 letras, sin celdas extra.

Comportamiento comprobado por script (en todos los anchos):

| Prueba | Resultado |
|---|---|
| Elegir «C» | «7 instituciones con C», «Limpiar filtros» visible, `?letra=c` |
| Elegir «C» y medir dónde queda la primera card | Entre 115 y 144 px desde arriba en todos los anchos, con `prefers-reduced-motion` (scroll instantáneo). Con scroll suave, Chrome headless no completa la animación en tiempo virtual |
| Elegir «C» en móvil | El panel se cierra, el botón dice «Letra: C» y el foco vuelve a él |
| Pulsar «C» otra vez | El conteo queda vacío, «Limpiar filtros» se oculta y la URL queda sin parámetros |
| «S» + «smu» → «ceibal» | «1 institución · se quitó el filtro S» y «S» desactivada |
| «Limpiar filtros» | Conteo vacío, campo vacío y el botón se oculta |
| Ficha a 320 px | El CTA termina 572 px debajo del borde superior de la ficha, dentro de la pantalla |

## Usability testing
### Ronda 2 (QA, v2 con filtro y «Todas»)
- **Tareas:** todas pasan.
- **axe:** 0 violaciones en 9 corridas.
- **Fricciones y corrección (v3):**
  1. Tras elegir una letra, la primera card quedaba en el pliegue o debajo (1280: y = 808 de 900; 375: 804 de 812), y 320 y 375 se comportaban distinto. **Corregido:** al elegir una letra, el H2 del listado sube arriba; al escribir no hay scroll.
  2. A 320 px el CTA de la ficha quedaba debajo del pliegue. **Corregido:** padding de 1rem a ≤ 359 px.
  3. Aviso de reinicio: la región en vivo dice «… · se quitó el filtro C» hasta el siguiente cambio. **Comprobado.**
  4. axe marcó 1 nodo de contraste «incompleto» en 6 corridas. Es el `<mark>` dentro del nombre de la card: axe no puede calcular el fondo de un texto que tiene un fondo propio superpuesto. Los ratios, revisados a mano:
     - `<mark>`: palette3 sobre palette2, **11,99:1**;
     - el resto del nombre: palette4 sobre palette9, **13,36:1**;
     - letras desactivadas: palette5 sobre palette9, 4,76:1. Son `disabled` y axe las excluye.
- «Todas» se eliminó por pedido del usuario.

### Ronda 1 (QA, versión con saltos)
- **Tareas de búsqueda:** todas pasan.
- **axe:** 0 violaciones a 1280 y a 375.
- **Hallazgos y corrección (en esta versión):**
  1. Faltaban `<!doctype html>` y el meta viewport, y el archivo suelto se veía a 980 px y en modo quirks. **Corregido.**
  2. En móvil los resultados quedaban debajo del pliegue (a 375 px la primera card estaba en y≈946 con una pantalla de 812; a 320, en y≈1072). **Corregido** con el A–Z plegable: ahora está en 777 px a 375.
  3. Al volver de la ficha se conservaba el filtro y el foco quedaba en `body`. **Corregido:** se conserva el filtro y el foco va al H2 del listado. La card agrega una entrada al historial (solo en el prototipo).
  4. Resaltar la coincidencia con `<mark>`. **Hecho.**

Las tareas con personas reales quedan para el usuario.
