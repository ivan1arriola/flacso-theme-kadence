# 0. Tokens de Kadence en producción

Fuente de verdad: export del Personalizador de producción (pegado por el usuario, 2026-12-02). Se usan en el paso 6 (Visual Design). El wireframe (paso 5) sigue en escala de grises.

## Paleta activa
| Token | Valor | Notas |
|---|---|---|
| palette1 | #1d3a72 | Azul de marca. La doc decía #2c4777: gana producción |
| palette2 | #fed222 | Amarillo |
| palette3 | #0f1a2d | Oscuro |
| palette4 | #2e2f34 | Texto |
| palette5 | #64748b | Atenuado |
| palette6 | #c9d2de | |
| palette7 | #e9edf2 | |
| palette8 | #f8f9fa | Fondo del contenido |
| palette9 | #ffffff | |
| palette11 | #13612e | Éxito |
| palette12 | #1159af | Info |
| palette13 | #b82105 | Alerta |
| palette14 | #f7630c | Aviso |
| palette15 | #f5a524 | Rating; también es el color de resaltado de los enlaces |

Enlaces: estilo `color-underline`; `highlight-alt` = palette5.

## Tipografía
Roboto (local) en el texto base y en los títulos.

| Nivel | Tamaño | Peso | Otros |
|---|---|---|---|
| Base | 17 px | | palette4 |
| H1 | 32 px | 700 | lh 1,5; palette1 |
| H2 | 28 px | 700 | palette1 |
| H3 | 24 px | 700 | palette4 |
| H4 | 22 px | | palette3 |
| H5 | 20 px | | |
| H6 | 18 px | | |

## Layout
- `content_width` 1180 px; margen lateral del contenido 1,2rem.
- `site_background` palette9 y `content_background` palette8.
- `page_content_style`: boxed.

## Botones
- Global: fondo #248138, hover #1b6d2b. **Verde fuera de la paleta.**
- Texto palette9, radio 50 px (pastilla), sin sombra.
- Botón CTA del header: fondo #ebe10d y texto palette3.

## Imágenes
`image_border_radius`: 69 px global. **Los logos no deben heredarlo**: si lo heredan, un logo cuadrado queda recortado en círculo.

## Header
- Barra superior #163970, valor fijo, cercano a palette1.
- Header principal sticky.

## Discrepancias con `docs/sistema-de-diseno.md` (entradas para el paso 6)
1. **palette1:** la doc dice #2c4777 y producción usa #1d3a72. Se usa la variable, nunca el valor.
2. **H1:** el sistema fija 48,83 px con peso 600 para el H1 de página (`clamp(2.2rem, 4.5vw, 3.5rem)`). El Personalizador pone 32 px con peso 700. Hay que decidir cuál rige en /convenios.
3. **Botones verdes** (#248138 / #1b6d2b): están fuera de la paleta y el sistema no los nombra. El CTA «Ver oferta académica» no debe tomar ese verde por defecto sin una decisión.
4. **Radio de imagen de 69 px:** el sistema admite solo 8, 12, 16, 22 y pastilla. El logo de la card y el de la página individual necesitan `border-radius` explícito del sistema (o 0) para no heredarlo.
