# Tarea guiada U.T. 3 — «Recetario Arcas» (repaso completo del tema)

Proyecto de varias páginas con el mismo formato que el examen (Playmobil). Está dividido en
**fases**. Cada fase indica qué hay que hacer, qué concepto se repasa, pistas (💡) y una
comprobación (✅) para saber si funciona **antes de pasar a la siguiente**.

- **Duración estimada:** 3–4 horas. Hazlo en varias sesiones si hace falta.
- **Reglas:** igual que en el examen, **los HTML y el CSS ya están hechos** (`src/views/*.html` y
  `style.css`) y **no se modifican**. Tú solo escribes **JavaScript**. Puedes usar lo que hay en
  `material-entregado/` (los trozos de código y el spinner) y tus apuntes. **No copies** de
  `UT3-Ejemplo-Mercadillo`; úsalo solo para comparar al terminar cada fase.
- **Primer paso de cada página:** abre su HTML y localiza los `id` que vas a usar, los `<tbody>` y
  los contenedores vacíos que tienes que llenar, y comprueba qué JS carga
  (`<script type="module" src="./tags.js">`). En el examen, usar un id que no existe en el HTML
  da un `null` y el error `Cannot read properties of null`.
- **API:** DummyJSON (pública y con login real), así puedes practicar en casa sin Docker. La última
  fase explica cómo adaptarlo al servidor Playmobil.
- **Usuario:** `emilys` / `emilyspass`.

## Equivalencia con el examen

| Playmobil (examen) | Esta tarea |
|---|---|
| `login.html` → token | `login.html` → token |
| `series.html` (tabla con radio + detalle a la derecha) | `tags.html` (etiquetas de recetas) |
| `boxes.html?serie=` (**IDs** → `Promise.all` → tarjetas) | `recipes.html?tag=` |
| `figures.html?box=` (tabla de detalle) | `recipe.html?recipe=` |
| — | `favorites.html` (`localStorage` con JSON) |

## Puntos del tema que repasa cada fase

| Punto del tema 3 | Fase |
|---|---|
| Estructura `services` / `views` / `lib` y módulos | 0, 2 |
| Probar endpoints con REST Client | 1 |
| JWT: decodificar, campos, caducidad (`exp`) | 2, 5, 7, 11 |
| POST de login con el trozo, sin `data.ok` | 3 |
| Formulario: `submit`, `preventDefault`, validación HTML + CSS | 4 |
| `sessionStorage`: guardar, leer y borrar el token | 4, 5, 7 |
| Cabecera con el usuario y botón de iniciar/cerrar sesión | 5 |
| GET con `Authorization: Bearer` usando el trozo | 6 |
| `checkToken` en las páginas protegidas | 7 |
| Tabla con radio + `label for` + `data-` + detalle a la derecha | 7 |
| Mensajes de carga y error + spinner con `try/catch/finally` | 7, 8, 9 |
| Redirigir con `window.location` + `?param=` | 7, 8 |
| `URLSearchParams` | 8, 9 |
| Endpoint que devuelve **IDs** + `Promise.all` | 8 |
| `insertAdjacentHTML`, `e.currentTarget.dataset` y la trampa de los *listeners* acumulados | 8 |
| `filter` / `sort` / `reduce` / ternario / `<select>` (huecos de los temas 1 y 2) | 8, 10 |
| `localStorage` con objetos: `JSON.stringify` / `JSON.parse` / `??` | 9, 10 |
| Los 4 tipos de error y excepciones propias | 11 |
| Docker y adaptación al servidor Playmobil | 12 |

---

## Fase 0 — Reconocer el proyecto entregado (10 min)

La estructura ya está creada. Los HTML y el CSS están completos; los JS solo tienen un `// TODO`:
```
src/
├── endpoints.rest                 ← TODO (fase 1)
├── lib/
│   ├── decode-token.lib.js        ← TODO (fase 2)
│   └── spinner.lib.js             ✔ entregado
├── services/
│   ├── auth.service.js            ← TODO (fase 3)
│   └── recipes.service.js         ← TODO (fase 6)
└── views/
    ├── style.css                  ✔ entregado
    ├── index.html  ✔    index.js      ← TODO (fase 5)
    ├── login.html  ✔    login.js      ← TODO (fase 4)
    ├── tags.html   ✔    tags.js       ← TODO (fase 7)
    ├── recipes.html ✔   recipes.js    ← TODO (fase 8)
    ├── recipe.html ✔    recipe.js     ← TODO (fase 9)
    └── favorites.html ✔ favorites.js  ← TODO (fase 10)
```
Haz una **lista de ids** de cada HTML (por ejemplo, en un comentario al principio de cada JS). Es
lo que se hace en el examen antes de programar.

💡 Los `import` usan rutas relativas **con `.js`**: `import { RecipesService } from '../services/recipes.service.js';`.

✅ Abre `views/index.html` con **Live Server**. Se debe ver la página sin errores en la consola
(F12).

---

## Fase 1 — Explorar la API con REST Client (15 min)

En `src/endpoints.rest` escribe y ejecuta estas peticiones. **Anota la forma exacta de cada
respuesta**: es lo primero que conviene hacer en el examen.

1. `POST https://dummyjson.com/auth/login` con un body JSON
   `{ "username": "emilys", "password": "emilyspass", "expiresInMins": 30 }`.
   Copia el `accessToken`.
2. El mismo POST con una contraseña incorrecta. ¿Qué código de estado devuelve?
3. `GET https://dummyjson.com/auth/recipes/tags`, con la cabecera `Authorization: Bearer <token>`.
4. `GET https://dummyjson.com/auth/recipes/tag/Pizza`, con el token.
5. `GET https://dummyjson.com/auth/recipes/1`, con el token.
6. La petición 3 **sin** la cabecera `Authorization`. ¿Qué código devuelve?
7. `GET https://dummyjson.com/auth/recipes/99999`, con el token. ¿Qué código devuelve?

💡 Las peticiones se separan con `###`. Las cabeceras van justo debajo de la línea del método y el
body después de **una línea en blanco**.

✅ Completa esta tabla (la usarás en las fases 3 y 6):

| Petición | Código | ¿Dónde están los datos? (`data.???`) | ¿Trae `ok`? |
|---|---|---|---|
| Login correcto | | | |
| Login incorrecto | | | |
| Etiquetas | | | |
| Recetas de una etiqueta | | | |
| Una receta | | | |
| Sin token | | | |
| Receta inexistente | | | |

Pega el token en <https://jwt.io> (o decodifícalo en la consola) y apunta **cómo se llaman** los
campos del nombre, del apellido, de la foto y de la caducidad.

---

## Fase 2 — Librerías (10 min)

1. Pega el trozo **`decodeToken`** en `lib/decode-token.lib.js` y añade `export` delante.
2. Copia `spinner.lib.js` de `material-entregado/`.

✅ Prueba en la consola del navegador, desde cualquier página que importe la librería, o temporalmente
en `index.js`:
```js
import { decodeToken } from '../lib/decode-token.lib.js';
console.log(decodeToken('PEGA_AQUI_EL_TOKEN'));
console.log(new Date(decodeToken('PEGA_AQUI_EL_TOKEN').exp * 1000));   // ¿a qué hora caduca?
```

---

## Fase 3 — `AuthService` con el trozo POST (15 min)

Crea `export class AuthService` con el método `async validateUser(username, password)` y pega
dentro el **trozo POST**.

🔧 Rellena esta tabla **antes** de tocar el código:

| Qué cambiar en el trozo | Valor |
|---|---|
| `const url` | |
| Campos del `body` (añade `expiresInMins`) | |
| La comprobación `if (!data.ok)` | ¿se deja o se borra? ¿por qué? |
| `return data.???` | |

💡 Si dejas `if (!data.ok)` con DummyJSON, el login **siempre** fallará con el mensaje
`Cannot validate user: undefined`.

✅ Se prueba en la fase 4.

---

## Fase 4 — Página de login (25 min)

**HTML entregado:** el formulario `#tFrmLogin` con `#tTxtUsername` (`required minlength="3"`),
`#tPwdPassword` (`required`) y un botón **`type="submit"`**. La validación visual ya está en el
CSS (`input:invalid + div`); fíjate en cómo funciona, porque puede salir en una pregunta.

**JS (`login.js`):**
1. Al cargar la página, si hay token en `sessionStorage`, **bórralo**: entrar en el login cierra
   la sesión.
2. Escucha el evento **`submit`** del formulario, **no** el `click` del botón.
3. Llama primero a `e.preventDefault()`.
4. Lee los `.value` de los inputs y aplica `trim()` al usuario.
5. Dentro de un `try` / `catch` / `finally`:
   - abre el spinner;
   - llama a `validateUser`;
   - guarda el token con el **trozo `sessionStorage`** (elige una clave, por ejemplo
     `'token-recetario'`, y **úsala igual en todos los ficheros**);
   - redirige a `./index.html` con el **trozo `window.location`**, corrigiendo la ruta.
   - En el `catch`, muestra un `alert` con `error.message`. En el `finally`, cierra el spinner.

✅ Comprobaciones:
- [ ] Con el usuario vacío no se envía y sale el mensaje rojo.
- [ ] Con una contraseña incorrecta sale `alert` con `[400 Bad Request]` y el spinner se cierra.
- [ ] Con los datos correctos vas a `index.html` y en *DevTools → Application → Session Storage*
      aparece el token.
- [ ] Quita el `preventDefault()`, prueba qué pasa y vuelve a ponerlo.

---

## Fase 5 — Página de inicio con el usuario (20 min)

**HTML entregado:** la cabecera, igual en todas las páginas salvo el login, con
`#tSpnFavorites` (`data-quantity`), `#tImgUser` (oculta), `#tSpnUser` y `#tButLogin`. En
`index.html` está además `#tParWelcome`.

**JS (`index.js`):**
1. **Sin token**, el botón muestra «Iniciar sesión» y lleva a `login.html`.
2. **Con token**:
   - decodifícalo y, **desestructurando con renombrado**, muestra la foto y
     `Nombre Apellido`;
   - el botón muestra «Cerrar sesión» y, al pulsarlo, **borra** el token y recarga la página;
   - muestra además «Tu sesión caduca a las HH:MM» (usa `exp`).
3. Si el token está corrupto (`decodeToken` lanza un error), bórralo y actúa como si no hubiera
   sesión.

💡 `const { firstName: nombre, lastName: apellido, image } = decodeToken(token);`
💡 `new Date(exp * 1000).toLocaleTimeString('es-ES')`

✅ Comprobaciones:
- [ ] Cambia a mano el token en *Session Storage* por `hola`, recarga: no hay error en la consola
      y aparece «Iniciar sesión».
- [ ] Cierra la pestaña y abre la página en otra: ya no hay sesión. ¿Por qué? (respuesta:
      `sessionStorage`).

**Reto opcional:** pasa la lógica de la cabecera a `lib/session.lib.js`
(`export function renderHeader()`) para reutilizarla en todas las páginas.

---

## Fase 6 — `RecipesService` con el trozo GET (25 min)

Crea `export class RecipesService` con `static URL_BASE = 'https://dummyjson.com/auth/recipes/';`
y estos métodos, **cada uno con el trozo GET** pegado y adaptado:

| Método | URL | `return` |
|---|---|---|
| `retrieveTags(token)` | `URL_BASE + 'tags?delay=1000'` | |
| `retrieveRecipeIdsByTag(token, tag)` | `` `${URL_BASE}tag/${tag}?delay=1000` `` | **solo los IDs**: `data.recipes.map(recipe => recipe.id)` |
| `retrieveRecipeById(token, recipeId)` | `` `${URL_BASE}${recipeId}?delay=500` `` | |
| `retrieveTotalByTag(token, tag)` | `` `${URL_BASE}tag/${tag}?limit=1` `` | `{ total: data.total, image: data.recipes[0]?.image }` |

💡 `retrieveRecipeIdsByTag` devuelve **a propósito** solo los IDs, para practicar el patrón de
`boxes.js`, cuyo endpoint `serie/{uuid}/boxes` devuelve UUIDs.
💡 Cambia el texto `Cannot retrieve series` en los **4** `throw` de cada método.
💡 Recuerda: `?delay=1000` hace que la respuesta tarde 1 segundo, para que se vea el spinner.

✅ Se prueba en las fases siguientes. Si un método da error de sintaxis, revisa que no haya quedado
un `return data.;`.

---

## Fase 7 — Página de etiquetas, patrón «series» (40 min)

**HTML entregado:** `#tParMessage` (oculto), la tabla `#tTabTags` (de una columna, con el
`tbody` vacío), el panel de detalle `#tArtTag` (oculto) con `#tH2Tag`, `#tParTotal` y
`#tImgTag`, y el botón `#tButRecipes` (deshabilitado).

**JS (`tags.js`):**
1. **`checkToken()`** (escríbela tú, no viene en los trozos), que cubra tres casos:
   - no hay token;
   - el token está corrupto;
   - el token ha **caducado** (`exp * 1000 < Date.now()`).

   En los tres: `alert`, borrar el token, redirigir a `login.html` y **`return`**. Si es válido,
   devuelve el token.
2. `await setup();`, y en `setup`:
   - `const token = checkToken(); if (!token) return;`;
   - la cabecera con el usuario;
   - en un `try` / `catch` / `finally`:
     - spinner y mensaje «Cargando etiquetas, espere…»;
     - `retrieveTags`;
     - `renderTags` con las **20 primeras** (`slice`);
     - si va bien, oculta el mensaje;
     - si falla, muestra «Error: … Refresque la página» en `#tParMessage` (con otro color).
3. `renderTags(tags)`. Por cada etiqueta:
   - un `<tr>` con **`data-tag`** (usa `dataset`);
   - dentro, un `<td>` con un radio (`name="tag"`, `id="tRad…"`, `value`) y su `<label>` (usa
     **`setAttribute('for', …)`**).
4. En el **`change`** del radio:
   - recupera la etiqueta con **`e.target.closest('tr').dataset.tag`**;
   - activa el botón;
   - con spinner y mensaje, llama a `retrieveTotalByTag` y pinta el detalle a la derecha:
     nombre, «N recetas» (con **ternario** para «receta»/«recetas») e imagen.
5. En el botón, toma el radio marcado (`input[name=tag]:checked`) y redirige a
   `./recipes.html?tag=<etiqueta>`.

✅ Comprobaciones:
- [ ] Entra en `tags.html` sin sesión: te manda al login.
- [ ] Haz login con `"expiresInMins": 1` en el body, espera 1 minuto y recarga `tags.html`:
      aparece «La sesión ha caducado».
- [ ] Al pulsar el **texto** de una etiqueta se marca su radio (gracias al `label for`).
- [ ] En *DevTools → Network*, pon **Offline** y recarga: sale tu mensaje de error, no se queda el
      spinner y no hay *Uncaught* en la consola.

---

## Fase 8 — Página de recetas, patrón «boxes» (50 min) ⭐

**HTML entregado:**
- `#tH1Tag`.
- `#tSelDifficulty`, con las opciones de `value` `""` (Todas), `Easy` y `Medium`.
- Los radios `name="order"`, con los `value` `name`, `time` y `rating` (`name` viene marcado).
- `#tParSummary` y `#tParMessage`.
- La sección vacía `#tSctRecipes`, donde van las tarjetas.
- El panel con `#tDivDescription` y el botón `#tButGotoRecipe` (deshabilitado).

**JS (`recipes.js`):**
1. `checkToken()`. Lee la etiqueta de la URL con el **trozo `URLSearchParams`** (cambia `'serie'`
   por `'tag'`). Si no viene, muestra un mensaje de error y `return`.
2. Con spinner:
   - `const ids = await service.retrieveRecipeIdsByTag(token, tag);`
   - pide **todas las recetas a la vez**:
     `const recipes = await Promise.all(ids.map(id => service.retrieveRecipeById(token, id)));`
   - guarda `recipes` en una variable del módulo (`let allRecipes = []`) para filtrar después;
   - pinta las tarjetas con `renderRecipes(allRecipes)`.
3. `renderRecipes(recipes)`:
   - vacía la sección;
   - por cada receta, usa **`insertAdjacentHTML('beforeend', …)`** con un
     `<article id="tArt${id}" data-recipe-id="${id}">` que contenga `<header>` (nombre),
     `<img>`, el tiempo total y `★ rating`;
   - después busca el artículo por su id y añádele el `click`.
4. Al hacer clic en una tarjeta (usa **`e.currentTarget`**, no `e.target`):
   - escribe en el panel el tipo de cocina, las raciones y las calorías;
   - el botón pasa a decir «Ver la receta <nombre>»;
   - **sin acumular *listeners***: guarda el id en `nButton.dataset.recipeId` y registra el
     `click` del botón **una sola vez**, en `setup`. Ese `click` redirige a
     `./recipe.html?recipe=<id>`.
5. **Filtrar y ordenar** (huecos de los temas 1 y 2): una función `applyFilters()` que:
   - **filtre** `allRecipes` por la dificultad del `<select>` (si es «Todas», no filtra);
   - **ordene** una **copia** (`[...array]`) según el radio marcado:
     - nombre: `localeCompare`;
     - tiempo: `prepTimeMinutes + cookTimeMinutes`;
     - valoración: descendente;
   - vuelva a pintar las tarjetas;
   - muestre «N recetas · tiempo medio X min», calculado con **`reduce`**.

   Llámala en el `change` del select y de los radios.

💡 Si `renderRecipes` fuera `async`, en `setup` habría que hacer `await renderRecipes(...)`. Si
no, el spinner se cierra antes de tiempo. Es justo lo que hace el profesor en `boxes.js`.

✅ Comprobaciones:
- [ ] En *Network* ves **N peticiones `recipes/<id>` en paralelo** (empiezan casi a la vez) y no una
      detrás de otra.
- [ ] Pulsa tres tarjetas distintas y luego el botón: vas a la **última** que pulsaste. Si vas a la
      primera, estás acumulando *listeners*.
- [ ] Al pulsar la **imagen** de una tarjeta también funciona. Si falla, usa `currentTarget`.
- [ ] Filtrar «Easy» y ordenar por tiempo funcionan juntos, y el array original no cambia.

---

## Fase 9 — Página de una receta, patrón «figures» (30 min)

**HTML entregado:**
- `#tParMessage`.
- El artículo `#tArtRecipe` (oculto) con `#tH1Recipe`, `#tImgRecipe`, `#tSpnCuisine`,
  `#tSpnDifficulty`, `#tSpnTime` y el botón `#tButFavorite`.
- La tabla `#tTabIngredients` (Nº, Ingrediente, Lo tengo).
- La lista `#tOlInstructions`.

**JS (`recipe.js`):**
1. Lee `recipe` de la URL y pásalo con `parseInt`. Si es `NaN`, muestra un error.
2. `checkToken()`, spinner y `retrieveRecipeById`.
3. Pinta los datos (**desestructura** en los parámetros de `renderRecipe`).
4. En la tabla de ingredientes, cada fila lleva `data-index`. El checkbox «Lo tengo» se **guarda en
   `localStorage`** con la clave `ingredients-<recipeId>`, que contiene un **array de índices**
   marcados. Al volver a la página, los checkboxes deben salir marcados.
5. El botón alterna entre «☆ Añadir a favoritas» y «★ Quitar de favoritas» (se ve en la fase 10).

💡 Leer y modificar `localStorage` siempre sigue los mismos tres pasos:
`JSON.parse(localStorage.getItem(k)) ?? []`, modificar, y `localStorage.setItem(k, JSON.stringify(arr))`.

✅ Marca dos ingredientes, recarga la página: siguen marcados. En *Application → Local Storage* ves
`[0,2]`.

---

## Fase 10 — Favoritas en `localStorage` (25 min)

1. En `recipe.js`, el botón de favoritas:
   - lee el array `favorites-recetario`;
   - si la receta está (búscala con **`some`** o `findIndex` por `id`, **nunca con `indexOf` de un
     objeto**), la quita con `filter`; si no está, añade `{ id, name, minutes }`;
   - guarda el array y actualiza el contador `⭐` de la cabecera (`dataset.quantity`, que se
     muestra con `content: attr(data-quantity)` en CSS).
2. `favorites.js` (el HTML entregado tiene la tabla `#tTabFavorites`, `#tThTotal` en el pie y
   `#tButEmpty`):
   - pinta en el `tbody` una fila por favorita: el nombre como **enlace** a
     `recipe.html?recipe=id`, los minutos y un botón «Quitar» creado con JS;
   - el **tiempo total** con `reduce` en `#tThTotal`;
   - el botón «Vaciar» (`removeItem`).
   - Esta página **no** exige sesión. ¿Por qué tiene sentido? Porque las favoritas están en
     `localStorage` y no hace falta la API.

✅ Comprobaciones:
- [ ] Cierra el navegador y vuelve: las favoritas siguen, pero la sesión no. Explica la diferencia.
- [ ] El contador ⭐ coincide en todas las páginas.

---

## Fase 11 — Provocar los 4 tipos de error (20 min)

Comprueba que **cada** error llega con su mensaje hasta la pantalla y que el spinner se cierra
siempre:

| # | Cómo provocarlo | Mensaje esperado |
|---|---|---|
| 1 | `URL_BASE` con un dominio que no existe (`https://dummyjsonnnn.com/...`), o *Offline* en DevTools | `Cannot retrieve …: TypeError: Failed to fetch` |
| 2 | Abre `recipe.html?recipe=99999` (404), o borra `Bearer ` del trozo (401) | `Cannot retrieve …: [404 Not Found]` |
| 3 | Cambia la URL de `retrieveTags` por `'./tags.html'` (devuelve HTML, no JSON) | `Cannot retrieve …: SyntaxError: Unexpected token '<'` |
| 4 | Simula el `data.ok` de Playmobil: en `retrieveRecipeIdsByTag`, añade `if (data.recipes.length === 0) throw new Error('Cannot retrieve recipes: la etiqueta no tiene recetas');` y abre `recipes.html?tag=NoExiste` (DummyJSON responde 200 con una lista vacía) | Tu mensaje |

**Reto:** crea `class RecipesServiceError extends Error` (con el nombre del método en el mensaje)
y úsala en lugar de `Error` en un método.

✅ Restaura todo cuando termines.

---

## Fase 12 — Adaptarlo al servidor Playmobil (opcional, 30 min, requiere Docker)

1. En la carpeta del proyecto Playmobil del repositorio, ejecuta `docker-compose up -d`.
2. Prueba su `endpoints.rest`, cambiando la IP por `127.0.0.1` y los puertos por `7081`/`7082`.
3. En una copia de tu proyecto:
   - `AuthService`: la URL de su login y **vuelve a poner** `if (!data.ok)`;
   - el servicio: `URL_BASE = 'http://127.0.0.1:7082/api/'`, los métodos de series, cajas y
     figuras, también con `data.ok`;
   - la cabecera: los campos son `firstname` / `lastname`;
   - las imágenes: `'http://127.0.0.1:7082/assets/' + image`.
4. Las vistas `tags`, `recipes` y `recipe` pasan a ser `series`, `boxes` y `figures` **casi sin
   cambios**. Es la prueba de que dominas el patrón.

---

## Autoevaluación final

Marca solo lo que sepas hacer **sin mirar**:

- [ ] Leer un HTML entregado y sacar los ids y contenedores que necesito, sin modificarlo.
- [ ] Escribir los `import` relativos con `.js` entre `views`, `services` y `lib`.
- [ ] Adaptar el trozo POST y el trozo GET: la URL, los textos, `data.ok` sí o no, y el `return`.
- [ ] Login con `submit` + `preventDefault` + spinner + `sessionStorage` + redirección.
- [ ] Decodificar el token, mostrar el nombre y comprobar su caducidad.
- [ ] `checkToken` con `return` después de redirigir.
- [ ] Tabla con radios, `label for` y `data-`, y el detalle a la derecha.
- [ ] Pasar y leer parámetros por la URL.
- [ ] IDs + `Promise.all` + tarjetas con `insertAdjacentHTML`.
- [ ] Un botón que no acumula *listeners*.
- [ ] `filter` + `sort` sobre una copia + `reduce` para totales.
- [ ] Cesta o favoritas en `localStorage` con JSON.
- [ ] Mensajes de carga y error, y el spinner siempre cerrado en `finally`.
- [ ] Explicar los 4 controles de error y provocar cada uno.

## Rúbrica orientativa (como podría puntuar el examen)

| Apartado | Puntos |
|---|---|
| Módulos e `import`, y servicios a partir de los trozos | 1 |
| Login: formulario, validación, token en sesión y redirección | 1,5 |
| Cabecera con el usuario (JWT) e iniciar/cerrar sesión | 1 |
| Páginas protegidas (`checkToken`) | 0,5 |
| Página de series: tabla, radio, `data-`, detalle y redirección | 2 |
| Página de cajas: URL, `Promise.all`, tarjetas, detalle y botón | 2 |
| Página de figuras: tabla de 4 columnas con `data-` | 1 |
| Errores, mensajes de carga y spinner en todas las páginas | 1 |
| **Total** | **10** |

Cuando termines, compara tu código con `UT3-Ejemplo-Mercadillo` y con la guía
`Guias/GUIA-UT3-Almacenamiento-JWT-errores.md`. Si quieres, pide la solución de referencia de esta
tarea.
