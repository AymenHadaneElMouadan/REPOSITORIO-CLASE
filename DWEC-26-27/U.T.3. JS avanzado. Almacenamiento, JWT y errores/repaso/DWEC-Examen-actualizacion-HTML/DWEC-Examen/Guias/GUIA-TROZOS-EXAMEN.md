# Cómo usar los «trozos de código para examen»

En el examen **se entrega** el fichero `trozos de código para examen.txt`. No hace falta saberlo
escribir de memoria. Lo que sí hay que saber es:

1. **Dónde pegar** cada trozo: casi todos tienen que ir dentro de una función o de un método.
2. **Qué valores cambiar**: están marcados abajo con 🔧.
3. **Qué NO viene en los trozos** y hay que escribir a mano: las vistas, el DOM, los eventos, el
   spinner y `checkToken`. Es donde está la mayor parte de la nota.

Índice:
1. Trozo `decodeToken`
2. Trozo POST (login)
3. Trozo GET (endpoints con token)
4. Trozo `sessionStorage`
5. Trozo `window.location`
6. Trozo `URLSearchParams`
7. Ejemplo completo: el servicio de Playmobil hecho con los trozos
8. Lo que NO viene en los trozos (hay que dominarlo)
9. Errores típicos al adaptar los trozos

---

## 1. Trozo `decodeToken`

```js
function decodeToken(token) {
    const parseJwt = token => {
        try {
            return JSON.parse(atob(token.split('.')[1]));
        } catch (error) {
            throw new Error(`Problem decoding token "${token}": ${error.message}.`);
        }
    }
    const tokenDecodificado = parseJwt(token);
    return tokenDecodificado;
}
```

**Dónde ponerlo:** en `src/lib/decode-token.lib.js`, añadiendo `export` delante de `function`:
```js
export function decodeToken(token) { ... }
```
Después se importa en cada vista que muestre el nombre:
`import { decodeToken } from '../lib/decode-token.lib.js';`

**Qué cambiar:** nada. 🔧 Solo hay que saber **qué campos trae** el token al usarlo. Compruébalo
con `console.log(decodeToken(token))`:
```js
const { firstname, lastname } = decodeToken(token);     // Playmobil: firstname / lastname
// DummyJSON: firstName / lastName (con N mayúscula)
```

---

## 2. Trozo POST (login)

```js
const url = '';                                          // 🔧 1

let response;
try {
    response = await fetch(url, {
        method: 'post',
        headers: { 'content-type': 'application/json', 'accept': 'application/json' },
        body: JSON.stringify({ username, password })     // 🔧 2
    });
} catch (error) {
    throw new Error(`Cannot validate user: ${error}`);   // 🔧 3 (texto)
}
if (!response.ok) { throw new Error(`Cannot validate user: [${response.status} ${response.statusText}]`); }
let data;
try { data = await response.json(); } catch (error) { throw new Error(`Cannot validate user: ${error}`); }
if (!data.ok) { throw new Error(`Cannot validate user: ${data.message}`); }   // 🔧 4
return data.;                                            // 🔧 5
```

**Dónde ponerlo:** tiene `await`, `throw` y `return`, así que **no puede ir suelto**. Va dentro de
un método `async` de una clase, en `src/services/auth-service.js`:
```js
export class AuthService {
    async validateUser(username, password) {   // los parámetros dan valor a username y password
        // ← aquí se pega el trozo
    }
}
```

| 🔧 | Qué cambiar | Playmobil | DummyJSON |
|---|---|---|---|
| 1 | La URL del login (cópiala del `.rest` o del enunciado) | `'http://127.0.0.1:7081/api/login_user'` (comprueba IP, puerto y ruta) | `'https://dummyjson.com/auth/login'` |
| 2 | Los campos que pide el servidor | `{ username, password }` (se deja igual) | `{ username, password, expiresInMins: 60 }` (opcional) |
| 3 | El texto de los mensajes de error | Se puede dejar `Cannot validate user` | Igual |
| 4 | La comprobación `data.ok` | **Se deja** (el servidor devuelve `ok`) | **Se borra** (DummyJSON no devuelve `ok` y siempre fallaría) |
| 5 | La propiedad que se devuelve | `return data.accessToken;` | `return data.accessToken;` |

> `{ username, password }` es la forma abreviada de `{ username: username, password: password }`.
> Si el servidor esperara otros nombres, por ejemplo `user` y `pass`, se escribiría
> `{ user: username, pass: password }`.

---

## 3. Trozo GET (endpoints con token)

```js
const url = '';                                              // 🔧 1

let response;
try {
    const headers = new Headers();
    headers.append('Authorization', `Bearer ${token}`);      // 🔧 2 (de dónde sale token)
    headers.append('Content-Type', 'application/x-www-form-urlencoded');
    response = await fetch(url, { method: 'get', headers });
} catch (error) {
    throw new Error(`Cannot retrieve series: ${error}`);     // 🔧 3 (texto, 4 veces en total)
}
if (!response.ok) { throw new Error(`Cannot retrieve series: [${response.status} ${response.statusText}]`); }
let data;
try { data = await response.json(); } catch (error) { throw new Error(`Cannot retrieve series: ${error}`); }
if (!data.ok) { throw new Error(`Cannot retrieve series: ${data.message}`); }   // 🔧 4
return data.;                                                // 🔧 5
```

**Dónde ponerlo:** un método `async` por endpoint, todos en la misma clase
(`src/services/playmobil-service.js`). **El token llega como parámetro**, igual que el id cuando
hace falta:
```js
export class PlaymobilService {
    static URL_BASE = 'http://127.0.0.1:7082/api/';   // la IP y el puerto en UN solo sitio

    async retrieveSeries(token) { /* trozo GET */ }
    async retrieveSerieById(token, serieId) { /* trozo GET */ }
    async retrieveBoxesBySerie(token, serieId) { /* trozo GET */ }
}
```

| 🔧 | Qué cambiar | Ejemplo |
|---|---|---|
| 1 | La URL, **concatenando el id** si el endpoint lo lleva | `PlaymobilService.URL_BASE + 'serie/' + serieId + '/boxes'` o `` `${PlaymobilService.URL_BASE}serie/${serieId}/boxes` `` |
| 2 | Nada, pero `token` **debe ser un parámetro** del método | `async retrieveSeries(token)` |
| 3 | El texto «series» por lo que se pide, en los **4** `throw` | `Cannot retrieve boxes` |
| 4 | `data.ok`: se deja con Playmobil y **se borra** con DummyJSON | — |
| 5 | La propiedad del JSON que contiene los datos (**mírala en el `.rest`**) | `data.series`, `data.serie`, `data.boxes`, `data.box`… |

> Con DummyJSON, el 5 depende del endpoint: las categorías devuelven el array directamente
> (`return data;`) y los productos vienen en `data.products`.

---

## 4. Trozo `sessionStorage`

```js
window.sessionStorage.setItem('token', token);          // GUARDAR (en login.js, tras validar)
const token = window.sessionStorage.getItem('token');   // LEER (en cada página protegida)
```
- 🔧 **El nombre de la clave** (`'token'`). Puedes dejarlo o poner `'token-playmobil'`, pero debe
  ser **exactamente el mismo** en todos los ficheros. Un error de escritura hace que nunca
  encuentre el token.
- La primera línea va en `login.js`, justo después del `await service.validateUser(...)`. La segunda
  va en el `checkToken()` de cada vista.
- Que el trozo use **`sessionStorage`** (no `localStorage`) confirma lo que pide el enunciado:
  «almacenar el token en una variable de sesión».
- Para **cerrar sesión**: `window.sessionStorage.removeItem('token');`.

---

## 5. Trozo `window.location`

```js
window.location = '/view/index.html';
```
- 🔧 **La ruta.** Ojo: en el trozo pone `/view/` (en singular), pero la carpeta del proyecto es
  **`views`**. Con rutas absolutas (empiezan por `/`) depende de dónde se abrió Live Server. **Lo
  más seguro es una ruta relativa**, porque todas las vistas están en la misma carpeta:
  `window.location = './index.html';`
- 🔧 **Con parámetro**, para pasar un dato a la siguiente página:
  ```js
  window.location = `./boxes.html?serie=${serieUuid}`;
  window.location = `./figures.html?box=${boxUuid}`;
  ```
- Si después de la redirección hay más código, pon **`return;`** justo detrás.

---

## 6. Trozo `URLSearchParams`

```js
const params = new URLSearchParams(window.location.search);
const serieUuid = params.get('serie');   // 🔧 el nombre del parámetro
return serieUuid;
```
- 🔧 `'serie'` debe coincidir con lo que va detrás del `?` en la URL que se envía en el trozo 5.
  En `boxes.html?serie=…` es `'serie'`; en `figures.html?box=…` es `'box'`.
- Tiene un `return`, así que va **dentro de una función**:
  ```js
  function extractSerieFromUrl() {
      const params = new URLSearchParams(window.location.search);
      const serieUuid = params.get('serie');
      return serieUuid;            // null si la URL no trae ?serie=
  }
  ```

---

## 7. Ejemplo completo: el servicio de Playmobil hecho con los trozos

Así quedan los trozos pegados y adaptados. Lo que se ha cambiado está marcado con `// 🔧`.

```js
export class PlaymobilService {
    static URL_BASE = 'http://127.0.0.1:7082/api/';               // 🔧 IP y puerto del examen

    async retrieveBoxesBySerie(token, serieId) {                  // 🔧 token e id como parámetros
        const url = `${PlaymobilService.URL_BASE}serie/${serieId}/boxes`;   // 🔧 URL

        // Comprueba si el servidor está encendido
        let response;
        try {
            const headers = new Headers();
            headers.append('Authorization', `Bearer ${token}`);
            headers.append('Content-Type', 'application/x-www-form-urlencoded');

            response = await fetch(url, {
                method: 'get',
                headers
            });
        } catch (error) {
            throw new Error(`Cannot retrieve boxes: ${error}`);           // 🔧 texto
        }

        // Comprueba si el fetch fue correcto
        if (!response.ok) {
            throw new Error(`Cannot retrieve boxes: [${response.status} ${response.statusText}]`);
        }

        // Comprueba si estoy recibiendo JSON
        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error(`Cannot retrieve boxes: ${error}`);
        }

        // Comprueba si el data es correcto
        if (!data.ok) {
            throw new Error(`Cannot retrieve boxes: ${data.message}`);
        }

        return data.boxes;                                                // 🔧 propiedad
    }
}
```

Tabla de los endpoints de Playmobil. Comprueba siempre la propiedad del `return` en el `.rest`; las
marcadas con «?» no aparecen en el código del profesor y son las más probables.

| Método del servicio | Parámetros | URL (tras `URL_BASE`) | `return` |
|---|---|---|---|
| `validateUser` (AuthService, POST) | `username, password` | puerto 7081: `/api/login_user` | `data.accessToken` |
| `retrieveSeries` | `token` | `series` | `data.series` |
| `retrieveSerieById` | `token, serieId` | `serie/${serieId}` | `data.serie` |
| `getBoxesBySerie` | `token, serieId` | `serie/${serieId}/boxes` | `data.boxes` → ⚠️ **array de UUIDs, no de cajas** |
| `getBoxById` | `token, boxId` | `box/${boxId}` | `data.box` → `{ uuid, denomination, description, image, price }` |
| `retrieveFiguresByBox` | `token, boxId` | `box/${boxId}/figures` | `data.figures` ? (probablemente también UUIDs) |
| `retrieveFigureById` | `token, figureId` | `figure/${figureId}` | `data.figure` ? |

> ⚠️ **Novedad del código del profesor (commit «viernes», `boxes.js`):** el endpoint de las cajas
> de una serie **solo devuelve los identificadores**. Para pintar cada caja hay que pedir su detalle
> con `getBoxById`, **todas a la vez con `Promise.all`**:
> ```js
> const boxesIds = await service.getBoxesBySerie(token, serieUuid);   // ['df94…', '5297…', …]
> const promises = boxesIds.map(boxId => service.getBoxById(token, boxId));
> const boxes = await Promise.all(promises);                           // [{ uuid, denomination, … }, …]
> ```
> Seguramente pase lo mismo con las figuras de una caja. Mira la respuesta en el `.rest` antes de
> programar.

Imágenes: `'http://127.0.0.1:7082/assets/' + serie.image`. Esta URL va en la vista, no en el
servicio.

---

## 8. Lo que NO viene en los trozos (hay que dominarlo)

Con los servicios hechos a partir de los trozos, **la nota se juega en las vistas**. Esto hay que
saber escribirlo sin ayuda:

1. **Estructura de la vista:** `import` de los servicios, `await setup();` y
   `try` / `catch` / `finally` con el spinner.
   ```js
   import { PlaymobilService } from '../services/playmobil-service.js';

   await setup();

   async function setup() {
       const token = checkToken();
       if (!token) return;
       try {
           openSpinner();
           const boxes = await (new PlaymobilService()).retrieveBoxesBySerie(token, extractSerieFromUrl());
           renderBoxes(boxes);
       } catch (error) {
           alert('Hay un problema:\n' + error.message);
       } finally {
           closeSpinner();
       }
   }
   ```
2. **`checkToken()`**: leer el token (trozo 4), redirigir si no hay (trozo 5) y `return token`.
3. **Mostrar el nombre del usuario** con `decodeToken` (trozo 1) y desestructuración.
4. **El login**: el evento `submit`, `e.preventDefault()`, leer los `.value`, llamar al servicio,
   guardar el token (trozo 4) y redirigir (trozo 5).
5. **Pintar tablas con el DOM**: `createElement`, `appendChild`, `textContent`, radios y checkboxes
   con su `label for`, y los atributos `data-` con `dataset`.
6. **Eventos**: `change` en los radios, `click` en los botones y en las filas, y
   `e.target` / `e.currentTarget` / `closest('tr')`.
7. **Mensajes de carga y error** y el **spinner** (`spinner.lib.js`; si no lo dan, basta con un
   `<p>` con «Cargando…»).
8. **Leer el HTML entregado.** En el examen los HTML **ya vienen hechos** y no se tocan. Antes de
   programar cada página, apunta:
   - los ids que vas a usar (`#tTabSeries`, `#tSctBoxes`, `#tButGotoFigures`…);
   - dónde está el `<tbody>` o el contenedor vacío que hay que llenar;
   - qué elementos empiezan ocultos (`hidden`) o deshabilitados (`disabled`);
   - qué JS carga la página (`<script type="module" src="./xxx.js">`).

   Si escribes un id que no existe, `querySelector` devuelve `null` y aparece
   `Cannot read properties of null`.

---

## 9. Errores típicos al adaptar los trozos

- Dejar `return data.;` sin la propiedad: es un **error de sintaxis** y rompe el fichero entero
  (y todas las páginas que lo importan).
- Dejar `if (!data.ok)` con un servidor que no devuelve `ok` (DummyJSON): **siempre** lanza el
  error con el mensaje `undefined`.
- Pegar el trozo suelto en la vista, sin método `async`: da error por usar `return` fuera de una
  función.
- Declarar `const url` dos veces en el mismo método. Pasa si se pegan los trozos POST y GET juntos,
  porque los dos empiezan con `const url = ''`.
- Usar `token` en el GET sin haberlo recibido como parámetro: `token is not defined`.
- Cambiar el texto de error en un `throw` y olvidar los otros tres. No rompe nada, pero queda poco
  profesional.
- Usar claves distintas en `setItem` y `getItem` (`'token'` frente a `'token-playmobil'`).
- Dejar la ruta `/view/index.html` del trozo en lugar de `./index.html` (la carpeta es `views`).
- Olvidar el `export` en la clase o en `decodeToken`, o el `.js` en la ruta del `import`.
- No poner `await` al llamar al servicio desde la vista: se obtiene una `Promise` en lugar de los
  datos.
