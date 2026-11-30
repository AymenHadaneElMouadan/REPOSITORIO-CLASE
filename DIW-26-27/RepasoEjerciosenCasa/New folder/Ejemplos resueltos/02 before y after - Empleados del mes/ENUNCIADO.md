# Ejercicio 2 · Pseudoelementos ::before y ::after – Empleados del mes

> Basado en: `Repaso/2026-11-17 Pseudoselectores before y after` (`01 Tarjeta de visita` y `02 staff`)

Se entrega el `index.html` ya hecho. **No se puede modificar el HTML**: todo lo que se ve y no está escrito como texto en el HTML
debe salir de `::before` y `::after`.

Cada empleado es un `div.employee` con:
- el **nombre** como texto,
- `data-role` (cargo), `data-initials` (iniciales),
- la variable CSS `--color` en el atributo `style`,
- un hijo vacío `span.antiguedad` con `data-years`.

## Requisitos

1. Fondo de la página oscuro y las tres tarjetas centradas en horizontal y en vertical, una al lado de otra con separación.
2. Cada tarjeta mide `12rem × 18rem`, tiene las esquinas redondeadas, sombra y un borde del color de su `--color`.
3. **`::before` de la tarjeta**: muestra el **cargo** (`data-role`) dentro de una "píldora" del color del empleado,
   montada sobre el borde superior y centrada en horizontal. El texto no se parte en varias líneas.
4. **`::after` de la tarjeta**: un **círculo** (avatar) centrado en la parte superior, que ocupa el 60 % del ancho,
   con fondo `--color` y las **iniciales** (`data-initials`) grandes y centradas dentro.
5. El nombre aparece en la parte inferior de la tarjeta, en mayúsculas y en negrita.
6. **`::before` del `span.antiguedad`**: muestra `★ N años en la empresa`, donde `N` sale de `data-years`.
   Es decir, hay que **concatenar** texto fijo y `attr()`.
7. Usa *nesting* (`&::before`, `&::after`) como en clase.

## Conceptos que se evalúan
`content` · `attr(data-*)` · concatenar en `content` · `position: relative` en el padre y `absolute` en el pseudoelemento ·
centrar con `left: 50%` + `translate: -50%` · `width: max-content` · `aspect-ratio` + `border-radius: 50%` · variables CSS desde el HTML
