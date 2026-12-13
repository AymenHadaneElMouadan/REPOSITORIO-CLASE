# Guía de estudio — U.T. 2: Asincronía, concurrencia y AJAX

Índice:
1. Por qué existe la asincronía: un solo hilo y el *event loop*
2. Promesas: estados y sintaxis antigua (`new Promise`, `then`, `catch`)
3. `async` / `await` y manejo de errores
4. HTTP y JSON en lo que hace falta saber
5. AJAX con `fetch`: GET y POST
6. Concurrencia: secuencial frente a paralelo y `Promise.all`
7. Organizar el código: clases de servicio y excepciones propias
8. Mostrar el estado de carga: spinners
9. Consumir modelos de IA (Ollama, OpenRouter): un POST más
10. Web Components: elementos personalizados, Shadow DOM y `CustomEvent`
11. JavaScript en el servidor: Node, Express y tests
12. Herramientas: REST Client y Live Server

---

## 1. Por qué existe la asincronía
`[2026-10-13a Promises. Introducción]`

### Teoría
JavaScript tiene **un único hilo** de ejecución. Si una operación lenta (una petición de red, un
temporizador) bloqueara ese hilo, la página se quedaría congelada. Por eso esas operaciones son
**asíncronas**: se lanzan, el código **sigue ejecutándose** y, cuando el resultado está listo, se
ejecuta una función que se registró antes (un *callback* o un `then`).

Así funciona el ***event loop***:
1. Se ejecuta todo el código **síncrono** (la pila de llamadas).
2. Las operaciones asíncronas las gestiona el navegador o Node (las *Web APIs*).
3. Cuando terminan, su *callback* entra en una **cola**: la de **microtareas** si es una promesa y
   la de **tareas** si es un `setTimeout` o un evento.
4. Cuando la pila está vacía, el *event loop* atiende primero **todas** las microtareas y luego
   una tarea.

```js
console.log('A');
setTimeout(() => console.log('B'), 0);
Promise.resolve().then(() => console.log('C'));
console.log('D');
// Salida: A D C B
```
Es lo que enseña el profesor con el «FIN!!!»: se imprime **antes** que el resultado de la promesa.

---

## 2. Promesas: estados y sintaxis antigua
`[2026-10-13a]` `[2026-10-13b Promises. Con AJAX]` `[2026-10-13c Lista ordenada]`
`[2026-10-14a Frase del día]`

### Teoría
Una **promesa** es un objeto que representa un valor que **estará disponible en el futuro**. Tiene
tres estados:
- `pending`: pendiente.
- `fulfilled`: cumplida, se llamó a `resolve(valor)`.
- `rejected`: rechazada, se llamó a `reject(error)`.

Una vez cumplida o rechazada, ya **no cambia** de estado.

```js
// Crear una promesa (sintaxis antigua)
function devolverSiete() {
    return new Promise((resolve, reject) => {
        if (todoBien) resolve(7);
        else reject(new Error('Hay un problema'));
    });
}

// Consumirla
devolverSiete()
    .then(resultado => console.log(resultado))   // si se cumple
    .catch(ex => console.error(ex.message))      // si se rechaza
    .finally(() => console.log('siempre'));      // en los dos casos

// fetch con then (del profesor, 2026-10-13b): hacen falta DOS then
fetch('https://pokeapi.co/api/v2/pokemon')
    .then(response => response.json())   // json() también devuelve una promesa
    .then(data => console.log(data))
    .catch(error => console.error(error));
```
Cada `then` devuelve **una promesa nueva**, por eso se pueden **encadenar**. Si un `then` devuelve
una promesa, el siguiente espera a que se resuelva. Así se evita el «*callback hell*», es decir,
tener *callbacks* anidados unos dentro de otros.

---

## 3. `async` / `await` y manejo de errores
`[2026-10-14b Broma de Chuck Norris v1/v2]` `[2026-10-20 Servicio de nombres]`

### Teoría
- Una **función `async` siempre devuelve una promesa**:
  - `return valor` equivale a `resolve(valor)`.
  - `throw error` equivale a `reject(error)`.
- **`await promesa`** pausa **esa función** (no el hilo) hasta que la promesa termine y devuelve
  su valor. Si la promesa se rechaza, **lanza** el error, que se captura con `try/catch`.
- `await` solo se puede usar dentro de funciones `async` o en el **nivel superior de un módulo**
  (`await setup();`).

```js
// Del profesor (Chuck Norris v2): dos operaciones asíncronas en secuencia
async function setup() {
    const jokeInEnglish = await retrieveJoke();
    const jokeInSpanish = await translateFromEnglishToSpanish(jokeInEnglish);  // necesita el anterior
    document.getElementById('tParJoke').textContent = jokeInSpanish;
}

async function retrieveJoke() {
    const response = await fetch('https://api.chucknorris.io/jokes/random');
    const data = await response.json();
    return data.value;
}
```

**Errores:** `try { … } catch (error) { … } finally { … }`.
- `throw new Error('mensaje')` lanza una excepción, y `error.message` contiene el texto.
- Un error lanzado en una función `async` **sube** hasta el primer `catch` que haya en la cadena de
  llamadas. Por eso los servicios **lanzan** el error y las vistas lo **capturan** y lo muestran.
- `finally` se ejecuta **siempre**. Es donde va `closeSpinner()`.

### Claves para el examen
- Si te olvidas el `await`, obtienes un objeto `Promise` en vez del dato: `data.products` sale
  `undefined`.
- `forEach(async x => await …)` **no espera**: el código de después sigue sin que hayan terminado.
  Usa `for...of` con `await` (en secuencia) o `map` + `Promise.all` (en paralelo).

---

## 4. HTTP y JSON en lo que hace falta saber

**Petición HTTP** = método + URL + cabeceras + cuerpo (opcional).

| Método | Uso |
|---|---|
| GET | Leer. No lleva cuerpo; los parámetros van en la URL (`?skip=0&limit=5`) |
| POST | Crear o enviar datos (el login). Los datos van en el cuerpo (`body`) |
| PUT / PATCH | Reemplazar / modificar |
| DELETE | Borrar |

**Códigos de estado:**
| Rango | Significado | Ejemplos |
|---|---|---|
| 2xx | Éxito → `response.ok === true` | 200 OK, 201 Created |
| 3xx | Redirección | 304 Not Modified |
| 4xx | Error **del cliente** | 400 Bad Request (credenciales mal), 401 Unauthorized (falta el token o no vale), 403 Forbidden, 404 Not Found |
| 5xx | Error **del servidor** | 500 Internal Server Error, 503 Service Unavailable |

**Cabeceras clave:**
- `Content-Type`: el formato de lo que **envío** (`application/json`).
- `Accept`: el formato que **quiero recibir**.
- `Authorization: Bearer <token>`: la credencial.

**JSON** (*JavaScript Object Notation*) es texto con la sintaxis de los objetos de JS: las claves
van entre comillas dobles y no admite funciones ni `undefined`. Para convertir:
- `JSON.stringify(obj)` pasa de objeto a texto (**serializar**).
- `JSON.parse(texto)` pasa de texto a objeto (**deserializar**).

**CORS:** el navegador bloquea las peticiones a otro dominio si el servidor no las permite con la
cabecera `Access-Control-Allow-Origin`. Es otra razón por la que hay que usar Live Server y no
`file://`.

---

## 5. AJAX con `fetch`
`[2026-10-16 DummyJson dropdown cards]` `[2026-10-23 Concurrencia. DummyJson]`

### Teoría
**AJAX** (*Asynchronous JavaScript And XML*) consiste en pedir datos al servidor **sin recargar la
página** y actualizar solo una parte del DOM. Hoy se usa `fetch` y JSON en lugar de XML.

`fetch(url, opciones)` devuelve una promesa con un objeto **`Response`**:
- `response.ok`: `true` si el estado es 2xx.
- `response.status` y `response.statusText`: `404` y `'Not Found'`, por ejemplo.
- `await response.json()`: lee el cuerpo y lo convierte a objeto. **También es asíncrono.**

> **Importante:** `fetch` **solo se rechaza si hay un fallo de red** (servidor apagado, sin
> conexión, CORS). Un 404 o un 500 **no** lanzan error: hay que comprobar `response.ok`.

```js
// GET sencillo (del profesor, 2026-10-16)
const response = await fetch('https://dummyjson.com/products/categories');
const data = await response.json();

// POST con cuerpo JSON
const response = await fetch(url, {
    method: 'post',
    headers: { 'content-type': 'application/json', 'accept': 'application/json' },
    body: JSON.stringify({ username, password })   // el body debe ser un string
});
```
Para pintar los datos: `await` del servicio, y después crear nodos (`createElement` /
`appendChild`) o usar `innerHTML` con una plantilla. Antes hay que vaciar el contenedor.

---

## 6. Concurrencia: secuencial frente a paralelo
`[2026-10-21 Concurrencia. Pokemons NodeJS]` `[2026-10-23 DummyJson]`
`[2026-10-23b Star Wars planetas]` `[2026-10-27 Dummy con tablas]`
`[2026-11-03 Varias páginas]`

### Teoría
Si se tienen N peticiones **independientes**:
- **Secuencial** (`await` dentro de un `for...of`): tarda la **suma** de todas.
- **Concurrente** (se lanzan todas y luego se espera): tarda lo que tarde **la más lenta**.

```js
// SECUENCIAL (versión comentada del profesor en Pokemons)
for (const pokemon of data.results) {
    const response = await fetch(pokemon.url);   // espera cada una antes de lanzar la siguiente
    ...
}

// INCORRECTO (también está en el fichero del profesor): forEach no espera a los await,
// así que hace "return pokemons" con el array todavía VACÍO
data.results.forEach(async pokemon => {
    pokemons.push(await getPokemonByUrl(pokemon.url));
});
return pokemons;   // => []

// CONCURRENTE: map a un array de promesas y Promise.all (la versión final del profesor)
const promises = data.results.map(pokemon => getPokemonByUrl(pokemon.url));
const pokemons = await Promise.all(promises);    // el resultado mantiene el MISMO ORDEN

// Del profesor (2026-10-27): traducir todos los nombres a la vez
const promises = categories.map(category => service.translateFromEnglishToSpanish(category.name));
const namesInSpanish = await Promise.all(promises);
categories.forEach(({ id, name }, i) => { ... namesInSpanish[i] ... });   // se relacionan por el índice
```

| Combinador | Se cumple cuando… | Se rechaza cuando… |
|---|---|---|
| `Promise.all(ps)` | **Todas** se cumplen → array de valores | **Una** se rechaza (*fail-fast*) |
| `Promise.allSettled(ps)` | Todas terminan (nunca se rechaza) → `[{status, value/reason}]` | — |
| `Promise.race(ps)` | La **primera** que termina, sea bien o mal | Si la primera se rechaza |
| `Promise.any(ps)` | La primera que **se cumple** | Si todas se rechazan |

**Cuándo hacerlo en secuencia:** cuando una petición **necesita el resultado** de la anterior
(broma → traducción; login → token → datos). **Cuándo en paralelo:** cuando son independientes
(los detalles de N pokémons, traducir N nombres).

### Claves para el examen
- Si el servidor falla «con cierta frecuencia» (como dice el enunciado de Playmobil), un
  `Promise.all` falla entero. Si se quiere mostrar lo que sí llegó, usa `allSettled`.

---

## 7. Clases de servicio y excepciones propias
`[2026-10-27 Dummy con tablas]` (`dummy-rest-service.js`, `translate-service.js`)
`[2026-11-03 Varias páginas]` (`dummy-service.js`, `category.model.js`)

### Teoría
**Separación de responsabilidades:** el **servicio** sabe cómo hablar con la API (URLs, `fetch`,
errores) y la **vista** sabe cómo pintar. Así, si la API cambia, solo se toca el servicio.

Clases en JS:
- `class X { constructor() {} método() {} }`.
- `static URL_BASE = '...'` es una propiedad **de la clase**, no de cada objeto. Se usa con
  `X.URL_BASE`.
- `#id` es un campo **privado**, inaccesible desde fuera. Se expone con `get id()` y
  `set name(v)`.
- `extends` y `super(...)` sirven para heredar.

```js
export default class DummyRestService {
    static URL_BASE = 'https://dummyjson.com/';

    async getCategories() {
        try {
            const url = DummyRestService.URL_BASE + 'products/categories?delay=1000';
            const response = await fetch(url);
            const data = await response.json();
            return data.map(({ slug: id, name }) => ({ id, name }));   // adapta el formato de la API
        } catch (e) {
            throw new DummyRestServiceException(e.message);           // envuelve el error
        }
    }
}

class DummyRestServiceException extends Error {
    constructor(message) {
        super(`(EXCEPTION DummyRestServiceException): ${message}`);
    }
}

// Modelo con campos privados (2026-11-03)
export class CategoryModel {
    #id; #name;
    constructor(id, name) { this.#id = id; this.#name = name; }
    get id() { return this.#id; }
}
```
**¿Por qué una excepción propia?** Para saber **de dónde** viene el error (nombre de la clase y del
método) y poder distinguirlo con `error instanceof DummyServiceError`. El segundo argumento de
`Error` (`{ cause: error }`) guarda el error original, como hace `TranslateError`.

**DTO frente a Modelo:** el DTO (*Data Transfer Object*) tiene la forma que devuelve la API
(`slug`, `name`). El modelo tiene la forma que usa la aplicación (`id`, `name`, `image`). El
servicio convierte de uno a otro con `map`.

---

## 8. Mostrar el estado de carga: spinners
`[2026-10-27]` (`spinner.js` con `<dialog>`) `[2026-11-18 / Playmobil]` (`spinner.lib.js` con `<div>`)

### Teoría
Mientras se espera una respuesta hay que **informar al usuario**. Las dos versiones del profesor:
- **Con `<dialog>`:** `showModal()` lo muestra encima de todo y bloquea la interacción; `close()`
  lo cierra.
- **Con `<div>` superpuesto:** `position: absolute`, ocupa `100vw × 100vh`, `z-index: 1000` y fondo
  semitransparente.

Las dos inyectan la plantilla (estilo + HTML) con `innerHTML` en un contenedor que se añade al
`body`, y la eliminan con `removeChild`. La animación es CSS: `@keyframes giro` con
`rotate(0deg → 360deg)` e `infinite`.

```js
try {
    openSpinner();
    const data = await service.algo();
    render(data);
} catch (error) {
    alert(error.message);     // o un mensaje en un <p>
} finally {
    closeSpinner();           // SIEMPRE, vaya bien o mal
}
```
`?delay=1000` en DummyJSON simula un servidor lento para poder ver el spinner.

---

## 9. Consumir modelos de IA: un POST más
`[2026-10-13 Ollama traductor]` `[2026-10-27 translate-service.js]`
`[U.T.3 2026-11-07 openrouter-translate]`

Un LLM local (Ollama, en `http://localhost:11434/api/chat`) o remoto (OpenRouter) es **una API REST
más**: se le hace un POST con JSON.
```js
const response = await fetch('http://localhost:11434/api/chat', {
    method: 'POST',
    headers: { 'content-type': 'application/json' },
    body: JSON.stringify({
        model: 'translategemma:4b',
        messages: [
            { role: 'system', content: 'Translate ... Return ONLY the translation.' },  // instrucciones
            { role: 'user', content: sentence }                                         // el texto
        ],
        stream: false,              // la respuesta completa de una vez
        options: { temperature: 0.1 }   // poca creatividad, mejor para traducir
    })
});
const data = await response.json();
return data.message.content;
```
En OpenRouter, la **API key** va en la cabecera `Authorization: Bearer …` y **no debe subirse al
repositorio**. Por eso existen `config.example.js` y `.gitignore`.

---

## 10. Web Components
`[2026-10-30 Semáforo]` (`mi-semaforo-componente.js`)

### Teoría
Permiten crear **etiquetas HTML propias y reutilizables** (`<mi-semaforo>`) con su estilo y su
comportamiento **encapsulados**. Se apoyan en tres tecnologías:
1. **Custom Elements:** una clase que `extends HTMLElement` y se registra con
   `customElements.define('mi-semaforo', Clase)`. El nombre **debe llevar un guion**.
2. **Shadow DOM:** `this.attachShadow({ mode: 'open' })` crea un DOM aislado. El CSS de dentro no
   sale y el de fuera no entra. `:host` da estilo al propio elemento.
3. **Plantillas:** el HTML y el CSS del componente, insertados en `shadowRoot.innerHTML`.

**Ciclo de vida:**
| Método | Cuándo se ejecuta |
|---|---|
| `constructor()` | Al crearse el elemento. Llamar primero a `super()` y crear la shadow root |
| `connectedCallback()` | Al insertarse en el documento |
| `disconnectedCallback()` | Al quitarse (limpiar `setTimeout`/`setInterval`) |
| `attributeChangedCallback(name, old, new)` | Al cambiar un atributo de `static observedAttributes` |

**Comunicación:**
- **Hacia dentro**, por atributos (`duracion-rojo="5000"`, que llegan siempre como string y hay que
  convertir con `parseInt`) o llamando a métodos públicos (`nSemaforo.encenderNormal()`).
- **Hacia fuera**, emitiendo eventos propios:
```js
this.dispatchEvent(new CustomEvent('luzencendida', {
    detail: { target: this, color: 'rojo' }   // los datos van en detail
    // bubbles: true, composed: true  => para que el evento suba y salga del shadow DOM
}));

// Desde fuera (index.html): varios "coches" escuchan el mismo semáforo
nSemaforo.addEventListener('luzencendida', e => {
    if (e.detail.color === 'rojo') nCoche1.style.animationPlayState = 'paused';
});
```
Es el **patrón observador**: el componente no sabe quién lo escucha, y cada interesado se suscribe
por su cuenta.

---

## 11. JavaScript en el servidor: Node, Express y tests
`[2026-10-18 empleados con copilot]` `[2026-10-21 Pokemons NodeJS]`

- **Node.js** ejecuta JS fuera del navegador. No tiene `document` ni `window`, pero sí `fetch`
  desde la versión 18.
- **Express** crea una API con rutas del tipo
  `app.get('/empleados/:dni', (req, res) => res.json(...))`. `req.params.dni` lee el parámetro de
  la URL y `res.status(404).json({ error })` responde con un error.
- `app.js` define la aplicación y `index.js` la arranca con `app.listen(PORT)`. Están separados
  para poder **probar** la aplicación.
- **Tests** con `node --test`, `describe`/`it` y `assert.equal`/`assert.deepEqual`, haciendo
  `fetch` contra la aplicación arrancada en un puerto aleatorio.
- `package.json`: `"type": "module"`, los scripts `start` y `test`, y las dependencias que se
  instalan con `npm install` en `node_modules/` (que va en `.gitignore`).

---

## 12. Herramientas
- **REST Client** (ficheros `.rest` o `.http`): prueba los endpoints **antes** de programarlos.
  Las peticiones se separan con `###` y el cuerpo va tras una línea en blanco. Es lo primero que
  conviene hacer en el examen para ver **la forma exacta del JSON** (`data.series`, `data.boxes`,
  `data.ok`…).
- **Live Server:** un servidor local en el puerto 5500 que recarga la página al guardar.
- **DevTools:** en la pestaña *Network* se ven las peticiones, su estado y la respuesta. En
  *Application → Storage* se ven `localStorage` y `sessionStorage`.

---

## Autoevaluación rápida
1. ¿Qué imprime `console.log(1); setTimeout(()=>console.log(2)); Promise.resolve().then(()=>console.log(3)); console.log(4);`?
2. ¿Lanza error `fetch` si el servidor responde 404? ¿Cómo se detecta?
3. Tienes 20 ids de productos. Escribe cómo pedirlos todos en paralelo.
4. ¿Qué diferencia hay entre `Promise.all` y `Promise.allSettled`?
5. ¿Por qué el `closeSpinner()` va en `finally`?
6. ¿Cómo envía datos un Web Component al exterior? ¿Y cómo los recibe?

*(Respuestas: 1) 1 4 3 2. 2) No; con `!response.ok`. 3)
`await Promise.all(ids.map(id => service.getProductById(id)))`. 4) `all` falla si falla una;
`allSettled` nunca falla. 5) Para que se cierre también si hay un error. 6) Con `CustomEvent` y
`dispatchEvent`; recibe con atributos y métodos.)*
