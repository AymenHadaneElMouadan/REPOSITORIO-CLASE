import { PlaymobilService } from '../services/playmobil-service.js';

const service = new PlaymobilService();
const token = window.localStorage.getItem('token-playmobil');
const params = new URLSearchParams(window.location.search);
let selectedSerieId = params.get('serie');

const seriesTableBody = document.querySelector('#tTabSeries tbody');
const serieHeader = document.querySelector('#tHeaSerie');
const serieParagraph = document.querySelector('#tParSerie');
const serieImage = document.querySelector('#tImgSerie');
const boxesButton = document.querySelector('#tButBoxes');

setup();

async function setup() {
    if (!token) {
        window.location.href = './login.html';
        return;
    }

    try {
        const series = await service.retrieveSeries(token);
        renderSeries(series);

        if (selectedSerieId) {
            await loadSerie(selectedSerieId);
        } else if (series.length > 0) {
            selectedSerieId = series[0].uuid;
            await loadSerie(selectedSerieId);
        }

        boxesButton.addEventListener('click', () => {
            if (!selectedSerieId) return;
            window.location.href = `./boxes.html?serie=${encodeURIComponent(selectedSerieId)}`;
        });
    } catch (error) {
        alert(`Error cargando series: ${error.message}`);
    }
}

function renderSeries(series) {
    seriesTableBody.innerHTML = '';
    series.forEach((serie) => {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.textContent = serie.denomination;
        cell.style.cursor = 'pointer';
        cell.addEventListener('click', async () => {
            selectedSerieId = serie.uuid;
            await loadSerie(serie.uuid);
        });
        row.appendChild(cell);
        seriesTableBody.appendChild(row);
    });
}

async function loadSerie(serieId) {
    try {
        const serie = await service.retrieveSeriesById(token, serieId);
        serieHeader.textContent = serie.denomination ?? '';
        serieParagraph.textContent = serie.description ?? '';
        serieImage.src = serie.image ? `http://localhost:8082/assets/${serie.image}` : '';
        serieImage.alt = serie.denomination ?? 'Serie';
    } catch (error) {
        alert(`Error cargando la serie: ${error.message}`);
    }
}
