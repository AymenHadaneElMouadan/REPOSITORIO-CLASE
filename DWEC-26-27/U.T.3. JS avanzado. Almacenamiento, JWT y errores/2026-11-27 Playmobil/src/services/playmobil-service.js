export class PlaymobilService {
    static URL_BASE = 'http://localhost:8082/api/';

    async retrieveSeries(token) {
        const url = PlaymobilService.URL_BASE + 'series';
        const maxAttempts = 8;
        let lastError;

        for (let attempt = 1; attempt <= maxAttempts; attempt++) {
            try {
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`Cannot retrieve series: [${response.status} ${response.statusText}]`);
                }

                let data;
                try {
                    data = await response.json();
                } catch (error) {
                    throw new Error('Cannot retrieve series: invalid JSON response');
                }

                if (!data.ok) {
                    throw new Error(`Cannot retrieve series: ${data.message}`);
                }

                return data.series;
            } catch (error) {
                lastError = error;
            }

            if (attempt < maxAttempts) {
                await new Promise((resolve) => setTimeout(resolve, 300));
            }
        }

        throw lastError;
    }

    async retrieveSeriesById(token, id) {
        const url = PlaymobilService.URL_BASE + 'serie/' + id;

        let response;
        try {
            response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
        } catch (error) {
            throw new Error(`Cannot retrieve serie: ${error.message}`);
        }

        if (!response.ok) {
            throw new Error(`Cannot retrieve serie: [${response.status} ${response.statusText}]`);
        }

        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error('Cannot retrieve serie: invalid JSON response');
        }

        if (!data.ok) {
            throw new Error(`Cannot retrieve serie: ${data.message}`);
        }

        return data.serie ?? data.series;
    }

    async getBoxesBySerie(token, serieId) {
        const url = `${PlaymobilService.URL_BASE}serie/${serieId}/boxes`;

        let response;
        try {
            response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
        } catch (error) {
            throw new Error(`Cannot retrieve boxes: ${error.message}`);
        }

        if (!response.ok) {
            throw new Error(`Cannot retrieve boxes: [${response.status} ${response.statusText}]`);
        }

        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error('Cannot retrieve boxes: invalid JSON response');
        }

        if (!data.ok) {
            throw new Error(`Cannot retrieve boxes: ${data.message}`);
        }

        return data.boxes;
    }

    async getBoxById(token, boxId) {
        const url = `${PlaymobilService.URL_BASE}box/${boxId}`;

        let response;
        try {
            response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
        } catch (error) {
            throw new Error(`Cannot retrieve box: ${error.message}`);
        }

        if (!response.ok) {
            throw new Error(`Cannot retrieve box: [${response.status} ${response.statusText}]`);
        }

        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error('Cannot retrieve box: invalid JSON response');
        }

        if (!data.ok) {
            throw new Error(`Cannot retrieve box: ${data.message}`);
        }

        return data.box;
    }
}
