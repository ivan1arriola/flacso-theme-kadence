# Arquitectura y Fuentes de Verdad: `kadence-child-flacso`

## 1. Responsabilidad Principal
`kadence-child-flacso` es la capa de presentación pública y experiencia de usuario (UX) basada en el tema Kadence.

## 2. Fuentes de Verdad Asignadas
- **Presentación Pública y UX**: Estilos CSS, diseño responsive, animaciones, tipografía, acordeones e interacciones de la interfaz pública.
- **Scope de Estilos**: Clases de CSS estrictamente delimitadas (`.flacso-offer-card`, `.flacso-seminar`, etc.).

## 3. Lo que NO debe hacer este repositorio
- **NO tomar decisiones de negocio ni autorización**.
- **NO realizar consultas complejas a la base de datos o mutaciones de estado académico**.
- **NO implementar envíos directos a Meta CAPI o Pixel**. Toda la emisión de eventos de tracking debe consumirse mediante la API central del plugin. El plan de medición entre sistemas vive en `ops/medicion/plan-de-medicion.md` (raíz del workspace, fuera de este repo). El tema solo aporta atributos `data-*` (`data-flacso-offer-code`, `data-flacso-offer-type`, `data-flacso-offer-name`, `data-flacso-cta-placement` en cada `data-flacso-preinscription-cta`) y llama a las funciones del plugin; nunca envía InitiateCheckout, Pixel ni CAPI por su cuenta.
  Esos atributos llegan a GA4 como parámetros `offer_code`, `offer_type` y `cta_placement`, registrados como dimensiones personalizadas de evento (propiedad 363767035, desde 2026-12-11). Si el tema agrega un atributo que deba verse en los informes de GA4, el parámetro nuevo se registra en GA4 → Administrar → Definiciones personalizadas (cuenta web@flacso.edu.uy); no es retroactivo.
- **NO definir selectores CSS globales invasivos sobre etiquetas nativas** (`img`, `a`, `p`, `.card`).

## 4. Comunicación e Integraciones
- **Hacia el Plugin (`flacso-uruguay-plugin`)**: Consume datos y emite eventos de tracking llamando a `flacsoMetaTrackCustom(...)`.

