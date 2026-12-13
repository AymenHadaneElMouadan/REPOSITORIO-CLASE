export class AuthService {
    // En el examen: 'http://192.168.2.169:3001/api/' (IP del ordenador del profesor)
    static URL_BASE = 'http://127.0.0.1:3001/api/';

    /**
     * Valida el usuario y devuelve el token. Si no es correcto lanza una excepción.
     * @param {string} username
     * @param {string} password
     * @returns {Promise<string>}
     * @throws {Error}
     */
    async validateUser(username, password) {
        const url = AuthService.URL_BASE + 'validate_user';

        let response;
        try {
            response = await fetch(url, {
                method: 'post',
                headers: {
                    'content-type': 'application/json',
                    'accept': 'application/json'
                },
                body: JSON.stringify({ username, password })
            });
        } catch (error) {
            throw new Error(`Cannot validate user: ${error}`);
        }

        // Comprueba si el fetch fue correcto
        if (!response.ok) {
            throw new Error(`Cannot validate user: [${response.status} ${response.statusText}]`);
        }

        // Comprueba si estoy recibiendo JSON
        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error(`Cannot validate user: ${error}`);
        }

        // Comprueba si el data es correcto (este servidor SÍ devuelve ok)
        if (!data.ok) {
            throw new Error(`Cannot validate user: ${data.message}`);
        }

        return data.accessToken;   // ← "accessToken", con dos "s"
    }
}
