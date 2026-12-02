# 7. Anti-Slop Review

Revisión de la v3 del diseño visual contra `.claude/skills/antislop/SKILL.md`. Disparador del usuario: «reduce el IA slop, el buscador y filtros se ven muy planos». Los cambios se aplicaron en la v4 (`06-visual-design.html` / `.md`). El usuario aprobó los cambios estructurales 1 y 2.

**Causa raíz:** cajas dentro de cajas, todo gris sobre gris (palette7/8/9), separadas por bordes de 1 px palette6 casi invisibles (1,3:1 sobre palette7). Nada indicaba qué se opera y qué solo se lee.

| # | Hallazgo | Regla | Resolución |
|---|---|---|---|
| 1 | Banda + tarjeta de beneficio + panel de filtro: tres cajas grises anidadas, con la etiqueta «Beneficio para integrantes» como relleno | R-05 (layout de plantilla), C-1 (intencionalidad), R-14 | **Corregido.** Una sola banda palette7; el beneficio va directo sobre ella, sin tarjeta ni etiqueta; se eliminan el panel `.fp` y la etiqueta. |
| 2 | Amarillo repetido como decoración: franja izquierda del beneficio y barra del H2 | R-01 (color con propósito) | **Corregido.** Se eliminan la franja y la barra. El amarillo queda solo en el CTA (palette2 / palette3, hover palette3 / palette9), siguiendo el precedente de «Agenda Web» y el `.btn--primary` de la oferta. |
| 3 | «Orden alfabético» repite lo que ya muestra el índice A–Z | Copywriting: texto de relleno (R-38, C-1) | **Corregido.** Se elimina; el H2 queda solo. |
| 4 | Buscador plano: campo de 48 px con borde de 1 px, conteo fijo «46 instituciones» y doble botón de borrar | R-26 / R-39 (affordance), R-27 (estados) | **Corregido.** Label a 17 px / 600, campo de 56 px con borde de 2 px palette5 y texto a 20 px, lupa, conteo y «Limpiar» solo al filtrar, `aria-live` vacío en reposo y sin el cancel nativo de WebKit. |
| 5 | Índice A–Z: 26 botones encajonados uno por uno, más ruido que señal | R-14 (componentes idénticos repetidos), R-39 | **Corregido.** Una fila segmentada (un solo borde, separadores de 1 px). La letra actual va rellena en palette1 y las desactivadas en palette5 / 400 con `not-allowed`. |
| 6 | Empty state en otra caja | R-05, C-1 | **Corregido.** Sin caja, alineado a la izquierda, en el lugar de la grid. |
| 7 | Radios mezclados (8/12/16/22) sin criterio | Quality Locks (consistencia) | **Corregido.** 8 para controles, 16 para contenedores y pastilla para botones; se quita la mención a 22. |
| 8 | Caja del logo palette8 dentro de una card palette9: otra caja gris | R-05, C-1 | **Corregido.** La caja del logo pasa a palette9, solo con padding y `contain`, radio 8 e imagen con radio 0. |
| 9 | Ficha individual con franja amarilla y tarjeta blanca | R-01 | **Corregido.** Recuadro palette7 con radio 16, sin franja, con el H2 y el CTA amarillo. En la ficha la caja sí tiene función: es un aviso dentro del contenido. |
| 10 | Falta la lectura de diseño (dirección explícita) | R-37 | **Corregido.** Design Read en `06-visual-design.md`: directorio institucional público, lenguaje Kadence FLACSO, ENERGY 1 / RHYTHM 1 / MOTION 1. La hoja de estados dice «Buscador». |

## Se mantuvo, y por qué
- **Banda clara sin degradado, brillo ni kicker** (page-header `--light`): decisión del usuario en la v2; sin efectos decorativos.
- **H1 palette1 con la escala de page-header:** igual que Seminarios y las ofertas.
- **Breadcrumb y anillo de foco de dos tonos de la casa:** R-32 (foco visible) y consistencia con el tema.
- **Cards uniformes:** R-14 no aplica. Son ítems de un mismo tipo en un directorio, no «feature cards»; la uniformidad es la función.
- **Hover de la card (borde palette1 + subrayado, sin sombra ni desplazamiento):** R-12 / R-19, sin sombra ni animación gratuitas.
- **`h3` de letra con regla palette6:** separan los grupos y son el destino del índice.
- **Letras desactivadas, no ocultas:** el índice no cambia de tamaño al buscar (paso 4).

## Verificación
Capturas headless (Chrome) de los marcos de 1280 y de 375 (resultados, letra «I» elegida y empty state), de la página individual y de la hoja de estados. El buscador y la fila A–Z son ahora las únicas superficies blancas de la banda y se leen como los controles principales. No se midieron Lighthouse ni Web Vitals.
