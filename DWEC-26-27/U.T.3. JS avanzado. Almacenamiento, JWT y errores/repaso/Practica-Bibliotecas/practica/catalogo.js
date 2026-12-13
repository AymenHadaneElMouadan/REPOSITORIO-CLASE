// TODO
import { openSpinner, closeSpinner } from "./lib/spinner.lib.js";
import { BibliotecaService } from "./services/BibliotecaService.js";
import { checkToken, renderUsuario, TOKEN_KEY } from "./lib/session.lib.js";

let librosCompletos = []

await setup()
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

    const params = new URLSearchParams(window.location.search);
    const bibliotecaId = params.get('biblioteca');
    console.log(bibliotecaId)
    if (!bibliotecaId) {
        alert('No se ha indicado ninguna biblioteca.');
        return;
    }
    document.querySelector('#tButEjemplares').addEventListener('click', e => {
        const libroId = e.currentTarget.dataset.libro;
        window.location = `./ejemplares.html?biblioteca=${bibliotecaId}&libro=${libroId}`;
    });

    try {
        openSpinner();
        const service = new BibliotecaService();
        const [biblioteca, librosIds] = await Promise.all([
            service.retrievebibliotecaPorId(token, bibliotecaId),
            service.retrieveCatalogoLibros(token, bibliotecaId),
        ]);
        librosCompletos = await Promise.all(
            librosIds.map(id => service.retrieveLibroPorId(token, id)));
        document.querySelector('#tSpanBiblioteca').textContent = biblioteca.nombre;
        renderLibros(librosCompletos);
    } catch (error) {
        alert('ERROR: ' + error.message);
    } finally {
        closeSpinner();
    }
}
function renderLibros(librosCompletos) {
    const nSctLibros = document.querySelector('#tSctLibros')
    nSctLibros.innerHTML = ''
    let numeroLibro = 0
    let paginas = 0
    for (const libro of librosCompletos) {
        numeroLibro = numeroLibro + 1;
        paginas = paginas + libro.paginas;
        
        console.log(libro.id)
        const nLibro = nSctLibros.appendChild(document.createElement('article'));
        nLibro.dataset.libro = libro.id
        nLibro.innerHTML = `
            <img src="http://127.0.0.1:3002/assets/${libro.portada}" alt="${libro.titulo}">
            <div>${libro.titulo}</div>
            <div>${libro.autor}</div>
            <div>${libro.anio}</div>
        `
        nLibro.addEventListener('click', libroClickedHandler)
    }
    if (numeroLibro === 0) {
        document.querySelector('#tParResumen').textContent = `Hay ${librosCompletos.length} y de media tienen 0 paginas`
    } else {
        document.querySelector('#tParResumen').textContent = `Hay ${librosCompletos.length} y de media tienen ${Math.round(paginas / numeroLibro)} paginas`
    }
}

function libroClickedHandler(e) {
    const libroId = e.currentTarget.dataset.libro
    const libro = librosCompletos.find(libro => libro.id === libroId);
    document.querySelector('#tParSinopsis').textContent = libro.sinopsis;
    const nBoton = document.querySelector('#tButEjemplares');

    nBoton.dataset.libro = libro.id;
    nBoton.disabled = false;
}
 