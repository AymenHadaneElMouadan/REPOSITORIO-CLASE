import { PartidosService } from './services/PartidosService.js';
import { checkToken, renderUser } from './lib/session.lib.js';
import { openSpinner, closeSpinner } from './spinner.lib.js';

let candidatos = [];   // para buscar el currículum al pulsar 📄 sin volver a pedirlo

await setup();

async function setup() {
    const token = checkToken();
    if (!token) {
        return;
    }

    renderUser(token);

    // visualizar_candidatos.html?partido=6482d9c8&circunscripcion=a1b2c3d4
    const params = new URLSearchParams(window.location.search);
    const partidoId = params.get('partido');
    const circunscripcionId = params.get('circunscripcion');

    if (!partidoId || !circunscripcionId) {
        alert('Faltan el partido o la circunscripción. Será enviado a la página de partidos.');
        window.location = './seleccionar_partido.html';
        return;
    }

    try {
        openSpinner();
        const service = new PartidosService();

        // Tres peticiones independientes → A LA VEZ
        const [partido, circunscripcion, listaCandidatos] = await Promise.all([
            service.retrievePartidoById(token, partidoId),
            service.retrieveCircunscripcionById(token, circunscripcionId),
            service.retrieveCandidatos(token, partidoId, circunscripcionId),
        ]);

        document.querySelector('#tSpanPartido').textContent = `${partido.nombreLargo} (${partido.nombreCorto})`;
        document.querySelector('#tSpanCircunscipcion').textContent = circunscripcion.nombre;   // id tal cual en el HTML (sin la segunda "r")

        candidatos = listaCandidatos;
        renderCandidatos(candidatos);
    } catch (error) {
        alert('No se han podido recuperar los candidatos:\n' + error.message + '\nPor favor, refresque la página.');
    } finally {
        closeSpinner();
    }
}


function renderCandidatos(candidatos) {
    // Las filas van en el <tbody>, NO dentro de los <th> de la cabecera
    const nTbody = document.querySelector('table>tbody');
    nTbody.innerHTML = '';

    const ordenados = [...candidatos].sort((c1, c2) => c1.orden - c2.orden);

    for (const candidato of ordenados) {
        const nTr = nTbody.appendChild(document.createElement('tr'));
        nTr.dataset.candidatoId = candidato.id;

        nTr.appendChild(document.createElement('td')).textContent = candidato.nombre;
        nTr.appendChild(document.createElement('td')).textContent = candidato.apellidos;

        const nTdCurriculum = nTr.appendChild(document.createElement('td'));
        const nButton = nTdCurriculum.appendChild(document.createElement('button'));
        nButton.type = 'button';
        nButton.textContent = '📄';
        nButton.title = `Ver el currículum de ${candidato.nombre} ${candidato.apellidos}`;
        nButton.addEventListener('click', curriculumClickedHandler);
    }
}


function curriculumClickedHandler(e) {
    const candidatoId = e.currentTarget.closest('tr').dataset.candidatoId;
    const candidato = candidatos.find(candidato => candidato.id === candidatoId);

    if (candidato) {
        alert(`${candidato.nombre} ${candidato.apellidos}\n\n${candidato.curriculum}`);
    }
}
