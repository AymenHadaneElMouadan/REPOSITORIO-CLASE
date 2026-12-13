import { PartidosService } from './services/PartidosService.js';
import { checkToken, renderUser } from './lib/session.lib.js';
import { openSpinner, closeSpinner } from './spinner.lib.js';

await setup();

async function setup() {
    const token = checkToken();
    if (!token) {
        return;   // checkToken ya ha redirigido
    }

    renderUser(token);

    // Listeners registrados UNA sola vez
    document.querySelector('#tSelPartidos').addEventListener('change', partidoSelectedHandler);
    document.querySelector('#tButCircun').addEventListener('click', gotoCircunscripcionesHandler);

    try {
        openSpinner();
        const partidos = await (new PartidosService()).retrievePartidos(token);   // ← token, no TOKEN_KEY; con await
        renderPartidos(partidos);
    } catch (error) {
        alert('No se han podido recuperar los partidos:\n' + error.message + '\nPor favor, refresque la página.');
    } finally {
        closeSpinner();
    }
}


function renderPartidos(partidos) {
    const nSelPartidos = document.querySelector('#tSelPartidos');
    nSelPartidos.innerHTML = '';

    for (const partido of partidos) {
        const nOption = nSelPartidos.appendChild(document.createElement('option'));
        nOption.value = partido.id;                                          // ← el id, para pedir el detalle
        nOption.textContent = `${partido.nombreLargo} (${partido.nombreCorto})`;
    }
}


async function partidoSelectedHandler(e) {
    const partidoId = e.currentTarget.value;   // valor de la opción seleccionada
    if (!partidoId) {
        return;
    }

    const token = checkToken();
    if (!token) {
        return;
    }

    const nButCircun = document.querySelector('#tButCircun');

    try {
        openSpinner();
        const partido = await (new PartidosService()).retrievePartidoById(token, partidoId);
        document.querySelector('#tResenaPartido').textContent = partido.reseña;

        // Se guarda el partido elegido EN el botón y se activa
        nButCircun.dataset.partido = partido.id;
        nButCircun.disabled = false;
    } catch (error) {
        nButCircun.disabled = true;
        alert('No se ha podido recuperar el partido:\n' + error.message);
    } finally {
        closeSpinner();
    }
}


function gotoCircunscripcionesHandler(e) {
    const partidoId = e.currentTarget.dataset.partido;
    window.location = `./seleccionar_circunscripcion.html?partido=${partidoId}`;
}
