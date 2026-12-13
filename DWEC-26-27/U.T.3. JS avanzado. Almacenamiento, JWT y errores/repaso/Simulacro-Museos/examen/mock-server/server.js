// Servidor de prueba del simulacro «Museos 2027» (sin dependencias: Node.js >= 18).
//
//   node mock-server/server.js
//
//   - http://127.0.0.1:3001  → autenticación
//   - http://127.0.0.1:3002  → datos
//
// Todas las respuestas llevan { ok: true/false, ... } y tardan DELAY ms (1000 por defecto).
// FAIL_RATE=0.3 hace que el 30 % de las peticiones de datos fallen (error 500).

import http from 'node:http';
import crypto from 'node:crypto';

const DELAY = parseInt(process.env.DELAY ?? '1000');
const FAIL_RATE = parseFloat(process.env.FAIL_RATE ?? '0');
const SECRET = 'clave-secreta-del-simulacro';
const TOKEN_MINUTES = 240;


/* ============================ Datos (ficticios) ============================ */

const USERS = [
    { username: 'lucia.ramos', password: 'lr', firstname: 'Lucia', lastname: 'Ramos Vidal' },
    { username: 'pablo.serrano', password: 'ps', firstname: 'Pablo', lastname: 'Serrano Gil' },
];

const MUSEOS = [
    { id: '4f2a9c10', nombreCorto: 'MAC', nombreLargo: 'Museo de Arte Contemporáneo', descripcion: 'Colección de pintura, escultura e instalaciones desde 1960 hasta la actualidad, con especial atención a artistas locales.' },
    { id: 'a83d51e7', nombreCorto: 'MCN', nombreLargo: 'Museo de Ciencias Naturales', descripcion: 'Fósiles, minerales y ejemplares naturalizados de la fauna de la península, con un gran esqueleto de ballena en el vestíbulo.' },
    { id: '19be7f42', nombreCorto: 'MHC', nombreLargo: 'Museo de Historia de la Ciudad', descripcion: 'Recorrido por la historia urbana desde los primeros asentamientos, con maquetas, mapas antiguos y objetos cotidianos.' },
    { id: 'c6e0a2d8', nombreCorto: 'MTI', nombreLargo: 'Museo del Traje y la Indumentaria', descripcion: 'Vestidos, tejidos y complementos de los últimos tres siglos, y talleres de restauración textil abiertos al público.' },
    { id: '7d14b3f9', nombreCorto: 'MCT', nombreLargo: 'Museo de la Ciencia y la Técnica', descripcion: 'Museo interactivo con máquinas históricas, experimentos para tocar y una sala dedicada a la informática.' },
];

const SALAS = [
    { id: 's01a', nombre: 'Sala Picasso', planta: 'Planta baja' },
    { id: 's02b', nombre: 'Sala de los Fósiles', planta: 'Planta 1' },
    { id: 's03c', nombre: 'Sala Medieval', planta: 'Planta 1' },
    { id: 's04d', nombre: 'Sala de Telares', planta: 'Planta 2' },
    { id: 's05e', nombre: 'Sala de Máquinas', planta: 'Sótano' },
    { id: 's06f', nombre: 'Sala de Escultura', planta: 'Planta 2' },
    { id: 's07a', nombre: 'Sala de Minerales', planta: 'Planta baja' },
    { id: 's08b', nombre: 'Sala de Mapas', planta: 'Planta 2' },
    { id: 's09c', nombre: 'Sala de Informática', planta: 'Planta 1' },
    { id: 's10d', nombre: 'Sala de Exposiciones Temporales', planta: 'Planta baja' },
];

// Salas de cada museo (por id)
const SALAS_DE_MUSEO = {
    '4f2a9c10': ['s01a', 's06f', 's10d'],
    'a83d51e7': ['s02b', 's07a', 's10d'],
    '19be7f42': ['s03c', 's08b', 's10d', 's06f'],
    'c6e0a2d8': ['s04d', 's10d'],
    '7d14b3f9': ['s05e', 's09c', 's07a', 's10d'],
};

// Obras generadas de forma determinista para cada museo + sala
const TITULOS = ['Amanecer en el puerto', 'Composición n.º 7', 'Retrato de una lectora', 'El último tranvía', 'Paisaje con molinos', 'Figura en azul', 'Vasija ceremonial', 'Mapa de la villa', 'Telar de bajo lizo', 'Calculadora mecánica', 'Ammonites gigante', 'Cuarzo rosa'];
const AUTORES = ['Elena Prado', 'Martín Ortiz', 'Anónimo', 'Carmen Vela', 'Tomás Rey', 'Julia Montes', 'Taller local', 'Andrés Lago'];
const TECNICAS = ['óleo sobre lienzo', 'bronce fundido', 'cerámica', 'grabado', 'madera tallada', 'tejido de lana', 'acero y latón', 'pieza natural'];

function obrasDe(museoId, salaId) {
    const semilla = [...(museoId + salaId)].reduce((acc, c) => acc + c.charCodeAt(0), 0);
    const cantidad = 3 + (semilla % 4);   // entre 3 y 6
    const obras = [];
    for (let i = 0; i < cantidad; i++) {
        const t = (semilla + i * 5) % TITULOS.length;
        const a = (semilla + i * 3) % AUTORES.length;
        const tec = (semilla + i * 7) % TECNICAS.length;
        const anio = 1850 + ((semilla * (i + 3)) % 170);
        obras.push({
            id: `${museoId.slice(0, 4)}${salaId}${i}`,
            titulo: TITULOS[t],
            autor: AUTORES[a],
            anio,
            descripcion: `«${TITULOS[t]}» (${anio}), ${TECNICAS[tec]}. Pieza n.º ${i + 1} del recorrido de la sala. ` +
                `Procede de una donación particular y fue restaurada en ${2000 + (semilla + i) % 24}.`,
        });
    }
    return obras;
}


/* ============================ JWT (HS256) ============================ */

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


/* ============================ HTTP ============================ */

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
                if (type.includes('application/json')) resolve(JSON.parse(raw || '{}'));
                else resolve(Object.fromEntries(new URLSearchParams(raw.replace(/\r?\n/g, ''))));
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


/* ============================ Autenticación (3001) ============================ */

http.createServer(async (req, res) => {
    if (preflight(req, res)) return;

    if (req.method === 'POST' && req.url.split('?')[0] === '/api/validate_user') {
        const { username, password } = await readBody(req);
        const user = USERS.find(u => u.username === username && u.password === password);
        if (!user) return send(res, 200, { ok: false, message: 'Usuario o contraseña incorrectos' });

        const now = Math.floor(Date.now() / 1000);
        const accessToken = signToken({
            username: user.username,
            firstname: user.firstname,
            lastname: user.lastname,
            iat: now,
            exp: now + TOKEN_MINUTES * 60,
        });
        return send(res, 200, { ok: true, accessToken });
    }

    send(res, 404, { ok: false, message: `Ruta no encontrada: ${req.method} ${req.url}` });
}).listen(3001, '127.0.0.1', () => console.log('Autenticación en http://127.0.0.1:3001'));


/* ============================ Datos (3002) ============================ */

http.createServer((req, res) => {
    if (preflight(req, res)) return;
    if (req.method !== 'GET') return send(res, 405, { ok: false, message: 'Método no permitido' });

    const auth = req.headers['authorization'] ?? '';
    if (!verifyToken(auth.replace(/^Bearer\s+/i, ''))) {
        return send(res, 401, { ok: false, message: 'Token ausente, no válido o caducado' });
    }
    if (Math.random() < FAIL_RATE) return send(res, 500, { ok: false, message: 'Error interno simulado' });

    const path = req.url.split('?')[0];
    let m;

    if (path === '/api/museos') {
        const museos = MUSEOS.map(({ id, nombreCorto, nombreLargo }) => ({ id, nombreCorto, nombreLargo }));
        return send(res, 200, { ok: true, museos });
    }

    if ((m = path.match(/^\/api\/museo\/([^/]+)\/sala\/([^/]+)\/obras$/))) {
        const [, museoId, salaId] = m;
        if (!SALAS_DE_MUSEO[museoId]?.includes(salaId)) {
            return send(res, 404, { ok: false, message: 'Esa sala no pertenece a ese museo' });
        }
        return send(res, 200, { ok: true, obras: obrasDe(museoId, salaId) });
    }

    if ((m = path.match(/^\/api\/museo\/([^/]+)\/salas$/))) {
        const salas = SALAS_DE_MUSEO[m[1]];
        if (!salas) return send(res, 404, { ok: false, message: `No existe el museo ${m[1]}` });
        return send(res, 200, { ok: true, salas });   // SOLO ids
    }

    if ((m = path.match(/^\/api\/museo\/([^/]+)$/))) {
        const museo = MUSEOS.find(x => x.id === m[1]);
        if (!museo) return send(res, 404, { ok: false, message: `No existe el museo ${m[1]}` });
        return send(res, 200, { ok: true, museo });
    }

    if ((m = path.match(/^\/api\/sala\/([^/]+)$/))) {
        const sala = SALAS.find(x => x.id === m[1]);
        if (!sala) return send(res, 404, { ok: false, message: `No existe la sala ${m[1]}` });
        return send(res, 200, { ok: true, sala });
    }

    send(res, 404, { ok: false, message: `Ruta no encontrada: ${path}` });
}).listen(3002, '127.0.0.1', () => console.log('Datos en http://127.0.0.1:3002'));
