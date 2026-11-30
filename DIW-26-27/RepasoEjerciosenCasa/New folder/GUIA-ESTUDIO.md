# Guía de estudio – Examen DIW (carpeta Repaso)

Esta guía resume **cómo trabaja el profesor** en la carpeta `Repaso` del repositorio
(`repo-profesor-referencia/Repaso`). En el examen conviene escribir el código **igual que él**.

El examen tendrá 4 ejercicios:

| Tema | Ejercicios del profesor en los que basarte | Ejemplo resuelto aquí |
|------|-------------------------------------------|-----------------------|
| Maquetación | `2026-11-16 Maquetación` | `Ejemplos resueltos/01 Maquetación - Intranet del instituto` |
| before y after | `2026-11-17 .../01 Tarjeta de visita`, `02 staff` | `Ejemplos resueltos/02 before y after - Empleados del mes` |
| Animaciones | `2026-11-24 Animaciones` (+ U.T.3 `Botón y pelota v3`) | `Ejemplos resueltos/03 Animaciones - Semáforo y coche` |
| Combinadores | `2026-11-18 Combinadores CSS`, `2026-11-25 banderas`, `2026-11-25b párrafos` | `Ejemplos resueltos/04 Combinadores - Carta del restaurante` |

---

## 1. Estructura que usa SIEMPRE

- Una carpeta por ejercicio con `index.html` y `style.css`.
- En el `<head>`: `<link rel="stylesheet" href="style.css">`.
- **Todo se resuelve con CSS**. En Repaso no hay JavaScript.
- El `style.css` empieza casi siempre así:

```css
:root {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 20px;               /* así 1rem = 20px */
    --color-header: red;           /* variables CSS */
}

*, *::before, *::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100dvh;            /* o height: 100dvh si quiere pantalla fija */
}
```

- Usa **CSS anidado** (nesting) con `&`:

```css
.card {
    position: relative;
    &::before { ... }
    &:last-child { ... }
    .alumno { ... }      /* descendiente sin & */
}
```

- **Nombres**
  - Clases en kebab-case: `header-app`, `aside-app-left`, `alumno-1`.
  - Ids en notación húngara (tipo + nombre): `tRadCTO` (radio), `tChkEspana` (checkbox), `tSpnCounter` (span).

---

## 2. Maquetación (flex + grid + media queries)

Lo hace **mobile first**:

1. **Móvil (sin media query)**: `body { display: flex; flex-direction: column; }`.
   - Reordena con `order: N` (el orden visual no depende del HTML).
   - Oculta lo que sobra con `display: none` (nav, asides).
   - El `main` crece: `flex: 1 1 0;` (equivale a `flex-grow: 1`).
   - Los hijos del main en columna, también con `flex: 1 1 0`.
2. **Tablet**: `@media screen and (width >= 768px)`
   - `body { height: 100dvh; display: grid; grid-template-columns: auto 1fr; grid-template-rows: auto auto 1fr auto; }`
   - Un elemento que ocupa toda la fila: `grid-column: span 2;`
   - Vuelve a mostrar con `display: block`.
   - Contenido largo: `overflow-y: scroll` (o `auto`).
   - Menú: `ul { display: flex; flex-direction: column; height: 100% }` y `li { flex: 1 1 0; align-content: center; }`.
3. **Monitor**: `@media screen and (width >= 1280px)`
   - El main pasa a rejilla: `display: grid; grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(2, 1fr);`

**Recuerda:**
- Con `order`, los elementos sin order valen 0 y van primero.
- `flex: 1 1 0` reparte el espacio a partes iguales; `flex-grow: 1` reparte solo el espacio que sobra.
- En grid, `span 2` ocupa 2 columnas; `grid-column: 1 / -1` ocupa todas.
- `grid-template-areas` también entra (lo visteis en U.T.2 "General por áreas").

---

## 3. Pseudoelementos ::before y ::after

Patrón del profesor (tarjeta de visita y staff):

```css
.card {
    position: relative;                 /* el padre, relative */

    &::before {
        content: attr(data-role);       /* SIEMPRE hace falta content */
        position: absolute;             /* el pseudoelemento, absolute */
        top: -10%;
        left: 50%;
        translate: -50%;                /* centrar en horizontal */
        width: max-content;             /* que no se parta el texto */
    }

    &::after {
        content: attr(data-phone) " " attr(data-email);  /* se pueden concatenar */
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        border-top: inherit;            /* hereda el borde del padre */
    }
}
```

- Los datos van en el HTML como atributos `data-*` y se leen con `attr()`.
- Imagen pasada por variable: `style="--image: url(...)"` en el HTML, y en el CSS
  `content: ""; background-image: var(--image); background-size: cover; aspect-ratio: 1; border-radius: 50%;`.
- `content: ""` cuando el pseudoelemento solo es decorativo (círculo, imagen...).
- `::before` y `::after` **no funcionan** en `<input>` ni en `<img>`.
- Para el texto: `text-transform` (uppercase, capitalize, initial), `text-wrap: balance`.
- Para centrar el padre: `display: grid; place-content: center;`.

---

## 4. Animaciones (@keyframes)

```css
.message {
    position: absolute;                     /* para animar top y left */
    animation-name: movement, heart-beat;   /* varias animaciones separadas por comas */
    animation-duration: 10s, 1s;
    animation-fill-mode: both;
    animation-iteration-count: infinite;
    animation-timing-function: linear;
    animation-direction: normal;
}

@keyframes movement {
    0%   { top: 10%; left: 10%; }
    33%  { top: 20%; left: 80%; }
    66%  { top: 80%; left: 60%; }
    100% { top: 10%; left: 10%; }
}
```

**Forma abreviada.** El profesor la escribe en este orden:
`animation: nombre duración timing retraso iteraciones dirección fill-mode;`

```css
animation:
    show 2s linear 4s 1 normal both,
    up   4s linear 4s 1 normal both;
```

- `from` / `to` equivalen a `0%` / `100%`.
- **Retraso + `fill-mode: both`**: el elemento se queda en el primer fotograma mientras espera y en el último cuando acaba.
- Para que aparezca algo más tarde: `@keyframes show { from { display: none } to { display: block } }`.
- **Pausar o arrancar con un checkbox, sin JS** (Botón y pelota v3):

```css
.pelota { animation-play-state: paused; }
body:has(#tChkBoton:checked) .pelota { animation-play-state: running; }
```

- Propiedades que anima: `top`, `left`, `bottom`, `scale`, `translate`, `rotate`, `background-color`, `opacity`...
- **Transiciones** (más sencillas): `transition-duration: 2s; transition-property: color;`. Pasan de un estado a otro cuando cambia algo (`:checked`, `:hover`).

---

## 5. Combinadores y "pestañas sin JavaScript"

| Combinador | Significa | Ejemplo del profesor |
|-----------|-----------|----------------------|
| `A B` | B descendiente de A (a cualquier nivel) | `.contenedor-titulos h3` |
| `A > B` | B hijo directo de A | `td:first-child > label` |
| `A + B` | B es el **primer hermano** justo después de A | `input[type=radio]:checked + p` |
| `A ~ B` | B es **cualquier hermano** posterior a A | `input:checked ~ p` |
| `A:has(B)` | A **contiene** B (o, con `+`, va justo antes de B) | `label:has(+input[type=radio]:checked)` |

**Truco estrella.** Un `input` oculto y un `label for` hacen de botón:

```html
<label for="tRadCTO">CTO</label>
<input type="radio" name="cargo" id="tRadCTO">
<p>Texto que se muestra al pulsar el label</p>
```

```css
input[type=radio], p { display: none; }
input[type=radio]:checked + p { display: block; }
label:has(+input[type=radio]:checked) { text-decoration: underline; }
```

- **radio** con el mismo `name`: solo uno marcado a la vez (pestañas, acordeón).
- **checkbox**: se marca y se desmarca (activar o desactivar cosas).
- Si el label está lejos del input (otra tabla u otra lista), el `for` sigue funcionando. Para darle estilo al label, usa `body:has(#id:checked) label[for=id]`.
- **Selectores de atributo**: `input[type=radio]`, `label[for=tRadvmware]`.
- **Pseudoclases**: `:checked`, `:nth-child(n)`, `:first-child`, `:last-child`, `:hover`.
- Con transición en lugar de `display`:

```css
input[type=checkbox] + span { color: white; transition-duration: 2s; }
input[type=checkbox]:checked + span { color: black; }
```

---

## 6. Checklist antes de entregar en el examen

- [ ] `link` al `style.css` correcto y la página se ve en el navegador.
- [ ] Reset `*, *::before, *::after` y `:root` con la fuente.
- [ ] Mobile first: primero sin media query y después `width >= 768px` y `width >= 1280px`.
- [ ] Los pseudoelementos tienen `content` y el padre tiene `position: relative`.
- [ ] Las animaciones llevan `position: absolute` si animan `top` y `left`.
- [ ] Cada `label for` coincide **exactamente** con el `id` del input.
- [ ] Los inputs están ocultos (`display: none`) cuando hacen de botón invisible.
- [ ] Redimensiona el navegador (F12 → modo responsive) para probar los breakpoints.
