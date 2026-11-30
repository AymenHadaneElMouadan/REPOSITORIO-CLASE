# Ejercicio 3 · Animaciones – Semáforo y coche

> Basado en: `Repaso/2026-11-24 Animaciones` y U.T.3 `2026-11-04b Botón y pelota/v3`

Se entrega el `index.html` ya hecho. **Solo CSS, sin JavaScript.**

Elementos: un `input#tChkArrancar` (checkbox) con su `label.boton`, un `div.sol`, un `div.semaforo` con tres
`div.luz` (`luz-roja`, `luz-ambar`, `luz-verde`), un `div.message`, un `div.carretera` y un `div.coche`.

## Requisitos

1. Cielo azul de fondo a pantalla completa y una carretera gris que ocupa el 25 % inferior, con una línea discontinua blanca.
2. **Sol**: círculo amarillo arriba a la derecha que **gira** sin parar (una vuelta cada 10 s, velocidad constante)
   y además **late** (escala de 1 a 1,2 y vuelta) cada 2 s. Hay que usar **dos animaciones en el mismo elemento**,
   escritas con las propiedades largas (`animation-name`, `animation-duration`...), como en clase.
3. **Semáforo**: las tres luces se encienden por turnos en un ciclo de 6 s (roja 0–2 s, ámbar 2–4 s, verde 4–6 s).
   Una luz apagada se ve con `opacity: 0.2`. Cada luz tiene sus propios `@keyframes`.
4. **Coche**: cruza la carretera de derecha a izquierda en 5 s (`linear`, infinito) y a la vez "bota" un poco arriba y abajo
   (`translate`), con dirección `alternate`.
5. El coche empieza **parado** (`animation-play-state: paused`) y solo se mueve mientras el checkbox está marcado.
   El checkbox no se ve: se pulsa a través de su `label`.
6. El botón muestra el texto **"Arrancar"** y, cuando el coche está en marcha, **"Parar"** (con `::after`). Al pasar el ratón,
   crece un poco con una **transición** de 0,3 s.
7. **Mensaje** "¡Buen viaje!": no se ve al principio; a los **3 s** aparece bajando desde arriba en 1 s y **se queda** visible.
   Usa la **forma abreviada** de `animation` y el `animation-fill-mode` adecuado.

## Conceptos que se evalúan
`@keyframes` con `%` y `from/to` · varias animaciones en un elemento · propiedades largas y forma abreviada ·
`animation-delay` + `animation-fill-mode: both` · `infinite` / `alternate` · `animation-play-state` + `body:has(:checked)` ·
`transition` · `position: absolute` para animar `top` y `left`
