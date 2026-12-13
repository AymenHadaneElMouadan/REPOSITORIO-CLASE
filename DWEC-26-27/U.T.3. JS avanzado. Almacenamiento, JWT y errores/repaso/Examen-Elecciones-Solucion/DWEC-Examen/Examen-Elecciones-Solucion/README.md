# Examen «Elecciones 2026»: solución corregida

Solución del examen con **los mismos HTML (sin modificar), ids y endpoints**, y una **API simulada**
que imita el servidor del profesor para poder ejecutarlo en casa.

## Cómo ejecutarlo

1. Arranca la API simulada (Node 18 o superior, sin instalar nada):
   ```
   node mock-server/server.js
   ```
   - Autenticación: `http://127.0.0.1:3001`.
   - Datos: `http://127.0.0.1:3002`.
   - Opcional: `DELAY=2000` (ms de espera) y `FAIL_RATE=0.3` (30 % de errores 500 simulados).
2. Abre `index.html` con **Live Server**.
3. Usuario: `aymen.hadane` / `ah` (o `ana.garcia` / `ag`).

En el examen, la IP era la del ordenador del profesor: basta con cambiar `URL_BASE` en los dos
servicios, `http://192.168.2.169:3001/api/` y `…:3002/api/`.

## Flujo

```
index.html ──login──▶ seleccionar_partido.html ──▶ seleccionar_circunscripcion.html?partido=ID
                                                       ──▶ visualizar_candidatos.html?partido=ID&circunscripcion=ID
```

## Ficheros

| Fichero | Qué hace |
|---|---|
| `services/AuthService.js` | Clase con `validateUser` (trozo POST, con `data.ok`) → `data.accessToken` |
| `services/PartidosService.js` | Clase con 5 métodos (trozo GET, con `data.ok`), uno por endpoint |
| `lib/decode_token.js` | Trozo `decodeToken` + `export` (admite Base64URL) |
| `lib/session.lib.js` | `TOKEN_KEY`, `checkToken()` y `renderUser()`, lo que se repetía en cada página |
| `spinner.lib.js` | El tuyo; solo se ha hecho seguro `closeSpinner` |
| `index.js` | `click` → leer inputs → `await validateUser` → **guardar el token** → redirigir |
| `seleccionar_partido.js` | Lista de partidos; `change` → reseña + activar botón; botón → `?partido=` |
| `seleccionar_circunscripcion.js` | Nombre del partido + **ids → `Promise.all`** → lista; botón → `?partido=&circunscripcion=` |
| `visualizar_candidatos.js` | 3 peticiones con `Promise.all`; tabla en el `<tbody>`; 📄 → currículum |
| `endpoints.http` | Las peticiones del examen, apuntando a la API simulada |
| `mock-server/server.js` | API simulada (JWT HS256 real, CORS, `ok`, retardo y errores opcionales) |

## Respuestas supuestas de la API

| Endpoint | Respuesta |
|---|---|
| `POST :3001/api/validate_user` | `{ ok, accessToken }` o `{ ok: false, message }` |
| `GET /api/partidos` | `{ ok, partidos: [{ id, nombreCorto, nombreLargo }] }` |
| `GET /api/partido/{id}` | `{ ok, partido: { id, nombreCorto, nombreLargo, reseña } }` |
| `GET /api/partido/{id}/circunscripciones` | `{ ok, circunscripciones: ['a1b2c3d4', …] }` (**solo ids**) |
| `GET /api/circunscripcion/{id}` | `{ ok, circunscripcion: { id, nombre, escaños } }` |
| `GET /api/partido/{id}/circunscripcion/{id}/candidatos` | `{ ok, candidatos: [{ id, orden, nombre, apellidos, curriculum }] }` |

Si en el servidor real alguna propiedad se llamaba distinto, solo cambia el `return data.xxx` del
servicio y el nombre del campo en la vista.

## Correcciones respecto al examen entregado

1. **`await`** en todas las llamadas a los servicios, dentro de `async function setup()`.
2. El login **guarda el token** en `localStorage` y valida **al pulsar el botón**, no al cargar la
   página.
3. `return data.accessToken` (antes `accesToken`).
4. Cada servicio devuelve la **propiedad** con los datos, no el `data` entero.
5. URLs corregidas: `circunscripcion/{id}` y `…/circunscripcion/{id}/candidatos`, en singular.
6. Las opciones de la lista llevan el **id** como `value` (`nOption.value = partido.id`).
7. El `select` usa `change`, y el botón se registra **una sola vez** (sin *listeners* anidados).
8. Los ids viajan por la URL y se leen con `params.get('partido')` / `params.get('circunscripcion')`.
9. Las circunscripciones (ids) se piden con `Promise.all`; también las peticiones independientes de
   candidatos.
10. Los candidatos se pintan como **filas del `<tbody>`**, no dentro de los `<th>`.
11. Sin token, sin parámetros o sin selección: aviso y `return`, para que no siga ejecutándose.
12. Ninguna variable se llama igual que una función importada.
