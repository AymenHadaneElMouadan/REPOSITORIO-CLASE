import { AuthService } from './services/AuthService.js';
import { TOKEN_KEY } from './lib/session.lib.js';
import { openSpinner, closeSpinner } from './spinner.lib.js';

setup();

function setup() {
    // Al volver a la pantalla de inicio se cierra la sesión anterior
    window.localStorage.removeItem(TOKEN_KEY);

    // El botón es <input type="button">: se gestiona con click (no hay submit)
    document.querySelector('#tButLogin').addEventListener('click', loginHandler);
}


async function loginHandler() {
    // Los valores se leen AL PULSAR, no al cargar la página
    const username = document.querySelector('#tUser').value.trim();
    const password = document.querySelector('#tPass').value;

    if (!username || !password) {
        alert('Introduzca el usuario y la contraseña.');
        return;
    }

    try {
        openSpinner();
        const token = await (new AuthService()).validateUser(username, password);   // ← await
        window.localStorage.setItem(TOKEN_KEY, token);                               // ← guardar el token
        window.location = './seleccionar_partido.html';
    } catch (error) {
        alert('No se ha podido autenticar el usuario:\n' + error.message);
    } finally {
        closeSpinner();
    }
}
