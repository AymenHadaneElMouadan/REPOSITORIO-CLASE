# Ejercicio 1 · Maquetación – Intranet del instituto

> Basado en: `Repaso/2026-11-16 Maquetación`

Se entrega el `index.html` ya hecho. **No se puede modificar el HTML**: solo se trabaja en `style.css`.

La página tiene, en este orden en el HTML:
`header.header-app`, `nav.nav-app`, `main.main-app` (con 6 `div.modulo`), `aside.aside-avisos`, `aside.aside-calendario` y `footer.footer-app`.

## Requisitos

### Generales
1. Define en `:root` la fuente `Arial` a `20px` y una variable de color para cada zona.
2. Aplica el reset habitual (`margin`, `padding` y `box-sizing`) a todos los elementos y pseudoelementos.
3. Cada módulo tiene su propio color de fondo.

### Móvil (por defecto, sin media query) – **mobile first**
4. Todo en una columna, ocupando como mínimo el alto de la pantalla.
5. Orden visual: **encabezado → avisos → módulos → pie**, aunque en el HTML los avisos vayan después del main.
6. No se muestran ni el menú (`nav`) ni el calendario.
7. El main crece para ocupar el espacio libre y los módulos se reparten a partes iguales.

### Tablet (`width >= 768px`)
8. La página ocupa exactamente el alto de la pantalla, sin scroll general.
9. Rejilla de 2 columnas: el menú a la izquierda (ancho automático) y los módulos a la derecha (el resto).
10. Encabezado, avisos y pie ocupan las dos columnas.
11. El menú se muestra en vertical y sus opciones se reparten todo el alto disponible, con el texto centrado en vertical.
12. Si el texto de un módulo no cabe, el módulo tiene su propio scroll vertical.

### Monitor (`width >= 1280px`)
13. Se muestra también el calendario y se maqueta con **`grid-template-areas`**:
    ```
    header   header   header
    nav      main     calendario
    nav      avisos   calendario
    footer   footer   footer
    ```
14. Los 6 módulos se colocan en una rejilla de **3 columnas × 2 filas** iguales.

## Conceptos que se evalúan
`display: flex` + `flex-direction` + `order` + `flex: 1 1 0` · `display: grid` + `grid-template-columns/rows` + `span` · `grid-template-areas` · `@media (width >= ...)` · `overflow-y` · `100dvh`
