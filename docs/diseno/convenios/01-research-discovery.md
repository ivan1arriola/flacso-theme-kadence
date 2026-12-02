# 1. Research & Discovery: /convenios

Fecha: 2026-12-02. Todo se hizo en solo lectura: no se cambió nada en el servidor ni en WP.

## Verificación en producción (curl)

| URL | Estado | Qué se muestra |
|---|---|---|
| `/convenios/` | 200 | **Se muestra el archive del CPT.** El body tiene `post-type-archive-convenio` y aparece una vez el markup `flacso-convenios-hero`. El `<title>` es «Convenios Archive - FLACSO Uruguay». |
| `/?page_id=186` | 301 → `/convenios/` | La Página 186 (slug `convenios`, publicada, editada el 2026-03-14) **existe, pero nadie la ve**: su permalink es el mismo que el del archive, y gana el archive. |
| `/convenio/convenio-sindicato-medico-del-uruguay-smu/` | 200 | `single-convenio`, postid 27058 |

**La Página 186 tiene el texto del beneficio, que hoy está oculto:**
> «Si perteneces a alguna de las instituciones detalladas, accedes a un **15 % de descuento en toda la oferta académica** de FLACSO Uruguay. El beneficio aplica a posgrados, diplomados y seminarios, tanto para personas residentes en Uruguay como en el exterior. […] Es responsabilidad de cada estudiante verificar si puede adherirse a un convenio y **notificarlo a FLACSO Uruguay, presentando la documentación** correspondiente que lo acredite.»

La página incluye además una app React antigua (`flacso-convenios-react`) con su propio search field y su empty state.

## Qué ve quien entra a la página individual (se revisaron 6)
- Breadcrumb, eyebrow «Convenio institucional», H1 con el nombre y el logo.
- El contenido **describe a la institución**, no al beneficio. Por ejemplo: «El SMU es una organización de médicos…», «Ceibal: somos el centro de innovación…», «Universidad de Oviedo… 410 años de historia».
- Botón «Visitar sitio web ↗» (solo OEP y SUP lo tienen) y «← Ver todos los convenios».
- **No aparece en ningún lado el 15 %, ni cómo se obtiene el beneficio, ni un CTA de contacto o preinscripción.** La página de Intendencia de Montevideo está vacía: solo tiene el título y el enlace de vuelta.

## Datos de contenido (prod-explorer)
- 46 convenios publicados, sin borradores ni posts heredados. Todos tienen logo.
- Extracto: 1. Contenido: 44; los vacíos son Intendencia de Montevideo y Caja de Profesionales. URL externa: 2 (OEP y SUP).
- Títulos: mínimo 6, mediana 45 y máximo 82 caracteres. Casi todos llevan la sigla entre paréntesis.
- Logos heterogéneos: cuadrados, casi cuadrados y apaisados de 1,4 a 1,75; de 148 a 1600 px; PNG y JPG.
- Slugs: 43 de 46 empiezan con `convenio-`, así que la URL queda `/convenio/convenio-…/`. Los 3 de Federación no tienen el prefijo.
- Anomalía: uno de los «convenios» es un programa y no una institución: «Especialización en Educación y Nuevas Tecnologías dictada por la FLACSO Argentina».

## Tráfico
Solo hay unos 15 días de logs compartidos. Registran 7 hits a `/convenios`, todos con 404 y de bots (facebookexternalhit y SERanking), y ninguno humano. Hoy la URL responde 200, y los logs del vhost no se pueden leer. **No se puede concluir nada.**

## Usuarios y tareas (decisión del usuario)
| Usuario | Tarea |
|---|---|
| Integrante de una institución socia | «¿Mi institución tiene convenio? ¿Qué beneficio me da y cómo lo pido?» |
| Futuro estudiante de FLACSO | «¿Califico para el descuento antes de inscribirme?» |

**Objetivo de la página:** confirmar en segundos si la institución está en la lista y entender el beneficio (15 %) y cómo pedirlo.

## Contexto en el código
- `archive-convenio.php`: hero propio, lede fijo en el código, search field (`data-search` = título), cards con `h2` y logo, extracto si lo hay, CTA «Ver convenio →» y empty state.
- `assets/css/convenio.css` (463 líneas): HEX y degradado propios, H1 de 76,8 px con peso 850 y radio de 20 px.
- `assets/js/convenio.js`: filtro en el cliente y conteo con `aria-live`.
- `template-parts/components/page-header.php`: ya trae breadcrumb accesible (`aria-current`), kicker, lede, `facts[]` y `more_html` (un `<details>`).
- `docs/sistema-de-diseno.md`: H1 de 48,83 px con peso 600, h2 de sección y h3 de card, card = un enlace envolvente, radios 8/12/16/22 y sin estilos propios por familia.
- La home usa otro componente: `flacso-uruguay-plugin/modules/main-page/sections/convenios-responsivos.php`.
- CPT: `has_archive => 'convenios'` y `rewrite slug => 'convenio'`, con la meta `_flacso_convenio_external_url`.

## Hallazgos que requieren decisión
- **Página 186 tapada por el archive.** **Decidido (2026-12-02):** su texto se migra a la página de opciones nueva FLACSO → Configuración → «Ajustes de convenios» (lede y texto del beneficio) y la página pasa a borrador.
- **El beneficio no aparece.** **Decidido:** el 15 % es igual para todos los convenios. No se definió cómo se pide; CTA «Ver oferta académica» → `/formacion/` con línea «cómo pedirlo» (Decidido 2026-12-02).
- **Página individual sin beneficio ni CTA.** **Decidido:** se agrega un recuadro «Beneficio para integrantes de {institución}» con el texto y el mismo CTA.
- **`<title>` «Convenios Archive».** **Decidido:** pasa a «Convenios».
- **Slugs `/convenio/convenio-…/`.** **Decidido:** pasan a `/convenio/x/` con 301 desde las URLs viejas.
- **Ítem que es un programa:** **Decidido:** se queda sin cambios.
- **Textos:** **Decidido (2026-12-02):** lede, beneficio y «cómo pedirlo» son contenido de «Ajustes de convenios», sin texto en el código. **Sin lede inicial.**
- **Fichas vacías:** **Decidido (2026-12-02):** alcanza con el recuadro de beneficio.
