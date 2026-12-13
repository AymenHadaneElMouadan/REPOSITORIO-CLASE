// TODO
import { openSpinner, closeSpinner } from "./lib/spinner.lib.js";
import { checkToken, renderUsuario, TOKEN_KEY } from "./lib/session.lib.js";
import { BibliotecaService } from "./services/BibliotecaService.js";

await setup();

document.querySelector('#tButSalir').addEventListener('click', _ => {
    window.localStorage.removeItem(TOKEN_KEY);
    window.location = './index.html';
})

async function setup() {
    const token = checkToken();
    if (!token) {
        return;
    }
    renderUsuario(token);

    document.querySelector('#tButCatalogo').addEventListener('click', botonCatalogoHandler);
    try {
        openSpinner();
        const bibliotecas = await (new BibliotecaService()).retrievebibliotecas(token);
        renderBiblioteca(bibliotecas);
    } catch (error) {
        document.querySelector('#tParMensaje').textContent = 'No se ha podido recuperar las bibliotecas : ' + error.message;
    } finally {
        closeSpinner();
    }
}

function renderBiblioteca(bibliotecas) {
    const nTBodyBiblioteca = document.querySelector('#tTbodyBiblioteca');

    for (const biblioteca of bibliotecas) {
        const nTrBiblioteca = nTBodyBiblioteca.appendChild(document.createElement('tr'));
        nTrBiblioteca.dataset.biblioteca = biblioteca.id;

        const nTdBibliotecaNombre = nTrBiblioteca.appendChild(document.createElement('td'));
        nTdBibliotecaNombre.innerHTML = `
        <input type="radio" name="biblioteca" id="tRad${biblioteca.id}" value="${biblioteca.id}">
        <label for="tRad${biblioteca.id}">${biblioteca.nombre}</label>
        `;

        const nRadio = nTdBibliotecaNombre.querySelector('input');
        nRadio.addEventListener('change', bibliotecaSelectedHandler);

        const nTdBibliotecaBarrio = nTrBiblioteca.appendChild(document.createElement('td'));
        nTdBibliotecaBarrio.textContent = biblioteca.barrio;
    }
}


async function bibliotecaSelectedHandler(e) {
    const bibliotecaId = e.currentTarget.value
    const token = checkToken();
    
    try {
        openSpinner();
        const service = new BibliotecaService();
        const [biblioteca, listaLibros] = await Promise.all([
            service.retrievebibliotecaPorId(token, bibliotecaId),
            service.retrieveCatalogoLibros(token, bibliotecaId),
        ]);
        renderDatos(biblioteca, listaLibros);
    } catch (error) {
        document.querySelector('#tParMensaje').textContent = 'No se ha podido acceder a la biblioteca: ' + error.message;
    } finally {
        closeSpinner();
    }
}
function renderDatos(biblioteca, listaLibros) {
    const nButCatalogo = document.querySelector('#tButCatalogo');
    
    nButCatalogo.dataset.biblioteca = biblioteca.id
    nButCatalogo.disabled = false;


    document.querySelector('#tAsiDetalle').hidden = false
    document.querySelector('#tH3Biblioteca').textContent = biblioteca.nombre;
    document.querySelector('#tSpanDireccion').textContent = biblioteca.direccion;
    document.querySelector('#tSpanHorario').textContent = biblioteca.horario;
    document.querySelector('#tSpanTelefono').textContent = biblioteca.telefono;
    document.querySelector('#tStrTotalLibros').textContent = listaLibros.length;
}

function botonCatalogoHandler(e) {
    const bibliotecaId = e.currentTarget.dataset.biblioteca;
    window.location = `./catalogo.html?biblioteca=${bibliotecaId}`;
}