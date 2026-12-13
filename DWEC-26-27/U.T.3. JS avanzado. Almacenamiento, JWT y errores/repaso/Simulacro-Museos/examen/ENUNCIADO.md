# MUSEOS 2027 🏛️ — Simulacro de examen

## Condiciones

- **Tiempo: 2 horas.** Abre `cronometro.html` en una pestaña al empezar. Si tu examen dura otra
  cosa, ábrelo como `cronometro.html?min=90`.
- **Material permitido:** `0_trozos_de_codigo_para_examen.txt` y `spinner.lib.js`. Sin apuntes, sin
  internet y sin IA, como en el examen.
- **Los HTML están hechos y no se modifican.** Solo se escribe JavaScript en los ficheros vacíos.

## Descripción

La red municipal tiene varios **museos**. Cada museo se organiza en **salas**, y en cada sala de
cada museo se exponen varias **obras**.

## Arranque del servidor

```
node mock-server/server.js
```

Se ponen en marcha dos servidores: autenticación en `http://127.0.0.1:3001` y datos en
`http://127.0.0.1:3002`. Los endpoints tardan aproximadamente un segundo en responder. Para que
además fallen con cierta frecuencia: `FAIL_RATE=0.3 node mock-server/server.js`. Hay que tener en
cuenta ambas situaciones.

Usuario: `lucia.ramos` / `lr`.

## Endpoints

Están en `endpoints.http`. **Pruébalos antes de programar** para conocer la forma de cada
respuesta.

- Autenticación de un usuario (POST): `http://127.0.0.1:3001/api/validate_user`
- Museos: `http://127.0.0.1:3002/api/museos`
- Un museo por su identificador: `http://127.0.0.1:3002/api/museo/4f2a9c10`
- Salas de un museo: `http://127.0.0.1:3002/api/museo/19be7f42/salas`
- Una sala por su identificador: `http://127.0.0.1:3002/api/sala/s03c`
- Obras expuestas en una sala de un museo: `http://127.0.0.1:3002/api/museo/19be7f42/sala/s03c/obras`

Todos los endpoints de datos necesitan el token en la cabecera `Authorization`.

---

## Proyecto

Los ficheros a programar ya existen, vacíos:

- `lib/decode_token.js`
- `services/AuthService.js`
- `services/MuseosService.js`
- `index.js`
- `seleccionar_museo.js`
- `seleccionar_sala.js`
- `visualizar_obras.js`

### Servicios

`AuthService` se encarga de la validación de usuarios y `MuseosService` de los datos de los
museos. Los servicios **no** muestran mensajes en pantalla ni acceden al almacenamiento: devuelven
datos o lanzan excepciones.

### Página de inicio — `index.html` / `index.js`

Al pulsar **Entrar** se valida el usuario con el endpoint de autenticación. Si tiene éxito, se
recibe un token que habrá que emplear para consumir los endpoints de datos. El token se almacena y
se redirige a `seleccionar_museo.html`. Si falla, se informa al usuario del motivo.

### Páginas protegidas

En `seleccionar_museo`, `seleccionar_sala` y `visualizar_obras`, primero hay que comprobar que el
usuario se ha autenticado. Si no hay token, se avisa al usuario y se le redirige a `index.html`. Si
lo hay, se extraen del token el nombre y el apellido y se muestran en `#tSpanUsuario`.

Durante la carga de la información debe mostrarse el spinner y, si hay un problema, un mensaje
descriptivo.

### Página de selección de museo — `seleccionar_museo.html` / `seleccionar_museo.js`

- Muestra todos los museos en la lista `#tSelMuseos` con el formato `Nombre largo (NOMBRE CORTO)`.
- Al seleccionar un museo, aparece su descripción en `#tParDescripcion` y se habilita el botón
  `#tButSalas`.
- Al pulsar el botón, se redirige con JavaScript a `seleccionar_sala.html`. El identificador del
  museo se pasa en la URL:
  `seleccionar_sala.html?museo=4f2a9c10`

### Página de selección de sala — `seleccionar_sala.html` / `seleccionar_sala.js`

- El identificador del museo se extrae de la URL.
- Muestra el nombre del museo en `#tSpanMuseo`.
- Muestra en la lista `#tSelSalas` las salas del museo con el formato `Nombre de la sala — planta`.
  Ten en cuenta lo que devuelve el endpoint de salas de un museo.
- Al pulsar `#tButSala`:
  - si no hay ninguna sala seleccionada, se avisa al usuario;
  - si la hay, se redirige a `visualizar_obras.html` con los dos identificadores en la URL:
    `visualizar_obras.html?museo=19be7f42&sala=s03c`

### Página de obras — `visualizar_obras.html` / `visualizar_obras.js`

- Los identificadores del museo y de la sala se extraen de la URL.
- Muestra el nombre del museo en `#tSpanMuseo` y el de la sala en `#tSpanSala`.
- Muestra las obras en la tabla `#tTabObras`, con una fila por obra y cuatro columnas: título,
  autor, año y un botón 🔎.
- Emplea atributos inventados (`data-`) para identificar la obra de cada fila.
- Al pulsar 🔎, se muestra al usuario la descripción de esa obra.

---

## Corrección (10 puntos)

| Apartado | Puntos |
|---|---|
| Servicios y librería a partir de los trozos | 1,5 |
| Inicio: validar, guardar el token y redirigir | 1,5 |
| Comprobación del token y nombre del usuario en las páginas protegidas | 1 |
| Selección de museo | 2 |
| Selección de sala (URL, ids de las salas, lista, botón con dos parámetros) | 2 |
| Obras (URL, nombres, tabla con `data-`, ficha de la obra) | 1,5 |
| Spinner y mensajes de error en todas las peticiones | 0,5 |
