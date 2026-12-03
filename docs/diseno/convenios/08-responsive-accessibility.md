# 8. Responsive & Accessibility Review

Ejecutado por un agente de QA independiente con Playwright y axe sobre `06-visual-design.html` (v4). Capturas y datos en el scratchpad de la sesión, carpeta `step8/` (`resp.json`, `a11y.json` y capturas `frame-*`, `focus-*`, `search-*`, `zoom200-m.png`, `real-*`). No se versionan.

## Resultados
| Comprobación | Resultado |
|---|---|
| Sin overflow horizontal en ningún ancho, incluido el zoom al 200 % | Pasa |
| Buscador de 56 / 52 px; el CTA entra | Pasa |
| Jerarquía de títulos h1 → h2 → h3 (letra) → h4 (card) | Pasa |
| `label` del buscador; `aria-live` vacío en reposo y «1 institución» con «smu» | Pasa |
| `aria-current` en la letra; Tab salta las letras desactivadas | Pasa |
| Orden de tabulación; Enter en una letra lleva el foco al `h3` del grupo | Pasa |
| Foco visible en todos los controles | Pasa |
| Contraste: cada par coincide con la tabla del paso 6; sin animaciones | Pasa |
| Búsquedas «smu», «zzz» y con tildes; letras desactivadas al buscar | Pasa |
| 1. Reglas responsive: los marcos `.d` / `.m` son fijos y no tienen `@media`. Entre 1208 y 375 px el índice de 26 columnas corta letras y sus celdas quedan por debajo de 44 px, y la grid de 4 columnas aplasta las cards (SINTEP queda con 56 px de ancho a 375) | **Falla (ALTA)** |
| 2. A 320 px, 7 columnas dan celdas de unos 41 px (< 44) | **Falla (MEDIA)** |
| 3. Falta `<html lang="es">` | **Falla (MEDIA)** |
| 4. Falta `<main>`; `landmark-unique` porque la maqueta repite marcos | Falla (BAJA) |
| 5. `aria-current` no vuelve al limpiar la búsqueda; el clic en una letra no actualiza el hash de la URL | Falla (BAJA) |

## Correcciones (en `09-prototype.html`)
1. **Breakpoints reales del sistema** (480 / 767 / 992 / 1080 / 1280) en una página fluida:
   - índice A–Z: `repeat(26, 1fr)` desde 1200 px, `repeat(13, 1fr)` desde 768 (2 filas, en lugar de 7 columnas de 130 px), `repeat(7, 1fr)` por debajo y `repeat(6, 1fr)` por debajo de 360 px;
   - grid: 4 columnas desde 1200, 3 desde 768, 2 desde 480 y 1 por debajo;
   - margen lateral de Kadence de 1,2rem, así a 1200 px cada celda mide 44,6 px.
2. A 320 px el índice pasa a 6 columnas (unos 48 px por celda).
3. `lang="es"` en `<html>`: en el prototipo lo fija un script en el `<head>`, porque el artifact envuelve el documento; en el tema lo pone WordPress con `language_attributes()`.
4. Un solo `<main id="main">`, un `nav` de migas y un `nav` «Índice alfabético».
5. `aria-current` vuelve a la letra elegida si sigue activa al limpiar la búsqueda. El clic en una letra actualiza el hash con `history.replaceState` (`#letra-a`).

El prototipo se vuelve a medir a 1280, 992, 767, 480, 375 y 320 px: overflow, letras cortadas y celdas de al menos 44 px (ver el informe del paso 9).
