# Ejercicio 4 · Combinadores – Carta del restaurante

> Basado en: `Repaso/2026-11-18 Combinadores CSS`, `2026-11-25 combinadores banderas` y `2026-11-25b combinadores parrafos`

Se entrega el `index.html` ya hecho. **No se puede modificar el HTML** y **no se puede añadir ninguna clase**:
hay que llegar a cada elemento con **combinadores, pseudoclases y selectores de atributo**.
**Sin JavaScript.**

Estructura del `body` (todos hermanos, en este orden):
`h1` · `input#tChkAlergenos` + `label` · `ul` con 3 `label` (pestañas) ·
y tres parejas `input[type=radio]` + `section` (Entrantes, Principales y Postres), cada `section` con un `h2` y una `table`.

## Requisitos

### Pestañas (radio + label)
1. Ningún `input` se ve en pantalla.
2. Las tres opciones de la lista se muestran **en horizontal** como pestañas, sin viñetas.
3. Solo se ve la `section` cuyo radio está marcado. Al cargar, se ve **Entrantes** (ya viene `checked` en el HTML).
4. La pestaña activa tiene fondo oscuro y letra blanca. **Pista:** el label está lejos de su radio, así que
   necesitas `body:has(...)` y un selector de atributo `[for=...]`.

### Tablas
5. Las filas pares del `tbody` tienen un fondo gris claro (`nth-child`).
6. La **última celda** de cada fila (el precio) va alineada a la derecha y en negrita. Usa el combinador **hijo** `>`.
7. Cada plato tiene un checkbox oculto y un `label`. Al marcar el plato:
   - el nombre del plato cambia de color a verde y se tacha, con una **transición** de 1 s;
   - **toda la fila** (`tr`) se pone de fondo verde claro (usa `:has()`).
8. Delante del nombre de cada plato aparece `☐`, que cambia a `☑` cuando está marcado (pseudoelemento `::before` en el `label`).

### Alérgenos (combinador general de hermanos `~`)
9. Los `span` de alérgenos (los que tienen el atributo `data-alergeno`) están ocultos.
10. Al marcar "Mostrar alérgenos" se muestran **todos** los alérgenos de **todas** las secciones.
    Muestra el texto del alérgeno con `attr(data-alergeno)` en un `::after`.
11. El label "Mostrar alérgenos" se subraya cuando su checkbox está marcado (combinador `+`).

## Conceptos que se evalúan
`A + B` · `A ~ B` · `A > B` · `A B` · `:has()` · `:checked` · `:nth-child()` · `:last-child` ·
selectores de atributo `[type=radio]`, `[for=...]`, `[data-alergeno]` · `label for` / `id` · `transition`
