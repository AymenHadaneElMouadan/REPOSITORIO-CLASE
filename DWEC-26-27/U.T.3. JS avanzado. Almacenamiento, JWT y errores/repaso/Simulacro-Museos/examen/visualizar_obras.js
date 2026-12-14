import { openSpinner, closeSpinner } from "./lib/spinner.lib.js";
import { MuseosService } from "./services/MuseosService.js"; 
import { checkToken, renderUsuario } from "./lib/session.lib.js"; 

const params = new URLSearchParams(window.location.search);
const museoID = params.get('museo');
const salaID = params.get('sala');
setup();


async function setup(){

    const token = checkToken();

    if(!token){
        alert('Vuelva a inciar sesion');
        window.location = './index.html';
    }

    renderUsuario(token);

    try{
        openSpinner();
        const service = new MuseosService();
        const [museo, sala] = await Promise.all([
            service.retrieveMuseo(token, museoID),
            service.retrieveSala(token, salaID),
        ])
        renderDatosPagina(museo, sala);
        const obras = await service.retrieveObras(token, museoID, salaID);
        renderObras(obras)
    }catch(error){ 
        alert('No se han podido visualizar las obras ' + error.message);
    }finally{
        closeSpinner();
    }
}

function renderDatosPagina(museo, sala){
    const nSpanMuseo =  document.querySelector('#tSpanMuseo');
    const nSpanSala =  document.querySelector('#tSpanSala');
    nSpanMuseo.textContent = museo.nombreLargo
    nSpanSala.textContent = sala.nombre
}

function renderObras(obras){
    const nTbodyObras = document.querySelector('#tBodyObras')
    for(const obra of obras){
        const nTr = nTbodyObras.appendChild(document.createElement('tr'))
        nTr.innerHTML = `
            <td>${obra.titulo}</td>
            <td>${obra.autor}</td>
            <td>${obra.anio}</td>
            <td>🔎</td>
        `;
    }
}

