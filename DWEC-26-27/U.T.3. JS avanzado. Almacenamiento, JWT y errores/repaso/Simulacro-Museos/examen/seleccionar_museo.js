import { openSpinner, closeSpinner } from "./lib/spinner.lib.js";
import { TOKEN_KEY, checkToken, renderUsuario } from "./lib/session.lib.js";
import { MuseosService } from "./services/MuseosService.js";

setup();

async function setup() {
    const token = checkToken();
    if (!token) {
        alert("Vuelva a inicar esesion");
        return;
    }
    renderUsuario(token);

    document.querySelector("#tSelMuseos").addEventListener("change", museoSelHandler);
    document.querySelector("#tButSalas").addEventListener('click', salasHandler);
    try {
        openSpinner();
        const museos = await new MuseosService().retrieveMuseos(token);
        renderMuseo(museos);
    } catch (error) {
        alert("No se han podido mostrar los museos" + error.message);
    } finally {
        closeSpinner();
    }
}

function renderMuseo(museos) {
    const nSelectMuseos = document.querySelector("#tSelMuseos");
    nSelectMuseos.innerHTML = "";
    for (const museo of museos) {
        const nOption = nSelectMuseos.appendChild(document.createElement("option"));
        nOption.textContent = `${museo.nombreLargo} (${museo.nombreCorto})`;
        nOption.value = museo.id;
    }
}

async function museoSelHandler(e) {
    const museoID = e.currentTarget.value;
    console.log(museoID);
    const token = checkToken();
    const nBoton = document.querySelector("#tButSalas");
    try {
        openSpinner();
        const museo = await new MuseosService().retrieveMuseo(token, museoID);
        document.querySelector("#tParDescripcion").textContent = museo.descripcion;
        nBoton.value = museo.id;
        nBoton.disabled = false;
    } catch (error) {
        alert("No se ha podido mostrar el museo " + error.message);
    } finally {
        closeSpinner();
    }
}
async function salasHandler(e){
    const museoId = e.currentTarget.value
    window.location = `./seleccionar_sala.html?museo=${museoId}`;
}
