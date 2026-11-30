# Ejercicio propuesto 1 · Maquetación – Periódico digital

> Tiempo orientativo: **50 minutos**. Practica como en el examen: sin mirar la solución ni los ejemplos resueltos.
> Puedes consultar `GUIA-ESTUDIO.md` solo si te bloqueas.

Se entrega el `index.html` ya hecho. **No se puede modificar el HTML**: solo se escribe en `style.css` (ya está enlazado y vacío).
En la carpeta `capturas/` tienes cómo debe verse la página en cada tamaño.

En el HTML los elementos van en este orden:
`header.cabecera` · `nav.menu` (con un `ul` de 5 `li`) · `main.noticias` (con 6 `article.noticia`, el primero además con la clase `portada`) · `aside.tiempo` · `aside.publicidad` · `footer.pie`.

---

## Requisitos generales (1 punto)
1. En `:root`, la fuente `Georgia, serif` a `18px` y una **variable CSS** de color para cada zona: cabecera, menú, noticias, tiempo, publicidad y pie.
2. Reset de `margin`, `padding` y `box-sizing` para todos los elementos y pseudoelementos.
3. La noticia de portada tiene un color de fondo distinto al del resto de noticias.

## Móvil, por defecto y sin media query (3 puntos)
4. Todo en **una sola columna** que ocupa **como mínimo** el alto de la pantalla.
5. El orden visual es **cabecera → tiempo → noticias → publicidad → pie**. En el HTML el tiempo va después del `main`, así que tendrás que cambiar el orden.
6. El **menú no se muestra**.
7. El `main` crece para ocupar todo el espacio libre y las noticias se colocan una debajo de otra.

## Tablet, `width >= 768px` (3 puntos)
8. La página ocupa **exactamente** el alto de la pantalla.
9. Se muestra el menú en **horizontal**, debajo de la cabecera. Las 5 opciones se reparten el ancho a partes iguales, con el texto centrado.
10. Toda la página se maqueta con **`grid-template-areas`**:
    ```
    cabecera  cabecera
    menu      menu
    noticias  tiempo
    noticias  publicidad
    pie       pie
    ```
    La columna de la derecha mide `14rem` y las noticias ocupan el resto.
11. Las noticias van en una rejilla de **2 columnas**. La noticia de **portada ocupa las 2 columnas**.
12. Si no caben todas las noticias, **solo el `main`** tiene scroll vertical, no la página.

## Monitor, `width >= 1280px` (3 puntos)
13. Las áreas cambian a **3 columnas**, y el menú pasa a la **izquierda, en vertical**:
    ```
    cabecera  cabecera  cabecera
    menu      noticias  tiempo
    menu      noticias  publicidad
    pie       pie       pie
    ```
    Menú `12rem`, noticias el resto y columna derecha `16rem`.
14. Las opciones del menú se reparten **todo el alto** disponible, con el texto centrado en vertical.
15. Las noticias pasan a una rejilla de **3 columnas × 3 filas iguales** que llena el `main`, sin scroll general.
    La **portada ocupa 2 columnas y 2 filas**, y las otras 5 noticias rellenan los 5 huecos libres.
16. Cada noticia tiene **su propio scroll vertical** si su texto no cabe.

---

### Pistas (léelas solo si te atascas)
<details>
<summary>Ver pistas</summary>

- Con `order`, los elementos que no tienen order valen 0 y se colocan **delante** de todos los demás.
- `grid-column: span 2` y `grid-row: span 2` hacen que un hijo del grid ocupe varias celdas.
- Si cambias `grid-template-areas` en un media query, también tienes que cambiar `grid-template-columns`.
- En tablet hay 5 filas y en monitor 4. Recuerda ajustar `grid-template-rows`.
- Para que el `main` tenga scroll propio, primero tiene que tener un alto limitado: `1fr` dentro de un `body` con `height: 100dvh`.
</details>
