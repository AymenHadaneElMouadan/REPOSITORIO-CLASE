import { PartidosService } from './services/PartidosService.js';
import { checkToken, renderUser } from './lib/session.lib.js';
import { openSpinner, closeSpinner } from './spinner.lib.js';

let partidoId;   // se usa en setup y en el manejador del botón

await setup();

async function setup() {
    const token = checkToken();
    if (!token) {
        return;
    }

    renderUser(token);

    // Partido que llega por la URL: seleccionar_circunscripcion.html?partido=6482d9c8
    const params = new URLSearchParams(window.location.search);
    partidoId = params.get('partido');

    if (!partidoId) {
        alert('No se ha indicado ningún partido. Será enviado a la página de partidos.');
        window.location = './seleccionar_partido.html';
        return;
    }

    document.querySelector('#tButCircunscripcion').addEventListener('click', gotoCandidatosHandler);

    try {
        openSpinner();
        const service = new PartidosService();

        // El nombre del partido y los ids de sus circunscripciones, A LA VEZ
        const [partido, circunscripcionesIds] = await Promise.all([
            service.retrievePartidoById(token, partidoId),
            service.retrieveCircunscripcionesIdsByPartido(token, partidoId),
        ]);

        document.querySelector('#tSpanPartido').textContent = `${partido.nombreLargo} (${partido.nombreCorto})`;

        // El endpoint solo da ids → se pide cada circunscripción, TODAS A LA VEZ (patrón boxes.js)
        const promises = circunscripcionesIds.map(id => service.retrieveCircunscripcionById(token, id));
        const circunscripciones = await Promise.all(promises);

        renderCircunscripciones(circunscripciones);
    } catch (error) {
        alert('No se han podido recuperar las circunscripciones:\n' + error.message + '\nPor favor, refresque la página.');
    } finally {
        closeSpinner();
    }
}


function renderCircunscripciones(circunscripciones) {
    const nSel = document.querySelector('#tSelCircunscripcion');
    nSel.innerHTML = '';

    // Ordenadas por nombre (sobre una copia)
    const ordenadas = [...circunscripciones].sort((c1, c2) => c1.nombre.localeCompare(c2.nombre));

    for (const circunscripcion of ordenadas) {
        const nOption = nSel.appendChild(document.createElement('option'));
        nOption.value = circunscripcion.id;
        nOption.textContent = `${circunscripcion.nombre} (${circunscripcion.escaños} escaños)`;
    }
}


function gotoCandidatosHandler() {
    const circunscripcionId = document.querySelector('#tSelCircunscripcion').value;

    if (!circunscripcionId) {
        alert('Seleccione una circunscripción.');
        return;
    }

    // Se pasan LOS DOS datos a la página siguiente
    window.location = `./visualizar_candidatos.html?partido=${partidoId}&circunscripcion=${circunscripcionId}`;
}
