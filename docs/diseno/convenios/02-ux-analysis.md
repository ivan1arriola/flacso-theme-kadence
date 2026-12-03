# 2. UX Analysis: problemas priorizados

Tareas: **T1** saber si mi institución tiene convenio · **T2** saber qué beneficio me da · **T3** saber cómo obtenerlo.

| # | Severidad | Problema | Tarea | Evidencia |
|---|---|---|---|---|
| 1 | **Crítica** | El beneficio (15 % en toda la oferta) no aparece en ningún lado. El texto está en la Página 186, que el archive tapa. | T2 | Paso 1: `/?page_id=186` redirige con 301 al archive |
| 2 | **Crítica** | No dice cómo se pide el beneficio: ni el paso («notificar y presentar documentación»), ni el contacto, ni un CTA de preinscripción. | T3 | La página individual solo tiene «Visitar sitio web» (2 de 46) y «Ver todos» |
| 3 | **Alta** | La página individual promete el beneficio pero describe a la institución. Al decidir que la card lleve solo logo y nombre, el usuario hace un clic que no responde T2 ni T3. | T2, T3 | 44 de 46 contenidos son descripciones institucionales |
| 4 | **Alta** | Hierarchy: el H1 de 76,8 px con peso 850 y el hero ocupan la primera pantalla y empujan el search field y la grid hacia abajo. No hay H2 de sección: las cards usan `h2`. | T1 | `convenio.css`; el sistema pide un H1 de 48,83 px con peso 600, `h2` de sección y `h3` de card |
| 5 | Media | Search field: no tiene botón «Limpiar» y el empty state no ofrece salida. El placeholder «Buscar por nombre…» no avisa que también busca por sigla. | T1 | `archive-convenio.php` y `convenio.js` |
| 6 | Media | El CTA «Ver convenio →» es vago y se repite 46 veces. El destino de la card no es predecible. | T1→T2 | Texto del archive |
| 7 | Media | El design system no se cumple: HEX, degradado, radio de 20 px y un hero propio en lugar de `page-header`. | — | `sistema-de-diseno.md`, decisión 1 |
| 8 | Baja | El lede está fijo en el código y no se puede editar. | — | `archive-convenio.php` |
| 9 | Baja | `<title>` «Convenios Archive» (en inglés) y URLs `/convenio/convenio-…/` duplicadas. | SEO | Paso 1 |
| 10 | Baja | La home y /convenios muestran los convenios con estilos distintos. | — | `convenios-responsivos.php` |
| 11 | Baja | Un ítem es un programa y no una institución («Especialización… FLACSO Argentina»), así que no encaja en «Instituciones con convenio». | T1 | Paso 1 |

## Lectura
- Los problemas 4 a 8 (de forma) son los que ya preveía el plan.
- Los problemas 1 a 3 (de contenido) son más graves: aunque el rediseño quede perfecto, **no se cumplen T2 ni T3**.
- Solución mínima: mostrar el beneficio y cómo pedirlo **una sola vez, en el encabezado del archive**, porque el 15 % es igual para todos.
  - Así T1, T2 y T3 se resuelven sin salir de /convenios.
  - La página individual queda como detalle de la institución.

## Hallazgos que requieren decisión
| Problema | Estado |
|---|---|
| 1. Beneficio oculto | **Decidido (2026-12-02):** bloque de beneficio en el encabezado, con texto editable en FLACSO → Configuración → «Ajustes de convenios». La Página 186 pasa a borrador. |
| 2. Cómo se pide | **Decidido (2026-12-02):** CTA «Ver oferta académica» → `/formacion/` y una línea «cómo pedirlo» editable. |
| 3. La página individual no responde T2/T3 | **Decidido:** recuadro «Beneficio para integrantes de {institución}» con el texto y el mismo CTA. |
| 6. CTA vago en la card | **Decidido:** la card lleva solo logo + nombre. |
| 8. Lede fijo | **Decidido:** campo en «Ajustes de convenios», sin texto en el código; vacío = no se muestra. **Decidido (2026-12-02): sin lede inicial.** |
| 9. `<title>` y URLs | **Decidido:** «Convenios» y `/convenio/x/` con 301. |
| 11. Ítem que es un programa | **Decidido:** se queda sin cambios. |
