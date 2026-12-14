import { MuseosService } from "./services/MuseosService.js";
import { checkToken, renderUsuario } from "./lib/session.lib.js";
import { openSpinner, closeSpinner } from "./lib/spinner.lib.js";

const params = new URLSearchParams(window.location.search);
const museoID = params.get('museo');

if(!museoID){
    alert('Ha habido un error con el museo, vuelva a seleccionar uno')
    window.location = './seleccionar_museo.html'
}

setup();

async function setup(){
    const token = checkToken()
    if(!token){
        alert('Vuelva a inicar sesion ');
        return
    }
    renderUsuario(token);

    document.querySelector('#tButSala').addEventListener('click', botonSalaHandler)
    try{
        openSpinner()
        const service = new MuseosService();
        const [museo, salasId] = await Promise.all([
            service.retrieveMuseo(token, museoID),
            service.retrieveSalas(token, museoID),
        ])
        const promises = salasId.map(id => service.retrieveSala(token, id));
        const salas = await Promise.all(promises);
        renderDatosMuseo(museo)
        renderSalas(salas)
    }catch(error){
        alert('No se han podido recuperar los datos' + error.message)
    }finally{
        closeSpinner();
    }
}
function renderDatosMuseo(museo){
    document.querySelector('#tSpanMuseo').textContent = museo.nombreLargo;
    document.querySelector('#tSpanMuseo').value = museo.id;
}

function renderSalas(salas){
    console.log(salas)
    const nSelSalas = document.querySelector('#tSelSalas');
    for(const sala of salas){
        const nOption = nSelSalas.appendChild(document.createElement('option'));
        nOption.textContent = `${sala.nombre} -- ${sala.planta}`;
        nOption.value = sala.id
    }
}
function  botonSalaHandler() {
    const salaId = document.querySelector('#tSelSalas').value
    if(!salaId){
        alert('No se ha encontrado la sala vuelva a intentarlo')
        return;
    }
    window.location = `./visualizar_obras.html?museo=${museoID}&sala=${salaId}`;
}