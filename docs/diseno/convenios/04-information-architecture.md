# 4. Information Architecture

## Orden de la página (/convenios)
1. Breadcrumb: Inicio / Convenios
2. Kicker «Beneficios» y **H1 «Convenios»**. El campo lede existe en «Ajustes de convenios», pero arranca vacío y no se muestra (**Decidido (2026-12-02): sin lede inicial**)
3. **Bloque de beneficio**: texto del beneficio y línea «cómo pedirlo» (contenido de «Ajustes de convenios»; un campo vacío no se muestra) y CTA «Ver oferta académica» → `/formacion/`
4. Search field («Nombre o sigla»), button «Limpiar filtros» (texto y letra) y conteo (`aria-live`)
5. **Filtro por letra** «Filtrar por letra»: A–Z en una fila, sin «Todas», con las letras sin convenios desactivadas. **Decidido (2026-12-02): el índice filtra.**
6. **H2 «Instituciones con convenio»** con la nota «Orden alfabético» a la derecha
7. **Grupos por letra**: `h3` de la letra y su grid de cards (`h4`, logo + nombre); sin pagination
8. Empty state con button «Limpiar búsqueda» (oculto mientras haya resultados)

El beneficio va antes del search field: responde T2 y T3 para cualquier institución, incluso antes de buscarla.

## Orden de la página individual (`single-convenio.php`)
1. Lo que ya tiene: breadcrumb, eyebrow, H1 con el nombre y logo, contenido.
2. **Recuadro de beneficio** (nuevo): H2 «Beneficio para integrantes de {institución}», el mismo texto del beneficio, la línea «cómo pedirlo» y el mismo CTA «Ver oferta académica». Si el texto del beneficio está vacío, no se muestra.
3. «Visitar sitio web ↗» (si lo hay) y «← Ver todos los convenios».

## Recorridos
**Principal (T1 → T2 → T3):** entra → lee el beneficio (15 % en toda la oferta) → escribe el nombre o la sigla → el conteo baja → ve la card de su institución → **ya sabe que califica** → «Ver oferta académica» para elegir qué cursar. Si quiere más detalle, abre la card y llega a la página individual, que repite el beneficio y el CTA.

**Alternativo 1, sin resultados:** escribe → «0 instituciones» → empty state → «Limpiar búsqueda» (el foco vuelve al input y se ven las 46).

**Alternativo 2, por letra (Decidido 2026-12-02: el índice filtra):** toca una letra → la lista muestra solo ese grupo, el H2 «Instituciones con convenio» sube al borde superior, el conteo anuncia «N instituciones con C» y el foco queda en la letra (en móvil, en el botón desplegable) → abre la card. Para volver a todo: toca otra vez la letra o «Limpiar filtros». Se combina con la búsqueda (texto Y letra); al escribir no hay scroll.

**Alternativo 2b, desde un enlace:** `/convenios/?letra=c` abre la lista ya filtrada.

**Alternativo 3, desde la página individual:** lee el recuadro de beneficio → «Ver oferta académica», o «← Ver todos los convenios» vuelve al archive.

**Alternativo 4, URL vieja:** entra por `/convenio/convenio-x/` → 301 → `/convenio/x/`.

## ¿Agrupar alfabéticamente? **Sí. Decidido por el usuario (2026-12-02).**
Antes se había propuesto no agrupar, porque con 46 ítems y la búsqueda alcanzaba. El usuario pidió un índice «Ir a la letra», como en su captura de referencia, y eso pasa por encima de la propuesta. Lo que preocupaba antes se resuelve así:
- **Muchos títulos con la misma inicial:** «Asociación…» cae en A, que es el grupo más grande (13). La sigla sigue encontrándose con la búsqueda.
- **Grupos vacíos al filtrar:** se ocultan (ver la interacción más abajo).

**Orden y agrupación.** Se ordena y se agrupa por el título sin tildes ni mayúsculas, así que «Área» queda en la A. Las cards dentro de cada grupo siguen el mismo orden.

**Letras activas** (de los 46 títulos reales de producción): A (13), C (7), E (1), F (3), I (7), L (1), M (3), N (1), O (1), P (1), S (4), T (1), U (3), en total 46. Desactivadas: B, D, G, H, J, K, Q, R, V, W, X, Y, Z. No se incluye la Ñ porque ningún título empieza con ella.

**Interacción entre la búsqueda y el índice.** **Decidido (2026-12-02): el índice filtra.** Los resultados son los que coinciden con el texto **y** empiezan con la letra elegida. Si la letra elegida se queda sin resultados por la búsqueda, se quita el filtro de letra y el conteo avisa «se quitó el filtro C». Mientras hay texto en el search field:
- se ocultan los grupos sin coincidencias;
- en el índice se **desactivan, sin ocultarse**, las letras sin coincidencias (`disabled` en el botón).

Se desactivan y no se ocultan para que el índice no cambie de tamaño ni de posición con cada tecla: en móvil ocupa varias filas, y si se encogiera movería todo lo que está debajo. Además, la letra desactivada le dice al usuario que en esa inicial no hay resultados. Al limpiar la búsqueda, todo vuelve a su estado inicial.

## Hallazgos que requieren decisión
1. **Conflicto con la Página 186.** **Decidido (2026-12-02):** los textos son contenido, no código. Van a una página de opciones nueva, FLACSO → Configuración → «Ajustes de convenios», con tres campos:
   - lede de la página;
   - texto del beneficio;
   - línea «cómo pedirlo».

   No hay texto por defecto en el tema ni en el plugin: si un campo está vacío, su bloque no se muestra. Los valores iniciales están en la nota del final.

   La Página 186 pasa a borrador después de migrar su texto.
2. **El beneficio y cómo obtenerlo.** **Decidido (2026-12-02):** el 15 % es igual para todos los convenios y se muestra en el encabezado de /convenios. CTA «Ver oferta académica» → `/formacion/` (`formacion-page.php`), con una línea breve «cómo pedirlo» junto al texto del beneficio, editable como el resto.
3. **CTA en la página individual.** **Decidido:** `single-convenio.php` lleva un recuadro «Beneficio para integrantes de {institución}» con el texto del beneficio y el mismo CTA. Esto cambia el plan, que decía no tocar `single-convenio.php`.
4. **Prefijo duplicado `/convenio/convenio-…/`** (43 de 46). **Decidido:** se corrige a `/convenio/x/` con redirecciones 301 desde las URLs viejas.
5. **Ítem que no es una institución:** «Especialización en Educación y Nuevas Tecnologías dictada por la FLACSO Argentina». **Decidido:** se queda en la lista sin cambios (grupo E).
6. **`<title>` «Convenios Archive».** **Decidido:** se corrige a «Convenios».
7. **Fichas vacías** (Intendencia de Montevideo y Caja de Profesionales). **Decidido (2026-12-02):** alcanza con el recuadro de beneficio; no se completan.
8. **Cards, búsqueda y pagination.** **Decidido:** cards con logo + nombre; la búsqueda cubre título y sigla; sin pagination.
9. **Agrupación.** **Decidido por el usuario (2026-12-02):** índice alfabético y grupos por letra. Reemplaza la propuesta de no agrupar.
10. **El índice filtra.** **Decidido (2026-12-02): el índice filtra.** El A–Z filtra la lista (una letra a la vez, se quita pulsándola otra vez o con «Limpiar filtros», combinado con la búsqueda); ya no salta al grupo.

## Valores iniciales (contenido)
No son textos por defecto ni van en el código. Se cargan una sola vez en producción con WP-CLI al desplegar, y el usuario puede cambiarlos después en «Ajustes de convenios».
- Lede: **vacío. Decidido (2026-12-02): sin lede inicial**, así que no se muestra.
- Beneficio: «Si puedes adherir por alguna de estas instituciones gozas de un 15% de descuento en toda la oferta académica que imparte Flacso Uruguay»
- Cómo pedirlo: «Al inscribirte, indica tu institución y presenta la constancia.»
