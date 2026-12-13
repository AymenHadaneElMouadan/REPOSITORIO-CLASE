// API simulada «Red de Bibliotecas Municipales» (sin dependencias: Node.js >= 18).
//
//   node mock-server/server.js
//
//   - http://127.0.0.1:3001  → autenticación   (POST /api/validate_user)
//   - http://127.0.0.1:3002  → datos           (bibliotecas, libros, ejemplares, reservas, portadas)
//
// Todas las respuestas JSON llevan { ok: true/false, ... } y tardan DELAY ms.
// Variables opcionales: DELAY=1000 (ms) y FAIL_RATE=0 (0..1, probabilidad de error 500 simulado).
// Las reservas se guardan en memoria: se pierden al parar el servidor.

import http from 'node:http';
import crypto from 'node:crypto';

const DELAY = parseInt(process.env.DELAY ?? '1000');
const FAIL_RATE = parseFloat(process.env.FAIL_RATE ?? '0');
const SECRET = 'clave-secreta-de-la-practica';
const TOKEN_MINUTES = 240;


/* ============================================================
 * Datos (ficticios)
 * ============================================================ */

const USERS = [
    { username: 'marta.lopez', password: 'ml', firstname: 'Marta', lastname: 'Lopez Serrano', carnet: 'C-1001' },
    { username: 'juan.perez', password: 'jp', firstname: 'Juan', lastname: 'Perez Molina', carnet: 'C-1002' },
];

const BIBLIOTECAS = [
    { id: 'b1a2c3d4', nombre: 'Biblioteca Central', barrio: 'Centro', direccion: 'Plaza Mayor, 1', horario: 'L-V 9:00-21:00 · S 10:00-14:00', telefono: '925 000 101' },
    { id: 'b5e6f7a8', nombre: 'Biblioteca Río Tajo', barrio: 'Ribera', direccion: 'Paseo del Río, 22', horario: 'L-V 10:00-20:00', telefono: '925 000 102' },
    { id: 'b9c0d1e2', nombre: 'Biblioteca Los Pinos', barrio: 'Los Pinos', direccion: 'Calle Pino, 8', horario: 'L-V 16:00-21:00 · S 10:00-13:00', telefono: '925 000 103' },
    { id: 'b3f4a5b6', nombre: 'Biblioteca Infantil Arcoíris', barrio: 'Norte', direccion: 'Avenida de la Paz, 45', horario: 'L-V 17:00-20:00', telefono: '925 000 104' },
];

const LIBROS = [
    { id: 'L001', titulo: 'El jardín de los relojes', autor: 'Clara Medina', genero: 'Novela', anio: 2019, paginas: 342, sinopsis: 'Una relojera hereda un jardín en el que el tiempo avanza a distinta velocidad en cada parterre.' },
    { id: 'L002', titulo: 'Atlas del cielo nocturno', autor: 'Hugo Ferrer', genero: 'Divulgación', anio: 2021, paginas: 210, sinopsis: 'Guía ilustrada para reconocer constelaciones y planetas a simple vista.' },
    { id: 'L003', titulo: 'La última estación', autor: 'Irene Campos', genero: 'Novela', anio: 2015, paginas: 418, sinopsis: 'Tres desconocidos coinciden en un tren nocturno que nunca llega a su destino.' },
    { id: 'L004', titulo: 'Cocina de aprovechamiento', autor: 'Pedro Lara', genero: 'Cocina', anio: 2020, paginas: 176, sinopsis: 'Recetas sencillas para no tirar comida y cocinar con lo que hay en la nevera.' },
    { id: 'L005', titulo: 'El misterio del faro', autor: 'Sofía Nieto', genero: 'Infantil', anio: 2018, paginas: 96, sinopsis: 'Dos hermanos investigan por qué la luz del faro se apaga cada jueves.' },
    { id: 'L006', titulo: 'Programar sin miedo', autor: 'Luis Arroyo', genero: 'Divulgación', anio: 2023, paginas: 288, sinopsis: 'Introducción amable a la programación con ejemplos en JavaScript.' },
    { id: 'L007', titulo: 'Sombras en la niebla', autor: 'Irene Campos', genero: 'Misterio', anio: 2022, paginas: 365, sinopsis: 'Una inspectora vuelve a su pueblo natal para resolver una desaparición de hace veinte años.' },
    { id: 'L008', titulo: 'El dragón que no sabía volar', autor: 'Sofía Nieto', genero: 'Infantil', anio: 2021, paginas: 64, sinopsis: 'Un pequeño dragón descubre que hay muchas formas de llegar alto.' },
    { id: 'L009', titulo: 'Historia de la ciudad', autor: 'Ana Robles', genero: 'Historia', anio: 2017, paginas: 512, sinopsis: 'Recorrido por dos mil años de historia urbana, desde el primer asentamiento hasta hoy.' },
    { id: 'L010', titulo: 'Panes del mundo', autor: 'Pedro Lara', genero: 'Cocina', anio: 2022, paginas: 220, sinopsis: 'Masas, fermentos y técnicas de panadería de cinco continentes.' },
    { id: 'L011', titulo: 'El código del capitán', autor: 'Hugo Ferrer', genero: 'Misterio', anio: 2016, paginas: 298, sinopsis: 'Un mensaje cifrado en un cuaderno de bitácora lleva a una búsqueda por la costa.' },
    { id: 'L012', titulo: 'Cartas a una joven poeta', autor: 'Clara Medina', genero: 'Poesía', anio: 2014, paginas: 120, sinopsis: 'Correspondencia ficticia sobre la escritura, la duda y la constancia.' },
];

// Qué libros tiene cada biblioteca
const CATALOGOS = {
    'b1a2c3d4': ['L001', 'L002', 'L003', 'L004', 'L006', 'L007', 'L009', 'L010', 'L011', 'L012'],
    'b5e6f7a8': ['L001', 'L003', 'L004', 'L007', 'L010', 'L011'],
    'b9c0d1e2': ['L002', 'L005', 'L006', 'L008', 'L009', 'L012'],
    'b3f4a5b6': ['L005', 'L008', 'L002'],
};

// Ejemplares físicos: se generan de forma determinista y su estado cambia al reservar
const EJEMPLARES = [];
for (const [bibliotecaId, libros] of Object.entries(CATALOGOS)) {
    libros.forEach((libroId, i) => {
        const cantidad = 1 + ((bibliotecaId.charCodeAt(1) + i) % 3);   // 1..3
        for (let n = 1; n <= cantidad; n++) {
            const prestado = (i + n) % 3 === 0;
            EJEMPLARES.push({
                codigo: `${bibliotecaId.slice(0, 3).toUpperCase()}-${libroId}-${n}`,
                bibliotecaId,
                libroId,
                planta: n % 2 === 0 ? 'Planta 1' : 'Planta baja',
                estado: prestado ? 'prestado' : 'disponible',
                devolucion: prestado ? new Date(Date.now() + (n + i) * 86400000).toISOString().slice(0, 10) : null,
            });
        }
    });
}

const RESERVAS = [];   // { id, username, ejemplar, libroId, bibliotecaId, fecha, recogerAntesDe }


/* ============================================================
 * JWT (HS256)
 * ============================================================ */

const base64url = text => Buffer.from(text).toString('base64url');

function signToken(payload) {
    const header = base64url(JSON.stringify({ alg: 'HS256', typ: 'JWT' }));
    const body = base64url(JSON.stringify(payload));
    const signature = crypto.createHmac('sha256', SECRET).update(`${header}.${body}`).digest('base64url');
    return `${header}.${body}.${signature}`;
}

function verifyToken(token) {
    const [header, body, signature] = (token ?? '').split('.');
    if (!header || !body || !signature) return null;
    const expected = crypto.createHmac('sha256', SECRET).update(`${header}.${body}`).digest('base64url');
    if (expected !== signature) return null;
    const payload = JSON.parse(Buffer.from(body, 'base64url').toString());
    if (payload.exp * 1000 < Date.now()) return null;
    return payload;
}


/* ============================================================
 * Utilidades HTTP
 * ============================================================ */

const CORS = {
    'Access-Control-Allow-Origin': '*',
    'Access-Control-Allow-Headers': 'Authorization, Content-Type, Accept',
    'Access-Control-Allow-Methods': 'GET, POST, OPTIONS',
};

function send(res, status, data) {
    setTimeout(() => {
        res.writeHead(status, { 'Content-Type': 'application/json; charset=utf-8', ...CORS });
        res.end(JSON.stringify(data));
    }, DELAY);
}

function readBody(req) {
    return new Promise(resolve => {
        let raw = '';
        req.on('data', chunk => raw += chunk);
        req.on('end', () => {
            const type = req.headers['content-type'] ?? '';
            try {
                if (type.includes('application/json')) {
                    resolve(JSON.parse(raw || '{}'));
                } else {
                    resolve(Object.fromEntries(new URLSearchParams(raw.replace(/\r?\n/g, ''))));
                }
            } catch {
                resolve({});
            }
        });
    });
}

function preflight(req, res) {
    if (req.method === 'OPTIONS') {
        res.writeHead(204, CORS);
        res.end();
        return true;
    }
    return false;
}

// Portada SVG generada a partir del libro (como las imágenes /assets/ de Playmobil)
const COLORES = ['#8e44ad', '#2980b9', '#16a085', '#d35400', '#c0392b', '#2c3e50', '#27ae60', '#7f8c8d'];
function portadaSvg(libro) {
    const color = COLORES[parseInt(libro.id.slice(1)) % COLORES.length];
    const escape = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;');
    const palabras = libro.titulo.split(' ');
    const lineas = [];
    let actual = '';
    for (const p of palabras) {
        if ((actual + ' ' + p).trim().length > 14) { lineas.push(actual.trim()); actual = p; }
        else actual += ' ' + p;
    }
    lineas.push(actual.trim());
    const textos = lineas.map((l, i) => `<text x="100" y="${90 + i * 26}" font-size="20" text-anchor="middle" fill="white" font-family="Georgia, serif">${escape(l)}</text>`).join('');
    return `<svg xmlns="http://www.w3.org/2000/svg" width="200" height="300" viewBox="0 0 200 300">
<rect width="200" height="300" fill="${color}"/><rect x="10" y="10" width="180" height="280" fill="none" stroke="white" stroke-width="2"/>
${textos}<text x="100" y="260" font-size="14" text-anchor="middle" fill="white" font-family="Arial">${escape(libro.autor)}</text></svg>`;
}


/* ============================================================
 * Servidor de autenticación (3001)
 * ============================================================ */

http.createServer(async (req, res) => {
    if (preflight(req, res)) return;

    if (req.method === 'POST' && req.url.split('?')[0] === '/api/validate_user') {
        const { username, password } = await readBody(req);
        const user = USERS.find(u => u.username === username && u.password === password);

        if (!user) {
            return send(res, 200, { ok: false, message: 'Usuario o contraseña incorrectos' });
        }

        const now = Math.floor(Date.now() / 1000);
        const accessToken = signToken({
            username: user.username,
            firstname: user.firstname,
            lastname: user.lastname,
            carnet: user.carnet,
            iat: now,
            exp: now + TOKEN_MINUTES * 60,
        });
        return send(res, 200, { ok: true, accessToken });
    }

    send(res, 404, { ok: false, message: `Ruta no encontrada: ${req.method} ${req.url}` });
}).listen(3001, '127.0.0.1', () => console.log('Autenticación en http://127.0.0.1:3001'));


/* ============================================================
 * Servidor de datos (3002)
 * ============================================================ */

http.createServer(async (req, res) => {
    if (preflight(req, res)) return;

    const path = req.url.split('?')[0];
    let m;

    // Portadas públicas (sin token): GET /assets/portada-L001.svg
    if (req.method === 'GET' && (m = path.match(/^\/assets\/portada-(L\d{3})\.svg$/))) {
        const libro = LIBROS.find(l => l.id === m[1]);
        if (!libro) { res.writeHead(404, CORS); return res.end(); }
        res.writeHead(200, { 'Content-Type': 'image/svg+xml; charset=utf-8', ...CORS });
        return res.end(portadaSvg(libro));
    }

    // A partir de aquí, token obligatorio
    const auth = req.headers['authorization'] ?? '';
    const user = verifyToken(auth.replace(/^Bearer\s+/i, ''));
    if (!user) {
        return send(res, 401, { ok: false, message: 'Token ausente, no válido o caducado' });
    }

    if (Math.random() < FAIL_RATE) {
        return send(res, 500, { ok: false, message: 'Error interno simulado' });
    }

    if (req.method === 'GET') {
        // GET /api/bibliotecas
        if (path === '/api/bibliotecas') {
            const bibliotecas = BIBLIOTECAS.map(({ id, nombre, barrio }) => ({ id, nombre, barrio }));
            return send(res, 200, { ok: true, bibliotecas });
        }

        // GET /api/biblioteca/:id/libro/:lid/ejemplares
        if ((m = path.match(/^\/api\/biblioteca\/([^/]+)\/libro\/([^/]+)\/ejemplares$/))) {
            const [, bibliotecaId, libroId] = m;
            if (!CATALOGOS[bibliotecaId]?.includes(libroId)) {
                return send(res, 404, { ok: false, message: 'Esa biblioteca no tiene ese libro' });
            }
            const ejemplares = EJEMPLARES
                .filter(e => e.bibliotecaId === bibliotecaId && e.libroId === libroId)
                .map(({ codigo, planta, estado, devolucion }) => ({ codigo, planta, estado, devolucion }));
            return send(res, 200, { ok: true, ejemplares });
        }

        // GET /api/biblioteca/:id/libros  → SOLO ids
        if ((m = path.match(/^\/api\/biblioteca\/([^/]+)\/libros$/))) {
            const libros = CATALOGOS[m[1]];
            if (!libros) return send(res, 404, { ok: false, message: `No existe la biblioteca ${m[1]}` });
            return send(res, 200, { ok: true, libros });
        }

        // GET /api/biblioteca/:id
        if ((m = path.match(/^\/api\/biblioteca\/([^/]+)$/))) {
            const biblioteca = BIBLIOTECAS.find(b => b.id === m[1]);
            if (!biblioteca) return send(res, 404, { ok: false, message: `No existe la biblioteca ${m[1]}` });
            return send(res, 200, { ok: true, biblioteca });
        }

        // GET /api/libro/:id
        if ((m = path.match(/^\/api\/libro\/([^/]+)$/))) {
            const libro = LIBROS.find(l => l.id === m[1]);
            if (!libro) return send(res, 404, { ok: false, message: `No existe el libro ${m[1]}` });
            return send(res, 200, { ok: true, libro: { ...libro, portada: `portada-${libro.id}.svg` } });
        }

        // GET /api/reservas  → reservas del usuario del token
        if (path === '/api/reservas') {
            const reservas = RESERVAS
                .filter(r => r.username === user.username)
                .map(({ username, ...resto }) => resto);
            return send(res, 200, { ok: true, reservas });
        }
    }

    // POST /api/reserva   body: { ejemplar: 'B1A-L001-1' }
    if (req.method === 'POST' && path === '/api/reserva') {
        const { ejemplar: codigo } = await readBody(req);
        const ejemplar = EJEMPLARES.find(e => e.codigo === codigo);

        if (!ejemplar) {
            return send(res, 404, { ok: false, message: `No existe el ejemplar ${codigo}` });
        }
        if (ejemplar.estado !== 'disponible') {
            return send(res, 200, { ok: false, message: `El ejemplar ${codigo} no está disponible (${ejemplar.estado})` });
        }
        if (RESERVAS.filter(r => r.username === user.username).length >= 3) {
            return send(res, 200, { ok: false, message: 'No se pueden tener más de 3 reservas a la vez' });
        }

        ejemplar.estado = 'reservado';
        const hoy = new Date();
        const reserva = {
            id: crypto.randomUUID().slice(0, 8),
            username: user.username,
            ejemplar: ejemplar.codigo,
            libroId: ejemplar.libroId,
            bibliotecaId: ejemplar.bibliotecaId,
            fecha: hoy.toISOString().slice(0, 10),
            recogerAntesDe: new Date(hoy.getTime() + 3 * 86400000).toISOString().slice(0, 10),
        };
        RESERVAS.push(reserva);
        const { username, ...publica } = reserva;
        return send(res, 200, { ok: true, reserva: publica });
    }

    send(res, 404, { ok: false, message: `Ruta no encontrada: ${req.method} ${path}` });
}).listen(3002, '127.0.0.1', () => console.log('Datos en http://127.0.0.1:3002'));
