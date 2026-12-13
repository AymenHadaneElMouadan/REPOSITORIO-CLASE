// Lo que se repetía al principio de cada página del examen, escrito una sola vez.
import { decodeToken } from './decode_token.js';

export const TOKEN_KEY = 'token_partidos';


/**
 * Devuelve el token si existe, se puede decodificar y no ha caducado.
 * Si no, avisa, lo borra y reenvía a index.html. En ese caso devuelve undefined.
 * @returns {string|undefined}
 */
export function checkToken() {
    const token = window.localStorage.getItem(TOKEN_KEY);

    if (!token) {
        alert('No se ha autenticado el usuario de manera correcta. Será enviado a la página de inicio.');
        window.location = './index.html';
        return;
    }

    try {
        const { exp } = decodeToken(token);
        if (exp * 1000 < Date.now()) {
            throw new Error('Token caducado');
        }
    } catch (error) {
        window.localStorage.removeItem(TOKEN_KEY);
        alert('La sesión no es válida o ha caducado. Será enviado a la página de inicio.');
        window.location = './index.html';
        return;
    }

    return token;
}


/**
 * Muestra el nombre completo del usuario (sacado del token) en #tSpanUsuario.
 * @param {string} token
 */
export function renderUser(token) {
    const { firstname: nombre, lastname: apellido } = decodeToken(token);
    document.querySelector('#tSpanUsuario').textContent = `${nombre} ${apellido}`;
}
