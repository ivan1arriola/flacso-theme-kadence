# Especificación: rediseño de /contactos/ y formulario de consultas (Opción A)

Referencia visual y funcional: [prototipo.html](prototipo.html) y [00-kadence-tokens.md](00-kadence-tokens.md).
Todos los colores del tema y del plugin derivan exclusivamente de las variables `--global-palette*` emitidas por Kadence en `:root`. Cero colores literales (`#hex`, `rgb()`, `rgba()`, `hsl()`, `oklch()`), cero `!important` y cero estilos `style="..."` en línea.

## 1. Enfoques evaluados y recomendación

| Enfoque | Descripción | Decisión | Motivo |
|---|---|---|---|
| **Enfoque 1 (Recomendado)** | Banda superior clara con `page-header` (`modifier => 'light'`) sobre `--global-palette7`, ancho de lectura `1080px` (`--flacso-w-lectura`, `docs/sistema-de-diseno.md:23`), grilla de 2 columnas con **una única tarjeta blanca (`--global-palette9`) por columna** y un único botón lleno primario (`Enviar consulta` en `--global-palette1`). | **Elegido en `prototipo.html`** | Mantiene coherencia directa con `/convenios/`, evita que un bloque azul oscuro empuje los campos del formulario fuera del primer pantallazo en móvil y elimina el triple encajonado de la página actual. |
| **Enfoque 2 (Alternativa)** | Encabezado oscuro tipo `reading` (gradiente `--global-palette1` a `--global-palette3`) encima de la misma grilla limpia de `1080px`. | Descartado como base | Agrega carga visual innecesaria antes de una tarea utilitaria y compite en jerarquía con el botón primario del formulario. |

## 2. Alcance y archivos a modificar al aprobarse el diseño

### A. Tema (`flacso-theme-kadence`, rama nueva desde `origin/main`)
1. `page-contacto.php`
   - Reemplazar `.flacso-contact-hero` y `.flacso-contact-eyebrow` por el componente compartido `template-parts/components/page-header.php` dentro de `div.flacso-contact-band > div.flacso-contact-wrap`, con `modifier => 'light'`, `breadcrumb => [['label' => 'Inicio', 'url' => home_url('/')], ['label' => 'Contacto']]`, `title => 'Contacto'`, `lede => 'Comunicate con Secretaría, enviá tu consulta o encontrá los datos de referencia de nuestras áreas.'`, sin `kicker`.
   - Mantener `.flacso-contact-form-card` con un solo `<h2>Formulario de consulta</h2>` (sin `section-kicker`) antes de `fc_render_form(array('titulo' => '', 'descripcion' => '', 'mostrar_encabezado' => false))`.
   - En `aside.flacso-contact-info-card`, quitar `.flacso-contact-section-kicker` (`Secretaría`), usar `<dl class="flacso-contact-data-list">` con `mailto:<?php echo esc_attr($correo); ?>` una única vez y `tel:<?php echo esc_attr($telefono_tel); ?>` una única vez, y mantener los enlaces secundarios de Maps y Agenda como botones de contorno (`palette1` sobre `palette9`).
   - Quitar `.flacso-contact-section-kicker` en `.flacso-contact-map-section` y `.flacso-contact-directory`.
2. `assets/css/components/page-header.css`
   - Incorporar el bloque `.flacso-page-header--light` del prototipo (alineado con `docs/diseno/convenios/especificacion.md`), asegurando `min-height: 44px` en enlaces de migas en todos los viewports y sin valores `#hex` ni `!important`.
3. `inc/assets.php`
   - Agregar `'page-contacto.php'` a la lista que encola `flacso-page-header` en `inc/assets.php:268`.
4. `assets/css/page-contacto.css`
   - Reemplazar íntegramente por el bloque `page-contacto.css` de `prototipo.html`.
5. `tests/contacto-kadence-palette-contract-test.php` *(nuevo)*
   - Verificar que `page-contacto.php` y `assets/css/page-contacto.css` no contengan `#hex`, `rgb(`, `rgba(`, `hsl(`, `oklch(`, `!important`, `style=` ni `--global-palette-btn-bg`.

### B. Plugin (`flacso-uruguay-plugin`, en worktree/PR separado de `PR #136`)
1. `modules/formularios/includes/form-render.php`
   - Eliminar todos los atributos `style="..."` en línea, el fondo degradado gris, las sombras fijas y el pie `🔒 Protegido con validación en servidor`.
   - Utilizar clases semánticas: `.fc-form-inner`, `.fc-form-header`, `.fc-required-note`, `.fc-req`, `.fc-fieldset`, `.fc-visually-hidden` (`<legend class="fc-visually-hidden">Datos de tu consulta</legend>`), `.fc-row-2col`, `.fc-field`, `.fc-hint`, `.fc-alert` (`.fc-unavailable-notice`, `.fc-alert--success`, `.fc-alert--error`) con iconos SVG inline `aria-hidden="true"` sin emojis, y `.fc-submit-row`.
   - Mantener `esc_textarea()` protegido con `function_exists('esc_textarea')`.
   - Añadir `autocomplete`, `autocorrect="off"`, `autocapitalize="none"`, `spellcheck="false"` (en correo) y `enterkeyhint` en controles, conservando `id`, `name`, `required`, `minlength`, `pattern` y `aria-describedby` existentes.
2. `modules/formularios/includes/confirmacion-consulta.php`
   - Encolar `fc_enqueue_assets()` antes de `get_header()` para cargar `formulario-consultas.css`.
   - Eliminar todos los atributos `style="..."` en línea y pasar a las clases `.fc-gracias`, `.fc-gracias__box` (`--error` / `--warning`), `.fc-gracias__status`, `.fc-gracias__title`, `.fc-gracias__copy`, `.fc-gracias__meta`, `.fc-gracias__actions` y `.fc-gracias__btn`.
3. `modules/formularios/assets/css/formulario-consultas.css`
   - Reemplazar íntegramente por el bloque `formulario-consultas.css` de `prototipo.html`.
   - Conservar `.flacso-formulario-consultas .fc-form-wrapper .invalid-feedback { display: none; ... }` y los selectores `.was-validated .form-control:invalid`, `.form-control.is-invalid`, `.form-control[aria-invalid="true"]`.
   - Cuando `.flacso-formulario-consultas` se renderiza dentro de `.flacso-contact-form-card`, el contenedor interno no dibuja tarjeta propia (sin doble/triple borde ni sombra); cuando se usa suelto vía bloque/shortcode en otra página, `.fc-form-wrapper` renderiza una única tarjeta blanca limpia (`palette9`, borde `palette6`, radio `16px`).
4. `tests/formularios-kadence-palette-contract-test.php` *(nuevo)*
   - Verificar ausencia de literales cromáticos (`#hex`, `rgb(`, `rgba(`, `hsl(`, `oklch(`), ausencia de `!important` en `formulario-consultas.css`, y ausencia de `style=` inline en `form-render.php` y `confirmacion-consulta.php`.

## 3. Contratos existentes preservados sin cambios funcionales

| Archivo / suite | Contrato obligatorio | Dónde se mantiene en el diseño |
|---|---|---|
| `flacso-theme-kadence/tests/equipo-contacto-contract-test.php:18-25` | `fc_render_form` recibe `'mostrar_encabezado' => false`; `mailto:` único; `tel:` único; un único `<h2>` y sin `section-kicker` en `.flacso-contact-form-card` antes de `fc_render_form`. | `page-contacto.php` conserva el orden exacto de `.flacso-contact-form-card > .flacso-contact-section-head > h2` y `fc_render_form`. |
| `flacso-uruguay-plugin/tests/formularios-field-errors-and-mailing-test.php:60-104` | Sin `display:none` inline en `.invalid-feedback`; IDs `fc_<campo>_error` con `role="alert"`; `aria-describedby` referenciando los IDs de error (y `fc_telefono_hint fc_telefono_error` en teléfono); regla `.invalid-feedback { display: none; ... }` y selectores de invalidez en CSS. | En `form-render.php` y `formulario-consultas.css` se conservan intactos los IDs, `role="alert"`, `aria-describedby` y selectores de error. Nota técnica: en JS interactivo de producción se sincroniza `aria-invalid` al validar/escribir sin romper `aria-describedby` exigido por esta prueba PHP. |
| `flacso-uruguay-plugin/tests/formularios-render-encabezado-test.php` | `mostrar_encabezado => false` omite `<h2>` y `"Completá los datos"`, mantiene `* Campos obligatorios` y `#fc-form`. | `.fc-form-header` conserva `* Campos obligatorios` cuando `mostrar_encabezado` es falso. |
| `flacso-uruguay-plugin/tests/contactos-recaptcha-and-render-test.php` | `.fc-unavailable-notice`, `mailto:inscripciones@flacso.edu.uy`, `<fieldset disabled aria-disabled="true"`, `data-fc-recaptcha`, `data-fc-available`, `¡Consulta enviada!`. | Todos presentes con las mismas clases, atributos e IDs. |
| `ops/consultas-integral/monitor.py` y `ops/consultas-integral/browser/contactos.cjs` | Selectores `#fc-form`, `.flacso-formulario-consultas`, `fc_submit_consulta`, `fc_recaptcha_token`, `fc-client-error`, `fc-btn-spinner`. | Todos intactos. |

## 4. Trazabilidad de los 14 hallazgos de `anti-slop/audit-001-2026-12-14.md`

| # | Hallazgo | Cómo queda resuelto |
|---|---|---|
| 1 | `#999` en `* Campos obligatorios` y pie con candado (`2.85:1`) | `* Campos obligatorios` pasa a `var(--global-palette5)` (`5.86:1` sobre `palette9`) y el asterisco `*` a `var(--global-palette13)` (`6.45:1`); se elimina el pie decorativo del formulario. |
| 2 | Migas con `rgba(255,255,255,0.68)` sobre azul oscuro (`< 4.5:1`) | `page-header--light` usa enlace en `var(--global-palette1)` (`9.19:1` sobre `palette7`) y texto actual en `var(--global-palette4)` (`> 10:1` sobre `palette7`). |
| 3 | Sin estado de indisponibilidad si faltan claves reCAPTCHA | Desplegado en incidente + rediseñado con `.fc-unavailable-notice` usando `palette14`/`palette9` (`color-mix(in oklab, ...)`), icono SVG y enlace `mailto:` de `>= 44px`. |
| 4 | Redirección falsa a `?fc_exito=1` sin token | Resuelto en backend (`PR #136`) y cubierto en estado de error `.fc-alert--error` con tokens `palette13`/`palette9`. |
| 5 | Enlaces de migas (`22px`) y contacto en tablet (`783-1024px`) `< 44px` | `min-height: 44px` global (sin limitar por media query móvil) en `.flacso-page-header__breadcrumb a`, `.flacso-contact-data a`, `.flacso-contact-directory-email`, `.fc-unavailable-notice a` y `.flacso-contact-map-link`. |
| 6 | Mutación inline `onmouseover`/`onmouseout` en botón de envío | Eliminada del plugin; estados `:hover`, `:active`, `:disabled` y `[aria-busy="true"]` puros en CSS con `prefers-reduced-motion: reduce`. |
| 7 | Gradientes radiales y orbes `::before` apilados | Eliminados por completo; fondo plano `palette7` en la banda superior y `palette8` en el cuerpo. |
| 8 | Fondos translúcidos `rgba(...)` simultáneos en tarjetas | Tarjetas sólidas en `var(--global-palette9)` con borde `1px solid var(--global-palette6)`. |
| 9 | Sombras largas `0 22px 55px` flotando todos los bloques | Eliminadas; separación jerárquica por contraste de superficie (`palette7`/`palette8`/`palette9`) y borde `1px solid var(--global-palette6)`. |
| 10 | Kickers en mayúsculas espaciadas (`letter-spacing: 0.13em`) | Eliminados (`FLACSO Uruguay`, `Secretaría`, `Ubicación`, `Áreas`). |
| 11 | Emojis decorativos (`🔒`, `⚠️`, `✅`) sin SVG ni ocultamiento coherente | Reemplazados por iconos SVG minimalistas con `aria-hidden="true"` y `stroke="currentColor"`, y eliminación de `🔒 Protegido con validación en servidor`. |
| 12 | Mezcla de verde `#1a7c7a` / `#0f4f4d` con paleta azul Kadence | 100 % unificado a `var(--global-palette1)` / `var(--global-palette3)` / `var(--global-palette9)` sin ningún color literal. |
| 13 | Tres niveles de tarjetas y radios incompatibles + `!important` | Una sola tarjeta por columna con radio `16px`, controles `8px`, alertas `12px` y botones `999px`; cero `!important`. |
| 14 | Doble encajonado redundante (`.flacso-contact-form-card` + `.fc-form-wrapper` + `#fc-form`) | `.fc-form-wrapper` se funde sin fondo, borde ni padding cuando vive dentro de `.flacso-contact-form-card`. |

## 5. Preparación para el siguiente lote (`#form-consultas` académico)

Las clases `.fc-field`, `.fc-row-2col`, `.fc-hint`, `.fc-alert` (`.fc-alert--success`, `.fc-alert--error`, `.fc-unavailable-notice`), `.form-control`, `.invalid-feedback` y `.fc-submit-row` definidas en `formulario-consultas.css` solo dependen de `--global-palette*` y quedan listas para reutilizarse en el formulario de ofertas académicas (`#form-consultas`) sin introducir nuevas variantes de color.
