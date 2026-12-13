# Guía de estudio — U.T. 3: Almacenamiento, JWT y errores ⭐ (el tema con más peso)

Este tema **junta todo lo anterior** en una aplicación de varias páginas con login. Lo que pide el
enunciado de **Playmobil** (`2026-11-27 playmobil/Playmobil.pdf`) es prácticamente un guion del
examen, así que esta guía sigue ese orden.

Índice:
1. Arquitectura de una aplicación de varias páginas (`services` / `views` / `lib`)
2. Navegación entre páginas y paso de datos por la URL
3. Web Storage: `localStorage` frente a `sessionStorage`
4. Autenticación y autorización con JWT
5. Flujo de login completo
6. Proteger páginas: `checkToken`
7. Consumir endpoints protegidos: la cabecera `Authorization: Bearer`
8. Gestión de errores por capas (el patrón de los 3 o 4 controles)
9. Pintar datos: tablas con radio, checkbox y atributos `data-`
10. La cesta: un objeto en `localStorage`
11. Validación de formularios
12. Mensajes al usuario: spinner, mensajes de estado y `alert`
13. Docker: arrancar el servidor del examen
14. Desarrollo guiado por especificaciones con IA (OpenSpec)
15. Plan de ataque para el examen

---

## 1. Arquitectura de una aplicación de varias páginas
`[2026-11-03 Concurrencia. Varias páginas]` `[2026-11-27 playmobil]`

### Teoría
Cada **pantalla** es un HTML independiente con su propio JS (`series.html` + `series.js`). Al
cambiar de página **se pierde todo el estado de JavaScript**: las variables, los objetos…
Por eso, lo que tiene que sobrevivir de una página a otra (el token, la cesta, la serie elegida)
va en **Web Storage** o en **la URL**.

Organización del profesor (la que pide el examen):
```
src/
├── services/   → clases que hablan con la API (AuthService, PlaymobilService)
├── views/      → pagina.html + pagina.js (pintar y gestionar eventos)
├── lib/        → utilidades reutilizables (spinner.lib.js, decode-token.lib.js)
├── models/     → (opcional) clases del dominio con campos privados
└── endpoints.rest
```
**Regla:** las vistas **no** hacen `fetch` directamente; llaman al servicio. El servicio **no**
toca el DOM; solo devuelve datos o lanza errores.

Esqueleto de una vista (el del profesor):
```js
import { closeSpinner, openSpinner } from "../lib/spinner.lib.js";
import { PlaymobilService } from "../services/playmobil-service.js";

await setup();          // 1. punto de entrada

async function setup() {
    const token = checkToken();                 // 2. seguridad
    try {
        openSpinner();                          // 3. informar de la carga
        const series = await (new PlaymobilService()).retrieveSeries(token);   // 4. datos
        renderSeries(series);                   // 5. pintar
    } catch (error) {
        alert('Hay un problema:\n' + error.message + '\nRefresque la página.');  // 6. error
    } finally {
        closeSpinner();
    }
}
```

---

## 2. Navegación entre páginas y paso de datos por la URL
`[2026-11-03]` `[2026-11-18]` `[playmobil/boxes.js]`

### Teoría
**Redirigir con JavaScript:**
| Código | Efecto |
|---|---|
| `window.location = './index.html'` | Navega (equivale a `window.location.href = …`) |
| `window.location.reload()` | Recarga la página actual |
| `window.location.replace(url)` | Navega **sin dejar entrada en el historial** (el botón «Atrás» no vuelve) |

> Tras `window.location = …` **el script sigue ejecutándose** hasta que el navegador cambia de
> página. Si después hay código que usa el token, puede fallar. Pon **`return`** justo después.

**Pasar datos a la siguiente página.** Hay dos formas, y el profesor usa las dos:
1. **Query string** (la que pide el enunciado: `boxes.html?serie=uuid`). Se puede compartir y
   recargar sin perder el dato.
   ```js
   // Enviar
   window.location = `./boxes.html?serie=${serie.uuid}`;
   // Recibir (trozo de código de examen)
   const params = new URLSearchParams(window.location.search);   // search = "?serie=..."
   const serieUuid = params.get('serie');                         // null si no viene
   ```
   Varios valores: `?categories=beauty,laptops` y luego `.split(',')` (lo hace el profesor el
   18/11). Si el valor puede tener espacios o `&`, usa `encodeURIComponent(valor)`.
2. **Web Storage** (`localStorage.setItem('category', id)` y leerlo en la otra página). Funciona,
   pero el dato no se ve en la URL y se queda guardado.

---

## 3. Web Storage: `localStorage` frente a `sessionStorage`
`[2026-11-03 categories.js]` (ejemplos de serialización) `[trozos de código para examen.txt]`

### Teoría
Es un almacén **clave → valor** en el navegador, **por origen** (protocolo + dominio + puerto). Así,
`127.0.0.1:5500` y `localhost:5500` tienen almacenes **distintos**.

| | `localStorage` | `sessionStorage` |
|---|---|---|
| Duración | **Permanente**, hasta que se borra | Hasta que se **cierra la pestaña** |
| Ámbito | Todas las pestañas del mismo origen | **Solo esa pestaña** |
| Uso típico | Cesta, preferencias | **Token de sesión** («variable de sesión» en el enunciado) |

API (idéntica en los dos):
```js
window.sessionStorage.setItem('token', token);
const token = window.sessionStorage.getItem('token');   // null si no existe
window.sessionStorage.removeItem('token');
window.localStorage.clear();                             // borra todo
```
**Solo guarda strings.** Los números y booleanos se convierten solos (`setItem('edad', 25)` guarda
`'25'`). Los objetos y arrays hay que **serializarlos**:
```js
// Serializar (del profesor, 2026-11-03)
window.localStorage.setItem('alumno', JSON.stringify({ nombre: 'Adolfo', apellido: 'Martín' }));
// Deserializar
const alumno = JSON.parse(window.localStorage.getItem('alumno'));
// Sin JSON.stringify se guardaría "[object Object]"
```
Otras opciones (para saber que existen): **cookies**, que viajan al servidor en cada petición y
tienen caducidad, e **IndexedDB**, una base de datos para grandes volúmenes.

### Claves para el examen
- Usa **claves con nombre propio** (`'token-playmobil'`, `'token-2026-11-17'`) para que no se
  mezclen con las de otros ejercicios en el mismo `127.0.0.1:5500`. El profesor lo hace así.
- Lee `localStorage` y `sessionStorage` en las DevTools: *Application → Storage*.

---

## 4. Autenticación y autorización con JWT
`[2026-11-10 Pequeño login Dummy]` `[2026-11-13 JWT]` `[2026-11-17/18 JWT repaso]`

### Teoría
- **Autenticación:** demostrar **quién eres** (usuario y contraseña).
- **Autorización:** qué **puedes hacer** (consultar las series si tienes un token válido).

HTTP es **sin estado**: el servidor no recuerda las peticiones anteriores. Por eso, tras el login,
el servidor entrega un **token** que el cliente envía en **cada** petición.

**JWT** (*JSON Web Token*) = tres partes en **Base64URL** separadas por puntos:
```
eyJhbGciOiJIUzI1NiIs...  .  eyJ1c2VybmFtZSI6InNvbmlh...  .  UkGytLS5UcvAxgQ7P6ya...
        HEADER                       PAYLOAD                       SIGNATURE
 { alg: 'HS256', typ }    { username, firstname, iat, exp }   HMAC(header.payload, clave secreta)
```
- **Header:** el algoritmo de firma.
- **Payload:** los **datos (*claims*)**: usuario, nombre, `iat` (*issued at*, cuándo se emitió) y
  `exp` (cuándo caduca). Ambos van en **segundos** desde 1970.
- **Signature:** la firma con una clave secreta que **solo tiene el servidor**. Si alguien cambia
  el payload, la firma deja de coincidir y el servidor rechaza el token (401).

> El payload está **codificado, no cifrado**: cualquiera puede leerlo. **Nunca** debe llevar
> contraseñas. El cliente lo lee para mostrar el nombre, pero **quien lo valida es el servidor**.

**Decodificar en el cliente** (el trozo de código de examen del profesor):
```js
export function decodeToken(token) {
    const parseJwt = token => {
        try {
            return JSON.parse(atob(token.split('.')[1]));   // [1] = payload; atob = Base64 → texto
        } catch (error) {
            throw new Error(`Problem decoding token "${token}": ${error.message}.`);
        }
    }
    return parseJwt(token);
}
```
- `split('.')[1]` toma la segunda parte (el payload).
- `atob` decodifica Base64 (`btoa` hace lo contrario).
- `JSON.parse` convierte el texto en objeto.
- Si el token está corrupto, falla y se lanza un error descriptivo.

**Comprobar la caducidad:** `decoded.exp * 1000 < Date.now()`. Se multiplica por 1000 porque
`Date.now()` va en **milisegundos**. El profesor lo deja anotado: «en el mundo real hay que ver si
el token ha caducado».

**Nombres de campos:** en Playmobil son `firstname` / `lastname`. En DummyJSON son `firstName` /
`lastName`, además de `image`. Haz `console.log(decodeToken(token))` antes de usarlos.

---

## 5. Flujo de login completo
`[playmobil/login.js]` `[2026-11-13 login.js]` `[2026-11-10 login.js]`

```
[login.html] --submit--> AuthService.validateUser(u, p)
        --POST /api/login {username,password}--> servidor
        <-- 200 { ok: true, accessToken: "eyJ..." }   |  401/400 si es incorrecto
  sessionStorage.setItem('token-playmobil', token)
  window.location = './index.html'
[index.html] decodeToken(token) -> "Sonia Silverado" en la cabecera, botón "Cerrar sesión"
```
```js
// Del profesor (Playmobil)
if (window.localStorage.getItem('token-playmobil')) {      // al entrar en el login se cierra la sesión
    window.localStorage.removeItem('token-playmobil');
}

tFrmLogin.addEventListener('submit', async e => {
    e.preventDefault();                                     // ¡imprescindible!
    const username = tTxtUsername.value;
    const password = tPwdPassword.value;
    try {
        openSpinner();
        const service = new AuthService();
        const token = await service.validateUser(username, password);
        window.localStorage.setItem('token-playmobil', token);
        window.location.href = './index.html';
    } catch (error) {
        alert('Hay un problema con el login: ' + error.message);
    } finally {
        closeSpinner();
    }
});
```
**`submit` frente a `click`:**
- El profesor usa las dos. Con `<button type="button">` + `click` (11/13) no hay validación HTML
  ni envío con Enter.
- Con `<button type="submit">` + evento **`submit` en el `<form>`**, la validación `required`
  funciona y Enter envía el formulario. Pero **hay que llamar a `e.preventDefault()`**: si no, el
  navegador envía el formulario y **recarga la página**, cortando el `fetch`.

**Cerrar sesión** (`2026-11-13 index.js`): un mismo botón cambia según el estado.
```js
document.querySelector('#tButLogin').addEventListener('click', e => {
    if (e.target.textContent === 'Iniciar sesión') {
        window.location = '/views/login.html';
    } else {
        window.localStorage.removeItem('token-13');
        window.location.reload();
    }
});
```
El enunciado de Playmobil pide que el botón muestre **la cabeza de un Playmobil** si no hay sesión
y **el nombre completo** si la hay. Es el mismo patrón, cambiando el contenido del botón.

---

## 6. Proteger páginas: `checkToken`
`[playmobil/series.js]` `[2026-11-24 products.js]` `[2026-11-10 products.js]`

### Teoría
Todas las páginas privadas empiezan comprobando el token. Es un control **de interfaz**: la
seguridad real la pone el servidor al rechazar los tokens no válidos con 401. Aun así, el cliente
debe redirigir para no mostrar una página vacía.
```js
// Del profesor (Playmobil)
function checkToken() {
    const token = window.localStorage.getItem('token-playmobil');
    if (!token) {
        alert('Identifícate.');
        window.location = './index.html';
        return;                    // devuelve undefined
    }
    return token;
}
```
**Versión completa** (la de nuestro ejemplo, `session.lib.js`), que cubre los tres casos:
1. No hay token.
2. El token está corrupto (`decodeToken` lanza un error): se borra.
3. El token ha caducado (`exp`): se borra.

En los tres se redirige al login y la vista hace `if (!token) return;` para no continuar.

**Mostrar el usuario en la cabecera** (lo pide el enunciado): tras comprobar el token, se decodifica
y se pinta `${firstname} ${lastname}`.

---

## 7. Consumir endpoints protegidos: `Authorization: Bearer`
`[playmobil/playmobil-service.js]` `[2026-11-17/18/24 services]`

### Teoría
El token se envía en la cabecera **`Authorization`** con el esquema **`Bearer`** («portador»:
quien lo presenta tiene acceso).
```js
const headers = new Headers();
headers.append('Authorization', `Bearer ${token}`);    // ¡con el espacio después de Bearer!
headers.append('Content-Type', 'application/x-www-form-urlencoded');

response = await fetch(url, { method: 'get', headers });   // { headers } = { headers: headers }
```
- `new Headers()` + `append` es lo mismo que pasar un objeto literal:
  `headers: { 'Authorization': 'Bearer ' + token }`.
- En DummyJSON, las rutas protegidas llevan el prefijo **`/auth/`**:
  `https://dummyjson.com/auth/products`.
- Sin token, o con uno caducado, el servidor responde **401 Unauthorized**, y `response.ok` vale
  `false`.

---

## 8. Gestión de errores por capas ⭐
`[trozos de código para examen.txt]` (esto **entra seguro**)

### Teoría
Una petición puede fallar en cuatro puntos distintos. El profesor controla cada uno con su propio
mensaje, para saber **exactamente qué ha fallado**:

| # | ¿Qué puede fallar? | Cómo se detecta | Ejemplo |
|---|---|---|---|
| 1 | El servidor no responde, no hay red, CORS | `fetch` **lanza** una excepción → `try/catch` | Docker apagado o IP mal escrita |
| 2 | El servidor responde con error | `!response.ok` | 401 token no válido, 404 uuid inexistente, 500 |
| 3 | La respuesta no es JSON | `response.json()` **lanza** una excepción | Una página HTML de error |
| 4 | El JSON dice que algo fue mal | `!data.ok` (**solo en el servidor Playmobil**) | `{ ok: false, message: 'Serie no encontrada' }` |

```js
async retrieveSerieById(token, id) {
    const url = PlaymobilService.URL_BASE + 'serie/' + id;

    // 1. Comprueba si el servidor está encendido
    let response;                         // declarada FUERA del try para usarla después
    try {
        const headers = new Headers();
        headers.append('Authorization', `Bearer ${token}`);
        response = await fetch(url, { method: 'get', headers });
    } catch (error) {
        throw new Error(`Cannot retrieve serie: ${error}`);
    }

    // 2. Comprueba si el fetch fue correcto
    if (!response.ok) {
        throw new Error(`Cannot retrieve serie: [${response.status} ${response.statusText}]`);
    }

    // 3. Comprueba si estoy recibiendo JSON
    let data;
    try {
        data = await response.json();
    } catch (error) {
        throw new Error(`Cannot retrieve serie: ${error}`);
    }

    // 4. Comprueba si el data es correcto
    if (!data.ok) {
        throw new Error(`Cannot retrieve serie: ${data.message}`);
    }

    return data.serie;                    // ← mira en el .rest cómo se llama la propiedad
}
```
**Flujo del error:** el **servicio lanza** el error, sube por el `await`, la **vista lo captura**
en su `try/catch`, muestra un mensaje y el `finally` cierra el spinner.

**¿`throw new Error` o una clase propia?** El profesor usa `Error` con un mensaje descriptivo en las
prácticas de JWT, y `DummyServiceError extends Error` en la del 3/11. Las dos sirven; la clase propia
permite distinguir errores con `instanceof`.

**Errores sin capturar:** si una promesa se rechaza y nadie tiene `catch`, aparece
*Uncaught (in promise)* en la consola y lo que quedaba por ejecutar no se ejecuta. Por eso toda
llamada a un servicio desde una vista va dentro de un `try`.

---

## 9. Pintar datos: tabla con radio, checkbox y `data-`
`[playmobil/series.js]` `[2026-11-24 products.js]` `[2026-11-18 categories.js]`

### Patrón «lista a la izquierda, detalle a la derecha» (series)
```js
function renderSeries(series) {
    const nTbody = document.querySelector('#tTabSeries>tbody');
    series.forEach(serie => {
        const nTr = nTbody.appendChild(document.createElement('tr'));
        nTr.dataset.serie = serie.uuid;                    // el enunciado pide data- en cada fila
        const nTd = nTr.appendChild(document.createElement('td'));

        const nRadio = nTd.appendChild(document.createElement('input'));
        nRadio.type = 'radio';
        nRadio.name = 'serie';                             // mismo name: solo uno marcado
        nRadio.value = serie.uuid;
        nRadio.id = `tRad${serie.uuid}`;
        nRadio.addEventListener('change', async e => {
            try {
                openSpinner();
                const serie2 = await (new PlaymobilService()).retrieveSerieById(checkToken(), serie.uuid);
                renderSerie(serie2);                        // pinta el detalle a la derecha
            } catch (error) { alert(error.message); }
            finally { closeSpinner(); }
        });

        const nLabel = nTd.appendChild(document.createElement('label'));
        nLabel.setAttribute('for', `tRad${serie.uuid}`);   // al pulsar el texto se marca el radio
        nLabel.textContent = serie.denomination;
    });
}

function renderSerie(serie) {
    document.querySelector('#tHeaSerie').textContent = serie.denomination;
    document.querySelector('#tParSerie').textContent = serie.description;
    document.querySelector('#tImgSerie').src = 'http://IP:7082/assets/' + serie.image;   // ruta de imágenes del enunciado
}
```
Dentro del manejador, el elemento pulsado se puede averiguar de tres formas:
1. Por *closure*: usar directamente `serie.uuid`, como hace el profesor.
2. Por el valor del radio: `e.target.value`.
3. Por el atributo de la fila: `e.target.closest('tr').dataset.serie`. Es la forma que pide el
   enunciado («emplea atributos data- … recupera con dataset»).

**Botón «Ver cajas de la serie»:**
```js
const nRadio = document.querySelector('input[name=serie]:checked');
if (!nRadio) { alert('Selecciona una serie'); return; }
window.location = `./boxes.html?serie=${nRadio.value}`;
```

### Patrón «tarjetas + detalle + botón» (cajas) — añadido por el profesor el viernes
`[playmobil/src/views/boxes.js]` y `boxes.html`

Esta página junta **cuatro cosas** que pueden caer en el examen:

1. **El endpoint devuelve IDs, no objetos**, y se resuelve con **concurrencia** (tema 2 dentro del
   tema 3):
   ```js
   async function setup() {
       const token = window.localStorage.getItem('token-playmobil');
       const params = new URLSearchParams(window.location.search);
       const serieUuid = params.get('serie');
       try {
           openSpinner();
           const service = new PlaymobilService();
           const boxes = await service.getBoxesBySerie(token, serieUuid);   // en realidad son uuids
           await renderBoxes(boxes);            // ¡await! renderBoxes es async; si no, el spinner se cierra antes
       } catch (error) {
           alert('Hay un error: ' + error.message);
       } finally {
           closeSpinner();
       }
   }

   async function renderBoxes(boxesIds) {
       const token = window.localStorage.getItem('token-playmobil');
       const service = new PlaymobilService();
       const promises = boxesIds.map(boxId => service.getBoxById(token, boxId));   // N peticiones a la vez
       const boxes = await Promise.all(promises);
       boxes.forEach(addArticle);              // se pasa la función (callback), no se llama
   }
   ```
2. **`insertAdjacentHTML` con plantilla** en lugar de `createElement`. Después se **busca el nodo
   recién creado por su id** para añadirle el evento:
   ```js
   function addArticle(box) {
       const nSection = document.querySelector('#tSctBoxes');
       nSection.insertAdjacentHTML('beforeend', `
           <article id="tArt${box.uuid}" data-box-id=${box.uuid} data-description="${box.description}">
               <header>${box.denomination}</header>
               <img src="http://192.168.0.102:7082/assets/${box.image}">
               <div>${box.price}€</div>
           </article>
       `);
       const nArticle = nSection.querySelector(`#tArt${box.uuid}`);
       nArticle.addEventListener('click', showDescription);
   }
   ```
   `insertAdjacentHTML(posición, html)` admite cuatro posiciones: `'beforebegin'`, `'afterbegin'`,
   `'beforeend'` (al final, dentro del elemento) y `'afterend'`. A diferencia de
   `innerHTML += …`, **no reconstruye** lo que ya había, así que no se pierden los *listeners* de
   las tarjetas anteriores.
3. **Guardar datos en `data-` y leerlos con `e.currentTarget.dataset`.** Se usa `currentTarget`
   porque el clic puede caer en la `<img>` o el `<header>` de dentro, y lo que interesa es el
   `<article>`:
   ```js
   function showDescription(e) {
       const nArticle = e.currentTarget;
       document.querySelector('#tDivDescription').textContent = nArticle.dataset.description;
       document.querySelector('#tButGotoFigures').textContent =
           'Ver figuras de la caja ' + nArticle.querySelector('header').textContent;
       document.querySelector('#tButGotoFigures').addEventListener('click', _ =>
           window.location.href = './figures.html?box=' + nArticle.dataset.boxId   // data-box-id → boxId
       );
   }
   ```
4. **Botón que lleva a la siguiente página** (`figures.html?box=uuid`), que leerá el parámetro con
   `URLSearchParams` y repetirá el mismo esquema.

⚠️ **Tres detalles mejorables de este código** (si los haces bien, puntúa más):
- **Se acumulan *listeners*:** cada clic en una caja **añade otro** `addEventListener` al botón.
  Si se pulsan tres cajas y luego el botón, se ejecutan tres manejadores y la redirección que gana
  es la de la **primera** caja pulsada, no la de la última. Soluciones posibles:
  ```js
  // a) Guardar la caja elegida en el propio botón y registrar el listener UNA vez (en setup)
  nButton.dataset.boxId = nArticle.dataset.boxId;
  nButton.addEventListener('click', e => window.location = './figures.html?box=' + e.currentTarget.dataset.boxId);
  // b) Usar la propiedad onclick, que SUSTITUYE al manejador anterior
  nButton.onclick = _ => window.location = './figures.html?box=' + nArticle.dataset.boxId;
  ```
- **Plantillas con datos de la API:** si `description` contiene comillas (`"`), rompe el atributo
  `data-description="…"`. Además, `innerHTML` e `insertAdjacentHTML` interpretan HTML (riesgo de
  XSS). Con `createElement` + `textContent` + `dataset` no pasa ninguna de las dos cosas.
- **No comprueba el token** (no hay `checkToken`) y lo lee de **`localStorage`**, mientras que el
  trozo de examen y el enunciado usan **`sessionStorage`**. En el examen, usa siempre la misma
  clave y el mismo almacén en todas las páginas, y haz `checkToken()` al principio.

**Página de figuras:** extraer `box` de la URL, comprobar el token, pedir las figuras (seguramente
IDs + `Promise.all`, como las cajas) y pintar la tabla de 4 columnas que pide el enunciado:
denominación, código de barras, cantidad e imagen, con sus `data-`.

---

## 10. La cesta: un objeto en `localStorage`
`[2026-11-24 JWT productos y cesta]`

```js
nCheckbox.dataset.productId = product.id;            // los datos del producto viajan en el checkbox
nCheckbox.dataset.productTitle = product.title;
nCheckbox.dataset.productPrice = product.price;

nCheckbox.addEventListener('change', e => {
    const n = e.target;
    const product = { id: parseInt(n.dataset.productId), title: n.dataset.productTitle, price: parseFloat(n.dataset.productPrice) };

    let cart = JSON.parse(window.localStorage.getItem('cart')) ?? [];   // 1. leer y deserializar
    if (n.checked) cart.push(product);                                   // 2. modificar
    else cart = cart.filter(item => item.id !== product.id);
    window.localStorage.setItem('cart', JSON.stringify(cart));          // 3. serializar y guardar
    document.querySelector('#tSpnCart').dataset.quantity = cart.length; // 4. actualizar la interfaz
});
```
```css
#tSpnCart::after { content: attr(data-quantity); }          /* el contador sale del atributo data- */
#tSpnCart + table { display: none; }                        /* mini-cesta oculta… */
#tSpnCart:hover + table { display: block; }                 /* …que aparece al pasar el ratón */
```
> **Fallo del código del profesor:** `cart.splice(cart.indexOf(productId), 1)` usa una variable
> que no existe. Además, `indexOf` no encontraría el objeto porque compara referencias. Lo
> correcto es `filter` o `findIndex` por id.

**Siempre: leer → modificar → guardar.** Si se modifica el array y no se vuelve a hacer `setItem`,
el cambio se pierde.

---

## 11. Validación de formularios
`[2026-11-24 login.html]` `[playmobil/login.html]`

- **HTML5:** `required`, `minlength`, `maxlength`, `pattern` (una expresión regular),
  `type="email"` y `type="number"` con `min`/`max`. El navegador impide el `submit` si algo no es
  válido. Ojo: solo funciona con `type="submit"`, no con `type="button"` + `click`.
- **CSS:** las pseudoclases `:invalid` y `:valid` permiten mostrar mensajes sin JS:
  ```css
  input:not(:invalid) + div { display: none; }
  input:invalid + div { display: block; color: red; }
  ```
- **JS:** `nForm.checkValidity()`, `nInput.validity.valueMissing` y
  `nInput.setCustomValidity('mensaje')`.
- La validación del cliente es para **comodidad del usuario**; la **seguridad** la da siempre el
  servidor.

---

## 12. Mensajes al usuario
El enunciado de Playmobil pide: «Durante la carga de la información deben mostrarse mensajes
informativos adecuados: espere a que la información esté disponible, error, …».

Hay tres niveles:
1. **Spinner** durante cualquier petición (en `try`/`finally`).
2. **Mensaje en la página** (`<p id="tParMessage">`), que es mejor que un `alert` porque no bloquea
   y se puede dar estilo: «Cargando series…», «Error: …. Refresque la página».
3. **`alert`** para errores graves o redirecciones («Identifícate»).

Recuerda que el servidor de Playmobil **tarda varios segundos y falla con cierta frecuencia**, así
que el examen comprobará precisamente esto.

---

## 13. Docker: arrancar el servidor del examen
`[playmobil/docker-compose.yml]`

- Una **imagen** es la plantilla (`adomargon/server_playmobil:0.24`). Un **contenedor** es una
  imagen en ejecución.
- `docker-compose.yml` define los **servicios**: el de autenticación en `7081:80` y el de
  Playmobil en `7082:3000`. El formato es `PUERTO_DE_TU_PC:PUERTO_DEL_CONTENEDOR`.
- Comandos: `docker-compose up -d` descarga y arranca en segundo plano, `docker-compose down` para
  y elimina, `docker ps` muestra lo que está en marcha y `docker logs nombre` muestra los logs.
- En el código, la URL usa **tu puerto**: `http://127.0.0.1:7082/api/series`. En el examen la IP
  puede ser la del ordenador del profesor (como `192.168.x.x`). Ponla **en una sola constante**
  (`static URL_BASE`) para cambiarla rápido.

---

## 14. Desarrollo guiado por especificaciones con IA (OpenSpec)
`[2026-11-07 openrouter-translate-how-to-use]`

El profesor enseña a trabajar con un agente de IA siguiendo un ciclo **proponer → diseñar → tareas →
aplicar → archivar** (`openspec/changes/…/proposal.md`, `design.md`, `tasks.md` y `specs/`).
La idea es escribir **qué** se quiere (la especificación) antes de generar el código. Así el
resultado se puede revisar y la especificación queda como documentación. Lo técnico es igual que
en el resto del tema: un POST a OpenRouter con `Authorization: Bearer API_KEY`, la clave en un
`config.js` que **no se sube** (está en `.gitignore`) y un `config.example.js` como plantilla.

---

## 15. Plan de ataque para el examen

1. **Arranca los contenedores** y prueba **todos** los endpoints con el `.rest`. Anota la forma
   exacta de cada respuesta: `data.accessToken`, `data.series`, `data.serie`, `data.boxes`, `ok`
   y `message`, y los campos del token (`firstname`). **Fíjate en si devuelve objetos o solo
   IDs**: `data.boxes` son UUIDs, y hay que pedir cada caja con `Promise.all`.
2. **Lee los HTML entregados** (no se modifican) y apunta los ids y contenedores de cada página.
   Crea las carpetas `src/services` y `src/lib` si no vienen. Pega el trozo `decodeToken` en
   `lib/decode-token.lib.js` (con `export`) y prepara el spinner.
3. **Construye los servicios a partir de los trozos entregados** (POST para `AuthService`, GET para
   cada endpoint): cambia la URL, el texto de error y la propiedad del `return`. Detalles en
   `GUIA-TROZOS-EXAMEN.md`. Después, la página de login con `submit`, `preventDefault`, spinner y
   `sessionStorage`.
4. Haz `index`: el botón cambia entre la cabeza de Playmobil (sin sesión) y el nombre (con sesión),
   y sirve para cerrar sesión.
5. Para cada página: `checkToken`, el nombre en la cabecera, el servicio con los 4 controles, el
   `render` con `data-` y `dataset`, los mensajes de carga y error, y la redirección con
   `?param=`.
6. Repasa: los `label for`, el `return` tras cada redirección, que el spinner se cierre en
   `finally`, `textContent` en lugar de `innerHTML` con datos de la API, y la ruta de imágenes
   (`/assets/xxx.jpg`).
7. Si sobra tiempo: comprobar la caducidad del token, mostrar mensajes en la página en vez de
   `alert` y que la maquetación no tenga botones cortados (el enunciado lo dice expresamente).

---

## Autoevaluación rápida
1. ¿Qué diferencia hay entre `localStorage` y `sessionStorage`? ¿Cuál pide el enunciado para el token?
2. ¿Por qué no se pueden guardar contraseñas en el payload de un JWT?
3. ¿Qué hace `atob(token.split('.')[1])`?
4. Escribe la condición que comprueba si un token ha caducado.
5. Nombra los 4 controles de error de un servicio y el tipo de fallo que detecta cada uno.
6. ¿Qué pasa si no pones `e.preventDefault()` en el `submit` del login?
7. ¿Cómo pasas el uuid de la serie a `boxes.html` y cómo lo lees allí?
8. ¿Por qué `localStorage.setItem('cart', cart)` no funciona con un array?

*(Respuestas: 1) Permanente y compartido frente a solo esa pestaña hasta cerrarla; el enunciado
pide `sessionStorage`. 2) Está codificado, no cifrado: cualquiera lo lee. 3) Decodifica el
payload de Base64. 4) `decoded.exp * 1000 < Date.now()`. 5) Red/servidor, `response.ok`, JSON,
`data.ok`. 6) La página se recarga y se corta el login. 7)
`window.location = './boxes.html?serie=' + uuid` y
`new URLSearchParams(window.location.search).get('serie')`. 8) Guarda el texto `"1,2"` o
`"[object Object]"`; hay que usar `JSON.stringify`.)*
