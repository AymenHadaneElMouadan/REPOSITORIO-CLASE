# Guía de estudio — U.T. 1: Lenguaje JavaScript básico

Cada apartado explica la **teoría**, muestra el **código clave** (tomado del repositorio del
profesor o de su mismo estilo) y termina con las **claves para el examen**. La carpeta del
repositorio que corresponde aparece entre corchetes: `[2026-09-16 Declaración de variables y ámbito]`.

Índice:
1. Variables, tipos y ámbito
2. Operadores, igualdad, *truthy*/*falsy* y ternario
3. Cadenas de texto y *template literals*
4. Funciones: declaración, expresión, flecha y parámetros por defecto
5. Funciones como *First Class Citizens*, *callbacks* y *closures*
6. Arrays: formas de recorrerlos
7. Métodos de Array: `map`, `filter`, `reduce`, `sort`, `find`…
8. Desestructuración, *rest* y *spread*
9. `Set` y `Map`
10. Módulos ES (`import` / `export`)
11. El DOM: seleccionar, crear y modificar nodos
12. Eventos: tres sintaxis, el objeto evento y `dataset`
13. Controles de formulario: select, checkbox, radio y datalist

---

## 1. Variables, tipos y ámbito
`[2026-09-15 Variables]` `[2026-09-16 Declaración de variables y ámbito]`

### Teoría
JavaScript es un lenguaje **interpretado**, de **tipado dinámico** (el tipo va con el valor, no con
la variable) y **débilmente tipado** (convierte tipos automáticamente: `'5' * 2 === 10`).

| Palabra | Ámbito | ¿Se puede reasignar? | *Hoisting* |
|---|---|---|---|
| `var` | **Función** (ignora los bloques `{}`) | Sí | Se eleva y vale `undefined` antes de declararse |
| `let` | **Bloque** | Sí | Se eleva, pero da error si se usa antes (*Temporal Dead Zone*) |
| `const` | **Bloque** | **No** | Igual que `let` |

- `const` impide **reasignar**, no **modificar**: con `const arr = []` se puede hacer `arr.push(1)`,
  pero no `arr = [2]`.
- Regla del profesor: usar **`const` por defecto**, `let` solo si se reasigna y **nunca `var`**.

Tipos **primitivos**: `string`, `number` (enteros y decimales son lo mismo), `boolean`, `undefined`,
`null`, `bigint` y `symbol`. Todo lo demás es un **objeto**: arrays, funciones, `Date`, `Map`…

- Los primitivos se copian **por valor**.
- Los objetos se copian **por referencia**: dos variables pueden apuntar al mismo objeto.

```js
if (true) {
    var a = 1;   // se ve fuera del if
    let b = 2;   // solo existe dentro del if
}
console.log(a);  // 1
console.log(b);  // ReferenceError
```

### Claves para el examen
- `typeof null === 'object'` (es un error histórico del lenguaje). `typeof []` también es
  `'object'`: para saber si algo es un array se usa `Array.isArray(x)`.
- `undefined` significa «no tiene valor asignado». `null` significa «vacío a propósito».
  `localStorage.getItem` devuelve `null` si la clave no existe.

---

## 2. Operadores, igualdad, *truthy*/*falsy* y ternario
`[2026-09-15 ejercicios_operador_ternario.pdf]`

### Teoría
- `==` compara **convirtiendo tipos** (`'5' == 5` es `true`). `===` compara **valor y tipo**
  (`'5' === 5` es `false`). **Usa siempre `===` y `!==`.**
- Valores ***falsy***: `false`, `0`, `''`, `null`, `undefined` y `NaN`. Todo lo demás es *truthy*,
  incluidos `[]`, `{}` y `'0'`. El profesor lo dice así: «Sinónimos de false en JS: false, null,
  undefined, 0, ''».
- **Operador ternario:** `condición ? valorSiTrue : valorSiFalse`. Es una **expresión**, así que
  devuelve un valor y puede ir dentro de un *template literal* o de un `return`.
- `a || b` devuelve `b` si `a` es *falsy*. `a ?? b` (*nullish coalescing*) devuelve `b` solo si
  `a` es `null` o `undefined`.
- `obj?.prop` (*optional chaining*) devuelve `undefined` en vez de dar error si `obj` es
  `null` o `undefined`.

```js
const acceso = edad >= 18 ? 'Permitido' : 'Denegado';
const mensaje = `Usted tiene ${n} ${n === 1 ? 'producto' : 'productos'}`;
const calificacion = nota >= 9 ? 'Sobresaliente' : nota >= 7 ? 'Notable' : nota >= 5 ? 'Aprobado' : 'Suspenso';

// Del profesor (2026-11-24): si no hay cesta, array vacío
let cart = JSON.parse(window.localStorage.getItem('cart')) ?? [];
```

### Claves para el examen
- `0 || 10` vale `10`, pero `0 ?? 10` vale `0`. Para valores por defecto en los que `0` o `''`
  son válidos, usa `??`.
- `if (!token)` cubre a la vez `null`, `undefined` y `''`.

---

## 3. Cadenas de texto y *template literals*
`[2026-09-16b Cadenas de texto]`

### Teoría
Las cadenas son **inmutables**: sus métodos devuelven una cadena **nueva**. Los *template
literals* van entre comillas invertidas, admiten `${expresión}` y pueden ocupar varias líneas.
El profesor los usa para las URLs y los mensajes de error.

| Método | Ejemplo | Resultado |
|---|---|---|
| `length` | `'Hola'.length` | `4` |
| `toUpperCase()` / `toLowerCase()` | `'hola'.toUpperCase()` | `'HOLA'` |
| `trim()` | `'  a '.trim()` | `'a'` |
| `slice(ini, fin)` / `substring(ini, fin)` | `'Adolfo'.slice(0, 3)` | `'Ado'` |
| `split(sep)` | `'a,b,c'.split(',')` | `['a','b','c']` |
| `includes`, `startsWith`, `endsWith` | `'pizza'.includes('zz')` | `true` |
| `indexOf` | `'hola'.indexOf('l')` | `2` (o `-1` si no está) |
| `replace` / `replaceAll` | `'a a'.replaceAll('a','b')` | `'b b'` |
| `padStart` / `padEnd` | `'5'.padStart(3,'0')` | `'005'` |
| `repeat` | `'★'.repeat(3)` | `'★★★'` |

```js
// Del profesor (2026-11-18): quitar la última coma
window.location = `./products.html?categories=${values.substring(0, values.length - 1)}`;
// Más limpio: un array con join
const values = Array.from(checkboxes).map(c => c.value).join(',');
```

### Claves para el examen
- `parseInt('12px')` vale `12`, `parseInt('abc')` vale `NaN` y `Number('12px')` vale `NaN`. Para
  saber si un valor es `NaN` se usa `Number.isNaN(x)`, porque `NaN === NaN` es `false`.
- `precio.toFixed(2)` devuelve un **string**.

---

## 4. Funciones: declaración, expresión, flecha y parámetros por defecto
`[2026-09-18 Parámetros con valores por defecto]` `[2026-09-22b Ejemplos de lambdas]`
`[2026-09-22 ejercicios_javascript_lambda.pdf]`

### Teoría
Hay tres formas de definir una función:
1. **Declaración:** `function sumar(a, b) { return a + b; }`. Se eleva (*hoisting*): se puede
   llamar antes de la línea donde está escrita. Por eso el profesor llama a `setup()` al
   principio del fichero y la define más abajo.
2. **Expresión:** `const sumar = function (a, b) { ... };`. No se puede usar antes de definirla.
3. **Flecha (lambda):** `const sumar = (a, b) => a + b;`.

Reglas de las funciones flecha:
- Con **un parámetro**, los paréntesis son opcionales: `x => x * 2`.
- Con **cero o varios** parámetros, son obligatorios: `() => …` y `(a, b) => …`. El profesor
  escribe `_ => …` cuando no usa el parámetro.
- Con **una sola expresión**, el `return` es implícito y no hacen falta llaves.
- Para **devolver un objeto** hay que ponerlo entre paréntesis: `p => ({ nombre: p.nombre })`.
- Con **varias líneas**, hacen falta llaves y `return` explícito.
- No tienen `this` propio (lo heredan del contexto). Por eso son útiles dentro de las clases.

**Parámetros por defecto:** se usan si el argumento es `undefined`, ya sea porque falta o porque
se pasa `undefined` a propósito.
```js
// Del profesor (2026-11-24)
async retrieveProductsByCategory(token, categoryId, skip = 0, limit = 10) { ... }
```

### Claves para el examen
- `p => { nombre: p.nombre }` **no devuelve un objeto**: las llaves se interpretan como el bloque
  de la función. Hay que escribir `p => ({ nombre: p.nombre })`.
- Pasar `null` **no** activa el valor por defecto; solo lo activa `undefined`.

---

## 5. Funciones como *First Class Citizens*, *callbacks* y *closures*
`[2026-09-16c First Class Citizens]` `[2026-09-16 Funciones_First_Class_Citizens.pdf]`

### Teoría
Las funciones son **valores** como cualquier otro, así que se pueden:
1. **Guardar** en una variable, en un array o en un objeto.
2. **Pasar como argumento** a otra función. La función que se pasa se llama ***callback***. Es
   la base de `map`, `filter`, `addEventListener` y `then`.
3. **Devolver** desde otra función. La función devuelta **recuerda** las variables del lugar
   donde se creó, aunque ese lugar ya haya terminado. A eso se le llama ***closure***.

```js
function crearMultiplicador(factor) {
    return function (numero) {   // closure: recuerda "factor"
        return numero * factor;
    };
}
const duplicar = crearMultiplicador(2);
duplicar(5);   // 10

// Callback: se pasa la FUNCIÓN, no su resultado
nBoton.addEventListener('click', limpiarComparador);     // ✔
nBoton.addEventListener('click', limpiarComparador());   // ✘ la ejecuta ya y pasa undefined
```
Una función que recibe o devuelve funciones se llama **función de orden superior**: `map`,
`filter`, `reduce`, `sort`…

---

## 6. Arrays: formas de recorrerlos
`[2026-09-18b Arreglos]` `[2026-09-22 Formas de recorrer un arreglo]`

### Teoría
Un array es una lista ordenada con índices que empiezan en `0`. Su tamaño es `arr.length`. Puede
mezclar tipos distintos.

| Forma | Cuándo usarla |
|---|---|
| `for (let i = 0; i < arr.length; i++)` | Cuando hace falta el índice o recorrer de forma especial (saltos, al revés) |
| `for (const x of arr)` | Recorrido normal. **Funciona bien con `await` dentro** |
| `arr.forEach((x, i) => …)` | Recorrido con *callback*. No se puede cortar con `break` y **no espera a los `await`** |
| `for (const k in obj)` | Recorrer las **claves de un objeto**. Con arrays devuelve los índices como texto: no se usa |

Métodos que **modifican** el array original: `push`, `pop`, `shift`, `unshift`, `splice`, `sort`,
`reverse`.

Métodos que devuelven un array **nuevo**: `map`, `filter`, `slice`, `concat`, `flat`,
`toSorted` y el operador *spread* `[...arr]`.

```js
arr.push(x);            // añade al final
arr.splice(i, 1);       // elimina 1 elemento en la posición i
const copia = [...arr]; // copia superficial
```

---

## 7. Métodos de Array
`[2026-09-23 Métodos de la clase Array]` (`app2-map-filter-reduce.js`)

### Teoría
Todos reciben un *callback* que se ejecuta para cada elemento con los argumentos
`(elemento, índice, array)`.

| Método | Devuelve | Para qué |
|---|---|---|
| `map(fn)` | Array **del mismo tamaño** | Transformar cada elemento |
| `filter(fn)` | Array con los elementos que cumplen | Filtrar |
| `reduce((acc, x) => …, inicial)` | **Un único valor** | Sumar, contar, agrupar |
| `find(fn)` | El **primer** elemento que cumple, o `undefined` | Buscar por id |
| `findIndex(fn)` | Su índice, o `-1` | Para usarlo con `splice` |
| `some(fn)` / `every(fn)` | `boolean` | ¿Alguno cumple? / ¿Todos cumplen? |
| `includes(valor)` | `boolean` | ¿Contiene el valor? (compara con `===`) |
| `sort(fn)` | El **mismo** array, ya ordenado | Ordenar |
| `flat()` | Array «aplanado» | `[[1],[2]]` → `[1,2]` |

```js
// Del profesor
const obtenerNombreCompleto = empleado => `${empleado.nombre} ${empleado.apellido}`;
const nombres = empleados.map(obtenerNombreCompleto);

const gerentes = empleados
    .filter(empleado => empleado.categoria === 'gerente')
    .map(empleado => ({ nombre: `${empleado.nombre} ${empleado.apellido}`, correo: empleado.correoElectronico }));

const ordenarPorSalario = (e1, e2) => e1.salario - e2.salario;   // < 0: e1 va antes
nombresYsalarios.sort(ordenarPorSalario);

const total = productos.reduce((acc, p) => acc + p.price, 0);
```

### Claves para el examen
- `sort()` sin comparador ordena **como texto**: `[10, 9, 1].sort()` da `[1, 10, 9]`. Para
  números: `(a, b) => a - b`. Para textos: `(a, b) => a.localeCompare(b)`.
- `indexOf` e `includes` **no encuentran objetos** iguales, porque comparan referencias. Usa
  `find` o `findIndex` con el id. Este es el fallo del profesor en la cesta del 24/11.
- Pon siempre el **valor inicial** en `reduce`; si el array está vacío y no lo pones, da error.

---

## 8. Desestructuración, *rest* y *spread*
`[2026-09-25 destructuracion rest spread]`

### Teoría
- **Desestructurar** es extraer partes de un objeto o array a variables en una sola línea.
- **Rest (`...`)** **recoge** «lo que sobra» en un objeto, un array o los parámetros de una
  función. Va en el lado **izquierdo** de la asignación o en los parámetros.
- **Spread (`...`)** **expande** un objeto o array en sus partes. Va en el lado **derecho**: al
  crear objetos o arrays y al llamar a funciones.

```js
const { height, weight } = person;                    // extrae dos propiedades
const { height: altura, weight: masa } = person;      // y las renombra
const { firstname, eyes, ...rest } = person;          // rest: el resto de propiedades
const teacher = { ...person, subjects: ['dwec', 'diw'] };   // spread: copia y añade
const [primero, segundo, ...demas] = array;           // con arrays (por posición)

function getFullname({ firstname, lastname }) {       // en los parámetros
    return `${firstname} ${lastname}`;
}

// Del profesor (2026-11-13 JWT): desestructurar el token decodificado y renombrar
const { firstName: firstname, lastName: lastname } = decodeTokenJWT(token);

// Del profesor (2026-10-27): desestructurar y renombrar dentro de un map
return data.map(({ slug: id, name }) => ({ id, name }));
```

### Claves para el examen
- `{ id, name }` es la forma abreviada de `{ id: id, name: name }`.
- El *spread* hace una copia **superficial**: los objetos que hay dentro se siguen compartiendo.

---

## 9. `Set` y `Map`
`[2026-09-18c Conjuntos y Mapas]`

### Teoría
- **`Set`**: colección de valores **sin repetidos**. Métodos: `add`, `has`, `delete` y la
  propiedad `size`. Se recorre con `for...of`.
- **`Map`**: pares **clave → valor**. Las claves pueden ser de cualquier tipo y se respeta el orden
  de inserción. Métodos: `set`, `get`, `has`, `delete`, `size`, `keys()`, `values()` y
  `entries()`.

```js
const categorias = [...new Set(empleados.map(e => e.categoria))];   // quitar duplicados (lo usa el profesor)

const equipos = new Map();
equipos.set('rm', 'Real Madrid');
equipos.get('rm');                                  // 'Real Madrid'
Array.from(equipos.values()).sort();
for (const [clave, valor] of equipos) { ... }
```

¿Objeto o `Map`? Un objeto `{}` sirve para datos con forma fija. Un `Map` es mejor para
diccionarios dinámicos (contar, agrupar, evitar duplicados por id).

---

## 10. Módulos ES (`import` / `export`)

### Teoría
Cada fichero es un **módulo** con su propio ámbito. Lo que se quiere usar fuera se exporta:
- **Export con nombre** (puede haber varios): `export const empleados = [...]` y
  `export class AuthService {}`. Se importa **con llaves y el mismo nombre**:
  `import { empleados } from './empleados.js'`.
- **Export por defecto** (uno por fichero): `export default class AuthenticationService {}`. Se
  importa **sin llaves y con el nombre que se quiera**:
  `import AuthenticationService from '...'`.

En el HTML el script debe cargarse como módulo: `<script type="module" src="./code.js">`. Esto
implica:
- Se ejecuta **en diferido**, cuando el HTML ya está cargado. Por eso se pueden buscar elementos
  del DOM sin esperar al evento `DOMContentLoaded`.
- Permite **`await` de nivel superior**: `await setup();` fuera de cualquier función.
- Funciona en modo estricto y **necesita un servidor** (Live Server). Con `file://` falla por CORS.
- La ruta debe llevar **la extensión `.js`** y empezar por `./`, `../` o `/`.

Rutas:
- `/views/login.js` es **absoluta** desde la raíz del servidor. Solo funciona si Live Server se
  abre en esa carpeta.
- `./login.js` y `../services/x.js` son **relativas** al fichero actual y funcionan siempre.

En Node, para usar `import` hace falta `"type": "module"` en `package.json` o la extensión `.mjs`.

---

## 11. El DOM: seleccionar, crear y modificar nodos
`[2026-09-29 Introducción a DOM]` `[2026-09-29b Lista ordenada]` `[2026-09-29c Tablas]`

### Teoría
El **DOM** (*Document Object Model*) es la representación del HTML como un **árbol de nodos** que
JavaScript puede leer y modificar. `document` es la raíz.

**Seleccionar:**
| Método | Devuelve |
|---|---|
| `document.getElementById('tTxtNombre')` | Un elemento o `null` |
| `document.querySelector('#tTabSeries>tbody')` | El **primer** elemento que encaja con el selector CSS |
| `document.querySelectorAll('input[type=checkbox]:checked')` | Un `NodeList` estático (tiene `forEach`; para `map`, usar `Array.from`) |
| `elemento.closest('tr')` | El ancestro más cercano que encaja con el selector |

Por defecto, los elementos con `id` también existen como **variables globales** (`tFrmLogin`,
`tTxtUsername`). El profesor lo usa en Playmobil, pero es más claro y seguro usar `querySelector`.

**Crear e insertar** (el patrón del profesor):
```js
const nTr = nTbody.appendChild(document.createElement('tr'));   // appendChild devuelve el hijo
const nTd = nTr.appendChild(document.createElement('td'));
nTd.textContent = serie.denomination;
```
Otras opciones: `createTextNode`, `append` (admite varios nodos o texto), `prepend`,
`removeChild(hijo)`, `elemento.remove()` y `nTbody.innerHTML = ''` para vaciar.

**Modificar:**
- `textContent` asigna **texto plano**: es seguro e inserta el contenido tal cual.
- `innerHTML` **interpreta HTML**: es cómodo para plantillas, pero si el texto viene de un usuario
  o de una API puede inyectar código (XSS).
- **Atributo frente a propiedad:** `setAttribute('value', x)` cambia el valor **inicial** del
  HTML. `nInput.value = x` cambia el valor **actual**. Para leer lo que ha escrito el usuario,
  usa siempre `.value`.
- Clases CSS: `classList.add / remove / toggle / contains`. Estilos en línea:
  `nodo.style.animationPlayState = 'paused'`.
- `nodo.hidden = true` oculta el elemento. `nInput.disabled = true` lo deshabilita.

### Claves para el examen
- Las tablas **siempre con `<thead>` y `<tbody>`**. Se pinta en el `tbody` y se vacía antes de
  volver a pintar (`innerHTML = ''`) para no duplicar filas.
- Las etiquetas `<label>` se enlazan con su control mediante `for` igual al `id` del control.
  Desde JS: `nLabel.setAttribute('for', id)` o `nLabel.htmlFor = id`, **nunca** `nLabel.for`.

---

## 12. Eventos: tres sintaxis, el objeto evento y `dataset`
`[2026-10-02 Eventos. Tres sintaxis]` `[2026-10-06 Botones de selección individual]`
`[2026-10-06b Tabla de colores]`

### Teoría
Un evento es algo que ocurre (un clic, un cambio, el envío de un formulario) y que se maneja con
una función llamada **manejador** o ***handler***. Hay tres formas de asociarlo:

1. **En la etiqueta HTML:** `<button onclick="saludar()">`. Mezcla HTML y JS; con
   `type="module"` la función no es global y no la encuentra.
2. **Con la propiedad:** `nBoton.onclick = saludar;`. Solo admite **un** manejador.
3. **Con `addEventListener` (la recomendada):** `nBoton.addEventListener('click', saludar);`.
   Admite varios manejadores y se puede quitar con `removeEventListener`.

**El objeto evento `e`** que recibe el manejador:
- `e.target`: el elemento **donde se originó** el evento. Puede ser un hijo, por ejemplo la
  `<img>` dentro de un `<tr>`.
- `e.currentTarget`: el elemento **que tiene el *listener***. El profesor lo usa en
  `cardClickedHandler`.
- `e.preventDefault()`: cancela la acción por defecto (enviar un formulario, seguir un enlace).
- `e.stopPropagation()`: detiene la **propagación** (*bubbling*). Por defecto, el evento sube
  del hijo a los ancestros.

Eventos más usados: `click`, `change` (en select, checkbox, radio y en inputs cuando pierden el
foco), `input` (con cada tecla), `submit` (en el `<form>`), `mouseover` y `DOMContentLoaded`.

**Atributos inventados `data-*` y `dataset`:** sirven para guardar datos en el HTML y recuperarlos
en el manejador.
```js
nArticle.dataset.category = category.id;             // <article data-category="beauty">
const categoryId = e.currentTarget.dataset.category; // = getAttribute('data-category')
nCheckbox.dataset.productTitle = product.title;      // data-product-title (camelCase en JS, guiones en HTML)
```
Los valores de `dataset` son **siempre strings**: usa `parseInt` o `parseFloat` al leerlos.

### Claves para el examen
- **Delegación de eventos:** se pone un solo *listener* en el padre (`tbody`) y con
  `e.target.closest('tr')` se averigua qué fila se pulsó. Así funciona también con filas añadidas
  después.

---

## 13. Controles de formulario: select, checkbox, radio y datalist
`[2026-09-30 Desplegable con pokemons]` `[2026-09-30b Botones de selección múltiple]`
`[2026-10-07a/b Eventos coches]` `[2026-10-09 Eventos datalist empleados]`

| Control | Selección | Cómo leerlo |
|---|---|---|
| `<select>` + `<option value>` | Una | `nSelect.value` en el evento `change` |
| `<input type="radio" name="x">` | **Una** dentro del mismo `name` | `document.querySelector('input[name=x]:checked').value` |
| `<input type="checkbox">` | Varias | `nCheckbox.checked`. Todos los marcados: `querySelectorAll('input[type=checkbox]:checked')` |
| `<input list="id">` + `<datalist id>` | Sugerencias mientras escribes | `nInput.value` en el evento `change` |

```js
// Patrón del profesor (2026-10-07b): añadir o quitar una fila según el checkbox
function addOrRemoveVehicleToTable(e) {
    const nCheckbox = e.target;
    const key = nCheckbox.value;
    if (nCheckbox.checked) {
        const vehicle = vehicles.find(vehicle => vehicle.key === key);
        const nTr = document.createElement('tr');
        nTbody.appendChild(nTr);
        nTr.setAttribute('id', `nTr${key}`);   // id para poder encontrarla y borrarla
        // ...
    } else {
        nTbody.removeChild(document.getElementById(`nTr${key}`));
    }
}
```
Validación HTML sin JavaScript: `required`, `minlength`, `pattern=".+@iesramonarcas\.es"` y
`type="email"`. Con CSS se puede mostrar un mensaje cuando el campo no es válido:
`input:invalid + div { display: block; color: red; }` (del profesor, 2026-11-24).

---

## Autoevaluación rápida
1. ¿Qué diferencia hay entre `let` y `var`? ¿Qué es la TDZ?
2. ¿Qué devuelve `[1, 2, 3].map(x => { x * 2 })`? ¿Por qué?
3. Escribe un `reduce` que cuente cuántos empleados hay de cada categoría.
4. ¿Por qué `cart.indexOf({ id: 1 })` devuelve `-1` aunque el objeto esté en la cesta?
5. ¿Qué diferencia hay entre `e.target` y `e.currentTarget`?
6. ¿Por qué `onclick="f()"` no funciona si el script es `type="module"`?
7. ¿Qué diferencia hay entre `setAttribute('value', x)` y `.value = x`?

*(Respuestas: 1) ámbito de bloque frente a función; usar antes de declarar da error. 2)
`[undefined ×3]`, porque las llaves crean un bloque sin `return`. 4) Compara referencias, no
contenido. 5) Origen del evento frente a dueño del listener. 6) Las funciones de un módulo no son
globales. 7) Valor inicial del HTML frente a valor actual.)*
