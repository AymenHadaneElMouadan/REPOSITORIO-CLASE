# Ejercicio propuesto 4 · Combinadores – Preguntas frecuentes

> Tiempo orientativo: **45 minutos**. Practica como en el examen: sin mirar la solución ni los ejemplos resueltos.
> Puedes consultar `GUIA-ESTUDIO.md` solo si te bloqueas.

Se entrega el `index.html` ya hecho. **No se puede modificar el HTML**: solo se escribe en `style.css` (ya está enlazado y vacío).
**Sin JavaScript**: toda la interacción sale de radios y checkboxes con su `label`.

En `capturas/` tienes:
- `1-inicio.png`: la página al cargar.
- `2-pregunta-abierta.png`: con la 2ª pregunta abierta.
- `3-oscuro-todas.png`: con el tema oscuro y «Abrir todas» marcado.

En el HTML los elementos van en este orden, **todos hermanos dentro del `body`**:
`h1` · `input#tRadClaro` + `label.tema` · `input#tRadOscuro` + `label.tema` · `input#tChkTodas` + `label.todas` (vacío) · `section.faq` · `p.aviso`.

Dentro de `.faq` hay 5 `div.pregunta`, y cada uno tiene: `input[type=checkbox]` + `label` (la pregunta) + `p` (la respuesta).

---

## Requisitos

### Base (1 punto)
1. `:root` con `Arial` a `20px` y el reset de siempre. **Ningún `input` se ve**: todo se maneja pulsando los `label`.

### Tema claro u oscuro (2 puntos)
2. Los dos `label.tema` son botones redondeados con borde azul. El del radio **marcado** tiene el fondo azul y el texto blanco.
   Usa que **cada label va justo después de su radio**.
3. Si está marcado el radio **Oscuro**, toda la página pasa a fondo oscuro y texto claro.
   El cambio se hace **poco a poco** (transición de 0.5 s).

### Preguntas (4 puntos)
4. Las preguntas que son **hijas directas** de `.faq` van en columna, separadas, con borde, y con un **borde izquierdo grueso** azul.
   Las preguntas **pares** tienen ese borde izquierdo **naranja**.
5. Las respuestas (`p`) están ocultas. Al pulsar una pregunta, se muestra **su** respuesta, la que va **justo después de su label, que va justo después de su checkbox**.
6. Cada pregunta lleva delante una flecha `▶` hecha con `::before`. Cuando está abierta, la flecha **gira 90°** con una transición.
7. La **tarjeta** de una pregunta abierta tiene una sombra azul alrededor. Fíjate que hay que seleccionar el `div` **que contiene** el checkbox marcado.

### Abrir todas y aviso (3 puntos)
8. El `label.todas` está vacío: su texto sale de `::after` y pone **«Abrir todas»**.
   Al marcarlo, cambia a **«Cerrar todas»** y se muestran **todas** las respuestas.
   Usa que la `section.faq` es una **hermana posterior** del checkbox.
9. El `p.aviso` («Pulsa una pregunta…») se ve en gris y cursiva, y **desaparece** si hay **alguna pregunta abierta** o si está marcado «Abrir todas».

---

### Pistas (léelas solo si te atascas)
<details>
<summary>Ver pistas</summary>

- `A + B`: el B que va **justo después** de A. Se puede encadenar: `A + B + C`.
- `A ~ B`: **todos** los B hermanos que van **después** de A.
- `A > B`: B **hijo directo** de A.
- `A:has(B)`: el A que **contiene** un B. Con `body:has(...)` se pregunta por algo de cualquier parte de la página.
- `:nth-child(even)` selecciona las pares.
- `rotate` no funciona en elementos `inline`, así que el `::before` necesita `display: inline-block`.
- Una transición: `transition-property` + `transition-duration` **en el estado normal**, no en el `:checked`.
</details>
