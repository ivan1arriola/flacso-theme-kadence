# 3. UI Inventory

Categorías de LogRocket. «Hoy» es el estado actual del archive; «Necesario» es lo que hace falta y su motivo (la columna se usa en el paso 7).

| # | Categoría | Elemento | Hoy | Necesario | Motivo |
|---|---|---|---|---|---|
| 1 | Navigational | Breadcrumb | Propio, sin `aria-current` | El de `page-header`: página actual sin enlace con `aria-current`, separador visible y `aria-label` | Orientación y a11y |
| 2 | Display | H1 + kicker | H1 de 76,8 px con peso 850 y eyebrow | `page-header`, H1 del sistema (48,83 px y peso 600) y kicker «Beneficios» | Hierarchy (problema 4) |
| 3 | Display | Lede | Fijo en el código | Contenido de FLACSO → Configuración → «Ajustes de convenios». Sin texto en el código: **si el campo está vacío, no se muestra** | Problema 8 |
| 4 | Display | **Bloque de beneficio** | No existe (oculto en la Página 186) | Bloque breve en el encabezado con dos campos de «Ajustes de convenios»: el texto del beneficio y la línea «cómo pedirlo». Sin texto en el código: **si el texto del beneficio está vacío, no se muestra el bloque** (ni el recuadro #14); si «cómo pedirlo» está vacío, se omite esa línea | T2 (problema 1) |
| 5 | Navigational | **CTA «Ver oferta académica»** | No | Button-link a `/formacion/`, dentro del bloque de beneficio. **Decidido (2026-12-02)** | T3 (problema 2) |
| 6 | Input | Search field | Busca en el título, sin forma de limpiar | `label` real, busca en **el título, que incluye la sigla**, placeholder «Nombre o sigla», sin distinguir tildes ni mayúsculas, y estados de foco, con texto y vacío | T1 |
| 7 | Input | Button «Limpiar filtros» | No | Visible mientras hay texto o una letra elegida; limpia los dos, tiene un objetivo de 44 px y devuelve el foco al input | Problema 5; pedido del usuario |
| 8 | Feedback | Conteo de resultados | Sí, `aria-live` | Vacío en reposo; refleja el filtro combinado: «7 instituciones con C». «Limpiar filtros» aparece si hay texto o letra y limpia los dos. Si al escribir la letra elegida queda sin resultados, dice «… · se quitó el filtro C» hasta el siguiente cambio | T1 |
| 16 | Input | **Filtro por letra** | No | **Decidido (2026-12-02): el índice filtra.** `nav aria-label="Filtrar por letra"` con el rótulo «Filtrar por letra». Contiene un `button type="button" aria-pressed` por letra A–Z, sin «Todas». Sin letra pulsada se ve todo; se filtra por una sola letra, y pulsar otra vez la letra elegida (o «Limpiar filtros») quita el filtro. Las letras sin convenios llevan `disabled` y no reciben foco. Se combina con la búsqueda (texto Y letra): al buscar se desactivan las letras sin coincidencias, y si la letra elegida queda sin resultados se quita el filtro de letra y el conteo lo avisa. Al elegir una letra, el H2 del listado sube al borde superior (con scroll suave salvo `prefers-reduced-motion`) y el foco queda en el botón. Al escribir no hay scroll. La URL refleja el estado (`?letra=c&q=…`, sin `letra` si no hay letra). Celdas de 44 px o más. Por debajo de 768 px queda detrás de un botón desplegable «Filtrar por letra» (`aria-expanded`), que muestra «Letra: C» cuando hay una letra elegida | Pedido del usuario: filtrar, no saltar |
| 9 | Display | H2 de sección | No | «Instituciones con convenio», con la nota «Orden alfabético» a la derecha | Hierarchy correcta |
| 17 | Display | **Grupo por letra** | No | `section` con `h3` de la letra y su grid. Se oculta cuando el filtro combinado lo deja vacío; con una letra elegida solo queda su grupo | Estructura del listado |
| 10 | Display | Grid de cards | Sí | Una por grupo de letra (#17); 4/3/2/1 columnas; estructura igual en todas; **sin pagination** | Decisión del usuario |
| 11 | Display | Card | Logo + `h2` + extracto + «Ver convenio →» | **Solo logo + nombre**: un enlace envolvente nombrado por la institución y `h4` (el `h3` es la letra del grupo). **Sin extracto ni CTA de texto** | Decisión del usuario; problema 6 |
| 12 | Display | Logo | `medium_large`, recorte propio | `contain` en una caja de proporción fija (absorbe logos de 1:1 a 1,75:1) y `alt` vacío, porque el nombre ya está en el `h4` del mismo enlace | No anunciar dos veces |
| 13 | Feedback | Empty state | Texto sin salida | Mensaje + button «Limpiar búsqueda» (devuelve el foco al input) | Problema 5 y recuperación |
| 14 | Display | **Recuadro de beneficio en `single-convenio.php`** | No | H2 «Beneficio para integrantes de {institución}», el mismo texto del beneficio y el mismo CTA (#5) | T2 y T3 desde la página individual (problema 3) |
| 15 | Navigational | `<title>` y URL | «Convenios Archive»; `/convenio/convenio-x/` | «Convenios»; `/convenio/x/` con 301 desde la URL vieja | Problema 9 |
| — | Navigational | Pagination | No | **No**: 46 ítems se cargan de una vez y el search field basta | Paso 1 y decisión del usuario |
| — | Navigational | Tags / filtros | No | No | Decisión del usuario |

Los números de la columna # son identificadores fijos que usan las notas del wireframe (paso 5); por eso #16 y #17 aparecen fuera de orden.

## Cambios respecto del plan
- El search field busca en **el título (que incluye la sigla)**, no en el extracto. Solo 1 de 46 tiene extracto.
- La card **no lleva extracto**.
- El `alt` del logo queda vacío, no con el nombre de la institución: dentro de un enlace que ya tiene el `h3`, repetir el nombre lo duplica en el lector de pantalla.
- Se agregan el bloque de beneficio (#4), su CTA (#5), el recuadro de la página individual (#14) y la fila de `<title>` y URL (#15).
- El empty state ya no lleva enlace de contacto: no hay un contacto definido para el beneficio.

## Hallazgos que requieren decisión
- **Decidido (2026-12-02):** lede y texto del beneficio en «Ajustes de convenios» (#3, #4); la Página 186 pasa a borrador tras migrar su texto.
- **Decidido (2026-12-02):** CTA «Ver oferta académica» → `/formacion/` (#5), en /convenios y en la página individual (#14), con una línea «cómo pedirlo» junto al texto del beneficio.
- **Decidido (2026-12-02):** lede, texto del beneficio y «cómo pedirlo» son contenido de «Ajustes de convenios», sin texto por defecto en el código; un campo vacío no se muestra (#3, #4). **Decidido (2026-12-02): sin lede inicial.** La cuestión tuteo/voseo queda cerrada: el texto lo controla el usuario.
- **Decidido (2026-12-02):** las fichas vacías (Intendencia de Montevideo, Caja de Profesionales) se aceptan así; alcanza con el recuadro de beneficio (#14).
- **Decidido:** «Especialización… FLACSO Argentina» se queda en la lista sin cambios.
- **Decidido:** `<title>` «Convenios» y slugs sin el prefijo `convenio-`, con 301 (#15).
- **Decidido:** cards con logo + nombre, búsqueda por título y sigla, sin pagination (#6, #10, #11).
- **Decidido por el usuario (2026-12-02):** índice alfabético (#16) y grid agrupada por letra (#17). Reemplaza la decisión anterior de no agrupar.
- **Decidido (2026-12-02): el índice filtra.** El índice A–Z pasa de saltar al grupo a filtrar la lista, combinado con la búsqueda (#16). Sin botón «Todas»: se quita pulsando otra vez la letra o con «Limpiar filtros» (#7).

## Valores iniciales (contenido)
No son textos por defecto ni van en el código. Se cargan una sola vez en producción con WP-CLI al desplegar, y el usuario puede cambiarlos después en «Ajustes de convenios».
- Lede: **vacío. Decidido (2026-12-02): sin lede inicial**, así que no se muestra.
- Beneficio: «Si puedes adherir por alguna de estas instituciones gozas de un 15% de descuento en toda la oferta académica que imparte Flacso Uruguay»
- Cómo pedirlo: «Al inscribirte, indica tu institución y presenta la constancia.»
