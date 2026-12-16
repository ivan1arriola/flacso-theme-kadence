# 0. Tokens de Kadence para el rediseño de Contacto y Consultas

Fuente verificada en producción (`https://flacso.edu.uy/contactos/`, `:root` emitido en `<head>` el 2026-12-14).

## 1. Paleta activa en `:root`

| Token | Valor actual en producción | Rol en Contacto y Consultas |
|---|---|---|
| `--global-palette1` | `#2c4777` | Azul institucional primario: `h1`, `h2`, enlaces, borde de foco `:focus-visible` y botón primario `Enviar consulta`. |
| `--global-palette2` | `#fdd223` | Acento amarillo institucional: reservado exclusivamente para acciones destacadas puntuales, nunca decorativo. |
| `--global-palette3` | `#0f1a2d` | Azul marino oscuro: `:hover`/`:active` del botón primario, `<label>` de campos, texto de títulos de tarjetas laterales y texto fuerte en alertas. |
| `--global-palette4` | `#2e2f34` | Texto base de cuerpo, migas de pan y texto ingresado en controles. |
| `--global-palette5` | `#58677a` | Texto secundario y ayudas (`* Campos obligatorios`, `Ej: +598 99 123 456`, contraste `5.86:1` sobre `palette9`) y **borde en reposo de `.form-control`** (WCAG 1.4.11 >= `3:1`). |
| `--global-palette6` | `#c9d2de` | Bordes estructurales pasivos de tarjetas, separadores y banda superior. No usar en bordes de inputs interactivos (`1.53:1` sobre blanco). |
| `--global-palette7` | `#e9edf2` | Superficie de banda de encabezado (`flacso-contact-band`), fondo de controles deshabilitados y `:hover` de botones secundarios/contorno. |
| `--global-palette8` | `#f8f9fa` | Fondo general del documento y área principal debajo de la banda. |
| `--global-palette9` | `#ffffff` | Superficie de tarjeta única por columna, fondo de inputs y texto sobre `--global-palette1` / `--global-palette3`. |
| `--global-palette11` | `#13612e` | Estado éxito / consulta confirmada (`7.64:1` sobre `palette9`). |
| `--global-palette12` | `#1159af` | Estado informativo (disponible en `:root`). |
| `--global-palette13` | `#b82105` | Estado error por campo y alerta de error de servidor (`6.45:1` sobre `palette9`). |
| `--global-palette14` | `#f7630c` | Acento/borde de advertencia e indisponibilidad temporal; el texto del aviso usa siempre `var(--global-palette3)` (`> 13:1` de contraste). |
| `--global-palette15` | `#f5a524` | Token de resaltado auxiliar emitido por Kadence. |

## 2. Layout y tipografía heredados de Kadence y `docs/sistema-de-diseno.md`

- `--global-content-width`: `1180px`
- `--flacso-w-lectura`: `min(1080px, var(--global-content-width))` (especificado explícitamente en `docs/sistema-de-diseno.md:23` para Contacto)
- `--global-content-edge-padding`: `1.2rem`
- `--global-body-font-family`: `Roboto, sans-serif` (se hereda de `body` sin declarar fuentes hardcodeadas en CSS propio)
- `--global-heading-font-family`: `Roboto, sans-serif`
- Radios permitidos: `8px` (campos `.form-control`), `12px` (alertas `.fc-alert` / mapa), `16px` (tarjetas `.flacso-contact-form-card`, `.flacso-contact-info-card`, `.fc-form-wrapper`, `.fc-gracias__box`) y `999px` (botones pastilla).

## 3. Reglas estrictas de color (cero literales)

1. **Cero literales cromáticos** en plantillas y hojas CSS del tema y del plugin: prohibidos `#hex`, `rgb()`, `rgba()`, `hsl()`, `oklch()` y nombres de color CSS distintos de `transparent`, `currentColor` o `inherit`, **incluidos fallbacks** dentro de `var(--global-palette*, #hex)`.
2. **Prohibido `--global-palette-btn-bg`**: históricamente tuvo valores fuera de paleta en el Personalizador (`#248138` documentado en `docs/diseno/convenios/00-kadence-tokens.md`). Los botones de Contacto y del formulario usan explícitamente `--global-palette1`, `--global-palette3` y `--global-palette9`.
3. **Fondos suaves de estado mediante `color-mix(in oklab, ...)`** (evitando `in oklch` con neutros por el bug de Chromium 565837690 al mezclar con baja cromaticidad):
   - Éxito: `color-mix(in oklab, var(--global-palette11) 9%, var(--global-palette9))` con borde `var(--global-palette11)` y texto `var(--global-palette3)` / `var(--global-palette11)`.
   - Error: `color-mix(in oklab, var(--global-palette13) 8%, var(--global-palette9))` con borde `var(--global-palette13)` y texto `var(--global-palette3)` / `var(--global-palette13)`.
   - Indisponibilidad / advertencia: `color-mix(in oklab, var(--global-palette14) 11%, var(--global-palette9))` con borde `var(--global-palette14)` y texto `var(--global-palette3)`.
   - Campo inválido: `border-color: var(--global-palette13)` y fondo `color-mix(in oklab, var(--global-palette13) 4%, var(--global-palette9))`.
4. **Forced Colors Mode**: contemplar `@media (forced-colors: active)` para mantener bordes, foco y separación de estados visibles sin depender solo de tintes de fondo.
