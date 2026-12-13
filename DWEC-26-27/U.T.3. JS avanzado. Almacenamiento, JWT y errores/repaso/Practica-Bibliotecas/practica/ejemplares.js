// TODO
import { openSpinner, closeSpinner } from "./lib/spinner.lib.js";
import { BibliotecaService } from "./services/BibliotecaService.js";
import { checkToken,} from "./lib/session.lib.js";

await setup();

async function setup(){
    const token = checkToken();
    if(!token){
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const bibliotecaId = params.get('biblioteca');
    const libroId = params.get('libro');

    try{
        openSpinner();
    const service = new BibliotecaService();
    const [ejemplares, biblioteca, libro] = await Promise.all([
        service.retrieveEjemplares(token, bibliotecaId, libroId),
        service.retrievebibliotecaPorId(token, bibliotecaId),
        service.retrieveLibroPorId(token, libroId),
    ]);

    renderDatoBiblioteca(biblioteca);
    renderLibro(libro);
    renderEjemplares(ejemplares);
    }catch(error){
        alert('Error al encontrar los datos' + error.message);
    }finally{
        closeSpinner();
    }
}

function renderDatoBiblioteca(biblioteca){
    console.log(biblioteca)
    document.querySelector('#tSpanBiblioteca').textContent = biblioteca.nombre;

}
function renderLibro(libro){
    console.log(libro)
    document.querySelector('#tImgPortada').src = `http://127.0.0.1:3002/assets/${libro.portada}`;
    document.querySelector('#tImgPortada').alt = libro.titulo;
    document.querySelector('#tH2Titulo').textContent = libro.titulo;
    document.querySelector('#tSpanAutor').textContent = libro.autor;
}

function renderEjemplares(ejemplares){
    console.log(ejemplares)
    const nTbodyEjemplares = document.querySelector('#tTbodyEjemplares');
    nTbodyEjemplares.innerHTML = '';
    for(const ejemplar of ejemplares){
        const nTr = nTbodyEjemplares.appendChild(document.createElement('tr'));
        nTr.innerHTML = `
            <td>
                <div>${ejemplar.codigo}</div>
            </td>   
            <td>
                <div>${ejemplar.planta}</div>
            </td>
            <td>
                <div>${ejemplar.estado}</div>
            </td>
            <td>
                <div>${ejemplar.devolucion ? ejemplar.devolucion : '-'}</div>
            </td>      
            <td>
                <div>${ejemplar.estado === 'disponible' ? 
                    `<button type=button data-ejemplar="${ejemplar.codigo}">Reservar</button>` : '-'}
                </div>
            </td>           
        `
    }
}