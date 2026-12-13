# Práctica de repaso — RED DE BIBLIOTECAS MUNICIPALES 📚

**Duración orientativa:** la misma que el examen. **Material permitido:** el fichero
`0_trozos_de_codigo_para_examen.txt`, `spinner.lib.js` y tus apuntes.

## Descripción

La red municipal tiene varias **bibliotecas**. Cada biblioteca tiene un **catálogo de libros** y,
de cada libro, uno o varios **ejemplares** físicos que pueden estar disponibles, prestados o
reservados. Los lectores identificados pueden **reservar** ejemplares disponibles (como máximo 3
reservas a la vez).

## Arranque del servidor

```
node mock-server/server.js
```

Se ponen en marcha dos servidores:
- `http://127.0.0.1:3001` → autenticación de usuarios.
- `http://127.0.0.1:3002` → datos de la red de bibliotecas.

Los endpoints tardan aproximadamente **un segundo** en responder. Con
`FAIL_RATE=0.3 node mock-server/server.js` además **fallan con cierta frecuencia**: la aplicación
debe tener en cuenta ambas situaciones.

Usuarios: `marta.lopez` / `ml` y `juan.perez` / `jp`.

## Endpoints

Están todos en `endpoints.http`. **Ejecútalos antes de programar** para conocer la forma exacta de
cada respuesta. Todas incluyen la propiedad `ok` y, si es `false`, un `message`.

| Operación | Método y URL |
|---|---|
| Validar usuario | `POST :3001/api/validate_user` |
| Bibliotecas | `GET :3002/api/bibliotecas` |
| Una biblioteca | `GET :3002/api/biblioteca/{idBiblioteca}` |
| Catálogo de una biblioteca | `GET :3002/api/biblioteca/{idBiblioteca}/libros` |
| Un libro | `GET :3002/api/libro/{idLibro}` |
| Ejemplares de un libro en una biblioteca | `GET :3002/api/biblioteca/{idBiblioteca}/libro/{idLibro}/ejemplares` |
| Reservar un ejemplar | `POST :3002/api/reserva` con el cuerpo JSON `{ "ejemplar": "<código>" }` |
| Reservas del usuario | `GET :3002/api/reservas` |
| Portada de un libro (pública) | `GET :3002/assets/<portada>` |

Todos los endpoints del puerto 3002 salvo las portadas exigen la cabecera
`Authorization: Bearer <token>`. **Esto incluye el POST de reserva**: tendrás que combinar el
trozo POST con la cabecera del trozo GET.

---

## Proyecto

> **Nivel examen:** los apartados **sin marca** son lo que pediría un examen como el de «Elecciones
> 2026». Los marcados con **(+)** son ampliaciones opcionales para practicar más: hazlos solo
> cuando tengas todo lo demás funcionando.

### Estructura y servicios (ficheros entregados vacíos)

- `lib/decode_token.js`: la función `decodeToken` (trozo de código + `export`).
- `services/AuthService.js`: `validateUser(username, password)` a partir del trozo POST.
- `services/BibliotecaService.js`: un método por cada endpoint **GET** que uses, a partir del trozo
  GET. Cada método devuelve **la propiedad** de la respuesta con los datos (`data.bibliotecas`…),
  no el `data` entero.
- **(+)** El método `reservarEjemplar(token, codigo)`: el POST con token.

### Requisitos comunes a las páginas protegidas

En `seleccionar_biblioteca`, `catalogo` y `ejemplares`:

1. Si no hay token, `alert` y reenvío a `index.html`. **(+)** Comprueba también que no ha caducado.
2. `#tSpanUsuario` muestra el nombre completo del lector, sacado del token (`firstname` y
   `lastname`). **(+)** Añade el carnet: `Marta Lopez Serrano (C-1001)`.
3. `#tButSalir` elimina el token y reenvía a `index.html`.
4. Spinner durante cada petición y, si falla, un mensaje con el motivo (`alert` o `#tParMensaje`).

### Página de acceso — `index.html` / `index.js`

- Al pulsar **Entrar** se valida el usuario.
- Si va bien, se guarda el token y se redirige a `seleccionar_biblioteca.html`. Si falla, se
  muestra el motivo.
- **(+)** También se entra con la tecla Enter en la contraseña, y si hay un campo vacío no se llama
  al servidor.

### Selección de biblioteca — `seleccionar_biblioteca.html` / `seleccionar_biblioteca.js`

- Muestra las bibliotecas en la tabla `#tTabBibliotecas`: una fila por biblioteca con un **botón de
  radio** y su `label` (el nombre) en la primera celda y el barrio en la segunda. Cada fila lleva
  `data-biblioteca`.
- Al seleccionar una biblioteca, se pide su detalle y se muestran en `#tAsiDetalle` la dirección,
  el horario y el teléfono. Además, se habilita `#tButCatalogo`.
- `#tButCatalogo` lleva a `catalogo.html?biblioteca=<id>`.
- **(+)** Pedir también el catálogo **a la vez** (`Promise.all`) para mostrar el número de libros
  en `#tStrTotalLibros`.
- **(+)** Recordar la última biblioteca consultada.

### Catálogo — `catalogo.html` / `catalogo.js`

- Extrae el identificador de la biblioteca de la URL y muestra su nombre en `#tSpanBiblioteca`.
- El catálogo solo devuelve **identificadores**: recupera cada libro **a la vez** con
  `Promise.all`, como las cajas de Playmobil.
- Pinta cada libro como una tarjeta `<article>` en `#tSctLibros`, con su portada
  (`http://127.0.0.1:3002/assets/` + `libro.portada`), título, autor y año. Cada tarjeta lleva
  `data-libro`.
- Al pulsar una tarjeta, su sinopsis aparece en `#tParSinopsis` y se habilita `#tButEjemplares`.
- `#tButEjemplares` lleva a `ejemplares.html?biblioteca=<id>&libro=<id>`.
- **(+)** La tarjeta pulsada se marca con la clase `seleccionado` (solo una), y el botón no acumula
  *listeners*.
- **(+)** El desplegable `#tSelGenero`, con los géneros sin repetir (`Set`), y los radios `orden`
  filtran y ordenan las tarjetas sin volver a pedir datos. `#tParResumen` muestra cuántos libros
  hay y la media de páginas (`reduce`).

### Ejemplares — `ejemplares.html` / `ejemplares.js`

- Extrae los **dos** identificadores de la URL.
- Muestra la portada, el título, el autor, el género y el año del libro, y el nombre de la
  biblioteca.
- En `#tTabEjemplares`, una fila por ejemplar con el código, la ubicación, el estado y la fecha de
  devolución (o «—»). Cada fila lleva la clase de su estado (`disponible`, `prestado` o
  `reservado`), que ya tiene color en el CSS.
- **(+)** El enlace `#tAVolverCatalogo` lleva al catálogo de esa biblioteca.
- **(+)** Botón **Reservar** en los ejemplares disponibles (POST con token), actualizando la fila y
  la tabla de reservas `#tTabReservas` sin recargar la página.

---

## Puntuación orientativa (10 puntos, solo la parte sin «(+)»)

| Apartado | Puntos |
|---|---|
| Servicios a partir de los trozos | 1,5 |
| Acceso: validar, guardar el token y redirigir | 1,5 |
| Requisitos comunes (token, usuario, cerrar sesión, spinner y errores) | 1,5 |
| Selección de biblioteca (tabla con radios y `data-`, detalle, botón con `?biblioteca=`) | 2 |
| Catálogo (URL, ids → `Promise.all`, tarjetas con portada, sinopsis y botón) | 2 |
| Ejemplares (dos parámetros, datos del libro, tabla de ejemplares) | 1,5 |
