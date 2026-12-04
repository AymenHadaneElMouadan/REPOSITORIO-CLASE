import { closeSpinner, openSpinner } from '../lib/spinner.lib.js';
import { PlaymobilService } from '../services/playmobil-service.js';

const service = new PlaymobilService();
const token = window.localStorage.getItem('token-playmobil');
const params = new URLSearchParams(window.location.search);
const serieUuid = params.get('serie');

await setup();

async function setup() {
    // Sin token no se puede llamar a la API: hay que iniciar sesión
    if (!token) {
        alert('No has iniciado sesión (no hay token guardado en este navegador/origen)');
        window.location.href = './login.html';
        return;
    }

    // Sin ?serie=... en la URL la API responde 404
    if (!serieUuid) {
        alert('Falta la serie en la URL. Elige una serie y pulsa "Ver cajas de la serie"');
        window.location.href = './serie.html';
        return;
    }

    try {
        openSpinner();
        const service = new PlaymobilService();
        const boxes = await service.getBoxesBySerie(token, serieUuid);
        await renderBoxes(boxes);
    } catch (error) {
        console.error(error);
        // 401 = token caducado o no válido: volver a iniciar sesión
        if (error.message.includes('401')) {
            alert('La sesión ha caducado, vuelve a iniciar sesión');
            window.location.href = './login.html';
            return;
        }
        alert(`Error cargando cajas: ${error.message}`);
    } finally{
        closeSpinner();
    }
}

function showDescription(e){
    const nArticle = e.currentTarget;
    const description = nArticle.dataset.description;
    document.querySelector('#tDivDescription').textContent = description;
    document.querySelector('#tButGotoFigures').textContent = 'Ver Figuras de la caja' +
        nArticle.querySelector('header').textContent;
    
    document.querySelector('#tButGoToFigures').addEventListener('click', _ 
        => window.location.href = './figures.html?box=' + nArticle.dataset.boxId;
    );
}
async function renderBoxes(boxesIds){
    const nSection = document.querySelector('#tSctBoxes');
    const token = window.localStorage.getItem('token-playmobil')

    const service = new PlaymobilService();
    const promises = boxesIds.map(boxId => service.getBoxById(token, boxId));
    const boxes = await Promise.all(promises);

    boxes.forEach(box =>{
        const nArticle = document.createElement('article');
        nArticle.id = `tArt${box.uuid}`;
        nArticle.innerHTML = `
        <article id="tArt${box.uuid}" data-description=${box.description}">
            <header>${box.denomination}</header>
            <div>${box.price}€</div>
            <img src="http://localhost:8082/assets/${box.image}">
        </article>
        `;
        nSection.appendChild(nArticle);

        nArticle.addEventListener('click', showDescription);
    });
}