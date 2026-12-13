# Práctica de repaso: «Red de Bibliotecas Municipales»

Simulacro con el mismo formato y extensión que el examen «Elecciones 2026», algo más difícil.

## Qué se entrega (como en el examen)

- **HTML ya hechos:** `index.html`, `seleccionar_biblioteca.html`, `catalogo.html` y
  `ejemplares.html`. **No se modifican.**
- **JS vacíos (`// TODO`), que tienes que escribir:** las 4 páginas, `lib/decode_token.js`,
  `services/AuthService.js` y `services/BibliotecaService.js`.
- **Material:**
  - `0_trozos_de_codigo_para_examen.txt`;
  - `spinner.lib.js`;
  - `endpoints.http`.
- **Servidor:** `mock-server/server.js`.
- **Enunciado:** `ENUNCIADO.md`. Léelo entero antes de empezar.

## Cómo empezar

1. `node mock-server/server.js` (Node 18 o superior, sin instalar nada).
2. Ejecuta las peticiones de `endpoints.http` con REST Client y **apunta la forma de cada
   respuesta**.
3. Abre `index.html` con Live Server y ve página a página.

Para practicar los errores: `FAIL_RATE=0.3 node mock-server/server.js`. En Windows PowerShell:
`$env:FAIL_RATE=0.3; node mock-server/server.js`.

## Qué es nuevo respecto al examen

| Punto | Dónde |
|---|---|
| Login también con la tecla Enter (`keydown`) | `index.js` |
| Tabla con radios + `data-` en vez de un `<select>` | `seleccionar_biblioteca.js` |
| Recordar la última selección en el almacenamiento | `seleccionar_biblioteca.js` |
| Un desplegable generado a partir de los datos con `Set` + `sort` | `catalogo.js` |
| Filtrar y ordenar en el cliente + media con `reduce` | `catalogo.js` |
| Imágenes servidas por la API (`/assets/`) | `catalogo.js`, `ejemplares.js` |
| **POST con token** (trozo POST + cabecera `Authorization`) | `BibliotecaService.js` |
| Actualizar una fila sin recargar + `confirm` | `ejemplares.js` |
| Pedir datos relacionados sin repetir peticiones (`Set` / `Map`) | `ejemplares.js` |

Cuando termines, pide la solución de referencia para comparar.
