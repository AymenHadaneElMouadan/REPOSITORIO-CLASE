# Resumen final para el examen de DIW

Leyenda: ⚠️ **Te costó.** Es lo que más tiempo o pistas te pidió en los ejercicios de repaso. ⭐ **Clave en el examen.** Suele caer o da muchos puntos.

---

## 0. Plantilla que va siempre (a memoria)

```css
:root {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 20px;
}
*, *::before, *::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body { min-height: 100dvh; }
```

- Ids en húngaro: `tChk...` (checkbox), `tRad...` (radio). Sin JavaScript y **sin tocar el HTML**.
- Anidamiento con `&` y media queries *mobile first*: `@media (width >= 768px)` y `@media (width >= 1280px)`.
- Prefiere las propiedades sueltas `translate`, `rotate` y `scale` a `transform`.

---

## 1. Maquetación (flex, grid y media queries)

**Conceptos**
- **Flex:** `display: flex`, `flex-direction`, `justify-content` (eje principal), `align-items` (eje cruzado) y `gap`. `flex: 1 1 0` hace que un hijo ocupe el espacio sobrante.
- **Grid:** `grid-template-columns`, `grid-template-areas` + `grid-area`, `span` y `gap`.
- ⭐ **Una plantilla para el `body` y otra para el `main`.** Puedes tener un grid dentro de otro: el `body` coloca cabecera, main, aside y pie, y el `main` coloca las noticias.
- ⭐ **Colocación automática.** No hace falta un `grid-area` para cada noticia. Con `grid-template-columns: 1fr 1fr` las noticias se reparten solas de dos en dos.

**⚠️ Lo que te costó**
- **Pie pegado al final en móvil.** El hueco entre la última noticia y el pie solo aparece cuando la pantalla es **más alta que el contenido**. Hace falta `min-height: 100dvh` en el `body` y que el `main` crezca (`flex: 1` o una fila `1fr`). Pruébalo siempre con varios tamaños de pantalla, no solo con 380px.
- **Repartir las noticias de dos en dos en tablet.** La solución era un grid dentro del `main`, no tres columnas en el `body`.
- **Que el `ul` rellene todo su hueco:** `height: 100%` en el `ul` para que los `li` puedan repartir la altura.
- Restos que sobran: `;;`, un `justify-content` sin efecto y propiedades repetidas en la media query.

---

## 2. `::before` y `::after`

**Conceptos**
- ⭐ **Sin `content` no hay pseudoelemento.** Puede ser texto, un emoji o `attr(data-x)`, y se concatena con espacios: `content: attr(data-precio) " €";`.
- ⭐ **Posicionarlo:** el pseudoelemento lleva `position: absolute` y el padre `position: relative`.
- ⭐ **Centrar en horizontal:** `left: 50%` + `translate: -50%`. Nunca números a ojo como `left: -325%`.
- `width: max-content` o `white-space: nowrap` para que el texto no se parta.
- `display: block` en un `::before` lo pone en su propia línea.
- Tooltip: `&::after { display: none }` y `&:hover::after { display: block }`.
- Círculo: un ancho, `aspect-ratio: 1` y `border-radius: 50%`.
- Selector de atributo: `[href^="http"]` empieza por, `[href$=".pdf"]` termina en, `[href*="diw"]` contiene, `[data-nivel="medio"]` igual a.

**⚠️ Lo que te costó (repásalo)**
1. **`&::before` frente a `::before` sin `&`.**
   - `.opinion { ::before {} }` equivale a `.opinion ::before`, con espacio: el `::before` de los **descendientes**. Por eso las comillas se le pusieron al `span.autor`.
   - `&::before` va **dentro del bloque del elemento que lleva el pseudoelemento**. Si lo pones en el padre (`.productos { &::before }`), se lo aplicas al padre y la página se descoloca.
2. **Un `span` es `inline` y no acepta `width` ni `height`.** Necesita `inline-block`. Lo mismo pasa con `rotate`.
3. **El círculo de la «i» es el propio `span`, no un pseudoelemento.** El pseudoelemento queda libre para el tooltip.
4. **Formatos exactos del enunciado.** Cuestan puntos aunque «se vea bien»: el espacio en `"899 €"` y en `" ↗"`, y la raya larga `"— "` en lugar de `--`.
5. **Herencia.** Si pones negrita o cursiva al padre, el hijo la hereda: el autor salía en negrita. Lo que en la captura destacaba era el **tamaño**, no el grosor.
6. `vertical-align: middle` para alinear unas comillas grandes con el texto.

---

## 3. Animaciones (`@keyframes`)

**Conceptos**
- ⭐ **Orden del atajo:** `animation: nombre duración timing retraso iteraciones dirección fill-mode;`
  - Ejemplo: `animation: mensaje 1s linear 3s 1 normal both;`
- Propiedades sueltas: `animation-name`, `-duration`, `-timing-function`, `-delay`, `-iteration-count`, `-direction`, `-fill-mode` y `-play-state`.
- ⭐ **`fill-mode`:**
  - `none`: sin efecto fuera de la animación.
  - `forwards`: se queda con el último fotograma.
  - `backwards`: durante el retraso toma el primer fotograma (`from`).
  - `both`: las dos cosas a la vez.
- `steps(10)` avanza a saltos. Timing: `linear`, `ease-in` (acelera), `ease-out` (frena) y `ease-in-out`.
- ⭐ **Pausar y reanudar sin JavaScript:** `animation-play-state: paused` en el estado normal y `body:has(#tChk:checked) .x { animation-play-state: running }`.
- `alternate` + `infinite` para ir y volver, como el parpadeo o la llama.

**⚠️ Lo que te costó**
1. **`transition-timing-function` frente a `animation-timing-function`.** Las transiciones y las animaciones tienen propiedades distintas.
2. **`forwards` frente a `both`.** Con `both` el `from` se aplica **ya durante el retraso**, así que defines el «invisible al principio» dentro de la animación. Si el enunciado pide un `fill-mode` concreto, usa ese.
3. **Centrar emojis.** Usa `line-height: 1` y `left: 50%` + `translate: -50%`. Ojo con mezclar `transform` y `translate`: las propiedades sueltas se aplican **antes** que `transform`.
4. **El emoji del fuego no está en el HTML:** sale del `content` de un pseudoelemento.
5. **Las estrellas no se veían** porque al pseudoelemento le faltaba `content` y `&`.

---

## 4. Combinadores

**Conceptos (lo más preguntable)**

| Selector | Significa |
|---|---|
| `A B` | B descendiente de A, a cualquier nivel |
| `A > B` | B hijo **directo** de A |
| `A + B` | el B que va **justo después** de A |
| `A ~ B` | **todos** los B hermanos que van después de A |
| `A:has(B)` | el A que **contiene** un B (permite «subir» al padre) |
| `A:has(+ B)` | el A cuyo **siguiente hermano** es B |

- ⭐ **Patrón del radio o checkbox con label:**
  - `input:checked + label { ... }`
  - `input:checked + label + p { display: block; }`
- ⭐ **Patrón del tema oscuro:** `body:has(#tRadOscuro:checked) { ... }`
- ⭐ **Tarjeta que contiene el marcado:** `.pregunta:has(input:checked) { box-shadow: 0 0 10px steelblue; }`
- ⭐ **Abrir todas:** `#tChkTodas:checked ~ .faq p { display: block; }`, porque `.faq` es hermana **posterior** del checkbox.
- Pares e impares: `:nth-child(even / odd / 2n+1)`. `:nth-of-type` cuenta solo los del mismo tipo.
- `box-shadow: x y desenfoque [expansión] color`. Con `0 0` sale alrededor.
- ⭐ **Transiciones:** `transition-property` + `transition-duration` en el **estado normal**, no en el `:checked`. Así se anima al abrir y al cerrar.

**⚠️ Lo que te costó**
1. **Leer un selector largo.** Se lee de izquierda a derecha, y el estilo va **al último elemento**. Todo lo anterior son condiciones.
2. **Por qué `~` y no `+` en los iconos.** El motivo es la **estructura del HTML**: entre el `a` y `.icono-word` está `.icono-pdf`, así que `+` nunca llega. No es que «el `+` esté ocupado».
3. **Resolver por posición en vez de por atributo.** Si piden `[data-nivel="medio"]`, no uses `span + span`.
4. **Dejar apartados sin hacer.** El reto final del repaso de clase y los requisitos 8 y 9 del ejercicio 04 quedaron sin resolver.
5. **Valores exactos.** `darkblue` y no `blue`, `0.5s` y no `1s`, `display: block` y no `inline-block`.

---

## 5. Lo más importante para el examen

1. **Haz todos los requisitos, aunque sea a medias.** Un requisito sin hacer resta mucho más que un detalle mal pulido. Si te atascas, pasa al siguiente y vuelve después.
2. **Lee el enunciado al pie de la letra:** colores, tiempos, `display`, formato del texto y qué `fill-mode` o selector se pide.
3. **Comprueba cada estado:** pantalla pequeña y grande, radio y checkbox marcados y sin marcar, *hover*, y al principio y al final de la animación.
4. **Las cuatro reglas que más fallos dan:**
   - `content` en los pseudoelementos.
   - `relative` en el padre y `absolute` en el hijo.
   - `inline-block` para dar tamaño o girar.
   - La transición en el estado normal.
5. **Controla el `&`:** dentro del bloque del elemento correcto y sin espacio delante del pseudoelemento.
6. **Limpia los restos:** `;;`, propiedades repetidas, `position` que no hace de referencia de nada y `content` en un elemento que no es pseudoelemento.
