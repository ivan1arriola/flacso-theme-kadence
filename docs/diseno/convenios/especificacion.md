# Especificación: rediseño de /convenios

Es la fuente única para implementar el rediseño: no hace falta leer los demás documentos. La referencia visual y de comportamiento es `09-prototype.html` (aprobado). Sus bloques CSS «page-header.css --light» y «convenio.css» se pueden copiar casi tal cual; el bloque «solo prototipo» no.

## 1. Alcance y decisiones (todas del 2026-12-02)
| Decisión | Detalle | Doc |
|---|---|---|
| Textos en opciones | FLACSO → Configuración → «Ajustes de convenios»: lede, beneficio, «cómo pedirlo». Sin texto por defecto en el código; si un campo está vacío, su bloque no se muestra | [04](04-information-architecture.md) |
| Sin lede inicial | La opción del lede arranca vacía y el lede no se muestra | [04](04-information-architecture.md) |
| Beneficio único | 15 % para todos los convenios; CTA «Ver oferta académica» → `/formacion/` | [04](04-information-architecture.md) |
| Página 186 | Pasa a borrador | [01](01-research-discovery.md) |
| Ficha individual | Recuadro «Beneficio para integrantes de {institución}» con el mismo texto y CTA | [03](03-ui-inventory.md) #14 |
| `<title>` | «Convenios», no «Convenios Archive» | [03](03-ui-inventory.md) #15 |
| Slugs | `/convenio/convenio-x/` → `/convenio/x/`, con 301 | [03](03-ui-inventory.md) #15 |
| Cards | Logo + nombre; un enlace a la ficha | [03](03-ui-inventory.md) #11 |
| Agrupación | Grupos por letra, sin pagination | [04](04-information-architecture.md) |
| El índice filtra | A–Z filtra (no salta), una letra a la vez, sin «Todas»; se combina con la búsqueda (texto Y letra) | [09](09-prototype.md) |
| «Especialización… FLACSO Argentina» | Se queda sin cambios | [04](04-information-architecture.md) |
| Fichas vacías | Alcanza con el recuadro de beneficio | [04](04-information-architecture.md) |
| Diseño visual v4 | Banda clara (page-header `--light`), CTA amarillo, buscador y A–Z como controles | [06](06-visual-design.md), [07](07-anti-slop-review.md) |
| Prototipo v3 | Aprobado | [09](09-prototype.md) |

## 2. Tema (`flacso-theme-kadence`)

### `archive-convenio.php`
Estructura (las clases son las del prototipo):
```
<main id="main" class="flacso-convenios-archive">   (flacso_child_main_tag())
  div.flacso-convenios-band > div.flacso-wrap
    page-header (template-parts/components/page-header.php) con:
      modifier => 'light', breadcrumb [Inicio, Convenios], title 'Convenios',
      lede => opción flacso_convenios_lede (si está vacía no se pasa), sin kicker
    div.flacso-convenios-benefit   ← solo si flacso_convenios_beneficio !== ''
      p.__text (beneficio) · p.__how (cómo pedirlo, solo si no está vacío)
      a.flacso-btn.flacso-btn--cta href=home_url('/formacion/') «Ver oferta académica»
    div.flacso-convenios-search
      fila: label[for=convenios-search] «Buscar institución» · span[data-convenios-count][aria-live=polite] (vacío) · button[data-convenios-clear][hidden] «Limpiar filtros»
      control: svg lupa aria-hidden · input#convenios-search type=search placeholder «Nombre o sigla»
    nav.flacso-convenios-az[aria-label="Filtrar por letra"]
      p.__label «Filtrar por letra» · button.__toggle[aria-expanded=false][aria-controls=convenios-az-list] (solo se ve < 768)
      ul#convenios-az-list > li > button[type=button][data-l=A][aria-pressed=false] ×26 (disabled si la letra no tiene convenios)
  div.flacso-wrap.flacso-convenios-listing
    h2#convenios-listado[tabindex=-1] «Instituciones con convenio»
    section.flacso-convenios-group[data-letter=A] > h3 «A» > ul.flacso-convenios-grid > li.flacso-convenio-card[data-search=…][data-letter=A]
      a[href=get_permalink()] > span.flacso-convenio-card__logo > img(alt="", object-fit:contain) · h4 (nombre)
    div.flacso-convenios-empty[hidden] > h3 «No encontramos «<span>»» · p ayuda · button.flacso-btn--outline «Limpiar búsqueda»
```
- **Datos:** `WP_Query` de los 46 convenios publicados (`posts_per_page => -1`, sin pagination). Se ordenan en PHP por el título sin tildes ni mayúsculas (`remove_accents()` + `strtolower`), así «Área» queda en la A.
- **`data-search`:** el título normalizado con la misma función (`remove_accents` + minúsculas).
- **Letra:** primera letra del título normalizado, en mayúscula; se calcula en PHP (`data-letter` en el grupo y en la card). Las letras A–Z sin convenios salen con `disabled` desde PHP.
- **Card:** un único enlace al permalink. Logo: `get_the_post_thumbnail(…, 'medium', ['alt' => '', 'loading' => 'lazy'])`; el nombre va en el `h4`. Sin extracto ni CTA de texto.
- **Textos:** solo vienen de las opciones (`get_option`), sin texto de respaldo en el código. Las etiquetas de interfaz («Buscar institución», «Filtrar por letra», «Limpiar filtros», etc.) sí van en la plantilla, con `esc_html_e`.

### `single-convenio.php`
- Su estructura actual no cambia. Después del contenido y antes de los enlaces se agrega, solo si `flacso_convenios_beneficio !== ''`:
  ```
  div.flacso-convenio-benefit
    div > h2 «Beneficio para integrantes de {get_the_title()}» · p.flacso-convenios-benefit__text · p.__how (si no está vacío)
    a.flacso-btn.flacso-btn--cta href=/formacion/ «Ver oferta académica»
  ```
- «← Ver todos los convenios» sigue enlazando a `get_post_type_archive_link('convenio')`.

### `assets/css/convenio.css`
- Se reescribe con el bloque «convenio.css» del prototipo: solo `var(--global-palette*)`, sin hex, `!important` ni degradados. Radios: 8 en controles, 16 en contenedores y pastilla en botones.
- La hoja de la ficha individual conserva su estructura; solo se agrega `.flacso-convenio-benefit` y el padding de 1rem a ≤ 359 px.
- El logo lleva `border-radius: 0` en la `img`, para neutralizar el radio global de 69 px de Kadence.
- **Breakpoints:**

  | Ancho | A–Z | Grid |
  |---|---|---|
  | ≥ 1200 | 26 columnas | 4 |
  | 768–1199 | 13 columnas | 3 |
  | 480–767 | 7 columnas, plegado | 2 |
  | 360–479 | 7 columnas, plegado | 1 (card en fila) |
  | < 360 | 6 columnas, plegado | 1 |

  Debajo de 768 px la banda baja su padding a 8 / 32 px, el beneficio a 18 px y el campo a 52 px. El margen lateral es `var(--global-content-edge-padding, 1.2rem)`.

### `assets/css/components/page-header.css`
Solo se agrega el bloque `.flacso-page-header--light`, tal como está en el prototipo:
- sin fondo, degradado, padding ni radio;
- título en palette1, migas en palette4;
- en móvil, enlaces del breadcrumb con 44 px de alto.

La base y los demás modificadores no cambian.

### `inc/assets.php`
Agregar `'archive-convenio.php'` a la lista que encola `flacso-page-header` (hoy línea 268: `taxonomy-tipo-oferta-academica.php`, `single.php`).

### `assets/js/convenio.js` (sin dependencias)
- **Filtro combinado:** una card se ve si `data-search` contiene la búsqueda normalizada (NFD, sin diacríticos, minúsculas) **y** su `data-letter` es la letra elegida (o no hay letra elegida). Los grupos sin cards visibles se ocultan.
- **Letras:**
  - el clic alterna `aria-pressed` (una letra a la vez; pulsar la elegida la quita);
  - al buscar, `disabled` en las letras sin coincidencias;
  - si la letra elegida queda sin coincidencias, se quita, y el conteo agrega «· se quitó el filtro X» hasta el siguiente cambio.
- **Conteo (`aria-live`):** vacío sin filtros; si no, «N instituciones» / «1 institución», más « con X» si hay letra.
- **«Limpiar filtros»:** visible si hay texto o letra; limpia los dos y devuelve el foco al input. «Limpiar búsqueda» (empty state) hace lo mismo.
- **Resaltado:** la coincidencia en el `h4` va en `<mark>`. Se arma con `textContent` y nodos, nunca con HTML del título sin escapar.
- **URL:** `history.replaceState` con `?letra=x&q=…`; sin letra o sin texto no van esos parámetros. Al cargar, se lee `letra` y `q` y se aplican.
- **Scroll:**
  - solo al elegir o quitar una letra: `#convenios-listado.scrollIntoView({block:'start', behavior: reduce ? 'auto' : 'smooth'})`, con `reduce = matchMedia('(prefers-reduced-motion: reduce)').matches`;
  - el foco queda en la letra, o en el desplegable si es móvil;
  - al escribir no hay scroll.
- **Desplegable móvil:** el botón `__toggle` alterna `.is-open` y `aria-expanded`. Su texto es «Filtrar por letra», o «Letra: X» si hay letra. Al elegir una letra en móvil, el panel se cierra y el foco va al botón.
- **No se trae** la lógica del prototipo de historial de la ficha (`#ficha-…`, `pushState`, `popstate`): en el tema la card es un enlace normal.

### `<title>` «Convenios»
En `inc/theme-setup.php`, junto a `flacso_theme_seminars_archive_document_title`, agregar el equivalente para `is_post_type_archive('convenio')`, que devuelva `'Convenios | ' . get_bloginfo('name')`. Se engancha a los mismos cuatro filtros:
- `pre_get_document_title`;
- `rank_math/frontend/title`;
- `wpseo_title`;
- `aioseo_title`.

Prioridad 99. (Generalizarlo en una sola función con un mapa post type → título es aceptable.)

**Verificar:** `curl -s https://flacso.edu.uy/convenios/ | grep -o '<title>[^<]*'` debe dar `<title>Convenios | FLACSO Uruguay`.

## 3. Plugin (`flacso-uruguay-plugin`)

### Ajustes de convenios
- **Archivo nuevo:** `modules/convenios/includes/class-convenios-settings.php`, con el patrón de `modules/seminarios/includes/class-seminario-settings.php`:
  - `PAGE_SLUG = 'flacso-convenios-settings'`;
  - grupo `flacso_convenios_settings_group`;
  - `add_submenu_page` y `register_setting`;
  - capacidad `manage_options`.
- **Opciones** (todas con `default => ''` y `autoload` por defecto):

  | Opción | Sanitizado | Campo |
  |---|---|---|
  | `flacso_convenios_lede` | `sanitize_text_field` | input |
  | `flacso_convenios_beneficio` | `sanitize_textarea_field` | textarea |
  | `flacso_convenios_como_pedirlo` | `sanitize_text_field` | input |

  Cada campo lleva una ayuda: «Si queda vacío, el bloque no se muestra.»
- Cargar la clase desde el `init` del módulo convenios.
- En `includes/core/class-flacso-admin-menu.php`, dentro de `SECTIONS['Configuración']`: `'flacso-convenios-settings' => 'Ajustes de convenios'`.
- En `tests/settings-ownership-test.php`: agregar `'convenios' => $root . '/modules/convenios/includes/class-convenios-settings.php'` a `$files` y las aserciones de propiedad que use el patrón de seminarios.

### Prefijo de slug (`convenio-<x>` → `<x>`)
- **Decisión:** un script de WP-CLI de un solo uso, que se apoya en el redirect de slugs viejos de WordPress core. **No** se escribe un handler de redirect propio.
  - `wp_update_post` dispara `wp_check_for_changed_slugs`, que guarda el slug anterior en `_wp_old_slug`.
  - `wp_old_slug_redirect` responde con 301 a las URL viejas que dan 404, también en CPT con `rewrite`.
  - El handler de `class-flacso-convenios.php:219-228` (`redirect_migrated_source`) es otra cosa: redirige *posts* migrados a convenios por `META_MIGRATED_ID`. No se toca ni se reutiliza.
- **Script:** `scripts/migrar-slugs-convenios.php`, que se corre con `wp eval-file`:
  1. Para cada convenio publicado con `post_name` que empiece con `convenio-`, el nuevo slug es lo que sigue al prefijo.
  2. **Colisiones:** si ya existe otro convenio con ese slug (en cualquier estado), no se cambia; se informa y se sigue con el siguiente. `wp_unique_post_slug` agregaría `-2`, y eso no se acepta.
  3. `wp_update_post(['ID' => $id, 'post_name' => $nuevo])` deja `_wp_old_slug` automáticamente.
  4. Simulacro por defecto: lista el ID, el slug viejo y el nuevo. Solo escribe con el argumento posicional `apply`: `wp eval-file scripts/migrar-slugs-convenios.php apply --user=<admin>`.
  - El deploy del plugin excluye `scripts/`: hay que copiar el script al servidor o pasarlo por la entrada estándar (`wp eval-file - apply --user=<admin> < scripts/migrar-slugs-convenios.php`).
  5. Al final se imprime el resumen (cambiados, omitidos y por qué).
- **Por qué así:** cero código nuevo en tiempo de ejecución, y el mecanismo de core es el estándar. `_wp_old_slug` queda en la base de datos, así que no hay una tabla de redirects que mantener.

## 4. Contenido y pasos en producción (al desplegar, con WP-CLI)
Se hace con autorización explícita, según `AGENTS.md` §1.5. En orden:
1. Desplegar el plugin y luego el tema.
2. Valores iniciales:
   ```
   wp option update flacso_convenios_lede ''
   wp option update flacso_convenios_beneficio 'Si puedes adherir por alguna de estas instituciones gozas de un 15% de descuento en toda la oferta académica que imparte Flacso Uruguay'
   wp option update flacso_convenios_como_pedirlo 'Al inscribirte, indica tu institución y presenta la constancia.'
   ```
3. Página 186 a borrador: `wp post update 186 --post_status=draft`.
4. Slugs:
   - `wp eval-file scripts/migrar-slugs-convenios.php` (simulacro), revisar la lista;
   - después, `wp eval-file scripts/migrar-slugs-convenios.php apply --user=<admin>`;
   - el deploy excluye `scripts/`: antes, copiar el script al servidor o pasarlo por la entrada estándar (`wp eval-file - apply --user=<admin> < scripts/migrar-slugs-convenios.php`).
5. `wp rewrite flush` y purgar la caché de páginas y de objetos (y el transient `flacso_convenios_dataset_v2`).
6. Verificar con los criterios de la sección 5.

## 5. Criterios de aceptación
**Contenido y opciones**
- [ ] «Ajustes de convenios» aparece en FLACSO → Configuración, solo para `manage_options`.
- [ ] Con el lede vacío no hay `p.flacso-page-header__lede`; con texto, sí.
- [ ] Con el beneficio vacío no se renderizan el bloque de /convenios ni el recuadro de la ficha.
- [ ] Con «cómo pedirlo» vacío se omite solo esa línea.
- [ ] No hay ningún texto de beneficio ni de lede en el código del tema ni del plugin (grep).
- [ ] El CTA lleva a `/formacion/`.

**Estructura y semántica**
- [ ] Un solo `<main id="main">` y `lang="es"`.
- [ ] Hay dos `nav`: migas y «Filtrar por letra».
- [ ] Jerarquía de títulos: h1 → h2 → h3 (letra) → h4 (card).
- [ ] Las 46 instituciones, ordenadas sin distinguir tildes.
- [ ] Cada card es un solo enlace al permalink; el logo tiene `alt=""` y no está recortado (contain, radio 0).
- [ ] `<title>` = «Convenios | FLACSO Uruguay».

**Comportamiento**
- [ ] «smu» → 1 resultado y el conteo dice «1 institución»; «educacion» encuentra las que tienen «Educación».
- [ ] «zzz» → empty state; «Limpiar búsqueda» devuelve las 46 y el foco al input.
- [ ] «C» → solo el grupo C, «7 instituciones con C» y `?letra=c`. «C» otra vez → las 46, el conteo vacío y sin `letra` en la URL.
- [ ] «S» + «ceibal» → «1 institución · se quitó el filtro S».
- [ ] «Limpiar filtros» se ve solo con texto o con letra, y limpia los dos.
- [ ] Abrir `/convenios/?letra=c&q=ca` aplica los dos filtros.
- [ ] Al elegir una letra, el H2 queda arriba y la primera card dentro de la pantalla (1280×900 y 375×812). Con `prefers-reduced-motion` el scroll es instantáneo. Al escribir no hay scroll.
- [ ] Las letras sin convenios (B, D, G, H, J, K, Q, R, V, W, X, Y, Z) están `disabled` y Tab las salta.

**Responsive y accesibilidad**
- [ ] A 1280, 992, 767, 480, 375 y 320 px: sin overflow horizontal, ninguna letra cortada y celdas del A–Z de al menos 44 × 44. También sin overflow con zoom al 200 %.
- [ ] Columnas: A–Z 26 / 13 / 7 / 7 / 7 / 6 y grid 4 / 3 / 2 / 2 / 1 / 1, en ese mismo orden de anchos.
- [ ] Debajo de 768 px el A–Z está plegado detrás de un botón de 44 px con `aria-expanded`. A 375 px la primera card en reposo arranca a menos de 812 px.
- [ ] Foco visible (anillo de dos tonos) en las migas, el CTA, el campo, «Limpiar filtros», las letras, el desplegable y las cards.
- [ ] Todos los objetivos táctiles miden 44 px o más.
- [ ] axe: 0 violaciones a 1280 y a 375. Si queda un `incomplete` de contraste por `<mark>`, se acepta (11,99:1 verificado a mano).
- [ ] El contraste coincide con la tabla de `06-visual-design.md`.
- [ ] Ficha a 320 px: el CTA del recuadro entra en la pantalla.

**Slugs**
- [ ] `curl -sI https://flacso.edu.uy/convenio/convenio-sindicato-medico-del-uruguay-smu/` → `301` con `Location: …/convenio/sindicato-medico-del-uruguay-smu/`, y esa URL responde 200.
- [ ] Ningún convenio queda con el sufijo `-2`; el script informa 0 colisiones, o las lista.
- [ ] `/?page_id=186` ya no es pública (borrador).

## 6. Fuera de alcance
- Tags y filtros por tipo de institución.
- Pagination.
- Edición del título o del kicker de la página.
- Rediseño del componente de convenios de la portada (`convenios-responsivos.php`).
- Contenido de las fichas (incluidas las dos vacías).

## 7. Riesgos
- **page-header `--light`:** es opcional; solo cambian las páginas que pasan `modifier => 'light'`. Verificar con capturas antes y después de Seminarios y de un tipo de oferta.
- **Despliegue del tema:** `AGENTS.md` del tema exige rama + PR (y el workflow de deploy no tiene rollback). Falta que el usuario decida entre PR o deploy manual. El plugin va con commit a `main` y deploy manual.
- **Cambio de slugs:**
  - SEO: los 301 de core conservan la señal, pero Google tarda en reindexar;
  - los enlaces compartidos siguen funcionando mientras exista `_wp_old_slug`;
  - si alguien vuelve a crear un convenio con un slug viejo, gana el post nuevo y el redirect deja de aplicar;
  - hay que revisar los enlaces internos hardcodeados (por ejemplo, en la portada o en menús) y actualizarlos.
- **CSS del tema:** hay tests acoplados al CSS (`AGENTS.md` §3). Ejecutarlos antes de cambiar `convenio.css` y `page-header.css`.
