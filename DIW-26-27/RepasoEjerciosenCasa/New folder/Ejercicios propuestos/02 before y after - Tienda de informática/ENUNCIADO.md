# Ejercicio propuesto 2 · ::before y ::after – Tienda de informática

> Tiempo orientativo: **40 minutos**. Practica como en el examen: sin mirar la solución ni los ejemplos resueltos.
> Puedes consultar `GUIA-ESTUDIO.md` solo si te bloqueas.

Se entrega el `index.html` ya hecho. **No se puede modificar el HTML**: solo se escribe en `style.css` (ya está enlazado y vacío).
Todo lo que se ve en la captura y **no está escrito como texto en el HTML** (etiquetas, precios, viñetas, comillas, autor, flecha, tooltip)
tiene que salir de `::before` o `::after`.

En `capturas/` tienes cómo debe quedar: `1-pagina.png` y `2-tooltip.png` (el ratón encima del icono «i»).

En el HTML hay:
- 3 `div.producto` con el nombre como texto, `data-etiqueta`, `data-precio` y la variable `--color` en el `style`.
- Una lista `ul` de ventajas.
- Un `blockquote.opinion` con un `span.autor` vacío que tiene `data-autor`.
- Un párrafo con un enlace **externo** (`https://…`), otro **interno** (`ayuda.html`) y un `span.info` con `data-tip`.

---

## Requisitos

### Base (1 punto)
1. `:root` con `Arial` a `20px`, el reset de siempre y el `body` con un fondo gris claro.
   Los bloques van en columna y centrados en horizontal, con separación entre ellos.

### Tarjetas de producto (4 puntos)
2. Las 3 tarjetas, en fila y centradas, miden `12rem × 9rem`, con un borde de **su color** (`--color`), esquinas redondeadas y el nombre centrado en negrita.
3. **`::before`**: la **etiqueta** (`data-etiqueta`) aparece en la **esquina superior derecha**, sobresaliendo un poco de la tarjeta y **girada unos 10°**.
   Tiene el fondo del color del producto, texto blanco y **no se parte en dos líneas** (ojo con «Últimas unidades»).
4. **`::after`**: el **precio** aparece abajo y centrado en horizontal, con el formato `899 €`.
   El número sale de `data-precio` y el símbolo `€` se **concatena**.

### Resto de la página (4 puntos)
5. La lista de ventajas **no tiene viñetas normales**. Cada elemento empieza por un `✔` verde.
6. La opinión va en cursiva y centrada, con unas **comillas grandes** de color: `“` delante y `”` detrás.
7. El autor sale **en su propia línea**, debajo de la frase, en gris y pequeño, con el formato `— Lucía, alumna de 2º DAW`.
8. Solo los enlaces **externos** (los que tienen un `href` que **empieza** por `http`) llevan detrás una flecha ` ↗`. El enlace a `ayuda.html` no la lleva.

### Tooltip (1 punto)
9. El `span.info` es un **círculo** azul con la «i» centrada.
   Al **pasar el ratón** por encima, aparece **encima** de él, centrado, un recuadro oscuro con el texto de `data-tip` en una sola línea. Sin el ratón encima, no se ve.

---

### Pistas (léelas solo si te atascas)
<details>
<summary>Ver pistas</summary>

- Un pseudoelemento con `position: absolute` necesita que el padre tenga `position: relative`.
- `content` puede juntar varias cosas separadas por espacios: `content: attr(data-x) " texto";`
- Para que un texto no se parta: `width: max-content`.
- Para girar: `rotate: 10deg`. Para centrar en horizontal: `left: 50%` + `translate: -50%`.
- Selector de atributo que **empieza por**: `[href^="http"]`.
- Un `::before` con `display: block` se coloca en su propia línea.
- Tooltip: el `::after` con `display: none`, y `&:hover::after { display: block; }`.
- Para un círculo: un ancho, `aspect-ratio: 1` y `border-radius: 50%`.
</details>
