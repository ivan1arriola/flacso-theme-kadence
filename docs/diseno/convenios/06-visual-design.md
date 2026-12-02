# 6. Visual Design (v4)

**Aprobado (2026-12-02)**, incluido el CTA amarillo.

Archivo: `06-visual-design.html`. Misma estructura y datos que el wireframe aprobado (46 títulos reales, búsqueda e índice A–Z funcionando). Tokens: `00-kadence-tokens.md` y `docs/sistema-de-diseno.md`. En el HTML la paleta se declara como `--global-palette1` … `--global-palette9`, con los nombres de Kadence; no hay otros valores hex.

## Design Read
Directorio institucional público para estudiantes potenciales que integran instituciones con convenio. Lenguaje Kadence FLACSO. **ENERGY 1 / RHYTHM 1 / MOTION 1.**

## Historia
- **v1:** page-header oscuro con degradado y el beneficio en un panel blanco. Rechazada: «no me gusta nada el hero».
- **v2:** dirección «clara y compacta». Comentario: «pierde fuerza, las secciones no están bien separadas».
- **v3:** banda palette7, panel de filtro y barra amarilla en el H2. Comentario: «reduce el IA slop, el buscador y filtros se ven muy planos».
- **v4 (esta):** aplica la revisión anti-slop (ver `07-anti-slop-review.md`).
  - Una sola banda.
  - El amarillo se usa una vez.
  - Buscador e índice como controles principales.

## Estructura
1. **Banda del encabezado.** Es page-header `--light`: palette7, sin degradado, brillo ni kicker, con una regla de 1 px palette6 abajo. Contiene, en orden:
   - breadcrumb;
   - H1 «Convenios» en palette1 con la escala de page-header (`clamp(2.2rem, 4.5vw, 3.5rem)` / 800);
   - texto del beneficio **directo sobre la banda** (palette3, 20 px / 600, 18 en móvil, máx. 60ch), la línea «cómo pedirlo» en palette4 y el CTA al lado (debajo en móvil);
   - 32 px → buscador;
   - 24 px → índice A–Z.
2. **Listado** sobre palette8: H2 «Instituciones con convenio» sin barra, grupos por letra con `h3` y una regla palette6, y cards uniformes.

Principio: **las superficies blancas son lo que se opera** (campo, fila de letras, cards).

## Componentes
- **CTA «Ver oferta académica»:** el único amarillo de la página.
  - Pastilla palette2 con texto palette3 (11,99:1).
  - Hover: fondo palette3 con texto palette9.
  - Sigue el precedente de la casa: el botón «Agenda Web» del header de Kadence y el `.btn--primary` del hero de la oferta.
- **Buscador:**
  - Fila del label: «Buscar institución» a 17 px / 600, palette3. A la derecha, solo mientras se filtra, el conteo y el botón de texto «Limpiar filtros» (15 px / 600, palette1, objetivo de 44 px o más). El nodo `aria-live` queda vacío mientras el campo está vacío.
  - Campo: `min(720px, 100%)` de ancho (100 % en móvil), 56 px de alto (52 en móvil), radio 8, palette9, borde de 2 px palette5.
    - Hover: borde palette4.
    - Foco: borde palette1 + el anillo de dos tonos de la casa. Sin sombras.
  - Texto a 20 px en palette4; placeholder «Nombre o sigla» en palette5. Lupa de 20 px en palette5, con `aria-hidden`.
  - `::-webkit-search-cancel-button { appearance: none }`, para que no aparezca un segundo botón de borrar.
- **Índice A–Z:** una fila segmentada.
  - Label «Filtrar por letra», 17 px / 600, palette3. **Decidido (2026-12-02): el índice filtra.** Ver `09-prototype.md`.
  - La fila es un `ul` en grid sin gap: palette9, borde de 1 px palette5, radio 8, `overflow: hidden`, separadores de 1 px palette6. 26 columnas en escritorio; en móvil, 7 columnas y 4 filas, sin scroll horizontal. Celdas de 44 px.
  - Estados:

    | Estado | Estilo |
    |---|---|
    | Activa | palette1, 18 px / 700 |
    | Hover | fondo palette7 y subrayado |
    | Sin convenios | palette5, 16 px / 400, `cursor: not-allowed`, sin hover |
    | Pulsada (`aria-pressed="true"`) | fondo palette1, texto palette9 / 700 |
    | Foco | anillo de la casa, hacia adentro, con `z-index: 1` |

  - Se mantiene el `nav aria-label`. En el prototipo las letras son `button aria-pressed`, con `disabled` en las que no tienen convenios; la «actual» pasa a ser «pulsada».
- **Card:** palette9, borde palette6 y radio 16.
  - Logo en una caja palette9 (como la card) con padding, `contain` y radio 8; la imagen va con radio 0.
  - Hover: borde palette1 + nombre subrayado, sin sombra ni desplazamiento. Foco: anillo de la casa.
- **Empty state:** sin caja, alineado a la izquierda, en el lugar de la grid.
  - H3 «No encontramos «x»» en palette3 a 22 px.
  - Una línea de ayuda.
  - Botón de contorno «Limpiar búsqueda».
- **Página individual:** el beneficio sigue en un recuadro, porque ahí es un aviso dentro del contenido.
  - palette7, radio 16, sin franja.
  - H2 «Beneficio para integrantes de {institución}» en palette1.
  - El mismo texto, la línea «cómo pedirlo» y el CTA amarillo.

**Radios:**
- controles (campo, fila de letras, caja del logo): 8;
- contenedores (card, recuadro de la ficha): 16;
- botones: pastilla.

## Ritmo vertical
| Tramo | Escritorio | Móvil |
|---|---|---|
| Padding de la banda (arriba / abajo) | 32 / 40 px | 8 / 32 px |
| Beneficio → buscador | 32 px | 20 px |
| Buscador → índice | 24 px | 24 px |
| Regla de la banda → H2 | 48 px | 20 px |
| H2 → primer grupo, y entre grupos | 32 px | 16 px |

## Markup
- page-header con `'modifier' => 'light'`, sin `kicker` ni `lede`. El PHP no cambia.
- En `page-header.css` se agrega solo `.flacso-page-header--light`: fondo palette7 sin degradado, sin radio, título palette1 y migas palette4. Las demás páginas no cambian.
- La banda a todo el ancho, con el beneficio, el buscador y el índice adentro, es un contenedor en `archive-convenio.php`.
- El beneficio no se renderiza si su texto está vacío.

## Las 4 discrepancias (aceptadas)
| # | Tema | Resolución |
|---|---|---|
| 1 | Escala del H1 | La de page-header, no los 32 px del Personalizador. |
| 2 | CTA | Pastilla de la paleta, no el verde global #248138. En la v4 es palette2/palette3, por el precedente de la casa (ver arriba). |
| 3 | Radio del logo | Imagen con radio 0 en una caja de radio 8. Neutraliza el radio global de 69 px. |
| 4 | palette1 | #1d3a72 (producción); el CSS usa solo `var(--global-palette1)`. |

## Contraste (WCAG AA)
| Texto / fondo | Ratio | Uso |
|---|---|---|
| palette1 / palette7 | 9,40 | H1, enlace del breadcrumb |
| palette4 / palette7 | 11,36 | Página actual del breadcrumb, «cómo pedirlo», conteo |
| palette3 / palette2 | 11,99 | Coincidencia resaltada (`mark`) en el nombre de la card (prototipo) |
| palette3 / palette7 | 14,81 | Texto del beneficio, labels «Buscar institución» y «Filtrar por letra» |
| palette3 / palette2 | 11,99 | CTA |
| palette9 / palette3 | 17,41 | CTA en hover |
| palette1 / palette7 | 9,40 | «Limpiar filtros», letra en hover |
| palette4 / palette9 | 13,36 | Texto del campo, nombre en la card |
| palette5 / palette9 | 4,76 | Placeholder, lupa, letras sin convenios, borde del campo y de la fila (3:1 de componente) |
| palette5 / palette7 | 4,05 | Borde del campo y de la fila contra la banda (3:1 de componente) |
| palette1 / palette9 | 11,05 | Letras activas, botón de contorno |
| palette9 / palette1 | 11,05 | Letra pulsada |
| palette1 / palette8 | 10,48 | H2 de sección |
| palette4 / palette8 | 12,67 | H3 de letra, línea de ayuda del empty state |
| palette3 / palette8 | aprox. 16,6 | Título del empty state |

Todo el texto activo llega a 4,5:1 o más. palette5 no se usa como texto sobre palette7.

## Requiere aprobación del usuario
1. La v4 completa.
2. CTA amarillo (palette2) con texto palette3, en lugar de la pastilla palette1 aceptada en la v2.
