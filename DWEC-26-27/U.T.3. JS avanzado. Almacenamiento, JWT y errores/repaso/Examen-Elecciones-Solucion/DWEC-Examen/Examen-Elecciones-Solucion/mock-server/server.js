// API simulada del examen "Elecciones 2026" (sin dependencias: solo Node.js >= 18).
//
//   node mock-server/server.js
//
// Levanta dos servidores, como los contenedores del profesor:
//   - http://127.0.0.1:3001  → autenticación (POST /api/validate_user)
//   - http://127.0.0.1:3002  → datos (partidos, circunscripciones, candidatos)
//
// Todas las respuestas llevan { ok: true/false, ... } y tardan DELAY ms.
// Variables opcionales: DELAY=1000 (ms) y FAIL_RATE=0 (0..1, probabilidad de error 500 simulado).

import http from 'node:http';
import crypto from 'node:crypto';

const DELAY = parseInt(process.env.DELAY ?? '1000');
const FAIL_RATE = parseFloat(process.env.FAIL_RATE ?? '0');
const SECRET = 'clave-secreta-del-examen';
const TOKEN_MINUTES = 240;


/* ============================================================
 * Datos (ficticios)
 * ============================================================ */

const USERS = [
    { username: 'aymen.hadane', password: 'ah', firstname: 'Aymen', lastname: 'Hadane el Mouadan' },
    { username: 'ana.garcia', password: 'ag', firstname: 'Ana', lastname: 'Garcia Lopez' },
];

const PARTIDOS = [
    { id: '6482d9c8', nombreCorto: 'PVC', nombreLargo: 'Partido Verde Ciudadano', reseña: 'Partido ecologista centrado en la transición energética, el transporte público y la protección de los espacios naturales.' },
    { id: 'b6c2cc2e', nombreCorto: 'UPR', nombreLargo: 'Unión por el Progreso Rural', reseña: 'Formación que defiende los intereses de los municipios pequeños: servicios públicos, conectividad y lucha contra la despoblación.' },
    { id: '1f3a9e77', nombreCorto: 'MCD', nombreLargo: 'Movimiento Ciudadano Digital', reseña: 'Partido centrado en la administración electrónica, la transparencia y la participación ciudadana a través de internet.' },
    { id: 'c90d4b12', nombreCorto: 'ASI', nombreLargo: 'Alianza Social Independiente', reseña: 'Agrupación de candidaturas independientes con un programa basado en vivienda, empleo juvenil y sanidad.' },
    { id: '7e55a0f3', nombreCorto: 'PLE', nombreLargo: 'Partido por la Educación', reseña: 'Partido con un único eje programático: más inversión en educación pública, becas y formación profesional.' },
];

const CIRCUNSCRIPCIONES = [
    { id: 'a1b2c3d4', nombre: 'Madrid', escaños: 37 },
    { id: 'e5f6a7b8', nombre: 'Barcelona', escaños: 32 },
    { id: 'c9d0e1f2', nombre: 'Valencia', escaños: 16 },
    { id: 'a3b4c5d6', nombre: 'Sevilla', escaños: 12 },
    { id: 'e7f8a9b0', nombre: 'Toledo', escaños: 6 },
    { id: 'c1d2e3f4', nombre: 'Soria', escaños: 2 },
    { id: 'a5b6c7d8', nombre: 'Asturias', escaños: 7 },
];

// En qué circunscripciones se presenta cada partido (por id)
const PRESENTACIONES = {
    '6482d9c8': ['a1b2c3d4', 'e5f6a7b8', 'c9d0e1f2', 'a5b6c7d8'],
    'b6c2cc2e': ['e7f8a9b0', 'c1d2e3f4', 'a5b6c7d8', 'a3b4c5d6'],
    '1f3a9e77': ['a1b2c3d4', 'e5f6a7b8'],
    'c90d4b12': ['a1b2c3d4', 'c9d0e1f2', 'a3b4c5d6', 'e7f8a9b0', 'c1d2e3f4'],
    '7e55a0f3': ['a1b2c3d4', 'e5f6a7b8', 'c9d0e1f2', 'a3b4c5d6', 'e7f8a9b0', 'c1d2e3f4', 'a5b6c7d8'],
};

// Candidatos generados de forma determinista para cada partido + circunscripción
const NOMBRES = ['Lucía', 'Javier', 'Marta', 'Pablo', 'Elena', 'Sergio', 'Carmen', 'Diego', 'Nuria', 'Andrés'];
const APELLIDOS = ['Martín Ruiz', 'Gómez Sanz', 'Navarro Gil', 'Torres Vega', 'Romero Díaz', 'Molina Cano', 'Ortega Ramos', 'Delgado Peña'];
const PROFESIONES = ['profesora de secundaria', 'ingeniero agrónomo', 'médica de familia', 'abogado laboralista', 'enfermera', 'economista', 'periodista', 'técnico de software'];

function candidatosDe(partidoId, circunscripcionId) {
    const semilla = [...(partidoId + circunscripcionId)].reduce((acc, c) => acc + c.charCodeAt(0), 0);
    const cantidad = 3 + (semilla % 4);   // entre 3 y 6
    const candidatos = [];
    for (let i = 0; i < cantidad; i++) {
        const n = (semilla + i * 7) % NOMBRES.length;
        const a = (semilla + i * 3) % APELLIDOS.length;
        const p = (semilla + i * 5) % PROFESIONES.length;
        candidatos.push({
            id: `${partidoId.slice(0, 4)}${circunscripcionId.slice(0, 4)}${i}`,
            orden: i + 1,
            nombre: NOMBRES[n],
            apellidos: APELLIDOS[a],
            curriculum: `${NOMBRES[n]} ${APELLIDOS[a]} es ${PROFESIONES[p]} con ${8 + (semilla + i) % 20} años de experiencia. ` +
                `Ocupa el puesto ${i + 1} de la lista. Ha participado en asociaciones vecinales y proyectos locales.`,
        });
    }
    return candidatos;
}


/* ============================================================
 * JWT (HS256) con crypto de Node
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

function send(res, status, data) {
    setTimeout(() => {
        res.writeHead(status, {
            'Content-Type': 'application/json; charset=utf-8',
            'Access-Control-Allow-Origin': '*',
            'Access-Control-Allow-Headers': 'Authorization, Content-Type, Accept',
            'Access-Control-Allow-Methods': 'GET, POST, OPTIONS',
        });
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
                    // application/x-www-form-urlencoded (como en el endpoints.http del examen)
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
        res.writeHead(204, {
            'Access-Control-Allow-Origin': '*',
            'Access-Control-Allow-Headers': 'Authorization, Content-Type, Accept',
            'Access-Control-Allow-Methods': 'GET, POST, OPTIONS',
        });
        res.end();
        return true;
    }
    return false;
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

http.createServer((req, res) => {
    if (preflight(req, res)) return;

    if (req.method !== 'GET') {
        return send(res, 405, { ok: false, message: 'Método no permitido' });
    }

    // Token obligatorio
    const auth = req.headers['authorization'] ?? '';
    const user = verifyToken(auth.replace(/^Bearer\s+/i, ''));
    if (!user) {
        return send(res, 401, { ok: false, message: 'Token ausente, no válido o caducado' });
    }

    // Fallos aleatorios simulados (como avisa el enunciado de Playmobil)
    if (Math.random() < FAIL_RATE) {
        return send(res, 500, { ok: false, message: 'Error interno simulado' });
    }

    const path = req.url.split('?')[0];
    let m;

    // GET /api/partidos
    if (path === '/api/partidos') {
        const partidos = PARTIDOS.map(({ id, nombreCorto, nombreLargo }) => ({ id, nombreCorto, nombreLargo }));
        return send(res, 200, { ok: true, partidos });
    }

    // GET /api/partido/:id/circunscripcion/:cid/candidatos
    if ((m = path.match(/^\/api\/partido\/([^/]+)\/circunscripcion\/([^/]+)\/candidatos$/))) {
        const [, partidoId, circId] = m;
        if (!PRESENTACIONES[partidoId]?.includes(circId)) {
            return send(res, 404, { ok: false, message: 'El partido no se presenta en esa circunscripción' });
        }
        return send(res, 200, { ok: true, candidatos: candidatosDe(partidoId, circId) });
    }

    // GET /api/partido/:id/circunscripciones  → SOLO los ids (como las cajas de Playmobil)
    if ((m = path.match(/^\/api\/partido\/([^/]+)\/circunscripciones$/))) {
        const ids = PRESENTACIONES[m[1]];
        if (!ids) {
            return send(res, 404, { ok: false, message: `No existe el partido ${m[1]}` });
        }
        return send(res, 200, { ok: true, circunscripciones: ids });
    }

    // GET /api/partido/:id
    if ((m = path.match(/^\/api\/partido\/([^/]+)$/))) {
        const partido = PARTIDOS.find(p => p.id === m[1]);
        if (!partido) {
            return send(res, 404, { ok: false, message: `No existe el partido ${m[1]}` });
        }
        return send(res, 200, { ok: true, partido });
    }

    // GET /api/circunscripcion/:id
    if ((m = path.match(/^\/api\/circunscripcion\/([^/]+)$/))) {
        const circunscripcion = CIRCUNSCRIPCIONES.find(c => c.id === m[1]);
        if (!circunscripcion) {
            return send(res, 404, { ok: false, message: `No existe la circunscripción ${m[1]}` });
        }
        return send(res, 200, { ok: true, circunscripcion });
    }

    send(res, 404, { ok: false, message: `Ruta no encontrada: ${path}` });
}).listen(3002, '127.0.0.1', () => console.log('Datos en http://127.0.0.1:3002'));
