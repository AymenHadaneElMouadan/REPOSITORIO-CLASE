-- TODO 01. Crear las tablas categorias, ubicaciones y equipos según el enunciado.
BEGIN;
SET LOCAL client_encoding = 'UTF8';
CREATE TABLE IF NOT EXISTS categorias (
    codigo TEXT PRIMARY KEY,
    nombre TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS ubicaciones (
    id integer PRIMARY KEY CHECK (id > 0),
    nombre TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS equipos (
    codigo INTEGER PRIMARY KEY CHECK (codigo > 0),
    nombre TEXT NOT NULL,
    categoria_codigo TEXT REFERENCES categorias(codigo),
    ubicacion_id INTEGER REFERENCES ubicaciones(id),
    observaciones TEXT
);
COMMIT;
-- TODO 02. Insertar las categorías, las ubicaciones y los equipos indicados en el enunciado.

INSERT INTO categorias (codigo, nombre)
    VALUES ('aud', 'Audio'), ('pry', 'Proyección'), ('infr', 'Informática');


INSERT INTO ubicaciones (id, nombre)
    VALUES (1, 'Armario A1'), (2, 'Aula 2.4');


INSERT INTO equipos (codigo, nombre, categoria_codigo, ubicacion_id, observaciones)
    VALUES  (7, 'Altavoz portátil', 'aud', 1, 'Revisar el cable de carga'),
            (12, 'Microfono de Mano', 'aud', 1, 'Cambiar las pilas de repuesto'),
            (21, 'Proyector del aula', 'pry', 2, 'Limpiar el filtro');




