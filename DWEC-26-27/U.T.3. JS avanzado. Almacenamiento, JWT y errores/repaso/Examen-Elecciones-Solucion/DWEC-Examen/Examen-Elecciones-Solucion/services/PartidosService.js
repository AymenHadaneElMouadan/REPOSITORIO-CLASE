export class PartidosService {
    // En el examen: 'http://192.168.2.169:3002/api/'
    static URL_BASE = 'http://127.0.0.1:3002/api/';

    /**
     * GET /partidos
     * @returns {Promise<Array<{ id: string, nombreCorto: string, nombreLargo: string }>>}
     */
    async retrievePartidos(token) {
        const url = PartidosService.URL_BASE + 'partidos';

        // Comprueba si el servidor está encendido
        let response;
        try {
            const headers = new Headers();
            headers.append('Authorization', `Bearer ${token}`);
            headers.append('Content-Type', 'application/x-www-form-urlencoded');

            response = await fetch(url, {
                method: 'get',
                headers
            });
        } catch (error) {
            throw new Error(`Cannot retrieve partidos: ${error}`);
        }

        // Comprueba si el fetch fue correcto
        if (!response.ok) {
            throw new Error(`Cannot retrieve partidos: [${response.status} ${response.statusText}]`);
        }

        // Comprueba si estoy recibiendo JSON
        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error(`Cannot retrieve partidos: ${error}`);
        }

        // Comprueba si el data es correcto
        if (!data.ok) {
            throw new Error(`Cannot retrieve partidos: ${data.message}`);
        }

        return data.partidos;
    }


    /**
     * GET /partido/{partidoId}
     * @returns {Promise<{ id: string, nombreCorto: string, nombreLargo: string, reseña: string }>}
     */
    async retrievePartidoById(token, partidoId) {
        const url = `${PartidosService.URL_BASE}partido/${partidoId}`;

        let response;
        try {
            const headers = new Headers();
            headers.append('Authorization', `Bearer ${token}`);
            headers.append('Content-Type', 'application/x-www-form-urlencoded');

            response = await fetch(url, {
                method: 'get',
                headers
            });
        } catch (error) {
            throw new Error(`Cannot retrieve partido: ${error}`);
        }

        if (!response.ok) {
            throw new Error(`Cannot retrieve partido: [${response.status} ${response.statusText}]`);
        }

        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error(`Cannot retrieve partido: ${error}`);
        }

        if (!data.ok) {
            throw new Error(`Cannot retrieve partido: ${data.message}`);
        }

        return data.partido;
    }


    /**
     * GET /partido/{partidoId}/circunscripciones
     * ⚠️ Devuelve SOLO los ids de las circunscripciones (como las cajas de Playmobil).
     * @returns {Promise<Array<string>>}
     */
    async retrieveCircunscripcionesIdsByPartido(token, partidoId) {
        const url = `${PartidosService.URL_BASE}partido/${partidoId}/circunscripciones`;

        let response;
        try {
            const headers = new Headers();
            headers.append('Authorization', `Bearer ${token}`);
            headers.append('Content-Type', 'application/x-www-form-urlencoded');

            response = await fetch(url, {
                method: 'get',
                headers
            });
        } catch (error) {
            throw new Error(`Cannot retrieve circunscripciones: ${error}`);
        }

        if (!response.ok) {
            throw new Error(`Cannot retrieve circunscripciones: [${response.status} ${response.statusText}]`);
        }

        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error(`Cannot retrieve circunscripciones: ${error}`);
        }

        if (!data.ok) {
            throw new Error(`Cannot retrieve circunscripciones: ${data.message}`);
        }

        return data.circunscripciones;
    }


    /**
     * GET /circunscripcion/{circunscripcionId}
     * @returns {Promise<{ id: string, nombre: string, escaños: number }>}
     */
    async retrieveCircunscripcionById(token, circunscripcionId) {
        const url = `${PartidosService.URL_BASE}circunscripcion/${circunscripcionId}`;

        let response;
        try {
            const headers = new Headers();
            headers.append('Authorization', `Bearer ${token}`);
            headers.append('Content-Type', 'application/x-www-form-urlencoded');

            response = await fetch(url, {
                method: 'get',
                headers
            });
        } catch (error) {
            throw new Error(`Cannot retrieve circunscripcion: ${error}`);
        }

        if (!response.ok) {
            throw new Error(`Cannot retrieve circunscripcion: [${response.status} ${response.statusText}]`);
        }

        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error(`Cannot retrieve circunscripcion: ${error}`);
        }

        if (!data.ok) {
            throw new Error(`Cannot retrieve circunscripcion: ${data.message}`);
        }

        return data.circunscripcion;
    }


    /**
     * GET /partido/{partidoId}/circunscripcion/{circunscripcionId}/candidatos   (circunscripcion en SINGULAR)
     * @returns {Promise<Array<{ id: string, orden: number, nombre: string, apellidos: string, curriculum: string }>>}
     */
    async retrieveCandidatos(token, partidoId, circunscripcionId) {
        const url = `${PartidosService.URL_BASE}partido/${partidoId}/circunscripcion/${circunscripcionId}/candidatos`;

        let response;
        try {
            const headers = new Headers();
            headers.append('Authorization', `Bearer ${token}`);
            headers.append('Content-Type', 'application/x-www-form-urlencoded');

            response = await fetch(url, {
                method: 'get',
                headers
            });
        } catch (error) {
            throw new Error(`Cannot retrieve candidatos: ${error}`);
        }

        if (!response.ok) {
            throw new Error(`Cannot retrieve candidatos: [${response.status} ${response.statusText}]`);
        }

        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error(`Cannot retrieve candidatos: ${error}`);
        }

        if (!data.ok) {
            throw new Error(`Cannot retrieve candidatos: ${data.message}`);
        }

        return data.candidatos;
    }
}
