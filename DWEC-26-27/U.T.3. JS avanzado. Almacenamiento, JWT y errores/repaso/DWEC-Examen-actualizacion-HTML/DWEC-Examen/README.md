# Preparación del examen DWEC (repositorio `adolfo-martin/DWEC-26-27`)

Ejemplos resueltos, uno por tema, escritos con la misma metodología y el mismo estilo de código
del profesor. El repositorio original **no se ha modificado**: todo está en esta carpeta.

| Carpeta | Tema | Peso en el examen |
|---|---|---|
| `UT1-Ejemplo-Videoclub/` | U.T. 1 — JavaScript básico: lenguaje, arrays, DOM y eventos | Base (se usa en todo) |
| `UT2-Ejemplo-Recetario/` | U.T. 2 — Promesas, AJAX, concurrencia, spinner y Web Components | Medio |
| `UT3-Tarea-Guiada-Recetario/` | **Tarea guiada** de todo el tema 3 por fases, con comprobaciones y rúbrica | **Practicar antes del examen** |
| `UT3-Ejemplo-Mercadillo/` | U.T. 3 — Login, JWT, `sessionStorage`/`localStorage`, varias páginas y errores | **Alto (modelo Playmobil)** |

Cada carpeta tiene un `ENUNCIADO.md` y la solución completa y comentada.

## Cómo ejecutarlos

- **Páginas web:** abre la carpeta en VS Code y usa **Live Server** (clic derecho sobre el `.html` →
  *Open with Live Server*). No abras el HTML con doble clic: los `import` de módulos no funcionan
  con `file://`.
- **Scripts de consola:** `node code/app.js` (UT1) y `node code/promesas-intro.js` (UT2).
- **Endpoints:** abre `endpoints.rest` con la extensión **REST Client** y pulsa *Send Request*.
- Usuario de DummyJSON: `emilys` / `emilyspass`.

## Cómo estudiar con ellos

1. Lee el `ENUNCIADO.md` e intenta resolverlo tú en una carpeta vacía, **sin mirar la solución**.
2. Compara con la solución. Fíjate sobre todo en los patrones de abajo, que se repiten siempre.
3. En el examen **se entregan los «trozos de código»** (`decodeToken`, POST, GET, `sessionStorage`,
   `window.location` y `URLSearchParams`). No hace falta memorizarlos; basta con saber dónde pegarlos
   y qué valores cambiar. Está explicado en `Guias/GUIA-TROZOS-EXAMEN.md`.
4. **Los HTML también se entregan hechos.** El examen es solo JavaScript: lo primero es leer el HTML
   de cada página y apuntar sus ids y contenedores. Lo que hay que practicar hasta que salga sin
   mirar es el **JS de las vistas**: `checkToken`, el login con `submit`, pintar tablas y tarjetas
   con el DOM y `data-`, los eventos, el spinner y los mensajes.

---

## Chuleta de patrones del profesor

### Nombres
- Ids: `t` + tipo de 3 letras + Nombre: `tTxtUsername`, `tPwdPassword`, `tButLogin`, `tTabSeries`,
  `tRad…`, `tChk…`, `tSel…`, `tDiv…`, `tSpn…`, `tImg…`, `tFrm…`, `tSct…`, `tArt…`, `tH1…`.
- Variables que guardan nodos del DOM: prefijo `n` (`nTr`, `nTd`, `nRadio`, `nLabel`, `nTbody`).
- Ficheros: `services/xxx.service.js` (clases), `views/pagina.html` + `views/pagina.js`,
  `lib/xxx.lib.js` (funciones sueltas).

### Estructura de una vista
```js
import { closeSpinner, openSpinner } from "../lib/spinner.lib.js";
import { PlaymobilService } from "../services/playmobil-service.js";

await setup();                     // top-level await (el script es type="module")

async function setup() {
    const token = checkToken();
    try {
        openSpinner();
        const series = await (new PlaymobilService()).retrieveSeries(token);
        renderSeries(series);
    } catch (error) {
        alert('Hay un problema:\n' + error.message + '\nRefresque la página.');
    } finally {
        closeSpinner();            // siempre se cierra, vaya bien o mal
    }
}
```

### Método GET de un servicio con token (los 3 o 4 controles de errores)
```js
async retrieveSeries(token) {
    const url = PlaymobilService.URL_BASE + 'series';

    let response;
    try {                                          // 1. ¿Responde el servidor?
        const headers = new Headers();
        headers.append('Authorization', `Bearer ${token}`);
        headers.append('Content-Type', 'application/x-www-form-urlencoded');
        response = await fetch(url, { method: 'get', headers });
    } catch (error) {
        throw new Error(`Cannot retrieve series: ${error}`);
    }

    if (!response.ok) {                            // 2. ¿Estado 2xx?
        throw new Error(`Cannot retrieve series: [${response.status} ${response.statusText}]`);
    }

    let data;
    try {                                          // 3. ¿Es JSON?
        data = await response.json();
    } catch (error) {
        throw new Error(`Cannot retrieve series: ${error}`);
    }

    if (!data.ok) {                                // 4. Solo Playmobil: ¿data.ok?
        throw new Error(`Cannot retrieve series: ${data.message}`);
    }

    return data.series;
}
```
El POST del login es igual, pero sin la cabecera `Authorization` y con:
`method: 'post', headers: { 'content-type': 'application/json', 'accept': 'application/json' }, body: JSON.stringify({ username, password })`.

### JWT
```js
const decoded = JSON.parse(atob(token.split('.')[1]));   // => { firstname, lastname, exp, ... }
if (decoded.exp * 1000 < Date.now()) { /* caducado */ }
```
Cuidado: en Playmobil los campos son `firstname`/`lastname` y en DummyJSON son
`firstName`/`lastName`. Comprueba siempre el token decodificado con `console.log`.

### Almacenamiento
```js
window.sessionStorage.setItem('token', token);   // "variable de sesión": se borra al cerrar la pestaña
window.localStorage.setItem('token', token);     // persiste aunque cierres el navegador
const token = window.sessionStorage.getItem('token');   // null si no existe
window.sessionStorage.removeItem('token');
// Objetos y arrays: serializar y deserializar
window.localStorage.setItem('cart', JSON.stringify(cart));
const cart = JSON.parse(window.localStorage.getItem('cart')) ?? [];
```

### Navegación entre páginas
```js
window.location = './boxes.html?serie=' + uuid;              // redirigir con JS
const params = new URLSearchParams(window.location.search);   // leer de la URL
const serieUuid = params.get('serie');                        // null si no viene
```

### Atributos inventados `data-`
```js
nTr.dataset.serie = serie.uuid;            // <tr data-serie="...">
nTr.dataset.productPrice = 9.99;           // camelCase en JS => data-product-price en HTML
const uuid = e.currentTarget.dataset.serie;   // currentTarget: el elemento que tiene el listener
```
En CSS: `#tSpnCart::after { content: attr(data-quantity); }`.

### Radio con label en una tabla (patrón de `series.js`)
```js
const nRadio = nTd.appendChild(document.createElement('input'));
nRadio.type = 'radio'; nRadio.name = 'serie'; nRadio.value = serie.uuid; nRadio.id = `tRad${serie.uuid}`;
nRadio.addEventListener('change', async e => { /* pedir el detalle y pintarlo a la derecha */ });
const nLabel = nTd.appendChild(document.createElement('label'));
nLabel.setAttribute('for', `tRad${serie.uuid}`);   // ¡ojo! nLabel.for NO funciona (es htmlFor)
nLabel.textContent = serie.denomination;
```

### Concurrencia
```js
const promises = categories.map(c => service.getCategoryById(c.id));
const results = await Promise.all(promises);   // en paralelo; falla si falla una
```

### Excepciones propias
```js
export class DummyServiceError extends Error {
    constructor(message, cause, method) {
        super(`[DummyServiceError ${method}]: ${message}. ${cause}`);
    }
}
```

---

## Errores típicos que te pueden quitar nota

- Olvidar `e.preventDefault()` en el `submit` del formulario: la página se recarga.
- Redirigir con `window.location = ...` y **no hacer `return`**: el código sigue ejecutándose.
- `nLabel.for = ...` no funciona. Usa `nLabel.setAttribute('for', ...)` o `nLabel.htmlFor`.
- `cart.indexOf(objeto)` con objetos devuelve `-1`. Usa `filter` o `findIndex` por id.
- `localStorage` solo guarda strings: usa `JSON.stringify` / `JSON.parse`.
- `forEach(async ...)` no espera a nada. Usa `for...of` con `await` o `Promise.all`.
- Si un endpoint devuelve **solo IDs** (como `serie/{uuid}/boxes` de Playmobil), pide cada detalle
  con `ids.map(id => service.getById(token, id))` + `await Promise.all(...)`.
- Añadir `addEventListener` a un botón **dentro de otro manejador** acumula *listeners* en cada
  clic (pasa en `boxes.js`). Registra el *listener* una sola vez y guarda el dato en
  `dataset`, o usa `onclick`, que sustituye al anterior.
- No cerrar el spinner si hay un error: ciérralo siempre en `finally`.
- Las URLs con IP del servidor del profesor: ponlas en `static URL_BASE` para cambiarlas en un solo
  sitio.
- Mostrar mensajes de «cargando» y de error (el enunciado de Playmobil lo pide expresamente).

---

## Guías teóricas

En `Guias/` hay una guía teórica por tema que explica los conceptos y el código clave del profesor:
`GUIA-UT1-JavaScript-basico.md`, `GUIA-UT2-Asincronia-AJAX.md` y `GUIA-UT3-Almacenamiento-JWT-errores.md`.
Además, `GUIA-TROZOS-EXAMEN.md` explica cómo adaptar los trozos de código que se entregan en el examen.

## Próximo paso

Más adelante se pedirán **enunciados nuevos para practicar de forma autónoma**: uno por cada punto
de cada tema. Se guardarán en esta misma carpeta, en `Ejercicios-Propuestos/`.
