# Ejercicio propuesto 3 · Animaciones – Despegue del cohete

> Tiempo orientativo: **45 minutos**. Practica como en el examen: sin mirar la solución ni los ejemplos resueltos.
> Puedes consultar `GUIA-ESTUDIO.md` solo si te bloqueas.

Se entrega el `index.html` ya hecho. **No se puede modificar el HTML** (tampoco los `style` de las estrellas):
solo se escribe en `style.css`, que ya está enlazado y vacío. **Sin JavaScript.**

En `capturas/` tienes:
- `1-inicio.png`: la página nada más cargar, con el cohete parado en la plataforma.
- `2-despegando.png`: 1,5 segundos después de pulsar «Despegar».
- `3-final.png`: cuando ha terminado todo.

En el HTML hay:
- Un `input#tChkDespegar` (checkbox) y su `label.boton`, que está **vacío**.
- Un `div.cielo` con 6 `span.estrella` (ya traen `top` y `left` en el `style`), un `div.luna`, un `div.cohete` con un `span.nave` dentro y un `div.plataforma`.
- Un `div.carga` con un `div.barra` dentro.
- Un `p.mensaje`.

---

## Requisitos

### Escena (1 punto)
1. Fondo azul muy oscuro y texto blanco. Todo va en columna y centrado.
   El checkbox no se ve. El cielo ocupa todo el ancho y el `70dvh` de alto, con un borde. **Lo que se salga del cielo no se ve.**

### Estrellas y luna (3 puntos)
2. Las estrellas son **círculos** blancos pequeños que **parpadean** sin parar: pasan de opacidad 1 a 0.1 y vuelven poco a poco (`alternate`), cada segundo.
   Esta animación se escribe con la propiedad **`animation` abreviada (shorthand)**.
3. Las estrellas **pares** parpadean con **medio segundo de retraso**, para que no lo hagan todas a la vez.
4. La luna, arriba a la derecha y grande, **gira 360°** sin parar, a velocidad constante y en 10 segundos.
   Esta animación se escribe con las **propiedades sueltas (longhand)**: `animation-name`, `animation-duration`…

### Cohete (3 puntos)
5. El cohete está **centrado sobre la plataforma** gris, que está en el suelo del cielo.
   El emoji 🚀 sale torcido, así que la `.nave` se gira para que **apunte hacia arriba**.
6. La animación **despegar** lleva el cohete desde abajo hasta **fuera del cielo por arriba**, en 3 segundos, **acelerando** (`ease-in`).
   Al terminar **se queda arriba**, sin volver a su sitio. **Al cargar la página está parada.**
7. Con `::after`, el cohete tiene una llama 🔥 **debajo, apuntando hacia abajo**, que **crece y encoge** sin parar muy rápido (0.2 s).

### Botón, barra y mensaje (3 puntos)
8. La barra verde de carga pasa de `0%` a `100%` de ancho en 3 segundos, **a saltos (10 pasos)**, no de forma continua.
   Al terminar se queda llena. **Al cargar la página está parada.**
9. El `label` es un botón con borde. Su texto sale de `::after`: pone **«Despegar»**.
10. Al **marcar el checkbox**, el cohete y la barra **arrancan**. El botón se pone rojo y su texto cambia a **«Pausar»**.
    Si se vuelve a pulsar, se **pausan** donde estén.
11. El mensaje «¡Despegue con éxito!» está oculto. Cuando se pulsa «Despegar», aparece **3 segundos después**, creciendo desde la mitad de su tamaño y apareciendo poco a poco, en 1 segundo.
    Escríbelo en **una sola línea `animation`** con los **7 valores** (nombre, duración, timing, retraso, iteraciones, dirección y *fill-mode*).
    Antes de empezar debe estar invisible, y al terminar debe quedarse visible.

---

### Pistas (léelas solo si te atascas)
<details>
<summary>Ver pistas</summary>

- Orden del shorthand: `animation: nombre duración timing retraso iteraciones dirección fill-mode;`
- `forwards` mantiene el último fotograma, y `both` también aplica el primero durante el retraso.
- Arrancar y parar sin JS: `animation-play-state: paused;` y luego `body:has(#tChkDespegar:checked) .cohete { animation-play-state: running; }`.
- Para que algo no empiece hasta pulsar, otra opción es **no ponerle la animación** hasta que el checkbox esté marcado.
- A saltos: `steps(10)` en el lugar del timing.
- `rotate` no funciona en elementos `inline`, así que la `.nave` necesita `display: inline-block`.
- Para que lo que sale del cielo no se vea: `overflow: hidden`.
- Para seleccionar las pares: `:nth-child(even)`.
</details>
